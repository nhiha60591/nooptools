/**
 * Two-factor (TOTP, RFC 6238) codes from 2FA secrets, computed in the browser
 * with Web Crypto. Each line is a Base32 secret (spaces allowed) or an
 * otpauth://totp/… URI; URI parameters override the options.
 */

const BASE32_ALPHABET = 'ABCDEFGHIJKLMNOPQRSTUVWXYZ234567';

const ALGORITHMS = { sha1: 'SHA-1', sha256: 'SHA-256', sha512: 'SHA-512' };

/** The workspace re-runs the tool this often (ms) so codes and countdowns stay current. */
export const refreshEvery = 1000;

/**
 * Decode RFC 4648 Base32, ignoring case, spaces, hyphens and padding.
 *
 * @returns {Uint8Array|null}  null when the text is not Base32.
 */
export function base32Decode(text) {
    const clean = text.toUpperCase().replace(/[\s-]/g, '').replace(/=+$/, '');

    if (clean === '' || [...clean].some((character) => !BASE32_ALPHABET.includes(character))) {
        return null;
    }

    const bytes = [];
    let buffer = 0;
    let bits = 0;

    for (const character of clean) {
        buffer = (buffer << 5) | BASE32_ALPHABET.indexOf(character);
        bits += 5;

        if (bits >= 8) {
            bits -= 8;
            bytes.push((buffer >> bits) & 0xff);
        }
    }

    return new Uint8Array(bytes);
}

/**
 * HOTP value (RFC 4226) for a counter.
 *
 * @param {Uint8Array} key
 * @param {number} counter
 * @param {{ digits: number, algorithm: string }} settings
 */
export async function hotp(key, counter, { digits, algorithm }) {
    const message = new Uint8Array(8);
    let rest = counter;

    for (let index = 7; index >= 0; index--) {
        message[index] = rest % 256;
        rest = Math.floor(rest / 256);
    }

    const cryptoKey = await crypto.subtle.importKey('raw', key, { name: 'HMAC', hash: ALGORITHMS[algorithm] ?? 'SHA-1' }, false, ['sign']);
    const hash = new Uint8Array(await crypto.subtle.sign('HMAC', cryptoKey, message));
    const offset = hash[hash.length - 1] & 0x0f;
    const binary = ((hash[offset] & 0x7f) << 24) | (hash[offset + 1] << 16) | (hash[offset + 2] << 8) | hash[offset + 3];

    return String(binary % 10 ** digits).padStart(digits, '0');
}

/** "123456" → "123 456", "12345678" → "1234 5678". */
export function groupDigits(code) {
    const half = Math.ceil(code.length / 2);

    return `${code.slice(0, half)} ${code.slice(half)}`;
}

/** Short, safe label for a secret without an account name: its first and last 4 characters. */
function maskSecret(secret) {
    const clean = secret.replace(/[\s-]/g, '').toUpperCase();

    return clean.length <= 8 ? clean : `${clean.slice(0, 4)}…${clean.slice(-4)}`;
}

/**
 * Read one input line into a secret, label and settings.
 *
 * @returns {{ key: Uint8Array, label: string, digits: number, period: number, algorithm: string }}
 */
export function parseLine(line, options, t) {
    const defaults = {
        digits: parseInt(options.digits, 10) || 6,
        period: Math.max(parseInt(options.period, 10) || 30, 1),
        algorithm: options.algorithm in ALGORITHMS ? options.algorithm : 'sha1',
    };

    if (!/^otpauth:/i.test(line)) {
        const key = base32Decode(line);

        if (key === null) {
            throw new Error(t('invalid_secret', { value: maskSecret(line) }));
        }

        return { key, label: maskSecret(line), ...defaults };
    }

    let uri;

    try {
        uri = new URL(line);
    } catch {
        throw new Error(t('invalid_uri'));
    }

    if (uri.hostname.toLowerCase() !== 'totp') {
        throw new Error(t('hotp_unsupported'));
    }

    const secret = uri.searchParams.get('secret') ?? '';
    const key = base32Decode(secret);

    if (key === null) {
        throw new Error(t('invalid_secret', { value: maskSecret(secret) || 'otpauth' }));
    }

    const name = decodeURIComponent(uri.pathname.replace(/^\/+/, ''));
    const issuer = uri.searchParams.get('issuer');
    const algorithm = (uri.searchParams.get('algorithm') ?? '').toLowerCase().replace('-', '');

    return {
        key,
        label: issuer && !name.startsWith(`${issuer}:`) ? `${issuer}: ${name}` : name || maskSecret(secret),
        digits: Math.min(Math.max(parseInt(uri.searchParams.get('digits'), 10) || defaults.digits, 6), 10),
        period: Math.max(parseInt(uri.searchParams.get('period'), 10) || defaults.period, 1),
        algorithm: algorithm in ALGORITHMS ? algorithm : defaults.algorithm,
    };
}

export async function transform(input, options, { t }, now = Date.now()) {
    if (!globalThis.crypto?.subtle) {
        throw new Error(t('needs_https'));
    }

    const lines = input.split('\n').map((line) => line.trim()).filter((line) => line !== '');
    const items = [];

    for (const line of lines) {
        const { key, label, digits, period, algorithm } = parseLine(line, options, t);
        const seconds = Math.floor(now / 1000);
        const counter = Math.floor(seconds / period);
        const code = await hotp(key, counter, { digits, algorithm });
        const next = await hotp(key, counter + 1, { digits, algorithm });

        items.push({ label, code, display: groupDigits(code), next: groupDigits(next), remaining: period - (seconds % period), period });
    }

    return { output: items.map((item) => item.code).join('\n'), preview: { items } };
}
