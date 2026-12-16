# Contributing

Thanks for helping improve the WordPress SEO Agent Plugin.

## Ground rules

1. **Security is non-negotiable.** Every admin screen / REST route requires
   `manage_options`; forms use nonces; sanitize input, escape output; prepared
   queries only. Never add an API key, token, or password to code, settings,
   tests, or docs — not even a sample that looks real.
2. **Audit stays read-only.** A scan must never modify the site. Writes happen
   only through the backup-first fix flow.
3. **No score gaming.** A module that cannot measure something reports that
   honestly (placeholder + explanation), never a fake pass.
4. **One writer at a time** on shared files; small, verified changes.
5. **No ranking promises** in code, docs, or UI copy. Indexing/ranking is the
   search engine's decision; we diagnose and fix real issues.

## Workflow

1. Fork, branch from `main`.
2. Make one focused change; update `CHANGELOG.md` under Unreleased.
3. Run `bash tests/verify.sh` — it must pass (structure + secret-shape scan).
4. If you touch PHP, keep WordPress Coding Standards style (tabs, `ABSPATH`
   guard in every file, text domain `seo-aeo-geo-agent`).
5. Open a PR describing: what changed, how you verified it on a real
   WordPress install, and the rollback path if it misbehaves.

## Reporting security issues

Please do not open a public issue with exploit details. Contact the maintainer
via https://tooljethub.com first.
