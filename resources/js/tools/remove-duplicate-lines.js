/**
 * Removes repeated lines and keeps the first of each, in the original order.
 * Empty lines are kept unless "Remove empty lines" is on, so paragraphs survive.
 */
export function transform(input, { ignore_case: ignoreCase, trim_lines: trimLines, remove_empty: removeEmpty }) {
    const seen = new Set();

    return input
        .split(/\r\n|\r|\n/)
        .map((line) => (trimLines ? line.trim() : line))
        .filter((line) => {
            if (line.trim() === '') {
                return !removeEmpty;
            }

            const key = ignoreCase ? line.toLowerCase() : line;

            return !seen.has(key) && Boolean(seen.add(key));
        })
        .join('\n');
}
