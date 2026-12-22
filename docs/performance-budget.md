# Performance budget — no animation library in this plugin

This plugin audits speed and Core Web Vitals signals, so it must never become
the thing that slows a site down. The rule below is a guardrail for every
future change, including well-meant admin polish.

## The rule

- **No animation library in the plugin** — no anime.js, no Motion, no
  React/Tailwind/shadcn component kit, and no charting bundle added only for
  decoration. The admin screen is plain WordPress PHP/HTML/CSS; adding a
  JavaScript framework or animation engine to it would add download weight,
  CPU work on shared hosting, and a new security/update surface for zero
  audit value.
- **No front-end assets at all by default.** The plugin must not enqueue
  scripts or styles on visitor-facing pages. An SEO tool that hurts LCP or
  CLS on the pages it scores contradicts its own report.
- **CSS-only micro-interactions.** If the admin UI needs feedback (a button
  state, a progress hint, a score reveal), use small CSS transitions on
  `opacity`/`transform` only — properties the browser can animate without
  layout recalculation. Never animate width, height, margin, or anything
  that shifts surrounding content.
- **Respect `prefers-reduced-motion`.** Any transition is disabled for users
  who ask their operating system for reduced motion.
- **Budget check before merge.** A change that adds a new asset file, a CDN
  request, or a build step to the plugin needs an explicit performance
  justification in the pull request: what it weighs, where it loads, and why
  CSS or plain PHP cannot do the job. "It looks nicer" is not enough.

## Why so strict

Shared hosting CPU/RAM is the real constraint for the sites this plugin
serves. Admin screens already run scans; decorative JavaScript competes with
that work and with the owner's own editing. Keeping the plugin dependency-
free also keeps the install honest: copy the folder, activate, scan — no
build chain, no node_modules, nothing to go stale.

Animation libraries still have their place — on a marketing page or a
standalone demo where the owner chooses the trade-off knowingly. Inside an
audit plugin that reports on other people's speed, the correct amount of
animation library is none.
