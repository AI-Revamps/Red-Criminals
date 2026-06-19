#!/usr/bin/env bash
# Create one GitHub issue per ticket file. Requires: gh auth login + setup-labels.sh first.
# Usage: ./scripts/create-github-issues.sh
set -euo pipefail
cd "$(dirname "$0")/.."

for f in tickets/T-*.md; do
  # Title = first line without leading "# "
  title="$(head -n1 "$f" | sed 's/^# //')"
  # Labels = comma-separated list on the "**Labels:**" line
  labels="$(grep -m1 '^\*\*Labels:\*\*' "$f" | sed 's/^\*\*Labels:\*\* //' | tr -d ' ')"
  echo "Creating issue: $title"
  gh issue create --title "$title" --body-file "$f" \
    $(IFS=','; for l in $labels; do printf -- '--label %q ' "$l"; done)
done
echo "Done. All tickets pushed as issues."
