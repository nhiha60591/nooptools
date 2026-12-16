import { parseTable } from '../lib/table.js';

/**
 * Cells copied from Excel, Google Sheets or Numbers arrive as tab-separated
 * text; CSV works too. The delimiter is detected automatically.
 */
const escapeHtml = (value) =>
    String(value ?? '').replace(/[<>&"]/g, (char) => ({ '<': '&lt;', '>': '&gt;', '&': '&amp;', '"': '&quot;' })[char]);

const PREVIEW_STYLE =
    '<style>body{font:14px system-ui,sans-serif;margin:16px;color:#18181b}table{border-collapse:collapse}th,td{border:1px solid #d4d4d8;padding:6px 10px;text-align:left}th{background:#f4f4f5}</style>';

export function transform(input, { header }, { t }) {
    const rows = parseTable(input);

    if (rows.length === 0) {
        throw new Error(t('empty'));
    }

    const cells = (row, tag) => row.map((cell) => `      <${tag}>${escapeHtml(cell).replace(/\n/g, '<br>')}</${tag}>`).join('\n');
    const bodyRows = header ? rows.slice(1) : rows;
    const lines = ['<table>'];

    if (header) {
        lines.push('  <thead>', '    <tr>', cells(rows[0], 'th'), '    </tr>', '  </thead>');
    }

    lines.push('  <tbody>');

    for (const row of bodyRows) {
        lines.push('    <tr>', cells(row, 'td'), '    </tr>');
    }

    lines.push('  </tbody>', '</table>');

    const output = lines.join('\n');

    return { output, preview: { html: PREVIEW_STYLE + output } };
}

export function extension() {
    return 'html';
}
