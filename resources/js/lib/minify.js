/**
 * Small, safe minifiers: they remove comments and whitespace and never rename,
 * reorder or rewrite code, so the result behaves the same.
 */
import { parse } from 'acorn';

const IDENTIFIER_CHAR = /[\p{ID_Continue}$\u200c\u200d\\#@]/u;

/** Tokens after which, or before which, a line break never ends a statement. */
const NO_BREAK_AFTER = new Set([';', '{', '(', '[', ',', '=', '=>', '&&', '||', '??', '?', ':', '.', '?.', '...', '${']);
const NO_BREAK_BEFORE = new Set([';', '}', ')', ']', ',', '.', '?.', '=>', '&&', '||', '??', ':']);

/** Pairs that would become a different token, or an HTML-like comment, without a space between them. */
function needsSpace(before, after, beforeType) {
    const [last, first] = [before.at(-1), after[0]];

    if (IDENTIFIER_CHAR.test(first) && (IDENTIFIER_CHAR.test(last) || beforeType === 'regexp')) {
        return true;
    }

    return (
        (last === '+' && first === '+') ||
        (last === '-' && first === '-') ||
        (last === '/' && (first === '/' || first === '*')) ||
        (last === '<' && first === '!') ||
        (before === '--' && first === '>') ||
        (beforeType === 'num' && first === '.')
    );
}

function parseTokens(code) {
    let failure = null;

    for (const sourceType of ['module', 'script']) {
        const tokens = [];
        const comments = [];

        try {
            parse(code, { ecmaVersion: 'latest', sourceType, allowHashBang: true, allowReturnOutsideFunction: true, onToken: tokens, onComment: comments });

            return { tokens: tokens.filter((token) => token.type.label !== 'eof'), comments };
        } catch (error) {
            failure ??= error;
        }
    }

    throw failure;
}

/** Throws a SyntaxError when the code does not parse. License comments, which start with an exclamation mark, are kept. */
export function minifyJs(code) {
    const { tokens, comments } = parseTokens(code);
    const licenses = comments.filter((comment) => comment.type === 'Block' && comment.value.startsWith('!'));
    let result = /^#!.*/.exec(code)?.[0] ?? '';
    let previous = null;

    if (result !== '') {
        result += '\n';
    }

    for (const token of tokens) {
        const text = code.slice(token.start, token.end);

        while (licenses.length > 0 && licenses[0].start < token.start) {
            const { start, end } = licenses.shift();

            result += `${result === '' || result.endsWith('\n') ? '' : '\n'}${code.slice(start, end)}\n`;
            previous = null;
        }

        if (previous) {
            const gap = code.slice(previous.end, token.start);
            const before = code.slice(previous.start, previous.end);

            if (gap !== '') {
                if (/[\n\r\u2028\u2029]/.test(gap) && !(isMark(previous) && NO_BREAK_AFTER.has(before)) && !(isMark(token) && NO_BREAK_BEFORE.has(text))) {
                    result += '\n';
                } else if (needsSpace(before, text, previous.type.label)) {
                    result += ' ';
                }
            }
        }

        result += text;
        previous = token;
    }

    for (const { start, end } of licenses) {
        result += `\n${code.slice(start, end)}`;
    }

    return result;
}

/** Punctuation and operators, as opposed to e.g. a template chunk that happens to read ";". */
function isMark(token) {
    return !['template', 'invalidTemplate', 'string', 'regexp', 'num', 'name', 'privateId'].includes(token.type.label);
}

export function minifyCss(css) {
    const kept = [];
    const keep = (text) => `\uE000${kept.push(text) - 1}\uE001`;

    const minified = css
        /* Strings, unquoted url()s and license comments stay exactly as they are; a comment between two words still separates them. */
        .replace(/"(?:\\[\s\S]|[^"\\])*"|'(?:\\[\s\S]|[^'\\])*'|url\(\s*[^\s"')][^)]*\)|\/\*[\s\S]*?(?:\*\/|$)/gi, (text, offset) => {
            if (!text.startsWith('/*')) {
                return keep(text);
            }

            if (text.startsWith('/*!')) {
                return keep(text);
            }

            return /[\w-]/.test(css[offset - 1] ?? '') && /[\w-]/.test(css[offset + text.length] ?? '') ? keep('/**/') : '';
        })
        .replace(/\s+/g, ' ')
        .replace(/ ?([{};,>]) ?/g, '$1')
        .replace(/([:(]) /g, '$1')
        .replace(/ ([)!])/g, '$1')
        .replace(/;+\}/g, '}')
        .replace(/;{2,}/g, ';')
        /* Older browsers drop an empty custom property without a space. */
        .replace(/(--[\w-]+:)(?=[;}])/g, '$1 ')
        .trim();

    return minified.replace(/\uE000(\d+)\uE001/g, (match, index) => kept[index]);
}

