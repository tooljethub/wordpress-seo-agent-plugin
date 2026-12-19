# WordPress SEO — 36 tricks, keywords, agent team & complete optimisation (2026-12-20)

Owner-approved 2026-12-20: all 36 tricks below (researched first on Google,
then on YouTube) are locked rules for this repository, together with the
keyword families and the agent/subagent division. Public text stays English,
human-written, professional; keyword stuffing is banned everywhere.

## Google — tricks 1–20
1. Run exactly one SEO plugin — two plugins mean duplicate titles, schema and sitemaps fighting each other.
2. Verify Settings → Reading → 'Discourage search engines' is unchecked at launch and after every migration/staging copy.
3. Set permalinks to `/%postname%/` once, before publishing; changing later breaks every URL without redirects.
4. Submit exactly one XML sitemap in Google Search Console and Bing Webmaster Tools.
5. Keep only index-worthy URLs in the sitemap — thin tag/author/date/search pages stay out.
6. Manage robots.txt through the SEO plugin: block admin/utility paths, keep CSS/JS crawlable, include the Sitemap line, and honour the owner bot policy (search bots allow, training bots block, Content-Signal).
7. Every page self-canonicals; duplicate/parameter variants canonical to the clean URL — one canonical per page/tool.
8. Noindex empty archives, tag/date/single-author archives; redirect attachment pages to the parent post.
9. Set the title template once (`%title% | %site name%`); hand-write only flagship pages, never fight the template page by page.
10. Site identity schema: Organization/Person + logo + sameAs social links, identical everywhere = one clear entity for Google and AI.
11. Schema type per content type (Article/WebPage/FAQ/Breadcrumb/WebApplication); visible content must equal schema, no price-0 offers block.
12. Validate schema with Rich Results Test / Schema validator — one missing required field can invalidate the whole block.
13. Open Graph + Twitter cards automatic on every page, with a default 1200×630 social image so shares never look broken.
14. Orphan-page audit: no page without an internal link; every important page reachable within a few clicks of the homepage.
15. Internal links use descriptive anchors (never 'click here'); each new post/tool links from 3–5 relevant older pages and out to its hub.
16. Crawl for broken internal links and 404s; fix the source link and redirect the old URL when a slug ever changes.
17. Core Web Vitals green: lightweight theme, plugin consolidation, compressed/lazy media, cache + CDN where available; scores vary by run, never claim permanent 100.
18. Decide category/tag base once at launch; changing it later breaks hundreds of URLs.
19. After every plugin/theme update, re-check robots.txt, canonicals, headings, sitemap and schema — updates can silently break them.
20. AI-era surfaces: llms.txt kept current, IndexNow/instant indexing where supported, AI-bot management (search allow, training block).

## YouTube — tricks 21–36
21. Run the SEO setup wizard in Advanced Mode — Easy mode hides settings that matter.
22. Enable only the modules actually used; every extra module adds load and confusion.
23. Review 404 Monitor + Redirections weekly; redirect every genuinely broken URL immediately.
24. Image SEO: auto alt/title variables as a floor, meaningful hand-written alt text on important images.
25. Breadcrumbs ON with matching BreadcrumbList schema and a clean category path.
26. Decide the external-link policy once (nofollow/new-tab rules) and apply it site-wide.
27. Separate Titles & Meta templates per content type: posts, pages, categories, tags.
28. Set Social Meta defaults (homepage share title/image) before launch, not after a bad share.
29. Sitemap includes Categories OR Tags, never both — avoids duplicate archive content.
30. Include images/featured images in the sitemap where the plugin supports it.
31. Focus-keyword score is a guide, not a target — green checks never guarantee ranking.
32. Use template variables so one change applies site-wide instead of page-by-page edits.
33. Run the SEO Analysis/Analyzer site-wide tests, fix one issue at a time, then re-test.
34. Import/Export settings backup before switching SEO plugins; import old data via the wizard and verify 10 important pages after.
35. Enable llms.txt and verify its content so AI bots get correct bite-size facts.
36. Connect Search Console + GA4 so keywords/positions are monitored inside the workflow, not guessed.

## Keywords (natural use only — stuffing banned, one primary keyword = one page)

- **WordPress SEO:** wordpress seo plugin, wordpress seo settings, rank math
  settings, yoast seo settings, wordpress sitemap, wordpress robots.txt,
  wordpress canonical url, wordpress permalink settings, wordpress noindex,
  wordpress schema markup, wordpress internal linking, wordpress core web
  vitals, wordpress site speed, wordpress 404 redirect.
- **Technical SEO:** technical seo audit, crawl budget, index coverage,
  orphan pages, broken links checker, xml sitemap, canonical tag,
  structured data testing, rich results test, open graph tags.
- **AEO/GEO WordPress:** aeo wordpress, geo wordpress, ai visibility
  wordpress, llms.txt wordpress, indexnow wordpress, ai crawler policy,
  get cited by ai, answer engine optimization.
- **Consoles/hosting:** google search console errors, bing webmaster tools,
  hostinger wordpress, wordpress site health, wordpress seo audit checklist.

## Agent + subagent team division (locked, owner order 2026-12-20)

Work is divided by role. **Main roles (agents)** own a surface end-to-end;
each agent splits its surface into small parts and gives **each part to its
own subagent** — as many subagents as there are parts. One writer at a time
on any shared file; parallel subagents only for separate parts/reads.

