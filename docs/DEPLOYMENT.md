# Deployment — Preproduction & Production

## Restaurant submission idempotency release — 2026-11-26

This is a COMPLET release. Capture `regression:snapshot --json` before deployment, deploy the committed revision to preproduction, run the forward-only nullable unique `restaurant_submissions.submission_token` migration, clear/rebuild caches, and run the targeted `PublicRestaurantSubmissionTest`. Validate with a synthetic address that a repeated identical multipart POST produces one restaurant, one submission and one verification e-mail; validate the Filament user label through the dedicated test administrator. Finish with `composer test:regression` using the snapshot ID. Do not run this release against production without explicit authorization.

## Principles
- No Docker.
- Deploy preproduction over SSH using Git directly on the server; rsync is not the primary deployment method.
- Apache DocumentRoot must point to Laravel's `public/` directory.
- The Git checkout must live outside any publicly accessible directory.
- Never expose project root, `.env`, `storage`, legacy dumps, SSH material or Git metadata through the web server.
- Production/preproduction secrets live in server-side environment configuration, never Git.
- Do not deploy to production until the production cutover plan is explicitly approved.

## P0 front-controller SEO release — 2026-12-07

This is a **COMPLET** release. Reproduce the current failure with `composer test:seo-structural` against preproduction before deployment, capture the required regression snapshot immediately before updating the checkout, deploy only the committed `develop` revision to preproduction, clear/rebuild Laravel caches (no migration), run the targeted PHP tests and public Playwright test on desktop and mobile, then run `composer test:seo-structural` and `composer test:regression` with the snapshot run ID. The production checkout and data remain untouched until separately authorised.

The structural HTTP SEO gate is mandatory immediately before **every** production promotion, regardless of MICRO/FAST/COMPLET classification, and immediately after each production deployment. It is non-destructive and runs against the real public production host; a failure blocks promotion or completion.

If a future authorised production deployment of this isolated release must be rolled back, first record the deployed SHA and public `.htaccess` checksum. Revert only the P0 commit (no migration, reseed, import, data repair or database restore), deploy that revert through the normal Git path, clear/rebuild caches, and rerun the structural HTTP gate plus the relevant regression checks. Do not use this plan to undo unrelated work or as permission to alter production now.

### Isolated production promotion prepared on 2026-12-07

The audited production checkout is detached at `9df5185725b3ac751d39a952d16c01dfe4b09315`, whereas validated preproduction is `65fd63a46045a58d97ee0d500b8e4611ae5ec460`. Do **not** merge `develop` or reset the production checkout. After explicit production authorisation only, create a dedicated branch from that exact production SHA and cherry-pick, in order, `ae34867` (`fix(seo): canonicalize direct front controller URLs`) and `65fd63a` (`test(seo): isolate front controller rewrite sentinel`) with `-x`. Inspect every conflict and the resulting full diff; no other `develop` commit is a dependency of this P0 correction. Before touching the checkout, record its SHA and `.htaccess` SHA-256, capture the production regression snapshot, then deploy the reviewed branch without migration or data operation, clear/rebuild caches, and run the structural gate immediately. The rollback is the inverse, isolated revert of those two cherry-picks followed by the same public checks.

## Git Strategy
- Remote repository: private GitHub repository at `git@github.com:pamayo91/top-halal-v2.git`.
- Codex workstation remote URL: `git@github-tophalal-codex:pamayo91/top-halal-v2.git`.
- Preproduction server remote URL: `git@github-tophalal:pamayo91/top-halal-v2.git`.
- `main`: stable branch for future production-ready code.
- `develop`: preproduction integration branch.
- `feature/...`: temporary branches for significant work; merge into `develop` only after validation.
- Codex workflow: edit code, run targeted local tests, commit, push to GitHub, SSH to preproduction, pull `develop`, run deployment steps, then validate preproduction with browser/Playwright.
- A preproduction revision considered valid for production must always be
  reachable from `origin/develop` before validation is accepted. Never retain
  durable development commits only in the server checkout: the mandatory order
  is local commit, GitHub push, then preproduction pull/deployment. Before a
  production-readiness audit, verify `git merge-base --is-ancestor HEAD
  origin/develop` and `git rev-parse HEAD = git rev-parse origin/develop`.

