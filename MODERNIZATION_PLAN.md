# Modernization Plan — *Criminals*

> Goal: **preserve the original layout and gameplay 1:1**, while rebuilding the
> technology underneath to modern standards (PHP 8.3+, a safe database layer,
> password hashing, semantic HTML/CSS). Nothing about the look or the game rules
> may visibly change for the player.

This is a **refactor, not a redesign.** The accompanying ticket system
(`tickets/`) breaks this plan into 32 actionable units that Claude Code can
execute one by one and push to GitHub. See `CLAUDE.md` for how to run it.

---

## 1. Principles

| Principle | Meaning in this project |
|---|---|
| **Pixel-faithful** | The red theme (`#AA3C3C` / `#9B2D2D` / `#8C1E1E`), Verdana fonts, header GIF, the collapsible menus and every item icon stay exactly as they are. |
| **Identical behaviour** | Game rules, formulas, Dutch texts and navigation stay the same. |
| **Security is non-negotiable** | No existing or new SQL injection or plaintext/MD5 password may survive. |
| **Incremental & testable** | Every phase leaves a working state, so you can always roll back. |

---

## 2. Current state (findings)

**Stack:** procedural PHP 4/5, ~40 files, ~4,200 lines, MySQL with bracket table
names (`[users]`, `[clans]`, …).

**Blockers for modern PHP (it runs on nothing ≥ PHP 7 today):**

- The `mysql_*` API — 303× `mysql_query`, plus `mysql_pconnect`,
  `mysql_fetch_object`, `mysql_num_rows`, `mysql_insert_id`, `mysql_result` —
  **removed in PHP 7.0**.
- `each()` (15×), `split()`, `ereg()` — **removed in PHP 8.0**.
- Assumptions about `register_globals` / `magic_quotes_gpc` (from `.htaccess`) —
  no longer exist.

**Security problems:**

- SQL injection everywhere: input is interpolated straight into queries, with
  only `addslashes()` as "protection".
- Passwords stored as bare `MD5()`.
- Hard-coded DB credentials in `_include-config.php`.
- Session/cookie validation based on `md5(rand())` and IP binding.

**Architecture / layout:**

- Frameset mindset (`<base target="mainFrame">`), fully table-based layout, fixed
  800px width, `pt` font sizes, inline JS, unclosed tags.
- Cron (hour/day/week/month/horserace) runs inside every page request via
  `GET_LOCK`.
- Two theme variants (`v1` / `v2`) via cookie.

---

## 3. Target stack

- **PHP 8.3+**, `declare(strict_types=1)`, Composer + PSR-4 autoloading.
- **PDO** with **prepared statements** (named parameters) for all DB access.
- **`password_hash()` / `password_verify()`** (bcrypt/argon2) for passwords.
- **Twig** (or a minimal template layer) to separate logic from HTML without
  touching the look.
- **UTF-8** end-to-end (`utf8mb4`).
- **One front controller** (`public/index.php`) + a light router.
- **Real cron** (system cron), decoupled from requests.
- Later: PHPStan/Psalm, CI on PHP 8.3.

---

## 4. Phased plan (maps to the tickets)

| Phase | Theme | Tickets |
|---|---|---|
| **0** | Baseline & tooling: Git, Docker, complete schema, baseline screenshots | T-001 … T-004 |
| **1** | Freeze the layout: drop the frameset, valid HTML5, CSS layout, modern CSS, extract JS | T-010 … T-014 |
| **2** | Database layer: PDO wrapper, migrate all 303 queries to prepared statements, drop `addslashes`, rename bracket tables | T-020 … T-027 |
| **3** | Security: password hashing, CSRF, session hardening, output escaping, secrets to `.env` | T-030 … T-034 |
| **4** | Structure & dead standards: replace `each/split/ereg`, front controller + router, templating, clean `.htaccess` | T-040 … T-043 |
| **5** | Decouple cron into CLI scripts behind system cron | T-050 |
| **6** | Charset & cleanup: utf8mb4 + UTF-8 files + CRLF→LF, remove `Thumbs.db` | T-060 |
| **7** | Testing & release: visual regression, functional smoke tests, security checks, PHPStan + tag | T-070 … T-073 |

The **visual baseline (T-004)** captured before any change is the acceptance
gate for the whole of Phase 1 and again at T-070 — that is how the
"keep the original layout" requirement is enforced objectively.

---

## 5. Concrete example (before → after)

**Login query — now (vulnerable):**

```php
$dbres = mysql_query("SELECT `login`,`activated` FROM `[users]`
    WHERE `login`='{$_POST['login']}' AND `pass`=MD5('{$_POST['pass']}')");
```

**After (PDO + prepared statement + modern hashing):**

```php
$stmt = $db->prepare(
    'SELECT login, activated, pass FROM users WHERE login = :login'
);
$stmt->execute(['login' => $_POST['login']]);
$user = $stmt->fetch();

if ($user && password_verify($_POST['pass'], $user['pass'])) {
    // logged in; rehash if it was still a legacy MD5 hash
}
```

The screen the player sees is unchanged — only what happens underneath changes.

---

## 6. Risks & watch-outs

- **Game balance lives in queries**: some calculations are woven into SQL/heredoc;
  verify identical results when migrating (esp. economy & combat — T-023, T-025).
- **MD5 → modern**: rehash-on-login migrates accounts only on next login; plan a
  fallback (forced reset after X months).
- **Renaming bracket tables** touches every query: do it in one controlled
  find/replace plus a DB migration (T-027), not piecemeal.
- **v1/v2 themes**: both must pass the visual regression.
- **Server clock / JS**: PHP 8 needs an explicit timezone for the live clock.

---

## 7. "Done" checklist

- [ ] Runs cleanly on PHP 8.3; no removed functions remain.
- [ ] Zero interpolated queries; everything prepared.
- [ ] No MD5 passwords in use; CSRF on all forms.
- [ ] Credentials/secrets out of the code.
- [ ] Cron decoupled from requests.
- [ ] Every page (v1+v2) pixel-identical to the Phase 0 baseline.
- [ ] All game features pass functional tests without regression.
