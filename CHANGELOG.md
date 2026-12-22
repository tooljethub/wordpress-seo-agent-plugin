# Changelog

## 2026-12-22
- Added performance-budget guardrail (`docs/performance-budget.md`): no
  animation library in the plugin, no front-end assets by default, CSS-only
  micro-interactions respecting `prefers-reduced-motion`.

## 0.1.0 — Unreleased (initial public packaging)

- Standalone repository packaging of the SEO AEO GEO Agent WordPress plugin
  (previously developed inside the seo-aeo-geo-agent-skills monorepo).
- 13 read-only score modules: technical, on_page, aeo, geo, aio, sxo, schema,
  internal_links, content, speed, agent_ready, legal_trust, social.
- REST API `seo-aeo-geo-agent/v1` (`/scan`, `/report`, `/fix`, `/rollback`),
  every route gated by `manage_options` permission_callback.
- Backup-first fix flow with rollback; one writer at a time.
- No API keys in code or settings.
- Docs: install, score modules, security, publish checklist.
- Agent skills: wordpress-seo-audit, plugin-safe-fix.
- `tests/verify.sh` structural + secret-shape verification.

## 0.2.0 — 2026-12-16
Real safe fixes (allowlist, dry-run, backup-first, confirm, verify, rollback; legal drafts only), heuristic audit checks, issue templates, SVG assets, fix tests.
