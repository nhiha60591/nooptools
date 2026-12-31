/**
 * Four-chord lesson on the piano course landing page (views/site/piano-course):
 * find the keys of C, G, Am and F, then hear them in three rhythms.
 */
import { buildChord } from '../lib/music-theory.js';
import { keyboardKeys, keyboardState, playSequence } from '../lib/piano.js';

/** F3 to G4: just enough keys for the four chords, so the keyboard fits on a phone. */
const FIRST = 53;
const LAST = 67;

const CHORDS = [
    { root: 0, type: 'chord_major', midi: 60 },
    { root: 7, type: 'chord_major', midi: 55 },
    { root: 9, type: 'chord_minor', midi: 57 },
    { root: 5, type: 'chord_major', midi: 53 },
];

/** Notes struck on each step of a bar, as indexes into the chord, and the seconds per step. */
const RHYTHMS = {
    held: { steps: [[0, 1, 2]], seconds: 2.4 },
    steady: { steps: [[0, 1, 2], [0, 1, 2], [0, 1, 2], [0, 1, 2]], seconds: 0.6 },
    broken: { steps: [[0], [1], [2], [1], [0], [1], [2], [1]], seconds: 0.3 },
};

const NEXT_CHORD_DELAY = 700;

export function createTool({ options, t }) {
    let nextChord = null;

    return {
        ...keyboardState(t),
        keys: keyboardKeys(FIRST, LAST),
        chords: CHORDS.map(({ root, type, midi }) => buildChord(root, type, 0, midi)),
        index: 0,
        /** Keys of the current chord the visitor has already found. */
        found: [],
        /** Indexes of the chords the visitor has completed. */
        done: [],
        playing: false,

        get chord() {
            return this.chords[this.index];
        },

        get isFinished() {
            return this.done.length === this.chords.length;
        },

        get message() {
            if (this.playing) {
                return t('listening');
            }

            if (this.isFinished) {
                return t('finished');
            }

            const names = this.chord.notes.map((note) => note.name).join(', ');

            return t(this.found.length === this.chord.notes.length ? 'chord_done' : 'find_keys', { chord: this.chord.symbol, notes: names });
        },

        choose(index) {
            this.stop();
            this.index = index;
            this.found = [];
            this.playSteps([this.chord.notes.map((note) => note.midi)], 1.2);
        },

        toggle() {
            if (this.playing) {
                this.stop();

                return;
            }

            const { steps, seconds } = RHYTHMS[options.rhythm];

            this.stop();
            this.found = [];
            this.playSteps(
                this.chords.flatMap((chord) => steps.map((step) => step.map((note) => chord.notes[note].midi))),
                seconds,
                (step) => (this.index = Math.floor(step / steps.length)),
            );
            this.playing = true;
        },

        playSteps(groups, seconds, onStep = () => {}) {
            let step = 0;

            playSequence(groups, seconds, (notes) => {
                this.sounding = notes;

                if (notes.length === 0) {
                    this.playing = false;
                } else {
                    onStep(step++);
                }
            });
        },

        stop() {
            clearTimeout(nextChord);
            playSequence([], 0, () => {
                this.sounding = [];
                this.playing = false;
            });
        },

        /** A new rhythm starts from the first chord if one is already playing. */
        optionsChanged() {
            if (this.playing) {
                this.stop();
                this.toggle();
            }
        },

        pressed(midi) {
            if (this.playing || this.found.includes(midi) || !this.noteOf({ midi })) {
                return;
            }

            this.found.push(midi);

            if (this.found.length === this.chord.notes.length) {
                if (!this.done.includes(this.index)) {
                    this.done.push(this.index);
                }

                if (!this.isFinished) {
                    clearTimeout(nextChord);
                    nextChord = setTimeout(() => {
                        this.index = this.chords.findIndex((_, index) => !this.done.includes(index));
                        this.found = [];
                    }, NEXT_CHORD_DELAY);
                }
            }
        },

        noteOf(key) {
            return this.chord.notes.find((note) => note.midi === key.midi);
        },

        keyState(key) {
            if (this.found.includes(key.midi) && this.noteOf(key)) {
                return 'correct';
            }

            const note = this.noteOf(key);

            return note ? (note.degree === '1' ? 'root' : 'member') : '';
        },

        keyLabel(key) {
            return this.noteOf(key)?.name ?? '';
        },
    };
}
