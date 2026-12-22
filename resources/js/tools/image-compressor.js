/**
 * Makes an image file smaller by encoding it again as JPEG or WebP at a lower
 * quality, in the browser. "smart" keeps JPEGs as JPEG and turns everything
 * else into WebP, which keeps transparency.
 */
import { formatBytes } from '../lib/text.js';
import { createCanvas, dataUrlBytes, decodeImage, describe, encodeCanvas, FORMATS, mimeOf } from '../lib/image.js';

export { downloadBlob } from '../lib/image.js';

/** Output MIME type for a format choice and the input's own type. */
export function compressedType(format, sourceMime) {
    if (format === 'jpeg' || format === 'webp') {
        return FORMATS[format];
    }

    return sourceMime === FORMATS.jpeg ? FORMATS.jpeg : FORMATS.webp;
}

export async function transform(input, { format, quality }, { t }) {
    const image = await decodeImage(input, t);
    const { naturalWidth: width, naturalHeight: height } = image;
    const sourceMime = mimeOf(input);
    const original = dataUrlBytes(input);
    const mime = compressedType(format, sourceMime);

    const { canvas, context } = createCanvas(width, height, mime === FORMATS.jpeg ? '#ffffff' : null);

    context.drawImage(image, 0, 0, width, height);

    const result = encodeCanvas(canvas, mime, quality);

    if (result.bytes >= original && result.mime === sourceMime) {
        return { output: input, preview: { src: input, details: describe(sourceMime, width, height, original, t('already_small')) } };
    }

    const change = Math.round(((result.bytes - original) / original) * 100);

    return {
        output: result.output,
        preview: {
            src: result.output,
            details: describe(result.mime, width, height, result.bytes, t('size_change', { from: formatBytes(original), percent: `${change > 0 ? '+' : '−'}${Math.abs(change)}%` })),
        },
    };
}