## Required Manual GitHub Actions
- Confirm whether branch protection is desired for `main` and `develop`.
- Confirm who may merge `develop` into `main`; production promotion must stay explicit.

## Change validation levels

Classify the effective change after inspecting the code and before choosing the validation strategy. `docs/DECISIONS.md` D045 is the reference: the level depends on risk and impact radius, not line count; use the lowest sufficient level, upgrade as scope grows, and choose the higher level if uncertain.

| Level | Required validation | Snapshot and complete gate |
| --- | --- | --- |
| MICRO | Inspect the diff; run syntax/build checks only when applicable; verify the changed surface. A public visual change requires a real browser check at the relevant breakpoint, including console/network errors. Check desktop and mobile when responsive, and one additional page only if it uses the same shared component. | Not required by default. Do not run `regression:snapshot` or `composer test:regression` by habit. Documentation-only work requires no runtime deployment or application test. |
| FAST | Inspect the diff; run targeted unit/Feature tests for server logic; build Vite when assets change; validate the affected preproduction journey with targeted Playwright or a browser check; inspect relevant Laravel and browser errors. | Conditional only when the discovered impact requires promotion to COMPLET validation (transversal/global/sensitive or inadequately bounded risk). |
| COMPLET | Inspect the diff; run targeted domain tests plus appropriate PHP/Feature, frontend build and Playwright/E2E coverage; validate preproduction and inspect Laravel plus browser console/network errors. | Mandatory: capture the pre-deployment snapshot, then run `composer test:regression` after deployment with its run ID. A failure blocks completion. |

The complete gate retains all its existing checks when it is run: PHP sentinels, database/media/storage/relationship integrity, HTTP 500s, Playwright public sentinels, browser console/network failures and new Laravel exceptions. It never replaces targeted validation.

## Target deployment flow
1. Classify the effective change under the levels above before selecting tests or deployment actions.
2. For COMPLET work, before updating Git or running migrations, run `artisan regression:snapshot --json` and retain its `run_id` outside Git for this deployment. Do not take a snapshot for MICRO; FAST takes one only when promoted to COMPLET validation.
3. SSH to preproduction using the saved alias `top-halal-preprod` and enter the non-public application directory.
4. `git fetch --prune` and update the working tree from `origin/develop`.
5. `composer install` when dependencies changed; use the preproduction-safe flags decided after server audit.
6. Run Laravel migrations when needed, with preproduction safeguards.
7. Build frontend assets when needed. Run `/opt/alt/php84/usr/bin/php artisan filament:assets` after Composer install (and before any BO validation) on both preproduction and production: Filament CSS, JavaScript and fonts are vendor-published and are not part of Vite's `public/build/` output.
8. Run Laravel optimization/cache commands appropriate for preproduction.
9. Restart queue workers when workers exist and code affecting jobs changed.
10. Clear the route cache whenever `routes/` changes; this project contains closure routes and must not route-cache them. Run health checks and the level-appropriate targeted smoke/E2E validation against the preproduction URL.
11. For COMPLET work, run `composer test:regression` from the workstation after deployment with `PREPROD_REGRESSION_SNAPSHOT_ID` set to that pre-deployment run ID. It blocks on count losses introduced during this deployment, dynamic database/media/relation integrity failures, HTTP 500, Playwright console/network failures or new Laravel exceptions.
12. If the validation required by the selected level fails, stop and fix before considering deployment complete.

## Contact anti-spam release

This is a COMPLET release. Capture the required regression snapshot before deployment, deploy the committed `develop` revision to preproduction, run the forward-only contact fingerprint migration once, clear/rebuild application caches and restart the finite queue worker on its next Cron run. Run the targeted Contact Feature tests, then browser validation desktop/mobile using a genuinely delayed form submission and finish with `composer test:regression` using the captured snapshot ID. Inspect `storage/logs/contact-antispam-*.log` only as aggregate outcomes; do not export or commit it. Production deployment remains subject to explicit owner authorization.

