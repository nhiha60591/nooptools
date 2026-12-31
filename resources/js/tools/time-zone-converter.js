/**
 * Converts a date and time from one time zone to another with the browser's own
 * time zone data, so daylight saving time is right for the chosen date.
 */
import { ownTimeZone } from '../lib/zones.js';

/** Zones listed under the result for comparison. */
const COMPARED = ['America/Los_Angeles', 'America/New_York', 'Europe/London', 'Europe/Paris', 'Asia/Dubai', 'Asia/Kolkata', 'Asia/Shanghai', 'Asia/Tokyo', 'Australia/Sydney'];

const MINUTE = 60000;

/** Minutes a zone is ahead of UTC at an instant. */
export function offsetAt(instant, timeZone) {
    const parts = Object.fromEntries(
        new Intl.DateTimeFormat('en-US', { timeZone, calendar: 'gregory', hourCycle: 'h23', year: 'numeric', month: 'numeric', day: 'numeric', hour: 'numeric', minute: 'numeric', second: 'numeric' })
            .formatToParts(instant)
            .map((part) => [part.type, Number(part.value)]),
    );

    return Math.round((Date.UTC(parts.year, parts.month - 1, parts.day, parts.hour, parts.minute, parts.second) - Math.floor(instant / 1000) * 1000) / MINUTE);
}

/**
 * Instant of a wall-clock time in a zone. A time that happens twice when clocks
 * go back is the first one; a time skipped when they go forward moves on by the gap.
 *
 * @returns {{ instant: number, skipped: boolean }}
 */
export function instantOf(date, time, timeZone) {
    const wall = Date.parse(`${date}T${time}:00Z`);
    const offsets = [offsetAt(wall - 24 * 60 * MINUTE, timeZone), offsetAt(wall + 24 * 60 * MINUTE, timeZone)];
    const match = offsets.map((offset) => wall - offset * MINUTE).find((instant) => instant + offsetAt(instant, timeZone) * MINUTE === wall);

    return match === undefined ? { instant: wall - offsets[0] * MINUTE, skipped: true } : { instant: match, skipped: false };
}

/** "UTC+5:30" */
export function utcLabel(minutes) {
    const size = Math.abs(minutes);
    const rest = size % 60 === 0 ? '' : `:${String(size % 60).padStart(2, '0')}`;

    return minutes === 0 ? 'UTC' : `UTC${minutes > 0 ? '+' : '−'}${Math.floor(size / 60)}${rest}`;
}

const cityOf = (zone) => zone.split('/').at(-1).replaceAll('_', ' ');

export function calculate(values, { from_zone: from, to_zone: to }, { locale, t }) {
    if (!/^\d{4}-\d{2}-\d{2}$/.test(values.date) || !/^\d{2}:\d{2}/.test(values.time)) {
        throw new Error(t('date_required'));
    }

    const zoneOf = (choice) => (choice === 'my_time_zone' ? ownTimeZone() : choice);
    const [source, target] = [zoneOf(from), zoneOf(to)];
    const { instant, skipped } = instantOf(values.date, values.time.slice(0, 5), source);
    const time = (zone) => new Intl.DateTimeFormat(locale, { timeStyle: 'short', timeZone: zone }).format(instant);
    const day = (zone) => new Intl.DateTimeFormat(locale, { dateStyle: 'full', timeZone: zone }).format(instant);
    const short = (zone) => new Intl.DateTimeFormat(locale, { weekday: 'short', day: 'numeric', month: 'short', hour: 'numeric', minute: '2-digit', timeZone: zone }).format(instant);
    const named = (zone) => `${cityOf(zone)} (${utcLabel(offsetAt(instant, zone))})`;
    const ahead = offsetAt(instant, target) - offsetAt(instant, source);
    const hours = new Intl.NumberFormat(locale, { style: 'unit', unit: 'hour', unitDisplay: 'long', maximumFractionDigits: 2 }).format(Math.abs(ahead) / 60);

    return {
        summary: [
            { label: named(target), value: time(target), detail: day(target), tone: 'positive' },
            { label: named(source), value: time(source), detail: day(source) },
        ],
        rows: [
            { label: t('difference'), value: ahead === 0 ? t('same_time') : t(ahead > 0 ? 'ahead' : 'behind', { city: cityOf(target), hours }), kind: 'result' },
            { label: 'UTC', value: short('UTC'), kind: 'cost' },
            ...COMPARED.filter((zone) => zone !== source && zone !== target).map((zone) => ({ label: named(zone), value: short(zone), kind: 'cost' })),
        ],
        ...(skipped ? { note: t('skipped') } : {}),
    };
}
