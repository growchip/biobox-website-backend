#!/usr/bin/env bash
set -euo pipefail

[[ -f /.dockerenv && $(id -u) == 0 ]] || { echo 'Run only as root in a disposable container.' >&2; exit 1; }
scenario=${1:?Missing scenario}
[[ "$scenario" == success || "$scenario" == rollback ]] || exit 1
app=/var/www/backend/biobox
backup=/var/backups/biobox-20261223T180413Z
nginx=/etc/nginx/sites-available/bioboxpharma.com
mkdir -p "$app"/{storage/framework,storage/app/public,public/storage,public/themes/ripple/fonts,public/vendor/core/packages/sitemap/styles,bootstrap/cache,lang/en} \
    "$backup" /etc/nginx/sites-available /tmp/mock-bin
printf '<?php return ["path"=>"/var/www/backend/biobox/storage"];' > "$app/bootstrap/cache/config.php"
printf 'TEST=synthetic\n' > "$app/.env"
printf 'keep this archive\n' > "$app/existing-backup.zip"
printf 'upload\n' > "$app/public/storage/critical-care-150x150.png"
printf 'theme\n' > "$app/public/themes/ripple/fonts/lg.svg"
printf 'vendor\n' > "$app/public/vendor/core/packages/sitemap/styles/mobile.xsl"
printf 'english\n' > "$app/lang/en/auth.php"
touch "$app/artisan" "$app/public/index.php"
chown -R www-data:www-data "$app"
for _ in {1..7}; do echo 'root /var/www/backend/biobox/public;'; done > "$nginx"
printf 'root /var/www/backend/biobox; # acme\n' >> "$nginx"
echo application > "$backup/application.tar.gz"
echo database > "$backup/database.sql.gz"
(cd "$backup" && sha256sum application.tar.gz database.sql.gz > SHA256SUMS)

cat > /tmp/mock-bin/runuser <<'EOF'
#!/usr/bin/env bash
shift 3
exec "$@"
EOF
cat > /tmp/mock-bin/php <<'EOF'
#!/usr/bin/env bash
if [[ "$1" == artisan ]]; then
    case "$2" in
        down) touch storage/framework/down ;;
        up) rm -f storage/framework/down ;;
        *) exit 1 ;;
    esac
    exit 0
fi
exec /usr/local/bin/php "$@"
EOF
cat > /tmp/mock-bin/systemctl <<'EOF'
#!/usr/bin/env bash
if [[ "$1" == show ]]; then echo yes; fi
if [[ "$1" == reload && "$2" == nginx ]]; then
    if grep -Fq biobox-current/public /etc/nginx/sites-available/bioboxpharma.com; then
        touch /tmp/new-nginx-active
    else
        rm -f /tmp/new-nginx-active
    fi
fi
EOF
cat > /tmp/mock-bin/nginx <<'EOF'
#!/usr/bin/env bash
exit 0
EOF
cat > /tmp/mock-bin/curl <<'EOF'
#!/usr/bin/env bash
url="${@: -1}"
site=/var/www/backend/biobox
if [[ -f /tmp/new-nginx-active ]]; then site=/var/www/backend/biobox-current; fi
case "$url" in
    */api/v1/products)
        if [[ -f "$site/storage/framework/down" ]]; then echo -n 503
        elif [[ "${SCENARIO:-}" == rollback && -f /tmp/new-nginx-active && ! -f /tmp/forced-failure ]]; then
            touch /tmp/forced-failure
            echo -n 500
        else echo -n 200; fi
        ;;
    */api/healthz) echo -n 404 ;;
    */storage/*) cat "$site/public/storage/${url##*/storage/}" ;;
    */themes/*) cat "$site/public/themes/${url##*/themes/}" ;;
    */vendor/*) cat "$site/public/vendor/${url##*/vendor/}" ;;
    *) echo -n 200 ;;
esac
EOF
chmod +x /tmp/mock-bin/{runuser,php,systemctl,nginx,curl}
export PATH="/tmp/mock-bin:$PATH" SCENARIO="$scenario"

if [[ "$scenario" == success ]]; then
    bash /src/.github/scripts/convert-layout.sh "$backup"
    [[ $(readlink -f /var/www/backend/biobox-current) == /var/www/backend/biobox-releases/initial ]]
    [[ ! -e /var/www/backend/biobox-shared/storage/framework/down ]]
    grep -Fq /var/www/backend/biobox-current/public "$nginx"
else
    if bash /src/.github/scripts/convert-layout.sh "$backup"; then
        echo 'A failed public check did not trigger recovery.' >&2
        exit 1
    fi
    [[ ! -f /tmp/new-nginx-active && ! -e "$app/storage/framework/down" ]]
    ! grep -Fq /var/www/backend/biobox-current/public "$nginx"
fi
grep -Fq 'root /var/www/backend/biobox; # acme' "$nginx"
[[ $(cat "$app/existing-backup.zip") == 'keep this archive' ]]
echo "Conversion $scenario simulation passed."
