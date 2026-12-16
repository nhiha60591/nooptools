/**
 * smol-toml errors carry line and column; turn them into one readable message.
 *
 * @param {Error & { line?: number, column?: number }} error
 * @param {(key: string, replacements?: Record<string, string|number>) => string} t
 * @returns {string}
 */
export function describeTomlError(error, t) {
    const message = error.message.split('\n')[0].replace(/^Invalid TOML document:\s*/i, '');
    const location = error.line ? ` (${t('location', { line: error.line, column: error.column ?? 1 })})` : '';

    return `${t('invalid')}: ${message}${location}`;
}
