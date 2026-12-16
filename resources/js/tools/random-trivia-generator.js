import { randomInt } from '../lib/words.js';

/** General-knowledge questions with their answers. */
const TRIVIA = [
    ['What is the largest planet in our solar system?', 'Jupiter'],
    ['How many continents are there on Earth?', 'Seven'],
    ['What is the chemical symbol for gold?', 'Au'],
    ['What is the hardest natural substance?', 'Diamond'],
    ['Which planet is known as the Red Planet?', 'Mars'],
    ['How many bones are in the adult human body?', '206'],
    ['What is the largest ocean on Earth?', 'The Pacific Ocean'],
    ['What gas do plants absorb from the air for photosynthesis?', 'Carbon dioxide'],
    ['What is the boiling point of water at sea level in Celsius?', '100 °C'],
    ['Which is the smallest prime number?', '2'],
    ['How many sides does a hexagon have?', 'Six'],
    ['What is the longest bone in the human body?', 'The femur (thigh bone)'],
    ['What is the capital of Australia?', 'Canberra'],
    ['What is the capital of Canada?', 'Ottawa'],
    ['Which is the largest hot desert in the world?', 'The Sahara'],
    ['What is the tallest mountain above sea level?', 'Mount Everest'],
    ['How many players are on the field for one soccer team?', 'Eleven'],
    ['What is the freezing point of water in Fahrenheit?', '32 °F'],
    ['Which organ pumps blood around the body?', 'The heart'],
    ['What is the largest mammal?', 'The blue whale'],
    ['How many legs does a spider have?', 'Eight'],
    ['Which element has the chemical symbol O?', 'Oxygen'],
    ['What is the square root of 144?', '12'],
    ['How many minutes are in a day?', '1,440'],
    ['Which planet has the most prominent ring system?', 'Saturn'],
    ['What is the main language spoken in Brazil?', 'Portuguese'],
    ['How many strings does a standard guitar have?', 'Six'],
    ['What do bees make?', 'Honey'],
    ['What is the closest star to Earth?', 'The Sun'],
    ['Which ocean lies between Africa and Australia?', 'The Indian Ocean'],
    ['How many days are in a leap year?', '366'],
    ['What is H2O better known as?', 'Water'],
    ['Which animal is known as the king of the jungle?', 'The lion'],
    ['What is the fastest land animal?', 'The cheetah'],
    ['How many colors are in a rainbow?', 'Seven'],
    ['What shape has three sides?', 'A triangle'],
    ['Which planet is closest to the Sun?', 'Mercury'],
    ['What is the largest country by area?', 'Russia'],
    ['How many hours are in a week?', '168'],
    ['Which metal is liquid at room temperature?', 'Mercury'],
    ['What is the currency of Japan?', 'The yen'],
    ['How many teeth does an adult human usually have?', '32'],
    ['Which bird is a symbol of peace?', 'The dove'],
    ['What is the largest organ of the human body?', 'The skin'],
    ['How many zeros are in one million?', 'Six'],
];

export function transform(input, { count }, { t }) {
    const total = Math.min(Math.max(Number(count) || 1, 1), 20);
    const pool = [...TRIVIA];

    return Array.from({ length: Math.min(total, pool.length) }, () => {
        const [question, answer] = pool.splice(randomInt(pool.length), 1)[0];

        return `${t('question')}: ${question}\n${t('answer')}: ${answer}`;
    }).join('\n\n');
}
