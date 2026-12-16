---
name: wordpress-seo-audit
description: Run and interpret a 13-module WordPress SEO/AEO/GEO audit with the SEO AEO GEO Agent plugin — technical SEO, on-page, AEO, GEO, AIO, SXO, schema, internal linking, content, speed, agent-ready, legal/trust, social — and produce a prioritised, honest fix list.
---

# WordPress SEO Audit (agent skill)

## When to use

A site owner asks "audit my WordPress SEO", "why aren't we ranking / being
cited by AI answers", or wants a pre-launch / monthly health check.

## Procedure

1. **Verify live first.** Fetch the homepage and one key page. Never trust a
   claimed score, count, or "it's live" label without checking.
2. **Run the scan** (plugin admin screen, or `POST /wp-json/seo-aeo-geo-agent/v1/scan`
   as an admin with the `X-WP-Nonce` header). The scan is read-only.
3. **Read all 13 modules**, not just the overall score. Note pass/warn/fail
   per module and every failing check with its stated fix.
4. **Call out placeholders honestly.** An unconnected module is "not measured",
   never a pass. Say what data source would connect it.
5. **Prioritise:** technical fails → schema/internal-linking → AEO/GEO/AIO
   structure → content depth → social polish. One primary keyword = one page;
   flag duplicates and orphan pages explicitly.
6. **Report** in this shape: overall score, module table, top 5 fixes in
   order, what is NOT measured, and the honest limit — scores diagnose;
   indexing and ranking are the search engine's decision. Never promise
   ranking, traffic, or income.
7. **Hand fixes to `plugin-safe-fix`** — never edit the live site from an
   audit step. Audit proposes; owner approves; fix skill applies safely.

## Quality bar

- Every number in the report comes from the scan or a live fetch — never invented.
- Worked examples and counts on a page must agree with each other.
- Human-readable fixes a site owner can act on without a developer, where possible.
