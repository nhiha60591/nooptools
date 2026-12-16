import { parseTable } from '../lib/table.js';

/**
 * Pasted cells or CSV → a LaTeX tabular inside a table environment.
 * Special characters are escaped so the table compiles as-is.
 */
const SPECIAL = { '\\': '\\textbackslash{}', '&': '\\&', '%': '\\%', $: '\\$', '#': '\\#', _: '\\_', '{': '\\{', '}': '\\}', '~': '\\textasciitilde{}', '^': '\\textasciicircum{}' };

const escapeLatex = (text) => text.replace(/[\\&%$#_{}~^]/g, (char) => SPECIAL[char]);

const ALIGN = { left: 'l', center: 'c', right: 'r' };

export function transform(input, { header, align, borders }, { t }) {
    const rows = parseTable(input).map((row) => row.map(escapeLatex));

    if (rows.length === 0) {
        throw new Error(t('empty'));
    }

    const column = ALIGN[align] ?? 'l';
    const spec = borders ? `|${rows[0].map(() => column).join('|')}|` : rows[0].map(() => column).join(' ');
    const rule = borders ? '\\hline' : null;
    const body = rows.map((row, index) => {
        const cells = header && index === 0 ? row.map((cell) => `\\textbf{${cell}}`) : row;
        const after = borders ? ' \\hline' : header && index === 0 ? ' \\hline' : '';

        return `    ${cells.join(' & ')} \\\\${after}`;
    });

    return [
        '\\begin{table}[h]',
        '  \\centering',
        `  \\begin{tabular}{${spec}}`,
        ...(rule ? [`    ${rule}`] : []),
        ...body,
        '  \\end{tabular}',
        `  \\caption{${t('caption')}}`,
        '\\end{table}',
    ].join('\n');
}

export function extension() {
    return 'tex';
}
