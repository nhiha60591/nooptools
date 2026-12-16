# SEO, performance & privacy

Tool pages are server-rendered, cached and light, so each one can rank on its own in every language.

## SEO

- One indexable page per tool per locale, server-rendered by Blade so content is in the first HTML response.
- Localized `<title>`, meta description, H1 and FAQ per tool, editable in the [admin panel](admin-panel.md); `SoftwareApplication`, `FAQPage` and `BreadcrumbList` JSON-LD.
- `hreflang` + canonical + per-locale sitemaps (see [i18n.md](i18n.md)); Open Graph image generated per tool and locale.
- Category hub pages and "related tools" links form the internal link structure.
- Redirects managed in the admin panel when a slug changes.
- `/robots.txt` is served by Laravel: open with a sitemap link in production, `Disallow: /` everywhere else. Auth and account pages send `noindex`.
- Favicon set, web app manifest and a shared 1200×630 Open Graph image live in `public/` (see [deployment.md](deployment.md#favicon-icons-and-social-image)).

## Performance budgets

| Metric | Budget |
| --- | --- |
| Largest Contentful Paint (mobile, 4G) | ≤ 2.0 s |
| Interaction to Next Paint | ≤ 200 ms |
| Cumulative Layout Shift | ≤ 0.05 |
| JavaScript per tool page (gzip) | ≤ 150 KB, tool code lazy-loaded |
| Server response (cached page) | ≤ 100 ms |

How: full-page response cache per locale (cleared on admin save), static assets on a CDN, each tool's JS loaded as its own Vite chunk, heavy processing in a Web Worker so typing never blocks. Filament assets load only under `/admin`.

## Privacy & security

- Browser tools never send input to the server; the page states this next to the input.
- Server tools (image, PDF) delete uploads within 1 hour, cap size at 20 MB, and are rate-limited per IP.
- Shareable links encode input in the URL fragment (`#`), which browsers never send to the server.
- Strict Content Security Policy; analytics are cookie-less and never capture tool input.
- Admin panel: role-based access, two-factor authentication required for admins (Fortify already supports 2FA and passkeys).