## Frontend build and test safety

The preproduction SSH environment has no Node.js executable in PATH. After the Git deployment, build Vite assets with the approved workstation runtime and copy only the resulting `public/build/` artifacts to the exact preproduction `public/build/` directory; copy the *contents* (including `manifest.json`) into that exact directory, rather than nesting a `build/` directory or leaving an older manifest in place. Do not copy source files or secrets.

### Filament assets

Filament back-office CSS, JavaScript and fonts are vendor-published files under `public/css/filament/`, `public/js/filament/` and `public/fonts/filament/`. They are intentionally ignored by Git but must remain physically present because Apache serves them directly. Regenerate them with `/opt/alt/php84/usr/bin/php artisan filament:assets` after every Composer install and before validating the back office; this is a mandatory deployment step, not a Vite build substitute.

Before running `artisan test` on preproduction, run `artisan optimize:clear` first so PHPUnit’s SQLite testing configuration is not shadowed by the cached preproduction configuration. Recreate the configuration, route and view caches after the test run. Never run database-migrating tests against a cached preproduction configuration.

## SEO structural deployment addition
After approval to deploy this release to preproduction, run the explicit PHP 8.4 Artisan commands in this order: `migrate --force`, `redirects:import-htaccess`, `redirects:audit`, then application cache commands. Do not move content redirects back to Apache; only preserve the existing host/HTTPS rules. Validate representative exact, regex and query redirects plus sitemap, robots, 404 and a restaurant aggregate-rating page in Playwright before promotion.

## Public commune-search reference

After the `commune_references` migration, run `/opt/alt/php84/usr/bin/php artisan communes:sync-reference --no-interaction` once. It reads only the tracked local TSV and writes the local search reference; it does not access WordPress, alter restaurants or create SEO pages. A new official millésime requires the reviewed TSV update followed by `communes:sync-reference --fresh`.

## Future Automation
Create `scripts/deploy-preprod.sh` after the server audit confirms final paths, PHP/Composer locations, Node/npm needs, worker manager and Apache setup. The script should automate the target deployment flow without embedding secrets.

## Preproduction GitHub Deploy Key
- Key location on preproduction: `~/.ssh/top-halal-v2-github-deploy`.
- Public key generated: yes.
- Private key handling: remains only on the preproduction server and must never be committed or displayed.
- GitHub status: read authentication tested successfully through the `github-tophalal` SSH alias.

## Codex Workstation GitHub Key
- Key location on workstation: `~/.ssh/top-halal-v2-github-codex-write`.
- Private key handling: remains outside the repository and must never be committed or displayed.
- GitHub status: write authentication tested successfully through the `github-tophalal-codex` SSH alias.

## Server Audit Findings
- Audit artifact: `docs/generated/server-audit.txt`.
- Server host reported by audit: `belette.o2switch.net`.
- Default `php` in SSH PATH: PHP 8.1.34, not acceptable for Laravel 13/PHP 8.4 commands.
- PHP 8.4 binary: `/opt/alt/php84/usr/bin/php`.
- Composer works when invoked explicitly with PHP 8.4: `/opt/alt/php84/usr/bin/php /usr/local/bin/composer`.
- Required PHP 8.4 extensions for Laravel bootstrap are enabled.
- Le module `opcache.so` est présent pour PHP 8.4, mais il n'est pas chargé par le CLI (`php -m`/`php -i`). Le compte de déploiement ne peut pas confirmer ni modifier le SAPI web : activer/vérifier OPcache auprès de l'hébergement avant une mise en production, sans tenter une activation CLI isolée.
- Composer 2.10.2 and Git 2.48.2 are available.
- MariaDB client is 11.4.13.
- Node/npm are not available in SSH PATH.
- Apache control binary is not visible to the deployment user.

