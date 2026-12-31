<?php

dataset('company pages', ['about', 'contact', 'privacy', 'terms']);

it('serves each page in the visitor locale with alternates for every other locale', function (string $page) {
    $response = $this->get("/vi/{$page}");

    $response->assertOk()
        ->assertViewHas('contentView', "site.pages.{$page}.vi")
        ->assertSee('<link rel="canonical" href="'.url("/vi/{$page}").'" />', escape: false);

    foreach (config('app.supported_locales') as $locale => $details) {
        $response->assertSee('<link rel="alternate" hreflang="'.$details['hreflang'].'" href="'.url("/{$locale}/{$page}").'" />', escape: false);
    }
})->with('company pages');

it('shows the legal update date in the visitor locale', function () {
    $this->get('/vi/privacy')->assertSee('Cập nhật lần cuối: 31 tháng 12 năm 2026');
});

it('shows the configured contact email', function () {
    config(['app.contact_email' => 'support@example.test']);

    $this->get('/en/contact')->assertSee('mailto:support@example.test', escape: false);
});

it('links every company page and the cookie settings from the footer', function () {
    $response = $this->get('/vi');

    foreach (['about', 'contact', 'privacy', 'terms'] as $page) {
        $response->assertSee('href="'.url("/vi/{$page}").'"', escape: false);
    }

    $response->assertSee("\$dispatch('cookie-consent:open')", escape: false);
});

it('lists company pages in every locale sitemap', function () {
    $this->get('/sitemaps/vi.xml')
        ->assertSee('<loc>'.url('/vi/privacy').'</loc>', escape: false)
        ->assertSee('hreflang="en" href="'.url('/en/privacy').'"', escape: false);
});

it('sets Consent Mode defaults before loading Google Tag Manager in production', function () {
    app()->detectEnvironment(fn (): string => 'production');

    $html = $this->get('/en')->getContent();

    expect($html)->toContain('googletagmanager.com/gtm.js')
        ->and(strpos($html, "gtag('consent', 'default'"))->toBeLessThan(strpos($html, 'googletagmanager.com/gtm.js'));
});

it('sets the ad consent default before loading the Microsoft Ads tag in production', function () {
    app()->detectEnvironment(fn (): string => 'production');

    $html = $this->get('/en')->getContent();

    expect($html)->toContain('bat.bing.net/bat.js')
        ->and(strpos($html, "uetq.push('consent', 'default'"))->toBeInt()->toBeLessThan(strpos($html, 'bat.bing.net/bat.js'));
});

it('does not load tracking tags outside production', function () {
    $this->get('/en')
        ->assertOk()
        ->assertDontSee('googletagmanager.com/gtm.js', escape: false)
        ->assertDontSee('bat.bing.net/bat.js', escape: false);
});
