#!/usr/bin/env bash
set -Eeuo pipefail
umask 077

backup=${1:?Provide the verified Biobox backup directory}
app=/var/www/backend/biobox
root=/var/www/backend/biobox-releases
shared=/var/www/backend/biobox-shared
current=/var/www/backend/biobox-current
initial="$root/initial"
nginx=/etc/nginx/sites-available/bioboxpharma.com
url=https://bioboxpharma.com/admin
state=
maintenance=0
nginx_changed=0
activated=0

fail() { echo "$*" >&2; exit 1; }
[[ $(id -u) == 0 ]] || fail 'Conversion requires root.'
[[ "$backup" =~ ^/var/backups/biobox-[0-9]{8}T[0-9]{6}Z$ ]] || fail 'Invalid backup path.'
[[ -f "$backup/SHA256SUMS" && -f "$backup/application.tar.gz" && -f "$backup/database.sql.gz" ]] || fail 'Verified application and database backup required.'
(cd "$backup" && sha256sum -c SHA256SUMS)
for path in "$root" "$shared" "$current"; do
    [[ ! -e "$path" && ! -L "$path" ]] || fail "Conversion path already exists: $path"
done
[[ -d "$app" && ! -L "$app" && -f "$app/bootstrap/cache/config.php" ]] || fail 'Unexpected live application layout.'
[[ ! -e "$app/storage/framework/down" ]] || fail 'Application is already in maintenance mode.'
[[ $(grep -oF /var/www/backend/biobox/public "$nginx" | wc -l) == 7 ]] || fail 'Nginx backend paths differ from the inspected configuration.'
[[ $(systemctl show nginx -p CanReload --value) == yes && $(systemctl show php8.4-fpm -p CanReload --value) == yes ]] || fail 'Required service reload is unavailable.'
command -v rsync >/dev/null || fail 'rsync is unavailable.'
command -v curl >/dev/null || fail 'curl is unavailable.'
command -v nginx >/dev/null || fail 'nginx is unavailable.'

recover() {
    result=$?
    trap - EXIT
    (( result != 0 )) || exit 0
    set +e
    echo 'Conversion failed; attempting to restore the original site.' >&2
    recovery_failed=0
    if (( activated )); then
        cd "$initial"
        runuser -u www-data -- php artisan down || recovery_failed=1
        if [[ ! -f "$shared/storage/framework/down" ]]; then recovery_failed=1; fi
        if ! cmp -s "$shared/.env" "$app/.env"; then
            echo 'Environment file changed during conversion; manual recovery decision required.' >&2
            recovery_failed=1
        fi
        if (( recovery_failed == 0 )); then
            for entry in storage public-storage themes vendor-core lang; do
                case "$entry" in
                    storage) destination="$app/storage" ;;
                    public-storage) destination="$app/public/storage" ;;
                    themes) destination="$app/public/themes" ;;
                    vendor-core) destination="$app/public/vendor/core" ;;
                    lang) destination="$app/lang" ;;
                esac
                rsync -a "$shared/$entry/" "$destination/" || recovery_failed=1
            done
        fi
    fi
    if (( nginx_changed )); then
        cp -p "$state/nginx-before.conf" "$nginx" || recovery_failed=1
        nginx -t || recovery_failed=1
        if (( recovery_failed == 0 )); then
            systemctl reload nginx || recovery_failed=1
            systemctl reload php8.4-fpm || recovery_failed=1
        fi
    fi
    if (( maintenance && recovery_failed == 0 )); then
        cd "$app"
        runuser -u www-data -- php artisan up || recovery_failed=1
        [[ ! -e "$app/storage/framework/down" ]] || recovery_failed=1
    fi
    if (( recovery_failed )); then
        echo 'ERROR: automatic conversion recovery was incomplete. Keep the site in maintenance and investigate immediately.' >&2
    else
        echo 'Original Nginx routing and application restored; verify public service.' >&2
    fi
    [[ -z "$state" ]] || echo "Conversion records: $state" >&2
    exit "$result"
}
trap recover EXIT

cd "$app"
maintenance=1
runuser -u www-data -- php artisan down
[[ -f storage/framework/down ]] || fail 'Maintenance mode was not enabled.'
[[ $(curl -sS -o /dev/null -w '%{http_code}' --max-time 20 "$url/api/v1/products") == 503 ]] || fail 'Public API did not enter maintenance.'
[[ -z $(find public/storage storage/app/public -type l -print -quit) ]] || fail 'Upload tree contains a symlink; inspect before conversion.'
overlap=$(comm -12 \
    <(cd public/storage && find . -type f -printf '%P\n' | LC_ALL=C sort) \
    <(cd storage/app/public && find . -type f -printf '%P\n' | LC_ALL=C sort) | wc -l)
