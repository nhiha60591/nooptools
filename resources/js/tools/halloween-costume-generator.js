import { pick } from '../lib/words.js';

/** A costume idea from a twist and a character type, e.g. "a sleepy vampire". */
const TWISTS = ['sleepy', 'retired', 'disco', 'zombie', 'pirate', 'astronaut', 'cowboy', 'superhero', 'grumpy', 'royal', 'tiny', 'giant', 'steampunk', 'glow-in-the-dark', 'vintage', 'robot', 'haunted', 'cheerful', 'detective', 'vegetarian'];
const CHARACTERS = ['vampire', 'witch', 'ghost', 'mummy', 'werewolf', 'skeleton', 'pumpkin', 'scarecrow', 'mad scientist', 'black cat', 'bat', 'wizard', 'dragon', 'alien', 'knight', 'ninja', 'chef', 'mermaid', 'dinosaur', 'fortune teller', 'lighthouse keeper', 'bee', 'traffic cone', 'jellyfish'];
const GROUPS = ['the cast of a haunted house', 'a family of friendly ghosts', 'a box of crayons', 'the planets of the solar system', 'a pack of playing cards', 'a fruit salad', 'a deck of tarot cards', 'a crew of space pirates'];

const article = (word) => (/^[aeiou]/i.test(word) ? 'an' : 'a');

export function transform(input, { group, count }) {
    const total = Math.min(Math.max(Number(count) || 1, 1), 50);

    return Array.from({ length: total }, () => {
        if (group) {
            const idea = pick(GROUPS);

            return idea[0].toUpperCase() + idea.slice(1);
        }

        const idea = `${pick(TWISTS)} ${pick(CHARACTERS)}`;

        return `${article(idea)[0].toUpperCase()}${article(idea).slice(1)} ${idea}`;
    }).join('\n');
}
