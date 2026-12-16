/**
 * Spell out numbers in English, Spanish, Vietnamese or Japanese. Integers use
 * BigInt, so long numbers keep every digit; decimals are read digit by digit.
 */

const MAX_DIGITS = 30;

/** Split a BigInt into groups of the given number of digits, lowest group first. */
function groups(value, digits) {
    const size = 10n ** BigInt(digits);
    const result = [];

    do {
        result.push(Number(value % size));
        value /= size;
    } while (value > 0n);

    return result;
}

const english = {
    ones: ['zero', 'one', 'two', 'three', 'four', 'five', 'six', 'seven', 'eight', 'nine', 'ten', 'eleven', 'twelve', 'thirteen', 'fourteen', 'fifteen', 'sixteen', 'seventeen', 'eighteen', 'nineteen'],
    tens: ['', '', 'twenty', 'thirty', 'forty', 'fifty', 'sixty', 'seventy', 'eighty', 'ninety'],
    scales: ['', 'thousand', 'million', 'billion', 'trillion', 'quadrillion', 'quintillion', 'sextillion', 'septillion', 'octillion', 'nonillion'],
    minus: 'minus',
    point: 'point',

    belowThousand(number) {
        const words = [];
        const hundreds = Math.floor(number / 100);
        const rest = number % 100;

        if (hundreds > 0) {
            words.push(`${this.ones[hundreds]} hundred`);
        }

        if (rest > 0) {
            words.push(rest < 20 ? this.ones[rest] : this.tens[Math.floor(rest / 10)] + (rest % 10 ? `-${this.ones[rest % 10]}` : ''));
        }

        return words.join(' ');
    },

    integer(value) {
        if (value === 0n) {
            return this.ones[0];
        }

        return groups(value, 3)
            .map((group, index) => (group === 0 ? '' : [this.belowThousand(group), this.scales[index]].filter(Boolean).join(' ')))
            .reverse()
            .filter(Boolean)
            .join(' ');
    },

    digit(digit) {
        return this.ones[digit];
    },
};

const spanish = {
    ones: ['cero', 'uno', 'dos', 'tres', 'cuatro', 'cinco', 'seis', 'siete', 'ocho', 'nueve', 'diez', 'once', 'doce', 'trece', 'catorce', 'quince', 'dieciséis', 'diecisiete', 'dieciocho', 'diecinueve', 'veinte', 'veintiuno', 'veintidós', 'veintitrés', 'veinticuatro', 'veinticinco', 'veintiséis', 'veintisiete', 'veintiocho', 'veintinueve'],
    tens: ['', '', '', 'treinta', 'cuarenta', 'cincuenta', 'sesenta', 'setenta', 'ochenta', 'noventa'],
    hundreds: ['', 'ciento', 'doscientos', 'trescientos', 'cuatrocientos', 'quinientos', 'seiscientos', 'setecientos', 'ochocientos', 'novecientos'],
    /** Long scale: each name is a million times the previous one. */
    scales: [['', ''], ['millón', 'millones'], ['billón', 'billones'], ['trillón', 'trillones'], ['cuatrillón', 'cuatrillones']],
    minus: 'menos',
    point: 'coma',

    belowThousand(number) {
        if (number === 100) {
            return 'cien';
        }

        const words = [];
        const rest = number % 100;

        if (number >= 100) {
            words.push(this.hundreds[Math.floor(number / 100)]);
        }

        if (rest > 0 && rest < 30) {
            words.push(this.ones[rest]);
        } else if (rest >= 30) {
            words.push(this.tens[Math.floor(rest / 10)] + (rest % 10 ? ` y ${this.ones[rest % 10]}` : ''));
        }

        return words.join(' ');
    },

    /** "uno" becomes "un" before a noun: veintiún mil, un millón. */
    beforeNoun(words) {
        return words.replace(/veintiuno$/, 'veintiún').replace(/uno$/, 'un');
    },

    belowMillion(number, beforeNoun) {
        const thousands = Math.floor(number / 1000);
        const rest = number % 1000;
        const words = [];

        if (thousands === 1) {
            words.push('mil');
        } else if (thousands > 1) {
            words.push(`${this.beforeNoun(this.belowThousand(thousands))} mil`);
        }

        if (rest > 0) {
            const restWords = this.belowThousand(rest);

            words.push(beforeNoun ? this.beforeNoun(restWords) : restWords);
        }

        return words.join(' ');
    },

    integer(value) {
        if (value === 0n) {
            return this.ones[0];
        }

        return groups(value, 6)
            .map((group, index) => {
                if (group === 0) {
                    return '';
                }

                if (index === 0) {
                    return this.belowMillion(group, false);
                }

                const [singular, plural] = this.scales[index];

                return group === 1 ? `un ${singular}` : `${this.belowMillion(group, true)} ${plural}`;
            })
            .reverse()
            .filter(Boolean)
            .join(' ');
    },

    digit(digit) {
        return this.ones[digit];
    },
};

