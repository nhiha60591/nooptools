import { parseJson, sortKeys } from '../lib/json.js';
import { indentString } from '../lib/text.js';

export { collapseAll, expandAll, renderPreview, search } from '../lib/json-tree.js';

export function transform(input, { indent, sort_keys: sortKeysOption }, { t }) {
    let data = parseJson(input, t);

    if (sortKeysOption) {
        data = sortKeys(data);
    }

    return { output: JSON.stringify(data, null, indentString(indent)), preview: { data } };
}

export function extension() {
    return 'json';
}
