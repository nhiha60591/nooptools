<?php

use Illuminate\Support\Facades\Http;

const RATES_URL = 'https://open.er-api.com/v6/latest/USD';

/** A provider answer in the open.er-api.com format. */
function providerRates(array $rates = ['USD' => 1, 'EUR' => 0.92, 'VND' => 25400, 'XAU' => 0.0004]): array
{
    return ['result' => 'success', 'time_last_update_unix' => 1766188800, 'base_code' => 'USD', 'rates' => $rates];
}

beforeEach(function () {
    config(['services.exchange_rates.url' => RATES_URL]);
});

it('returns the supported currencies per US dollar, leaving out the ones the tool does not offer', function () {
    Http::preventStrayRequests();
    Http::fake([RATES_URL => Http::response(providerRates())]);

    $this->getJson(route('exchange-rates'))
        ->assertOk()
        ->assertHeader('Cache-Control', 'max-age=3600, public')
        ->assertExactJson([
            'base' => 'USD',
            'updated_at' => 1766188800,
            'rates' => ['USD' => 1, 'EUR' => 0.92, 'VND' => 25400],
        ]);
});

it('asks the provider only once while the rates are fresh', function () {
    Http::preventStrayRequests();
    Http::fake([RATES_URL => Http::response(providerRates())]);

    $this->getJson(route('exchange-rates'))->assertOk();
    $this->getJson(route('exchange-rates'))->assertOk();

    Http::assertSentCount(1);
});

it('serves the last good rates when the provider fails after they expire', function () {
    Http::preventStrayRequests();
    Http::fakeSequence(RATES_URL)
        ->push(providerRates())
        ->push(['error' => 'down'], 500)
        ->push(['error' => 'down'], 500)
        ->push(['error' => 'down'], 500);

    $this->getJson(route('exchange-rates'))->assertOk();
    $this->travel(7)->hours();

    $this->getJson(route('exchange-rates'))
        ->assertOk()
        ->assertJsonPath('rates.EUR', 0.92);
});

it('answers 503 when the provider has never given usable rates', function (array $body) {
    Http::preventStrayRequests();
    Http::fake([RATES_URL => Http::response($body)]);

    $this->getJson(route('exchange-rates'))->assertServiceUnavailable();
})->with([
    'an error result' => [['result' => 'error', 'error-type' => 'quota-reached']],
    'rates not based on the dollar' => [providerRates(['USD' => 1.08, 'EUR' => 1])],
]);
