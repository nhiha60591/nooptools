/**
 * Shared engine for the unit converters. A unit is either linear, with
 * `factor` = how many base units one of it is, or has `toBase`/`fromBase`
 * functions (temperature). Each input line is a number, optionally followed
 * by a unit symbol that then replaces the "from" unit for that line.
 */
const SIGNIFICANT_DIGITS = 10;

export function formatNumber(value) {
    if (value === 0 || !Number.isFinite(value)) {
        return String(value);
    }

    const rounded = Number(value.toPrecision(SIGNIFICANT_DIGITS));
    const magnitude = Math.abs(rounded);

    if (magnitude >= 1e21 || magnitude < 1e-9) {
        return rounded.toExponential().replace(/\.?0+e/, 'e');
    }

    return rounded.toLocaleString('en-US', { useGrouping: false, maximumFractionDigits: 20 });
}

function parseNumber(text) {
    let cleaned = text.replace(/[\s_]/g, '');

    if (cleaned.includes(',') && cleaned.includes('.')) {
        cleaned = cleaned.replace(/,/g, '');
    } else {
        cleaned = cleaned.replace(',', '.');
    }

    return /^[+-]?(\d+\.?\d*|\.\d+)(e[+-]?\d+)?$/i.test(cleaned) ? Number(cleaned) : NaN;
}

/** Exact spelling wins (B is a byte, b a bit); otherwise case is ignored. */
function findUnit(units, text) {
    const wanted = text.trim();
    const names = Object.entries(units).map(([key, unit]) => [key, [key, unit.symbol, ...(unit.aliases ?? [])]]);
    const exact = names.find(([, list]) => list.includes(wanted));

    if (exact) {
        return exact[0];
    }

    const loose = names.find(([, list]) => list.some((name) => name.toLowerCase() === wanted.toLowerCase()));

    return loose ? loose[0] : null;
}

const toBase = (unit, value) => (unit.toBase ? unit.toBase(value) : value * unit.factor);
const fromBase = (unit, value) => (unit.fromBase ? unit.fromBase(value) : value / unit.factor);

export function convert(units, value, from, to) {
    return fromBase(units[to], toBase(units[from], value));
}

/**
 * @param {Record<string, {symbol: string, factor?: number, toBase?: Function, fromBase?: Function, aliases?: string[]}>} units
 */
export function convertLines(units, input, { from, to }, t) {
    if (!(from in units) || (to !== 'all_units' && !(to in units))) {
        throw new Error(t('unknown_unit'));
    }

    return input
        .split('\n')
        .map((line) => {
            if (line.trim() === '') {
                return '';
            }

            const match = line.trim().match(/^([+-]?[\d\s.,_]*\d[\d.,]*(?:e[+-]?\d+)?)\s*(.*)$/i);
            const value = match ? parseNumber(match[1]) : NaN;

            if (Number.isNaN(value)) {
                throw new Error(t('invalid', { value: line.trim() }));
            }

            const source = match[2] === '' ? from : findUnit(units, match[2]);

            if (source === null) {
                throw new Error(t('invalid_unit', { value: match[2] }));
            }

            if (to !== 'all_units') {
                return `${formatNumber(convert(units, value, source, to))} ${units[to].symbol}`;
            }

            return [
                `${formatNumber(value)} ${units[source].symbol} =`,
                ...Object.keys(units)
                    .filter((key) => key !== source)
                    .map((key) => `  ${formatNumber(convert(units, value, source, key))} ${units[key].symbol}`),
            ].join('\n');
        })
        .join('\n');
}

/** Builds a tool module's transform for one unit table. */
export const unitTransform = (units) => (input, options, { t }) => convertLines(units, input, options, t);

