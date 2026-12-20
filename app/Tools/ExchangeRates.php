<?php

namespace App\Tools;

use Illuminate\Http\Client\ConnectionException;
use Illuminate\Http\Client\RequestException;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;

/**
 * Daily exchange rates for the currency converter, from a free provider
 * (config/services.php "exchange_rates"). Rates are cached for a few hours,
 * and the last good copy is kept so the tool still works while the provider
 * is down.
 */
class ExchangeRates
{
    private const CACHE_KEY = 'exchange-rates';

    private const LAST_GOOD_KEY = 'exchange-rates:last-good';

    private const FRESH_SECONDS = 6 * 3600;

    /**
     * @param  list<string>  $currencies  ISO 4217 codes to keep from the provider's list
     */
    public function __construct(private array $currencies) {}

    /**
     * Units of each currency per one US dollar, or null when the provider has
     * never answered.
     *
     * @return array{base: string, updated_at: int, rates: array<string, float>}|null
     */
    public function latest(): ?array
    {
        $cached = $this->cached(self::CACHE_KEY);

        if ($cached !== null) {
            return $cached;
        }

        $rates = $this->fetch();

        if ($rates === null) {
            return $this->cached(self::LAST_GOOD_KEY);
        }

        Cache::put(self::CACHE_KEY, $rates, self::FRESH_SECONDS);
        Cache::forever(self::LAST_GOOD_KEY, $rates);

        return $rates;
    }

    /**
     * A cached rate table, or null when there is none or it is not in the expected shape.
     *
     * @return array{base: string, updated_at: int, rates: array<string, float>}|null
     */
    private function cached(string $key): ?array
    {
        $value = Cache::get($key);

        if (! is_array($value) || ! is_string($value['base'] ?? null) || ! is_int($value['updated_at'] ?? null) || ! is_array($value['rates'] ?? null)) {
            return null;
        }

        $rates = array_filter($value['rates'], fn (mixed $rate, mixed $code): bool => is_string($code) && is_float($rate), ARRAY_FILTER_USE_BOTH);

        return ['base' => $value['base'], 'updated_at' => $value['updated_at'], 'rates' => $rates];
    }

    /**
     * @return array{base: string, updated_at: int, rates: array<string, float>}|null
     */
    private function fetch(): ?array
    {
        try {
            $response = Http::timeout(10)->retry(2, 500)->get(config('services.exchange_rates.url'))->throw();
        } catch (ConnectionException|RequestException $exception) {
            Log::warning('Exchange rates could not be fetched.', ['error' => $exception->getMessage()]);

            return null;
        }

        $rates = $response->json('rates');

        if ($response->json('result') !== 'success' || ! is_array($rates) || ($rates['USD'] ?? null) != 1) {
            Log::warning('Exchange rates response was not usable.', ['body' => mb_substr($response->body(), 0, 500)]);

            return null;
        }

        $supported = array_filter(
            array_intersect_key($rates, array_flip($this->currencies)),
            fn (mixed $rate): bool => is_numeric($rate) && $rate > 0,
        );

        return [
            'base' => 'USD',
            'updated_at' => (int) $response->json('time_last_update_unix', now()->getTimestamp()),
            'rates' => array_map(floatval(...), $supported),
        ];
    }
}