/** Elements that start on their own line, so whitespace next to their tags is not visible. */
const BLOCK = new Set(
    ('html head body title meta link base script style noscript template div p h1 h2 h3 h4 h5 h6 ul ol li dl dt dd table caption colgroup col thead tbody tfoot tr th td ' +
        'section article aside header footer main nav figure figcaption blockquote pre form fieldset legend address details summary hr br option optgroup').split(' '),
);

const HTML_PARTS = /<!--[\s\S]*?(?:-->|$)|<(script|style|textarea|pre)\b(?:"[^"]*"|'[^']*'|[^'">])*>[\s\S]*?<\/\1\s*>|<!doctype[^>]*>|<\/?[a-z](?:"[^"]*"|'[^']*'|[^'">])*>/gi;

/** Collapses whitespace between attributes, not inside quoted values. */
function minifyTag(tag) {
    return tag.replace(/"[^"]*"|'[^']*'|\s+(?=>)|\s+/g, (part, offset) => (/^["']/.test(part) ? part : offset + part.length === tag.length - 1 ? '' : ' '));
}

function minifyRaw(element, name) {
    const open = /^<(?:"[^"]*"|'[^']*'|[^'">])*>/.exec(element)[0];
    const close = /<\/[^<]*$/.exec(element)[0];
    const inner = element.slice(open.length, element.length - close.length);
    const wrap = (content) => `${minifyTag(open)}${content}</${name}>`;

    if (name === 'style') {
        return wrap(minifyCss(inner));
    }

    const type = /\stype\s*=\s*["']?([^"'\s>]*)/i.exec(open)?.[1].toLowerCase() ?? '';

    if (name === 'script' && ['', 'module', 'text/javascript', 'application/javascript'].includes(type)) {
        try {
            return wrap(minifyJs(inner));
        } catch {
            return wrap(inner);
        }
    }

    return wrap(inner);
}

export function minifyHtml(html) {
    const parts = [];
    let position = 0;

    const addText = (text) => text !== '' && parts.push({ type: 'text', text: text.replace(/[ \t\r\n\f]+/g, ' ') });

    for (const match of html.matchAll(HTML_PARTS)) {
        const [text, rawName] = match;

        addText(html.slice(position, match.index));
        position = match.index + text.length;

        if (text.startsWith('<!--')) {
            /* Conditional and license comments are kept. */
            if (/^<!--(?:\[if|<!|!)/i.test(text)) {
                parts.push({ type: 'comment', text });
            }

            continue;
        }

        const name = (rawName ?? /^<[/!]?([a-z][^\s/>]*)/i.exec(text)[1]).toLowerCase();

        parts.push({ type: 'tag', block: BLOCK.has(name) || name === 'doctype', text: rawName ? minifyRaw(text, name) : minifyTag(text) });
    }

    addText(html.slice(position));

    const result = [];

    for (const [index, part] of parts.entries()) {
        let { text } = part;

        if (part.type === 'text') {
            const before = parts[index - 1];
            const after = parts[index + 1];

            if (!before || before.block || (before.type === 'text' && result.at(-1)?.endsWith(' '))) {
                text = text.replace(/^ /, '');
            }

            if (!after || after.block) {
                text = text.replace(/ $/, '');
            }
        }

        result.push(text);
    }

    return result.join('');
}
