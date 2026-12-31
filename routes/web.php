<?php

use App\Http\Controllers\BackgroundRemovalController;
use App\Http\Controllers\ExchangeRateController;
use App\Http\Controllers\PageController;
use App\Http\Controllers\PianoCourseController;
use App\Http\Controllers\SiteController;
use App\Http\Controllers\ToolController;
use App\Http\Middleware\SetLocale;
use App\Support\Locales;
use App\Tools\ToolRegistry;
use Illuminate\Support\Facades\Route;

Route::get('/', [SiteController::class, 'redirectToLocale'])->name('home');
Route::get('sitemap.xml', [SiteController::class, 'sitemap'])->name('sitemap');
Route::get('sitemaps/{locale}.xml', [SiteController::class, 'localeSitemap'])
    ->whereIn('locale', Locales::codes())
    ->name('sitemap.locale');
Route::get('robots.txt', [SiteController::class, 'robots'])->name('robots');
Route::get('llms.txt', [SiteController::class, 'llms'])->name('llms');

/* Server side of the background remover: upload, poll, then fetch the PNG. Files are pruned after an hour. */
Route::prefix('tools/background-remover')->name('background-removals.')->group(function (): void {
    Route::post('/', [BackgroundRemovalController::class, 'store'])->middleware('throttle:background-removals')->name('store');
    Route::get('{removal}', [BackgroundRemovalController::class, 'show'])->whereUuid('removal')->name('show');
    Route::get('{removal}/image', [BackgroundRemovalController::class, 'image'])->whereUuid('removal')->name('image');
});

/* Daily exchange rates for the currency converter, which converts in the browser. */
Route::get('tools/currency-converter/rates', ExchangeRateController::class)->name('exchange-rates');

Route::prefix('{locale}')
    ->whereIn('locale', Locales::codes())
    ->middleware(SetLocale::class)
    ->group(function (): void {
        $registry = app(ToolRegistry::class);

        Route::get('/', [SiteController::class, 'index'])->name('site.home');

        Route::get('about', [PageController::class, 'about'])->name('site.about');
        Route::get('contact', [PageController::class, 'contact'])->name('site.contact');
        Route::get('privacy', [PageController::class, 'privacy'])->name('site.privacy');
        Route::get('terms', [PageController::class, 'terms'])->name('site.terms');

        /* Landing page for paid ads, in English only. */
        Route::get('learn-piano', PianoCourseController::class)
            ->whereIn('locale', ['en'])
            ->name('site.piano-course');

        Route::get('{category}', [SiteController::class, 'category'])
            ->whereIn('category', $registry->categories()->keys()->all())
            ->name('site.category');

        Route::get('{tool}', [ToolController::class, 'show'])
            ->whereIn('tool', $registry->tools()->keys()->all())
            ->name('tools.show');
    });

Route::middleware(['auth', 'verified'])->group(function () {
    Route::view('dashboard', 'dashboard')->name('dashboard');
});

require __DIR__.'/settings.php';
