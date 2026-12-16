# Architecture & tech stack

Laravel renders each tool page on the server for SEO and speed, and the tool itself runs as a lazy-loaded JavaScript module in the browser. Only image and PDF tools touch the server. Editorial content and settings live in the database and are managed in a Filament admin panel.

## Request flow

```mermaid
flowchart LR
    A["Browser request<br/>/vi/json-formatter"] --> B["SetLocale middleware<br/>validates the locale"]
    B --> C["Tool controller<br/>cached per locale"]
    C --> D["Blade + Flux page<br/>SSR HTML, hreflang"]
    R["Tool registry (code)<br/>+ tool content (DB)"] -- reads --> C
    D -- loads --> M["Tool JS module<br/>lazy Vite chunk, input stays local"]
    M -. "image and PDF tools only" .-> S["Server tools (P3)<br/>upload → queue job, deleted after 1 h"]
    F["Filament admin /admin"] -- "edits content, clears cache" --> R
```

A request passes the locale check, the controller reads the tool's registry entry and its localized content, and the cached page loads only that tool's JS chunk. Saving a tool in the admin panel clears that tool's cached pages.

## Stack

| Layer | Choice | Status |
| --- | --- | --- |
| Backend | PHP 8.4, Laravel 13, Fortify (accounts, passkeys) | In repo |
| Public UI | Livewire 4, Flux UI 2, Tailwind CSS 4, Blade | In repo |
| Admin UI | Filament (version that supports Livewire 4 and Laravel 13) | To add, needs approval |
| Build | Vite (vite-plus) with one chunk per tool | In repo |
| Tests & quality | Pest 5, Larastan, Pint | In repo |
| Local dev | Laravel Herd | In repo |

## Tool registry: code vs. database

Each tool's technical definition stays in code; everything editors change lives in the database.

| Lives in code (`config/tools.php`) | Lives in the database (edited in Filament) |
| --- | --- |
| Slug, processing mode (`browser` / `server`), JS entry point | Localized name, description, how-to, FAQ, examples |
| Default category and icon | Status (`draft`, `live`, `hidden`), order, featured flag |
| Default options | SEO title / description overrides per locale |
| | Related tools |

A `tools:sync` Artisan command creates a database row for every tool in `config/tools.php`, so code and admin never drift. Routes, menus, the sitemap, search and "related tools" all read from the registry service, which merges both sources.

## Code layout

- `app/Tools/ToolRegistry.php` — merges `config/tools.php` with the `tools` table; cached.
- `app/Models/Tool.php`, `app/Models/Category.php` — editorial data, translatable JSON columns.
- `app/Http/Controllers/ToolController.php` — one controller renders any tool page.
- `app/Filament/` — admin panel provider, resources, widgets (see [admin-panel.md](admin-panel.md)).
- `resources/views/tools/{slug}.blade.php` — the tool's options and workspace inside the shared layout.
- `resources/js/tools/{slug}.js` — a pure `transform(input, options)` function plus UI wiring.
- `lang/{locale}.json` — UI strings (buttons, menus, errors).
- `app/Livewire/Tools/` — only for server tools (uploads, progress, results).

## Routing

| Path | Page |
| --- | --- |
| `/{locale}` | Home, all categories |
| `/{locale}/{category}` | Category hub (e.g. `/es/converters`) |
| `/{locale}/{tool}` | Tool page (e.g. `/ja/json-formatter`) |
| `/{locale}/dashboard` | Favorites and history for signed-in users |
| `/admin` | Filament admin panel (not localized by URL, no indexing) |
