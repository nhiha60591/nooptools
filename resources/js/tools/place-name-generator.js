import { pick } from '../lib/words.js';

/**
 * Fictional place names for stories, games and tabletop campaigns.
 */
const TOWN_START = ['Ash', 'Bel', 'Black', 'Bram', 'Briar', 'Cold', 'Elm', 'Fair', 'Fox', 'Glen', 'Green', 'Hawk', 'High', 'Kings', 'Lark', 'Mill', 'Oak', 'Red', 'River', 'Stone', 'Thorn', 'West', 'Willow', 'Wolf'];
const TOWN_END = ['bridge', 'brook', 'bury', 'by', 'dale', 'field', 'ford', 'gate', 'haven', 'hollow', 'holm', 'mere', 'moor', 'stead', 'thorpe', 'ton', 'vale', 'wick', 'wood', 'worth'];
const REALM_START = ['Ar', 'Bel', 'Cal', 'Dra', 'El', 'Gal', 'Ith', 'Kor', 'Lor', 'Mal', 'Nor', 'Os', 'Rav', 'Sar', 'Tal', 'Val', 'Yr', 'Zan'];
const REALM_END = ['adia', 'agon', 'andor', 'aria', 'avel', 'dor', 'endia', 'heim', 'ia', 'mar', 'mere', 'oria', 'oth', 'reth', 'wyn'];
const REALM_KIND = ['Kingdom', 'Empire', 'Realm', 'Principality', 'Grand Duchy', 'Free Cities'];
const ADJECTIVE = ['Whispering', 'Shattered', 'Silent', 'Forgotten', 'Golden', 'Hollow', 'Crimson', 'Misty', 'Sunken', 'Frozen', 'Emerald', 'Howling', 'Ancient', 'Shimmering', 'Burning', 'Twilight'];
const LANDFORM = ['Hollow', 'Peaks', 'Marsh', 'Woods', 'Falls', 'Cliffs', 'Glade', 'Caverns', 'Shore', 'Valley', 'Ridge', 'Isles', 'Steppe', 'Mire', 'Canyon', 'Grove'];
const MAGIC_SCHOOL = ['Academy', 'College', 'Institute', 'Conservatory', 'Lyceum', 'School'];
const MAGIC_TOPIC = ['the Arcane Arts', 'Spellcraft', 'Elemental Magic', 'the Hidden Stars', 'Enchantment', 'Runes and Wards', 'Alchemy', 'the Seven Moons', 'Wandering Wizards'];
const SCHOOL_START = ['Maple', 'Cedar', 'Oak', 'Pine', 'Lakeside', 'Riverside', 'Hillcrest', 'Brookfield', 'Sunnyvale', 'Westwood', 'Northgate', 'Meadowbrook', 'Fairview', 'Greenfield', 'Stonebridge'];
const SCHOOL_KIND = ['Elementary School', 'Middle School', 'High School', 'Academy', 'Preparatory School', 'Community College', 'School of Arts'];
const SETTING_PLACE = ['A floating city', 'A desert outpost', 'An underwater research station', 'A mountain monastery', 'A crumbling space station', 'A village built inside a giant tree', 'A neon-lit port town', 'An abandoned amusement park', 'A clockwork castle', 'A frozen fishing village', 'A library that never ends', 'A train that never stops'];
const SETTING_DETAIL = ['where it has not rained in a hundred years', 'hidden from every map', 'ruled by a council of children', 'where the sun sets twice a day', 'on the eve of a great festival', 'recovering from a long war', 'where magic was outlawed', 'run entirely by robots', 'at the edge of a sleeping volcano', 'where every door leads somewhere else', 'during the longest night of the year', 'cut off by a mysterious fog'];

const GENERATORS = {
    town: () => pick(TOWN_START) + pick(TOWN_END),
    kingdom: () => `${pick(REALM_KIND)} of ${pick(REALM_START)}${pick(REALM_END)}`,
    location: () => `The ${pick(ADJECTIVE)} ${pick(LANDFORM)}`,
    magic_school: () => `${pick(TOWN_START)}${pick(TOWN_END)} ${pick(MAGIC_SCHOOL)} of ${pick(MAGIC_TOPIC)}`,
    school: () => `${pick(SCHOOL_START)} ${pick(SCHOOL_KIND)}`,
    setting: () => `${pick(SETTING_PLACE)} ${pick(SETTING_DETAIL)}.`,
};

export function transform(input, { place, count }) {
    const total = Math.min(Math.max(Number(count) || 1, 1), 100);
    const generate = GENERATORS[place] ?? GENERATORS.town;

    return Array.from({ length: total }, generate).join('\n');
}