export const LENGTH = {
    mm: { symbol: 'mm', factor: 0.001, aliases: ['millimeter', 'millimeters', 'millimetre'] },
    cm: { symbol: 'cm', factor: 0.01, aliases: ['centimeter', 'centimeters', 'centimetre'] },
    m: { symbol: 'm', factor: 1, aliases: ['meter', 'meters', 'metre', 'metres'] },
    km: { symbol: 'km', factor: 1000, aliases: ['kilometer', 'kilometers', 'kilometre'] },
    in: { symbol: 'in', factor: 0.0254, aliases: ['"', 'inch', 'inches'] },
    ft: { symbol: 'ft', factor: 0.3048, aliases: ["'", 'foot', 'feet'] },
    yd: { symbol: 'yd', factor: 0.9144, aliases: ['yard', 'yards'] },
    mi: { symbol: 'mi', factor: 1609.344, aliases: ['mile', 'miles'] },
    nmi: { symbol: 'nmi', factor: 1852, aliases: ['nautical mile', 'nautical miles'] },
    um: { symbol: 'µm', factor: 1e-6, aliases: ['um', 'micron', 'micrometer'] },
    nm: { symbol: 'nm', factor: 1e-9, aliases: ['nanometer', 'nanometre'] },
};

export const WEIGHT = {
    mg: { symbol: 'mg', factor: 1e-6, aliases: ['milligram', 'milligrams'] },
    g: { symbol: 'g', factor: 0.001, aliases: ['gram', 'grams'] },
    kg: { symbol: 'kg', factor: 1, aliases: ['kilo', 'kilos', 'kilogram', 'kilograms'] },
    tonne: { symbol: 't', factor: 1000, aliases: ['tonne', 'tonnes', 'metric ton'] },
    oz: { symbol: 'oz', factor: 0.028349523125, aliases: ['ounce', 'ounces'] },
    lb: { symbol: 'lb', factor: 0.45359237, aliases: ['lbs', 'pound', 'pounds'] },
    st: { symbol: 'st', factor: 6.35029318, aliases: ['stone', 'stones'] },
    us_ton: { symbol: 'US ton', factor: 907.18474, aliases: ['short ton'] },
    uk_ton: { symbol: 'UK ton', factor: 1016.0469088, aliases: ['long ton'] },
    ct: { symbol: 'ct', factor: 0.0002, aliases: ['carat', 'carats'] },
};

const US_GALLON = 0.003785411784;
const UK_GALLON = 0.00454609;

export const VOLUME = {
    ml: { symbol: 'mL', factor: 1e-6, aliases: ['ml', 'milliliter', 'millilitre', 'cc', 'cm3', 'cm³'] },
    l: { symbol: 'L', factor: 0.001, aliases: ['l', 'liter', 'liters', 'litre', 'litres'] },
    m3: { symbol: 'm³', factor: 1, aliases: ['m3', 'cubic meter', 'cubic meters'] },
    tsp_us: { symbol: 'tsp', factor: US_GALLON / 768, aliases: ['teaspoon', 'teaspoons'] },
    tbsp_us: { symbol: 'tbsp', factor: US_GALLON / 256, aliases: ['tablespoon', 'tablespoons'] },
    floz_us: { symbol: 'fl oz', factor: US_GALLON / 128, aliases: ['floz', 'fluid ounce', 'fluid ounces'] },
    cup_us: { symbol: 'cup', factor: US_GALLON / 16, aliases: ['cups'] },
    pt_us: { symbol: 'pt', factor: US_GALLON / 8, aliases: ['pint', 'pints'] },
    qt_us: { symbol: 'qt', factor: US_GALLON / 4, aliases: ['quart', 'quarts'] },
    gal_us: { symbol: 'gal', factor: US_GALLON, aliases: ['gallon', 'gallons'] },
    floz_uk: { symbol: 'UK fl oz', factor: UK_GALLON / 160 },
    pt_uk: { symbol: 'UK pt', factor: UK_GALLON / 8 },
    gal_uk: { symbol: 'UK gal', factor: UK_GALLON, aliases: ['imperial gallon'] },
    in3: { symbol: 'in³', factor: 0.000016387064, aliases: ['in3', 'cubic inch', 'cubic inches'] },
    ft3: { symbol: 'ft³', factor: 0.028316846592, aliases: ['ft3', 'cubic foot', 'cubic feet'] },
};

