const RELATIVE_UNITS = [
    ['year', 365 * 24 * 3600],
    ['month', 30 * 24 * 3600],
    ['week', 7 * 24 * 3600],
    ['day', 24 * 3600],
    ['hour', 3600],
    ['minute', 60],
    ['second', 1],
];

/**
 * Accept Unix seconds, Unix milliseconds or any date string the browser parses.
 */
function parseInput(input, t) {
    const text = input.trim();

    if (/^-?\d+(\.\d+)?$/.test(text)) {
        const value = Number(text);

        return Math.abs(value) >= 1e11 ? value : value * 1000;
    }

    const parsed = Date.parse(text);

    if (Number.isNaN(parsed)) {
        throw new Error(t('invalid'));
    }

    return parsed;
}

function relative(milliseconds, locale) {
    const seconds = Math.round((milliseconds - Date.now()) / 1000);
    const [unit, size] = RELATIVE_UNITS.find(([, length]) => Math.abs(seconds) >= length) ?? ['second', 1];

    return new Intl.RelativeTimeFormat(locale, { numeric: 'auto' }).format(Math.round(seconds / size), unit);
}

export function transform(input, options, { locale, t }) {
    const milliseconds = parseInput(input, t);
    const date = new Date(milliseconds);

    if (Number.isNaN(date.getTime())) {
        throw new Error(t('invalid'));
    }

    const localZone = Intl.DateTimeFormat().resolvedOptions().timeZone;
    const formatIn = (timeZone) => new Intl.DateTimeFormat(locale, { dateStyle: 'full', timeStyle: 'long', timeZone }).format(date);

    return [
        `${t('unix_seconds')}: ${Math.floor(milliseconds / 1000)}`,
        `${t('unix_milliseconds')}: ${Math.round(milliseconds)}`,
        `${t('iso')}: ${date.toISOString()}`,
        `${t('utc')}: ${formatIn('UTC')}`,
        `${t('local', { zone: localZone })}: ${formatIn(localZone)}`,
        `${t('relative')}: ${relative(milliseconds, locale)}`,
    ].join('\n');
}
