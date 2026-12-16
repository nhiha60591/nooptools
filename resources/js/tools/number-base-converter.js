/**
 * Convert integers between binary, octal, decimal and hexadecimal with BigInt,
 * so long values keep every digit. Each line of input is one number.
 */
const BASES = {
    binary: { radix: 2, prefix: '0b', digits: /^[01]+$/ },
    octal: { radix: 8, prefix: '0o', digits: /^[0-7]+$/ },
    decimal: { radix: 10, prefix: '', digits: /^\d+$/ },
    hex: { radix: 16, prefix: '0x', digits: /^[0-9a-f]+$/i },
};

/** Guess the base from a 0b / 0o / 0x prefix, or from the digits used. */
function detectBase(text) {
    const prefixed = Object.entries(BASES).find(([, base]) => base.prefix && text.toLowerCase().startsWith(base.prefix));

    if (prefixed) {
        return prefixed[0];
    }

    if (/^\d+$/.test(text)) {
        return 'decimal';
    }

    return /^[0-9a-f]+$/i.test(text) ? 'hex' : null;
}

function parse(line, from, t) {
    let text = line.trim().replace(/[\s_]/g, '');
    const negative = text.startsWith('-');

    text = text.replace(/^[-+]/, '');

    const baseName = from === 'auto' ? detectBase(text) : from;
    const base = BASES[baseName];

    if (base?.prefix && text.toLowerCase().startsWith(base.prefix)) {
        text = text.slice(2);
    }

    if (!base || !base.digits.test(text)) {
        throw new Error(t('invalid', { value: line.trim() }));
    }

    const value = [...text.toLowerCase()].reduce((total, digit) => total * BigInt(base.radix) + BigInt(parseInt(digit, 16)), 0n);

    return negative ? -value : value;
}

function format(value, radix, uppercase) {
    const text = (value < 0n ? -value : value).toString(radix);
    const grouped = radix === 2 ? text.padStart(Math.ceil(text.length / 4) * 4, '0').replace(/(.{4})(?!$)/g, '$1 ') : text;

    return (value < 0n ? '-' : '') + (uppercase ? grouped.toUpperCase() : grouped);
}

export function transform(input, { from, uppercase }, { t }) {
    return input
        .split('\n')
        .filter((line) => line.trim() !== '')
        .map((line) => {
            const value = parse(line, from, t);

            return [
                `${t('decimal')}: ${format(value, 10, false)}`,
                `${t('hex')}: ${format(value, 16, uppercase)}`,
                `${t('binary')}: ${format(value, 2, false)}`,
                `${t('octal')}: ${format(value, 8, false)}`,
            ].join('\n');
        })
        .join('\n\n');
}
