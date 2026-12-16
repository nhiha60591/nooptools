# NoopTools (nooptools.com) — Project Plan

_As of 2026-12-01_

We will build one fast, multilingual website that hosts 40+ developer and everyday tools (formatters, converters, beautifiers, encoders, generators), launching an MVP of 15 tools in English plus 3 languages. Content, translations and tool settings are managed in a Filament admin panel.

## Plan documents

| # | Document | What it covers |
| --- | --- | --- |
| 1 | [Overview & goals](README.md#overview--goals) | Audience, objectives |
| 2 | [Tool catalog](tool-catalog.md) | Categories, tools, priorities |
| 3 | [Architecture & tech stack](architecture.md) | Request flow, registry, code layout, routing |
| 4 | [Multi-language (i18n)](i18n.md) | Locales, URLs, translation workflow, RTL |
| 5 | [Design](design.md) | Principles, page template, design system, accessibility |
| 6 | [Admin panel (Filament)](admin-panel.md) | Resources, translations, dashboards, access |
| 7 | [SEO, performance & privacy](seo-performance-privacy.md) | SEO, budgets, data handling |
| 8 | [Roadmap](roadmap.md) | Phases, gates, deliverables |
| 9 | [Testing, risks & metrics](testing-risks-metrics.md) | Test levels, risks, success metrics, open questions |
| 10 | [Deployment](deployment.md) | VPS setup, Nginx, zero-downtime deploys, rollback, SEO launch checklist |

## Overview & goals

The app lives in this repository: a Laravel 13 + Livewire 4 + Flux UI 2 + Tailwind CSS 4 starter kit with Fortify auth and Pest 5 tests. There is no tool code yet.

### Audience

- Developers who need to format, validate or convert data quickly (JSON, SQL, Base64, timestamps).
- Non-developers who need simple converters (units, colors, case, images).
- Search visitors in many countries, landing directly on a single tool page.
- Admins and editors who manage tool content, translations and SEO in the Filament panel.

### Objectives

1. Every tool works instantly, with no sign-up, and processes data in the browser by default.
2. Every tool page is available in all supported languages, with its own localized, indexable URL.
3. Adding a new tool takes under 1 day: one registry entry, one component, translations, tests.
4. One consistent design: same page template, shortcuts and copy/download actions on every tool.
5. Optional account (already supported by Fortify) for favorites, history and saved presets.
6. Non-developers can edit tool text, translations, SEO fields and visibility in the admin panel without a deploy.