[[ "$overlap" == 0 ]] || fail 'Upload trees have overlapping paths; owner decision required.'

state=$(mktemp -d /var/backups/biobox-conversion-XXXXXXXX)
cp -p "$nginx" "$state/nginx-before.conf"
mkdir -m 0755 "$root" "$initial" "$shared"
mkdir -p "$shared"/{storage,public-storage,themes,vendor-core,lang,composer}
rsync -a --exclude='/.git/' --exclude='/.env' --exclude='/storage/' \
    --exclude='/public/storage/' --exclude='/public/themes/' --exclude='/public/vendor/core/' \
    --exclude='/lang/' --exclude='/*.zip' --exclude='/*.sql' --exclude='/*.sql.*' \
    --exclude='/*.tar' --exclude='/*.tar.*' --exclude='/*.tgz' \
    "$app/" "$initial/"
cp -p "$app/.env" "$shared/.env"
rsync -a "$app/storage/" "$shared/storage/"
rsync -a "$app/public/storage/" "$shared/public-storage/"
rsync -a "$app/public/themes/" "$shared/themes/"
rsync -a "$app/public/vendor/core/" "$shared/vendor-core/"
rsync -a "$app/lang/" "$shared/lang/"
chown www-data:www-data "$shared" "$shared"/{storage,public-storage,themes,vendor-core,lang,composer}
mkdir -p "$initial/public/vendor"
ln -s "$shared/.env" "$initial/.env"
ln -s "$shared/storage" "$initial/storage"
ln -s "$shared/public-storage" "$initial/public/storage"
ln -s "$shared/themes" "$initial/public/themes"
ln -s "$shared/vendor-core" "$initial/public/vendor/core"
ln -s "$shared/lang" "$initial/lang"
php -r '$path=$argv[1]; $data=file_get_contents($path); $result=str_replace("/var/www/backend/biobox/", "/var/www/backend/biobox-current/", $data, $count); if ($count === 0 || file_put_contents($path, $result) === false) exit(1);' "$initial/bootstrap/cache/config.php" || fail 'Could not adapt cached application paths.'
for path in "$shared/.env" "$initial/public/index.php"; do
    runuser -u www-data -- test -r "$path" || fail "FPM cannot read $path."
done
for path in "$shared/storage" "$shared/public-storage" "$shared/themes" "$shared/vendor-core" "$shared/lang" "$initial/bootstrap/cache"; do
    runuser -u www-data -- test -w "$path" || fail "FPM cannot write $path."
done
ln -s "$initial" "$current"

candidate="$state/nginx-after.conf"
php -r '$source=file_get_contents($argv[1]); $result=str_replace("/var/www/backend/biobox/public", "/var/www/backend/biobox-current/public", $source, $count); if ($count !== 7 || file_put_contents($argv[2], $result) === false) exit(1);' "$nginx" "$candidate" || fail 'Failed to prepare Nginx configuration.'
nginx_changed=1
cp -p "$candidate" "$nginx"
chmod 0644 "$nginx"
nginx -t
systemctl reload nginx
systemctl reload php8.4-fpm
systemctl is-active --quiet nginx
systemctl is-active --quiet php8.4-fpm
activated=1
[[ $(curl -sS -o /dev/null -w '%{http_code}' --max-time 20 "$url/api/v1/products") == 503 ]] || fail 'Converted site did not remain in maintenance mode.'
cd "$initial"
runuser -u www-data -- php artisan up
[[ ! -e "$shared/storage/framework/down" ]] || fail 'Converted application remains in maintenance.'
for path in api/v1/products ''; do
    [[ $(curl -sS -L -o /dev/null -w '%{http_code}' --max-time 30 "$url/$path") == 200 ]] || fail "Public check failed: $path"
done
[[ $(curl -sS -o /dev/null -w '%{http_code}' --max-time 20 "$url/api/healthz") == 404 ]] || fail 'Unexpected legacy health route response.'
for path in storage/critical-care-150x150.png themes/ripple/fonts/lg.svg vendor/core/packages/sitemap/styles/mobile.xsl; do
    curl -fsS --max-time 30 "$url/$path" > "$state/asset-check"
    [[ $(sha256sum "$state/asset-check" | cut -d ' ' -f1) == "$(sha256sum "$initial/public/$path" | cut -d ' ' -f1)" ]] || fail "Public asset differs: $path"
done
rm -- "$state/asset-check"
maintenance=0
echo "Conversion completed. Original application remains at $app. Nginx backup: $state/nginx-before.conf"
