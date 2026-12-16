import { stringify } from 'smol-toml';
import { parseJson } from '../lib/json.js';

/** TOML has no null, so null values are left out instead of failing the whole document. */
function withoutNulls(value) {
    if (Array.isArray(value)) {
        return value.filter((item) => item !== null).map(withoutNulls);
    }

    if (value !== null && typeof value === 'object') {
        return Object.fromEntries(Object.entries(value).filter(([, item]) => item !== null).map(([key, item]) => [key, withoutNulls(item)]));
    }

    return value;
}

export function transform(input, options, { t }) {
    const data = parseJson(input, t);

    if (data === null || typeof data !== 'object' || Array.isArray(data)) {
        throw new Error(t('needs_object'));
    }

    try {
        return stringify(withoutNulls(data)).trimEnd();
    } catch (error) {
        throw new Error(`${t('cannot_convert')}: ${error.message}`);
    }
}

export function extension() {
    return 'toml';
}
