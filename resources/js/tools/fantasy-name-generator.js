import { pick, randomInt } from '../lib/words.js';

/**
 * Names built from syllables and epithets chosen for each style, so every name is new.
 * "titled" styles add a title or epithet, e.g. "Borin Ironhand".
 */
const STYLES = {
    fantasy: { first: ['Ael', 'Bra', 'Cae', 'Dor', 'Ely', 'Fen', 'Gal', 'Ith', 'Kae', 'Lor', 'Mor', 'Nym', 'Ory', 'Ryn', 'Sel', 'Tor', 'Val', 'Zar'], last: ['adon', 'aris', 'eth', 'ian', 'iel', 'ion', 'ith', 'ora', 'ric', 'riel', 'thas', 'wyn', 'yra'], epithets: ['of the North', 'the Wanderer', 'Lightbringer', 'the Bold', 'Stormborn', 'of the Vale'] },
    elf: { first: ['Ae', 'Cal', 'Ela', 'Fae', 'Gil', 'Ila', 'Lae', 'Mi', 'Nai', 'Syl', 'Tha', 'Vae', 'Ylla'], last: ['dris', 'lanor', 'lindra', 'lith', 'marien', 'nara', 'riel', 'sandra', 'thien', 'valor', 'wen'], epithets: ['Moonwhisper', 'Leafsong', 'Starbloom', 'Silverbrook', 'Dawnpetal', 'Windrunner'] },
    dwarf: { first: ['Bal', 'Bor', 'Brom', 'Dur', 'Gim', 'Grun', 'Har', 'Kil', 'Mor', 'Thor', 'Thra', 'Ul'], last: ['din', 'gar', 'grim', 'in', 'li', 'nar', 'rak', 'rik', 'stad', 'unn'], epithets: ['Ironhand', 'Stonebeard', 'Deepdelver', 'Forgeheart', 'Anvilbrow', 'Goldvein', 'Hammerfall'] },
    wizard: { first: ['Al', 'Bal', 'Cor', 'Eld', 'Mal', 'Mer', 'Or', 'Quin', 'Raz', 'Thal', 'Xan', 'Zeb'], last: ['abrax', 'adorn', 'astor', 'azar', 'ebrand', 'imer', 'ion', 'ius', 'oth', 'udon'], epithets: ['the Grey', 'the Wise', 'of the Seven Stars', 'Spellweaver', 'the Arcane', 'Runekeeper', 'of the Hidden Tower'] },
    vampire: { first: ['Ana', 'Cas', 'Dra', 'Ele', 'Lu', 'Mar', 'Nos', 'Sev', 'Vio', 'Vla', 'Xa'], last: ['cian', 'dimir', 'drea', 'ferat', 'mira', 'nia', 'ra', 'rin', 'sia', 'tov', 'vane'], epithets: ['Nightshade', 'Bloodmoon', 'of House Ravencrest', 'the Eternal', 'Duskwalker', 'the Pale'] },
    dragonborn: { first: ['Ar', 'Bal', 'Dra', 'Ghe', 'Kri', 'Med', 'Nad', 'Rho', 'Sha', 'Tor', 'Vrak', 'Zor'], last: ['asar', 'gash', 'jhan', 'kaar', 'ndar', 'rax', 'sar', 'thar', 'uun', 'vash'], epithets: ['Flamescale', 'Ashclaw', 'Thunderbreath', 'Emberhorn', 'Stormwing', 'Frostfang'] },
    tiefling: { first: ['Ak', 'Bel', 'Dam', 'Ek', 'Kal', 'Lev', 'Mor', 'Nem', 'Orth', 'Ska', 'Za'], last: ['adar', 'akos', 'ella', 'emnon', 'ia', 'ira', 'ithea', 'menos', 'rai', 'ria'], epithets: ['Hope', 'Sorrow', 'Ember', 'Whisper', 'Torment', 'Glory', 'Riddle', 'Mercy'] },
    cultist: { first: ['Brother', 'Sister', 'Elder', 'Acolyte', 'Keeper', 'Herald', 'Seer'], last: ['Ash', 'Ember', 'Hollow', 'Mire', 'Murmur', 'Sorrow', 'Thorn', 'Veil', 'Wane', 'Wick'], epithets: ['of the Drowned Choir', 'of the Pale Flame', 'of the Endless Night', 'of the Silent Eye', 'of the Ninth Bell'] },
    god: { first: ['Ae', 'Bal', 'Cy', 'Ish', 'Kor', 'Ny', 'Os', 'Phae', 'Sol', 'Tyr', 'Ur', 'Vey'], last: ['anos', 'ara', 'eion', 'ethra', 'ion', 'ira', 'ius', 'mos', 'thys', 'una'], epithets: ['God of Storms', 'Goddess of Harvest', 'Keeper of the Dead', 'Lord of the Forge', 'Lady of the Moon', 'Bringer of Dawn', 'Weaver of Fate'] },
    villager: { first: ['Ada', 'Bram', 'Clem', 'Dot', 'Edwin', 'Flora', 'Gus', 'Hattie', 'Ivo', 'Josie', 'Ned', 'Olive', 'Pip', 'Rosa', 'Tam', 'Wilma'], last: [''], epithets: ['the Baker', 'the Miller', 'the Shepherd', 'the Smith', 'the Weaver', 'the Fisher', 'the Brewer', 'the Gardener'] },
    goth: { first: ['Ash', 'Coral', 'Damon', 'Ebony', 'Lilith', 'Morgan', 'Onyx', 'Raven', 'Salem', 'Thorn', 'Vesper', 'Willow'], last: [''], epithets: ['Blackwood', 'Nightingale', 'Grimsby', 'Moonfall', 'Ashgrove', 'Crowe', 'Hollowell', 'Vale'] },
    victorian: { first: ['Albert', 'Arthur', 'Beatrice', 'Charlotte', 'Clara', 'Edmund', 'Eleanor', 'Florence', 'Harriet', 'Henry', 'Josephine', 'Matilda', 'Percival', 'Rupert', 'Theodore', 'Winifred'], last: [''], epithets: ['Ashworth', 'Blackwell', 'Cavendish', 'Fairfax', 'Hargreaves', 'Pemberton', 'Thornbury', 'Whitmore', 'Wolcott'] },
};

const FULL_NAME_STYLES = new Set(['villager', 'goth', 'victorian']);

function name(style) {
    const parts = STYLES[style] ?? STYLES.fantasy;

    if (FULL_NAME_STYLES.has(style)) {
        return `${pick(parts.first)} ${pick(parts.epithets)}`;
    }

    if (style === 'cultist') {
        return `${pick(parts.first)} ${pick(parts.last)} ${pick(parts.epithets)}`;
    }

    const base = pick(parts.first) + pick(parts.last);
    const withEpithet = style === 'god' || style === 'tiefling' || randomInt(2) === 0;

    return withEpithet ? `${base}${style === 'god' ? ',' : ''} ${pick(parts.epithets)}` : base;
}

export function transform(input, { style, count }) {
    const total = Math.min(Math.max(Number(count) || 1, 1), 100);

    return Array.from({ length: total }, () => name(style)).join('\n');
}
