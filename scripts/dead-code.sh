#!/usr/bin/env bash
# Report only: lists dead code and never fails on a finding. A run that didn't
# analyse still fails. PHPSTAN overrides the binary, for the test.
set -euo pipefail
cd "$(dirname "$0")/.."

report=$(mktemp)
trap 'rm -f "$report"' EXIT

"${PHPSTAN:-vendor/bin/phpstan}" analyse -c phpstan-dead-code.neon \
  --memory-limit=512M --no-progress --error-format=json >"$report" || true

if ! { [ -s "$report" ] && jq -e '.totals.errors == 0' "$report" >/dev/null; }; then
  cat "$report"
  echo "dead-code: PHPStan didn't finish the analysis" >&2
  exit 1
fi

jq -r '.files | to_entries[] | .key as $file | .value.messages[]
  | select((.identifier // "") | startswith("shipmonk."))
  | "\($file):\(.line) \(.message)"' "$report"
