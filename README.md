# WordPress SEO Agent Plugin — SEO Audit, AEO & GEO Optimization

A free, open-source **WordPress SEO plugin** that runs a structured **SEO audit**
inside wp-admin and turns findings into an owner-approved fix workflow:
**Run → scan + score report → Fix Now (backup first) → verify live → rollback if needed.**

Built by [ToolJet Hub](https://tooljethub.com) (200+ free calculators — not affiliated
with the ToolJet low-code platform) and proven on a real 200+ tool WordPress site.

If you are looking for a free website SEO audit inside WordPress, an on-page SEO checker, or an SEO technical audit checklist you can act on, this AI SEO tool approach scores the site first and only applies owner-approved fixes. It also covers GEO vs AEO readiness so the same audit prepares pages for AI answers, not only classic search.

## Why this plugin

Most SEO plugins score one page. This one audits the whole site across the surfaces
that decide modern visibility:

- **SEO audit** — technical SEO, on-page SEO, content quality
- **AEO optimization** (Answer Engine Optimization) — direct answers, FAQ structure, featured-snippet readiness
- **GEO optimization** (Generative Engine Optimization) — being cited by AI answers (ChatGPT, Gemini, Perplexity, Google AI Overviews)
- **AIO / SXO** — AI Overview readiness and search-experience quality
- **Schema markup** — JSON-LD structured data checks (WebApplication, FAQ, Article, Breadcrumb)
- **Internal linking** — orphan pages, hub-and-spoke links, anchor-text quality
- **Speed / Core Web Vitals signals**, legal & trust pages, social/OG tags
- **Agent-ready checks** — `llms.txt`, Markdown content negotiation, WebMCP, MCP server card
- **AI agent workflow** — an AI agent (Muse, ChatGPT, Gemini, Claude) can read the
  report over the REST API and propose fixes; the site owner approves every fix

## 13 score modules

`technical` · `on_page` · `aeo` · `geo` · `aio` · `sxo` · `schema` ·
`internal_links` · `content` · `speed` · `agent_ready` · `legal_trust` · `social`

Each module returns a score /100, a pass/warn/fail status, and concrete checks with
a human-readable fix for every failure. Details: [docs/score-modules.md](docs/score-modules.md).

## Safety first — backup, approval, rollback

- **Audit is read-only.** Scanning never changes your site.
- **Every fix takes a backup first**, then applies one small change, then verifies.
- **One writer at a time** on shared files — no parallel edits.
- **Rollback** restores the exact pre-fix state from the backup.
- **No API keys stored.** The plugin holds no keys in code or settings; any AI
  provider key lives server-side in your own configuration, never in this repo.

## Security model

- Every admin screen and REST route requires the `manage_options` capability.
- All forms use WordPress nonces; REST writes use the `X-WP-Nonce` (`wp_rest`) header.
- All input is sanitized (`sanitize_key`, `sanitize_text_field`, …), all output escaped.
- Database access uses prepared queries only.
- Full details: [docs/security.md](docs/security.md).

## Performance budget

No animation library ships in this plugin, and it enqueues nothing on
visitor-facing pages. Admin feedback, if any, is CSS-only micro-interactions
that respect `prefers-reduced-motion`. An SEO tool must not hurt the LCP/CLS
it reports on. Full rule: [docs/performance-budget.md](docs/performance-budget.md).

## Install

1. Copy `plugin/seo-aeo-geo-agent/` into `wp-content/plugins/`.
2. Activate **SEO AEO GEO Agent** in wp-admin → Plugins.
3. Open the plugin screen, press **Run scan**, read the 13-module report.
4. Fix issues one at a time with **Fix Now** (backup is automatic).

Full guide: [docs/install.md](docs/install.md). Requires WordPress 6.0+, PHP 7.4+.

## REST API (admin only)

Namespace `seo-aeo-geo-agent/v1`:

| Route | Method | Purpose |
|---|---|---|
| `/scan` | POST | Run the 13-module audit |
| `/report` | GET | Read the last scan report |
| `/fix` | POST | Backup, then apply one approved fix |
| `/rollback` | POST | Restore from a backup |

Every route has a `permission_callback` requiring `manage_options`.

## Agent skills included

- [`skills/wordpress-seo-audit/SKILL.md`](skills/wordpress-seo-audit/SKILL.md) — run and interpret the audit like a professional
- [`skills/plugin-safe-fix/SKILL.md`](skills/plugin-safe-fix/SKILL.md) — backup-first, one-writer, verify, rollback fix discipline

## Companion repository

