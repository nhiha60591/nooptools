# Tool catalog

The catalog groups tools into 7 categories. The MVP ships the 15 tools marked P1, chosen for search demand and low build cost.

| Category | Tool | Priority | Runs in |
| --- | --- | --- | --- |
| Formatters & beautifiers | JSON formatter / validator | P1 | Browser |
| Formatters & beautifiers | XML formatter | P1 | Browser |
| Formatters & beautifiers | SQL formatter | P1 | Browser |
| Formatters & beautifiers | HTML / CSS / JS beautifier | P1 | Browser |
| Formatters & beautifiers | YAML formatter | P2 | Browser |
| Minifiers | JSON / CSS / JS / HTML minifier | P2 | Browser |
| Converters | JSON ↔ YAML ↔ XML ↔ CSV | P1 | Browser |
| Converters | Markdown ↔ HTML | P1 | Browser |
| Converters | Unix timestamp ↔ date | P1 | Browser |
| Converters | Color converter (HEX, RGB, HSL, OKLCH) | P1 | Browser |
| Converters | Case converter (camel, snake, kebab, title) | P1 | Browser |
| Converters | Number base (bin, oct, dec, hex) | P2 | Browser |
| Converters | Unit converter (length, weight, temperature) | P2 | Browser |
| Converters | Image format (PNG, JPG, WebP, AVIF) | P3 | Server |
| Encoders & decoders | Base64 encode / decode | P1 | Browser |
| Encoders & decoders | URL encode / decode | P1 | Browser |
| Encoders & decoders | HTML entities | P2 | Browser |
| Encoders & decoders | JWT decoder | P1 | Browser |
| Generators | UUID / ULID generator | P1 | Browser |
| Generators | Hash generator (MD5, SHA-1, SHA-256) | P1 | Browser |
| Generators | Password generator | P2 | Browser |
| Generators | Lorem ipsum | P2 | Browser |
| Generators | QR code generator | P2 | Browser |
| Text & diff | Text diff checker | P2 | Browser |
| Text & diff | Word / character counter | P1 | Browser |
| Text & diff | Regex tester | P2 | Browser |
| Utilities | Cron expression explainer | P3 | Browser |
| Utilities | PDF merge / compress | P3 | Server |

- **P1** = MVP (15 tools), **P2** = phase 2 (10 tools), **P3** = phase 3 (3 tools). Phase 3 also adds 12 tools from a backlog chosen by phase 2 search data, for 40 in total.
- Server tools are limited to work that browsers cannot do well (heavy image and PDF processing).
- Admins can change a tool's status, category, order and "featured" flag in the [admin panel](admin-panel.md) without a deploy.
