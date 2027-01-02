# PROJECT-STATE.md — NovFora (session resume / handoff)

> **Purpose:** single source of truth for where this project stands right now. Read this **first**, every
> session — both Claude Code and Claude Cowork. Keep it at the repo root. Whoever is working keeps it updated.
>
> **Completed milestone history → [`PROJECT-HISTORY.md`](PROJECT-HISTORY.md)** (reference-only; do not load every
> session). This file is kept lean: the active task, the latest run, the VALIDATE-BEFORE-GO-LIVE list, and open
> follow-ups. Everything below those lives in history.
>
> **Standing detail lives in the folder — read, don't restate:** `docs/PROJECT-BRIEF.md` (full spec) ·
> `CLAUDE.md` (rules, model/effort routing) · `DECISIONS.md` (ADR log) · `ARCHITECTURE.md` ·
> `docs/architecture/`, `docs/product/`, `docs/research/` (Stage A set).

---

## ▶ LATEST RELEASE: v1.4.2 upgrade fix (published 2027-01-02 UTC)

v1.4.2 is the latest stable release: https://github.com/getnovfora/novfora/releases/tag/v1.4.2. Tag `v1.4.2` points to
`16bb0e370a76fdf60933864c550356f5142561e3`, the merge of PR 60 (NOV-187). All seven CI jobs passed on the PR head and
on `main` (run 53257951284). It includes every v1.4.1 security fix.

- **Why:** the signed upgrade to 1.4.1 stopped during preparation with `Could not write release entry`. On a host with
  real-time malware protection, PHP was refused when writing the unmodified `CliDumper.php` from
  `symfony/var-dumper` 7.4.22. This looks like a false positive; the host has not confirmed it. Installed code was not changed.
- **Change:** `symfony/var-dumper` 7.4.22 → 7.4.28, plus the version and changelog. No feature or database changes.
- **Artifact:** `novfora-release.zip`, 18,392,669 bytes, SHA-256
  `cd3b902728413544e9dda5f9403ca38d7ff2a6306dc78e7dce1f0b9effd8dcb8`; `novfora-release.zip.sig` (key `core-2026-11`),
  SHA-256 `07eb53e7c91476d70023f65f767947b595ba3a22954d8bfbebe98c09dae7f4d1`. v1.4.0's own verifier accepted the public
  download and rejected a tampered ZIP and a wrong version. Keep the exact signed bytes.
- **Rehearsals (SQLite, demo data, throwaway key):** 1.4.0 → 1.4.2 and rollback passed on all four public layouts;
  1.4.1 → 1.4.2 passed on the canonical layout. MySQL and MariaDB upgrade rehearsals were not repeated after 1.4.1.
- **Live installation:** the owner upgraded it from 1.4.0 to 1.4.2. At 2027-01-02T06:42Z `/health` reported `ok` on 1.4.2
  with no pending migrations, and public pages and built assets returned 200. Signed-in pages were not checked.
- **Governance:** PR 60 was merged on the owner's instruction without Maintainer approvals or the 72-hour window.

## Previous release: v1.4.1 security patch (published 2027-01-02 UTC)

v1.4.1 was superseded by v1.4.2 the same day: https://github.com/getnovfora/novfora/releases/tag/v1.4.1. Tag `v1.4.1` points to
`3691848ca5711bb8faae072943cfe5aee6a20bdc`, the merge of PR 58 (NOV-183, NOV-187). CI run 53118128413 passed
all seven jobs on that commit.

- **Dependencies:** 28 production packages updated and three added since v1.4.0. The critical fix is Livewire
  GHSA-cj62-77f8-5j8p, in 4.4.14; v1.4.0 ships 4.4.8 and is affected. Composer's audit was clean at release.
  No database migrations or NovFora feature changes.
- **Artifact:** `novfora-release.zip`, 18,392,346 bytes, SHA-256
  `c43c4f4d80da2c07c67b5f129d1d81113ee5c76dd26f4b67f1372911761c858c`; `novfora-release.zip.sig` (key
  `core-2026-11`), SHA-256 `e83552107121283b5ece73b825e807af37f050cf5087af0e13c5d0aeb476da22`. v1.4.0's own verifier
  accepted the public download and rejected a tampered ZIP and a wrong version. Keep the exact signed bytes.
- **Rehearsals (PHP 8.3, demo data, throwaway key):** upgrade from v1.4.0 and rollback passed on all four public
  layouts with SQLite, and on MySQL 8.0 and MariaDB 10.11 with the canonical layout. PHP 8.5 and a copy of real
  site data were not rehearsed.
