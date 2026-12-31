import { pick, randomInt } from '../lib/words.js';

const OPENING = ['lorem', 'ipsum', 'dolor', 'sit', 'amet', 'consectetur', 'adipiscing', 'elit'];

const WORDS = [
    ...OPENING, 'a', 'ac', 'accumsan', 'aenean', 'aliquam', 'aliquet', 'ante', 'arcu', 'at', 'auctor', 'augue', 'bibendum', 'blandit', 'commodo',
    'condimentum', 'congue', 'convallis', 'cras', 'cursus', 'dapibus', 'diam', 'dictum', 'dignissim', 'donec', 'dui', 'egestas', 'eget', 'eleifend',
    'elementum', 'enim', 'erat', 'eros', 'est', 'et', 'eu', 'euismod', 'facilisis', 'faucibus', 'felis', 'fermentum', 'feugiat', 'finibus',
    'fringilla', 'fusce', 'gravida', 'habitant', 'hendrerit', 'iaculis', 'id', 'imperdiet', 'in', 'integer', 'interdum', 'justo', 'lacinia',
    'lacus', 'laoreet', 'lectus', 'leo', 'libero', 'ligula', 'lobortis', 'luctus', 'maecenas', 'magna', 'malesuada', 'massa', 'mattis', 'mauris',
    'metus', 'mi', 'molestie', 'mollis', 'morbi', 'nam', 'nec', 'neque', 'nibh', 'nisi', 'nisl', 'non', 'nulla', 'nunc', 'odio', 'orci', 'ornare',
    'pellentesque', 'pharetra', 'placerat', 'porta', 'porttitor', 'posuere', 'praesent', 'pretium', 'proin', 'pulvinar', 'purus', 'quam', 'quis',
    'rhoncus', 'risus', 'rutrum', 'sagittis', 'sapien', 'scelerisque', 'sed', 'sem', 'semper', 'sodales', 'sollicitudin', 'suscipit', 'suspendisse',
    'tellus', 'tempor', 'tempus', 'tincidunt', 'tortor', 'tristique', 'turpis', 'ullamcorper', 'ultrices', 'urna', 'ut', 'varius', 'vel', 'velit',
    'vestibulum', 'vitae', 'vivamus', 'volutpat', 'vulputate',
];

const between = (min, max) => min + randomInt(max - min + 1);
const capitalize = (text) => text[0].toUpperCase() + text.slice(1);

/** Random words without the same word twice in a row, optionally opening with "lorem ipsum dolor…". */
export function words(count, opening = false) {
    const list = opening ? OPENING.slice(0, count) : [];

    while (list.length < count) {
        const word = pick(WORDS);

        if (word !== list.at(-1)) {
            list.push(word);
        }
    }

    return list;
}

function sentence(opening) {
    const list = words(between(opening ? 9 : 6, 15), opening);

    /* A comma after the greeting, or somewhere in the middle of longer sentences. */
    if (opening) {
        list[4] += ',';
    } else if (list.length > 9) {
        list[between(2, list.length - 4)] += ',';
    }

    return `${capitalize(list.join(' '))}.`;
}

function sentences(count, opening) {
    return Array.from({ length: count }, (_, index) => sentence(opening && index === 0));
}

export function transform(input, { lorem_unit: unit, count, start_with_lorem: opening, html_tags: html }) {
    const amount = Math.min(Math.max(Math.round(Number(count)) || 1, 1), 1000);

    if (unit === 'words') {
        const text = capitalize(words(amount, opening).join(' '));

        return html ? `<p>${text}</p>` : text;
    }

    if (unit === 'sentences') {
        const text = sentences(amount, opening).join(' ');

        return html ? `<p>${text}</p>` : text;
    }

    const paragraphs = Array.from({ length: amount }, (_, index) => sentences(between(4, 7), opening && index === 0).join(' '));

    return paragraphs.map((text) => (html ? `<p>${text}</p>` : text)).join(html ? '\n' : '\n\n');
}

export function extension({ html_tags: html }) {
    return html ? 'html' : 'txt';
}
