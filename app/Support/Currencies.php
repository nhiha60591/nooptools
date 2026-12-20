<?php

namespace App\Support;

use ResourceBundle;

/**
 * Localized currency names (from ICU, so every locale is covered) and the
 * currency a visitor most likely wants to convert to, by page locale.
 */
class Currencies
{
    /**
     * The local currency of each page locale's main audience.
     *
     * @var array<string, string>
     */
    private const LOCAL = [
        'am' => 'ETB', 'ar' => 'SAR', 'az' => 'AZN', 'bg' => 'EUR', 'bn' => 'BDT', 'cs' => 'CZK', 'de' => 'EUR',
        'el' => 'EUR', 'es' => 'EUR', 'fa' => 'IRR', 'fil' => 'PHP', 'fr' => 'EUR', 'gu' => 'INR', 'ha' => 'NGN',
        'he' => 'ILS', 'hi' => 'INR', 'hu' => 'HUF', 'id' => 'IDR', 'it' => 'EUR', 'ja' => 'JPY', 'km' => 'KHR',
        'kn' => 'INR', 'ko' => 'KRW', 'ml' => 'INR', 'mr' => 'INR', 'ms' => 'MYR', 'my' => 'MMK', 'ne' => 'NPR',
        'nl' => 'EUR', 'pa' => 'INR', 'pl' => 'PLN', 'pt' => 'BRL', 'ro' => 'RON', 'ru' => 'RUB', 'si' => 'LKR',
        'sr' => 'RSD', 'sv' => 'SEK', 'sw' => 'KES', 'ta' => 'INR', 'te' => 'INR', 'th' => 'THB', 'tr' => 'TRY',
        'uk' => 'UAH', 'ur' => 'PKR', 'uz' => 'UZS', 'vi' => 'VND', 'yo' => 'NGN', 'zh-cn' => 'CNY', 'zh-tw' => 'TWD',
    ];

    /**
     * The currency's name in the locale, e.g. "Đồng Việt Nam" for VND in "vi", or the code when ICU has none.
     */
    public static function name(string $code, string $locale): string
    {
        $bundle = ResourceBundle::create(str_replace('-', '_', $locale), 'ICUDATA-curr');
        $name = $bundle?->get('Currencies')?->get($code)?->get(1);

        return is_string($name) && $name !== '' ? $name : $code;
    }

    /**
     * Regional indicator flag for a currency: the first two letters of an ISO 4217 code are its country (EU for EUR).
     */
    public static function flag(string $code): string
    {
        return mb_chr(0x1F1E6 + ord($code[0]) - 65).mb_chr(0x1F1E6 + ord($code[1]) - 65);
    }

    /**
     * Names of the given currencies in the locale, keyed by code.
     *
     * @param  list<string>  $codes
     * @return array<string, string>
     */
    public static function names(array $codes, string $locale): array
    {
        return array_combine($codes, array_map(fn (string $code): string => self::name($code, $locale), $codes));
    }

    /**
     * The currency to convert to by default: the locale's own, unless it is the one converted from or not offered.
     *
     * @param  list<string>  $offered
     */
    public static function defaultTarget(string $locale, string $from, array $offered, string $fallback): string
    {
        $local = self::LOCAL[$locale] ?? null;

        return $local !== null && $local !== $from && in_array($local, $offered, true) ? $local : $fallback;
    }
}
