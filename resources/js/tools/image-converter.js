/**
 * Converts an image to PNG, JPG or WebP in the browser. JPG has no
 * transparency, so transparent areas are filled with the background color.
 */
import { createCanvas, decodeImage, describe, encodeCanvas, FORMATS } from '../lib/image.js';

export { downloadBlob } from '../lib/image.js';

export async function transform(input, { format, quality, background }, { t }) {
    const image = await decodeImage(input, t);
    const { naturalWidth: width, naturalHeight: height } = image;
    const mime = FORMATS[format] ?? FORMATS.png;

    const { canvas, context } = createCanvas(width, height, mime === FORMATS.jpeg ? background : null);

    context.drawImage(image, 0, 0, width, height);

    const result = encodeCanvas(canvas, mime, quality);

    return {
        output: result.output,
        preview: {
            src: result.output,
            details: describe(result.mime, width, height, result.bytes, result.mime === mime ? null : t('format_unsupported')),
        },
    };
}
