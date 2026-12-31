/**
 * Crops an image in the browser. The crop box lives in the options, in image
 * pixels; the crop stage (tools/partials/crop-stage) drags it with the helpers below.
 *
 * @typedef {{ x: number, y: number, width: number, height: number }} Box
 * @typedef {{ width: number, height: number }} Size
 */
import { createCanvas, decodeImage, describe, encodeCanvas, FORMATS, sameFormat } from '../lib/image.js';

export { downloadBlob } from '../lib/image.js';

/** Width ÷ height by "aspect" choice; a free crop has none. */
export const RATIOS = { square: 1, '4:3': 4 / 3, '3:2': 3 / 2, '16:9': 16 / 9, '4:5': 4 / 5, '9:16': 9 / 16 };

const clamp = (value, min, max) => Math.min(Math.max(value, min), max);

/** The options as whole pixels inside the image; a width or height of 0 reaches to the edge. @returns {Box} */
export function cropBox(options, image) {
    const pixels = (value) => Math.max(0, Math.round(Number(value) || 0));
    const x = Math.min(pixels(options.crop_x), image.width - 1);
    const y = Math.min(pixels(options.crop_y), image.height - 1);

    return {
        x,
        y,
        width: Math.min(pixels(options.width) || image.width, image.width - x),
        height: Math.min(pixels(options.height) || image.height, image.height - y),
    };
}

/** Largest box of a ratio that fits in the image, centered; the whole image without one. @returns {Box} */
export function centeredBox(image, ratio) {
    const width = ratio ? Math.min(image.width, image.height * ratio) : image.width;
    const height = ratio ? width / ratio : image.height;

    return { x: (image.width - width) / 2, y: (image.height - height) / 2, width, height };
}

/** @returns {Box} */
export function moveBox(box, dx, dy, image) {
    return { ...box, x: clamp(box.x + dx, 0, image.width - box.width), y: clamp(box.y + dy, 0, image.height - box.height) };
}

/**
 * Drags a corner ("nw", "ne", "sw", "se"); the opposite corner stays in place.
 *
 * @returns {Box}
 */
export function resizeBox(box, corner, dx, dy, image, ratio) {
    const west = corner.includes('w');
    const north = corner.includes('n');
    const anchorX = west ? box.x + box.width : box.x;
    const anchorY = north ? box.y + box.height : box.y;
    const roomX = west ? anchorX : image.width - anchorX;
    const roomY = north ? anchorY : image.height - anchorY;

    let width = clamp(box.width + (west ? -dx : dx), 1, roomX);
    let height = clamp(box.height + (north ? -dy : dy), 1, roomY);

    if (ratio) {
        width = Math.min(Math.max(width, height * ratio), roomX, roomY * ratio);
        height = width / ratio;
    }

    return { x: west ? anchorX - width : anchorX, y: north ? anchorY - height : anchorY, width, height };
}

export async function transform(input, options, { t }) {
    const image = await decodeImage(input, t);
    const box = cropBox(options, { width: image.naturalWidth, height: image.naturalHeight });
    const mime = sameFormat(input);
    const { canvas, context } = createCanvas(box.width, box.height, mime === FORMATS.jpeg ? '#ffffff' : null);

    context.drawImage(image, box.x, box.y, box.width, box.height, 0, 0, box.width, box.height);

    const result = encodeCanvas(canvas, mime, 92);

    return {
        output: result.output,
        preview: {
            src: result.output,
            details: describe(result.mime, box.width, box.height, result.bytes, t('original_size', { size: `${image.naturalWidth} × ${image.naturalHeight}` })),
        },
    };
}
