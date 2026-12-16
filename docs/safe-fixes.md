# Safe fixes (plugin v0.2.0)

Real fixes, allowlist only. Flow: **preview (dry run) -> dated backup of
before-values -> owner confirmation -> apply -> verify by re-reading ->
rollback**. No arbitrary option writes, no API keys stored.

| Fix id | What it does | Safety |
|---|---|---|
| `enable_search_visibility` | `blog_public` 0 -> 1 | Only when currently discouraged |
| `set_pretty_permalinks` | plain -> `/%postname%/` + flush | Only when currently plain/empty |
| `set_tagline` | empty/default tagline -> owner value | Sanitized, max 160 chars |
| `create_legal_page_drafts` | missing legal pages created | **Draft only, never publishes** placeholder legal text |
| `set_privacy_policy_page` | link published privacy page | Only when none linked |

REST (all `manage_options`, cookie auth needs `X-WP-Nonce`):

- `GET  /wp-json/seo-aeo-geo-agent/v1/fixes` — registry
- `POST /wp-json/seo-aeo-geo-agent/v1/fix` `{fix_id, dry_run:true}` — preview, writes nothing
- `POST /wp-json/seo-aeo-geo-agent/v1/fix` `{fix_id, value?, confirm:true}` — backup + apply + verify
- `POST /wp-json/seo-aeo-geo-agent/v1/rollback` `{backup_id}` — restores allowlisted before-values, trashes only plugin-created drafts still in draft

Admin: SEO Agent page lists every fix with live needed/already-OK status,
nonce-protected Apply buttons, and a Rollback form.

Audit modules are real read-only checks; AEO/GEO/AIO/SXO/internal-links use
labelled heuristics on sampled posts — never presented as measured rankings.
Still required before production claims: `php -l` + clean-WordPress
activation test on a test site (no PHP binary in the build VM).