| Agent (main role) | Owns | Its subagents (one per part) |
|---|---|---|
| **Coordinator agent** | Whole job: split into small parts, assign, track done/verified/owed, never let work stop silently | Part-planner · progress-ledger keeper · blocker reporter · final-report writer |
| **Technical SEO agent** | Crawl, index, canonicals, robots.txt, sitemap, redirects/404, speed/Core Web Vitals, mobile, schema validity | Crawl/index subagent · robots/sitemap subagent · canonical/redirect subagent · speed subagent · schema-validator subagent |
| **On-page SEO agent** | Title/meta/H1, keyword = one page, headings, internal links, images/alt, content completeness | Title/meta subagent · headings/keyword subagent · internal-link/orphan subagent · image subagent |
| **Off-page SEO agent** | Legitimate backlinks only: directories, profiles, resource pages, broken-link replacement, unlinked mentions, genuine guest posts | Directory/profile subagent · mention-finder subagent · broken-link subagent · outreach-draft subagent (paid deal/signing = owner only) |
| **AEO agent** | Direct answers, question headings, FAQ visible = schema, featured-snippet/voice readiness | Answer-first subagent · FAQ subagent · snippet-format subagent |
| **GEO agent** | AI citation readiness: citable facts, entity consistency, statistics/quotes/citations, llms.txt, prompt/mention tracking | Entity-consistency subagent · citable-facts subagent · llms.txt subagent · AI-visibility tracking subagent |
| **Console & hosting agent** | Google Search Console, Bing Webmaster Tools, Hostinger, WordPress admin errors | GSC subagent (coverage, manual actions, security, long-tail regex, filters) · Bing subagent (index, sitemap, errors) · Hostinger subagent (hosting errors, backups, SSL, PHP/errors) · WordPress subagent (plugin/theme/update errors, site health) |
| **Professional testing agent** | Independent verification of everything above — never the same hands that built it | Point-by-point checklist subagent · live desktop+mobile subagent · numbers/links/design subagent · secret-scan subagent · read-back-after-push subagent |

Rules of the division:
- Every agent reports to the coordinator with exact counts: done /
  live-verified / still owed. A subagent result is never claimed final
  until the testing agent has checked it live.
- A part is finished only when its subagent's work is verified; then the
  next part starts immediately — **work never stops before completion**.
- On any limit/block (platform limit, quota, sign-in, approval): report
  immediately where it stopped, keep other parts moving, and auto-resume
  the blocked part from verified state after reset — without waiting to
  be asked. Never invent a cause for a stop.
- Quality first in small steps: one small part, verify, next part. Speed
  never trades against quality; a local file is never called live/fixed.

## Complete optimisation + error removal (locked)

Every audit/optimisation run covers **all** of these surfaces, errors
removed one by one (backup first, one writer, purge, live-verify):
- **Google Search Console** — coverage/indexing, manual actions, security
  issues, long-tail regex queries, filter buckets, competitor gap.
- **Bing Webmaster Tools** — indexing, sitemap status, crawl errors.
- **Hostinger** — hosting errors, backups, SSL, PHP version/errors, speed.
- **WordPress** — site health, plugin/theme updates and conflicts, broken
  links/images, overlap/empty-space, desktop + mobile rendering.
- **Technical SEO** — crawl/index/canonical/robots/sitemap/redirects/CWV.
- **On-page SEO** — title/meta/headings/keyword/internal links/images.
- **Off-page SEO** — legitimate free backlinks only; never paid/spam links.
- **AEO** — direct answers, question headings, FAQ = schema.
- **GEO** — citable facts, entity consistency, llms.txt, AI visibility.
Destructive changes (delete/merge/redirect a performing page) need
evidence + owner approval first. Ranking/indexing is Google's decision —
never guarantee ranking, traffic or income.

## Testing, fixes and final complete report (locked)

1. When the work looks complete, the **professional testing agent** checks
   **point by point** (1-by-1 checklist), live, desktop + mobile.
2. Every gap found is fixed and re-tested until clean — final is declared
   only when every point passes.
3. Then a **final complete report** is delivered, always covering:
   - what was missing (kia kami thi),
   - what was changed (kia tabdeel kiya),
   - what was broken (kia kharab tha),
   - what was fixed (kia sai kiya),
   - Search Console / Hostinger / Bing Webmaster / WordPress errors found
     and removed, with exact counts,
   - technical / on-page / off-page SEO + AEO + GEO status,
   - done / live-verified / still-owed counts kept separate and exact.
4. Owner-caught mistakes enter these rules **and** the testing checklist
   the same day, so they can never repeat silently.

## Apply checklist (point by point, before final)

- [ ] One SEO plugin only; visibility checkbox unchecked; permalinks stable
- [ ] One sitemap in GSC + Bing; only index-worthy URLs inside
- [ ] robots.txt correct (admin blocked, CSS/JS open, Sitemap line, bot policy)
- [ ] Self-canonical everywhere; noindex rules applied; attachment redirect
- [ ] Title/meta templates set; flagship pages hand-written, ≤60/≤160 chars
- [ ] Organization schema + sameAs; per-type schema; visible = schema; validated
- [ ] OG/Twitter cards + 1200×630 default image on every page
- [ ] No orphan pages; descriptive anchors; no broken internal links/404s
- [ ] Core Web Vitals checked desktop + mobile; media optimised
- [ ] llms.txt current; IndexNow where supported; AI-bot policy honoured
- [ ] GSC + Bing + Hostinger + WordPress errors reviewed and removed
- [ ] Technical + on-page + off-page SEO + AEO + GEO all optimised
- [ ] Testing agent point-by-point pass; final complete report delivered
