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
const PREVIEW_SECONDS = 0.9;

/** Most rising notes kept at once, in case the browser pauses their animations. */
const MAX_TRAILS = 40;

export function createTool({ options, t }) {
    let nextChord = null;
    let previewTimers = [];
    let trailId = 0;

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
        /** Notes rising from the keys; the view removes each one when its animation ends. */
        trails: [],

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

        /** Shows the four chords once, without sound, until the visitor starts playing. */
        preview() {
            previewTimers = this.chords.map((chord, index) =>
                setTimeout(() => this.trail(chord.notes.map((note) => note.midi), chord), (index + 0.5) * PREVIEW_SECONDS * 1000),
            );
        },

        stopPreview() {
            previewTimers.forEach(clearTimeout);
            previewTimers = [];
        },

        trail(midis, chord = this.chord) {
            if (matchMedia('(prefers-reduced-motion: reduce)').matches) {
                return;
            }

            const added = midis.map((midi) => {
                const { left, width } = this.keys.find((key) => key.midi === midi);
                const note = chord?.notes.find((candidate) => candidate.midi === midi);

                return { id: trailId++, left, width, kind: note ? (note.degree === '1' ? 'root' : 'member') : 'other' };
            });

            this.trails = [...this.trails, ...added].slice(-MAX_TRAILS);
        },

        removeTrail(id) {
            this.trails = this.trails.filter((trail) => trail.id !== id);
        },

        /** A run of light across the whole keyboard once all four chords are found. */
        celebrate() {
            this.keys.forEach((key, index) => setTimeout(() => this.trail([key.midi], null), index * 60));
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
                    this.trail(notes);
                }
            });
        },

        stop() {
            clearTimeout(nextChord);
            this.stopPreview();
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
            this.stopPreview();
            this.trail([midi]);

            if (this.playing || this.found.includes(midi) || !this.noteOf({ midi })) {
                return;
            }

            this.found.push(midi);

            if (this.found.length === this.chord.notes.length) {
                if (!this.done.includes(this.index)) {
                    this.done.push(this.index);

                    if (this.isFinished) {
                        this.celebrate();
                    }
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
