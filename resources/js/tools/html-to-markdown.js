/**
 * HTML to Markdown, using the browser's own HTML parser (DOMParser never runs
 * scripts or loads images). "commonmark" keeps tables and strikethrough as raw
 * HTML, which CommonMark allows; "gfm" writes GitHub-flavored pipe tables,
 * ~~strikethrough~~ and task lists.
 */

const SKIPPED = new Set(['SCRIPT', 'STYLE', 'NOSCRIPT', 'TEMPLATE', 'HEAD', 'TITLE', 'META', 'LINK', 'IFRAME', 'OBJECT', 'SVG', 'CANVAS', 'BUTTON', 'SELECT', 'TEXTAREA']);

const BLOCKS = new Set(['ADDRESS', 'ARTICLE', 'ASIDE', 'BODY', 'DD', 'DETAILS', 'DIALOG', 'DIV', 'DL', 'DT', 'FIELDSET', 'FIGCAPTION', 'FIGURE', 'FOOTER', 'FORM', 'HEADER', 'HGROUP', 'MAIN', 'NAV', 'P', 'SECTION', 'SUMMARY']);

export function transform(input, options) {
    const document = new DOMParser().parseFromString(input, 'text/html');
    const context = { gfm: options.flavor !== 'commonmark' };

    return tidy(children(document.body, context));
}

export function extension() {
    return 'md';
}

/**
 * @param {Node} node
 * @param {{ gfm: boolean }} context
 * @returns {string}
 */
function children(node, context) {
    return [...node.childNodes].map((child) => convert(child, context)).join('');
}

/**
 * @param {Node} node
 * @param {{ gfm: boolean }} context
 * @returns {string}
 */
function convert(node, context) {
    if (node.nodeType === Node.TEXT_NODE) {
        return escapeText(node.textContent.replace(/\s+/g, ' '));
    }

    if (node.nodeType !== Node.ELEMENT_NODE || SKIPPED.has(node.nodeName)) {
        return '';
    }

    const tag = node.nodeName;

    if (/^H[1-6]$/.test(tag)) {
        const text = inline(node, context);

        return text === '' ? '' : block(`${'#'.repeat(Number(tag[1]))} ${text}`);
    }

    switch (tag) {
        case 'P':
            return block(escapeLineStart(children(node, context).trim()));
        case 'BR':
            return '\\\n';
        case 'HR':
            return block('---');
        case 'STRONG':
        case 'B':
            return wrap(children(node, context), '**');
        case 'EM':
        case 'I':
            return wrap(children(node, context), '*');
        case 'DEL':
        case 'S':
        case 'STRIKE':
            return context.gfm ? wrap(children(node, context), '~~') : `<del>${children(node, context)}</del>`;
        case 'CODE':
            return inlineCode(node.textContent);
        case 'PRE':
            return codeBlock(node);
        case 'A':
            return link(node, context);
        case 'IMG':
            return image(node);
        case 'BLOCKQUOTE':
            return blockquote(node, context);
        case 'UL':
        case 'OL':
            return list(node, context);
        case 'TABLE':
            return context.gfm ? table(node, context) : block(node.outerHTML);
        case 'INPUT':
            return '';
        default:
            return BLOCKS.has(tag) ? block(children(node, context).trim()) : children(node, context);
    }
}

/** Text of an element on one line, for headings and table cells. */
function inline(node, context) {
    return children(node, context).replace(/\\\n/g, ' ').replace(/\s+/g, ' ').trim();
}

function block(text) {
    return text === '' ? '' : `\n\n${text}\n\n`;
}

/** Keep surrounding spaces outside the markers: "** bold**" is not bold in Markdown. */
function wrap(text, marker) {
    const match = /^(\s*)([\s\S]*?)(\s*)$/.exec(text);

    return match[2] === '' ? text : `${match[1]}${marker}${match[2]}${marker}${match[3]}`;
}

function escapeText(text) {
    return text.replace(/([\\`*_[\]<])/g, '\\$1');
}

/** Text that would otherwise start a heading, quote or list. */
function escapeLineStart(text) {
    return text.replace(/^(#{1,6} |>|[-+] )/, '\\$1').replace(/^(\d+)([.)] )/, '$1\\$2');
}

function inlineCode(text) {
    const longestRun = Math.max(0, ...(text.match(/`+/g) ?? []).map((run) => run.length));
    const fence = '`'.repeat(longestRun + 1);
    const padding = text.startsWith('`') || text.endsWith('`') ? ' ' : '';

    return `${fence}${padding}${text}${padding}${fence}`;
}

