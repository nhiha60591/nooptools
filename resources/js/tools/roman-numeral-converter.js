/**
 * Numbers ↔ Roman numerals (1–3999). Dates such as 12/25/2020 or 2020-12-25
 * are converted part by part, keeping the separators: XII/XXV/MMXX.
 */
const NUMERALS = [[1000, 'M'], [900, 'CM'], [500, 'D'], [400, 'CD'], [100, 'C'], [90, 'XC'], [50, 'L'], [40, 'XL'], [10, 'X'], [9, 'IX'], [5, 'V'], [4, 'IV'], [1, 'I']];

function toRoman(number, t) {
    if (number < 1 || number > 3999) {
        throw new Error(t('range', { value: number }));
    }

    let rest = number;

    return NUMERALS.reduce((text, [value, symbol]) => {
        const times = Math.floor(rest / value);

        rest -= times * value;

        return text + symbol.repeat(times);
    }, '');
}

function fromRoman(text, t) {
    const upper = text.toUpperCase();
    let total = 0;
    let index = 0;

    for (const [value, symbol] of NUMERALS) {
        while (upper.startsWith(symbol, index)) {
            total += value;
            index += symbol.length;
        }
    }

    // Reject non-standard forms like IIII or VX by converting back.
    if (index !== upper.length || total === 0 || toRoman(total, t) !== upper) {
        throw new Error(t('invalid', { value: text }));
    }

    return total;
}

function convertLine(line, t) {
    const text = line.trim();

    if (/^\d+$/.test(text)) {
        return toRoman(Number(text), t);
    }

    if (/^[ivxlcdm]+$/i.test(text)) {
        return String(fromRoman(text, t));
    }

    if (/^\d+([./\-\s]+\d+)+$/.test(text)) {
        return text.replace(/\d+/g, (part) => toRoman(Number(part), t));
    }

    throw new Error(t('invalid', { value: text }));
}

export function transform(input, options, { t }) {
    return input
        .split('\n')
        .map((line) => (line.trim() === '' ? '' : convertLine(line, t)))
        .join('\n');
}
