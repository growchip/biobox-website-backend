# Biobox backend CI and deployment status

**Deployment is not implemented or enabled.** The workflow runs CI only; it
does not upload artifacts, connect to production, or deploy on a push or manual
run. Use a feature branch and pull request to exercise it without deploying.
Do not treat this document or the presence of the workflow as approval to
convert or deploy production.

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
  before enabling deployment; a coordinated framework and Botble migration is
  needed and must be tested separately.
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
  password SSH for a future backend pipeline; no credentials were requested or
  configured here.

CI tests the PHP 8.4 series using the latest
patch provided by `setup-php`, which may differ from production's 8.4.28.
CI validates Composer manifests, attempts a fresh plugin-free bootstrap followed
by the normal install, rejects lockfile changes, checks platform requirements,
and runs Laravel tests against in-memory SQLite. It also checks a production
dependency install and audits locked production dependencies if preceding
checks pass. The audit currently fails on the unresolved advisories above.
No platform requirements are ignored.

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
- The live application is a directory, not a release symlink. Its Git HEAD is
  the repository's `90cf15b`, and a tracked-file status check reported no
  changes. Generated and ignored files exist on the server and require separate
  preservation; a raw byte comparison is affected by line-ending normalization.
- `public/storage` and `storage/app/public` are separate directories. A
  read-only comparison found 1,654 and 1 files respectively, with no overlapping
  file paths at inspection time. Recheck immediately before any conversion.
  `public/themes` and `public/vendor/core` also contain generated assets.
  The server has ignored, writable translations under `lang/hi`, `lang/hi.json`
  and `lang/vendor`; application code can create more locales. Preserve these
  separately from the tracked `lang/en` files when designing releases.
- The `www-data` FPM pool can read the existing environment file and write the
  storage and bootstrap cache roots. The environment file was world-readable;
  review its permissions in a separately approved production change.
  `APP_DEBUG` was false at inspection. No configuration was changed.
- FPM OPcache timestamp validation was enabled. The installed reload mechanism
  is `systemctl reload php8.4-fpm`; it affects the shared PHP-FPM service, not
  only Biobox. No reload was performed.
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
- The live directory also contains pre-existing archives and SQL dumps that
  must not be moved or modified. A release conversion cannot safely rename
  the whole live directory. The inspected Nginx configuration contains
  multiple backend-specific paths, while its ACME challenge also uses the
  existing directory; any conversion must preserve the challenge path and
  separately approve, test and reload the shared Nginx service.

## Backup and rollback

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

No conversion, activation, or rollback was performed, and there is no
release-based rollback procedure yet. Before conversion, confirm the approved
maintenance window is still open, obtain separate approval, and ensure the
backup remains an adequate recovery point for any subsequent writes. Document
and test recovery for code, environment, all upload trees, generated assets,
and database. Do not overwrite or merge conflicting upload files without the
owner's decision. An application backup is not a system snapshot.

## Requirements before enabling deployment

1. Assess and remediate the dependency advisories, and verify application
   behavior on the production PHP patch and with representative data.
2. Verify GitHub repository and `main` branch protection settings. The owner
   requested automatic deployment without a protected environment, so configure
   the future workflow's variables and secrets at repository scope; none are
   used by the current CI-only workflow. For the selected password authentication,
   use `SSH_ASKPASS_REQUIRE=force`, `PreferredAuthentications=password`,
   `PubkeyAuthentication=no`, `StrictHostKeyChecking=yes`, a pinned
   `known_hosts`, and `ServerAliveInterval=30`. Do not use `BatchMode` or
   `sshpass`, or expose the password in arguments or logs.
3. Design and test the initial release-layout conversion against the actual
   Biobox paths, generated assets, upload trees, permissions and public routes.
   Link shared `.env` and storage before Artisan commands, preserve hidden
   files, and never run automatic migrations.
4. With separate explicit approvals, prepare a consistent backup and conversion,
   implement and test the production scripts, verify public API, admin and
   representative uploads/assets, then deliberately test activation and
   rollback. Verify the shared FPM reload and public health checks after both.
   Do not assume a rollback restores shared storage or database changes.
