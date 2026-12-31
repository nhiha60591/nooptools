/**
 * Formats YAML without touching its values: numbers, quotes, anchors and tags
 * are written back as they were typed. The parser drops comments, so they are
 * carried through the formatter as markers on the nearest key or value.
 */
import { CORE_SCHEMA, eventsToAst, EVENT_ID, parseEvents, present, SCALAR_STYLE, visit } from 'js-yaml';

const STR_TAG = 'tag:yaml.org,2002:str';

function parse(source) {
    const events = parseEvents(source, {});

    return { events, documents: eventsToAst(events, { schema: CORE_SCHEMA, source }) };
}

function scalarsOf(documents) {
    const scalars = [];

    visit(documents, (node) => {
        if (node.kind === 'scalar') {
            scalars.push(node);
        }
    });

    return scalars;
}

/** Comments with their place: "after" the scalar on the same line, or on a line of their own "before" the next one. */
export function commentsOf(source, events) {
    const scalars = events.filter((event) => event.type === EVENT_ID.SCALAR).map((event, index) => ({ index, start: event.valueStart, end: event.valueEnd }));
    const written = scalars.filter(({ start }) => start >= 0);
    const comments = [];
    let next = 0;

    for (let position = source.indexOf('#'); position !== -1; position = source.indexOf('#', position + 1)) {
        while (next < written.length && written[next].end <= position) {
            next++;
        }

        const inside = written[next] && written[next].start <= position;

        if (inside || !/^$|[\s]/.test(source[position - 1] ?? '')) {
            continue;
        }

        const lineStart = source.lastIndexOf('\n', position - 1) + 1;
        const lineEnd = source.indexOf('\n', position);
        const text = source.slice(position, lineEnd === -1 ? undefined : lineEnd).trimEnd();
        /* A comment after a bare "-" has no value on its line, so it goes with the next one too. */
        const ownLine = (written[next - 1]?.start ?? -1) < lineStart && (written[next - 1]?.end ?? -1) <= lineStart;
        const place = ownLine ? 'before' : 'after';
        const target = ownLine ? written[next] : written[next - 1];

        comments.push({ text, place: target ? place : 'end', target: target?.index ?? null });
        position += text.length - 1;
    }

    return comments;
}

function sortKeys(documents) {
    visit(documents, (node) => {
        if (node.kind === 'mapping') {
            node.items.sort((first, second) => {
                const [a, b] = [String(first.key.value ?? ''), String(second.key.value ?? '')];

                return a < b ? -1 : Number(a > b);
            });
        }
    });
}

function write(documents, indent) {
    return present(documents, { schema: CORE_SCHEMA, indent, lineWidth: -1 }).trimEnd();
}

/** Values of a document without their styles, to check that formatting changed none of them. */
function contentOf(documents) {
    return JSON.stringify(documents, (key, value) => (key === 'style' || key === 'chomping' || key === 'explicitStart' || key === 'explicitEnd' ? undefined : value));
}

export function format(source, { indent, sort }) {
    const text = source.replace(/\r\n?/g, '\n');
    const plain = parse(text);

    if (sort) {
        sortKeys(plain.documents);
    }

    const bare = write(plain.documents, indent);
    const comments = commentsOf(text, plain.events);

    if (comments.length === 0) {
        return { output: bare, lostComments: false };
    }

    const { events, documents } = parse(text);
    const scalars = scalarsOf(documents);

    commentsOf(text, events).forEach((comment, index) => {
        if (comment.target !== null) {
            const node = scalars[comment.target];

            node.value += `\uE000${index}\uE001`;

            if (node.style === SCALAR_STYLE.PLAIN && !node.tagged) {
                node.tag = STR_TAG;
            }
        }
    });

    if (sort) {
        sortKeys(documents);
    }

    const lines = write(documents, indent)
        .split('\n')
        .flatMap((line) => {
            const found = Array.from(line.matchAll(/\uE000(\d+)\uE001/g), (match) => comments[Number(match[1])]);
            const after = found.filter(({ place }) => place === 'after').map(({ text: comment }) => ` ${comment}`);
            const margin = /^ */.exec(line)[0];

            return [
                ...found.filter(({ place }) => place === 'before').map(({ text: comment }) => margin + comment),
                line.replace(/\uE000\d+\uE001/g, '') + after.join(''),
            ];
        });

    const output = [...lines, ...comments.filter(({ target }) => target === null).map(({ text: comment }) => comment)].join('\n').trim();

    try {
        if (contentOf(parse(output).documents) === contentOf(parse(bare).documents)) {
            return { output, lostComments: false };
        }
    } catch {
        /* A comment ended up where YAML does not allow one. */
    }

    return { output: bare, lostComments: true };
}

export function transform(input, { indent, sort_keys: sort }, { t }) {
    let result;

    try {
        result = format(input, { indent: Number(indent) || 2, sort });
    } catch (error) {
        throw new Error(`${t('invalid')}: ${error.message}`);
    }

    return result.lostComments ? `# ${t('comments_removed')}\n${result.output}` : result.output;
}

export function extension() {
    return 'yml';
}