- **Publishing does not install:** with Automatic upgrades On, sites offered 1.4.1 stayed on 1.4.0 until a co-owner
  clicked **Upgrade to latest stable**. **Check for updates** shows the version only, not release notes.
- **Dusk:** branded Chrome looks up the wizard's `root`/`secret` login in Google's breach service. An HTTP 200
  "breached" answer opens a native dialog that swallows later input. The lookup is now off in the test profile;
  waits, assertions and installer checks are unchanged.
- **Governance:** PR 58 was merged on the owner's instruction without Maintainer approvals or the 72-hour window.
- **Scope:** this section records the release only. Deployments are tracked separately.

---

## ▶ ACTIVE TASK: upload status and edit history fixes (NOV-184, NOV-185; 2027-01-02)

Fixed and tested locally, **not pushed or merged**: commit `f3f83c53097edf1a2a5cd20ac0051d3a164276ed` on local branch
`fix/nov-184-185-browser-skips`, based on `main` at `e4a8ea9`. Both Linear issues are In Progress; Done on merge.
v1.4.2 and earlier releases back to when each feature was added have both bugs.

- **The two skipped Dusk tests were hiding real bugs, not flakiness.** Both were reproduced in headless Chromium 148
  and in a normal Chrome 156 browser.
- **NOV-184:** an attached file's row stayed at "Uploading…" after the server stored or refused it. `island.js` changed
  the plain object instead of Alpine's reactive copy, so the row never re-rendered.
- **NOV-185:** the History button did nothing. `⚡post-history` had an `$open` property and an `open()` method, and in the
  browser `$wire.open` is the property. The method is now `openHistory()`; the permission check is unchanged.
- **Tests:** both skips removed with their assertions intact; new checks for a refused file, closing the history window,
  and the name clash. The upload test waits for the draft autosave, which otherwise signed out the next test.
- **Local gates:** upload tests 32/32 and edit history 15/15 repeat runs, some on one CPU. Full Pest 2,588 passed,
  1 skipped. Pint, Larastan and asset freshness passed. No ADR was needed.
- **Not run:** the installer browser test, the MySQL-specific CI steps, and GitHub CI.
- **Existing flake, unrelated:** the 768px nav test in `MobileHeaderJourneyTest` failed 10 of 20 runs under load on
  unmodified `main` and 10 of 20 on this branch. It is being investigated separately and could fail CI here.

---

## ▶ LATEST COMPLETED TASK: admin stable-release upgrade (2026-11-06)

Owner requested an admin-panel Upgrade action that updates the existing Hostinger `/community` installation
in place, and selected **latest published stable release**. Astra orchestrates with Sol implementation agents.
Release branch: `codex/admin-stable-release`, based on `main` at `03e3e0f`, with dependency fix `ac8f65f`,
updater implementation `36799e3`, and cURL health transport fix `64e6aea`. The finalized source
`9f9b0a3` is on remote `main` and tagged `v1.4.0`. Linear **NOV-141 is In Progress**: its original E7
umbrella includes manual ZIP, version selection, API, and automatic-update work outside this owner-selected
latest-stable slice.
The activation worktree is `/home/tommy/.codex/worktrees/novfora-release-activation/novfora`.

Implementation plan: `docs/product/plan-admin-stable-upgrade-2026-11-06.md`; architecture: ADR-0125.
Implementation includes signed build manifests, bounded stable-release discovery/download/verification,
file-backed run state, atomic file replacement and recovery, a frozen pre-bootstrap recovery worker,
Hostinger public asset mirroring, and ACP/cron integration. Shared execution leases protect in-flight HTTP/CLI
processes; restore/schema operations share the release lock. Recovery snapshots are pinned outside normal
backup retention. Web OPcache and version overrides have explicit preflight/revalidation handling.

