import { pick } from '../lib/words.js';

/**
 * Book titles from genre templates: "{noun}" and "{adjective}" are filled from genre word lists.
 */
const GENRES = {
    fantasy: {
        templates: ['The {adjective} {noun}', 'The {noun} of {place}', '{noun} and {noun}', 'The Last {noun}', 'A {noun} of {noun}s', 'Heir of the {adjective} {noun}'],
        adjectives: ['Broken', 'Silver', 'Hidden', 'Shadowed', 'Burning', 'Forgotten', 'Endless', 'Crimson'],
        nouns: ['Crown', 'Dragon', 'Throne', 'Blade', 'Kingdom', 'Prophecy', 'Witch', 'Storm', 'Raven', 'Thorn'],
        places: ['Embers', 'the North', 'Starfall', 'Ashes', 'the Deep Wood', 'Glass'],
    },
    mystery: {
        templates: ['The {adjective} {noun}', 'Murder at {place}', 'The {noun} in the {place}', 'Who Took the {noun}?', 'The Case of the {adjective} {noun}', 'A {noun} Too Late'],
        adjectives: ['Silent', 'Missing', 'Last', 'Locked', 'Crooked', 'Quiet', 'Vanishing', 'Unseen'],
        nouns: ['Witness', 'Key', 'Letter', 'Portrait', 'Clue', 'Stranger', 'Alibi', 'Secret', 'Diary', 'Inheritance'],
        places: ['Hollow House', 'the Lighthouse', 'Blackmoor Manor', 'the Midnight Train', 'the Library', 'Willow Lane'],
    },
    romance: {
        templates: ['The {adjective} {noun}', 'A {noun} in {place}', 'Love in the Time of {noun}s', 'Meet Me at {place}', 'Our {adjective} Summer', 'The {noun} Next Door'],
        adjectives: ['Sweet', 'Second', 'Unexpected', 'Perfect', 'Stolen', 'Golden', 'Midnight', 'Secret'],
        nouns: ['Promise', 'Letter', 'Kiss', 'Heart', 'Wedding', 'Summer', 'Chance', 'Bakery', 'Dance', 'Proposal'],
        places: ['Paris', 'the Bookshop', 'the Seaside', 'Rosewood Inn', 'the Vineyard', 'Snowfall Lodge'],
    },
    scifi: {
        templates: ['The {adjective} {noun}', '{noun} Protocol', 'Beyond the {adjective} {noun}', 'The Last {noun} of {place}', 'Children of the {noun}', 'Signal from {place}'],
        adjectives: ['Quantum', 'Silent', 'Infinite', 'Dark', 'Final', 'Artificial', 'Red', 'Hollow'],
        nouns: ['Star', 'Signal', 'Machine', 'Colony', 'Horizon', 'Orbit', 'Android', 'Frontier', 'Void', 'Eclipse'],
        places: ['Mars', 'Andromeda', 'Station Nine', 'the Outer Rim', 'Kepler', 'the Deep Sky'],
    },
    thriller: {
        templates: ['The {adjective} {noun}', 'No {noun} Left', 'The {noun} Game', 'Before the {noun}', 'Run from {place}', 'Dead {noun}'],
        adjectives: ['Silent', 'Final', 'Perfect', 'Deadly', 'Hidden', 'Broken', 'Last', 'Cold'],
        nouns: ['Hour', 'Target', 'Witness', 'Lie', 'Deal', 'Escape', 'Code', 'Agent', 'Countdown', 'Ransom'],
        places: ['Berlin', 'the Border', 'the Safe House', 'Room 13', 'the City', 'the Island'],
    },
};

function title(genre) {
    const words = GENRES[genre] ?? GENRES[pick(Object.keys(GENRES))];

    return pick(words.templates)
        .replace(/\{adjective\}/g, () => pick(words.adjectives))
        .replace(/\{noun\}/g, () => pick(words.nouns))
        .replace(/\{place\}/g, () => pick(words.places));
}

export function transform(input, { genre, count }) {
    const total = Math.min(Math.max(Number(count) || 1, 1), 100);

    return Array.from({ length: total }, () => title(genre)).join('\n');
}
