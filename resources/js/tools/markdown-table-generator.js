import { parseTable } from '../lib/table.js';

/**
 * Pasted cells or CSV → a GitHub-flavored Markdown table with padded columns.
 */
const ALIGN = { left: ':--', center: ':-:', right: '--:' };

const width = (text) => [...text].reduce((total, char) => total + (/[ᄀ-ᅟ⺀-꓏가-힣豈-﫿︰-﹏＀-｠￠-￦]/.test(char) ? 2 : 1), 0);

export function transform(input, { header, align }, { t }) {
    let rows = parseTable(input).map((row) => row.map((cell) => cell.replace(/\|/g, '\\|').replace(/\n/g, '<br>')));

    if (rows.length === 0) {
        throw new Error(t('empty'));
    }

    if (!header) {
        rows = [rows[0].map((_, index) => t('column', { number: index + 1 })), ...rows];
    }

    const widths = rows[0].map((_, column) => Math.max(3, ...rows.map((row) => width(row[column]))));
    const line = (cells) => `| ${cells.map((cell, column) => cell + ' '.repeat(widths[column] - width(cell))).join(' | ')} |`;
    const marker = ALIGN[align] ?? ALIGN.left;
    const divider = `| ${widths.map((size) => marker[0] + '-'.repeat(size - 2) + marker[2]).join(' | ')} |`;

    return [line(rows[0]), divider, ...rows.slice(1).map(line)].join('\n');
}

export function extension() {
    return 'md';
}