Real packaged-app smoke passed canonical, full-public-symlink, scaffold, and copied-public layouts, including
`/community`, signed synthetic releases, migration, forum/settings data, uploads, custom module, `.env`,
and served-asset preservation. These used isolated SQLite/loopback fixtures with ephemeral signing keys.
PHP 8.3.6 verification of `36799e3`: full Pest **2,585 passed, 1 skipped** (17,331 assertions), Composer
platform checks, Pint, Larastan and dependency audit passed. Candidate version fixtures passed 18 affected
tests (101 assertions); the transport delta passed 23 tests (146 assertions). Asset build passed.
Logs: `/tmp/novfora-php83/{pest,pint,phpstan,audit}.log`.
Disposable MariaDB backup/restore preserved 98 tables and 110 migration records. Ten baseline browser
journeys passed; the installer wizard also passed (one test, nine assertions). The complete MariaDB migration
apply/reset/re-apply cycle passed, as did 34 accessibility tests (83 assertions). A real browser Upgrade click from the old source plus minimal bootstrap completed a signed
1.4.0 installation through cron, with URL streams disabled, HTTP health 200, owner/upload preservation, and
completion shown in the ACP. A separate `/community` browser entry check passed its cookie and status redirect;
that separate check did not perform the file swap. No production data was used.
The release gate found editor and build-tool npm advisories. Compatible updates retain Tiptap 3, ProseMirror 1,
Vite 8 and concurrently 9; the full npm audit now reports zero vulnerabilities. Updated assets pass size and
manifest checks, targeted upstream-security regressions pass, and the final editor bundle passed four browser
tests (13 assertions). The earlier unsigned candidate was superseded; use only the final artifact receipt.
Review: `docs/product/admin-upgrade-review-2026-11-06.md`.
Preparation takes an exclusive activity lease before the data/code snapshots, not merely before replacement.
During preparation, preboot runs the pending release command directly in the cron process to avoid a parent
scheduler retaining its shared lease while waiting on the child. Operational guide: `docs/admin-release-upgrades.md`.

The source version is now 1.4.0 and `config/releases.php` pins `core-2026-11`. Its matching private key is
outside Git and the host, protected by 0700/0600 permissions. The release ZIP passed cold-boot/i18n checks;
the 19-file updater bootstrap passed 80 tests against the exact old dependency lock, Pint, scoped Larastan,
and read-only hash verification. See `docs/product/release-activation-2026-11-06.md` for artifact and acceptance
details. The signed `v1.4.0` release is published and its live installation is verified below.

**Signed v1.4.0 artifact:** frozen runtime source `cc70a05d188f2ee19669821308ea64d3b90f2942`; ZIP SHA-256
`da51fa3b920aa0dc28383a38c593fb46d96fe8b0b6cab70922def0550616c63b`. The actual PHP 8.3 updater verifier
accepted the persistent-key signature and all 10,464 manifest entries. All 1,079 packaged source-controlled
files match the frozen commit; the clean Vite 8.1.6 rebuild matches all 49 committed assets. The final ZIP
passed another canonical signed upgrade smoke. Artifacts, `release-receipt.json`, `SHA256SUMS` and the operator
handoff are in `/mnt/c/Users/TommyHuynh/Documents/ChatGPT/NovFora-Releases/v1.4.0/`. Keep the exact signed bytes.

**Published source and remote gates:** Codex pushed `main` at `9f9b0a3bd7d270d45116ff53f33158694f2fa824`
with the owner's explicit approval; annotated tag `v1.4.0` points there. Commits after the frozen runtime
source change documentation only.
GitHub release `437036807` is published with the exact signed ZIP and `.sig` assets. CI run `42291976769`
passed all four jobs: Pest **2,586 passed, 1 skipped** (17,340 assertions); Dusk installer 1 passed
(9 assertions) and application journeys 37 passed, 2 skipped (94 assertions); Pint, Larastan,
Composer audit, MySQL migration/rollback, concurrency, backup/restore, and asset checks passed.
Compact evidence: `NovFora-Releases/v1.4.0/evidence/remote-ci-42291976769.json`.

**Live upgrade acceptance observed:** the owner-triggered run `27ad87cdde4bf8e8cfc6ea47644b8281`
completed at 21:49:09 UTC. At 21:50:04 UTC all 15 pre-existing storage files were present and unchanged,
with no additions; `.env`, served wrapper, routing, and build/storage links were unchanged. At 21:50:46 UTC
`/community/health` returned HTTP 200, status `ok`, version 1.4.0. Baseline database, cache, and queue checks
were `ok`; queue pending was 0 with a 36-second heartbeat. Schema pending/upgrading/stuck were false, its
last migration succeeded at 21:49:05 UTC (one migration), and restore was false. The homepage and current
CSS/JS returned 200; all 12 recorded forum/topic URLs returned 200 with unchanged H1 hashes. The full
21:50 scheduler tick completed its jobs. At 21:55 UTC the retained SQL backup and all 10,441 old-code
snapshot files passed integrity checks; one old public asset snapshot also verified. Both temporary observer
helpers and cron jobs were removed, with only the original twelve `.ops` items and production/development
schedulers remaining. Private recovery files were retained. The owner confirmed that the rendered status
page shows the upgrade completed successfully to 1.4.0. The owner approved the
initial bootstrap and coordinated hPanel process stop.
At 20:20 UTC the 19-file bootstrap installed successfully after fresh data/code snapshots; the served
wrapper, routing and asset links were preserved. Health at 20:21 UTC reported healthy 1.3.0, zero pending
queue jobs and no pending migrations; homepage and built CSS/JS return 200. Signed package bytes remain unchanged.
**Hostinger connection restored after restart (2026-11-06):** the OAuth MCP tools now authenticate and can
inspect the account. Windows browser control still rejects the Linux workspace URI, but that no longer
prevents account inspection. The owner reactivated the goal. Live read-only probes at 19:30–19:38 UTC proved
all ten baseline hashes and eleven new-path absences, the 59-byte delegating `/community/index.php` wrapper,
and the canonical build/storage links. Both CLI and web run PHP 8.5.12 with proc_open/cURL/Sodium/ZIP; web
OPcache validates timestamps every two seconds. No APP_VERSION override exists, and the co-owner has
confirmed 2FA. At that preflight the minute scheduler was active. Both diagnostic files self-removed and
their temporary cron was removed; those read-only probes did not overwrite application files.

