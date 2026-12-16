import { parseJson, sortKeys } from '../lib/json.js';
import { indentString } from '../lib/text.js';

export function transform(input, { mode, indent, sort_keys: sortKeysOption }, { t }) {
    let data = parseJson(input, t);

    if (sortKeysOption) {
        data = sortKeys(data);
    }

    return mode === 'minify' ? JSON.stringify(data) : JSON.stringify(data, null, indentString(indent));
}

export function extension() {
    return 'json';
}
