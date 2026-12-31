<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Str;
use Illuminate\View\View;

/**
 * Landing page for paid ads that recommends the piano course in config/affiliates.php.
 * It is in English only, so it is left out of the sitemaps and has no other-language versions.
 */
class PianoCourseController extends Controller
{
    /**
     * ClickBank tracking parameter => query parameter of the ad's landing page URL.
     *
     * @see https://support.clickbank.com/en/articles/10535262
     *
     * @var array<string, string>
     */
    private const TRACKING = [
        'traffic_type' => 'utm_medium',
        'campaign' => 'utm_campaign',
        'adgroup' => 'utm_content',
        'aff_sub1' => 'utm_term',
        'extclid' => 'msclkid',
    ];

    public function __invoke(Request $request): View
    {
        $course = config('affiliates.pianoforall');

        return view('site.piano-course', [
            'course' => $course,
            'courseUrl' => $this->trackedUrl($course['url'], $request),
            'checkedAt' => Carbon::parse($course['checked_at'])->isoFormat('LL'),
            'alternates' => ['en' => route('site.piano-course', ['locale' => 'en'])],
        ]);
    }

    /**
     * The affiliate link with the ad's campaign details, so sales can be traced back to the ad.
     */
    private function trackedUrl(string $url, Request $request): string
    {
        $tracking = collect(self::TRACKING)
            ->map(fn (string $parameter): mixed => $request->query($parameter))
            ->filter(fn (mixed $value): bool => is_string($value))
            ->map(fn (string $value): string => Str::limit(trim(preg_replace('/[^\pL\pN _.-]+/u', '', $value) ?? ''), 100, ''))
            ->filter(fn (string $value): bool => $value !== '');

        return $tracking->isEmpty() ? $url : $url.'&'.http_build_query($tracking->all(), encoding_type: PHP_QUERY_RFC3986);
    }
}