Readiness evidence is under the artifact folder's `evidence/host-*.json`. The delegating wrapper and custom
`.htaccess` must remain untouched during bootstrap: verify the canonical index separately from the wrapper.
**Private preliminary backup verified (19:59 UTC):** a reviewed, CLI-only helper used configuration and
database services without booting application/module providers. All ten old hashes, eleven absent new
paths, and the served wrapper matched; eight replacement files were snapshotted. The private MySQL/storage
archive is 977,126 bytes, SHA-256 `1fec8bfe30a14787974edeb33183f699fb768f02d80ddef355738f5ff249847b`.
Its dump and all fifteen storage files passed archive validation. This backup was taken while the site
was live; it is preliminary, not a consistent final cutover snapshot. The helper self-removed, its temporary
cron was deleted, and both original cron jobs remain intact. Evidence: `evidence/host-backup-readiness-2026-11-06.json`
beside the release receipt. `/proc` exposed two CLI PHP processes; it did not prove visibility of web workers.

The guarded two-phase activation procedure passed focused review after adding fresh external cron-pause
evidence and complete storage-inventory verification to the post-stop backup. Local fixtures covered
success, process-survivor refusal, missing cron proof, incomplete archives, partial-copy rollback and
recovery after an interrupted apply. The final disabled runner is SHA-256
`11abadc16aaefaaeb2b7ad047514fad7547cfcec1a48b6dae3457298b73b734a`; operator artifacts and the concrete
`BOOTSTRAP-MAINTENANCE-PLAN.md` are beside the release receipt. Zero HIGH/MEDIUM remain in that bounded review.
The owner approved the window and confirmed the official hPanel process stop after all five HTTP gate
probes passed. An enabled copy changed only the production flag, SHA-256
`5c886a2552179e95df9d51ae3f4f9c70af1744190539ae0ef897812fa3db34c8`. The applied run verified all nineteen
new hashes and a fresh post-stop backup containing all fifteen storage files; backup SHA-256
`eacecc1ff4f86aab29a8582c5d9848f4cf08efcee2f333201e6f5768b44e72a9`. The strict gate was removed after
cache clearing and OPcache revalidation. The production scheduler was restored with its exact original
command and timing under new UID `LPeuMjmMmM`; its 20:25 run completed every scheduled task, including
release advancement and queue processing. Postcheck verified all nineteen installed hashes, both unchanged
prerequisites, wrapper/routing/links and retained backup. All temporary upload files and cron jobs were
removed; the existing development job remains. Health at 20:26 UTC was 200/1.3.0 with a fresh queue heartbeat.
Saved settings and observed evidence are in `evidence/host-bootstrap-activation.json` beside the receipt.
The owner confirmed the new Upgrade section in the authenticated ACP, then clicked Upgrade for the published
stable release. Live run `27ad87cdde4bf8e8cfc6ea47644b8281` was requested at 21:40:48 UTC, passed its
snapshot/drain window, and completed at 21:49:09 UTC. The health, data, asset, route, and scheduler checks
above passed. Recovery verification and temporary monitor cleanup passed. One custom extension was counted
after the upgrade; no pre-upgrade fingerprint was captured, so no byte-for-byte preservation claim is made
for it. The verified mutation plan excludes custom extension paths. The owner confirmed the rendered
completion screen reports successful 1.4.0 installation; no acceptance follow-up remains for this slice.
GitHub CLI authentication and repository permissions were verified;
the portable CLI is `/tmp/novfora-gh-cli/gh`. Second Brain currently requires reauthentication.

Local runtimes are portable (no system package changes): PHP 8.3 via `PATH=/tmp/novfora-php83/bin:$PATH`;
PHP 8.5 via `PHP_INI_SCAN_DIR=:/tmp/novfora-php85/conf.d` and
`LD_LIBRARY_PATH=/tmp/novfora-php85/root/usr/lib/x86_64-linux-gnu`; Node is in
`/tmp/novfora-node/node-v24.15.0-linux-x64/bin`. Local PHP 8.3 verification and remote CI on the pushed
release commit passed.
Do not treat focused passing tests as proof of the production upgrade flow.

