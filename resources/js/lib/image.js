/**
 * Shared helpers for the in-browser image tools (compressor, resizer,
 * converter, rotator). The input is the picked image as a data URL; the
 * result is drawn on a canvas and encoded again, so nothing is uploaded.
 */
import { formatBytes } from './text.js';

/** MIME types by output format choice. */
export const FORMATS = { png: 'image/png', jpeg: 'image/jpeg', webp: 'image/webp' };

const EXTENSIONS = { 'image/png': 'png', 'image/jpeg': 'jpg', 'image/webp': 'webp' };

/** Longest side a result may have; browsers refuse larger canvases. */
export const MAX_SIDE = 10000;

/** @type {{ input: string, image: Promise<HTMLImageElement> } | null} */
let cached = null;

/**
 * Decoded image for the input, cached so changing an option only re-draws.
 *
 * @returns {Promise<HTMLImageElement>}
 */
export function decodeImage(dataUrl, t) {
    if (cached?.input !== dataUrl) {
        const image = new Promise((resolve, reject) => {
            const element = new Image();

            element.onload = () => (element.naturalWidth > 0 ? resolve(element) : reject(new Error(t('unsupported'))));
            element.onerror = () => reject(new Error(t('unsupported')));
            element.src = dataUrl;
        });

        cached = { input: dataUrl, image };
    }

    return cached.image;
}

/** MIME type a data URL declares, e.g. "image/png". */
export function mimeOf(dataUrl) {
    return /^data:([^;,]+)/.exec(dataUrl)?.[1]?.toLowerCase() ?? '';
}

/** Size in bytes of the file a base64 data URL holds. */
export function dataUrlBytes(dataUrl) {
    const base64 = dataUrl.slice(dataUrl.indexOf(',') + 1);

    return Math.floor((base64.length * 3) / 4) - (base64.endsWith('==') ? 2 : base64.endsWith('=') ? 1 : 0);
}

/** Output MIME type that keeps the input's format when a canvas can write it, else PNG. */
export function sameFormat(dataUrl) {
    const mime = mimeOf(dataUrl);

    return Object.values(FORMATS).includes(mime) ? mime : FORMATS.png;
}

/** A canvas of the given size with high-quality smoothing, optionally filled with a background color. */
export function createCanvas(width, height, background = null) {
    const canvas = Object.assign(document.createElement('canvas'), { width, height });
    const context = canvas.getContext('2d');

    context.imageSmoothingEnabled = true;
    context.imageSmoothingQuality = 'high';

    if (background) {
        context.fillStyle = /^#[0-9a-f]{6}$/i.test(String(background)) ? background : '#ffffff';
        context.fillRect(0, 0, width, height);
    }

    return { canvas, context };
}

/**
 * Encodes a canvas. A browser that cannot write the type (e.g. WebP in older Safari) falls back to PNG,
 * so the returned mime is what was actually written.
 *
 * @param {number} quality  1–100, used by JPEG and WebP.
 * @returns {{ output: string, mime: string, bytes: number }}
 */
export function encodeCanvas(canvas, mime, quality = 92) {
    const output = canvas.toDataURL(mime, Math.min(100, Math.max(1, Number(quality) || 92)) / 100);

    return { output, mime: mimeOf(output), bytes: dataUrlBytes(output) };
}

/** "WEBP · 800 × 600 · 120.4 KB" for the preview corner. */
export function describe(mime, width, height, bytes, ...extra) {
    return [EXTENSIONS[mime]?.toUpperCase() ?? mime, `${width} × ${height}`, formatBytes(bytes), ...extra].filter(Boolean).join(' · ');
}

/** Download the image file itself rather than its data URL as text. */
export function downloadBlob(output) {
    const [header, base64] = output.split(',');
    const binary = atob(base64);
    const mime = mimeOf(output);

    return {
        blob: new Blob([Uint8Array.from(binary, (character) => character.charCodeAt(0))], { type: mime || header.slice(5) }),
        extension: EXTENSIONS[mime] ?? 'png',
    };
}

/** Rejects results the browser could not draw. */
export function assertSize(width, height, t) {
    if (width > MAX_SIDE || height > MAX_SIDE) {
        throw new Error(t('too_large', { max: MAX_SIDE }));
    }
}
