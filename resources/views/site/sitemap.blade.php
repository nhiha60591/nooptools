{!! '<'.'?xml version="1.0" encoding="UTF-8"?'.'>' !!}
<urlset xmlns="http://www.sitemaps.org/schemas/sitemap/0.9" xmlns:xhtml="http://www.w3.org/1999/xhtml">
@foreach ($pages as $urls)
@foreach ($urls as $locale => $url)
    <url>
        <loc>{{ $url }}</loc>
@foreach ($urls as $alternateLocale => $alternateUrl)
        <xhtml:link rel="alternate" hreflang="{{ config("app.supported_locales.{$alternateLocale}.hreflang") }}" href="{{ $alternateUrl }}" />
@endforeach
        <xhtml:link rel="alternate" hreflang="x-default" href="{{ reset($urls) }}" />
    </url>
@endforeach
@endforeach
</urlset>
