# Criminals — Modernization Kit

Everything needed to modernize the *Criminals* PHP browser game **without
changing its look or gameplay**, and to drive the work through GitHub.

## Local development

```bash
cp .env.example .env        # vul DB_PASS en DB_ROOT_PASS in
docker compose up           # start PHP 8.3 + MySQL 8 op http://localhost:8080
```

MySQL wordt automatisch geïnitialiseerd met `MySQL.txt`. De app draait op
`http://localhost:8080`.

## What's in here
```
MODERNIZATION_PLAN.md   The plan (principles, findings, target stack, phases, risks)
CLAUDE.md               Working agreement for Claude Code CLI
tickets/
  INDEX.md              Ordered table of all 32 tickets with dependencies
  T-0xx.md              One self-contained ticket each (goal, tasks, acceptance)
scripts/
  setup-labels.sh       Creates the GitHub labels used by the tickets
  create-github-issues.sh  Creates one GitHub issue per ticket file
.github/ISSUE_TEMPLATE/  Issue template matching the ticket format
```

## Quick start

### 1. Put it in your repo and push
```bash
# from your project root (with the Criminals source)
cp -r criminals-modernization/* .          # or merge as you prefer
git add .
git commit -m "Add modernization plan + ticket system"
git remote add origin git@github.com:<you>/<repo>.git   # if not set
git push -u origin main
```

### 2. Create labels and issues on GitHub
Requires the GitHub CLI, authenticated (`gh auth login`):
```bash
./scripts/setup-labels.sh          # create labels (run once)
./scripts/create-github-issues.sh  # create one issue per ticket
```
This pushes all 32 tickets to GitHub as labelled issues.

### 3. Let Claude Code run it
Point Claude Code CLI at the repo. It will read `CLAUDE.md`, walk
`tickets/INDEX.md` in dependency order, branch per ticket, satisfy the
acceptance criteria, and open PRs that `Closes #<issue>`.

## The one rule that matters
**Preserve the original layout and gameplay exactly.** The baseline screenshots
captured in ticket T-004 are the objective gate: any pixel difference is a
regression. Everything else (PHP 8.3, PDO, password hashing, CSRF, templating,
decoupled cron) changes only what happens behind that unchanged surface.
