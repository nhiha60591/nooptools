import { base64ToBytes, bytesToBase64 } from '../lib/text.js';

/**
 * AES-256-GCM with a key derived from the password by PBKDF2-SHA-256.
 * The output is Base64 of: salt (16 bytes) + IV (12 bytes) + ciphertext and tag.
 */
const ITERATIONS = 250_000;
const SALT_BYTES = 16;
const IV_BYTES = 12;

async function deriveKey(password, salt) {
    const material = await crypto.subtle.importKey('raw', new TextEncoder().encode(password), 'PBKDF2', false, ['deriveKey']);

    return crypto.subtle.deriveKey(
        { name: 'PBKDF2', salt, iterations: ITERATIONS, hash: 'SHA-256' },
        material,
        { name: 'AES-GCM', length: 256 },
        false,
        ['encrypt', 'decrypt'],
    );
}

async function encrypt(text, password) {
    const salt = crypto.getRandomValues(new Uint8Array(SALT_BYTES));
    const iv = crypto.getRandomValues(new Uint8Array(IV_BYTES));
    const key = await deriveKey(password, salt);
    const ciphertext = new Uint8Array(await crypto.subtle.encrypt({ name: 'AES-GCM', iv }, key, new TextEncoder().encode(text)));

    return bytesToBase64(new Uint8Array([...salt, ...iv, ...ciphertext]));
}

async function decrypt(text, password, t) {
    let bytes;

    try {
        bytes = base64ToBytes(text.trim());
    } catch {
        throw new Error(t('invalid'));
    }

    if (bytes.length <= SALT_BYTES + IV_BYTES) {
        throw new Error(t('invalid'));
    }

    const key = await deriveKey(password, bytes.subarray(0, SALT_BYTES));

    try {
        const plain = await crypto.subtle.decrypt({ name: 'AES-GCM', iv: bytes.subarray(SALT_BYTES, SALT_BYTES + IV_BYTES) }, key, bytes.subarray(SALT_BYTES + IV_BYTES));

        return new TextDecoder().decode(plain);
    } catch {
        throw new Error(t('wrong_password'));
    }
}

export function transform(input, { mode, password }, { t }) {
    if (!globalThis.crypto?.subtle) {
        throw new Error(t('unsupported'));
    }

    if (!password) {
        throw new Error(t('password_required'));
    }

    return mode === 'decrypt' ? decrypt(input, password, t) : encrypt(input, password);
}
