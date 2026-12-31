/**
 * Piano sound (Web Audio, no samples to download), the on-screen keyboard and
 * MIDI input, shared by the music tools.
 */
import { isBlack, noteName } from './music-theory.js';

/** Relative strength of each harmonic of the synthesized piano tone. */
const HARMONICS = [0, 1, 0.45, 0.22, 0.14, 0.07, 0.04, 0.02];
const RELEASE_SECONDS = 0.25;

let audio = null;
let master = null;
let wave = null;

/** Notes sounding now: MIDI number -> { oscillator, gain }. */
const voices = new Map();

/** The audio context, created on the first user gesture as browsers require. */
export function audioContext() {
    if (!audio) {
        audio = new AudioContext();
        master = audio.createDynamicsCompressor();
        master.connect(audio.destination);
        wave = audio.createPeriodicWave(new Float32Array(HARMONICS.length), new Float32Array(HARMONICS));
    }

    if (audio.state !== 'running') {
        audio.resume();
    }

    return audio;
}

/** Start a note that rings like a struck string until noteOff() or it dies away. */
function noteOn(midi, velocity = 0.8) {
    const context = audioContext();
    const start = context.currentTime;
    const oscillator = context.createOscillator();
    const gain = context.createGain();
    /* Low strings ring longer than high ones. */
    const decay = Math.max(1, 5 - (midi - 36) / 14);

    oscillator.setPeriodicWave(wave);
    oscillator.frequency.value = 440 * 2 ** ((midi - 69) / 12);
    gain.gain.setValueAtTime(0.0001, start);
    gain.gain.exponentialRampToValueAtTime(0.35 * velocity, start + 0.006);
    gain.gain.exponentialRampToValueAtTime(0.0001, start + decay);
    oscillator.connect(gain).connect(master);
    oscillator.start(start);
    oscillator.stop(start + decay);

    return { oscillator, gain };
}

function release({ oscillator, gain }, at) {
    const level = gain.gain.value;

    /* Hold the current level first: cancelling the decay alone jumps back to the peak and clicks. */
    gain.gain.cancelScheduledValues(at);
    gain.gain.setValueAtTime(level, at);
    gain.gain.setTargetAtTime(0.0001, at, RELEASE_SECONDS / 4);
    oscillator.stop(at + RELEASE_SECONDS);
}

export function press(midi, velocity) {
    lift(midi);
    voices.set(midi, noteOn(midi, velocity));
}

export function lift(midi) {
    const voice = voices.get(midi);

    if (voice) {
        release(voice, audioContext().currentTime);
        voices.delete(midi);
    }
}

/** Stops the sequence that is playing, if any. */
let stopCurrent = null;

/**
 * Plays groups of notes one after another and reports each group as it sounds.
 * Starting again stops the previous sequence.
 *
 * @param {number[][]} groups
 * @param {number} seconds between groups
 * @param {(notes: number[]) => void} onStep called with [] at the end
 */
export function playSequence(groups, seconds, onStep) {
    stopCurrent?.();

    let index = 0;
    let timer = null;
    let sounding = [];

    const silence = () => {
        sounding.forEach(lift);
        sounding = [];
    };

    const step = () => {
        silence();

        if (index >= groups.length) {
            stopCurrent = null;
            onStep([]);

            return;
        }

        sounding = groups[index++];
        sounding.forEach((midi) => press(midi));
        onStep(sounding);
        timer = setTimeout(step, seconds * 1000);
    };

    stopCurrent = () => {
        clearTimeout(timer);
        silence();
        stopCurrent = null;
        onStep([]);
    };

    step();
}

/** A short metronome click, or a longer beep, at an exact time of the audio clock. */
export function click(at, frequency, volume, seconds = 0.05) {
    const context = audioContext();
    const oscillator = context.createOscillator();
    const gain = context.createGain();

    oscillator.frequency.value = frequency;
    gain.gain.setValueAtTime(volume, at);
    gain.gain.exponentialRampToValueAtTime(0.0001, at + seconds);
    oscillator.connect(gain).connect(master);
    oscillator.start(at);
    oscillator.stop(at + seconds);
}

/**
 * Keys between two white keys, with the position of each as a percentage of
 * the keyboard's width.
 *
 * @returns {{ midi: number, name: string, black: boolean, left: number, width: number }[]}
 */
export function keyboardKeys(first, last) {
    const midis = Array.from({ length: last - first + 1 }, (_, index) => first + index);
    const whiteWidth = 100 / midis.filter((midi) => !isBlack(midi)).length;
    let whites = 0;

    return midis.map((midi) => {
        const black = isBlack(midi);
        const width = black ? whiteWidth * 0.62 : whiteWidth;
        const left = black ? whites * whiteWidth - width / 2 : whites++ * whiteWidth;

        return { midi, name: noteName(midi), black, left, width };
    });
}

/**
 * State and handlers behind tools/partials/music/keyboard, to spread into a
 * tool. Tools override keyState(), keyLabel(), keyBadge() and pressed().
 *
 * @param {(key: string, replacements?: Record<string, string>) => string} t translates the MIDI messages
 */
export function keyboardState(t) {
    return {
        /** Keys held by the visitor. */
        held: [],
        /** Keys sounded by a playing example. */
        sounding: [],
        canUseMidi: 'requestMIDIAccess' in navigator,
        midiMessage: '',

        down(midi, velocity) {
            if (!this.held.includes(midi)) {
                this.held.push(midi);
            }

            press(midi, velocity);
            this.pressed(midi);
        },

        up(midi) {
            if (this.held.includes(midi)) {
                this.held = this.held.filter((note) => note !== midi);
                this.released(midi);
            }
        },

        /** Enter or Space on a focused key: a click without a pointer. */
        tap(midi) {
            this.down(midi);
            setTimeout(() => this.up(midi), 400);
        },

        isDown(midi) {
            return this.held.includes(midi) || this.sounding.includes(midi);
        },

        play(groups, seconds) {
            playSequence(groups, seconds, (notes) => (this.sounding = notes));
        },

        pressed() {},

        released(midi) {
            lift(midi);
        },

        keyState() {
            return '';
        },

        keyLabel() {
            return '';
        },

        keyBadge() {
            return '';
        },

        async connect() {
            audioContext();

            try {
                await connectMidi({
                    on: (midi, velocity) => this.down(midi, velocity),
                    off: (midi) => this.up(midi),
                    change: (names) => (this.midiMessage = names.length > 0 ? t('midi_connected', { name: names.join(', ') }) : t('midi_none')),
                });
            } catch {
                this.midiMessage = t('midi_denied');
            }
        },
    };
}

/**
 * Listen to every connected MIDI keyboard, including ones plugged in later.
 *
 * @param {{ on: (midi: number, velocity: number) => void, off: (midi: number) => void, change: (names: string[]) => void }} handlers
 */
async function connectMidi({ on, off, change }) {
    const access = await navigator.requestMIDIAccess();

    const listen = () => {
        const inputs = [...access.inputs.values()].filter((input) => input.state === 'connected');

        for (const input of inputs) {
            input.onmidimessage = ({ data: [status, note, velocity] }) => {
                const command = status & 0xf0;

                if (command === 0x90 && velocity > 0) {
                    on(note, velocity / 127);
                } else if (command === 0x80 || command === 0x90) {
                    off(note);
                }
            };
        }

        change(inputs.map((input) => input.name));
    };

    access.onstatechange = listen;
    listen();
}
