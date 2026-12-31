/**
 * Sorts lines by the page language's alphabet, by length or at random.
 */

/** Random order (Fisher–Yates). */
export function shuffle(items) {
    const result = [...items];

    for (let index = result.length - 1; index > 0; index--) {
        const other = Math.floor(Math.random() * (index + 1));

        [result[index], result[other]] = [result[other], result[index]];
    }

    return result;
}

export function transform(input, { sort_order: order, number_sort: numeric, ignore_case: ignoreCase, remove_empty: removeEmpty }, { locale }) {
    let lines = input.split(/\r\n|\r|\n/);

    if (removeEmpty) {
        lines = lines.filter((line) => line.trim() !== '');
    } else if (lines.at(-1) === '') {
        lines.pop();
    }

    if (order === 'shuffle') {
        return shuffle(lines).join('\n');
    }

    const { compare } = new Intl.Collator(locale, { numeric: Boolean(numeric), sensitivity: ignoreCase ? 'accent' : 'variant' });
    const length = (line) => [...line].length;
    const orders = {
        a_to_z: compare,
        z_to_a: (first, second) => compare(second, first),
        shortest: (first, second) => length(first) - length(second) || compare(first, second),
        longest: (first, second) => length(second) - length(first) || compare(first, second),
    };

    return lines.sort(orders[order] ?? compare).join('\n');
}
