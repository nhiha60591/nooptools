import { parseJson, sortKeys } from '../lib/json.js';
import { indentString } from '../lib/text.js';

/** Levels opened when a document is first shown. Deeper levels render when opened. */
const OPEN_DEPTH = 3;

/** Search stops after this many matches so huge documents stay responsive. */
const MAX_MATCHES = 500;

export function transform(input, { indent, sort_keys: sortKeysOption }, { t }) {
    let data = parseJson(input, t);

    if (sortKeysOption) {
        data = sortKeys(data);
    }

    return { output: JSON.stringify(data, null, indentString(indent)), preview: { data } };
}

export function extension() {
    return 'json';
}

/**
 * Draw the parsed document as a collapsible tree into the container, or empty it when preview is null.
 * Children of a node are only built the first time it opens.
 *
 * Dispatches "tree-render" after drawing and "tree-select" (detail.path) when a row is picked.
 *
 * @param {HTMLElement} container
 * @param {{ data: unknown } | null} preview
 */
export function renderPreview(container, preview) {
    bindEvents(container);
    container.replaceChildren();
    container.jsonData = preview?.data;

    if (preview) {
        const root = document.createElement('ul');

        root.setAttribute('role', 'tree');
        root.append(createNode(null, preview.data, [], 0));
        container.append(root);
    }

    container.dispatchEvent(new CustomEvent('tree-render', { bubbles: true }));
}

/**
 * @param {HTMLElement} container
 */
export function expandAll(container) {
    let closed;

    while ((closed = container.querySelectorAll('details:not([open])')).length > 0) {
        closed.forEach(openNode);
    }
}

/**
 * Collapse everything below the root.
 *
 * @param {HTMLElement} container
 */
export function collapseAll(container) {
    container.querySelectorAll('details[open]').forEach((details) => {
        details.open = false;
    });

    const root = container.querySelector('details');

    if (root) {
        openNode(root);
    }
}

/**
 * Highlight every key or value containing the query and open the nodes leading to it.
 *
 * @param {HTMLElement} container
 * @param {string} query
 * @returns {number | null} number of matches, or null when the query is empty
 */
export function search(container, query) {
    container.querySelectorAll('.is-match').forEach((row) => row.classList.remove('is-match'));

    const needle = query.trim().toLocaleLowerCase();

    if (needle === '' || !container.querySelector('ul')) {
        return null;
    }

    const matches = [];

    findMatches(container.jsonData, needle, [], matches);

    matches.forEach((path) => reveal(container, path)?.classList.add('is-match'));
    container.querySelector('.is-match')?.scrollIntoView({ block: 'nearest' });

    return matches.length;
}

/**
 * @param {Array<string|number>} path
 * @returns {string} JavaScript-style path such as $.users[0].name
 */
export function formatPath(path) {
    return path.reduce((text, key) => {
        if (typeof key === 'number') {
            return `${text}[${key}]`;
        }

        return /^[A-Za-z_$][\w$]*$/.test(key) ? `${text}.${key}` : `${text}[${JSON.stringify(key)}]`;
    }, '$');
}

function isContainer(value) {
    return value !== null && typeof value === 'object';
}

function entries(value) {
    return Array.isArray(value) ? value.map((item, index) => [index, item]) : Object.entries(value);
}

function span(className, text) {
    const element = document.createElement('span');

    element.className = className;
    element.textContent = text;

    return element;
}

function createNode(key, value, path, depth) {
    const item = document.createElement('li');

    item.setAttribute('role', 'treeitem');
    item.jsonKey = key;

    if (!isContainer(value)) {
        const row = document.createElement('div');

        row.className = 'json-tree-row';
        row.tabIndex = 0;
        row.dataset.path = formatPath(path);
        appendKey(row, key);
        row.append(valueElement(value));
        item.append(row);

        return item;
    }

    const details = document.createElement('details');
    const summary = document.createElement('summary');
    const size = Array.isArray(value) ? value.length : Object.keys(value).length;

    summary.className = 'json-tree-row';
    summary.dataset.path = formatPath(path);
    appendKey(summary, key ?? (Array.isArray(value) ? 'array' : 'object'), key === null);
    summary.append(span('json-tree-size', Array.isArray(value) ? `[${size}]` : `{${size}}`));

    details.jsonValue = value;
    details.jsonPath = path;
    details.jsonDepth = depth;
    details.append(summary);
    details.addEventListener('toggle', () => details.open && renderChildren(details));
    item.append(details);

    if (depth < OPEN_DEPTH) {
        openNode(details);
    }

    return item;
}

function appendKey(row, key, isRoot = false) {
    if (key === null) {
        return;
    }

    row.append(span(isRoot ? 'json-tree-type' : typeof key === 'number' ? 'json-tree-index' : 'json-tree-key', String(key)));

    if (!isRoot) {
        row.append(span('json-tree-colon', ':'));
    }
}

function valueElement(value) {
    if (typeof value === 'string' && /^https?:\/\/\S+$/i.test(value)) {
        const link = document.createElement('a');

        link.className = 'json-tree-string';
        link.href = value;
        link.target = '_blank';
        link.rel = 'noopener noreferrer nofollow';
        link.textContent = JSON.stringify(value);

        return link;
    }

    const type = value === null ? 'null' : typeof value;

    return span(`json-tree-${type}`, typeof value === 'string' ? JSON.stringify(value) : String(value));
}

function openNode(details) {
    details.open = true;
    renderChildren(details);
}

function renderChildren(details) {
    if (details.querySelector(':scope > ul')) {
        return;
    }

    const list = document.createElement('ul');

    list.setAttribute('role', 'group');

    for (const [key, child] of entries(details.jsonValue)) {
        list.append(createNode(key, child, [...details.jsonPath, key], details.jsonDepth + 1));
    }

    details.append(list);
}

/**
 * Open every node along the path and return the row at its end.
 */
function reveal(container, path) {
    let item = container.querySelector(':scope > ul > li');

    for (const key of path) {
        const details = item?.querySelector(':scope > details');

        if (!details) {
            return null;
        }

        openNode(details);
        item = [...details.querySelector(':scope > ul').children].find((child) => child.jsonKey === key);
    }

    return item?.querySelector(':scope > .json-tree-row, :scope > details > .json-tree-row') ?? null;
}

function findMatches(value, needle, path, matches) {
    if (matches.length >= MAX_MATCHES) {
        return;
    }

    const key = path.at(-1);
    const keyMatches = typeof key === 'string' && key.toLocaleLowerCase().includes(needle);
    const valueMatches = !isContainer(value) && String(value).toLocaleLowerCase().includes(needle);

    if (keyMatches || valueMatches) {
        matches.push(path);
    }

    if (isContainer(value)) {
        for (const [childKey, child] of entries(value)) {
            findMatches(child, needle, [...path, childKey], matches);
        }
    }
}

function bindEvents(container) {
    if (container.dataset.treeBound) {
        return;
    }

    container.dataset.treeBound = 'true';

    const select = (row) => {
        container.querySelector('.is-selected')?.classList.remove('is-selected');
        row.classList.add('is-selected');
        container.dispatchEvent(new CustomEvent('tree-select', { bubbles: true, detail: { path: row.dataset.path } }));
    };

    container.addEventListener('click', (event) => {
        const row = event.target.closest('.json-tree-row');

        if (row && !event.target.closest('a')) {
            select(row);
        }
    });

    container.addEventListener('keydown', (event) => {
        const row = event.target.closest('div.json-tree-row');

        if (row && (event.key === 'Enter' || event.key === ' ')) {
            event.preventDefault();
            select(row);
        }
    });
}
