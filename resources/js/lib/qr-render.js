import { base64ToBytes, formatBytes } from './text.js';

/**
 * Draws an encoded QR code (lib/qr.js) as SVG or PNG, with dot, corner and
 * logo styles. PNG is the SVG drawn on a canvas, so both formats match.
 */

const HEX_COLOR = /^#(?:[0-9a-f]{3,4}|[0-9a-f]{6}|[0-9a-f]{8})$/i;

/** Size of the finder patterns ("eyes") in the three corners, in modules. */
const EYE = 7;

/**
 * Render the code as SVG markup, or a PNG data URL when the format is "png".
 *
 * @returns {Promise<{ output: string, src: string, bytes: number, size: string }>} size is the file size for display
 */
export async function renderQr(qr, style, format) {
    const svg = toSvg(qr, style);
    const output = format === 'png' ? await toPngDataUrl(svg, style.size) : svg;
    const bytes = format === 'png' ? base64ToBytes(output.slice(output.indexOf(',') + 1)).length : new TextEncoder().encode(svg).length;

    return { output, src: svgDataUrl(svg), bytes, size: formatBytes(bytes) };
}

/** Download the image file rather than its text. */
export function qrDownloadBlob(output) {
    if (output.startsWith('data:image/png')) {
        return { blob: new Blob([base64ToBytes(output.slice(output.indexOf(',') + 1))], { type: 'image/png' }), extension: 'png' };
    }

    return { blob: new Blob([output], { type: 'image/svg+xml' }), extension: 'svg' };
}

/**
 * Draw the code as SVG: one path for the data modules, one for the three
 * corner eyes, and the logo on a pad in the middle.
 *
 * @param {{ size: number, modules: boolean[][] }} qr
 */
export function toSvg(qr, style) {
    const { size, margin, foreground, background, transparent, logo } = style;
    const count = qr.size;
    const total = count + margin * 2;
    const logoBox = logo ? logoArea(count, style.logoSize) : null;
    const isEye = (x, y) => (x < EYE || x >= count - EYE) && (y < EYE || y >= count - EYE) && !(x >= count - EYE && y >= count - EYE);
    const inLogo = (x, y) => logoBox !== null && x >= logoBox.start && x < logoBox.end && y >= logoBox.start && y < logoBox.end;
    const isDark = (x, y) => x >= 0 && y >= 0 && x < count && y < count && qr.modules[y][x] && !isEye(x, y) && !inLogo(x, y);
    const square = [style.dotStyle, style.cornerStyle, style.cornerDotStyle].every((value) => value !== 'rounded' && value !== 'dots' && value !== 'circle');

    const eyes = [
        [0, 0],
        [count - EYE, 0],
        [0, count - EYE],
    ]
        .map(([x, y]) => eyeFrame(x + margin, y + margin, style.cornerStyle) + eyeDot(x + margin + 2, y + margin + 2, style.cornerDotStyle))
        .join('');

    const parts = [
        `<svg xmlns="http://www.w3.org/2000/svg" width="${size}" height="${size}" viewBox="0 0 ${total} ${total}"${square ? ' shape-rendering="crispEdges"' : ''}>`,
        transparent ? null : `<rect width="${total}" height="${total}" fill="${background}"/>`,
        `<path fill="${foreground}" d="${dataModules(count, margin, isDark, style.dotStyle)}"/>`,
        `<path fill="${foreground}" fill-rule="evenodd" d="${eyes}"/>`,
    ];

    if (logoBox) {
        const position = logoBox.start + margin;
        const width = logoBox.end - logoBox.start;
        const padding = Math.max(0.5, width * 0.08);

        if (!transparent) {
            parts.push(`<rect x="${position}" y="${position}" width="${width}" height="${width}" rx="${round(width * 0.12)}" fill="${background}"/>`);
        }

        parts.push(
            `<image x="${round(position + padding)}" y="${round(position + padding)}" width="${round(width - padding * 2)}" height="${round(width - padding * 2)}" preserveAspectRatio="xMidYMid meet" href="${escapeAttribute(logo)}"/>`,
        );
    }

    return [...parts.filter(Boolean), '</svg>'].join('\n');
}

/** The data modules as one path, in the chosen dot style. */
function dataModules(count, margin, isDark, dotStyle) {
    const path = [];

    for (let y = 0; y < count; y++) {
        for (let x = 0; x < count; x++) {
            if (!isDark(x, y)) {
                continue;
            }

            const left = x + margin;
            const top = y + margin;

            if (dotStyle === 'dots') {
                path.push(circle(left + 0.5, top + 0.5, 0.45));
            } else if (dotStyle === 'rounded') {
                path.push(roundedModule(left, top, isDark(x, y - 1), isDark(x + 1, y), isDark(x, y + 1), isDark(x - 1, y)));
            } else {
                // Square: one rectangle per horizontal run keeps the file small.
                const start = x;

                while (isDark(x + 1, y)) {
                    x++;
                }

                path.push(`M${start + margin} ${top}h${x - start + 1}v1H${start + margin}z`);
            }
        }
    }

    return path.join('');
}

