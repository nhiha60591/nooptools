import { ADJECTIVES, NOUNS, pick, randomInt } from '../lib/words.js';

/**
 * Usernames from a random adjective and noun, for games, streaming or test accounts.
 */
const STYLES = {
    pascal: (words) => words.map((word) => word[0].toUpperCase() + word.slice(1)).join(''),
    camel: (words) => words[0] + words.slice(1).map((word) => word[0].toUpperCase() + word.slice(1)).join(''),
    snake: (words) => words.join('_'),
    kebab: (words) => words.join('-'),
    lower: (words) => words.join(''),
};

export function transform(input, { count, case: style, add_number: addNumber }) {
    const total = Math.min(Math.max(Number(count) || 1, 1), 100);
    const format = STYLES[style] ?? STYLES.pascal;

    return Array.from({ length: total }, () => format([pick(ADJECTIVES), pick(NOUNS)]) + (addNumber ? randomInt(1000) : '')).join('\n');
}