## PHP Command Policy
Use `/opt/alt/php84/usr/bin/php` explicitly for Composer, Artisan, tests, deployment scripts and Cron until the server PATH/default PHP is safely aligned with PHP 8.4.

## Restaurant location schema release

The simplified restaurant-location release includes a destructive-schema-only migration: it drops the obsolete geocoding/qualification columns but does not alter `address` or any structured address/GPS value. Deploy the code first, run `migrate --force` once, then run the complete preproduction regression gate. Do not run any legacy enrichment, restore or import command as part of this deployment.

## Favicons release

## Tab favicon clarity correction

This is a FAST preproduction-only asset release. Deploy the updated default PNG and ICO pack, run favicons:sync-ico so an existing persistent ICO override survives the deployment, clear application caches, then verify the active versioned 16 and 32 px responses, the direct /favicon.ico response and the shared head on the home, a city and a restaurant page. Confirm in a fresh Firefox profile when available that Firefox uses the new tab artwork rather than a stale cached icon. Do not alter existing BO overrides, Apple Touch or Android files, and do not promote to production without separate authorization.

This is a FAST release with no migration or Vite build. Deploy the committed develop revision to preproduction, run favicons:sync-ico to initialize or retain persistent active files without transforming them, clear/rebuild application caches and run FaviconSettingsTest with PHP 8.4. Using only the dedicated preproduction test administrator, validate Système > Réglages > Icône du site: the current 512px preview, one-file PNG 512 × 512 modal and rejection of a wrong-dimension PNG. Exercise replacement only in an isolated test context, then keep the six existing preproduction files active. Verify /, one city page and one restaurant page; inspect unique head declarations, the stable 512px icon URL, manifest, MIME types, browser console and network errors. Do not deploy to production without separate authorization.

## GA4 configuration release

This FAST release has no migration, dependency, Vite build or public asset change. Deploy the committed `develop` revision to preproduction, run the targeted `AnalyticsSettingsTest` with PHP 8.4, clear and rebuild application caches, then validate the `/admin/settings` Analytics section using only the dedicated test administrator. Use a synthetic valid Measurement ID only; save, reload, change and disable it, then restore the disabled/empty default state. Confirm on a representative public page that neither Google scripts, requests nor Analytics cookies appear and that the public CSP remains unchanged. Do not deploy this configuration-only release to production without separate authorization.

## Analytics consent release

This FAST release changes public Blade, Vite JS and CSS but has no migration, dependency, GA4 loader or CSP change. Build the public Vite assets, deploy the committed `develop` revision and matching build assets to preproduction, then run the targeted `AnalyticsSettingsTest` with PHP 8.4 and the desktop/mobile `analytics-consent.spec.ts` Playwright check with the dedicated test administrator only. The test may temporarily use a synthetic valid ID and must restore the exact prior settings. Verify configured/unconfigured, unknown/granted/denied and malformed cookie states; confirm the cookie’s first-party attributes, fixed banner without horizontal overflow, keyboard dialog/focus return, no console/network error, and no Google request/cookie/global in every state. Do not deploy to production without separate authorization.

## GA4 basic-loader release

This is a COMPLET release: it changes the public CSP and a global loader which conditionally contacts a third party. Before deployment capture `regression:snapshot --json`; deploy the committed `develop` revision and matching Vite assets to preproduction. Run targeted PHP tests, build Vite, run the desktop/mobile loader E2E journey with a synthetic ID only, then execute `composer test:regression` with the captured run ID. Verify unknown/denied/unconfigured make zero Google requests and globals; granted makes exactly one `gtag.js` request and one queued `page_view`, with `page_location` stripped of query/fragment. Inspect CSP errors, GA cookies, console/network, LCP/CLS and consent withdrawal. Restore the previous preproduction settings. No production deployment is permitted without a separate authorization.

## GA4 production activation

