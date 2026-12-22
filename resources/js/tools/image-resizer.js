/**
 * Resizes an image to a width and/or height in the browser. A size of 0 is
 * worked out from the other one so the image keeps its proportions; with both
 * set, "keep_ratio" fits the image inside that box and "stretch" fills it.
 */
import { assertSize, createCanvas, decodeImage, describe, encodeCanvas, FORMATS, sameFormat } from '../lib/image.js';

export { downloadBlob } from '../lib/image.js';

/**
 * @returns {{ width: number, height: number } | null}  New size, or null when neither width nor height is set.
 */
export function targetSize(sourceWidth, sourceHeight, width, height, fit) {
    const wanted = { width: Math.max(0, Math.round(Number(width) || 0)), height: Math.max(0, Math.round(Number(height) || 0)) };

    if (wanted.width === 0 && wanted.height === 0) {
        return null;
    }

    if (wanted.width > 0 && wanted.height > 0) {
        if (fit === 'stretch') {
            return wanted;
        }

        const scale = Math.min(wanted.width / sourceWidth, wanted.height / sourceHeight);

        return { width: Math.max(1, Math.round(sourceWidth * scale)), height: Math.max(1, Math.round(sourceHeight * scale)) };
    }

    return wanted.width > 0
        ? { width: wanted.width, height: Math.max(1, Math.round((sourceHeight * wanted.width) / sourceWidth)) }
        : { width: Math.max(1, Math.round((sourceWidth * wanted.height) / sourceHeight)), height: wanted.height };
}

/** Halves the image step by step on big reductions, which looks much sharper than one large jump. */
function drawScaled(image, width, height, background) {
    let source = image;
    let sourceWidth = image.naturalWidth;
    let sourceHeight = image.naturalHeight;

    while (sourceWidth / 2 > width && sourceHeight / 2 > height) {
        const step = createCanvas(Math.round(sourceWidth / 2), Math.round(sourceHeight / 2));

        step.context.drawImage(source, 0, 0, step.canvas.width, step.canvas.height);
        [source, sourceWidth, sourceHeight] = [step.canvas, step.canvas.width, step.canvas.height];
    }

    const { canvas, context } = createCanvas(width, height, background);

    context.drawImage(source, 0, 0, width, height);

    return canvas;
}

export async function transform(input, { width, height, fit }, { t }) {
    const image = await decodeImage(input, t);
    const size = targetSize(image.naturalWidth, image.naturalHeight, width, height, fit);

    if (size === null) {
        throw new Error(t('size_required'));
    }

    assertSize(size.width, size.height, t);

    const mime = sameFormat(input);
    const canvas = drawScaled(image, size.width, size.height, mime === FORMATS.jpeg ? '#ffffff' : null);
    const result = encodeCanvas(canvas, mime, 92);

    return {
        output: result.output,
        preview: {
            src: result.output,
            details: describe(result.mime, size.width, size.height, result.bytes, t('original_size', { size: `${image.naturalWidth} × ${image.naturalHeight}` })),
        },
    };
}
