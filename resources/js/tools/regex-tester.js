/**
 * Tests a JavaScript regular expression against a text. Matching runs in a
 * worker with a time limit, so a pattern that backtracks forever cannot freeze the page.
 */
const TIME_LIMIT_MS = 2000;

/** Most matches listed one by one; all of them are counted up to MAX_MATCHES. */
const MAX_LISTED = 200;

/**
 * Every match with its position and groups. Sent to the worker as source text,
 * so it must not use anything defined outside it.
 */
export function findMatches({ pattern, flags, text, replacement }) {
    const maxMatches = 10000;
    const matches = [];
    const expression = new RegExp(pattern, flags);
    const collect = (match) => {
        const names = new Map();

        if (match.groups) {
            /* A named group's number is its place among the capturing "(" of the pattern. */
            let number = 0;
            let inClass = false;

            for (let index = 0; index < pattern.length; index++) {
                const character = pattern[index];

                if (character === '\\') {
                    index++;
                } else if (inClass) {
                    inClass = character !== ']';
                } else if (character === '[') {
                    inClass = true;
                } else if (character === '(') {
                    const name = /^\(\?<([^=!>][^>]*)>/.exec(pattern.slice(index));

                    if (name || pattern[index + 1] !== '?') {
                        number++;
                    }

                    if (name) {
                        names.set(number, name[1]);
                    }
                }
            }
        }

        matches.push({
            text: match[0],
            index: match.index,
            groups: match.slice(1).map((value, position) => ({ name: names.get(position + 1) ?? String(position + 1), value: value ?? null })),
        });
    };

    if (flags.includes('g')) {
        for (const match of text.matchAll(expression)) {
            collect(match);

            if (matches.length === maxMatches) {
                break;
            }
        }
    } else {
        const match = expression.exec(text);

        if (match) {
            collect(match);
        }
    }

    return { matches, replaced: replacement === '' ? null : text.replace(new RegExp(pattern, flags), replacement) };
}

let worker = null;

function stopWorker() {
    worker?.terminate();
    worker = null;
}

/** Runs findMatches() in a worker; a newer run or the time limit stops the current one. */
function runInWorker(request, tooSlow) {
    stopWorker();

    const source = `const run = ${findMatches.toString()}; onmessage = ({ data }) => { try { postMessage({ result: run(data) }); } catch (error) { postMessage({ error: error.message }); } };`;
    const url = URL.createObjectURL(new Blob([source], { type: 'text/javascript' }));

    worker = new Worker(url);

    const current = worker;

    return new Promise((resolve, reject) => {
        const timer = setTimeout(() => {
            current.terminate();
            reject(new Error(tooSlow));
        }, TIME_LIMIT_MS);
        const finish = (settle) => {
            clearTimeout(timer);
            current.terminate();
            settle();
        };

        current.onmessage = ({ data }) => finish(() => (data.error === undefined ? resolve(data.result) : reject(new Error(data.error))));
        current.onerror = (event) => finish(() => reject(new Error(event.message)));
        current.postMessage(request);
    }).finally(() => URL.revokeObjectURL(url));
}

/** The JavaScript flags whose toggle is on, e.g. "gi". */
export function flagsOf(options) {
    return ['g', 'i', 'm', 's', 'u'].filter((flag) => options[`flag_${flag}`] === true).join('');
}

export async function transform(input, options, { locale, t }) {
    const { pattern = '', test_text: text = '', replacement = '' } = options;

    if (pattern === '') {
        stopWorker();

        return { output: '', preview: { empty: t('empty') } };
    }

    const { matches, replaced } = await runInWorker({ pattern, flags: flagsOf(options), text, replacement }, t('too_slow'));
    const count = t('match_count', { count: new Intl.NumberFormat(locale).format(matches.length) });
    const lines = matches.map((match, index) =>
        [`${index + 1}. [${match.index}–${match.index + match.text.length}] ${match.text}`, ...match.groups.map((group) => `   ${group.name}: ${group.value ?? '—'}`)].join('\n'),
    );

    return {
        output: [count, ...lines, ...(replaced === null ? [] : ['', `${t('replaced')}:`, replaced])].join('\n'),
        preview: { count, matches, text, replaced, replacedLabel: t('replaced') },
    };
}

function element(tag, className, content = '') {
    const node = Object.assign(document.createElement(tag), { className });

    node.append(...[content].flat());

    return node;
}

export function renderPreview(container, preview) {
    if (!preview?.matches) {
        container.replaceChildren(...(preview?.empty ? [element('p', 'result-empty', preview.empty)] : []));

        return;
    }

    const highlighted = [];
    let position = 0;

    preview.matches.forEach((match, index) => {
        highlighted.push(preview.text.slice(position, match.index), element('mark', index % 2 === 0 ? '' : 'is-odd', match.text));
        position = match.index + match.text.length;
    });

    highlighted.push(preview.text.slice(position));

    const list = preview.matches.slice(0, MAX_LISTED).map((match) => {
        const groups = match.groups.map((group) => element('div', 'regex-group', [element('span', 'regex-name', group.name), element('code', '', group.value ?? '—')]));

        return element('li', '', [element('div', 'regex-match', [element('span', 'regex-name', `${match.index}–${match.index + match.text.length}`), element('code', '', match.text)]), ...groups]);
    });

    const text = element('pre', 'regex-text', highlighted);

    text.dir = 'auto';

    container.replaceChildren(
        element('p', 'regex-count', preview.count),
        ...(preview.text === '' ? [] : [text]),
        ...(list.length === 0 ? [] : [element('ol', 'regex-list', list)]),
        ...(preview.replaced === null ? [] : [element('p', 'regex-count', preview.replacedLabel), element('pre', 'regex-text', preview.replaced)]),
    );
}
