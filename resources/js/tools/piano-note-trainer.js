/**
 * Piano note trainer: read a note on the staff and press its key.
 */
import { isBlack, noteName } from '../lib/music-theory.js';
import { keyboardKeys, keyboardState } from '../lib/piano.js';

const LETTERS = ['C', 'D', 'E', 'F', 'G', 'A', 'B'];
const LETTER_SEMITONES = [0, 2, 4, 5, 7, 9, 11];
const NEXT_NOTE_MS = 800;

/**
 * Notes are counted in staff steps (octave * 7 + letter, C4 = 28). "bottom" is
 * the lowest staff line; "from" and "to" allow one ledger line at each end.
 */
const CLEFS = {
    treble: { bottom: 30, from: 28, to: 40, keys: [60, 84] },
    bass: { bottom: 18, from: 16, to: 28, keys: [36, 60] },
};

const LINE_GAP = 12;
const BOTTOM_Y = 100;

const TREBLE_CLEF = '<g transform="translate(18 0)"><path d="M29 91C22 91 20 81 28 79C38 77 43 89 36 96C27 104 10 98 11 83C12 68 35 60 35 43C35 32 27 32 25 44C23 58 31 92 33 112C34 125 21 126 20 117" fill="none" stroke="currentColor" stroke-width="3" stroke-linecap="round"/><circle cx="23" cy="117" r="4"/></g>';
const BASS_CLEF = '<path d="M27 65C26 49 50 48 50 67C50 84 38 94 25 100" fill="none" stroke="currentColor" stroke-width="3.5" stroke-linecap="round"/><circle cx="30" cy="65" r="4.5"/><circle cx="58" cy="58" r="2.5"/><circle cx="58" cy="70" r="2.5"/>';

const random = (count) => Math.floor(Math.random() * count);

function midiOf(step) {
    return (Math.floor(step / 7) + 1) * 12 + LETTER_SEMITONES[step % 7];
}

/** A random note on the chosen staff; with accidentals, some are black keys. */
function randomNote(options) {
    const clef = options.clef === 'both_clefs' ? ['treble', 'bass'][random(2)] : options.clef;
    const { from, to, keys } = CLEFS[clef];
    const step = from + random(to - from + 1);
    let midi = midiOf(step);
    let accidental = '';

    if (options.accidentals && random(2) === 0) {
        const alteration = random(2) === 0 ? 1 : -1;
        const altered = midi + alteration;

        if (isBlack(altered) && altered >= keys[0] && altered <= keys[1]) {
            midi = altered;
            accidental = alteration === 1 ? '♯' : '♭';
        }
    }

    return { clef, step, accidental, midi, name: `${LETTERS[step % 7]}${accidental}${Math.floor(step / 7)}` };
}

/** SVG of the staff, clef and note. Built only from the constants above. */
function drawStaff({ clef, step, accidental }) {
    const { bottom } = CLEFS[clef];
    const y = (value) => BOTTOM_Y - ((value - bottom) * LINE_GAP) / 2;
    const line = (value, from, to) => `<line x1="${from}" x2="${to}" y1="${y(value)}" y2="${y(value)}" stroke="currentColor" stroke-width="1.2"/>`;
    const parts = [0, 2, 4, 6, 8].map((offset) => line(bottom + offset, 10, 210));

    for (let ledger = bottom - 2; ledger >= step; ledger -= 2) {
        parts.push(line(ledger, 120, 150));
    }

    for (let ledger = bottom + 10; ledger <= step; ledger += 2) {
        parts.push(line(ledger, 120, 150));
    }

    const stemUp = step < bottom + 4;
    const stemX = stemUp ? 142.5 : 127.5;

    parts.push(
        clef === 'treble' ? TREBLE_CLEF : BASS_CLEF,
        `<ellipse cx="135" cy="${y(step)}" rx="8" ry="5.6" transform="rotate(-18 135 ${y(step)})"/>`,
        `<line x1="${stemX}" x2="${stemX}" y1="${y(step)}" y2="${y(step) + (stemUp ? -40 : 40)}" stroke="currentColor" stroke-width="1.8"/>`,
    );

    if (accidental) {
        parts.push(`<text x="112" y="${y(step) + 8}" font-size="26" text-anchor="middle">${accidental}</text>`);
    }

    return `<svg viewBox="0 20 220 115" class="h-auto w-full" fill="currentColor" aria-hidden="true">${parts.join('')}</svg>`;
}

export function createTool({ options, t }) {
    let timer = null;

    return {
        ...keyboardState(t),
        note: randomNote(options),
        /** 'asking', 'wrong' (still guessing) or 'correct' (next note coming). */
        status: 'asking',
        wrongKey: null,
        hinted: false,
        answered: 0,
        correct: 0,
        streak: 0,
        best: 0,

        get keys() {
            const [first, last] = options.clef === 'both_clefs' ? [CLEFS.bass.keys[0], CLEFS.treble.keys[1]] : CLEFS[options.clef].keys;

            return keyboardKeys(first, last);
        },

        get staff() {
            return drawStaff(this.note);
        },

        get accuracy() {
            return this.answered === 0 ? '–' : `${Math.round((this.correct / this.answered) * 100)}%`;
        },

        get message() {
            if (this.status === 'correct') {
                return t('correct_answer', { note: this.note.name });
            }

            return this.status === 'wrong' ? t('wrong_answer', { note: noteName(this.wrongKey) }) : t('prompt');
        },

        /** Only the first try at a note counts, and a hint counts as a miss. */
        pressed(midi) {
            if (this.status === 'correct') {
                return;
            }

            const isFirstTry = this.status === 'asking' && !this.hinted;

            if (midi !== this.note.midi) {
                if (isFirstTry) {
                    this.miss();
                }

                this.status = 'wrong';
                this.wrongKey = midi;

                return;
            }

            if (isFirstTry) {
                this.answered++;
                this.correct++;
                this.streak++;
                this.best = Math.max(this.best, this.streak);
            }

            this.status = 'correct';
            timer = setTimeout(() => this.next(), NEXT_NOTE_MS);
        },

        miss() {
            this.answered++;
            this.streak = 0;
        },

        hint() {
            if (this.status === 'asking' && !this.hinted) {
                this.miss();
            }

            this.hinted = true;
        },

        next() {
            clearTimeout(timer);

            const previous = this.note.name;

            do {
                this.note = randomNote(options);
            } while (this.note.name === previous);

            this.status = 'asking';
            this.wrongKey = null;
            this.hinted = false;
        },

        reset() {
            this.answered = 0;
            this.correct = 0;
            this.streak = 0;
            this.best = 0;
            this.next();
        },

        optionsChanged() {
            this.next();
        },

        keyState(key) {
            if (key.midi === this.note.midi && (this.status === 'correct' || this.hinted)) {
                return 'correct';
            }

            return this.status === 'wrong' && key.midi === this.wrongKey ? 'wrong' : '';
        },

        /** Every C is named so the keyboard can be read; all names would give the answer away. */
        keyLabel(key) {
            return key.midi % 12 === 0 || this.keyState(key) === 'correct' ? key.name : '';
        },
    };
}
