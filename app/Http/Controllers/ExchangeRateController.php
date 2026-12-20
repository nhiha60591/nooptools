<?php

namespace App\Http\Controllers;

use App\Tools\ExchangeRates;
use Illuminate\Http\JsonResponse;

/**
 * Exchange rates for the currency converter. The conversion itself runs in
 * the browser; only the daily rate table comes from here.
 */
class ExchangeRateController extends Controller
{
    public function __invoke(ExchangeRates $exchangeRates): JsonResponse
    {
        $rates = $exchangeRates->latest();

        abort_if($rates === null, 503, 'Exchange rates are unavailable.');

        return response()->json($rates)->header('Cache-Control', 'public, max-age=3600');
    }
}
