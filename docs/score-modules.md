# The 13 score modules

Every module returns `score` (/100), `status` (`pass` ≥80, `warn` ≥50, else
`fail`), and `checks[]` — each check has a `label`, a `pass` boolean, and a
human-readable `fix`. The overall score is the mean of the 13. Scanning is
read-only; fixes are separate, backup-first, owner-approved.

| # | Module | What it audits | Example checks |
|---|---|---|---|
| 1 | `technical` | Crawlability & foundations | Search engines allowed, pretty permalinks, HTTPS |
| 2 | `on_page` | Titles, meta, headings, keyword clarity | Site title/tagline set, one H1, meta description present |
| 3 | `aeo` | Answer Engine Optimization | Direct-answer paragraphs, FAQ structure, question headings |
| 4 | `geo` | Generative Engine Optimization | Citable facts, entity clarity, llms.txt, source-worthy structure |
| 5 | `aio` | AI Overview readiness | Concise summaries, structured lists/tables, freshness signals |
| 6 | `sxo` | Search Experience Optimization | Intent match, readability, above-the-fold answer, no layout traps |
| 7 | `schema` | Structured data (JSON-LD) | Valid WebApplication/FAQ/Article/Breadcrumb, no fake offers |
| 8 | `internal_links` | Internal linking graph | Orphan pages, hub-and-spoke links, descriptive anchors |
| 9 | `content` | Content depth & coverage | Published posts/pages, hub coverage, human-written quality |
| 10 | `speed` | Performance signals | Page weight, render-blocking assets, image discipline |
| 11 | `agent_ready` | AI-agent discoverability | llms.txt, Markdown negotiation, WebMCP, MCP server card |
| 12 | `legal_trust` | Trust & legal pages | Privacy, terms, disclaimer, cookie policy present |
| 13 | `social` | Social sharing | OG tags, Twitter cards, one consistent brand image/logo |

## Honesty rule

A module whose data source is not connected returns a clearly-labelled
placeholder (score 50, failing check explaining what to connect). The plugin
never inflates its own score: a measured fail is more useful than a fake pass.

## Reading a report like a professional

1. Fix `fail` modules before `warn`; technical before cosmetic.
2. One fix at a time: backup → fix → re-scan that module → verify live.
3. Treat score movement as a diagnostic, not a ranking promise.
