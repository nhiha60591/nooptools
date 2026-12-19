import { formatBytes } from '../lib/text.js';

/**
 * Background remover with two methods:
 *
 * - "solid": for logos, icons and product shots on a plain background. The
 *   background color is flood-filled from the image's edges in the browser,
 *   so the image is never uploaded, and the edge pixels get a soft alpha with
 *   the background color taken out of them, so there is no halo.
 * - "ai": for photos. The image is uploaded to our server, where a queued job
 *   cuts out the subject with rembg; this module polls until the PNG is ready.
 *   The server deletes the upload and the result within an hour.
 *
 * "auto" picks "solid" when the image's border is one even color, else "ai".
 * Decoded images and AI cut-outs are cached for the current input, so changing
 * an option only re-paints in the browser.
 */
const ENDPOINT = '/tools/background-remover';
const POLL_EVERY_MS = 1500;
const GIVE_UP_AFTER_MS = 3 * 60 * 1000;
const EXTENSIONS = { 'image/png': 'png', 'image/jpeg': 'jpg', 'image/webp': 'webp' };

/** Share of border pixels that must match the background color for "auto" to treat it as solid. */
const SOLID_BORDER_SHARE = 0.85;

/** Largest RGB distance (black to white), to express distances in percent. */
const MAX_DISTANCE = Math.sqrt(3 * 255 * 255);

/** @type {{ input: string, source: Promise<{ image: HTMLImageElement, pixels: ImageData }>, cutout: Promise<HTMLImageElement> | null } | null} */
let cached = null;

export async function transform(input, { mode, tolerance, transparent, background }, { t }) {
    if (cached?.input !== input) {
        cached = { input, source: decode(input, t), cutout: null };
    }

    const { pixels } = await cached.source;
    const limit = Math.min(60, Math.max(1, Number(tolerance) || 12));
    const backgroundColor = borderColor(pixels);
    const useSolid = mode === 'solid' || (mode !== 'ai' && borderMatchShare(pixels, backgroundColor, limit) >= SOLID_BORDER_SHARE);

    const cutout = useSolid ? removeSolidBackground(pixels, backgroundColor, limit) : await aiCutout(cached, t);
    const canvas = Object.assign(document.createElement('canvas'), { width: pixels.width, height: pixels.height });
    const context = canvas.getContext('2d');

    if (transparent !== true) {
        context.fillStyle = /^#[0-9a-f]{6}$/i.test(String(background)) ? background : '#ffffff';
        context.fillRect(0, 0, canvas.width, canvas.height);
    }

    context.drawImage(cutout, 0, 0);

    const output = canvas.toDataURL('image/png');
    const bytes = Math.floor(((output.length - output.indexOf(',') - 1) * 3) / 4);

    return {
        output,
        preview: {
            src: output,
            details: [t(useSolid ? 'method_solid' : 'method_ai'), `${canvas.width} × ${canvas.height}`, formatBytes(bytes)].join(' · '),
        },
    };
}

/** Download the PNG itself rather than its data URL as text. */
export function downloadBlob(output) {
    const [header, base64] = output.split(',');
    const binary = atob(base64);
    const bytes = Uint8Array.from(binary, (character) => character.charCodeAt(0));

    return { blob: new Blob([bytes], { type: header.slice(5).split(';')[0] }), extension: 'png' };
}

/**
 * @returns {Promise<{ image: HTMLImageElement, pixels: ImageData }>}
 */
async function decode(dataUrl, t) {
    const image = await loadImage(dataUrl).catch(() => {
        throw new Error(t('unsupported'));
    });
    const canvas = Object.assign(document.createElement('canvas'), { width: image.naturalWidth, height: image.naturalHeight });
    const context = canvas.getContext('2d', { willReadFrequently: true });

    context.drawImage(image, 0, 0);

    return { image, pixels: context.getImageData(0, 0, canvas.width, canvas.height) };
}

/**
 * Distance of a pixel from the background color in percent; transparent pixels count as background.
 */
function distance(data, offset, [red, green, blue]) {
    if (data[offset + 3] < 16) {
        return 0;
    }

    const dr = data[offset] - red;
    const dg = data[offset + 1] - green;
    const db = data[offset + 2] - blue;

    return (Math.sqrt(dr * dr + dg * dg + db * db) / MAX_DISTANCE) * 100;
}

