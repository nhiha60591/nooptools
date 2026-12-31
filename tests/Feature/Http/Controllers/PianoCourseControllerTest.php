<?php

/**
 * @return list<string> Addresses of the page's affiliate buttons.
 */
function courseLinks(string $html): array
{
    preg_match_all('/<a\s[^>]*href="([^"]*clickbank[^"]*)"[^>]*>/', $html, $matches);

    return array_map(html_entity_decode(...), $matches[1]);
}

it('labels the page as an advertisement above the first affiliate link', function () {
    $html = $this->get('/en/learn-piano')->assertOk()->getContent();

    expect(strpos($html, 'Advertisement.'))->toBeInt()->toBeLessThan(strpos($html, 'clickbank'));
});

it('links to the course in the same tab, marked as sponsored', function () {
    $html = $this->get('/en/learn-piano')->getContent();

    expect(courseLinks($html))->toHaveCount(3)
        ->and(array_unique(courseLinks($html)))->toBe([config('affiliates.pianoforall.url')])
        ->and(preg_match_all('/<a\s[^>]*clickbank[^>]*rel="sponsored noopener"/', $html))->toBe(3)
        ->and(preg_match('/<a\s[^>]*clickbank[^>]*target=/', $html))->toBe(0);
});

it('shows the offer from the config', function () {
    config(['affiliates.pianoforall.price' => '$59', 'affiliates.pianoforall.refund_days' => 30, 'affiliates.pianoforall.checked_at' => '2027-02-03']);

    $this->get('/en/learn-piano')
        ->assertSee('$59 once, with a 30-day refund. Checked on February 3, 2027.');
});

it('passes the ad campaign and click on to ClickBank', function () {
    $query = http_build_query(['utm_source' => 'bing', 'utm_medium' => 'cpc', 'utm_campaign' => 'piano-us', 'utm_content' => 'beginners', 'utm_term' => 'learn piano online', 'msclkid' => 'abc123']);

    $links = courseLinks($this->get("/en/learn-piano?{$query}")->getContent());

    expect($links)->toHaveCount(3)
        ->and(array_unique($links))->toBe([config('affiliates.pianoforall.url').'&traffic_type=cpc&campaign=piano-us&adgroup=beginners&aff_sub1=learn%20piano%20online&extclid=abc123']);
});

it('keeps unexpected query values out of the affiliate link', function (string $query, string $expected) {
    $links = courseLinks($this->get("/en/learn-piano?{$query}")->assertOk()->getContent());

    expect($links[0])->toBe(config('affiliates.pianoforall.url').$expected);
})->with([
    'an extra parameter' => ['utm_campaign=x%26affiliate%3Dother', '&campaign=xaffiliateother'],
    'an array' => ['utm_campaign[]=x', ''],
    'only symbols' => ['msclkid=%22%3E%3C', ''],
    'invalid UTF-8' => ['msclkid=%FF', ''],
    'a long value' => ['msclkid='.str_repeat('a', 150), '&extclid='.str_repeat('a', 100)],
]);

it('exists in English only', function () {
    $this->get('/vi/learn-piano')->assertNotFound();
    $this->get('/en/learn-piano')
        ->assertSee('<link rel="canonical" href="'.url('/en/learn-piano').'" />', escape: false)
        ->assertDontSee('hreflang="vi" href="'.url('/vi/learn-piano'), escape: false);
});

it('loads the sample lesson from Vimeo only after a click', function () {
    $html = $this->get('/en/learn-piano')->getContent();

    expect(preg_replace('/<template x-if="playing">.*?<\/template>/s', '', $html, count: $templates))->not->toContain('vimeo.com')
        ->and($templates)->toBe(1);
});
