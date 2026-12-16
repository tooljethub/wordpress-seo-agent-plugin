#!/usr/bin/env bash
set -euo pipefail
ROOT="$(cd "$(dirname "$0")/.." && pwd)"
PLUGIN="$ROOT/plugin/seo-aeo-geo-agent"
# Works in main repo (tests/) and standalone plugin repo (tests/).
for f in seo-aeo-geo-agent.php includes/class-saga-audit.php includes/class-saga-backup.php includes/class-saga-fixes.php includes/class-saga-rest.php includes/class-saga-admin.php; do
  test -f "$PLUGIN/$f" || { echo "MISSING $f"; exit 1; }
done
grep -q "enable_search_visibility" "$PLUGIN/includes/class-saga-fixes.php"
grep -q "create_legal_page_drafts" "$PLUGIN/includes/class-saga-fixes.php"
grep -q "'post_status'  => 'draft'" "$PLUGIN/includes/class-saga-fixes.php"
grep -q "saga_confirm_required" "$PLUGIN/includes/class-saga-rest.php"
grep -q "dry_run" "$PLUGIN/includes/class-saga-rest.php"
grep -q "permission_callback" "$PLUGIN/includes/class-saga-rest.php"
grep -q "check_admin_referer( 'saga_apply_fix' )" "$PLUGIN/includes/class-saga-admin.php"
grep -q "current_user_can( SAGA_CAPABILITY )" "$PLUGIN/includes/class-saga-admin.php"
grep -q "restored_options" "$PLUGIN/includes/class-saga-backup.php"
grep -q "trashed_drafts" "$PLUGIN/includes/class-saga-backup.php"
grep -q "applied_verified" "$PLUGIN/includes/class-saga-fixes.php"
# No placeholder fix status, no keys, balanced braces/parens per PHP file.
! grep -rq "not_implemented" "$PLUGIN"
python3 - "$PLUGIN" <<'PYEOF'
import pathlib,sys
for p in pathlib.Path(sys.argv[1]).rglob('*.php'):
    s=p.read_text()
    assert s.count('{')==s.count('}'), f"brace mismatch {p}"
    assert s.count('(')==s.count(')'), f"paren mismatch {p}"
print("php balance OK")
PYEOF
echo "ALL CHECKS PASS"
