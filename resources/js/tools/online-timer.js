/**
 * Countdown, stopwatch and Pomodoro timer. Times are measured against the
 * clock, and a worker keeps the ticks going, because browsers slow down the
 * page's own timers in background tabs.
 */
import { audioContext, click } from '../lib/piano.js';

const TICK_MS = 100;
const SECOND = 1000;
/** A long break follows every fourth focus session. */
const SESSIONS_BEFORE_LONG_BREAK = 4;

/** "1:05:09", "05:09", or with tenths "05:09.4". */
export function clockText(milliseconds, withTenths = false) {
    const tenths = Math.floor(Math.max(0, milliseconds) / 100);
    const seconds = Math.floor(tenths / 10);
    const pad = (value) => String(value).padStart(2, '0');
    const hours = Math.floor(seconds / 3600);

    return `${hours > 0 ? `${hours}:` : ''}${pad(Math.floor(seconds / 60) % 60)}:${pad(seconds % 60)}${withTenths ? `.${tenths % 10}` : ''}`;
}

/** Phase after the given one; "sessions" counts the finished focus sessions. */
export function nextPhase(phase, sessions) {
    if (phase !== 'focus') {
        return 'focus';
    }

    return sessions % SESSIONS_BEFORE_LONG_BREAK === 0 ? 'long_break' : 'short_break';
}

function createTicker(onTick) {
    const source = URL.createObjectURL(new Blob([`setInterval(() => postMessage(0), ${TICK_MS})`], { type: 'text/javascript' }));
    const worker = new Worker(source);

    URL.revokeObjectURL(source);
    worker.onmessage = onTick;

    return () => worker.terminate();
}

const whole = (value, max) => Math.min(max, Math.max(0, Math.floor(Number(value)) || 0));

export function createTool({ options, t }) {
    let stopTicker = null;
    let startedAt = 0;
    /** Milliseconds counted before the last pause. */
    let counted = 0;
    let pageTitle = null;

    return {
        hours: 0,
        minutes: 5,
        seconds: 0,
        lengths: { focus: 25, short_break: 5, long_break: 15 },
        phase: 'focus',
        sessions: 0,
        elapsed: 0,
        laps: [],
        isRunning: false,
        isFinished: false,

        get mode() {
            return options.mode;
        },

        /** Length of the current countdown or phase, in milliseconds. */
        get length() {
            if (this.mode === 'pomodoro') {
                return Math.max(1, whole(this.lengths[this.phase], 600)) * 60 * SECOND;
            }

            return (whole(this.hours, 99) * 3600 + whole(this.minutes, 999) * 60 + whole(this.seconds, 999)) * SECOND;
        },

        get display() {
            /* A countdown shows the second that is running, so it ends when 00:00 appears. */
            return this.mode === 'stopwatch' ? clockText(this.elapsed, true) : clockText(Math.ceil((this.length - this.elapsed) / SECOND) * SECOND);
        },

        /** Share that is done, 0–1. */
        get progress() {
            return this.mode === 'stopwatch' || this.length === 0 ? 0 : Math.min(1, this.elapsed / this.length);
        },

        get isStarted() {
            return this.isRunning || this.elapsed > 0;
        },

        get phaseName() {
            return t(this.phase);
        },

        optionsChanged() {
            if (this.shownMode !== this.mode) {
                this.shownMode = this.mode;
                this.reset();
            }
        },

        shownMode: options.mode,

        toggle() {
            this.isRunning ? this.pause() : this.start();
        },

        start() {
            if (this.isFinished) {
                this.reset();
            }

            if (this.mode !== 'stopwatch' && this.length === 0) {
                return;
            }

            /* Sound is only allowed once a click has started the audio. */
            audioContext();
            startedAt = Date.now();
            this.isRunning = true;
            pageTitle ??= document.title;
            stopTicker = createTicker(() => this.tick());
        },

        pause() {
            this.stopTicking();
            counted = this.elapsed;
        },

        reset() {
            this.stopTicking();
            counted = 0;
            this.elapsed = 0;
            this.laps = [];
            this.phase = 'focus';
            this.sessions = 0;
            this.isFinished = false;
        },

        stopTicking() {
            stopTicker?.();
            stopTicker = null;
            this.isRunning = false;

            if (pageTitle !== null) {
                document.title = pageTitle;
                pageTitle = null;
            }
        },

        tick() {
            if (!this.isRunning) {
                return;
            }

            this.elapsed = counted + Date.now() - startedAt;

            if (this.mode !== 'stopwatch' && this.elapsed >= this.length) {
                this.ring();
                this.mode === 'pomodoro' ? this.advance() : this.finish();
            }

            if (this.isRunning) {
                document.title = `${this.mode === 'stopwatch' ? clockText(this.elapsed) : this.display} · ${pageTitle}`;
            }
        },

        finish() {
            this.elapsed = this.length;
            this.stopTicking();
            this.isFinished = true;
        },

        /** Moves on to the next Pomodoro phase; a skipped focus session does not count. */
        advance(skipped = false) {
            if (this.phase === 'focus' && !skipped) {
                this.sessions++;
            }

            this.phase = skipped && this.phase === 'focus' ? 'short_break' : nextPhase(this.phase, this.sessions);
            counted = 0;
            this.elapsed = 0;
            startedAt = Date.now();
        },

        lap() {
            this.laps.unshift({ number: this.laps.length + 1, total: clockText(this.elapsed, true), split: clockText(this.elapsed - (this.laps[0]?.at ?? 0), true), at: this.elapsed });
        },

        setMinutes(minutes) {
            this.reset();
            [this.hours, this.minutes, this.seconds] = [0, minutes, 0];
        },

        ring() {
            if (!options.sound) {
                return;
            }

            const now = audioContext().currentTime;

            for (const beat of [0, 0.2, 0.4, 1, 1.2, 1.4]) {
                click(now + beat, 880, 0.9, 0.18);
            }
        },

        /** Space starts and pauses, unless a control that uses Space has focus. */
        keyDown(event) {
            if (event.code === 'Space' && !event.repeat && !event.target.closest?.('input, textarea, select, button, a, summary, dialog')) {
                event.preventDefault();
                this.toggle();
            }
        },
    };
}
