# Biobox backend CI and deployment status

**Deployment is implemented and tested manually, but not enabled on GitHub.**
On a push to `main`, the workflow is designed to deploy only after CI passes.
Pull requests and manual runs run CI only. The initial production release
layout was configured, and the deployment scripts were tested against it.
GitHub-hosted CI, password authentication and the complete GitHub deployment
job have not been tested. Nothing has been pushed.

## Current blockers

- The updated lockfile passed a fresh two-stage install, production install,
  platform checks, and tests in an isolated PHP 8.4.28 / Composer 2.8.12
  environment. This is not a full production compatibility test. The update
  includes an OpenSpout major-version change; automated tests cover CSV/XLSX
  import pagination and XLSX template export, but not every spreadsheet format
  or application workflow.
- After compatible dependency updates, Composer audit reported 43 advisories
  affecting six production packages on 23 December 2026, including critical
  advisories in Laravel and the Symfony PSR-7 bridge. A full update is blocked
  by the Laravel 10, Passport, Carbon and Predis constraints. Remediate these
  with a coordinated framework and Botble migration. At the owner's request,
  the CI audit reports advisories but does not block deployment. Critical
  vulnerabilities remain and accepting that risk does not remediate them.
- An isolated Laravel 12 migration experiment resolved all reported production
  Composer advisories and passed basic spreadsheet, personal-token login and
  OAuth password-grant tests using synthetic SQLite data. It required Botble
  compatibility changes and has not been applied to this repository. Those
  checks do not establish compatibility with the installed admin, plugins,
  production database or existing users and credentials.
- GitHub Actions are enabled, but a request to read the `production`
  environment returned HTTP 404, so its existence and protection settings
  have not been verified.
  The owner requested automatic deployment on pushes to `main` without a
  protected environment or deployment reviewer. As of 23 December 2026,
  GitHub reported that `main` was not protected. Anyone with push access
  could therefore trigger deployment once CD is enabled.
  The Biobox frontend repository has no GitHub Actions workflow or runs to
  establish an existing deployment authentication method. The owner selected
  password SSH for the backend pipeline; no credentials were requested or
  configured here.

CI tests the PHP 8.4 series using the latest
patch provided by `setup-php`, which may differ from production's 8.4.28.
CI validates Composer manifests, attempts a fresh plugin-free bootstrap followed
by the normal install, rejects lockfile changes, checks platform requirements,
and runs Laravel tests against in-memory SQLite. It also checks a production
dependency install and audits locked production dependencies if preceding
checks pass. The audit is informational and reports failures as a warning,
including an inability to complete the audit. No platform requirements are
ignored.

The test bootstrap rejects a cached Laravel configuration and forces its
database to in-memory SQLite. Because `php artisan test` first boots the
Artisan process, invoke it only with a safe test environment: set `APP_ENV`
to `testing`, `DB_CONNECTION` to `sqlite`, `DB_DATABASE` to `:memory:`, and
clear `DATABASE_URL` before invoking Artisan. Do not run tests against
production. CI sets these values explicitly.

## Production inspection (23 December 2026)

- Nginx serves the frontend at `https://bioboxpharma.com/` and routes the
  backend under `/admin`, using `/var/www/backend/biobox/public` and
  `php8.4-fpm`. `https://bioboxpharma.com/admin/api/v1/products` returned 200
  without an API key; `/admin` returned 302 and `/admin/api/healthz` returned
  404. A release-identifying `/api/healthz` route has been added in source,
  but is not deployed or publicly verified. It requires a `.release-id`
  containing the 40-character commit SHA and returns 503 if it is absent or
  invalid. It bypasses the application's response cache.
- Before conversion, the live application was a directory with Git HEAD
  `90cf15b` and no tracked-file status changes. Generated and ignored files
  required separate preservation; a raw byte comparison is affected by
  line-ending normalization.
- `public/storage` and `storage/app/public` are separate directories. A
  read-only comparison found 1,654 and 1 files respectively, with no overlapping
  file paths at inspection time. Conversion rechecked for overlapping paths.
  `public/themes` and `public/vendor/core` also contain generated assets.
  The server has ignored, writable translations under `lang/hi`, `lang/hi.json`
  and `lang/vendor`; application code can create more locales. Preserve these
  separately from the tracked `lang/en` files when designing releases.
- The `www-data` FPM pool can read the existing environment file and write the
  storage and bootstrap cache roots. The environment file was world-readable;
  review its permissions in a separately approved production change.
  `APP_DEBUG` was false at inspection. Environment values were not changed;
  cached application filesystem paths were adjusted during conversion.
- FPM OPcache timestamp validation was enabled. The reload mechanism is
  `systemctl reload php8.4-fpm`; it affects the shared PHP-FPM service, not
  only Biobox. The shared Nginx and FPM services were reloaded during the
  approved initial conversion.
- Frontend and backend source contain matching hard-coded API-key values, but
  this does not verify the deployed frontend build. API-key middleware is
  commented out for the listed API routes, and the middleware logs key and
  header data if invoked. Review these risks separately; CI does not change
  authentication or production configuration.
- Composer 2.8.12 and rsync 3.2.8 were installed, with approximately 60 GB
  free on the filesystem at inspection. An approved temporary server-side
  test transferred 45.5 MB of tracked source in 7 seconds (19.4 MB on the
  wire), then installed production dependencies in 17 seconds without plugins
  or scripts and 5 seconds for the normal install. The lockfile remained
  unchanged, production platform checks passed, and the health route was
  registered. The test used a temporary, restricted MySQL account and empty
  database, not production data. The temporary account, database and files
  were removed. The production PHP CLI lacks SQLite, `intl` and `bcmath`;
  the isolated CI image includes them. No system packages were installed.
