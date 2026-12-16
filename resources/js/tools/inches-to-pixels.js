/**
 * Inches ↔ pixels at a given DPI (pixels per inch). Each line is one value;
 * units such as in, ", px are accepted and ignored.
 */
const trim = (value) => String(Number(value.toFixed(4)));

export function transform(input, { mode, dpi }, { t }) {
    const density = Number(dpi);

    if (!(density > 0)) {
        throw new Error(t('invalid_dpi'));
    }

    return input
        .split('\n')
        .map((line) => {
            if (line.trim() === '') {
                return '';
            }

            const value = parseFloat(line.replace(',', '.').replace(/[^\d.+-]/g, ''));

            if (Number.isNaN(value)) {
                throw new Error(t('invalid', { value: line.trim() }));
            }

            return mode === 'px_to_in' ? `${trim(value)} px = ${trim(value / density)} in` : `${trim(value)} in = ${trim(value * density)} px`;
        })
        .join('\n');
}
