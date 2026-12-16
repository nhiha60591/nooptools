/**
 * How long a video or podcast takes at another playback speed.
 * Durations: 1:23:45, 23:45, 90 (seconds) or 1h 20m 30s.
 */
function parseDuration(text) {
    const value = text.trim().toLowerCase();

    if (/^\d+(:\d{1,2}){0,2}(\.\d+)?$/.test(value)) {
        return value.split(':').reduce((total, part) => total * 60 + parseFloat(part), 0);
    }

    const units = [...value.matchAll(/(\d+(?:\.\d+)?)\s*(h|hr|hours?|m|min|minutes?|s|sec|seconds?)\b/g)];

    if (units.length === 0 || units.map((match) => match[0]).join('').replace(/\s/g, '') !== value.replace(/\s/g, '')) {
        return null;
    }

    return units.reduce((total, [, amount, unit]) => total + parseFloat(amount) * (unit.startsWith('h') ? 3600 : unit.startsWith('m') ? 60 : 1), 0);
}

function formatDuration(seconds) {
    const rounded = Math.round(seconds);
    const hours = Math.floor(rounded / 3600);
    const minutes = Math.floor((rounded % 3600) / 60);
    const rest = String(rounded % 60).padStart(2, '0');

    return hours > 0 ? `${hours}:${String(minutes).padStart(2, '0')}:${rest}` : `${minutes}:${rest}`;
}

export function transform(input, { speed }, { t }) {
    const factor = parseFloat(speed);

    return input
        .split('\n')
        .map((line) => {
            if (line.trim() === '') {
                return '';
            }

            const seconds = parseDuration(line);

            if (seconds === null) {
                throw new Error(t('invalid', { value: line.trim() }));
            }

            const result = seconds / factor;
            const difference = formatDuration(Math.abs(seconds - result));

            return `${formatDuration(seconds)} @ ${factor}× = ${formatDuration(result)} (${t(result < seconds ? 'saves' : 'adds', { time: difference })})`;
        })
        .join('\n');
}
