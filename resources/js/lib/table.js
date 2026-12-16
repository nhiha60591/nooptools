import Papa from 'papaparse';

/**
 * Parse cells copied from a spreadsheet (tab-separated) or CSV into rows of
 * equal width. The delimiter is detected automatically.
 *
 * @param {string} input
 * @returns {string[][]}
 */
export function parseTable(input) {
    const rows = Papa.parse(input.replace(/\s+$/, ''), { skipEmptyLines: 'greedy', delimitersToGuess: ['\t', ',', ';', '|'] }).data;
    const width = Math.max(0, ...rows.map((row) => row.length));

    return rows.map((row) => Array.from({ length: width }, (_, index) => String(row[index] ?? '').trim()));
}
