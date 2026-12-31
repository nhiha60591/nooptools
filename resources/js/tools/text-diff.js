/**
 * Compares two texts line by line, and word by word inside changed lines. The
 * output is a unified diff for Copy and Download; the preview shows it in color.
 */
import { diff } from '../lib/diff.js';

/** Lines longer than this are compared as a whole, not word by word. */
const MAX_WORD_DIFF_LENGTH = 5000;

/** Text as lines; a line break at the very end does not start another line. */
export function linesOf(text) {
    const lines = String(text ?? '').split(/\r\n|\r|\n/);

    if (lines.at(-1) === '') {
        lines.pop();
    }

    return lines;
}

/** What a line is compared by, given the ignore options. */
export function lineKey({ ignore_case: ignoreCase, ignore_whitespace: ignoreWhitespace }) {
    return (line) => {
        const text = ignoreWhitespace ? line.trim().replace(/\s+/g, ' ') : line;

        return ignoreCase ? text.toLowerCase() : text;
    };
}

/** Marks the words that differ between a removed line and the added line that replaced it. */
function markWords(removed, added, options, locale) {
    if (removed.text.length > MAX_WORD_DIFF_LENGTH || added.text.length > MAX_WORD_DIFF_LENGTH) {
        return;
    }

    const segmenter = new Intl.Segmenter(locale, { granularity: 'word' });
    const split = (text) => Array.from(segmenter.segment(text), (part) => part.segment);
    const steps = diff(split(removed.text), split(added.text), options.ignore_case ? (word) => word.toLowerCase() : undefined);

    /* Lines with no word in common are different lines, so highlighting all of both adds nothing. */
    if (!steps.some((step) => step.type === 'same' && step.before.trim() !== '')) {
        return;
    }

    removed.parts = steps.filter((step) => step.type !== 'added').map((step) => ({ text: step.before, changed: step.type === 'removed' }));
    added.parts = steps.filter((step) => step.type !== 'removed').map((step) => ({ text: step.after, changed: step.type === 'added' }));
}

/** Numbered lines of the comparison: { type, text, before, after, parts? }. */
export function compare(original, changed, options, locale) {
    let [before, after] = [0, 0];
    const rows = diff(linesOf(original), linesOf(changed), lineKey(options)).map((step) => ({
        type: step.type,
        text: step.before ?? step.after,
        before: step.type === 'added' ? null : ++before,
        after: step.type === 'removed' ? null : ++after,
    }));

    /* Within each changed block, list removals first and pair them with the additions in order. */
    const ordered = [];

    for (let index = 0; index < rows.length; ) {
        if (rows[index].type === 'same') {
            ordered.push(rows[index++]);

            continue;
        }

        const block = [];

        while (index < rows.length && rows[index].type !== 'same') {
            block.push(rows[index++]);
        }

        const removed = block.filter((row) => row.type === 'removed');
        const added = block.filter((row) => row.type === 'added');

        removed.slice(0, added.length).forEach((row, position) => markWords(row, added[position], options, locale));
        ordered.push(...removed, ...added);
    }

    return ordered;
}

const SIGNS = { same: ' ', removed: '-', added: '+' };

function unified(rows) {
    const range = (side) => {
        const count = rows.filter((row) => row[side] !== null).length;

        return `${count === 0 ? 0 : 1},${count}`;
    };

    return ['--- original', '+++ changed', `@@ -${range('before')} +${range('after')} @@`, ...rows.map((row) => SIGNS[row.type] + row.text)].join('\n');
}

export function transform(input, options, { locale, t }) {
    const { original = '', changed = '' } = options;

    if (original === '' && changed === '') {
        return { output: '', preview: { empty: t('empty') } };
    }

    const rows = compare(original, changed, options, locale);
    const added = rows.filter((row) => row.type === 'added').length;
    const removed = rows.filter((row) => row.type === 'removed').length;
    const number = new Intl.NumberFormat(locale);

    return added + removed === 0
        ? { output: t('identical'), preview: { identical: t('identical'), rows } }
        : { output: unified(rows), preview: { added: t('added', { count: number.format(added) }), removed: t('removed', { count: number.format(removed) }), rows } };
}

function element(tag, className, content = '') {
    const node = Object.assign(document.createElement(tag), { className });

    node.append(...[content].flat());

    return node;
}

export function renderPreview(container, preview) {
    if (!preview?.rows) {
        container.replaceChildren(...(preview?.empty ? [element('p', 'result-empty', preview.empty)] : []));

        return;
    }

    const summary = preview.identical
        ? [element('span', 'diff-count is-added', preview.identical)]
        : [element('span', 'diff-count is-removed', preview.removed), element('span', 'diff-count is-added', preview.added)];

    const rows = preview.rows.map((row) => {
        const text = row.parts ? row.parts.map((part) => (part.changed ? element('mark', '', part.text) : part.text)) : row.text;

        return element('div', `diff-row is-${row.type}`, [
            element('span', 'diff-number', String(row.before ?? '')),
            element('span', 'diff-number', String(row.after ?? '')),
            element('span', 'diff-sign', SIGNS[row.type]),
            element('span', 'diff-text', text),
        ]);
    });

    const table = element('div', 'diff-rows', rows);

    table.dir = 'auto';
    container.replaceChildren(element('div', 'diff-summary', summary), table);
}

export function extension() {
    return 'diff';
}
