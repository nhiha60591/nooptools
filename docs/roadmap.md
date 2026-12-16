# Roadmap

The plan reaches a public launch at week 8 and the full 40 tools in 10 languages at week 24, assuming one full-stack developer plus part-time design and translation review. Weeks are counted from kickoff.

```mermaid
gantt
    title Public launch of 15 tools in 4 languages at week 8
    dateFormat  YYYY-MM-DD
    axisFormat  W%W
    section Phases
    0 · Foundation        :p0, 2027-01-04, 2w
    1 · MVP launch        :crit, p1, after p0, 6w
    2 · Growth            :p2, after p1, 8w
    3 · Scale             :p3, after p2, 8w
    section Gates
    Design approved       :milestone, after p0, 0d
    Public launch         :milestone, crit, after p1, 0d
    Growth review         :milestone, after p2, 0d
```

_The chart uses 2027-01-04 as a placeholder kickoff date; only the week offsets matter._

## Phases

| Phase | Weeks | Deliverables | Gate to pass |
| --- | --- | --- | --- |
| 0 · Foundation | 1–2 | Tool registry + `tools:sync`, locale routes, `SetLocale`, layout and design tokens, dark mode, Filament panel with roles and Tools/Categories/Locales resources, CI (Pint, Larastan, Pest, missing-translation check) | **Design approved:** tool page template and tokens signed off |
| 1 · MVP launch | 3–8 | 15 P1 tools; en, vi, es, ja; translation review queue in Filament; SEO (hreflang, sitemaps, JSON-LD, OG images); analytics; admin dashboard widgets | **Public launch:** Lighthouse ≥ 90 on sample pages, 95% approved translations per live locale |
| 2 · Growth | 9–16 | 10 P2 tools; fr, de, pt-BR, zh-CN; favorites and history; `Cmd + K` tool search; Feedback and Redirects resources | **Growth review:** traffic and feedback reviewed, phase 3 backlog chosen |
| 3 · Scale | 17–24 | Server image + PDF tools with Server jobs resource; ko, ar (RTL); 15 more tools (3 P3 + 12 backlog) for 40 total; saved presets, share links | — |

Each phase ends at a gate; the next phase starts only when the gate's criteria are met.
