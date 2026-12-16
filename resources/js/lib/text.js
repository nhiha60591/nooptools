/**
 * Shared helpers for tool modules.
 */

/**
 * Indent option value ("2", "4" or "tab") to the string used per level.
 *
 * @param {string} indent
 * @returns {string}
 */
export function indentString(indent) {
    return indent === 'tab' ? '\t' : ' '.repeat(Number(indent) || 2);
}

/**
 * Encode a string as UTF-8 bytes.
 *
 * @param {string} text
 * @returns {Uint8Array}
 */
export function utf8Bytes(text) {
    return new TextEncoder().encode(text);
}

/**
 * @param {Uint8Array} bytes
 * @returns {string}
 */
export function toHex(bytes) {
    return Array.from(bytes, (byte) => byte.toString(16).padStart(2, '0')).join('');
}

/**
 * Decode base64 or base64url text into bytes. Throws on invalid input.
 *
 * @param {string} text
 * @returns {Uint8Array}
 */
export function base64ToBytes(text) {
    let normalized = text.replace(/\s+/g, '').replace(/-/g, '+').replace(/_/g, '/');

    if (/[^A-Za-z0-9+/=]/.test(normalized) || normalized.length % 4 === 1) {
        throw new Error('Invalid Base64');
    }

    normalized = normalized.padEnd(normalized.length + ((4 - (normalized.length % 4)) % 4), '=');

    return Uint8Array.from(atob(normalized), (char) => char.charCodeAt(0));
}

/**
 * @param {Uint8Array} bytes
 * @returns {string}
 */
export function bytesToBase64(bytes) {
    let binary = '';

    for (let index = 0; index < bytes.length; index += 0x8000) {
        binary += String.fromCharCode(...bytes.subarray(index, index + 0x8000));
    }

    return btoa(binary);
}

/**
 * Strictly decode UTF-8 bytes. Throws when the bytes are not valid UTF-8.
 *
 * @param {Uint8Array} bytes
 * @returns {string}
 */
export function decodeUtf8(bytes) {
    return new TextDecoder('utf-8', { fatal: true }).decode(bytes);
}

/**
 * Load an image source to read its natural size. Rejects when the browser cannot decode it.
 *
 * @param {string} src
 * @returns {Promise<{ width: number, height: number }>}
 */
export function imageSize(src) {
    return new Promise((resolve, reject) => {
        const image = new Image();

        image.onload = () => resolve({ width: image.naturalWidth, height: image.naturalHeight });
        image.onerror = () => reject(new Error('Image could not be decoded'));
        image.src = src;
    });
}

/**
 * @param {number} bytes
 * @returns {string}
 */
export function formatBytes(bytes) {
    if (bytes < 1024) {
        return `${bytes} B`;
    }

    return bytes < 1024 * 1024 ? `${(bytes / 1024).toFixed(1)} KB` : `${(bytes / 1024 / 1024).toFixed(1)} MB`;
}
