import { dump, load } from 'js-yaml';
import Papa from 'papaparse';
import { parseXmlDocument } from '../lib/xml.js';

const isPlainObject = (value) => value !== null && typeof value === 'object' && !Array.isArray(value);

const escapeXml = (value) =>
    String(value).replace(/[<>&"']/g, (char) => ({ '<': '&lt;', '>': '&gt;', '&': '&amp;', '"': '&quot;', "'": '&apos;' })[char]);

const xmlName = (name) => {
    const cleaned = String(name).replace(/[^\p{L}\p{N}_.-]/gu, '_');

    return /^[\p{L}_]/u.test(cleaned) ? cleaned : `_${cleaned}`;
};

function typedScalar(text) {
    if (/^-?\d+(\.\d+)?$/.test(text) && !/^-?0\d/.test(text)) {
        return Number(text);
    }

    if (text === 'true' || text === 'false') {
        return text === 'true';
    }

    return text;
}

function xmlNodeToValue(element) {
    const result = {};

    for (const attribute of element.attributes) {
        result[`@${attribute.name}`] = typedScalar(attribute.value);
    }

    const text = Array.from(element.childNodes)
        .filter((node) => node.nodeType === 3 || node.nodeType === 4)
        .map((node) => node.nodeValue)
        .join('')
        .trim();

    for (const child of element.children) {
        const value = xmlNodeToValue(child);

        if (child.nodeName in result) {
            result[child.nodeName] = [].concat(result[child.nodeName], [value]);
        } else {
            result[child.nodeName] = value;
        }
    }

    if (Object.keys(result).length === 0) {
        return typedScalar(text);
    }

    if (text !== '') {
        result['#text'] = typedScalar(text);
    }

    return result;
}

function parseXml(input, t) {
    if (typeof DOMParser === 'undefined') {
        throw new Error(t('xml_unsupported'));
    }

    const root = parseXmlDocument(input).documentElement;

    return { [root.nodeName]: xmlNodeToValue(root) };
}

function toXml(value, name, depth) {
    const pad = '  '.repeat(depth);
    const tag = xmlName(name);

    if (Array.isArray(value)) {
        return value.map((item) => toXml(item, name, depth)).join('\n');
    }

    if (isPlainObject(value)) {
        const attributes = Object.entries(value)
            .filter(([key]) => key.startsWith('@'))
            .map(([key, attribute]) => ` ${xmlName(key.slice(1))}="${escapeXml(attribute)}"`)
            .join('');
        const children = Object.keys(value).filter((key) => !key.startsWith('@') && key !== '#text');
        const text = value['#text'] ?? '';

        if (children.length === 0) {
            return `${pad}<${tag}${attributes}>${escapeXml(text)}</${tag}>`;
        }

        const inner = children.map((key) => toXml(value[key], key, depth + 1)).join('\n');

        return `${pad}<${tag}${attributes}>\n${inner}\n${pad}</${tag}>`;
    }

    return `${pad}<${tag}>${escapeXml(value ?? '')}</${tag}>`;
}

function serializeXml(data) {
    const keys = isPlainObject(data) ? Object.keys(data) : [];
    const body =
        keys.length === 1 && !Array.isArray(data[keys[0]])
            ? toXml(data[keys[0]], keys[0], 0)
            : toXml(Array.isArray(data) ? { item: data } : data, 'root', 0);

    return `<?xml version="1.0" encoding="UTF-8"?>\n${body}`;
}

function parseCsv(input, t) {
    const result = Papa.parse(input.trim(), { header: true, skipEmptyLines: true, dynamicTyping: true });

    if (result.errors.length > 0) {
        const [first] = result.errors;

        throw new Error(`${t('invalid_input')}: ${first.message} (${t('row', { row: (first.row ?? 0) + 2 })})`);
    }

    return result.data;
}

function serializeCsv(data, t) {
    let rows = data;

    if (isPlainObject(rows)) {
        const values = Object.values(rows);

        rows = values.length === 1 && Array.isArray(values[0]) ? values[0] : [rows];
    }

    if (!Array.isArray(rows) || !rows.every(isPlainObject)) {
        throw new Error(t('csv_needs_rows'));
    }

    const flattened = rows.map((row) =>
        Object.fromEntries(
            Object.entries(row).map(([key, value]) => [key, value !== null && typeof value === 'object' ? JSON.stringify(value) : value]),
        ),
    );

    return Papa.unparse(flattened);
}

function parse(input, format, t) {
    try {
        switch (format) {
            case 'yaml':
                return load(input);
            case 'xml':
                return parseXml(input, t);
            case 'csv':
                return parseCsv(input, t);
            default:
                return JSON.parse(input);
        }
    } catch (error) {
        throw new Error(error.message.startsWith(t('invalid_input')) ? error.message : `${t('invalid_input')}: ${error.message}`);
    }
}

function serialize(data, format, t) {
    switch (format) {
        case 'yaml':
            return dump(data, { lineWidth: -1 }).trimEnd();
        case 'xml':
            return serializeXml(data);
        case 'csv':
            return serializeCsv(data, t);
        default:
            return JSON.stringify(data, null, 2);
    }
}

export function transform(input, { from, to }, { t }) {
    return serialize(parse(input, from, t), to, t);
}

export function extension({ to }) {
    return to === 'yaml' ? 'yml' : to;
}