After an explicit production authorization, promote the validated revision and matching Vite assets to `main`, without changing the GA4 architecture. Configure the existing production settings only after the deployed code is verified: save the Measurement ID outside Git, then enable Analytics. In fresh browser contexts, verify unknown, denied, granted, withdrawal and a query URL; inspect cookies, CSP, console/network and the five public page families. Confirm collection in GA4 Realtime or DebugView when an authenticated Google session is available; never leave debug mode enabled. No business events, GTM or Enhanced Measurement configuration is part of this activation.

## Administrative geographic pages release

Deploy the application code and run the two forward-only migrations for `city_seo_pages.city_code` and the `restaurants(status, city_code)` index. They do not rewrite restaurant geography or query the legacy database. Clear application caches before verification, then rebuild configuration and views. Validate a precise homonym city, its noindex disambiguation page, a suffixed city/department collision, Paris, a department, a region, Corse, a DOM page and `/sitemap.xml`; finish with the complete workstation `composer test:regression` gate.

## Nearby city-linking release

After deploying this release to preproduction, run the forward-only `city_reference_points` migration, then `/opt/alt/php84/usr/bin/php artisan city-reference-points:sync` once. The command makes one explicit maintenance request to the official French commune API and writes only local reference points for published V2 city pages; it neither reads legacy WordPress nor changes restaurant data. Clear application caches, rebuild the public assets and validate `/restos/marseille`, `/restos/paris`, `/restos/lyon`, `/restos/ris-orangis`, a cross-department candidate, a homonym and a city with no eligible neighbour. Finish with the complete workstation `composer test:regression` gate.

## Current Validation Status
- PHP audit: passed for required PHP 8.4 extensions and Composer.
- Laravel bootstrap: generated by official Composer `create-project` for `laravel/laravel:^13.0`.
- PHP tests: passed in an isolated preproduction temp directory using `/opt/alt/php84/usr/bin/php artisan test`.
- Artisan command registration: `legacy:inventory` appears in `artisan list`.
- Preproduction clone: `develop` is cloned at `/home/meyo5199/top-halal-v2` and Composer dependencies are installed.
- Preproduction environment file: created server-side only with permissions `600`; secrets are not in Git or documentation.
- MariaDB application connection: `meyo5199_top_halal_v2` read/write verified with the dedicated app user.
- Legacy connection: points to existing `meyo5199_th` using dedicated SELECT-only user and prefix `tp_`; SELECT works and INSERT/UPDATE/DELETE/ALTER/DROP are denied.
- Laravel migrations: initial framework migrations ran only on the V2 database.
- Server verification: `artisan about`, `migrate:status`, `route:list` and PHPUnit passed under explicit PHP 8.4.
- Browser/Playwright preproduction validation: HTTPS desktop/mobile smoke passed against `https://dev.top-halal.fr/`.
- HTTP to HTTPS redirect: active.
- Preproduction indexing protection: `X-Robots-Tag: noindex, nofollow` and `robots.txt` disallow-all are active.
- Sensitive public path checks: `.env`, `composer.json`, `artisan`, `storage/`, `vendor/` and `.git/` are not publicly readable.

## Experimental editorial watch POC

This is a **COMPLET** change: it introduces a provider abstraction and a billable external integration, although its command does not mutate business data. Do not add a scheduler entry, a queue worker or a public route for it.

Before the first real preproduction run, set `OPENAI_API_KEY` only in the server-side `.env` (mode 600); do not put it in Git, a command line, logs or a report. Optionally set `OPENAI_EDITORIAL_MODEL`, `OPENAI_EDITORIAL_TIMEOUT`, `OPENAI_EDITORIAL_MAX_SEARCHES`, `OPENAI_EDITORIAL_MAX_OUTPUT_TOKENS` and `OPENAI_EDITORIAL_MAX_COST`. Then clear/rebuild Laravel configuration and run one bounded experiment through SSH:

```bash
cd /home/meyo5199/top-halal-v2
/opt/alt/php84/usr/bin/php artisan editorial:watch --hours=48 --extended-days=7 --limit=5 --min-score=75 --max-cost=1 --dry-run
```

