/**
 * Convert rem to px or px to rem. Bare numbers are converted, and so is every
 * "1.5rem" or "24px" inside pasted CSS, leaving the rest untouched.
 */
const trim = (value) => String(Number(value.toFixed(4)));

export function transform(input, { mode, base }, { t }) {
    const size = Number(base);

    if (!(size > 0)) {
        throw new Error(t('invalid_base'));
    }

    const [from, to, convert] = mode === 'px_to_rem' ? ['px', 'rem', (value) => value / size] : ['rem', 'px', (value) => value * size];
    const unitPattern = new RegExp(`(-?\\d*\\.?\\d+)${from}\\b`, 'gi');

    return input
        .split('\n')
        .map((line) => {
            if (/^\s*-?\d*\.?\d+\s*$/.test(line)) {
                return `${trim(convert(parseFloat(line)))}${to}`;
            }

            return line.replace(unitPattern, (match, number) => `${trim(convert(parseFloat(number)))}${to}`);
        })
        .join('\n');
}
