# Design

Every public tool uses the same page template, built from Flux UI components and Tailwind tokens, so users learn the layout once and new tools need no design work. The admin panel uses Filament's own design, themed with the same accent color and logo.

## Principles

- **Tool first.** The input box is visible above the fold on a 375 px phone; marketing text sits below the tool.
- **Instant feedback.** Output updates as you type (debounced 150 ms); errors point to the line and column.
- **Calm and neutral.** One accent color, generous whitespace, monospace for code, no pop-ups or interstitial ads.
- **Consistent actions.** Copy, download, clear, swap input/output and share link sit in the same place on every tool.
- **Keyboard friendly.** `Ctrl/Cmd + Enter` runs, `Ctrl/Cmd + K` opens tool search, `Ctrl/Cmd + Shift + C` copies output.

## Tool page template (top to bottom)

```text
┌──────────────────────────────────────────────────────────────┐
│ Logo   [ Search tools  ⌘K ]   Categories ▾   🌐 EN ▾  ◐  Sign in │
├──────────────────────────────────────────────────────────────┤
│ Home › Formatters › JSON formatter                           │
│ JSON Formatter                                               │
│ Format, validate and beautify JSON in your browser.          │
├──────────────────────────────────────────────────────────────┤
│ Indent [2 ▾]  Sort keys [○]  Output [Pretty ▾]               │
├─────────────────────────────┬────────────────────────────────┤
│ Input                       │ Output                         │
│ 1 {"name":"tools"}          │ 1 {                            │
│                             │ 2   "name": "tools"            │
│                             │ 3 }                            │
├─────────────────────────────┴────────────────────────────────┤
│ [Copy] [Download] [Clear] [Swap] [Share]                     │
├──────────────────────────────────────────────────────────────┤
│ How to use · Examples · FAQ                                  │
│ Related tools  [card] [card] [card] [card] [card] [card]     │
├──────────────────────────────────────────────────────────────┤
│ Footer: categories · languages · privacy note                │
└──────────────────────────────────────────────────────────────┘
```

1. Header: logo, tool search (`Cmd + K`), category menu, language switcher, theme toggle, sign-in.
2. Breadcrumb and H1 with the localized tool name and a one-line description.
3. Options bar: per-tool settings (indent size, sort keys, output format) as Flux selects and switches.
4. Workspace: input and output panes side by side on desktop (≥ 1024 px), stacked on mobile, each with line numbers.
5. Action bar: Copy, Download, Clear, Swap, Share.
6. Content: how to use, examples, FAQ (localized, edited in Filament; this is the SEO text).
7. Related tools: 6 cards from the same category.
8. Footer: categories, languages, privacy note ("your data never leaves your browser").

## Design system

| Element | Choice |
| --- | --- |
| Components | Flux UI 2 (buttons, inputs, selects, modals, tabs, command palette) |
| Code editor | CodeMirror 6 with syntax highlighting per format (needs approval) |
| Typography | Inter for UI, JetBrains Mono for code; Noto Sans JP / Noto Sans Arabic per locale |
| Color | Neutral zinc scale + one accent; tokens defined once in `resources/css/app.css` via Tailwind 4 `@theme` |
| Theme | Light, dark and system, stored per visitor |
| Icons | Lucide via Flux, one icon per category |
| Spacing | 4 px grid; content max width 1280 px |
| Admin | Filament panel with the same accent color, logo and dark mode |

## Accessibility

Target WCAG 2.2 AA: 4.5:1 text contrast in both themes, visible focus rings, labelled inputs, `aria-live` on output and error messages, full keyboard operation.

## Design deliverables

- [ ] Figma file: tokens, components, tool page template (desktop + mobile, light + dark)
- [ ] Home page and category page mock-ups
- [ ] RTL version of the tool page template
- [ ] Brand: name (NoopTools, done), logo, favicon, social share image template
- [ ] Filament theme: accent color, logo, favicon
