#!/usr/bin/env bash
# Structural + secret-shape verification for wordpress-seo-agent-plugin.
# Prints file+line for any secret-shape hit, never the matched value.
set -u
cd "$(dirname "$0")/.." || exit 1
fail=0
need() { [ -f "$1" ] || { echo "MISSING: $1"; fail=1; }; }

for f in README.md LICENSE CHANGELOG.md CONTRIBUTING.md .gitignore \
  docs/install.md docs/score-modules.md docs/security.md docs/publish-checklist.md \
  skills/wordpress-seo-audit/SKILL.md skills/plugin-safe-fix/SKILL.md \
  plugin/seo-aeo-geo-agent/seo-aeo-geo-agent.php \
  plugin/seo-aeo-geo-agent/uninstall.php \
  plugin/seo-aeo-geo-agent/includes/class-saga-audit.php \
  plugin/seo-aeo-geo-agent/includes/class-saga-admin.php \
  plugin/seo-aeo-geo-agent/includes/class-saga-backup.php \
  plugin/seo-aeo-geo-agent/includes/class-saga-rest.php; do need "$f"; done

grep -q "Plugin Name: SEO AEO GEO Agent" plugin/seo-aeo-geo-agent/seo-aeo-geo-agent.php \
  || { echo "FAIL: plugin header"; fail=1; }
grep -q "manage_options" plugin/seo-aeo-geo-agent/seo-aeo-geo-agent.php \
  || { echo "FAIL: capability constant"; fail=1; }
n=$(grep -c "permission_callback" plugin/seo-aeo-geo-agent/includes/class-saga-rest.php)
[ "$n" -ge 4 ] || { echo "FAIL: REST permission_callback count=$n (<4)"; fail=1; }
for m in technical on_page aeo geo aio sxo schema internal_links content speed agent_ready legal_trust social; do
  grep -q "'$m'" plugin/seo-aeo-geo-agent/includes/class-saga-audit.php \
    || { echo "FAIL: module $m missing"; fail=1; }
done
grep -q "MIT License" LICENSE || { echo "FAIL: LICENSE not MIT"; fail=1; }
grep -qi "wordpress seo plugin" README.md || { echo "FAIL: README keyword"; fail=1; }

# Secret-shape scan (this script excluded; values never printed).
PAT='AKIA[0-9A-Z]{16}|ghp_[A-Za-z0-9]{20,}|github_pat_[A-Za-z0-9_]{20,}|sk-[A-Za-z0-9]{20,}|AIza[0-9A-Za-z_-]{20,}|xox[baprs]-[A-Za-z0-9-]{10,}|BEGIN [A-Z ]*PRIVATE KEY|(api[_-]?key|secret|passwd|password|access[_-]?token)[[:space:]]*[:=][[:space:]]*["'"'"'][^"'"'"']{8,}'
hits=$(grep -rInE "$PAT" . --exclude-dir=.git --exclude=verify.sh 2>/dev/null | cut -d: -f1,2)
if [ -n "$hits" ]; then echo "SECRET-SHAPE HITS (file:line):"; echo "$hits"; fail=1;
else echo "secret-shape scan: clean"; fi

if [ "$fail" -eq 0 ]; then echo "VERIFY: PASS"; else echo "VERIFY: FAIL"; fi
exit "$fail"
