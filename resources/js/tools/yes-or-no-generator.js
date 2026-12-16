import { randomInt } from '../lib/words.js';

/**
 * A fair coin flip between yes and no, with "maybe" as an optional third answer.
 */
export function transform(input, { include_maybe: includeMaybe }, { t }) {
    const answers = includeMaybe ? ['yes', 'no', 'maybe'] : ['yes', 'no'];

    return t(answers[randomInt(answers.length)]);
}
