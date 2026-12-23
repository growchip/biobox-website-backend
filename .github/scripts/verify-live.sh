#!/usr/bin/env bash
set -euo pipefail

expected=${1:?Missing expected release}
[[ "$expected" == legacy || "$expected" =~ ^[0-9a-f]{40}$ ]] || { echo 'Invalid expected release.' >&2; exit 1; }
base=https://bioboxpharma.com/admin
temp_base=$(realpath -e "${RUNNER_TEMP:-/tmp}")
tmp=$(mktemp -d "$temp_base/biobox-health.XXXXXXXX")
cleanup() {
    local resolved
    resolved=$(realpath -e "$tmp") || return
    [[ "$resolved" == "$temp_base"/biobox-health.???????? ]] || {
        echo 'Refusing to remove unexpected health-check directory.' >&2
        return 1
    }
    rm -rf -- "$resolved"
}
trap cleanup EXIT

healthy=false
for _ in {1..12}; do
    status=$(curl --silent --show-error --max-time 15 -H 'Cache-Control: no-cache' \
        -o "$tmp/health" -w '%{http_code}' "$base/api/healthz") || status=000
    if [[ "$expected" == legacy && "$status" == 404 ]]; then
        healthy=true
        break
    fi
    if [[ "$status" == 200 ]] && jq -e --arg expected "$expected" \
        '.status == "ok" and .release == $expected' "$tmp/health" >/dev/null; then
        healthy=true
        break
    fi
    sleep 5
done
[[ "$healthy" == true ]] || { echo 'Release identity check failed.' >&2; exit 1; }
for path in api/v1/products ''; do
    status=$(curl --silent --show-error --location --max-time 30 -o /dev/null -w '%{http_code}' "$base/$path")
    [[ "$status" == 200 ]] || { echo "Public check failed for $path (HTTP $status)." >&2; exit 1; }
done
for path in storage/critical-care-150x150.png themes/ripple/fonts/lg.svg vendor/core/packages/sitemap/styles/mobile.xsl; do
    remote=$(ssh biobox-production sha256sum "/var/www/backend/biobox-current/public/$path")
    curl --silent --show-error --fail --max-time 30 -o "$tmp/asset" "$base/$path"
    local_hash=$(sha256sum "$tmp/asset")
    [[ "${remote%% *}" == "${local_hash%% *}" ]] || { echo "Public asset differs: $path" >&2; exit 1; }
done
echo 'Release, API, admin, upload, theme and admin asset checks passed.'
