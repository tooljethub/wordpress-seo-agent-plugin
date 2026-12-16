# SEO AEO GEO Agent — WordPress Plugin (skeleton v0.1.0)

Free plugin: **Run scan → report → Fix Now per issue → backup first → verify → rollback.**

## Modules (score /100 each)
Technical, On-page, AEO, GEO, AIO, SXO, Schema, Internal Links,
Content/Blog, Speed/CWV, Agent-ready (llms.txt, Markdown, WebMCP, MCP card),
Legal/Trust, Social. Overall weighted score in dashboard.

## Security
- Every admin/REST action requires `manage_options` capability.
- State changes require WordPress nonces (`check_admin_referer`, `X-WP-Nonce`).
- REST `permission_callback` is never public for writes.
- Inputs sanitized, outputs escaped, prepared queries only.
- **No API keys stored in this plugin.** AI/data keys stay in the server
  brain or the user's own secure connector.

## Status
Skeleton: real read-only checks for technical, on-page, content and
legal/trust; other modules are honest placeholders (score 50, labelled)
until their data source connects. Fixes are placeholders that create a
backup first and require owner approval — nothing auto-changes your site.

## Install (test site first)
Copy `seo-aeo-geo-agent/` into `wp-content/plugins/`, activate,
open **SEO Agent** in wp-admin, press **Run scan**.

Part of https://github.com/tooljethub/seo-aeo-geo-agent-skills — MIT.
