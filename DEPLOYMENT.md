# Biobox backend CI and deployment status

**Deployment is not implemented or enabled.** The workflow runs CI only; it
does not upload artifacts, connect to production, or deploy on a push or manual
run. Use a feature branch and pull request to exercise it without deploying.
Do not treat this document or the presence of the workflow as approval to
convert or deploy production.

## Current blockers

- Production CLI and FPM run PHP 8.4.28. The root constraint `^8.1|^8.2|^8.3`
  includes PHP 8.4, but the committed lockfile does not: locked versions of
  `ezyang/htmlpurifier`, `lcobucci/clock`, and `openspout/openspout` reject
  PHP 8.4. A fresh install fails without bypassing platform requirements.
- A local experiment with the Composer merge plugin enabled updated those
  packages and `spatie/simple-excel`; this included an OpenSpout major-version
  change and was not committed. A fresh two-stage install, production install,
  and platform checks succeeded with an unchanged experimental lockfile on
  PHP 8.4.29; this does not establish application compatibility. Composer
  reported 248 advisories affecting 36 packages in that experiment. Assess
  compatibility and security advisories before selecting dependency changes.
- With the experimental lockfile on PHP 8.4.29, the existing feature test
  expected `/` to return 200 but received 302. The current PHPUnit/Collision
  combination also encountered PHP 8.4 deprecations. These issues must be
  fixed and `php artisan test` must pass before deployment.
- GitHub Actions and environment protection settings have not been verified.
  The Biobox frontend repository has no GitHub Actions workflow or runs to
  establish an existing deployment authentication method. The owner selected
  password SSH for a future backend pipeline; no credentials were requested or
  configured here.

CI is intentionally expected to fail at the locked dependency install until
the incompatibility is resolved. It tests the PHP 8.4 series using the latest
patch provided by `setup-php`, which may differ from production's 8.4.28.
CI validates Composer manifests, attempts a fresh plugin-free bootstrap followed
by the normal install, rejects lockfile changes, checks platform requirements,
and runs Laravel tests against in-memory SQLite. It also checks a production
dependency install if preceding checks pass. No platform requirements are
ignored.

## Production inspection (23 December 2026)

- Nginx serves the frontend at `https://bioboxpharma.com/` and routes the
  backend under `/admin`, using `/var/www/backend/biobox/public` and
  `php8.4-fpm`. `https://bioboxpharma.com/admin/api/v1/products` returned 200
  without an API key; `/admin` returned 302 and `/admin/api/healthz` returned
  404. There is no verified release-identifying health endpoint.
- The live application is a directory, not a release symlink. Its Git HEAD is
  the repository's `90cf15b`, and a tracked-file status check reported no
  changes. Generated and ignored files exist on the server and require separate
  preservation; a raw byte comparison is affected by line-ending normalization.
- `public/storage` and `storage/app/public` are separate directories. A
  read-only comparison found 1,654 and 1 files respectively, with no overlapping
  file paths at inspection time. Recheck immediately before any conversion.
  `public/themes` and `public/vendor/core` also contain generated assets.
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
  free on the filesystem at inspection. Transfer and server-side dependency
  installation timings have not been measured.

## Backup and rollback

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
release-based rollback procedure yet. Before conversion, agree on a new
maintenance window, stop or otherwise quiesce application writes with explicit
approval, take and restore-test a consistent full backup outside release
directories, and document a tested recovery procedure for code, environment,
all upload trees, generated assets, and database. Do not overwrite or merge
conflicting upload files without the owner's decision. An application backup
is not a system snapshot.

## Requirements before enabling deployment

1. Resolve the PHP 8.4 dependency and test failures and assess the dependency
   advisories. Verify a fresh install and unchanged lockfile, including plugins,
   with both development and production dependencies.
2. Verify GitHub repository settings and configure a `production` environment
   restricted to `main` with required reviewer approval. Configure the exact
   variables and secrets required by the future workflow there; none are used
   by the current CI-only workflow. For the selected password authentication,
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
