import { base64ToBytes, formatBytes, imageSize } from '../lib/text.js';

/** Recognize the image type from the first bytes of the file. */
const SIGNATURES = [
    ['image/png', 'png', [0x89, 0x50, 0x4e, 0x47]],
    ['image/jpeg', 'jpg', [0xff, 0xd8, 0xff]],
    ['image/gif', 'gif', [0x47, 0x49, 0x46, 0x38]],
    ['image/webp', 'webp', [0x52, 0x49, 0x46, 0x46]],
    ['image/bmp', 'bmp', [0x42, 0x4d]],
    ['image/x-icon', 'ico', [0x00, 0x00, 0x01, 0x00]],
    ['image/avif', 'avif', [0x00, 0x00, 0x00, null, 0x66, 0x74, 0x79, 0x70, 0x61, 0x76, 0x69, 0x66]],
];

const EXTENSIONS = { 'image/svg+xml': 'svg', 'image/png': 'png', 'image/jpeg': 'jpg', 'image/gif': 'gif', 'image/webp': 'webp', 'image/bmp': 'bmp', 'image/x-icon': 'ico', 'image/avif': 'avif' };

function detectType(bytes) {
    const signature = SIGNATURES.find(([, , magic]) => magic.every((byte, index) => byte === null || bytes[index] === byte));

    if (signature) {
        return signature[0];
    }

    const head = new TextDecoder().decode(bytes.subarray(0, 512)).trimStart();

    return /^(<\?xml[\s\S]*)?<svg[\s>]/i.test(head) || head.startsWith('<svg') ? 'image/svg+xml' : null;
}

function decode(input, t) {
    const text = input.trim();
    const dataUrl = /^data:([^;,]+)?(?:;[^,]*)?;base64,(.*)$/s.exec(text);
    const base64 = dataUrl ? dataUrl[2] : text;
    let bytes;

    try {
        bytes = base64ToBytes(base64);
    } catch {
        throw new Error(t('invalid'));
    }

    const mime = detectType(bytes) ?? dataUrl?.[1];

    if (!mime || !mime.startsWith('image/')) {
        throw new Error(t('not_image'));
    }

    return { bytes, mime };
}

export async function transform(input, options, { t }) {
    const { bytes, mime } = decode(input, t);
    const base64 = input.trim().replace(/^data:[^,]*,/, '').replace(/\s+/g, '');
    const dataUrl = `data:${mime};base64,${base64}`;
    let size;

    try {
        size = await imageSize(dataUrl);
    } catch {
        throw new Error(t('not_image'));
    }

    return {
        output: dataUrl,
        preview: { src: dataUrl, details: `${mime} · ${size.width} × ${size.height} · ${formatBytes(bytes.length)}` },
    };
}

/** Download the decoded image file rather than the data URL text. */
export function downloadBlob(output) {
    const { bytes, mime } = decode(output, (key) => key);

    return { blob: new Blob([bytes], { type: mime }), extension: EXTENSIONS[mime] ?? 'img' };
}
