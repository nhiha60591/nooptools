# Admin panel (Filament)

The admin panel is built with Filament at `/admin`. It lets admins and editors manage tools, categories, translations, SEO and users without a deploy, while each tool's processing code stays in the repository.

## Setup

- Install Filament (the version that supports Laravel 13 and Livewire 4; confirm with `composer show filament/filament` after install). Needs dependency approval.
- One panel, `AdminPanelProvider`, at path `/admin`, using the existing Fortify `users` table and `web` guard.
- `User` implements `Filament\Models\Contracts\FilamentUser`; `canAccessPanel()` allows only users with the `admin` or `editor` role.
- The panel is excluded from the public sitemap, sends `noindex`, and is rate-limited at login.
- Panel UI language follows the admin user's `locale`; content locales are switched per form (locale tabs).

## Roles

| Role | Can do |
| --- | --- |
| Admin | Everything: users, roles, locales, settings, all content |
| Editor | Tools, categories, translations, SEO fields; no users or settings |
| Translator | Edit and approve translations for assigned locales only |

Roles are a `role` enum column on `users` (`Admin`, `Editor`, `Translator`, `User`) enforced by Laravel policies, which Filament uses automatically.

## Resources

| Resource | Model | Key fields and actions |
| --- | --- | --- |
| Tools | `Tool` | Slug (read-only, from code), category, status, order, featured, related tools; locale tabs for name, description, how-to, FAQ (repeater), examples; SEO title and description per locale; "Preview" action opens `/{locale}/{slug}` |
| Categories | `Category` | Slug, icon, order; localized name and description |
| Translations | `Translation` review queue | Filter by locale and "needs review"; approve, edit, or re-run machine translation in bulk |
| Locales | `Locale` | Code, name, direction (LTR/RTL), status (`hidden`, `live`); coverage % shown per locale |
| Users | `User` | Name, email, role, locale, created; impersonate is not allowed |
| Feedback | `Feedback` | Bug reports and tool requests from the public "Report a problem" form; status, assignee |
| Server jobs (P3) | `ToolJob` | Image/PDF jobs: tool, size, status, duration; files auto-deleted after 1 hour |
| Redirects | `Redirect` | Old path, new path, status code, hit count |

## Dashboard widgets

- Stats: live tools, live locales, translation coverage, open feedback.
- Chart: tool page views per day (from first-party, cookie-less analytics events), last 30 days.
- Table: top 10 tools by views and top 10 searches with no matching tool (ideas for new tools).
- Table: translations waiting for review per locale.

## Behavior on save

- Saving a tool or category clears that item's cached pages for every locale and regenerates the sitemap.
- Changing a locale to `live` is blocked when its approved coverage is below 95%.
- A tool's status can be `live` only when English content and at least one FAQ entry exist.

## Code layout

- `app/Providers/Filament/AdminPanelProvider.php`
- `app/Filament/Resources/{ToolResource,CategoryResource,LocaleResource,UserResource,FeedbackResource,RedirectResource}/`
- `app/Filament/Pages/TranslationReview.php`
- `app/Filament/Widgets/` — stats, views chart, top tools, review queue
- `app/Policies/` — one policy per model, used by both Filament and the public site

## Tests

- Pest feature tests per resource with Filament's Livewire testing helpers: list, create, edit, validation, and authorization per role.
- A test that a `User` without an admin, editor or translator role gets 403 on `/admin`.
- A test that saving a tool clears its cached page.
