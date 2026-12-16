<?php

namespace App\Http\Middleware;

use App\Support\Locales;
use Closure;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\App;
use Illuminate\Support\Facades\Cookie;
use Illuminate\Support\Facades\URL;
use Symfony\Component\HttpFoundation\Response;

/**
 * Applies the {locale} route prefix of the public site.
 */
class SetLocale
{
    public const COOKIE = 'locale';

    /**
     * Handle an incoming request.
     *
     * @param  Closure(Request): (Response)  $next
     */
    public function handle(Request $request, Closure $next): Response
    {
        $locale = (string) $request->route('locale');

        abort_unless(Locales::isSupported($locale), 404);

        App::setLocale($locale);
        URL::defaults(['locale' => $locale]);
        $request->route()?->forgetParameter('locale');

        Cookie::queue(self::COOKIE, $locale, 60 * 24 * 365);

        return $next($request);
    }
}
