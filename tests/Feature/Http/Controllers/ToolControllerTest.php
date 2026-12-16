<?php

/** Datasets are built before the application boots, so the config files are read directly. */
dataset('tool pages', function (): array {
    $tools = (require dirname(__DIR__, 4).'/config/tools.php')['tools'];
    $locales = (require dirname(__DIR__, 4).'/config/app.php')['supported_locales'];
    $pages = [];

    foreach (array_keys($tools) as $slug) {
        foreach (array_keys($locales) as $locale) {
            $pages["{$locale}/{$slug}"] = [$locale, $slug];
        }
    }

    return $pages;
});

it('renders every tool in every supported locale', function (string $locale, string $slug) {
    $response = $this->get("/{$locale}/{$slug}");

    $response->assertOk()
        ->assertSee('<html lang="'.config("app.supported_locales.{$locale}.hreflang").'"', escape: false)
        ->assertSee('data-tool="'.$slug.'"', escape: false)
        ->assertDontSee("tools.{$slug}.")
        ->assertDontSee('tool-options.')
        ->assertDontSee('tool-categories.');
})->with('tool pages');

it('links every locale version of a tool with hreflang and a canonical url', function () {
    $response = $this->get('/vi/json-formatter');

    $response->assertOk()
        ->assertSee('<link rel="canonical" href="'.url('/vi/json-formatter').'" />', escape: false)
        ->assertSee('<link rel="alternate" hreflang="ja" href="'.url('/ja/json-formatter').'" />', escape: false)
        ->assertSee('<link rel="alternate" hreflang="x-default" href="'.url('/en/json-formatter').'" />', escape: false);
});

it('renders the localized tool name and FAQ structured data', function () {
    $response = $this->get('/es/base64');

    $response->assertOk()
        ->assertSee('Codificar y decodificar Base64')
        ->assertSee('"@type":"FAQPage"', escape: false);
});

it('returns 404 for an unknown tool', function () {
    $this->get('/en/not-a-tool')->assertNotFound();
});

it('returns 404 for an unsupported locale', function () {
    $this->get('/fr/json-formatter')->assertNotFound();
});

it('remembers the visited locale in a cookie', function () {
    $this->get('/ja/json-formatter')->assertCookie('locale', 'ja');
});

it('renders the localized page content and worked example of a tool', function () {
    $response = $this->get('/vi/html-to-markdown');

    $response->assertOk()
        ->assertSeeInOrder([
            'Công cụ này làm được gì?',
            'Cách chuyển HTML sang Markdown',
            'Ví dụ chuyển đổi',
            '| Command | Action |',
            'Câu hỏi',
        ]);
});

it('omits the content block for a tool without page content', function () {
    $this->get('/en/json-formatter')->assertOk()->assertDontSee('id="example-heading"', escape: false);
});

it('shows a tree preview tool in a tree pane instead of an output text area', function () {
    $this->get('/en/json-viewer')
        ->assertOk()
        ->assertSee('data-tool-preview', escape: false)
        ->assertSee('Click a node to see its path')
        ->assertDontSee('x-model="output"', escape: false);

    $this->get('/en/json-formatter')
        ->assertOk()
        ->assertSee('x-model="output"', escape: false)
        ->assertDontSee('data-tool-preview', escape: false);
});

it('shows an image drop zone instead of a text area for an image input tool', function () {
    $this->get('/en/image-to-base64')
        ->assertOk()
        ->assertSee('accept="image/*"', escape: false)
        ->assertSee('Drop an image here or click to choose one')
        ->assertDontSee('x-model="input"', escape: false);
});

it('masks a secret text option as a password field', function () {
    $this->get('/en/encrypt-decrypt')
        ->assertOk()
        ->assertSee('type="password"', escape: false)
        ->assertSee('x-model="options.password"', escape: false);
});
