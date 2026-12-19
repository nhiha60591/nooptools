<?php

namespace App\Http\Controllers;

use App\Http\Middleware\SetLocale;
use App\Support\Locales;
use App\Support\LocalizedUrls;
use App\Tools\ToolRegistry;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\View\View;

class SiteController extends Controller
{
    public function __construct(private ToolRegistry $registry) {}

    /**
     * Send visitors of "/" to their remembered or preferred locale.
     */
    public function redirectToLocale(Request $request): RedirectResponse
    {
        $supported = Locales::codes();
        $remembered = $request->cookie(SetLocale::COOKIE);

        $locale = is_string($remembered) && Locales::isSupported($remembered)
            ? $remembered
            : Locales::fromIdentifier((string) $request->getPreferredLanguage($supported));

        return redirect()->route('site.home', ['locale' => $locale ?? $supported[0]]);
    }

    public function index(): View
    {
        return view('site.home', [
            'categories' => $this->registry->categories(),
            'registry' => $this->registry,
            'alternates' => LocalizedUrls::for('site.home'),
        ]);
    }

    public function category(string $category): View
    {
        $toolCategory = $this->registry->findCategory($category);

        abort_if($toolCategory === null, 404);

        return view('site.category', [
            'category' => $toolCategory,
            'tools' => $this->registry->inCategory($category),
            'alternates' => LocalizedUrls::for('site.category', ['category' => $category]),
        ]);
    }

    /**
     * Crawler rules: open in production with a sitemap link, closed everywhere else
     * so staging and preview environments never get indexed.
     */
    public function robots(): Response
    {
        $lines = app()->isProduction()
            ? ['User-agent: *', 'Disallow: /dashboard', 'Disallow: /settings', '', 'Sitemap: '.route('sitemap')]
            : ['User-agent: *', 'Disallow: /'];

        return response(implode("\n", $lines)."\n")
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    /**
     * Plain-text site summary for AI assistants (llmstxt.org): what the site is,
     * then every category and tool with its English page.
     */
    public function llms(): Response
    {
        $locale = Locales::codes()[0];
        $name = config('app.name');

        $lines = [
            "# {$name}",
            '',
            "> {$name} (also written ".implode(', ', config('app.alternate_names')).') is a free collection of online tools that run entirely in the browser: text, code, encoding, conversion, generator and calculator utilities. No sign-up, no limits, and the data you enter never leaves your device. It is an independent project, not affiliated with nopTools or nopCommerce.',
            '',
            '- Home: '.route('site.home', ['locale' => $locale]),
            '- About: '.route('site.about', ['locale' => $locale]),
            '- Languages: '.count(Locales::codes()).' (replace /'.$locale.'/ in any URL with another language code)',
        ];

        foreach ($this->registry->categories() as $category) {
            $lines[] = '';
            $lines[] = '## '.__("tool-categories.{$category->slug}.name", [], $locale);
            $lines[] = '';

            foreach ($this->registry->inCategory($category->slug) as $tool) {
                $lines[] = sprintf(
                    '- [%s](%s): %s',
                    __("tools.{$tool->slug}.name", [], $locale),
                    route('tools.show', ['locale' => $locale, 'tool' => $tool->slug]),
                    __("tools.{$tool->slug}.description", [], $locale),
                );
            }
        }

        return response(implode("\n", $lines)."\n")
            ->header('Content-Type', 'text/plain; charset=UTF-8');
    }

    /**
     * Sitemap index pointing to one sitemap per locale.
     */
    public function sitemap(): Response
    {
        return response()
            ->view('site.sitemap-index', ['sitemaps' => LocalizedUrls::for('sitemap.locale')])
            ->header('Content-Type', 'application/xml');
    }

    /**
     * Sitemap of every public page in one locale, with hreflang alternates for the other locales.
     */
    public function localeSitemap(string $locale): Response
    {
        $pages = collect([LocalizedUrls::for('site.home')])
            ->merge($this->registry->categories()->keys()->map(
                fn (string $slug): array => LocalizedUrls::for('site.category', ['category' => $slug]),
            ))
            ->merge($this->registry->tools()->keys()->map(
                fn (string $slug): array => LocalizedUrls::for('tools.show', ['tool' => $slug]),
            ))
            ->merge(array_map(
                fn (string $routeName): array => LocalizedUrls::for($routeName),
                PageController::PAGES,
            ));

        return response()
            ->view('site.sitemap', ['locale' => $locale, 'pages' => $pages])
            ->header('Content-Type', 'application/xml');
    }
}
