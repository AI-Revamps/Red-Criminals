# CLAUDE.md — working agreement for Claude Code

You are modernizing the **Criminals** PHP browser game. Read
`MODERNIZATION_PLAN.md` first, then work the tickets in `tickets/`.

## Prime directive
**Keep the original layout and gameplay identical.** This is a refactor, not a
redesign. Never change colours, fonts, copy (Dutch), spacing, or game formulas.
The red theme and the page chrome are the product's identity.

## How to work the tickets
1. Open `tickets/INDEX.md`. Work **top-to-bottom**, respecting each ticket's
   **Depends on** field — never start a ticket whose dependencies are open.
2. For each ticket: create a branch `git checkout -b <ID>-short-slug`
   (e.g. `T-021-pdo-auth`).
3. Do only what that ticket describes. Tick the task checkboxes as you go.
4. Verify **every** acceptance criterion before opening a PR.
5. Commit messages start with the ticket id: `T-021: migrate auth queries to PDO`.
6. Open a PR that closes the issue: include `Closes #<issue-number>` in the body.
7. Push. Move to the next ticket.

## Hard rules
- Compare against `tests/visual/baseline/` after any front-end change. A visual
  diff is a regression and must be fixed before merge.
- No `mysql_*`, `each()`, `split()`, `ereg()`, or interpolated SQL may remain
  after their owning ticket lands.
- No credentials, cron password or chat host/IP in source — they live in `.env`.
- Never weaken security to make a test pass.
- If a ticket reveals work outside its scope, file a new ticket instead of
  expanding the current one.

## Order of operations (dependency-safe path)
Phase 0 (T-001→T-004) → Phase 1 (T-010→T-014) → Phase 2 (T-020→T-027) →
Phase 3 (T-030→T-034) → Phase 4 (T-040→T-043) → Phase 5 (T-050) →
Phase 6 (T-060) → Phase 7 (T-070→T-073). Within a phase, follow `Depends on`.

## Definition of done (per ticket)
All task boxes ticked, all acceptance criteria met, branch merged via PR that
closes the issue, CI (once T-073 exists) green.
