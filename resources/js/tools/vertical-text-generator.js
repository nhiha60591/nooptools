/**
 * Write text top to bottom: each input line becomes a column. Columns run left
 * to right, or right to left like traditional Japanese and Chinese.
 */
const segmenter = new Intl.Segmenter();
const WIDE = /[ᄀ-ᅟ⺀-꓏가-힣豈-﫿︰-﹏＀-｠￠-￦]|\p{Extended_Pictographic}/u;

export function transform(input, { direction }) {
    let columns = input.split('\n').map((line) => Array.from(segmenter.segment(line), ({ segment }) => segment));

    if (direction === 'rtl') {
        columns = columns.reverse();
    }

    const height = Math.max(...columns.map((column) => column.length));
    const isWide = columns.some((column) => column.some((char) => WIDE.test(char)));
    const blank = isWide ? '　' : ' ';

    return Array.from({ length: height }, (_, row) =>
        columns
            .map((column) => {
                const char = column[row] ?? blank;

                return isWide && !WIDE.test(char) && char !== blank ? `${char} ` : char;
            })
            .join(' ')
            .trimEnd(),
    ).join('\n');
}
