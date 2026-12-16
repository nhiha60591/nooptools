import { indentString } from '../lib/text.js';
import { parseXmlDocument } from '../lib/xml.js';

const TOKEN = /<!\[CDATA\[[\s\S]*?\]\]>|<!--[\s\S]*?-->|<\?[\s\S]*?\?>|<![^>]*>|<\/?[^>]+>|[^<]+/g;

/**
 * Throw a readable error when the browser's XML parser rejects the input.
 * Skipped outside the browser, where DOMParser does not exist.
 */
function validate(input, t) {
    if (typeof DOMParser === 'undefined') {
        return;
    }

    try {
        parseXmlDocument(input);
    } catch (error) {
        throw new Error(`${t('invalid')}: ${error.message}`);
    }
}

const isOpening = (token) => /^<[^/!?]/.test(token) && !token.endsWith('/>');
const isClosing = (token) => token.startsWith('</');

export function transform(input, { indent }, { t }) {
    validate(input, t);

    const unit = indentString(indent);
    const tokens = (input.match(TOKEN) ?? []).filter((token) => token.trim() !== '');
    const lines = [];
    let depth = 0;

    for (let index = 0; index < tokens.length; index++) {
        const token = tokens[index].trim();
        const next = tokens[index + 1]?.trim();
        const afterNext = tokens[index + 2]?.trim();
        const pad = unit.repeat(Math.max(depth, 0));

        if (isOpening(token) && next && isClosing(next)) {
            lines.push(pad + token + next);
            index += 1;
        } else if (isOpening(token) && next && !next.startsWith('<') && afterNext && isClosing(afterNext)) {
            lines.push(pad + token + next + afterNext);
            index += 2;
        } else if (isClosing(token)) {
            depth -= 1;
            lines.push(unit.repeat(Math.max(depth, 0)) + token);
        } else {
            lines.push(pad + token);

            if (isOpening(token)) {
                depth += 1;
            }
        }
    }

    return lines.join('\n');
}

export function extension() {
    return 'xml';
}
