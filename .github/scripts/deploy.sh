#!/usr/bin/env bash
set -euo pipefail
umask 077

action=${1:?Missing action}
id=${2:?Missing release ID}
previous=${3:-}
root=/var/www/backend/biobox-releases
shared=/var/www/backend/biobox-shared
current=/var/www/backend/biobox-current
release="$root/$id"

fail() { echo "$*" >&2; exit 1; }
[[ "$id" =~ ^[0-9a-f]{40}-[0-9]+-[0-9]+$ ]] || fail 'Invalid release ID.'
[[ $(id -u) == 0 ]] || fail 'Deployment requires the inspected root SSH account.'

check_previous() {
    [[ "$previous" =~ ^/var/www/backend/biobox-releases/(initial|[0-9a-f]{40}-[0-9]+-[0-9]+)$ ]] || fail 'Invalid previous release.'
    [[ -d "$previous" && ! -L "$previous" ]] || fail 'Previous release is missing.'
}

case "$action" in
    preflight)
        [[ -L "$current" ]] || fail 'Release layout is not configured; do not deploy.'
        previous=$(readlink -f "$current")
        check_previous
        [[ ! -e "$release" && ! -L "$release" ]] || fail 'Release already exists.'
        [[ -f "$shared/.env" && -d "$shared/storage/app/public" && -d "$shared/public-storage" &&
           -d "$shared/themes" && -d "$shared/vendor-core" && -d "$shared/lang/en" &&
           -d "$shared/composer" ]] || fail 'Shared resources have not been prepared.'
        runuser -u www-data -- test -r "$shared/.env" || fail 'FPM cannot read shared environment.'
        for dir in storage storage/app/public storage/framework/cache/data storage/framework/sessions \
            storage/framework/views storage/logs public-storage themes vendor-core lang composer; do
            runuser -u www-data -- test -w "$shared/$dir" || fail "FPM cannot write shared $dir."
        done
        runuser -u www-data -- php -r 'exit(PHP_VERSION_ID >= 80400 && PHP_VERSION_ID < 80500 ? 0 : 1);' || fail 'PHP 8.4 is required.'
        systemctl is-active --quiet php8.4-fpm || fail 'PHP-FPM is not active.'
        [[ $(systemctl show php8.4-fpm -p CanReload --value) == yes ]] || fail 'PHP-FPM cannot reload.'
        grep -Fq '/var/www/backend/biobox-current/public' /etc/nginx/sites-available/bioboxpharma.com || fail 'Nginx does not use the release layout.'
        command -v composer >/dev/null || fail 'Composer is unavailable.'
        command -v rsync >/dev/null || fail 'rsync is unavailable.'
        printf '%s\n' "$previous"
        ;;
    create)
        [[ -L "$current" && -d "$root" ]] || fail 'Release layout is not configured.'
        mkdir -m 0755 "$release"
        ;;
    prepare)
        check_previous
        [[ $(readlink -f "$current") == "$previous" && -d "$release" && ! -L "$release" ]] || fail 'Release or current pointer changed.'
        for path in .env storage public/storage public/themes public/vendor/core .release-id; do
            [[ ! -e "$release/$path" && ! -L "$release/$path" ]] || fail "Unexpected artifact path: $path"
        done
        [[ -d "$release/lang/en" ]] || fail 'Tracked default translations are missing.'
        diff -qr "$release/lang/en" "$shared/lang/en" >/dev/null || fail 'Tracked and shared English translations differ; reconcile before deployment.'
        rm -r -- "$release/lang"
        mkdir -p "$release/public/vendor" "$release/bootstrap/cache"
        ln -s "$shared/.env" "$release/.env"
        ln -s "$shared/storage" "$release/storage"
        ln -s "$shared/public-storage" "$release/public/storage"
        ln -s "$shared/themes" "$release/public/themes"
        ln -s "$shared/vendor-core" "$release/public/vendor/core"
        ln -s "$shared/lang" "$release/lang"
        printf '%s\n' "${id%%-*}" > "$release/.release-id"
        chown -R www-data:www-data "$release"
        runuser -u www-data -- test -r "$release/.env" || fail 'FPM cannot read environment.'
        runuser -u www-data -- test -w "$release/bootstrap/cache" || fail 'FPM cannot write bootstrap cache.'
        cd "$release"
        before=$(sha256sum composer.lock | cut -d ' ' -f1)
        for stage in bootstrap normal; do
            if [[ "$stage" == bootstrap ]]; then
                args=(--no-plugins --no-scripts)
            else
                args=()
            fi
            if ! timeout 600s runuser -u www-data -- env HOME="$shared/composer" COMPOSER_HOME="$shared/composer" COMPOSER_MIRROR_PATH_REPOS=1 \
                composer install --no-dev --no-interaction --prefer-dist --no-progress --optimize-autoloader "${args[@]}" > "$release/composer-$stage.log" 2>&1; then
                fail "Composer $stage failed; inspect $release/composer-$stage.log on the server."
            fi
            [[ "$before" == "$(sha256sum composer.lock | cut -d ' ' -f1)" ]] || fail 'Composer changed composer.lock.'
        done
        timeout 120s runuser -u www-data -- env HOME="$shared/composer" COMPOSER_HOME="$shared/composer" composer check-platform-reqs --no-dev > "$release/composer-platform.log" 2>&1 || fail 'Production platform check failed.'
        runuser -u www-data -- test -r "$release/public/index.php" || fail 'FPM cannot read the release.'
        if ! unreadable=$(runuser -u www-data -- find "$release" \
            \( -name composer-bootstrap.log -o -name composer-normal.log -o -name composer-platform.log \) -prune \
            -o -type f ! -readable -print -quit); then
            fail 'Could not verify release file permissions.'
        fi
        [[ -z "$unreadable" ]] || fail "FPM cannot read release file: $unreadable"
        echo 'Release prepared.'
        ;;
    activate|rollback)
        check_previous
        [[ -L "$current" ]] || fail 'Current release pointer is missing.'
        actual=$(readlink -f "$current")
        if [[ "$action" == activate ]]; then
            [[ "$actual" == "$previous" && -d "$release" && ! -L "$release" ]] || fail 'Activation target or current pointer changed.'
            target=$release
        else
            [[ "$actual" == "$release" || "$actual" == "$previous" ]] || fail 'Refusing to overwrite an unrelated release.'
            target=$previous
        fi
        temp="/var/www/backend/.biobox-$action-$id"
        [[ ! -e "$temp" && ! -L "$temp" ]] || fail 'Temporary switch path already exists.'
        ln -s "$target" "$temp"
        mv -Tf "$temp" "$current"
        systemctl reload php8.4-fpm
        systemctl is-active --quiet php8.4-fpm
        [[ $(readlink -f "$current") == "$target" ]] || fail 'Release pointer verification failed.'
        ;;
    identity)
        check_previous
        [[ $(readlink -f "$current") == "$previous" ]] || fail 'Previous release is not active.'
        if [[ "$previous" == "$root/initial" ]]; then
            echo legacy
        else
            sha=${previous##*/}
            printf '%s\n' "${sha%%-*}"
        fi
        ;;
    *) fail 'Unknown deployment action.' ;;
esac
