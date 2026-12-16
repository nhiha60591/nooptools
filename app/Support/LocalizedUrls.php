<?php

namespace App\Support;

/**
 * Builds the URL of one public page in every supported locale.
 */
class LocalizedUrls
{
    /**
     * @param  array<string, string>  $parameters
     * @return array<string, string> URL keyed by locale code
     */
    public static function for(string $routeName, array $parameters = []): array
    {
        $urls = [];

        foreach (Locales::codes() as $locale) {
            $urls[$locale] = route($routeName, [...$parameters, 'locale' => $locale]);
        }

        return $urls;
    }
}
