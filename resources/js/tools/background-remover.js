import { formatBytes } from '../lib/text.js';

/**
 * Background remover. The picked image (a data URL) is uploaded to our server,
 * where a queued job cuts out the subject with rembg; this module polls until
 * the transparent PNG is ready. The cut-out is cached for the current image,
 * so changing the background color only re-paints it in the browser.
 * The server deletes the upload and the result within an hour.
 */
const ENDPOINT = '/tools/background-remover';
const POLL_EVERY_MS = 1500;
const GIVE_UP_AFTER_MS = 3 * 60 * 1000;
const EXTENSIONS = { 'image/png': 'png', 'image/jpeg': 'jpg', 'image/webp': 'webp' };

/** @type {{ input: string, cutout: Promise<HTMLImageElement> } | null} */
let cached = null;

export async function transform(input, { transparent, background }, { t }) {
    if (cached?.input !== input) {
        const cutout = removeBackground(input, t);

        cached = { input, cutout };
        cutout.catch(() => {
            if (cached?.cutout === cutout) {
                cached = null;
            }
        });
    }

    const image = await cached.cutout;
    const canvas = Object.assign(document.createElement('canvas'), { width: image.naturalWidth, height: image.naturalHeight });
    const context = canvas.getContext('2d');

    if (transparent !== true) {
        context.fillStyle = /^#[0-9a-f]{6}$/i.test(String(background)) ? background : '#ffffff';
        context.fillRect(0, 0, canvas.width, canvas.height);
    }

    context.drawImage(image, 0, 0);

    const output = canvas.toDataURL('image/png');
    const bytes = Math.floor(((output.length - output.indexOf(',') - 1) * 3) / 4);

    return {
        output,
        preview: { src: output, details: ['PNG', `${canvas.width} × ${canvas.height}`, formatBytes(bytes)].join(' · ') },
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
 * Upload the image, wait for the job and load the cut-out PNG.
 *
 * @returns {Promise<HTMLImageElement>}
 */
async function removeBackground(dataUrl, t) {
    const file = await fetch(dataUrl).then((response) => response.blob());

    if (!(file.type in EXTENSIONS)) {
        throw new Error(t('unsupported'));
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

    return loadImage(URL.createObjectURL(png));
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
        image.onerror = () => reject(new Error('Could not load the result image'));
        image.src = src;
    });
}
