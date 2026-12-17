<?php

namespace App\Http\Controllers;

use App\Support\LocalizedUrls;
use Illuminate\Support\Carbon;
use Illuminate\View\View;

/**
 * Company and legal pages. Each page body is a plain Blade view per locale,
 * at resources/views/site/pages/{page}/{locale}.blade.php.
 */
class PageController extends Controller
{
    /** @var list<string> Route names of the pages, in footer order. */
    public const PAGES = ['site.about', 'site.contact', 'site.privacy', 'site.terms'];

    /** Date the privacy policy and terms last changed. */
    private const LEGAL_UPDATED_AT = '2026-12-17';

    public function about(): View
    {
        return $this->page('about', __('About'), __('Who makes :app and why: free, fast browser tools that keep your data private.', ['app' => config('app.name')]));
    }

    public function contact(): View
    {
        return $this->page('contact', __('Contact'), __('Contact the :app team with questions, bug reports, translation fixes or tool ideas.', ['app' => config('app.name')]));
    }

    public function privacy(): View
    {
        return $this->page('privacy', __('Privacy Policy'), __('How :app handles your data: tools run in your browser, and we collect only what is needed to run and improve the site.', ['app' => config('app.name')]), self::LEGAL_UPDATED_AT);
    }

    public function terms(): View
    {
        return $this->page('terms', __('Terms of Use'), __('The terms for using :app and its free online tools.', ['app' => config('app.name')]), self::LEGAL_UPDATED_AT);
    }

    private function page(string $page, string $title, string $description, ?string $updatedAt = null): View
    {
        return view('site.page', [
            'title' => $title,
            'description' => $description,
            'updated' => $updatedAt === null ? null : Carbon::parse($updatedAt)->settings(['locale' => app()->getLocale()])->isoFormat('LL'),
            'contentView' => "site.pages.{$page}.".app()->getLocale(),
            'alternates' => LocalizedUrls::for("site.{$page}"),
            'contactEmail' => config('app.contact_email'),
        ]);
    }
}
