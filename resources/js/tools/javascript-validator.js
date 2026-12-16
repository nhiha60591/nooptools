import { parse } from 'acorn';

/**
 * Check JavaScript syntax with the acorn parser. The code is only parsed,
 * never run. In Auto mode a file with import/export is read as a module.
 */
function tryParse(input, sourceType) {
    return parse(input, { ecmaVersion: 'latest', sourceType, allowHashBang: true, allowAwaitOutsideFunction: sourceType === 'module', locations: true });
}

export function transform(input, { source_type: sourceType }, { t }) {
    const types = sourceType === 'auto' ? ['module', 'script'] : [sourceType];
    let firstError = null;

    for (const type of types) {
        try {
            const program = tryParse(input, type);

            return `✓ ${t('valid')}\n${t('summary', { type: t(type), statements: program.body.length })}`;
        } catch (error) {
            firstError ??= error;
        }
    }

    const { line, column } = firstError.loc ?? {};
    const message = firstError.message.replace(/\s*\(\d+:\d+\)$/, '');
    const lines = input.split('\n');
    const context = line ? `\n\n${line} | ${lines[line - 1]}\n${' '.repeat(String(line).length)} | ${' '.repeat(column)}^` : '';

    throw new Error(`${t('invalid')}: ${message}${line ? ` (${t('location', { line, column: column + 1 })})` : ''}${context}`);
}