- After conversion, a source artifact for commit
  `f5c3cde5eeecdfb872fb83c6cf60475e46f4c114` transferred in 7 seconds;
  server-side dependency preparation took 39 seconds. The owner approved a
  deliberate activation and rollback. Both public checks passed: release
  identity (or the legacy 404), API, admin, and representative upload, theme,
  and admin asset. The active release was left as `initial`. Shared Nginx
  and FPM remained active after the test. The test used the existing SSH
  ControlMaster, not GitHub-hosted password authentication.
- The live directory also contains pre-existing archives and SQL dumps that
  must not be moved or modified. A release conversion cannot safely rename
  the whole live directory. The inspected Nginx configuration contains
  multiple backend-specific paths, while its ACME challenge also uses the
  existing directory. The approved conversion changed only the backend public
  paths and retained the ACME challenge path and original application directory.

## Backup and rollback

On 23 December 2026 a fresh backup was created at
`/var/backups/biobox-20261223T180413Z` under the same approved quiescence and
verification process described below. All 70 restored database tables matched
by row count and checksum; the extracted application archive matched its
contents. The backup is a point-in-time recovery point and does not include
writes made after the application was brought back online.

On 23 December 2026, during an approved maintenance window, a new backup was
created at `/var/backups/biobox-20261223T134342Z`. Biobox was placed in
maintenance mode, and the owner confirmed external and background writes were
stopped or absent. Nginx, MySQL and the shared PHP-FPM service stayed running.
The restricted backup directory contains the application archive, including
`.env`, both upload trees and generated assets, and a database dump. Existing
root-level archives and SQL dumps were excluded. Checksums and gzip integrity
were verified; the application archive was extracted and compared, and the
database dump was restored into a temporary database. All 70 restored tables
matched the source by row count and checksum. Temporary restore targets were
removed, maintenance mode was cleared, and the public API and admin returned
200. This is a point-in-time backup, not a system snapshot.

During the approved window, an application archive and MySQL dump were created
under `/var/backups/biobox-20261223T121552Z`, outside the application tree.
The archive includes `.env`, storage, `public/storage`, and generated
theme/admin assets; pre-existing root-level archives and SQL dumps were
excluded. Gzip integrity, required archive members, and database dump structure
were checked, and SHA-256 digests were computed. All 70 database tables
reported InnoDB.
The application remained online, so the file archive and database dump are
not guaranteed to be a mutually consistent recovery point. No restore was
rehearsed. A failed earlier attempt remains at
`/var/backups/biobox-20261223T121459Z` and is not a usable full backup.

The approved initial conversion switched Nginx to
`/var/www/backend/biobox-current`, which points to
`/var/www/backend/biobox-releases/initial`. The saved original Biobox Nginx
configuration is `/var/backups/biobox-conversion-7im4dIGm/nginx-before.conf`.
The original directory remains at `/var/www/backend/biobox`; it is not kept
in sync and retains its maintenance marker. Restoring it requires an approved
recovery plan that accounts for subsequent shared storage, asset, translation
and database writes. Do not overwrite or merge conflicting upload files without
the owner's decision. An application backup is not a system snapshot.

## Deployment configuration and remaining work

The workflow expects these **repository** settings under Settings → Secrets and
variables → Actions:

- Variables: `PROD_SSH_HOST` = `62.72.29.98` and `PROD_SSH_USER` = `root`.
  Both were configured and verified.
- Secrets: `PROD_SSH_PASSWORD` and `PROD_SSH_KNOWN_HOSTS`. The latter must
  contain the host's independently verified OpenSSH `known_hosts` entry.
  Neither secret was configured. Do not paste credentials into chat or trust
  an unverified `ssh-keyscan`.

Password authentication uses `SSH_ASKPASS_REQUIRE=force`,
`PreferredAuthentications=password`, `PubkeyAuthentication=no`, pinned host
keys, `StrictHostKeyChecking=yes` and `ServerAliveInterval=30`. It uses neither
`BatchMode` nor `sshpass`. GitHub-hosted authentication has not been tested.
There is no production environment or reviewer gate, as requested; `main`
was not branch-protected at inspection.

The intended layout is `/var/www/backend/biobox-current`, an absolute symlink
to a release under `/var/www/backend/biobox-releases`, with shared `.env`,
`storage`, separate `public-storage`, `themes`, `vendor-core`, `lang` and
Composer cache under `/var/www/backend/biobox-shared`. `lang/en` must match
the tracked release or staging fails. Both upload trees remain separate;
they are not merged. Assets, uploads, translations and database changes are
shared, so switching releases does not roll them back. The workflow never runs
automatic migrations or route/view caching.

The initial release has no health route; its rollback check expects a 404 for
that route, plus working API, admin and representative assets. A later rollback
expects the previous release's SHA from the health endpoint. If automatic
rollback fails, obtain approval and use a trusted SSH connection to run
`bash -s -- rollback <failed-release-id> <previous-absolute-release-path>`
with `.github/scripts/deploy.sh` as standard input. Then verify the public
health endpoint, API, admin and representative assets. The rollback script
reloads the shared PHP-FPM service; it does not restore shared files or data.
Restoring the original directory also requires recovering the intervening
shared writes, restoring Nginx configuration, clearing its old maintenance
marker and reloading Nginx. Use the verified backup if required; do not
overwrite newer uploads or database writes without a recovery decision.

To enable the workflow, configure both secrets, push the feature branch
yourself and use a pull request for CI-only validation. Review the unprotected
`main` branch and accepted advisory risks before merging: that merge triggers
the first GitHub-hosted deployment automatically. The configured password
account is root, so anyone able to modify the workflow and access its secrets
has broad server access.
