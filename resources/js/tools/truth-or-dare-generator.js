import { pick, randomInt } from '../lib/words.js';

/** Family-friendly prompts for parties and game nights. */
const TRUTHS = [
    'What is the most embarrassing song on your playlist?',
    'What is a food you secretly cannot stand?',
    'Who was your first celebrity crush?',
    'What is the silliest thing you have cried about?',
    'What is the worst gift you have ever received?',
    'Have you ever pretended to be sick to skip something?',
    'What is the strangest dream you remember?',
    'What is a habit you are trying to break?',
    'What was your most awkward moment at school or work?',
    'What is the longest you have gone without showering?',
    'Which app do you open most often?',
    'What is something you have never told your best friend?',
    'What is the most childish thing you still do?',
    'What is a movie that everyone loves but you do not?',
    'Have you ever laughed at the wrong moment? What happened?',
    'What is your most irrational fear?',
    'What is the last lie you told?',
    'If you could swap lives with someone here for a day, who would it be?',
    'What is the weirdest thing you have searched online?',
    'What is the most trouble you got into as a kid?',
    'What talent do you wish you had?',
    'What is your guilty pleasure TV show?',
    'Have you ever re-gifted a present?',
    'What is the worst haircut you have had?',
    'What is something you are proud of but rarely talk about?',
    'What would your perfect day look like?',
    'Who in this room would survive longest on a desert island?',
    'What is a rule you broke and never got caught?',
    'What is the funniest thing that happened to you this year?',
    'What is a secret skill nobody here knows about?',
];

const DARES = [
    'Talk in a robot voice until your next turn.',
    'Do your best impression of someone in the room.',
    'Sing the chorus of a song chosen by the group.',
    'Dance with no music for 30 seconds.',
    'Speak only in questions until your next turn.',
    'Let the group give you a new nickname for the rest of the game.',
    'Do 15 jumping jacks.',
    'Tell a joke. If nobody laughs, tell another one.',
    'Balance a spoon on your nose for 10 seconds.',
    'Hold a plank for 30 seconds.',
    'Speak in an accent of the group\'s choice for three rounds.',
    'Draw a portrait of the person to your left with your eyes closed.',
    'Act out a famous movie scene without words until someone guesses it.',
    'Say the alphabet backwards as fast as you can.',
    'Walk like a penguin across the room and back.',
    'Make up a short poem about the person to your right.',
    'Do your best evil villain laugh.',
    'Keep a straight face while everyone tries to make you laugh for 30 seconds.',
    'Imitate an animal chosen by the group until someone guesses it.',
    'Give a 30-second speech about why socks are important.',
    'Wear a sock on one hand until your next turn.',
    'Pretend to be a news reporter describing what is happening in the room.',
    'Try to lick your elbow.',
    'Compliment every person in the room.',
    'Do your best runway walk.',
    'Let someone style your hair any way they like.',
    'Spin around ten times, then try to walk in a straight line.',
    'Describe your day as if it were a nature documentary.',
    'Hum a song until someone guesses it.',
    'Say a tongue twister three times fast.',
];

export function transform(input, { type }, { t }) {
    const kind = type === 'random' ? ['truth', 'dare'][randomInt(2)] : type;

    return `${t(kind)}: ${pick(kind === 'dare' ? DARES : TRUTHS)}`;
}
