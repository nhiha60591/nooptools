const SEPARATORS = { space: ' ', comma: ',', comma_space: ', ', semicolon: ';', none: '' };

/**
 * Join lines into one. "Trim lines" also removes blank lines and spaces at the ends of each line.
 */
export function transform(input, { separator, trim_lines: trimLines }) {
    let lines = input.split(/\r?\n/);

    if (trimLines) {
        lines = lines.map((line) => line.trim()).filter((line) => line !== '');
    }

    return lines.join(SEPARATORS[separator] ?? ' ');
}
