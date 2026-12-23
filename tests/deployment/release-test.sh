#!/usr/bin/env bash
set -euo pipefail

[[ -f /.dockerenv && $(id -u) == 0 ]] || { echo 'Run only as root in a disposable container.' >&2; exit 1; }
root=/var/www/backend/biobox-releases
shared=/var/www/backend/biobox-shared
current=/var/www/backend/biobox-current
script=/src/.github/scripts/deploy.sh
id=aaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaaa-1-1
previous="$root/initial"
mkdir -p "$root/initial" "$shared"/{storage/app/public,storage/framework/cache/data,storage/framework/sessions,storage/framework/views,storage/logs,public-storage,themes,vendor-core,lang/en,composer} \
    /etc/nginx/sites-available /tmp/mock-bin
printf 'root /var/www/backend/biobox-current/public;\n' > /etc/nginx/sites-available/bioboxpharma.com
printf 'example\n' > "$shared/lang/en/auth.php"
touch "$shared/.env"
ln -s "$previous" "$current"
cat > /tmp/mock-bin/systemctl <<'EOF'
#!/usr/bin/env bash
[[ "$1" != show ]] || echo yes
EOF
cat > /tmp/mock-bin/runuser <<'EOF'
#!/usr/bin/env bash
shift 3
exec "$@"
EOF
cat > /tmp/mock-bin/composer <<'EOF'
#!/usr/bin/env bash
[[ -L .env && -L storage && -L public/storage ]] || exit 1
if [[ "${FAIL_COMPOSER:-false}" == true ]]; then exit 1; fi
EOF
cat > /tmp/mock-bin/rsync <<'EOF'
#!/usr/bin/env bash
exit 0
EOF
chmod +x /tmp/mock-bin/{systemctl,runuser,composer,rsync}
export PATH="/tmp/mock-bin:$PATH"

[[ $(bash "$script" preflight "$id") == "$previous" ]]
bash "$script" create "$id"
release="$root/$id"
mkdir -p "$release/lang/en" "$release/public"
printf 'example\n' > "$release/lang/en/auth.php"
printf 'lock\n' > "$release/composer.lock"
touch "$release/public/index.php"
bash "$script" prepare "$id" "$previous"
[[ $(readlink "$release/storage") == "$shared/storage" ]]
[[ $(readlink "$release/public/storage") == "$shared/public-storage" ]]
[[ $(readlink "$release/lang") == "$shared/lang" ]]
[[ $(cat "$release/.release-id") == "${id%%-*}" ]]
bash "$script" activate "$id" "$previous"
[[ $(readlink -f "$current") == "$release" ]]
bash "$script" rollback "$id" "$previous"
[[ $(readlink -f "$current") == "$previous" ]]
[[ $(bash "$script" identity "$id" "$previous") == legacy ]]

bad_id=bbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbbb-2-1
bash "$script" create "$bad_id"
bad_release="$root/$bad_id"
mkdir -p "$bad_release/lang/en" "$bad_release/public"
printf 'different\n' > "$bad_release/lang/en/auth.php"
touch "$bad_release/composer.lock" "$bad_release/public/index.php"
if bash "$script" prepare "$bad_id" "$previous" >/dev/null 2>&1; then
    echo 'Mismatched shared translations were accepted.' >&2
    exit 1
fi
[[ $(readlink -f "$current") == "$previous" ]]
if bash "$script" rollback "$bad_id" "$release" >/dev/null 2>&1; then
    echo 'An unrelated rollback target was accepted.' >&2
    exit 1
fi
failed_id=cccccccccccccccccccccccccccccccccccccccc-3-1
bash "$script" create "$failed_id"
failed_release="$root/$failed_id"
mkdir -p "$failed_release/lang/en" "$failed_release/public"
printf 'example\n' > "$failed_release/lang/en/auth.php"
touch "$failed_release/composer.lock" "$failed_release/public/index.php"
if FAIL_COMPOSER=true bash "$script" prepare "$failed_id" "$previous" >/dev/null 2>&1; then
    echo 'Failed Composer installation was accepted.' >&2
    exit 1
fi
[[ $(readlink -f "$current") == "$previous" ]]
if bash "$script" create invalid-id >/dev/null 2>&1; then
    echo 'Invalid release ID accepted.' >&2
    exit 1
fi
echo 'Release preflight, preparation, activation and rollback simulation passed.'