## Previous task: v1.4 release hardening (resumed 2026-10-29)

**Historical section below:** NF-06 through NF-08 subsequently merged in PR #54 (`03e3e0f`, 2026-10-31),
with ADR-0124's verify-then-refute review and Linear NOV-149/150/151 marked Done. Their earlier blocking
status below describes the October 29 baseline, not the current candidate. NOV-167 remains a separate,
pre-existing Medium backlog issue recorded in ADR-0124; the updater review does not claim to resolve it.

**Where it stands:** the v1.4 feature work is **merged to `main`** but **not tagged**. On 2026-10-28 the owner merged
all 12 v1.4 slices (4A–4D plus E1), the final-report docs and a docs sync. The merge train ran through
`integ/v14-trial`, and `origin/main` = `728df58`. `config/app.php` is still `1.3.0`. Owner call (2026-10-29): **fix the
security backlog first, then tag `v1.4.0`.** E2–E8 move to a later release (v1.4.x or v1.5).

The July morning report that tracked these slices on their branches now lives in
[`PROJECT-HISTORY.md`](PROJECT-HISTORY.md).

### Gate status on `main` @ `728df58` (verified 2026-10-29)
- **Passing:**
  - CI Pest (MySQL 8) and CI Dusk.
  - Local Pest on SQLite: 2451 passed, 1 skipped.
  - Local Pint and Larastan: clean.
- **CI red since 2026-10-06** (`14f75d1`), for two reasons:
  1. The brand gate matched `AGENTS.md`. Because it is the lint job's first step, Pint, Larastan and audit were
     skipped on every run after that.
  2. The assets-fresh check failed: `public/build` was not rebuilt after the merges.

  Both are fixed on `claude/project-status-review-uxmk9o` (`b1f58e2`, `34a6606`).
- **`composer audit` fails:** about 28 advisories built up over the gap, including a Laravel TokenGuard bypass,
  a Livewire `#[Authorize]` bypass and XSS, and commonmark XSS. Tracked as **NOV-162** (Urgent).

### Security backlog: blocks the `v1.4.0` tag
The 2026-09-06 security review filed NF-01 to NF-13 in Linear (NOV-144 to NOV-156). Nothing about them was in the
repo until now.

| Priority | Issues |
|---|---|
| ◆ Urgent | **NF-01** NOV-144: reply authz is checked at board scope, not thread scope · **NF-02** NOV-145: pending-post attachments bypass moderation · **NF-03** NOV-146: REST API topic reads drift from web visibility · **NF-04** NOV-147: OAuth JIT sign-up must prove the email is verified · **NF-05** NOV-148: service-worker cache crosses the privacy boundary · **NOV-162**: dependency advisories |
| High | **NF-06** NOV-149: API and web rate limits differ · **NF-07** NOV-150: board-offline doesn't gate member mutations · **NF-08** NOV-151: reply transaction and counter concurrency |
| Medium / Low | NF-09 to NF-13, NOV-152 to NOV-156 |

### ✅ Hardening slice MERGED (PR #52 → `main` @ `5079215`) and DEPLOYED to novfora.com/community (2026-10-30)

| Item | Commits | What changed |
|---|---|---|
| NOV-162 | `bc06d49` | Patch-level dependency bumps; `composer audit` clean |
| NF-01 | `594c807` | `ReplyGate`, a single thread-scope reply predicate (composer, API, scheduler, `canReply`) |
| NF-02 | `bbf878b` | `PostVisibility`; attachments never more public than their post |
| NF-03 | `99b8936`, `fe7caa2` | `TopicVisibility`; API and board listing share one thread-scope selector with bounded candidate queries |
| NF-04 | `0d058df`, `cd40969` | OAuth sign-up verified only on provider evidence; pre-hijack guard on password reset |
| NF-05 | `9602781`, `288cbdd` | Service worker: navigations handled first, asset allowlist, namespaced cleanup, `v3`, credential-less offline precache |

- **Design:** ADR-0123.
- **Gates:** Pest 2493 passed / 1 skipped (42 new tests); Pint, Larastan, audit, brand gate and assets-fresh all
  clean.
- **Apex review** (3 independent reviewers, verify-then-refute): 5 MEDIUM confirmed and fixed, each with a
  regression test that fails on the prior code; **0 HIGH/MEDIUM open.**
