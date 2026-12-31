/**
 * Wheel of names: picks an entry at random, each with the same chance, then
 * turns the wheel so that the pointer at the top lands on it.
 */
const COLORS = ['#4f46e5', '#db2777', '#d97706', '#059669', '#0284c7', '#7c3aed', '#dc2626', '#0d9488'];
export const MAX_ENTRIES = 200;
const SPIN_MS = 4500;
const TURNS = 6;
/** Time the winner stays under the pointer before it is taken off the wheel. */
const REMOVE_AFTER_MS = 2000;

/** Entry index without modulo bias. */
export function randomIndex(count) {
    const limit = Math.floor(2 ** 32 / count) * count;
    const value = new Uint32Array(1);

    do {
        crypto.getRandomValues(value);
    } while (value[0] >= limit);

    return value[0] % count;
}

/** Turn, in degrees and past the current one, that brings a slice under the pointer. "within" (0–1) is the place inside the slice. */
export function angleFor(index, count, current, within = 0.5) {
    const slice = 360 / count;
    const target = (((-(index + within) * slice) % 360) + 360) % 360;

    return Math.ceil(current / 360) * 360 + 360 * TURNS + target;
}

/** Neighbors never share a color, also where the last slice meets the first. */
export function colorOf(index, count) {
    return COLORS[index === count - 1 && index % COLORS.length === 0 && index > 0 ? 3 : index % COLORS.length];
}

export function createTool({ options, t }) {
    let removal = null;

    return {
        text: [1, 2, 3, 4, 5, 6].map((number) => t('entry', { number })).join('\n'),
        angle: 0,
        isSpinning: false,
        winner: '',
        history: [],

        get entries() {
            return this.text
                .split('\n')
                .map((line) => line.trim())
                .filter((line) => line !== '')
                .slice(0, MAX_ENTRIES);
        },

        get duration() {
            return window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : SPIN_MS;
        },

        spin() {
            if (removal !== null) {
                this.removeWinner();
            }

            const entries = this.entries;

            if (this.isSpinning || entries.length < 2) {
                this.winner = this.isSpinning ? this.winner : '';

                return;
            }

            const index = randomIndex(entries.length);

            this.winner = '';
            this.isSpinning = true;
            this.angle = angleFor(index, entries.length, this.angle, 0.15 + Math.random() * 0.7);
            setTimeout(() => this.finish(entries[index]), this.duration + 50);
        },

        finish(winner) {
            this.isSpinning = false;
            this.winner = winner;
            this.history = [winner, ...this.history].slice(0, 20);

            if (options.remove_winner) {
                removal = setTimeout(() => this.removeWinner(), REMOVE_AFTER_MS);
            }
        },

        /** Takes one line with the winner off the list. */
        removeWinner() {
            clearTimeout(removal);
            removal = null;

            const lines = this.text.split('\n');
            const position = lines.findIndex((line) => line.trim() === this.winner);

            if (position >= 0) {
                this.text = lines.filter((line, index) => index !== position).join('\n');
            }
        },

        /** @param {HTMLCanvasElement} canvas */
        draw(canvas) {
            const entries = this.entries;
            const context = canvas.getContext('2d');
            const radius = canvas.width / 2;
            const slice = (2 * Math.PI) / Math.max(1, entries.length);
            const fontSize = Math.max(12, Math.min(40, (radius * slice) / 2.4));

            context.clearRect(0, 0, canvas.width, canvas.height);
            context.save();
            context.translate(radius, radius);

            entries.forEach((entry, index) => {
                const start = index * slice - Math.PI / 2;

                context.beginPath();
                context.moveTo(0, 0);
                context.arc(0, 0, radius - 2, start, start + slice);
                context.closePath();
                context.fillStyle = colorOf(index, entries.length);
                context.fill();

                context.save();
                context.rotate(start + slice / 2);
                context.fillStyle = '#ffffff';
                context.font = `600 ${fontSize}px system-ui, sans-serif`;
                context.textAlign = 'right';
                context.textBaseline = 'middle';
                context.fillText(fitText(context, entry, radius * 0.7), radius * 0.93, 0);
                context.restore();
            });

            context.restore();
        },
    };
}

/** Shortens text with "…" until it fits. */
function fitText(context, text, width) {
    if (context.measureText(text).width <= width) {
        return text;
    }

    const characters = [...text];

    while (characters.length > 1 && context.measureText(`${characters.join('')}…`).width > width) {
        characters.pop();
    }

    return `${characters.join('')}…`;
}
