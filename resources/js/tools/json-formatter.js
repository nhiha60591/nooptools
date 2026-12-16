import { indentString } from '../lib/text.js';

function sortKeys(value) {
    if (Array.isArray(value)) {
        return value.map(sortKeys);
    }

    if (value !== null && typeof value === 'object') {
        return Object.fromEntries(
            Object.keys(value)
                .sort((a, b) => a.localeCompare(b))
                .map((key) => [key, sortKeys(value[key])]),
        );
    }

    return value;
}

/**
 * Add "line X, column Y" to engines that only report a character position.
 */
function describeError(error, input, t) {
    const position = /position (\d+)/.exec(error.message);

    if (!position || /line \d+/.test(error.message)) {
        return `${t('invalid')}: ${error.message}`;
    }

    const before = input.slice(0, Number(position[1]));
    const line = before.split('\n').length;
    const column = before.length - before.lastIndexOf('\n');

    return `${t('invalid')}: ${error.message} (${t('location', { line, column })})`;
}

export function transform(input, { mode, indent, sort_keys: sortKeysOption }, { t }) {
    let data;

    try {
        data = JSON.parse(input);
    } catch (error) {
        throw new Error(describeError(error, input, t));
    }

    if (sortKeysOption) {
        data = sortKeys(data);
    }

    return mode === 'minify' ? JSON.stringify(data) : JSON.stringify(data, null, indentString(indent));
}

export function extension() {
    return 'json';
}
