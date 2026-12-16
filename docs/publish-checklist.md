# Publish checklist (GitHub)

Do these in order. Nothing here is automated; a human approves the publish.

## Pre-publish gates

- [ ] `bash tests/verify.sh` passes (structure + secret-shape scan clean)
- [ ] Secret scan reviewed: file+line hits only, no values ever printed
- [ ] README renders correctly; install steps tested on a clean WordPress
- [ ] Plugin activates, scan runs, logged-out REST returns 403
- [ ] LICENSE present (MIT, ToolJet Hub); no third-party code without license
- [ ] No real site data, backups, exports, or credentials in the tree
- [ ] Version in plugin header matches CHANGELOG

## Repository settings (exact values)

**Repository name:** `wordpress-seo-agent-plugin`

**Description (paste exactly):**

> Free WordPress SEO plugin: 13-module SEO audit with AEO & GEO optimization, schema and internal-linking checks, agent-ready (llms.txt/MCP) verification, and a backup-first, owner-approved fix workflow for AI agents. By ToolJet Hub.

**Topics (exactly these 10):**

1. `wordpress-plugin`
2. `wordpress-seo`
3. `seo-audit`
4. `aeo`
5. `geo-optimization`
6. `schema-markup`
7. `internal-linking`
8. `ai-agent`
9. `llms-txt`
10. `technical-seo`

**Website:** https://tooljethub.com

**Visibility:** Public. **License:** MIT (already in repo).

## After publish

- [ ] Link this repo from the main seo-aeo-geo-agent-skills README (and back)
- [ ] Add the repo link to tooljethub.com footer/socials if desired
- [ ] Tag `v0.1.0` with the CHANGELOG entry as release notes
- [ ] Watch issues; security reports go private first (see docs/security.md)