The full skill/role library (SEO/AEO/GEO/AIO/SXO skills, article writing, internal
linking, verified free APIs) lives in the main repository:
[**seo-aeo-geo-agent-skills**](https://github.com/tooljethub/seo-aeo-geo-agent-skills) by ToolJet Hub.

## 36 tricks + agent team

All 36 owner-approved WordPress SEO tricks (Google 1–20, YouTube 21–36), keyword families, the agent + subagent team division, no-stop rule, professional testing and the final complete report (Search Console / Hostinger / Bing / WordPress errors, technical + on-page + off-page SEO + AEO + GEO): [docs/wordpress-36-tricks-agent-team-2026-12-20.md](docs/wordpress-36-tricks-agent-team-2026-12-20.md).

## Honest limits

- Scores are diagnostic, not a ranking guarantee. Indexing and ranking are Google's decision.
- Some modules start as placeholders that connect to a server-side scanner; the
  plugin never games its own score — an unconnected module says so.
- Free and MIT-licensed. No paid tier is required to use anything in this repo.

## Agent power routing

Plan before code, run only the role the task needs, verify before shipping:
see [docs/agent-power-routing.md](docs/agent-power-routing.md) for the phase
loop (Discuss → Plan → Execute → Verify → Ship), role table, full-power
option menu, review gate, selective skill rule and honest AI platform
compatibility (Muse, Claude Code, Antigravity, Gemini CLI, Cursor, Codex,
GitHub Copilot, Windsurf). Machine-readable summary: [llms.txt](llms.txt).

## All guides

- [Install](docs/install.md)
- [Score modules](docs/score-modules.md)
- [Security](docs/security.md)
- [Safe fixes](docs/safe-fixes.md)
- [Publish checklist](docs/publish-checklist.md)
- [Performance budget](docs/performance-budget.md)
- [Compatibility and growth](docs/compatibility-and-growth.md)
- [GSC long-tail regex strict rule](docs/gsc-long-tail-regex-strict-rule.md)
- [GSC filters and competitor-gap strict rule](docs/gsc-filters-competitor-gap-strict-rule.md)
- [WordPress 36 tricks and agent team](docs/wordpress-36-tricks-agent-team-2026-12-20.md)
- [Nonstop work, testing loop and user-language reporting](docs/nonstop-testing-loop-user-language-2026-12-20.md)
- [Agent power routing](docs/agent-power-routing.md)
- [Awesome Skills catalogue shortlist](docs/awesome-skills-catalogue.md)

## License

MIT © ToolJet Hub. See [LICENSE](LICENSE).

## For AI Agents

Read [AI-RULES.md](AI-RULES.md) and [AGENTS.md](AGENTS.md) first — small steps, testing, and final report rules for Muse and every AI.

## Works with Muse, Gemini, Claude & other AI tools

| AI tool | Suitable for | How to use |
|---|---|---|
| **Muse (Meta Muse)** | Full workflow: research, small steps, testing, final report | Point Muse to this repo / `AI-RULES.md`, then give one small task |
| **Google Gemini / Gemini CLI** | Research, drafting, code help, long-context review | Share the repo link or paste `SKILL.md` / `AI-RULES.md` |
| **Claude / Claude Code** | Agent skills, audits, writing, code changes | Copy a skill folder or reference `SKILL.md` in your prompt |
| **ChatGPT / Codex** | Planning, code, article and caption drafting | Give the repo URL + the exact file to follow |
| **Cursor / Windsurf / Muse** | Website & plugin development inside your editor | Open the cloned repo as workspace context |
| **Perplexity** | Source-backed research before you build | Ask it to summarise the repo, then verify live yourself |
| **Specialist tools** | WordPress, WooCommerce, Rank Math/Yoast alongside | Use this repo for the plan/checklist, the specialist tool for production |

No lock-in: these are plain Markdown skills, prompts and checklists — any AI that can read files or a URL can follow them. API keys, if a workflow needs one, stay in your own secure storage, never in this repo.

## 60-second quick start

1. Clone or download this repo.
2. Open `AI-RULES.md` first — small steps, verify live, test, then final report.
3. Give your AI one prompt: *"Read AI-RULES.md and README.md, do only step 1, show proof, then stop and report."*
4. Check the output yourself before publishing anything.

Keywords people search for: WordPress SEO plugin, WordPress SEO settings, Rank Math settings, Yoast SEO settings, SEO audit plugin, technical SEO audit, WordPress sitemap, robots.txt, canonical URL, permalink settings, noindex, schema markup, rich results test, internal linking, orphan pages, Core Web Vitals, AEO GEO WordPress, llms.txt, IndexNow, AI visibility, Google Search Console errors, Bing Webmaster Tools. Full set: [36 tricks, keywords & agent team](docs/wordpress-36-tricks-agent-team-2026-12-20.md).

If this saved you time, a ⭐ star helps other builders find it — earned only, never bought or faked. Issues and pull requests welcome.

Testing loop: [nonstop work, testing loop & user-language reporting](docs/nonstop-testing-loop-user-language-2026-12-20.md) — check/fix/check until complete, final report only when complete, owner updates in the user's language (Roman Urdu).

Live example: [ToolJet Hub — 200+ free calculators](https://tooljethub.com)