const vietnamese = {
    digits: ['không', 'một', 'hai', 'ba', 'bốn', 'năm', 'sáu', 'bảy', 'tám', 'chín'],
    minus: 'âm',
    point: 'phẩy',

    /** Read a three-digit group. "full" reads leading zeros: "không trăm linh năm". */
    belowThousand(number, full) {
        const hundreds = Math.floor(number / 100);
        const tens = Math.floor(number / 10) % 10;
        const ones = number % 10;
        const words = [];

        if (full || hundreds > 0) {
            words.push(`${this.digits[hundreds]} trăm`);
        }

        if (tens === 0 && ones > 0 && (full || hundreds > 0)) {
            words.push('linh');
        } else if (tens === 1) {
            words.push('mười');
        } else if (tens > 1) {
            words.push(`${this.digits[tens]} mươi`);
        }

        if (ones === 1 && tens > 1) {
            words.push('mốt');
        } else if (ones === 5 && tens > 0) {
            words.push('lăm');
        } else if (ones > 0) {
            words.push(this.digits[ones]);
        }

        return words.join(' ');
    },

    /** nghìn, triệu, tỷ, nghìn tỷ, triệu tỷ, tỷ tỷ, … */
    scale(index) {
        return [['', 'nghìn', 'triệu'][index % 3], ...Array(Math.floor(index / 3)).fill('tỷ')].filter(Boolean).join(' ');
    },

    integer(value) {
        if (value === 0n) {
            return this.digits[0];
        }

        const parts = groups(value, 3);

        return parts
            .map((group, index) => (group === 0 ? '' : [this.belowThousand(group, index < parts.length - 1), this.scale(index)].filter(Boolean).join(' ')))
            .reverse()
            .filter(Boolean)
            .join(' ');
    },

    digit(digit) {
        return this.digits[digit];
    },
};

const japanese = {
    digits: ['零', '一', '二', '三', '四', '五', '六', '七', '八', '九'],
    scales: ['', '万', '億', '兆', '京', '垓', '𥝱', '穣'],
    minus: 'マイナス',
    point: '点',
    separator: '',

    /** 一 is left out before 十, 百 and 千: 千二百十一. */
    belowTenThousand(number) {
        return [
            [Math.floor(number / 1000), '千'],
            [Math.floor(number / 100) % 10, '百'],
            [Math.floor(number / 10) % 10, '十'],
        ]
            .map(([digit, unit]) => (digit === 0 ? '' : (digit === 1 ? '' : this.digits[digit]) + unit))
            .join('') + (number % 10 ? this.digits[number % 10] : '');
    },

    integer(value) {
        if (value === 0n) {
            return this.digits[0];
        }

        return groups(value, 4)
            .map((group, index) => (group === 0 ? '' : this.belowTenThousand(group) + this.scales[index]))
            .reverse()
            .join('');
    },

    digit(digit) {
        return this.digits[digit];
    },
};

const LANGUAGES = { en: english, es: spanish, vi: vietnamese, ja: japanese };

function spell(text, language, t) {
    const cleaned = text.trim().replace(/[\s_,]/g, '');
    const match = /^([+-]?)(\d+)(?:\.(\d+))?$/.exec(cleaned);

    if (!match) {
        throw new Error(t('invalid', { value: text.trim() }));
    }

    const [, sign, integerDigits, decimalDigits] = match;

    if (integerDigits.replace(/^0+/, '').length > MAX_DIGITS) {
        throw new Error(t('too_large', { digits: MAX_DIGITS }));
    }

    const separator = language.separator ?? ' ';
    const words = [language.integer(BigInt(integerDigits))];

    if (decimalDigits) {
        words.push(language.point, ...[...decimalDigits].map((digit) => language.digit(Number(digit))));
    }

    if (sign === '-' && /[1-9]/.test(cleaned)) {
        words.unshift(language.minus);
    }

    return words.join(separator);
}

export function transform(input, { language }, { locale, t }) {
    const words = LANGUAGES[language === 'auto' ? locale : language] ?? english;

    return input
        .split('\n')
        .map((line) => (line.trim() === '' ? '' : spell(line, words, t)))
        .join('\n');
}