export const AREA = {
    mm2: { symbol: 'mm²', factor: 1e-6, aliases: ['mm2'] },
    cm2: { symbol: 'cm²', factor: 1e-4, aliases: ['cm2'] },
    m2: { symbol: 'm²', factor: 1, aliases: ['m2', 'sqm', 'square meter', 'square meters'] },
    ha: { symbol: 'ha', factor: 10000, aliases: ['hectare', 'hectares'] },
    km2: { symbol: 'km²', factor: 1e6, aliases: ['km2'] },
    in2: { symbol: 'in²', factor: 0.00064516, aliases: ['in2', 'sq in'] },
    ft2: { symbol: 'ft²', factor: 0.09290304, aliases: ['ft2', 'sq ft', 'sqft', 'square feet', 'square foot'] },
    yd2: { symbol: 'yd²', factor: 0.83612736, aliases: ['yd2', 'sq yd'] },
    acre: { symbol: 'ac', factor: 4046.8564224, aliases: ['acre', 'acres'] },
    mi2: { symbol: 'mi²', factor: 2589988.110336, aliases: ['mi2', 'sq mi'] },
};

const DAY = 86400;
const YEAR = 365.2425 * DAY;

export const TIME = {
    ns: { symbol: 'ns', factor: 1e-9, aliases: ['nanosecond', 'nanoseconds'] },
    us: { symbol: 'µs', factor: 1e-6, aliases: ['us', 'microsecond', 'microseconds'] },
    ms: { symbol: 'ms', factor: 0.001, aliases: ['millisecond', 'milliseconds'] },
    s: { symbol: 's', factor: 1, aliases: ['sec', 'secs', 'second', 'seconds'] },
    min: { symbol: 'min', factor: 60, aliases: ['mins', 'minute', 'minutes'] },
    h: { symbol: 'h', factor: 3600, aliases: ['hr', 'hrs', 'hour', 'hours'] },
    d: { symbol: 'd', factor: DAY, aliases: ['day', 'days'] },
    wk: { symbol: 'wk', factor: 7 * DAY, aliases: ['week', 'weeks'] },
    mo: { symbol: 'mo', factor: YEAR / 12, aliases: ['month', 'months'] },
    yr: { symbol: 'yr', factor: YEAR, aliases: ['y', 'year', 'years'] },
    decade: { symbol: 'decades', factor: 10 * YEAR, aliases: ['decade'] },
    century: { symbol: 'centuries', factor: 100 * YEAR, aliases: ['century'] },
};

export const TEMPERATURE = {
    c: { symbol: '°C', toBase: (v) => v + 273.15, fromBase: (v) => v - 273.15, aliases: ['c', 'celsius'] },
    f: { symbol: '°F', toBase: (v) => ((v - 32) * 5) / 9 + 273.15, fromBase: (v) => ((v - 273.15) * 9) / 5 + 32, aliases: ['f', 'fahrenheit'] },
    k: { symbol: 'K', factor: 1, aliases: ['kelvin'] },
    r: { symbol: '°R', factor: 5 / 9, aliases: ['r', 'rankine'] },
};

export const SPEED = {
    m_s: { symbol: 'm/s', factor: 1, aliases: ['mps'] },
    km_h: { symbol: 'km/h', factor: 1 / 3.6, aliases: ['kph', 'kmh'] },
    mph: { symbol: 'mph', factor: 0.44704, aliases: ['mi/h'] },
    kn: { symbol: 'kn', factor: 1852 / 3600, aliases: ['knot', 'knots', 'kt'] },
    ft_s: { symbol: 'ft/s', factor: 0.3048, aliases: ['fps'] },
    mach: { symbol: 'Mach', factor: 343, aliases: ['ma'] },
};

const byteUnits = (prefixes, base) =>
    Object.fromEntries(prefixes.map(([key, symbol], index) => [key, { symbol, factor: 8 * base ** (index + 1) }]));

export const DATA_STORAGE = {
    bit: { symbol: 'bit', factor: 1, aliases: ['bits', 'b'] },
    byte: { symbol: 'B', factor: 8, aliases: ['byte', 'bytes'] },
    ...byteUnits([['kb', 'kB'], ['mb', 'MB'], ['gb', 'GB'], ['tb', 'TB'], ['pb', 'PB']], 1000),
    ...byteUnits([['kib', 'KiB'], ['mib', 'MiB'], ['gib', 'GiB'], ['tib', 'TiB'], ['pib', 'PiB']], 1024),
};
