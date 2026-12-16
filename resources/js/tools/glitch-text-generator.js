/**
 * "Zalgo" glitch text: random combining marks stacked above, through and below each letter.
 */
const ABOVE = [...'̍̎̄̅̿̑̆̐͒͗͑̇̈̊͂̓̈́͊͋͌̃̂̌͐̀́̋̏̒̓̔̽̉ͣͤͥͦͧͨͩͪͫͬͭͮͯ̾͛͆̚'];
const MIDDLE = [...'̴̵̶̡̢̧̨̛̀́̕͘͏̸̷͜͟͢͝͞͠͡҉'];
const BELOW = [...'̖̗̘̙̜̝̞̟̠̤̥̦̩̪̫̬̭̮̯̰̱̲̳̹̺̻̼͇͈͉͍͎͓͔͕͖͙͚̣ͅ'];

const AMOUNTS = { low: [1, 1, 1], medium: [3, 1, 3], high: [8, 2, 8] };

const random = (max) => crypto.getRandomValues(new Uint32Array(1))[0] % max;
const pick = (marks, count) => Array.from({ length: random(count + 1) }, () => marks[random(marks.length)]).join('');

export function transform(input, { intensity }) {
    const [above, middle, below] = AMOUNTS[intensity] ?? AMOUNTS.medium;

    return [...input].map((char) => (/\s/.test(char) ? char : char + pick(ABOVE, above) + pick(MIDDLE, middle) + pick(BELOW, below))).join('');
}
