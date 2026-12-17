<?php

namespace App\Support;

/**
 * The public site's supported locales (config/app.php "supported_locales").
 */
class Locales
{
    /**
     * Locale codes in configured order; the first is the default.
     *
     * @return list<string>
     */
    public static function codes(): array
    {
        return array_values(array_filter(array_keys(config('app.supported_locales')), is_string(...)));
    }

    public static function isSupported(string $locale): bool
    {
        return in_array($locale, self::codes(), true);
    }

    /**
     * The supported code for a locale identifier in any common spelling, e.g. "zh_CN" for "zh-cn".
     */
    public static function fromIdentifier(string $identifier): ?string
    {
        $normalized = strtolower(str_replace('_', '-', $identifier));

        foreach (self::codes() as $code) {
            if (strtolower($code) === $normalized) {
                return $code;
            }
        }

        return null;
    }
}
