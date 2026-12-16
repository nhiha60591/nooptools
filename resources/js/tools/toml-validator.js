import { parse } from 'smol-toml';
import { describeTomlError } from '../lib/toml.js';

function count(value) {
    if (value === null || typeof value !== 'object' || value instanceof Date) {
        return { tables: 0, keys: 0 };
    }

    return Object.values(value).reduce(
        (total, child) => {
            const nested = count(child);
            const isTable = child !== null && typeof child === 'object' && !Array.isArray(child) && !(child instanceof Date);

            return { tables: total.tables + nested.tables + (isTable ? 1 : 0), keys: total.keys + nested.keys + 1 };
        },
        { tables: 0, keys: 0 },
    );
}

export function transform(input, options, { t }) {
    let data;

    try {
        data = parse(input);
    } catch (error) {
        throw new Error(describeTomlError(error, t));
    }

    const { tables, keys } = count(data);

    return `✓ ${t('valid')}\n${t('summary', { tables, keys })}`;
}
