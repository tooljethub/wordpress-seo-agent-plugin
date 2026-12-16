# Install — WordPress SEO Agent Plugin

## Requirements

- WordPress 6.0 or newer
- PHP 7.4 or newer
- An administrator account (`manage_options`) — the plugin is admin-only by design

## Manual install (from this repo)

1. Download/clone this repository.
2. Copy the folder `plugin/seo-aeo-geo-agent/` into your site's
   `wp-content/plugins/` directory, so the main file sits at
   `wp-content/plugins/seo-aeo-geo-agent/seo-aeo-geo-agent.php`.
3. In wp-admin → **Plugins**, activate **SEO AEO GEO Agent**.
4. Open the plugin's admin screen and press **Run scan**.
5. Read the 13-module report. Fix issues one at a time with **Fix Now** —
   a backup is taken automatically before every fix, and **Rollback**
   restores it.

## Zip install

Zip the `seo-aeo-geo-agent` folder (the folder itself, not its contents),
then wp-admin → Plugins → Add New → Upload Plugin.

## First scan checklist

- [ ] Scan completes and shows 13 modules with scores
- [ ] Overall score is the mean of module scores (sanity check)
- [ ] A placeholder module honestly says its data source is not connected
- [ ] `/wp-json/seo-aeo-geo-agent/v1/report` returns 403 when logged out
      (admin-only proof) and the report when logged in as admin

## Uninstall

Deactivate, then delete. `uninstall.php` removes the plugin's options
(`saga_settings`, `saga_last_scan`). Backups created by fixes are yours —
review them before deleting anything manually.

## Troubleshooting

- **403 on REST routes** — you are not logged in as an administrator, or the
  `X-WP-Nonce` header is missing on writes. Both are by design.
- **Placeholder scores** — that module needs the server-side scanner; the
  plugin reports this instead of inventing a score.
- **Fix did something unexpected** — use Rollback with the backup id shown
  in the fix result; then report the issue with module + issue names.
