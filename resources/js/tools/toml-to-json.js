import { parse } from 'smol-toml';
import { indentString } from '../lib/text.js';
import { describeTomlError } from '../lib/toml.js';

export function transform(input, { indent }, { t }) {
    let data;

    try {
        data = parse(input);
    } catch (error) {
        throw new Error(describeTomlError(error, t));
    }

    // TOML dates become Date objects; JSON gets their ISO strings.
    return JSON.stringify(data, null, indentString(indent));
}

export function extension() {
    return 'json';
}
