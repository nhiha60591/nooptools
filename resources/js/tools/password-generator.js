import { randomInt } from '../lib/words.js';

/** Character sets by the option that turns them on. */
export const SETS = {
    include_uppercase: 'ABCDEFGHIJKLMNOPQRSTUVWXYZ',
    include_lowercase: 'abcdefghijklmnopqrstuvwxyz',
    include_numbers: '0123456789',
    include_symbols: '!@#$%^&*()-_=+[]{};:,.?',
};

const LOOKALIKES = /[Il1O0o]/g;

const clamp = (value, min, max, fallback) => Math.min(Math.max(Math.round(Number(value)) || fallback, min), max);

/**
 * A random password with at least one character of every set. Whole passwords are
 * drawn again until that holds, so every allowed password is equally likely.
 *
 * @param {string[]} sets
 */
export function password(length, sets) {
    const alphabet = sets.join('');

    for (;;) {
        const characters = Array.from({ length }, () => alphabet[randomInt(alphabet.length)]);

        if (sets.every((set) => characters.some((character) => set.includes(character)))) {
            return characters.join('');
        }
    }
}

export function transform(input, options, { t }) {
    const sets = Object.entries(SETS)
        .filter(([option]) => options[option] === true)
        .map(([, characters]) => (options.exclude_similar ? characters.replace(LOOKALIKES, '') : characters));

    if (sets.length === 0) {
        throw new Error(t('choose_characters'));
    }

    const length = clamp(options.length, 4, 128, 16);

    return Array.from({ length: clamp(options.count, 1, 100, 5) }, () => password(length, sets)).join('\n');
}
