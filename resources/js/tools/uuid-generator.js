import { toHex } from '../lib/text.js';

const CROCKFORD = '0123456789ABCDEFGHJKMNPQRSTVWXYZ';

function formatUuid(bytes) {
    const hex = toHex(bytes);

    return `${hex.slice(0, 8)}-${hex.slice(8, 12)}-${hex.slice(12, 16)}-${hex.slice(16, 20)}-${hex.slice(20)}`;
}

/**
 * RFC 9562 version 4. Built from getRandomValues rather than
 * crypto.randomUUID(), which only exists on HTTPS pages.
 */
function uuidV4() {
    const bytes = crypto.getRandomValues(new Uint8Array(16));

    bytes[6] = (bytes[6] & 0x0f) | 0x40;
    bytes[8] = (bytes[8] & 0x3f) | 0x80;

    return formatUuid(bytes);
}

/**
 * RFC 9562 version 7: 48-bit Unix milliseconds, then random bits.
 */
function uuidV7() {
    const bytes = crypto.getRandomValues(new Uint8Array(16));
    const timestamp = BigInt(Date.now());

    for (let index = 0; index < 6; index++) {
        bytes[index] = Number((timestamp >> BigInt(8 * (5 - index))) & 0xffn);
    }

    bytes[6] = (bytes[6] & 0x0f) | 0x70;
    bytes[8] = (bytes[8] & 0x3f) | 0x80;

    return formatUuid(bytes);
}

/**
 * ULID: 10 characters of timestamp and 16 of randomness, Crockford Base32.
 */
function ulid() {
    let time = Date.now();
    let timePart = '';

    for (let index = 0; index < 10; index++) {
        timePart = CROCKFORD.charAt(time % 32) + timePart;
        time = Math.floor(time / 32);
    }

    const randomPart = Array.from(crypto.getRandomValues(new Uint8Array(16)), (byte) => CROCKFORD.charAt(byte % 32)).join('');

    return timePart + randomPart;
}

const GENERATORS = {
    v4: uuidV4,
    v7: uuidV7,
    ulid,
};

export function transform(input, { version, count, uppercase }) {
    const total = Math.min(Math.max(Math.trunc(Number(count)) || 1, 1), 500);
    const generate = GENERATORS[version] ?? GENERATORS.v4;
    const values = Array.from({ length: total }, generate);

    return values.map((value) => (uppercase ? value.toUpperCase() : value.toLowerCase())).join('\n');
}
