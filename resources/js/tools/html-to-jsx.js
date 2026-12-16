/**
 * Convert HTML to JSX: class → className, inline styles → objects, event
 * handlers and other attributes → camelCase, void tags self-closed, comments
 * → {/* … *\/}. The HTML goes into an inert <template>, so nothing in it runs.
 */
const RENAMED = {
    class: 'className', for: 'htmlFor', tabindex: 'tabIndex', readonly: 'readOnly', maxlength: 'maxLength', minlength: 'minLength',
    colspan: 'colSpan', rowspan: 'rowSpan', contenteditable: 'contentEditable', crossorigin: 'crossOrigin', autocomplete: 'autoComplete',
    autofocus: 'autoFocus', autoplay: 'autoPlay', enctype: 'encType', srcset: 'srcSet', novalidate: 'noValidate', charset: 'charSet',
    'http-equiv': 'httpEquiv', 'accept-charset': 'acceptCharset', cellpadding: 'cellPadding', cellspacing: 'cellSpacing', datetime: 'dateTime',
    frameborder: 'frameBorder', allowfullscreen: 'allowFullScreen', usemap: 'useMap', referrerpolicy: 'referrerPolicy', playsinline: 'playsInline',
    spellcheck: 'spellCheck', inputmode: 'inputMode', formaction: 'formAction', 'xlink:href': 'xlinkHref', 'xml:lang': 'xmlLang', 'xml:space': 'xmlSpace',
};

const VOID = new Set(['area', 'base', 'br', 'col', 'embed', 'hr', 'img', 'input', 'link', 'meta', 'param', 'source', 'track', 'wbr']);
const BOOLEAN = new Set(['allowfullscreen', 'async', 'autofocus', 'autoplay', 'checked', 'controls', 'default', 'defer', 'disabled', 'formnovalidate', 'hidden', 'loop', 'multiple', 'muted', 'novalidate', 'open', 'playsinline', 'readonly', 'required', 'reversed', 'selected']);

const camel = (name) => name.replace(/[-:]([a-z])/g, (match, letter) => letter.toUpperCase());

function attributeName(name, element) {
    if (name.startsWith('data-') || name.startsWith('aria-')) {
        return name;
    }

    if (/^on[a-z]+$/.test(name)) {
        return `on${name[2].toUpperCase()}${name.slice(3)}`;
    }

    if (['input', 'textarea', 'select'].includes(element.localName) && (name === 'value' || name === 'checked')) {
        return name === 'value' ? 'defaultValue' : 'defaultChecked';
    }

    return RENAMED[name] ?? camel(name);
}

function styleObject(css) {
    const entries = css
        .split(';')
        .map((rule) => rule.split(/:(.*)/s).map((part) => part?.trim()))
        .filter(([property, value]) => property && value)
        .map(([property, value]) => {
            const key = property.startsWith('--') ? `'${property}'` : camel(property.replace(/^-ms-/, 'ms-'));

            return `${key}: ${/^-?\d+(\.\d+)?$/.test(value) ? value : `'${value.replace(/\\/g, '\\\\').replace(/'/g, "\\'")}'`}`;
        });

    return `{{ ${entries.join(', ')} }}`;
}

function attribute(attr, element) {
    const name = attributeName(attr.name, element);

    if (attr.name === 'style') {
        return `style=${styleObject(attr.value)}`;
    }

    if (BOOLEAN.has(attr.name) && (attr.value === '' || attr.value === attr.name)) {
        return name;
    }

    if (/^on[a-z]+$/.test(attr.name)) {
        return `${name}={() => { ${attr.value.trim().replace(/;$/, '')} }}`;
    }

    return `${name}="${attr.value.replace(/"/g, '&quot;').replace(/\n/g, ' ')}"`;
}

const escapeText = (text) => text.replace(/[{}<>]/g, (char) => `{'${char}'}`);

function render(node, depth, unit, preserve) {
    const pad = unit.repeat(depth);

    if (node.nodeType === Node.COMMENT_NODE) {
        return [`${pad}{/* ${node.nodeValue.trim()} */}`];
    }

    if (node.nodeType === Node.TEXT_NODE) {
        if (preserve) {
            return [`${pad}{${JSON.stringify(node.nodeValue)}}`];
        }

        const text = node.nodeValue.replace(/\s+/g, ' ').trim();

        return text === '' ? [] : [pad + escapeText(text)];
    }

    if (node.nodeType !== Node.ELEMENT_NODE) {
        return [];
    }

    const tag = node.localName;
    const attributes = [...node.attributes].map((attr) => ` ${attribute(attr, node)}`).join('');
    const children = [...(tag === 'template' ? node.content.childNodes : node.childNodes)];
    const keepsWhitespace = preserve || tag === 'pre' || tag === 'textarea';

    if (VOID.has(tag) || children.length === 0) {
        return [`${pad}<${tag}${attributes} />`];
    }

    const inner = children.flatMap((child) => render(child, depth + 1, unit, keepsWhitespace));

    if (inner.length === 1 && inner[0].length - unit.length * (depth + 1) < 60 && !inner[0].trim().startsWith('<')) {
        return [`${pad}<${tag}${attributes}>${inner[0].trim()}</${tag}>`];
    }

    return [`${pad}<${tag}${attributes}>`, ...inner, `${pad}</${tag}>`];
}

export function transform(input, { component }) {
    const template = document.createElement('template');

    template.innerHTML = input;

    const roots = [...template.content.childNodes].filter((node) => node.nodeType !== Node.TEXT_NODE || node.nodeValue.trim() !== '');
    const depth = component ? 2 : 0;
    const needsFragment = roots.length > 1;
    let lines = roots.flatMap((node) => render(node, depth + (needsFragment ? 1 : 0), '  ', false));

    if (needsFragment) {
        lines = [`${'  '.repeat(depth)}<>`, ...lines, `${'  '.repeat(depth)}</>`];
    }

    if (!component) {
        return lines.join('\n');
    }

    return ['export default function Component() {', '  return (', ...lines, '  );', '}'].join('\n');
}

export function extension() {
    return 'jsx';
}
