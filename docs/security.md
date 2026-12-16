# Security model

This plugin can change a live WordPress site, so it is built admin-only and
backup-first. These rules are locked; contributions must not weaken them.

## Access control

- Capability: **`manage_options`** for every admin screen and every REST route.
- Every REST route declares a `permission_callback` — no public routes, ever.
- Activation/deactivation hooks check `activate_plugins`.

## Request integrity

- Admin forms carry WordPress **nonces** and verify them before acting.
- REST writes rely on the **`X-WP-Nonce`** header (`wp_rest` nonce), which
  WordPress verifies for cookie-authenticated requests.
- Every PHP file starts with the `ABSPATH` direct-access guard.

## Input / output / database

- Input sanitized at the boundary (`sanitize_key`, `sanitize_text_field`,
  typed REST `args` with `sanitize_callback`).
- Output escaped (`esc_html`, `esc_attr`, `esc_url`, …).
- Database access only through **prepared queries** (`$wpdb->prepare`) or
  core APIs (`get_option`, `wp_count_posts`, …). No string-built SQL.
- Never pass content through `wp_slash()` before a direct `$wpdb` write —
  it double-escapes. `wp_slash` is only for `wp_insert_post`/`wp_update_post`.

## Secrets

- **No API keys in code or settings.** The plugin stores only its own
  settings/report options (`saga_settings`, `saga_last_scan`, autoload off).
- If an AI provider is connected later, its key lives server-side in the
  site owner's configuration — never in this repository, never in plugin
  options readable by lower roles.
- `tests/verify.sh` scans the repo for credential-shaped strings; a hit
  fails the build. `.gitignore` blocks env/credential files.

## Change safety

- Audit/scan is **read-only**.
- Every fix: **backup first → one small change → verify → rollback available**.
- **One writer at a time** on shared files; never parallel edits.
- Rollback restores the exact pre-fix state from the named backup.

## Reporting a vulnerability

Do not open a public issue with exploit details. Contact the maintainer via
https://tooljethub.com first and allow time for a fix release.