/** A module whose outer corners are rounded wherever it has no neighbor on either side, so groups read as smooth shapes. */
function roundedModule(x, y, top, right, bottom, left) {
    const radius = 0.5;
    const topLeft = !top && !left ? radius : 0;
    const topRight = !top && !right ? radius : 0;
    const bottomRight = !bottom && !right ? radius : 0;
    const bottomLeft = !bottom && !left ? radius : 0;
    const arc = (r, dx, dy) => (r ? `a${r} ${r} 0 0 1 ${dx} ${dy}` : '');

    return [
        `M${x + topLeft} ${y}`,
        `H${x + 1 - topRight}`,
        arc(topRight, topRight, topRight),
        `V${y + 1 - bottomRight}`,
        arc(bottomRight, -bottomRight, bottomRight),
        `H${x + bottomLeft}`,
        arc(bottomLeft, -bottomLeft, -bottomLeft),
        `V${y + topLeft}`,
        arc(topLeft, topLeft, -topLeft),
        'z',
    ].join('');
}

/** The 7 × 7 outer ring of an eye; the inner hole is cut out by the even-odd fill rule. */
function eyeFrame(x, y, style) {
    if (style === 'circle') {
        return circle(x + 3.5, y + 3.5, 3.5) + circle(x + 3.5, y + 3.5, 2.5);
    }

    if (style === 'rounded') {
        return roundedRect(x, y, 7, 2) + roundedRect(x + 1, y + 1, 5, 1.2);
    }

    return roundedRect(x, y, 7, 0) + roundedRect(x + 1, y + 1, 5, 0);
}

/** The 3 × 3 center of an eye. */
function eyeDot(x, y, style) {
    if (style === 'circle') {
        return circle(x + 1.5, y + 1.5, 1.5);
    }

    return roundedRect(x, y, 3, style === 'rounded' ? 0.9 : 0);
}

function roundedRect(x, y, width, radius) {
    if (radius === 0) {
        return `M${x} ${y}h${width}v${width}h-${width}z`;
    }

    const side = round(width - radius * 2);

    return `M${round(x + radius)} ${y}h${side}a${radius} ${radius} 0 0 1 ${radius} ${radius}v${side}a${radius} ${radius} 0 0 1 -${radius} ${radius}h-${side}a${radius} ${radius} 0 0 1 -${radius} -${radius}v-${side}a${radius} ${radius} 0 0 1 ${radius} -${radius}z`;
}

function circle(cx, cy, radius) {
    return `M${round(cx - radius)} ${round(cy)}a${radius} ${radius} 0 1 0 ${round(radius * 2)} 0a${radius} ${radius} 0 1 0 -${round(radius * 2)} 0z`;
}

/** Square area in the middle, in modules, that the logo covers; centered on the module grid. */
function logoArea(count, percent) {
    let width = Math.round((count * percent) / 100);

    if ((count - width) % 2 !== 0) {
        width++;
    }

    const start = (count - width) / 2;

    return { start, end: start + width };
}

/** Rasterize the SVG on a canvas at its own size. */
async function toPngDataUrl(svg, size) {
    const image = new Image();

    image.src = svgDataUrl(svg);
    await image.decode();

    const canvas = Object.assign(document.createElement('canvas'), { width: size, height: size });

    canvas.getContext('2d').drawImage(image, 0, 0, size, size);

    return canvas.toDataURL('image/png');
}

function svgDataUrl(svg) {
    return `data:image/svg+xml;charset=utf-8,${encodeURIComponent(svg)}`;
}

export function color(value, fallback, t) {
    const text = String(value ?? '').trim();

    if (text === '') {
        return fallback;
    }

    const hex = text.startsWith('#') ? text : `#${text}`;

    if (!HEX_COLOR.test(hex)) {
        throw new Error(t('invalid_color', { value: text }));
    }

    return hex.toLowerCase();
}

export function clamp(value, min, max, fallback) {
    const number = Math.round(Number(value));

    return Number.isFinite(number) && value !== '' ? Math.min(max, Math.max(min, number)) : fallback;
}

function round(value) {
    return Math.round(value * 1000) / 1000;
}

function escapeAttribute(value) {
    return value.replaceAll('&', '&amp;').replaceAll('"', '&quot;').replaceAll('<', '&lt;');
}
