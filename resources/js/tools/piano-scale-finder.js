/**
 * Piano scale finder: the keys, notes and fingering of a scale over one octave.
 */
import { rootIndex, SCALES, scaleFingering, spell } from '../lib/music-theory.js';
import { keyboardKeys, keyboardState } from '../lib/piano.js';

const FIRST = 48;
const LAST = 71;

export function createTool({ options }) {
    return {
        ...keyboardState(),
        keys: keyboardKeys(FIRST, LAST),

        /** One octave up from the root, including the root at the top. */
        get scale() {
            const root = rootIndex(options.root);
            const { root: name, notes } = spell(root, SCALES[options.scale]);
            const fingering = scaleFingering(root, options.scale);
            const octave = [...notes, { ...notes[0], semitones: 12 }];

            return {
                root: name,
                hasFingering: fingering !== null,
                notes: octave.map((note, index) => ({
                    ...note,
                    midi: FIRST + root + note.semitones,
                    right: fingering?.right[index] ?? '',
                    left: fingering?.left[index] ?? '',
                })),
            };
        },

        /** Up and back down again. */
        playScale() {
            const up = this.scale.notes.map((note) => [note.midi]);

            this.play([...up, ...up.slice(0, -1).reverse()], 0.35);
        },

        noteOf(key) {
            return this.scale.notes.find((note) => note.midi === key.midi);
        },

        keyState(key) {
            const note = this.noteOf(key);

            return note ? (note.degree === '1' ? 'root' : 'member') : '';
        },

        keyLabel(key) {
            return this.noteOf(key)?.name ?? '';
        },

        keyBadge(key) {
            return this.noteOf(key)?.[options.hand === 'left_hand' ? 'left' : 'right'] ?? '';
        },
    };
}
