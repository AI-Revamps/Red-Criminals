#!/usr/bin/env bash
# Create all repo labels used by the ticket system. Requires: gh auth login.
set -euo pipefail
gh label create "phase:0-baseline" --color "0E8A16" --description "Phase 0 — baseline & tooling" --force
gh label create "phase:1-layout" --color "1D76DB" --description "Phase 1 — freeze the visual layout" --force
gh label create "phase:2-database" --color "5319E7" --description "Phase 2 — PDO / prepared statements" --force
gh label create "phase:3-security" --color "B60205" --description "Phase 3 — security hardening" --force
gh label create "phase:4-structure" --color "FBCA04" --description "Phase 4 — structure & dead standards" --force
gh label create "phase:5-cron" --color "0052CC" --description "Phase 5 — decouple cron" --force
gh label create "phase:6-charset" --color "006B75" --description "Phase 6 — charset & cleanup" --force
gh label create "phase:7-release" --color "C2E0C6" --description "Phase 7 — testing & release" --force
gh label create "type:infra" --color "BFD4F2" --description "Infrastructure / tooling" --force
gh label create "type:database" --color "D4C5F9" --description "Database work" --force
gh label create "type:security" --color "E99695" --description "Security work" --force
gh label create "type:frontend" --color "C5DEF5" --description "HTML / CSS / JS" --force
gh label create "type:refactor" --color "FEF2C0" --description "Refactor / cleanup" --force
gh label create "type:cron" --color "BFDADC" --description "Scheduled jobs" --force
gh label create "type:testing" --color "C2E0C6" --description "Tests & verification" --force
gh label create "priority:high" --color "B60205" --description "Do early" --force
gh label create "priority:medium" --color "FBCA04" --description "Normal" --force
gh label create "priority:low" --color "0E8A16" --description "Nice to have" --force
