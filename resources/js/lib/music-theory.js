/**
 * Shared music theory for the music tools: note names, chords, scales and
 * piano fingering. Notes are MIDI numbers (middle C, C4, is 60).
 */

/** Root notes in the order of the "root" option in config/tools.php; a tie in accidentals goes to the first spelling. */
export const ROOTS = [['C'], ['C♯', 'D♭'], ['D'], ['E♭', 'D♯'], ['E'], ['F'], ['F♯', 'G♭'], ['G'], ['A♭', 'G♯'], ['A'], ['B♭', 'A♯'], ['B']];

/** Pitch class of a "root" option value such as "C♯ / D♭". */
export function rootIndex(option) {
    return ROOTS.findIndex((names) => names.join(' / ') === option);
}

const LETTERS = ['C', 'D', 'E', 'F', 'G', 'A', 'B'];
const LETTER_SEMITONES = [0, 2, 4, 5, 7, 9, 11];
const SHARP_NAMES = ['C', 'C♯', 'D', 'D♯', 'E', 'F', 'F♯', 'G', 'G♯', 'A', 'A♯', 'B'];
/** Double accidentals use plain characters, because few fonts have the musical ones. */
const ACCIDENTALS = { '-2': '♭♭', '-1': '♭', 0: '', 1: '♯', 2: 'x' };

/** Semitones of each unaltered degree above the root; degree 9 is the 2nd an octave up. */
const DEGREE_SEMITONES = { 1: 0, 2: 2, 3: 4, 4: 5, 5: 7, 6: 9, 7: 11, 9: 14 };

/** Chord symbols and degrees, keyed by the "chord" option. */
export const CHORDS = {
    chord_major: { symbol: '', degrees: ['1', '3', '5'] },
    chord_minor: { symbol: 'm', degrees: ['1', '♭3', '5'] },
    chord_diminished: { symbol: 'dim', degrees: ['1', '♭3', '♭5'] },
    chord_augmented: { symbol: 'aug', degrees: ['1', '3', '♯5'] },
    chord_sus2: { symbol: 'sus2', degrees: ['1', '2', '5'] },
    chord_sus4: { symbol: 'sus4', degrees: ['1', '4', '5'] },
    chord_dominant7: { symbol: '7', degrees: ['1', '3', '5', '♭7'] },
    chord_major7: { symbol: 'maj7', degrees: ['1', '3', '5', '7'] },
    chord_minor7: { symbol: 'm7', degrees: ['1', '♭3', '5', '♭7'] },
    chord_half_diminished7: { symbol: 'm7♭5', degrees: ['1', '♭3', '♭5', '♭7'] },
    chord_diminished7: { symbol: 'dim7', degrees: ['1', '♭3', '♭5', '♭♭7'] },
    chord_major6: { symbol: '6', degrees: ['1', '3', '5', '6'] },
    chord_minor6: { symbol: 'm6', degrees: ['1', '♭3', '5', '6'] },
    chord_add9: { symbol: 'add9', degrees: ['1', '3', '5', '9'] },
};

/** Scale degrees, keyed by the "scale" option. */
export const SCALES = {
    scale_major: ['1', '2', '3', '4', '5', '6', '7'],
    scale_natural_minor: ['1', '2', '♭3', '4', '5', '♭6', '♭7'],
    scale_harmonic_minor: ['1', '2', '♭3', '4', '5', '♭6', '7'],
    scale_melodic_minor: ['1', '2', '♭3', '4', '5', '6', '7'],
    scale_major_pentatonic: ['1', '2', '3', '5', '6'],
    scale_minor_pentatonic: ['1', '♭3', '4', '5', '♭7'],
    scale_blues: ['1', '♭3', '4', '♭5', '5', '♭7'],
    scale_dorian: ['1', '2', '♭3', '4', '5', '6', '♭7'],
    scale_mixolydian: ['1', '2', '3', '4', '5', '6', '♭7'],
};

/** Standard one-octave fingering [right hand, left hand] going up, by root pitch class (C = 0). 1 is the thumb. */
const MAJOR_FINGERING = [
    ['12312345', '54321321'],
    ['23123412', '32143213'],
    ['12312345', '54321321'],
    ['31234123', '32143213'],
    ['12312345', '54321321'],
    ['12341234', '54321321'],
    ['23412312', '43213214'],
    ['12312345', '54321321'],
    ['34123123', '32143213'],
    ['12312345', '54321321'],
    ['21231234', '32143213'],
    ['12312345', '43214321'],
];

const MINOR_FINGERING = [
    ['12312345', '54321321'],
    ['34123123', '32143213'],
    ['12312345', '54321321'],
    ['31234123', '21432132'],
    ['12312345', '54321321'],
    ['12341234', '54321321'],
    ['34123123', '43213214'],
    ['12312345', '54321321'],
    ['34123123', '32132132'],
    ['12312345', '54321321'],
    ['21231234', '21321432'],
    ['12312345', '43214321'],
];

