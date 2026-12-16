/**
 * Parse XML with the browser's DOMParser. Returns the document, or throws
 * with only the useful part of the browser's error ("line 1 at column 10: …").
 *
 * @param {string} input
 * @returns {Document}
 */
export function parseXmlDocument(input) {
    const parsed = new DOMParser().parseFromString(input, 'application/xml');
    const failure = parsed.querySelector('parsererror');

    if (!failure) {
        return parsed;
    }

    const text = failure.textContent.replace(/\s+/g, ' ');
    const detail = /error on (line \d+ at column \d+: .*?)(?:Below is a rendering|$)/.exec(text)?.[1] ?? text;

    throw new Error(detail.trim());
}

function typedScalar(text) {
    if (/^-?\d+(\.\d+)?$/.test(text) && !/^-?0\d/.test(text)) {
        return Number(text);
    }

    if (text === 'true' || text === 'false') {
        return text === 'true';
    }

    return text;
}

/**
 * Convert an XML element to plain data: attributes become "@name" keys, repeated
 * children become arrays and mixed text is kept as "#text".
 *
 * @param {Element} element
 * @returns {unknown}
 */
export function xmlElementToValue(element) {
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
        const value = xmlElementToValue(child);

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
