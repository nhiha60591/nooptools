/**
 * Check CSS with the browser's own CSS engine: every declaration goes through
 * CSS.supports() and every selector through CSS.supports("selector(...)").
 * Braces, strings and parentheses are tracked so line numbers stay exact.
 */

const KNOWN_AT_RULES = new Set([
    'charset', 'import', 'namespace', 'media', 'supports', 'document', 'page', 'font-face', 'keyframes',
    'counter-style', 'font-feature-values', 'property', 'layer', 'container', 'scope', 'starting-style',
    'font-palette-values', 'view-transition', 'position-try',
]);

/** Blocks whose contents are descriptors, not regular properties. */
const DESCRIPTOR_BLOCKS = new Set(['font-face', 'page', 'property', 'counter-style', 'font-feature-values', 'font-palette-values', 'view-transition', 'position-try']);

/**
 * Split the stylesheet into preludes (text before "{"), statements (before ";")
 * and block ends, each with the line it starts on.
 */
function tokenize(css) {
    const pieces = [];
    let buffer = '';
    let line = 1;
    let start = 1;
    let quote = null;
    let parens = 0;

    const push = (type) => {
        pieces.push({ type, text: buffer.trim(), line: start });
        buffer = '';
    };

    for (let index = 0; index < css.length; index++) {
        const char = css[index];

        if (buffer.trim() === '') {
            start = line;
        }

        if (char === '\n') {
            line++;
        }

        if (quote) {
            buffer += char;

            if (char === '\\') {
                buffer += css[++index] ?? '';
            } else if (char === quote) {
                quote = null;
            }

            continue;
        }

        if (char === '/' && css[index + 1] === '*') {
            const end = css.indexOf('*/', index + 2);
            const comment = css.slice(index, end === -1 ? css.length : end + 2);

            line += (comment.match(/\n/g) ?? []).length;
            index += comment.length - 1;
            buffer += ' ';

            continue;
        }

        if (char === '"' || char === "'") {
            quote = char;
        } else if (char === '(') {
            parens++;
        } else if (char === ')') {
            parens = Math.max(0, parens - 1);
        } else if (parens === 0 && (char === '{' || char === ';' || char === '}')) {
            push(char === '{' ? 'open' : char === ';' ? 'statement' : 'statement-end');

            if (char === '}') {
                pieces.push({ type: 'close', line });
            }

            continue;
        }

        buffer += char;
    }

    if (buffer.trim() !== '') {
        push('trailing');
    }

    return pieces;
}

export function transform(input, options, { t }) {
    if (typeof CSS === 'undefined' || typeof CSS.supports !== 'function') {
        throw new Error(t('unsupported'));
    }

    const issues = [];
    const stack = [];
    let rules = 0;
    let declarations = 0;

    const report = (line, message) => issues.push({ line, message });

    const checkDeclaration = (text, line) => {
        const match = /^([-\w]+)\s*:\s*([\s\S]*)$/.exec(text);

        if (!match) {
            report(line, t('missing_colon', { text: text.slice(0, 60) }));

            return;
        }

        declarations++;

        const [, property, rawValue] = match;
        const value = rawValue.replace(/!\s*important\s*$/i, '').trim();
        const context = stack.at(-1);

        if (property.startsWith('--') || DESCRIPTOR_BLOCKS.has(context?.atRule)) {
            return;
        }

        if (value === '') {
            report(line, t('empty_value', { property }));
        } else if (!CSS.supports(property, 'inherit')) {
            report(line, t(property.startsWith('-') ? 'unknown_vendor_property' : 'unknown_property', { property }));
        } else if (!CSS.supports(property, value)) {
            report(line, t('invalid_value', { property, value }));
        }
    };

    for (const piece of tokenize(input)) {
        const context = stack.at(-1);

        if (piece.type === 'open') {
            const atRule = /^@([-\w]+)/.exec(piece.text)?.[1]?.toLowerCase().replace(/^-\w+-(?=keyframes)/, '') ?? null;

            if (atRule && !KNOWN_AT_RULES.has(atRule)) {
                report(piece.line, t('unknown_at_rule', { name: `@${atRule}` }));
            } else if (!atRule && piece.text === '') {
                report(piece.line, t('missing_selector'));
            } else if (!atRule && context?.atRule !== 'keyframes' && !CSS.supports(`selector(${piece.text})`)) {
                report(piece.line, t('invalid_selector', { selector: piece.text }));
            }

            if (!atRule) {
                rules++;
            }

            stack.push({ atRule, line: piece.line });
        } else if (piece.type === 'close') {
            if (stack.pop() === undefined) {
                report(piece.line, t('unexpected_brace'));
            }
        } else if (piece.text !== '') {
            if (piece.text.startsWith('@')) {
                const name = /^@([-\w]+)/.exec(piece.text)?.[1]?.toLowerCase();

                if (!KNOWN_AT_RULES.has(name)) {
                    report(piece.line, t('unknown_at_rule', { name: `@${name}` }));
                }
            } else if (context && context.atRule === null) {
                checkDeclaration(piece.text, piece.line);
            } else if (context && DESCRIPTOR_BLOCKS.has(context.atRule)) {
                declarations++;
            } else {
                report(piece.line, t('unexpected_text', { text: piece.text.slice(0, 60) }));
            }
        }
    }

    for (const open of stack) {
        report(open.line, t('unclosed_block'));
    }

    if (issues.length === 0) {
        return `✓ ${t('valid')}\n${t('summary', { rules, declarations })}`;
    }

    issues.sort((a, b) => a.line - b.line);

    return [
        t('found', { count: issues.length }),
        '',
        ...issues.map(({ line, message }) => `${t('line', { line })}: ${message}`),
    ].join('\n');
}
