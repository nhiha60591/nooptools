/**
 * Explains cron schedules field by field and lists their next runs in the
 * visitor's time zone. Accepts whole crontab lines, one per line.
 */
import { ownTimeZone } from '../lib/zones.js';

const MACROS = {
    '@yearly': '0 0 1 1 *',
    '@annually': '0 0 1 1 *',
    '@monthly': '0 0 1 * *',
    '@weekly': '0 0 * * 0',
    '@daily': '0 0 * * *',
    '@midnight': '0 0 * * *',
    '@hourly': '0 * * * *',
};

const MONTHS = ['JAN', 'FEB', 'MAR', 'APR', 'MAY', 'JUN', 'JUL', 'AUG', 'SEP', 'OCT', 'NOV', 'DEC'];
const WEEKDAYS = ['SUN', 'MON', 'TUE', 'WED', 'THU', 'FRI', 'SAT'];

/** Fields in order. Sunday may be written 0 or 7. */
const FIELDS = [
    { name: 'minute', min: 0, max: 59 },
    { name: 'hour', min: 0, max: 23 },
    { name: 'day', min: 1, max: 31 },
    { name: 'month', min: 1, max: 12, names: MONTHS, first: 1 },
    { name: 'weekday', min: 0, max: 7, names: WEEKDAYS, first: 0 },
];

const NEXT_RUNS = 5;
/** 29 February on one weekday can be 40 years away, across a century without a leap year. */
const MAX_DAYS = 366 * 41;

/** Values a field matches, sorted, or null when it is not valid. */
export function parseField(text, { min, max, names, first }) {
    const values = new Set();

    const valueOf = (part) => {
        const named = names?.indexOf(part.toUpperCase()) ?? -1;
        const value = named >= 0 ? named + first : /^\d+$/.test(part) ? Number(part) : NaN;

        return value >= min && value <= max ? value : NaN;
    };

    for (const item of text.split(',')) {
        const [, range, step = '1'] = /^([^/]+)(?:\/(\d+))?$/.exec(item) ?? [];

        if (range === undefined || Number(step) === 0) {
            return null;
        }

        const ends = range.split('-');
        let [from, to] = range === '*' ? [min, names === WEEKDAYS ? 6 : max] : [valueOf(ends[0]), valueOf(ends[1] ?? ends[0])];

        /* "5/10" means from 5 to the end, every 10. */
        if (range !== '*' && ends.length === 1 && item.includes('/')) {
            to = max;
        }

        if (ends.length > 2 || !(from <= to)) {
            return null;
        }

        for (; from <= to; from += Number(step)) {
            values.add(names === WEEKDAYS ? from % 7 : from);
        }
    }

    return [...values].sort((a, b) => a - b);
}

/** @returns {{ fields: number[][], eitherDay: boolean }} */
export function parseSchedule(line, t) {
    const parts = line.trim().split(/\s+/);
    const macro = MACROS[parts[0].toLowerCase()];
    const texts = macro ? macro.split(' ') : parts.slice(0, 5);

    if (texts.length < 5) {
        throw new Error(t('five_fields', { line }));
    }

    if (!macro && parts.length > 5 && /^[\d*?][\d*?,/-]*$/.test(parts[5])) {
        throw new Error(t('seconds_field', { line }));
    }

    const fields = texts.map((text, index) => {
        const values = parseField(text, FIELDS[index]);

        if (values === null) {
            throw new Error(t('invalid_field', { field: t(FIELDS[index].name), value: text }));
        }

        return values;
    });

    /* Cron runs on either day when both day fields are set; one starting with * is not "set". */
    return { fields, eitherDay: !texts[2].startsWith('*') && !texts[4].startsWith('*') };
}

/** Next run times after a moment, in the local time zone. */
export function nextRuns({ fields, eitherDay }, after, count = NEXT_RUNS) {
    const [minutes, hours, days, months, weekdays] = fields;
    const runs = [];

    for (let offset = 0; offset < MAX_DAYS && runs.length < count; offset++) {
        const day = new Date(after.getFullYear(), after.getMonth(), after.getDate() + offset);
        const [inMonth, inWeek] = [days.includes(day.getDate()), weekdays.includes(day.getDay())];

        if (!months.includes(day.getMonth() + 1) || !(eitherDay ? inMonth || inWeek : inMonth && inWeek)) {
            continue;
        }

        for (const hour of hours) {
            for (const minute of minutes) {
                const run = new Date(day.getFullYear(), day.getMonth(), day.getDate(), hour, minute);

                /* Skip times that do not exist when clocks go forward. */
                if (run > after && run.getHours() === hour && runs.length < count) {
                    runs.push(run);
                }
            }
        }
    }

    return runs;
}

/** "9–17" for runs of three or more; long lists are shortened to their start and end. */
export function listValues(values, format) {
    const groups = [];

    for (const value of values) {
        const group = groups.at(-1);

        if (group && group.at(-1) === value - 1) {
            group.push(value);
        } else {
            groups.push([value]);
        }
    }

    const parts = groups.flatMap((group) => (group.length > 2 ? [`${format(group[0])}–${format(group.at(-1))}`] : group.map(format)));

    return (parts.length > 12 ? [...parts.slice(0, 4), '…', parts.at(-1)] : parts).join(', ');
}

function explain(line, { locale, t }) {
    const schedule = parseSchedule(line, t);
    const monthName = new Intl.DateTimeFormat(locale, { month: 'long', timeZone: 'UTC' });
    const weekdayName = new Intl.DateTimeFormat(locale, { weekday: 'long', timeZone: 'UTC' });
    const formats = {
        month: (value) => monthName.format(Date.UTC(2024, value - 1, 1)),
        /* 7 January 2024 was a Sunday. */
        weekday: (value) => weekdayName.format(Date.UTC(2024, 0, 7 + value)),
    };

    const rows = FIELDS.map(({ name, min, max }, index) => {
        const values = schedule.fields[index];
        const every = values.length === (name === 'weekday' ? 7 : max - min + 1);

        return `${t(name)}: ${every ? t(`every_${name}`) : listValues(values, formats[name] ?? String)}`;
    });

    const runs = nextRuns(schedule, new Date());
    const date = new Intl.DateTimeFormat(locale, { dateStyle: 'full', timeStyle: 'short' });

    return [
        line.trim(),
        ...rows,
        ...(schedule.eitherDay ? [t('either_day')] : []),
        '',
        ...(runs.length > 0 ? [`${t('next_runs')} (${ownTimeZone()}):`, ...runs.map((run) => `- ${date.format(run)}`)] : [t('never')]),
    ].join('\n');
}

export function transform(input, options, context) {
    return input
        .split('\n')
        .filter((line) => line.trim() !== '' && !line.trim().startsWith('#'))
        .map((line) => explain(line, context))
        .join('\n\n');
}