- **Real-browser validation:** `scripts/pwa-sw-harness.cjs`, run at the domain root and under `/community/`.
- **New issues from the review:** NOV-163 (thread-visibility drift on secondary listings; consolidate the
  predicates) and NOV-164 (fonts 404 under a subdirectory mount).

**Live deploy (2026-10-30 00:26 UTC):** https://novfora.com/community/ upgraded in place to `5079215` by
`scripts/upgrade-in-place.sh` (merged to `main` in PR #53), driven from Hostinger cron:
- A `novfora:backup` zip and a code tarball were taken first.
- The code was swapped.
- `novfora:upgrade` applied 11 migrations, after taking its own pre-upgrade backup.
- Pending migrations: 0; `/health` and the home page returned 200.
- The live `sw.js` is the v3 worker.

Linear: NOV-144 to NOV-148 and NOV-162 are **Done**, each with a deploy comment.

**Production scheduler fixed (2026-10-30):** `/health` had shown `queue.pending` = 82 with no heartbeat ever
recorded. The hPanel cron line `cd ~/novfora && /usr/bin/php artisan schedule:run >> … 2>&1` never executed on
Hostinger. It was replaced by `/usr/bin/php /home/u938587075/novfora/artisan schedule:run` (cron `pMdru7Z92p`).
The heartbeat appeared within 60 s and the queue drained to 0. Our installer prints the failing form, so this is
filed as **NOV-165** (High).

**Next:**
1. ✅ **PR #53 merged (2026-10-30, `main` @ `0a10df4`, CI green):**
   - **NOV-165 (Done):** the installer and `novfora:install` print the absolute, cd-free cron line. The CLI no
     longer strips its path.
   - **`scripts/upgrade-in-place.sh`, hardened in review:**
     - flock process lock, replacing the age-based lock (Codex P1);
     - copy failures roll back (Codex P2);
     - a SQLite database in `database/` is carried over during the swap;
     - the report folder's `.htaccess` is never overwritten;
     - rollback restores only the trees this run moved aside.
   - One LOW left as is: the script replaces `public/.htaccess` on upgrade (pre-existing behaviour).
2. The live site runs `5079215`. #53 changes only the installer output and the ops script, so nothing needs
   redeploying: the production cron already uses the new line.
3. ✅ NF-06 to NF-08 merged in PR #54 (`03e3e0f`); NOV-149/150/151 are Done.
4. The `v1.4.0` release run is now in progress in the active task above.

---

## ☀️ OWNER SECTION: decisions, hand-offs, and what to run

**0. Push restored (2026-10-29).** The owner gave the Claude GitHub App write access, and the branch
`claude/project-status-review-uxmk9o` is on `origin`. CI runs only on pushes to `main` and on PRs, so opening a
PR is what gets the CI signal on this branch.

**0a. Hostinger clean-up (needs hPanel; the connector can't delete files):**
- Delete `public_html/.ops/`. It holds deploy scripts, logs and probe files; it is web-denied but should go.
- `~/novfora-deploy/` holds the build tree and the pre-upgrade code tarball. Keep it until you're happy with the
  release, then delete it.
- The `dev` site cron (`5TWVODRZAC`) uses `cd …/dev/public && php artisan …`. There is no `artisan` in `public/`,
  so it likely never runs. Point it at `/usr/bin/php …/dev/artisan schedule:run` if the dev site matters.

**1. Release run, once the security slice is merged:**
1. Bump `config/app.php` to `1.4.0`.
2. Run `scripts/build-release.sh`, then `verify-release.sh` (expect `RELEASE_VERIFY=PASS`).
3. Confirm `modules/novfora/populate` is **absent** from the zip. It is a junction to the private Populate repo;
   never commit or ship it.
4. Add `[1.3.0]` and `[1.4.0]` sections to `CHANGELOG.md`. Neither version has one; the security entries
   currently sit under Unreleased.
5. Tag locally; you push.

**2. Linear was reconciled on 2026-10-29:**
- NOV-107–112, 114, 116 and 124–127 plus NOV-135 are now **Done**, each with a merge/SHA/ADR/review comment.
- The July discoveries are filed as NOV-157 to NOV-161, and the dependency advisories as NOV-162.
- NF-01 to NF-05 (NOV-144 to NOV-148) and NOV-162 are **Done** as of 2026-10-30 (merged in PR #52 and deployed),
  each with a deploy comment. NOV-165 (installer cron line) is Done (PR #53).
- NOV-140 and NOV-143 (the private Populate plugin, E6) have been **In Review since 2026-07-02**. That's your call,
  since the plugin lives outside this repo.

**3. Open product decisions (parked, not guessed):**
- The default for self-upgrade auto-apply (E7): `off`, `security-only` or `all-patch`. The spec recommends
  security-only, chosen at install time.
- Carried from v1.3: **U8**, the imported-username revert (ADR-0106), and **U18**, Turnstile fail-open (ADR-0107).

**4. Cloud-session gotchas:**
- `composer install` can't reach the github.com API; seed `phpstan/phpstan` from git (see the Second Brain gotcha).
- `git push` returns 403 ("Resource not accessible by integration") whenever the Claude GitHub App lacks write
  access to `getnovfora/novfora`. Fix it in the App's installation settings on GitHub.
- The PHP file cache (`storage/framework/cache`) is shared between ad-hoc local servers. Run `php artisan
  cache:clear` when switching test databases, or stale ACL verdicts leak between them.

---

## 🏁 Release record — v1.3.0 SHIPPED (tagged + pushed; recorded 2026-07-17)

> Written during v1.4 Phase 0: v1.3.0 shipped without a morning report — this is the missing record. The
> stranded Phase 3A/3B session reports now live in `PROJECT-HISTORY.md` (moved there with the rest).

- **Tag `v1.3.0` = `4f5585e`**, pushed; `origin/main` **in sync** at `126e5f0` (the v1.3–v1.5 roadmap +
  admin-API/populate spec + build-prompts docs commit sits on top of the tag). `config/app.php` = `1.3.0`.
- **Phase 3A — foundation & hygiene:** **NOV-121** ◆ engine hygiene (last-plain-admin removal guard +
  delegation fan-out; ADR-0086/0087 amended) · **NOV-96** ◆ permission-aware UI contract (`Affordance` +
  `<x-action>` + route-level friendly-403; **ADR-0109**) · **NOV-122** CI completion (13 Dusk journeys wired,
  `route:clear` in CI, guzzle/psr7 audit bump, asset budget verified). Both ◆ slices apex-reviewed, GO.
- **Phase 3B — front-of-site redesign:** card-based board index (**NOV-90**), sm–md search entry (**NOV-92**),
  board/thread guest CTA via `<x-action>` (**NOV-93**), centered auth header (**NOV-94**), `x-ui.timestamp`
  (**NOV-95**) — all through the 3A contract, no new JS deps.
- **Phase 3C — engagement:** multi-quote basket (**NOV-100** U1) · follow tags + Watched home-loop
  (**NOV-101** U2) · announcement topic type with dismissible targeted banners (**NOV-102** U4).
- **Phase 3D — community:** ◆-lite profile wall with fenced status posts + mod queue (**NOV-91**) · inline
  approve/reject on held replies in-thread (**NOV-104** U6) · welcome email + new-member checklist
  (**NOV-123** onboarding-lite).
- **Release run + post-tag green-ups:** version bump + onboarding hot-path gate (`f86262d`); fail-soft layout
  widgets + cold-render budget (`44581db`); **two real bugs exposed by the newly CI-gated Dusk journeys fixed**
  (`86a4fca`, NOV-122's wiring paying off); installer-wizard Dusk timeouts (`6eabc40`); thread query-budget
  cache-warmth edge (`4f5585e`).
- **Residue:** 2 harness-timing Dusk journeys returned to **CI-pending** with tracking (`91b8984`) · parked
  product calls **U8 imported-username revert** (ADR-0106) and **U18 Turnstile fail-open posture** (ADR-0107)
  still await owner decisions · the old `F:\ForumGen` **Gemini API key revocation is unconfirmed**.

---

## ✅ VALIDATE-BEFORE-GO-LIVE (consolidated — carried from Phase 4/5 + enhanced-tier validation)

Scaffolded/disabled-by-default; unit-tested against fakes only. Enable + validate per the named ADR /
`docs/product/release-checklist-1.0.md`. (Full Phase-5 narrative → `PROJECT-HISTORY.md`.)

1. **Meilisearch** (ADR-0060) — **PROVEN 2026-06-19** against a live engine (no private-club leak held; degrades to
   DB on outage). Recommend `SCOUT_QUEUE=true` on Enhanced so a transient engine outage degrades on writes too.
2. **Reverb realtime** (ADR-0061/0062) — **PROVEN 2026-06-19** (id-only payload over a live socket; unauthorized
   subscriber 403 at `/broadcasting/auth`). Production WSS needs an nginx proxy → `127.0.0.1:8090`.
3. **Live Stripe** (ADR-0065 + P5.1) — real keys/webhook; grant only on `payment_status=paid`; add `invoice.*` /
   cancellation before auto-renewal. **Still deferred** (needs a Stripe account).
4. **OAuth / SAML** (ADR-0053–0056) — real apps; the no-merge rule + the **staff-2FA step-up** end to end. **Deferred.**
5. **Web Push** (ADR-0058) — VAPID; live push-service round-trip. **Deferred.**
6. **StopForumSpam submission** (ADR-0069) — optional; key + the content-privacy opt-in. **Deferred.**
7. **Load test at scale** (ADR-0045/0074) — k6/artillery on a real baseline + enhanced host; capture p50/p95/p99
   vs the SLOs; `EXPLAIN` the forum-listing sort. **Deferred.**
8. **Manual a11y** (ADR-0044) — contrast (1.4.3, incl. admin custom theme tokens) · keyboard nav + no focus traps
   (2.1.1/2.1.2) · visible focus (2.4.7) · reduced-motion (2.3.1) · live-region status (4.1.3) · a screen-reader +
   RTL visual pass on clubs/PMs/memberships. (`docs/architecture/accessibility.md`.) **Owner/QA.**
9. **PWA under a `/community/` subpath** (ADR-0078) — install prompt + SW registration scope + the blue-N icon on a
   real device/host (not machine-verifiable here).

**Redis cache/queue** path (DB 1 + `novfora-queue` worker) was also proven live 2026-06-19.

---

## 📌 Open follow-ups (deferred, not blocking)

- **Dusk in CI:** the 2 journeys skipped as harness timing (`91b8984`) were real bugs (NOV-184, NOV-185). They stay
  skipped on `main` until `fix/nov-184-185-browser-skips` merges; see the active task above.
- **Parked product calls (owner):** U8 imported-username revert vs the modern format rule (ADR-0106, recommendation
  on record) · U18 Turnstile fail-open vs the fail-closed default (ADR-0107, recommendation on record).
- **Gemini API key** committed in the old `F:\ForumGen\generate_forum.py` — revocation requested 2026-07-02,
  **not confirmed revoked**. The replacement script is env-only.
- **Group clone button on the live demo** — code correct on `main` (PR #43); suspect stale compiled-Blade /
  opcache on Hostinger, or the checked group not `type='custom'`. Next demo cycle: confirm deploy, `view:clear` +
  opcache reset, verify the group's `type` column.
- **`novfora:trust:recompute --user`** prints the generic summary, not the per-user reason (engine correct; print
  is terser). Small polish.
- **demo.novfora.com** still runs pre-v1.3 — the v1.3.0 upgrade (and v1.4.0 after it) goes via the cron
  auto-upgrade path, backup-first (both carry migrations; not assets-only).

---

## Orientation (short form — full detail in `CLAUDE.md` + `PROJECT-HISTORY.md`)

**NovFora** (name locked 2026-06-10, ADR-0026) — open-source (**Apache-2.0**), self-hosted forum/community platform;
**Laravel 13 + Livewire 4 + Alpine.js + Blade**, server-rendered, PHP 8.3 floor; MySQL 8 / MariaDB default,
PostgreSQL on Docker/VPS; Vite prebuilt assets (no host Node). **Two tiers from one codebase** (baseline shared PHP
host / enhanced Docker-VPS); WYSIWYG-first editor; phpBB-grade permission masks; strict clean-room.

**Status:** shipped **1.0.0 (GA)**, then **v1.2.0**, **v1.3.0**, **v1.4.0** (the "Creator Release"), the **v1.4.1**
security patch and the **v1.4.2** upgrade fix (tagged + published; records above). The private Populate plugin (E6a/E6b) lives in its own repo
`D:\novfora-populate`, junctioned at `modules/novfora/populate` — never committed here, never shipped.

**How we work:** Claude Code builds (plan-before-code per phase); Claude Cowork does knowledge work (no app code);
don't run both against the working tree at once; commit between handoffs. Two stages, gated.

**Working rules** (full in `CLAUDE.md`): strict clean-room · progressive enhancement (no Redis/queue/Reverb/Meili/S3
hard-dep — detect + degrade) · reversible migrations · security by default · tests with every feature · semver'd
module/theme API · conventional commits + ADRs · commit identity `Tommy Huynh <tommy@saturnhq.net>` + DCO `-s`, no
AI trailers · close the loop on Linear every cycle (states, comments, discoveries, blocked writes).

**Model & effort** (full in `CLAUDE.md §Model routing`): `ultracode` default — start at **Fable @ max** (apex),
downgrade as fit when work is pattern-replication. Fable @ max for permission/security/concurrency core, adversarial
reviews, spikes, API design; Opus 4.8 `xhigh`/`high` below the apex; Sonnet 4.6 for CRUD/scaffolding/breadth sweeps
(Explore sub-agents). Docker/native gates are free — verify with `pest`/`pint`/`phpstan`, not by re-reasoning. Never
re-read a file you just edited. Cap gate output (`tail`).
