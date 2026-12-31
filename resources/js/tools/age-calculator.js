/**
 * Exact age between two calendar dates. Dates are handled as UTC midnights, so
 * time zones and daylight saving never shift a day.
 */
const DAY = 86_400_000;

/** @returns {Date | null}  UTC midnight of a "YYYY-MM-DD" date, or null when it is not a real date. */
export function parseDate(value) {
    const match = /^(\d{4})-(\d{2})-(\d{2})$/.exec(String(value ?? ''));

    if (!match || Number(match[1]) < 1000) {
        return null;
    }

    const [year, month, day] = match.slice(1).map(Number);
    const date = new Date(Date.UTC(year, month - 1, day));

    return date.getUTCMonth() === month - 1 && date.getUTCDate() === day ? date : null;
}

/** Moves a date by whole months; a day the target month lacks (e.g. 29 February) becomes its last day. */
export function addMonths(date, months) {
    const first = new Date(Date.UTC(date.getUTCFullYear(), date.getUTCMonth() + months, 1));
    const lastDay = new Date(Date.UTC(first.getUTCFullYear(), first.getUTCMonth() + 1, 0)).getUTCDate();

    first.setUTCDate(Math.min(date.getUTCDate(), lastDay));

    return first;
}

export function daysBetween(from, to) {
    return Math.round((to - from) / DAY);
}

/** Completed years, months and days from one date to a later one. */
export function ageBetween(birth, until) {
    let months = (until.getUTCFullYear() - birth.getUTCFullYear()) * 12 + until.getUTCMonth() - birth.getUTCMonth();

    if (addMonths(birth, months) > until) {
        months--;
    }

    return { years: Math.floor(months / 12), months: months % 12, days: daysBetween(addMonths(birth, months), until), totalMonths: months };
}

/** First birthday after the given date, and the age reached on it. */
export function nextBirthday(birth, until) {
    const age = ageBetween(birth, until).years + 1;

    return { age, date: addMonths(birth, age * 12) };
}

export function calculate(values, options, { locale, t }) {
    const birth = parseDate(values.birth_date);
    const until = parseDate(values.on_date);

    if (birth === null || until === null) {
        throw new Error(t('date_required'));
    }

    if (birth > until) {
        throw new Error(t('birth_after'));
    }

    const unit = (value, name) => new Intl.NumberFormat(locale, { style: 'unit', unit: name, unitDisplay: 'long' }).format(value);
    const longDate = new Intl.DateTimeFormat(locale, { dateStyle: 'full', timeZone: 'UTC' });

    const age = ageBetween(birth, until);
    const days = daysBetween(birth, until);
    const birthday = nextBirthday(birth, until);
    const parts = [unit(age.years, 'year'), unit(age.months, 'month'), unit(age.days, 'day')];

    return {
        summary: [
            { label: t('age'), value: unit(age.years, 'year'), detail: new Intl.ListFormat(locale, { type: 'unit' }).format(parts), tone: 'positive' },
            {
                label: t('next_birthday'),
                value: unit(daysBetween(until, birthday.date), 'day'),
                detail: longDate.format(birthday.date),
            },
        ],
        rows: [
            { label: t('born_on'), value: longDate.format(birth), kind: 'total' },
            { label: t('total_months'), value: unit(age.totalMonths, 'month'), kind: 'cost' },
            { label: t('total_weeks'), value: unit(Math.floor(days / 7), 'week'), kind: 'cost' },
            { label: t('total_days'), value: unit(days, 'day'), kind: 'cost' },
            { label: t('total_hours'), value: unit(days * 24, 'hour'), kind: 'cost' },
            { label: t('next_age'), value: unit(birthday.age, 'year'), kind: 'result' },
        ],
    };
}
