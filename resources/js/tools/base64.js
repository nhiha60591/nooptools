import { base64ToBytes, bytesToBase64, decodeUtf8, utf8Bytes } from '../lib/text.js';

export function transform(input, { mode, url_safe: urlSafe }, { t }) {
    if (mode === 'decode') {
        try {
            return decodeUtf8(base64ToBytes(input));
        } catch {
            throw new Error(t('invalid'));
        }
    }

    const encoded = bytesToBase64(utf8Bytes(input));

    return urlSafe ? encoded.replace(/\+/g, '-').replace(/\//g, '_').replace(/=+$/, '') : encoded;
}