/** Offsets of every pixel on the image's border. */
function borderOffsets({ width, height }) {
    const offsets = [];

    for (let x = 0; x < width; x++) {
        offsets.push(x * 4, ((height - 1) * width + x) * 4);
    }

    for (let y = 1; y < height - 1; y++) {
        offsets.push(y * width * 4, (y * width + width - 1) * 4);
    }

    return offsets;
}

/**
 * The most common color on the border (averaged within its bucket), taken as the background.
 *
 * @returns {[number, number, number]}
 */
function borderColor(pixels) {
    const buckets = new Map();

    for (const offset of borderOffsets(pixels)) {
        // Transparent pixels (e.g. rounded corners) already count as background, so they do not vote.
        if (pixels.data[offset + 3] < 16) {
            continue;
        }

        const [red, green, blue] = pixels.data.subarray(offset, offset + 3);
        const key = ((red >> 4) << 8) | ((green >> 4) << 4) | (blue >> 4);
        const bucket = buckets.get(key) ?? { count: 0, red: 0, green: 0, blue: 0 };

        bucket.count++;
        bucket.red += red;
        bucket.green += green;
        bucket.blue += blue;
        buckets.set(key, bucket);
    }

    const top = [...buckets.values()].sort((first, second) => second.count - first.count)[0];

    return top ? [top.red / top.count, top.green / top.count, top.blue / top.count] : [255, 255, 255];
}

function borderMatchShare(pixels, color, tolerance) {
    const offsets = borderOffsets(pixels);

    return offsets.filter((offset) => distance(pixels.data, offset, color) <= tolerance).length / offsets.length;
}

/**
 * Flood-fill the background from the edges, then soften the two pixel rings
 * along the cut: each gets an alpha from how far its color is from the
 * background, and the background's share is taken out of its color.
 *
 * @returns {HTMLCanvasElement}
 */
function removeSolidBackground(pixels, color, tolerance) {
    const { width, height } = pixels;
    const source = pixels.data;
    const result = new Uint8ClampedArray(source);
    const total = width * height;
    const distances = new Float32Array(total);
    const isBackground = new Uint8Array(total);
    const stack = new Int32Array(total);
    let size = 0;

    for (let index = 0; index < total; index++) {
        distances[index] = distance(source, index * 4, color);
    }

    for (const offset of borderOffsets(pixels)) {
        const index = offset / 4;

        if (distances[index] <= tolerance && !isBackground[index]) {
            isBackground[index] = 1;
            stack[size++] = index;
        }
    }

    while (size > 0) {
        const index = stack[--size];
        const x = index % width;

        for (const neighbor of [x > 0 ? index - 1 : -1, x < width - 1 ? index + 1 : -1, index - width, index + width]) {
            if (neighbor >= 0 && neighbor < total && !isBackground[neighbor] && distances[neighbor] <= tolerance) {
                isBackground[neighbor] = 1;
                stack[size++] = neighbor;
            }
        }
    }

    for (let index = 0; index < total; index++) {
        if (isBackground[index]) {
            result[index * 4 + 3] = 0;
        }
    }

    const feather = Math.max(tolerance, 8);
    const softened = new Uint8Array(isBackground);

    for (let ring = 0; ring < 2; ring++) {
        const edge = [];

        for (let index = 0; index < total; index++) {
            if (!softened[index] && touches(softened, index, width, height)) {
                edge.push(index);
            }
        }

        for (const index of edge) {
            const alpha = edgeAlpha(source, distances, isBackground, index, width, height, color, tolerance, feather);
            const offset = index * 4;

            softened[index] = 1;

            if (alpha >= 1) {
                continue;
            }

            for (let channel = 0; channel < 3; channel++) {
                result[offset + channel] = alpha === 0 ? 0 : color[channel] + (source[offset + channel] - color[channel]) / alpha;
            }

            result[offset + 3] = source[offset + 3] * alpha;
        }
    }

    const canvas = Object.assign(document.createElement('canvas'), { width, height });

    canvas.getContext('2d').putImageData(new ImageData(result, width, height), 0, 0);

    return canvas;
}

/**
 * Opacity of an anti-aliased edge pixel. It is a blend of the background and
 * the solid subject color next to it (the most distinct pixel within two
 * pixels), so its alpha is how far along the line from one to the other it
 * lies. Without a distinct neighbor, alpha ramps up with the distance instead.
 */
