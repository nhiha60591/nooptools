/**
 * Metronome. Clicks are scheduled ahead on the audio clock, because timers
 * alone drift and are slowed down in background tabs.
 */
import { audioContext, click } from '../lib/piano.js';

const MIN_BPM = 30;
const MAX_BPM = 250;
const TICK_MS = 25;
const LOOKAHEAD_SECONDS = 0.1;
/** Background tabs run timers about once a second, so schedule further ahead there. */
const HIDDEN_LOOKAHEAD_SECONDS = 1.5;
const TAP_RESET_MS = 2000;

const SUBDIVISIONS = { quarter_notes: 1, eighth_notes: 2, triplets: 3, sixteenth_notes: 4 };

/** Italian tempo names and the BPM each one starts at. */
const TEMPO_NAMES = [
    [30, 'Largo'],
    [60, 'Larghetto'],
    [66, 'Adagio'],
    [76, 'Andante'],
    [108, 'Moderato'],
    [120, 'Allegro'],
    [168, 'Presto'],
    [200, 'Prestissimo'],
];

export function createTool({ options }) {
    let timer = null;
    let nextTime = 0;
    let beat = 0;
    let part = 0;
    let taps = [];

    return {
        bpm: 80,
        isPlaying: false,
        /** Beat that sounded last, from 0, or -1 while stopped. */
        currentBeat: -1,

        get beats() {
            return Math.min(12, Math.max(1, Math.round(Number(options.beats)) || 1));
        },

        get tempoName() {
            return TEMPO_NAMES.findLast(([from]) => this.bpm >= from)[1];
        },

        setBpm(value) {
            const number = Math.round(Number(value));

            if (Number.isFinite(number) && number > 0) {
                this.bpm = Math.min(MAX_BPM, Math.max(MIN_BPM, number));
            }
        },

        toggle() {
            this.isPlaying ? this.stop() : this.start();
        },

        /** Space starts and stops, unless a control that uses Space has focus. */
        keyDown(event) {
            if (event.code === 'Space' && !event.repeat && !event.target.closest?.('input, textarea, select, button, a, summary, dialog')) {
                event.preventDefault();
                this.toggle();
            }
        },

        start() {
            nextTime = audioContext().currentTime + 0.06;
            beat = 0;
            part = 0;
            this.isPlaying = true;
            timer = setInterval(() => this.schedule(), TICK_MS);
        },

        stop() {
            clearInterval(timer);
            this.isPlaying = false;
            this.currentBeat = -1;
        },

        schedule() {
            const context = audioContext();
            const horizon = context.currentTime + (document.hidden ? HIDDEN_LOOKAHEAD_SECONDS : LOOKAHEAD_SECONDS);

            while (nextTime < horizon) {
                const parts = SUBDIVISIONS[options.subdivision];

                if (part >= parts) {
                    part = 0;
                    beat++;
                }

                if (beat >= this.beats) {
                    beat = 0;
                }

                if (part === 0) {
                    const sounded = beat;

                    click(nextTime, beat === 0 ? 1600 : 1050, beat === 0 ? 0.9 : 0.6);
                    setTimeout(() => this.isPlaying && (this.currentBeat = sounded), (nextTime - context.currentTime) * 1000);
                } else {
                    click(nextTime, 800, 0.25);
                }

                part++;
                nextTime += 60 / this.bpm / parts;
            }
        },

        /** Tempo from the average time between taps; a pause starts over. */
        tap() {
            const now = performance.now();

            if (taps.length > 0 && now - taps.at(-1) > TAP_RESET_MS) {
                taps = [];
            }

            taps = [...taps, now].slice(-6);

            if (taps.length > 1) {
                this.setBpm(60000 / ((now - taps[0]) / (taps.length - 1)));
            }
        },
    };
}
