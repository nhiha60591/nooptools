<?php

use Illuminate\Support\Collection;

describe('redirectToLocale', function () {
    it('redirects to the browser preferred locale', function () {
        $this->get('/', ['Accept-Language' => 'vi-VN,vi;q=0.9,en;q=0.8'])
            ->assertRedirect('/vi');
    });

    it('prefers the remembered locale over the browser preference', function () {
        $this->withCookie('locale', 'es')
            ->get('/', ['Accept-Language' => 'ja'])
            ->assertRedirect('/es');
    });

    it('redirects to a supported regional locale', function () {
        config(['app.supported_locales.zh-cn' => config('locales.catalog.zh-cn')]);

        $this->get('/', ['Accept-Language' => 'zh-CN,zh;q=0.9'])
            ->assertRedirect('/zh-cn');
    });

    it('falls back to the first supported locale when nothing matches', function () {
        $this->get('/', ['Accept-Language' => 'zu-ZA'])
            ->assertRedirect('/en');
    });
});

describe('index', function () {
    it('lists every tool on the home page', function () {
        $response = $this->get('/en');

        $response->assertOk();

        foreach (array_keys(config('tools.tools')) as $slug) {
            $response->assertSee(url("/en/{$slug}"));
        }
    });
});

describe('category', function () {
    it('lists only the tools in that category', function () {
        /* Every page links to every tool through the search palette, so check the listed tools, not the HTML. */
        $this->get('/en/encoders')
            ->assertOk()
            ->assertSee(url('/en/base64'))
            ->assertViewHas('tools', fn (Collection $tools): bool => $tools->keys()->all() === ['base64', 'image-to-base64', 'base64-to-image', 'binary-to-text', 'encrypt-decrypt', 'url-encoder', 'jwt-decoder', 'json-multiline-string', 'html-entities']);
    });

    it('groups the unit converters in their own category', function () {
        $this->get('/en/units')
            ->assertOk()
            ->assertViewHas('tools', fn (Collection $tools): bool => $tools->keys()->all() === ['rem-to-px', 'timestamp-converter', 'inches-to-pixels', 'length-converter', 'weight-converter', 'volume-converter', 'area-converter', 'time-converter', 'temperature-converter', 'speed-converter', 'data-storage-converter', 'currency-converter', 'time-zone-converter']);
    });

    it('groups the finance calculators in their own category', function () {
        $this->get('/en/finance')
            ->assertOk()
            ->assertSee('Finance calculators')
            ->assertViewHas('tools', fn (Collection $tools): bool => $tools->keys()->all() === ['loan-calculator', 'mortgage-calculator', 'compound-interest-calculator', 'savings-goal-calculator', 'roi-calculator', 'vat-calculator', 'vietnam-salary-calculator']);
    });

    it('groups the image tools in their own category', function () {
        $this->get('/en/images')
            ->assertOk()
            ->assertViewHas('tools', fn (Collection $tools): bool => $tools->keys()->all() === ['background-remover', 'image-compressor', 'image-resizer', 'image-converter', 'image-rotator', 'image-cropper', 'favicon-generator']);
    });

    it('groups the music tools in their own category', function () {
        $this->get('/en/music')
            ->assertOk()
            ->assertSee('Music tools')
            ->assertViewHas('tools', fn (Collection $tools): bool => $tools->keys()->all() === ['virtual-piano', 'piano-chord-finder', 'piano-scale-finder', 'piano-note-trainer', 'metronome']);
    });

    it('groups the everyday tools in their own category', function () {
        $this->get('/en/everyday')
            ->assertOk()
            ->assertSee('Everyday tools')
            ->assertViewHas('tools', fn (Collection $tools): bool => $tools->keys()->all() === ['percentage-calculator', 'age-calculator', 'bmi-calculator', 'tip-calculator', 'gpa-calculator', 'online-timer']);
    });

    it('returns 404 for an unknown category', function () {
        $this->get('/en/not-a-category')->assertNotFound();
    });
});