function edgeAlpha(source, distances, isBackground, index, width, height, color, tolerance, feather) {
    const x = index % width;
    const y = (index - x) / width;
    let solid = -1;

    for (let dy = -2; dy <= 2; dy++) {
        for (let dx = -2; dx <= 2; dx++) {
            const nx = x + dx;
            const ny = y + dy;
            const neighbor = ny * width + nx;

            if (nx >= 0 && nx < width && ny >= 0 && ny < height && !isBackground[neighbor] && (solid < 0 || distances[neighbor] > distances[solid])) {
                solid = neighbor;
            }
        }
    }

    if (solid < 0 || distances[solid] <= tolerance * 2) {
        return Math.min(1, Math.max(0, (distances[index] - tolerance) / feather));
    }

    let along = 0;
    let length = 0;

    for (let channel = 0; channel < 3; channel++) {
        const span = source[solid * 4 + channel] - color[channel];

        along += (source[index * 4 + channel] - color[channel]) * span;
        length += span * span;
    }

    return Math.min(1, Math.max(0, along / length));
}

/** Whether any of the eight neighbors is marked. */
function touches(marked, index, width, height) {
    const x = index % width;
    const y = (index - x) / width;

    for (let dy = -1; dy <= 1; dy++) {
        for (let dx = -1; dx <= 1; dx++) {
            const nx = x + dx;
            const ny = y + dy;

            if ((dx !== 0 || dy !== 0) && nx >= 0 && nx < width && ny >= 0 && ny < height && marked[ny * width + nx]) {
                return true;
            }
        }
    }

    return false;
}

/**
 * The AI cut-out of the cached input, requested once per image.
 *
 * @returns {Promise<HTMLImageElement>}
 */
function aiCutout(entry, t) {
    if (!entry.cutout) {
        entry.cutout = removeWithAi(entry, t);
        entry.cutout.catch(() => {
            entry.cutout = null;
        });
    }

    return entry.cutout;
}

/**
 * Upload the image, wait for the job and load the cut-out PNG.
 *
 * @returns {Promise<HTMLImageElement>}
 */
async function removeWithAi(entry, t) {
    let file = await fetch(entry.input).then((response) => response.blob());

    // GIF, SVG and other types the server does not accept are sent as a PNG of what the browser shows.
    if (!(file.type in EXTENSIONS)) {
        const { image } = await entry.source;
        const canvas = Object.assign(document.createElement('canvas'), { width: image.naturalWidth, height: image.naturalHeight });

        canvas.getContext('2d').drawImage(image, 0, 0);
        file = await new Promise((resolve) => canvas.toBlob(resolve, 'image/png'));
    }

    const form = new FormData();

    form.append('image', file, `image.${EXTENSIONS[file.type]}`);

    let removal = await request(ENDPOINT, { method: 'POST', body: form }, t);
    const startedAt = Date.now();

    while (removal.status === 'pending') {
        if (Date.now() - startedAt > GIVE_UP_AFTER_MS) {
            throw new Error(t('timeout'));
        }

        await new Promise((resolve) => setTimeout(resolve, POLL_EVERY_MS));
        removal = await request(removal.status_url, {}, t);
    }

    if (removal.status !== 'done') {
        throw new Error(t('failed'));
    }

    const png = await fetch(removal.image_url).then((response) => {
        if (!response.ok) {
            throw new Error(t('failed'));
        }

        return response.blob();
    });

    return loadImage(URL.createObjectURL(png)).catch(() => {
        throw new Error(t('failed'));
    });
}

async function request(url, init, t) {
    let response;

    try {
        response = await fetch(url, {
            ...init,
            headers: { Accept: 'application/json', 'X-XSRF-TOKEN': xsrfToken() },
            credentials: 'same-origin',
        });
    } catch {
        throw new Error(t('network'));
    }

    if (response.status === 429) {
        throw new Error(t('rate_limited'));
    }

    if (response.status === 413 || response.status === 422) {
        throw new Error(t('unsupported'));
    }

    if (!response.ok) {
        throw new Error(t('failed'));
    }

    return response.json();
}

/** Laravel sets the XSRF-TOKEN cookie on every page; sending it back passes CSRF verification. */
function xsrfToken() {
    const match = document.cookie.match(/(?:^|;\s*)XSRF-TOKEN=([^;]+)/);

    return match ? decodeURIComponent(match[1]) : '';
}

function loadImage(src) {
    return new Promise((resolve, reject) => {
        const image = new Image();

        image.onload = () => resolve(image);
        image.onerror = () => reject(new Error('Could not load the image'));
        image.src = src;
    });
}
