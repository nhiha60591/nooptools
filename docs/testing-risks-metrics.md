# Testing, risks & success metrics

Each tool ships with tests at three levels, and launch success is measured by traffic, speed and translation coverage.

## Testing

- **Pest feature tests** (PHP): every tool route returns 200 in every live locale, has `hreflang` tags, and the registry has no duplicate slugs.
- **Pest Filament tests**: each admin resource lists, creates, edits and validates; each role sees only what it may (see [admin-panel.md](admin-panel.md)).
- **Pest unit tests**: server-side processors (image, PDF) and the registry merge of code and database.
- **JS unit tests** (Vitest, needs approval): each tool's pure `transform(input, options)` function, with fixture files for valid, invalid and large input (1 MB).
- **Browser smoke tests** (Pest browser plugin): type input, see output, copy works, on desktop and mobile widths.
- **Quality gates in CI**: Pint, Larastan, missing-translation check, Lighthouse score ≥ 90 on 5 sample pages.

## Risks

| Risk | Impact | Mitigation |
| --- | --- | --- |
| Machine translation reads poorly | Lower trust and ranking in non-English markets | Native review in Filament before a locale goes live; 95% coverage gate |
| Large inputs freeze the browser | Bad experience on the most-used tools | Web Workers, 5 MB soft limit with a warning |
| Thin, duplicate content across 40 tools × 10 locales | Pages not indexed | Unique examples and FAQ per tool; canonical + hreflang |
| Server tools abused for storage or load | Cost and downtime | Size caps, rate limits, 1-hour deletion, queue workers |
| New JS libraries per tool bloat bundles | Slow pages | Per-tool chunks; 150 KB budget enforced in CI |
| Admin edits break a live page | Wrong or empty content in production | Save-time validation, "Preview" action, status rules (English + FAQ required for `live`) |
| Filament / plugin version lag behind Laravel 13 and Livewire 4 | Blocked upgrades | Use only plugins with a release for the installed Filament version; keep plugin count low |

## Success metrics (6 months after launch)

| Metric | Target |
| --- | --- |
| Live tools | 40 |
| Live locales | 10 |
| Monthly visits | 100,000 |
| Share of traffic from non-English locales | ≥ 40% |
| Tool pages passing Core Web Vitals | 100% |
| Time to add a new tool | ≤ 1 day |
| Time for an editor to publish a content or translation fix | ≤ 5 minutes, no deploy |

## Open questions

- [ ] Confirm the launch languages (assumed en, vi, es, ja).
- [ ] Monetization: none, donations, or non-intrusive ads?
- [x] Product name and domain: **NoopTools**, at nooptools.com (decided 2026-12-16).
- [ ] Approve new dependencies: Filament, `spatie/laravel-translatable` + a Filament translatable plugin, CodeMirror 6, Vitest, and per-tool libraries (e.g. `sql-formatter`, `js-yaml`).