function codeBlock(node) {
    const code = node.querySelector('code') ?? node;
    const language = /(?:language|lang)-(\S+)/.exec(`${code.className} ${node.className}`)?.[1] ?? '';
    const text = code.textContent.replace(/\n$/, '');
    const longestRun = Math.max(0, ...(text.match(/`{3,}/g) ?? []).map((run) => run.length));
    const fence = '`'.repeat(Math.max(3, longestRun + 1));

    return block(`${fence}${language}\n${text}\n${fence}`);
}

function link(node, context) {
    const href = node.getAttribute('href')?.trim();
    const text = children(node, context).trim();

    if (!href) {
        return text;
    }

    if (text === '' || text === escapeText(href)) {
        return /^[a-z][a-z0-9+.-]*:/i.test(href) ? `<${href}>` : `[${escapeText(href)}](${url(href)})`;
    }

    return `[${text}](${url(href)}${title(node)})`;
}

function image(node) {
    const src = node.getAttribute('src')?.trim();

    return src ? `![${escapeText(node.getAttribute('alt') ?? '')}](${url(src)}${title(node)})` : '';
}

function url(value) {
    return /[\s()<>]/.test(value) ? `<${value.replace(/[<>]/g, encodeURIComponent)}>` : value;
}

function title(node) {
    const value = node.getAttribute('title');

    return value ? ` "${value.replace(/"/g, '\\"')}"` : '';
}

function blockquote(node, context) {
    const text = tidy(children(node, context));

    return block(text.split('\n').map((line) => (line === '' ? '>' : `> ${line}`)).join('\n'));
}

function list(node, context) {
    const ordered = node.nodeName === 'OL';
    const start = Number.parseInt(node.getAttribute('start') ?? '1', 10) || 1;
    const items = [...node.children].filter((child) => child.nodeName === 'LI');
    const loose = items.some((item) => [...item.children].some((child) => child.nodeName === 'P'));

    const lines = items.map((item, index) => {
        const marker = ordered ? `${start + index}. ` : '- ';
        const checkbox = item.querySelector(':scope > input[type="checkbox"], :scope > p > input[type="checkbox"]');
        const task = context.gfm && checkbox ? (checkbox.checked ? '[x] ' : '[ ] ') : '';
        let text = tidy(children(item, context));

        if (!loose) {
            text = text.replace(/\n{2,}/g, '\n');
        }

        const indent = ' '.repeat(marker.length);

        return marker + task + text.split('\n').map((line, lineIndex) => (lineIndex === 0 || line === '' ? line : indent + line)).join('\n');
    });

    return block(lines.join(loose ? '\n\n' : '\n'));
}

function table(node, context) {
    const rows = [...node.rows].map((row) => [...row.cells].map((cell) => ({
        text: inline(cell, context).replace(/\|/g, '\\|'),
        align: (cell.getAttribute('align') ?? cell.style.textAlign ?? '').toLowerCase(),
    })));

    if (rows.length === 0) {
        return '';
    }

    const columns = Math.max(...rows.map((row) => row.length));
    const cells = (row) => Array.from({ length: columns }, (_, index) => row[index]?.text ?? '');
    const line = (values) => `| ${values.join(' | ')} |`;

    const separator = Array.from({ length: columns }, (_, index) => {
        const align = rows[0][index]?.align ?? '';

        return { left: ':---', center: ':---:', right: '---:' }[align] ?? '---';
    });

    return block([line(cells(rows[0])), line(separator), ...rows.slice(1).map((row) => line(cells(row)))].join('\n'));
}

/** Trim trailing spaces, collapse blank lines and drop a hard break at the end of a block. */
function tidy(text) {
    return text
        .split('\n')
        .map((line) => line.replace(/[ \t]+$/, ''))
        .join('\n')
        .replace(/\\\n[ \t]+/g, '\\\n')
        .replace(/\\\n(?=\n|$)/g, '\n')
        .replace(/\n{3,}/g, '\n\n')
        .trim();
}
