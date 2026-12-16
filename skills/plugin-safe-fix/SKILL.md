---
name: plugin-safe-fix
description: Apply a WordPress fix safely with the SEO AEO GEO Agent plugin — backup first, one writer at a time, smallest chunk, verify live, rollback ready. Use for any change to a live WordPress site.
---

# Plugin Safe Fix (agent skill)

## Locked rules

1. **Backup first.** No fix without a named, restorable backup taken
   immediately before the change. Record the backup id.
2. **Owner approval.** The audit proposes; the owner approves each fix.
   No silent changes, no batch "fix everything" runs.
3. **One writer at a time** on shared files (plugin core, theme, shared
   includes). Parallel work only for separate reads/tasks.
4. **Smallest chunk.** One issue per fix. If a task dies mid-run, verify live
   state and resume from evidence — never re-do a verified step, never
   duplicate a write.
5. **Verify live after.** Re-fetch the changed page/endpoint and re-scan the
   module. "Done" means proven live, not "code written".
6. **Rollback always available.** If verification fails or the owner objects,
   restore the exact pre-fix state from the backup and verify again.
7. **Security gates stay:** `manage_options`, nonces, sanitize/escape,
   prepared queries, no API keys in code or settings — a fix must never
   weaken these to get itself applied.
8. **Report where it stopped.** If work stalls or fails, say so immediately
   with the verified state and the next smallest step. Never end silently,
   never invent a cause.

## Procedure

1. State the fix in one line: module, issue, exact change, expected result.
2. Take the backup; note its id.
3. Apply the single change (plugin `/fix` route or the agreed editor path).
4. Verify: live fetch + module re-scan + one regression page (homepage or a
   known-good tool page).
5. Report: before/after score for the module, backup id, rollback command,
   remaining issues. Then — and only then — propose the next fix.