The command may make a real billable API call even with `--dry-run`; it only writes private `storage/app/editorial-watch/*.json` and `*.md` reports. Inspect the report without copying credentials or raw authorization headers. Complete the pre-deployment snapshot, deployment, targeted Feature tests, one real CLI execution, and `composer test:regression` with the captured snapshot ID before declaring the POC DONE.

## Apache Layout
- Confirmed application path before first clone/deploy: `/home/meyo5199/top-halal-v2`.
- Confirmed Apache DocumentRoot after Laravel setup: `/home/meyo5199/top-halal-v2/public`.
- Current subdomain folder detected: `/home/meyo5199/dev.top-halal.fr.meyo5199.odns.fr`.
- The DocumentRoot has not been changed yet.
- `.env`, database dumps, uploads awaiting migration, SSH keys, API keys, passwords and Git metadata must never be web-accessible.

## Cron
Laravel scheduler runs through this server Cron entry every minute:

```cron
* * * * * cd /home/meyo5199/top-halal-v2 && /opt/alt/php84/usr/bin/php artisan schedule:run --no-interaction >> /home/meyo5199/top-halal-v2/storage/logs/scheduler.log 2>&1
```

## Production operating Cron

Production uses the same finite, lock-protected worker model, with paths rooted
at `/home/meyo5199/top-halal-v2-prod`. Register each of these entries once in
the production account's user crontab: scheduler every minute, the queue worker
every minute, and the delivery-history retention at 03:05. The scheduler only
owns verification cleanup; the retention command remains separate and must not
be duplicated in `routes/console.php`. Keep SMTP credentials exclusively in
the encrypted BO setting. `prod-preview.top-halal.fr` is an application-level
301 to the canonical production URL, while `dev.top-halal.fr` remains separate.

## Queue worker

Preproduction is hosted on o2switch mutualised and has no persistent Supervisor/systemd worker. Use the user Cron every minute instead, with a non-blocking `flock` lock so overlapping runs cannot process a job twice:

```cron
* * * * * /home/meyo5199/top-halal-v2/scripts/run-queue-worker-cron.sh >> /home/meyo5199/top-halal-v2/storage/logs/queue-worker.log 2>&1
```

The executable script first reconciles tracked delivery-history rows whose database job has disappeared, then uses `/opt/alt/php84/usr/bin/php artisan queue:work database --queue=default --stop-when-empty --tries=4 --timeout=75 --sleep=1 --no-interaction` behind `/usr/bin/flock -n`. `config/queue.php` sets database `retry_after=90`, leaving a 15-second safety margin above the worker timeout. New transactional mailables and notifications define their own progressive `30,120,300`-second backoff arrays; Laravel 13 serialises these into queue payloads. Do not run a permanent worker for this setup.

The worker script resolves its application directory from its own location. It may therefore be used unchanged by the production Cron at `/home/meyo5199/top-halal-v2-prod/scripts/run-queue-worker-cron.sh`; do not copy the preproduction path into a production Cron entry.

## Transactional email
- Keep SMTP settings server-side / encrypted in the V2 settings; do not put credentials in Cron or logs.
- The BO SMTP test remains synchronous and bypasses the queue. Site transactional messages use the Cron-drained database queue.
- Inspect failures with `artisan queue:failed`; do not paste message content or credentials into deployment logs.

## Delivery-history retention

Keep this daily preproduction Cron entry alongside the queue-worker Cron. It deletes only `cancelled` and `expired` e-mail history records older than 60 days; it never removes sent or failed audit records:

```cron
5 3 * * * cd /home/meyo5199/top-halal-v2 && /opt/alt/php84/usr/bin/php artisan emails:purge-delivery-logs --days=60 --no-interaction >> /home/meyo5199/top-halal-v2/storage/logs/queue-worker.log 2>&1
```

Audit a pending purge without deletion using `artisan emails:purge-delivery-logs --days=60 --dry-run`.
