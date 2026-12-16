import { parseJson } from '../lib/json.js';
import { indentString } from '../lib/text.js';

/**
 * JSON Lines: one compact JSON value per line. "to_jsonl" turns an array into
 * lines; "to_json" turns lines back into a pretty-printed array.
 */
function toJsonLines(input, t) {
    const data = parseJson(input, t);
    const items = Array.isArray(data) ? data : [data];

    return items.map((item) => JSON.stringify(item)).join('\n');
}

function fromJsonLines(input, indent, t) {
    const items = input.split('\n').flatMap((line, index) => {
        if (line.trim() === '') {
            return [];
        }

        try {
            return [JSON.parse(line)];
        } catch (error) {
            throw new Error(`${t('invalid_line', { line: index + 1 })}: ${error.message.replace(/\s*\(line \d+ column \d+\)/, '')}`);
        }
    });

    return JSON.stringify(items, null, indentString(indent));
}

export function transform(input, { mode, indent }, { t }) {
    return mode === 'to_json' ? fromJsonLines(input, indent, t) : toJsonLines(input, t);
}

export function extension({ mode }) {
    return mode === 'to_json' ? 'json' : 'jsonl';
}