/** G♯ harmonic minor has a white 7th (F double sharp), so the left thumb lands there instead. */
const HARMONIC_LEFT_OVERRIDES = { 8: '32143213' };

export function isBlack(midi) {
    return [1, 3, 6, 8, 10].includes(midi % 12);
}

/** Scientific pitch name with sharps, e.g. 61 -> "C♯4". */
export function noteName(midi, withOctave = true) {
    return SHARP_NAMES[midi % 12] + (withOctave ? Math.floor(midi / 12) - 1 : '');
}

/** "♭3" -> { degree: 3, semitones: 3 } */
function parseDegree(label) {
    const degree = Number(label.match(/\d+$/)[0]);
    const alteration = label.startsWith('♭♭') ? -2 : label.startsWith('♭') ? -1 : label.startsWith('♯') ? 1 : 0;

    return { degree, semitones: DEGREE_SEMITONES[degree] + alteration };
}

/** Accidental between a note letter and the pitch it has to sound, from -5 to 6 semitones. */
function spellFrom(root, { degree, semitones }) {
    const rootLetter = LETTERS.indexOf(root[0]);
    const rootPitch = LETTER_SEMITONES[rootLetter] + (root[1] === '♯' ? 1 : root[1] === '♭' ? -1 : 0);
    const letter = (rootLetter + degree - 1) % 7;
    const offset = ((rootPitch + semitones - LETTER_SEMITONES[letter] + 5 + 24) % 12) - 5;

    return { name: LETTERS[letter] + (ACCIDENTALS[offset] ?? '?'), weight: Math.abs(offset) };
}

/**
 * Notes of a chord or scale on a root, spelled with one letter per degree and
 * with the root name (e.g. D♭ rather than C♯) that needs the fewest accidentals.
 *
 * @param {number} rootPitchClass pitch class of the root, C = 0
 * @param {string[]} degrees
 * @returns {{ root: string, notes: { degree: string, name: string, semitones: number }[] }}
 */
export function spell(rootPitchClass, degrees) {
    const spellings = ROOTS[rootPitchClass].map((root) => {
        const parsed = degrees.map((label) => ({ label, ...parseDegree(label) }));
        const spelled = parsed.map((item) => spellFrom(root, item));

        return {
            root,
            weight: spelled.reduce((sum, item) => sum + item.weight, 0),
            notes: parsed.map((item, index) => ({ degree: item.label, name: spelled[index].name, semitones: item.semitones })),
        };
    });

    const best = spellings.reduce((winner, candidate) => (candidate.weight < winner.weight ? candidate : winner));

    return { root: best.root, notes: best.notes };
}

/**
 * A chord in an inversion, lowest note first. An inversion the chord does not
 * have (a triad has no third inversion) becomes its highest one.
 */
export function buildChord(rootPitchClass, type, inversion, rootMidi) {
    const { symbol, degrees } = CHORDS[type];
    const { root, notes } = spell(rootPitchClass, degrees);
    const applied = Math.min(inversion, notes.length - 1, type === 'chord_add9' ? 2 : 3);
    const voiced = notes
        .map((note, index) => ({ ...note, midi: rootMidi + note.semitones + (index < applied ? 12 : 0) }))
        .sort((a, b) => a.midi - b.midi);

    return { symbol: root + symbol + (applied > 0 ? `/${voiced[0].name}` : ''), notes: voiced, inversion: applied };
}

/** Finger numbers per note for one octave including the top root, or null when there is no single standard. */
export function scaleFingering(rootPitchClass, scale) {
    if (scale === 'scale_major') {
        const [right, left] = MAJOR_FINGERING[rootPitchClass];

        return { right: [...right], left: [...left] };
    }

    if (scale === 'scale_natural_minor' || scale === 'scale_harmonic_minor') {
        const [right, left] = MINOR_FINGERING[rootPitchClass];
        const override = scale === 'scale_harmonic_minor' ? HARMONIC_LEFT_OVERRIDES[rootPitchClass] : undefined;

        return { right: [...right], left: [...(override ?? left)] };
    }

    return null;
}

/**
 * Name the chord formed by the held notes, e.g. [64, 67, 72] -> "C/E", or ''
 * when it is not one of CHORDS. The lowest note is tried as the root first.
 */
export function detectChord(midis) {
    const sorted = [...new Set(midis)].sort((a, b) => a - b);
    const pitches = [...new Set(sorted.map((midi) => midi % 12))];

    if (pitches.length < 3) {
        return '';
    }

    for (const root of pitches) {
        const held = pitches.map((pitch) => (pitch - root + 12) % 12).sort((a, b) => a - b).join();

        for (const { symbol, degrees } of Object.values(CHORDS)) {
            const { root: name, notes } = spell(root, degrees);

            if (notes.map((note) => note.semitones % 12).sort((a, b) => a - b).join() === held) {
                const bass = notes.find((note) => (root + note.semitones) % 12 === pitches[0]);

                return name + symbol + (pitches[0] === root ? '' : `/${bass.name}`);
            }
        }
    }

    return '';
}
