/**
 * Rotates an image by quarter turns and flips it horizontally or vertically,
 * in the browser. The flips apply to the rotated image as you see it.
 */
import { createCanvas, decodeImage, describe, encodeCanvas, FORMATS, sameFormat } from '../lib/image.js';

export { downloadBlob } from '../lib/image.js';

/** Clockwise degrees by "rotate" choice. */
export const ROTATIONS = { rotate_0: 0, rotate_90: 90, rotate_180: 180, rotate_270: 270 };

export async function transform(input, { rotate, flip_horizontal: flipHorizontal, flip_vertical: flipVertical }, { t }) {
    const image = await decodeImage(input, t);
    const { naturalWidth: width, naturalHeight: height } = image;
    const degrees = ROTATIONS[rotate] ?? 0;
    const sideways = degrees % 180 !== 0;
    const mime = sameFormat(input);

    const { canvas, context } = createCanvas(sideways ? height : width, sideways ? width : height, mime === FORMATS.jpeg ? '#ffffff' : null);

    context.translate(canvas.width / 2, canvas.height / 2);
    context.scale(flipHorizontal === true ? -1 : 1, flipVertical === true ? -1 : 1);
    context.rotate((degrees * Math.PI) / 180);
    context.drawImage(image, -width / 2, -height / 2, width, height);

    const result = encodeCanvas(canvas, mime, 92);

    return {
        output: result.output,
        preview: { src: result.output, details: describe(result.mime, canvas.width, canvas.height, result.bytes) },
    };
}
