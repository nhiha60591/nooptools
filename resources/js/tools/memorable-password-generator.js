import { ADJECTIVES, NOUNS, randomInt, VERBS } from '../lib/words.js';

/**
 * Passphrases of random common words, picked with crypto.getRandomValues().
 * Each word adds about 8.8 bits of entropy; the optional number about 6.6.
 */
const WORDS = [...new Set([...ADJECTIVES, ...NOUNS, ...VERBS])];
const SEPARATORS = { hyphen: '-', space: ' ', dot: '.', underscore: '_', none: '' };
const SUGGESTIONS = 5;

function passphrase({ words, separator, capitalize, add_number: addNumber }) {
    const parts = Array.from({ length: Math.min(Math.max(Number(words) || 4, 3), 10) }, () => WORDS[randomInt(WORDS.length)]).map((word) =>
        capitalize ? word[0].toUpperCase() + word.slice(1) : word,
    );

    if (addNumber) {
        parts.push(String(randomInt(100)));
    }

    return parts.join(SEPARATORS[separator] ?? '-');
}

export function transform(input, options, { t }) {
    const count = Math.min(Math.max(Number(options.words) || 4, 3), 10);
    const bits = Math.round(count * Math.log2(WORDS.length) + (options.add_number ? Math.log2(100) : 0));
    const list = Array.from({ length: SUGGESTIONS }, () => passphrase(options));

    return `${list.join('\n')}\n\n${t('strength', { bits })}`;
}
