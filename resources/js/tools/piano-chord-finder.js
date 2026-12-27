/**
 * Piano chord finder: the keys, notes and symbol of a chord in any inversion.
 */
import { buildChord, rootIndex } from '../lib/music-theory.js';
import { keyboardKeys, keyboardState } from '../lib/piano.js';

const FIRST = 48;
const LAST = 79;
const INVERSIONS = ['root_position', 'first_inversion', 'second_inversion', 'third_inversion'];

export function createTool({ options }) {
    return {
        ...keyboardState(),
        keys: keyboardKeys(FIRST, LAST),

        get chord() {
            const root = rootIndex(options.root);

            return buildChord(root, options.chord, INVERSIONS.indexOf(options.inversion), FIRST + root);
        },

        /** The chosen inversion does not exist for this chord, so a lower one is shown. */
        get isInversionMissing() {
            return this.chord.inversion < INVERSIONS.indexOf(options.inversion);
        },

        playTogether() {
            this.play([this.chord.notes.map((note) => note.midi)], 1.8);
        },

        playOneByOne() {
            this.play(
                this.chord.notes.map((note) => [note.midi]),
                0.5,
            );
        },

        noteOf(key) {
            return this.chord.notes.find((note) => note.midi === key.midi);
        },

        keyState(key) {
            const note = this.noteOf(key);

            return note ? (note.degree === '1' ? 'root' : 'member') : '';
        },

        keyLabel(key) {
            return this.noteOf(key)?.name ?? '';
        },
    };
}
