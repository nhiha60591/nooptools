import { pick } from '../lib/words.js';

/** Traditional English tongue twisters. */
const TWISTERS = [
    'Peter Piper picked a peck of pickled peppers.',
    'She sells seashells by the seashore.',
    'How much wood would a woodchuck chuck if a woodchuck could chuck wood?',
    'Red lorry, yellow lorry.',
    'Unique New York.',
    'Toy boat. Toy boat. Toy boat.',
    'Fuzzy Wuzzy was a bear. Fuzzy Wuzzy had no hair. Fuzzy Wuzzy wasn\'t fuzzy, was he?',
    'I scream, you scream, we all scream for ice cream.',
    'Betty Botter bought some butter, but she said the butter\'s bitter.',
    'A proper copper coffee pot.',
    'Six slippery snails slid slowly seaward.',
    'Fred fed Ted bread, and Ted fed Fred bread.',
    'Irish wristwatch.',
    'Truly rural.',
    'Which witch is which?',
    'Eleven benevolent elephants.',
    'Rubber baby buggy bumpers.',
    'Lesser leather never weathered wetter weather better.',
    'Four fine fresh fish for you.',
    'A big black bug bit a big black bear.',
    'Can you can a can as a canner can can a can?',
    'I saw Susie sitting in a shoeshine shop.',
    'Six sticky skeletons.',
    'Greek grapes.',
    'Mixed biscuits.',
    'Black background, brown background.',
    'Thin sticks, thick bricks.',
    'Willy\'s real rear wheel.',
    'Nine nice night nurses nursing nicely.',
    'Stupid superstition.',
    'A skunk sat on a stump and thunk the stump stunk.',
    'Good blood, bad blood.',
    'Specific Pacific.',
    'The sixth sick sheik\'s sixth sheep\'s sick.',
    'Freshly fried flying fish.',
];

export function transform() {
    return pick(TWISTERS);
}
