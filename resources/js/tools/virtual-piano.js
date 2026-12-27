/**
 * Virtual piano: play with the mouse, touch, the computer keyboard or a MIDI
 * keyboard, and see the names of the notes and chords you hold.
 */
import { keyboardKeys, keyboardState, lift } from '../lib/piano.js';
import { detectChord, noteName } from '../lib/music-theory.js';

const FIRST = 48;
const LAST = 84;

/** Physical keys (KeyboardEvent.code) laid out like piano keys, in semitones from the lowest C. */
const COMPUTER_KEYS = ['KeyA', 'KeyW', 'KeyS', 'KeyE', 'KeyD', 'KeyF', 'KeyT', 'KeyG', 'KeyY', 'KeyH', 'KeyU', 'KeyJ', 'KeyK', 'KeyO', 'KeyL', 'KeyP', 'Semicolon'];
const OCTAVE_STARTS = [48, 60, 72];

function isTyping(event) {
    return event.target instanceof Element && event.target.closest('input:not([type="checkbox"]), textarea, select, dialog, [contenteditable]') !== null;
}

export function createTool({ options, t }) {
    /** Physical key -> note it started, so a key still releases its note after an octave change. */
    const pressedCodes = new Map();

    return {
        ...keyboardState(t),
        keys: keyboardKeys(FIRST, LAST),
        start: 60,
        /** Notes ringing on after release while sustain is on. */
        ringing: [],

        keyDown(event) {
            if (event.repeat || event.ctrlKey || event.metaKey || event.altKey || isTyping(event)) {
                return;
            }

            if (event.code === 'KeyZ' || event.code === 'KeyX') {
                this.shift(event.code === 'KeyX' ? 1 : -1);

                return;
            }

            const index = COMPUTER_KEYS.indexOf(event.code);
            const midi = this.start + index;

            if (index !== -1 && midi <= LAST) {
                event.preventDefault();
                pressedCodes.set(event.code, midi);
                this.down(midi);
            }
        },

        keyUp(event) {
            if (pressedCodes.has(event.code)) {
                this.up(pressedCodes.get(event.code));
                pressedCodes.delete(event.code);
            }
        },

        releaseAll() {
            pressedCodes.clear();
            [...this.held].forEach((midi) => this.up(midi));
        },

        shift(step) {
            this.start = OCTAVE_STARTS[OCTAVE_STARTS.indexOf(this.start) + step] ?? this.start;
        },

        get octaveName() {
            return noteName(this.start);
        },

        released(midi) {
            if (options.sustain) {
                this.ringing.push(midi);
            } else {
                lift(midi);
            }
        },

        optionsChanged() {
            if (!options.sustain) {
                this.ringing.filter((midi) => !this.held.includes(midi)).forEach(lift);
                this.ringing = [];
            }
        },

        get heldNames() {
            return [...this.held]
                .sort((a, b) => a - b)
                .map((midi) => noteName(midi))
                .join(' – ');
        },

        get heldChord() {
            return detectChord(this.held);
        },

        keyLabel(key) {
            return options.show_names ? noteName(key.midi, key.midi % 12 === 0) : '';
        },

        keyBadge(key) {
            const code = options.show_keys ? COMPUTER_KEYS[key.midi - this.start] : undefined;

            return code ? code.replace('Key', '').replace('Semicolon', ';') : '';
        },
    };
}
