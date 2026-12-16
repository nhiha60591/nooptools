import { decodeUtf8 } from '../lib/text.js';

/**
 * Text to and from binary, hex and octal bytes (UTF-8), or decimal codes.
 * Decimal uses Unicode code points, which are the ASCII codes for plain English text.
 */
const FORMATS = {
    binary: { radix: 2, width: 8, pattern: /^[01]+$/ },
    octal: { radix: 8, width: 3, pattern: /^[0-7]+$/ },
    hex: { radix: 16, width: 2, pattern: /^[0-9a-f]+$/i },
    decimal: { radix: 10, width: 0, pattern: /^\d+$/ },
};

function encode(text, format) {
    const { radix, width } = FORMATS[format];
    const values = format === 'decimal' ? [...text].map((char) => char.codePointAt(0)) : new TextEncoder().encode(text);

    return Array.from(values, (value) => value.toString(radix).padStart(width, '0')).join(' ');
}

function tokens(input, format) {
    const { width, pattern } = FORMATS[format];
    const compact = input.replace(/0x|0b/gi, ' ').trim();
    let parts = compact.split(/[\s,;]+/).filter(Boolean);

    // A run with no separators, like 0100100001101001, is split into whole bytes.
    if (parts.length === 1 && width > 0 && parts[0].length > width && parts[0].length % width === 0) {
        parts = parts[0].match(new RegExp(`.{${width}}`, 'g'));
    }

    return parts.map((part) => ({ part, valid: pattern.test(part) }));
}

function decode(input, format, t) {
    const { radix } = FORMATS[format];
    const values = tokens(input, format).map(({ part, valid }) => {
        const value = parseInt(part, radix);

        if (!valid || Number.isNaN(value)) {
            throw new Error(t('invalid_token', { token: part }));
        }

        return value;
    });

    if (format === 'decimal') {
        try {
            return String.fromCodePoint(...values);
        } catch {
            throw new Error(t('invalid_token', { token: values.find((value) => value > 0x10ffff) }));
        }
    }

    const tooBig = values.find((value) => value > 255);

    if (tooBig !== undefined) {
        throw new Error(t('byte_range', { token: tooBig.toString(radix) }));
    }

    try {
        return decodeUtf8(Uint8Array.from(values));
    } catch {
        return String.fromCharCode(...values);
    }
}

export function transform(input, { mode, format }, { t }) {
    return mode === 'encode' ? encode(input, format) : decode(input, format, t);
}