describe('sitemap', function () {
    it('serves a sitemap index pointing to one sitemap per locale', function () {
        $response = $this->get('/sitemap.xml');

        $response->assertOk()
            ->assertHeader('Content-Type', 'application/xml')
            ->assertSee('<sitemapindex xmlns="http://www.sitemaps.org/schemas/sitemap/0.9">', escape: false);

        foreach (array_keys(config('app.supported_locales')) as $locale) {
            $response->assertSee('<loc>'.url("/sitemaps/{$locale}.xml").'</loc>', escape: false);
        }
    });

    it('lists every tool of one locale in its sitemap, with alternates for the others', function () {
        $response = $this->get('/sitemaps/vi.xml');

        $response->assertOk()->assertHeader('Content-Type', 'application/xml');

        foreach (array_keys(config('tools.tools')) as $slug) {
            $response->assertSee('<loc>'.url("/vi/{$slug}").'</loc>', escape: false)
                ->assertDontSee('<loc>'.url("/en/{$slug}").'</loc>', escape: false)
                ->assertSee('hreflang="en" href="'.url("/en/{$slug}").'"', escape: false);
        }
    });

    it('returns not found for an unsupported locale sitemap', function () {
        $this->get('/sitemaps/zu.xml')->assertNotFound();
    });
});

describe('robots', function () {
    it('allows crawling and points to the sitemap in production', function () {
        app()->detectEnvironment(fn (): string => 'production');

        $response = $this->get('/robots.txt');

        $response->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('Disallow: /dashboard')
            ->assertSee('Sitemap: '.url('/sitemap.xml'))
            ->assertDontSee("Disallow: /\n", escape: false);
    });

    it('blocks all crawling outside production', function () {
        $response = $this->get('/robots.txt');

        $response->assertOk()
            ->assertSee("Disallow: /\n", escape: false)
            ->assertDontSee('Sitemap:');
    });
});

describe('llms', function () {
    it('describes the brand and lists every tool with its English page', function () {
        $response = $this->get('/llms.txt');

        $response->assertOk()
            ->assertHeader('Content-Type', 'text/plain; charset=UTF-8')
            ->assertSee('# NoopTools')
            ->assertSee('also written Noop Tools')
            ->assertSee('not affiliated with nopTools');

        foreach (array_keys(config('tools.tools')) as $slug) {
            $response->assertSee('('.url("/en/{$slug}").')', escape: false);
        }
    });
});

describe('brand identity', function () {
    it('leads the home page title with the brand and declares its alternate names and profiles', function () {
        config(['app.profiles' => ['https://github.com/nooptools']]);

        $this->get('/en')
            ->assertOk()
            ->assertSee('<title>NoopTools - Free online tools for everyone</title>', escape: false)
            ->assertSee('"alternateName":["Noop Tools","NoopTools.com"]', escape: false)
            ->assertSee('"sameAs":["https://github.com/nooptools"]', escape: false)
            ->assertSee('"@id":"'.url('/#organization').'"', escape: false);
    });

    it('leaves sameAs out when no profiles are configured', function () {
        config(['app.profiles' => []]);

        $this->get('/en')->assertOk()->assertDontSee('"sameAs"', escape: false);
    });
});

describe('meta tags', function () {
    it('shares a social preview image and the locale on public pages', function () {
        $response = $this->get('/ja');

        $response->assertOk()
            ->assertSee('<meta property="og:image" content="'.asset('og-image.png').'" />', escape: false)
            ->assertSee('<meta name="twitter:card" content="summary_large_image" />', escape: false)
            ->assertSee('<meta property="og:locale" content="ja_JP" />', escape: false)
            ->assertSee('<meta property="og:locale:alternate" content="en_US" />', escape: false)
            ->assertSee('<link rel="manifest" href="/site.webmanifest">', escape: false)
            ->assertDontSee('noindex');
    });

    it('keeps auth pages out of search results', function () {
        $this->get('/login')
            ->assertOk()
            ->assertSee('<meta name="robots" content="noindex, nofollow" />', escape: false);
    });
});
