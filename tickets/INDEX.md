# Ticket index

Total tickets: **32**. Work top-to-bottom; respect `Depends on`.

| ID | Title | Phase | Depends on | Est |
|----|-------|-------|------------|-----|
| [T-001](T-001.md) | Initialise Git repo and tag the original | Phase 0 — baseline & tooling | — | S |
| [T-002](T-002.md) | Add a Docker dev environment (PHP 8.3 + MySQL 8) | Phase 0 — baseline & tooling | T-001 | M |
| [T-003](T-003.md) | Complete the MySQL schema (utf8mb4) and add seed data | Phase 0 — baseline & tooling | T-002 | M |
| [T-004](T-004.md) | Capture baseline screenshots for visual regression | Phase 0 — baseline & tooling | T-003 | S |
| [T-010](T-010.md) | Replace the frameset/<base target> with a single-page layout | Phase 1 — freeze the visual layout | T-004 | M |
| [T-011](T-011.md) | Make every page valid, closed HTML5 | Phase 1 — freeze the visual layout | T-010 | M |
| [T-012](T-012.md) | Convert structural table-layout to CSS grid/flex (visually identical) | Phase 1 — freeze the visual layout | T-011 | L |
| [T-013](T-013.md) | Modernise css-v1.css and css-v2.css | Phase 1 — freeze the visual layout | T-012 | M |
| [T-014](T-014.md) | Extract inline JavaScript to a single app.js | Phase 1 — freeze the visual layout | T-012 | S |
| [T-020](T-020.md) | Create a PDO database wrapper and load config from .env | Phase 2 — PDO / prepared statements | T-003 | M |
| [T-021](T-021.md) | Migrate auth & core queries to prepared statements | Phase 2 — PDO / prepared statements | T-020 | M |
| [T-022](T-022.md) | Migrate user-page queries (hq, profile, edit, home, list) | Phase 2 — PDO / prepared statements | T-021 | M |
| [T-023](T-023.md) | Migrate economy-page queries (shop, bank, donate, casino, click) | Phase 2 — PDO / prepared statements | T-021 | L |
| [T-024](T-024.md) | Migrate clan-page queries (clan, clanbank, clanhq, clanshop, clanwar) | Phase 2 — PDO / prepared statements | T-021 | L |
| [T-025](T-025.md) | Migrate combat, messaging and log queries (attack, message, log) | Phase 2 — PDO / prepared statements | T-021 | M |
| [T-026](T-026.md) | Migrate admin-page queries (admin, admin-basic, admin-msg, admin-search, admin-userinfo) | Phase 2 — PDO / prepared statements | T-021 | M |
| [T-027](T-027.md) | Remove addslashes globals and rename bracket tables to plain names | Phase 2 — PDO / prepared statements | T-021, T-022, T-023, T-024, T-025, T-026 | M |
| [T-030](T-030.md) | Hash passwords with password_hash() and rehash-on-login | Phase 3 — security hardening | T-021 | M |
| [T-031](T-031.md) | Add CSRF tokens to every form | Phase 3 — security hardening | T-020 | M |
| [T-032](T-032.md) | Harden sessions and cookies | Phase 3 — security hardening | T-021 | S |
| [T-033](T-033.md) | Escape all output (XSS) | Phase 3 — security hardening | T-042 | M |
| [T-034](T-034.md) | Move all credentials and secrets to .env | Phase 3 — security hardening | T-020 | S |
| [T-040](T-040.md) | Replace removed functions: each(), split(), ereg() | Phase 4 — structure & dead standards | T-020 | M |
| [T-041](T-041.md) | Add a front controller, router and PSR-4 autoloading | Phase 4 — structure & dead standards | T-020, T-040 | L |
| [T-042](T-042.md) | Introduce a templating layer (move heredoc HTML to templates) | Phase 4 — structure & dead standards | T-041 | L |
| [T-043](T-043.md) | Clean up .htaccess | Phase 4 — structure & dead standards | T-041 | S |
| [T-050](T-050.md) | Decouple cron from page requests | Phase 5 — decouple cron | T-020, T-034 | M |
| [T-060](T-060.md) | Move to utf8mb4 end-to-end and normalise file encoding | Phase 6 — charset & cleanup | T-020 | S |
| [T-070](T-070.md) | Run the full visual regression pass | Phase 7 — testing & release | T-010, T-011, T-012, T-013, T-042 | M |
| [T-071](T-071.md) | Functional smoke tests for every game feature | Phase 7 — testing & release | T-022, T-023, T-024, T-025, T-026, T-030, T-031 | M |
| [T-072](T-072.md) | Security verification (injection & XSS must fail) | Phase 7 — testing & release | T-021, T-031, T-033 | S |
| [T-073](T-073.md) | Add static analysis and tag the modernised release | Phase 7 — testing & release | T-070, T-071, T-072 | S |
