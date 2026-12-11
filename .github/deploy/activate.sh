#!/usr/bin/env bash
# Runs ON THE SERVER (piped over SSH by .github/workflows/deploy.yml).
# Unpacks ~/deploys/release.tgz next to the live folder, carries over what must persist,
# swaps the folders and finishes the deploy. The previous version is kept as <app>_prev for a quick rollback.
#
# Usage: bash -s -- <app-path> <php-binary>
set -euo pipefail

APP="${1:?app path missing}"
PHP="${2:?php binary missing}"
NEXT="${APP}_next"
PREV="${APP}_prev"
ARCHIVE="$HOME/deploys/release.tgz"

test -f "$ARCHIVE" || { echo "Release archive not found: $ARCHIVE"; exit 1; }
test -f "$APP/.env" || { echo "No .env in $APP - refusing to deploy"; exit 1; }

echo "==> Unpacking release"
rm -rf "$NEXT"
mkdir -p "$NEXT"
tar -xzf "$ARCHIVE" -C "$NEXT"

echo "==> Maintenance mode on"
(cd "$APP" && "$PHP" artisan down --retry=30) || true

echo "==> Carrying over .env, storage and server-only files"
cp -p "$APP/.env" "$NEXT/.env"
rm -rf "$NEXT/storage"
mv "$APP/storage" "$NEXT/storage"
# cPanel/CloudLinux PHP settings and the AutoSSL challenge folder live only on the server.
for f in public/.user.ini .user.ini public/.well-known; do
    if [ -e "$APP/$f" ]; then cp -a "$APP/$f" "$NEXT/$f"; fi
done

echo "==> Swapping folders"
rm -rf "$PREV"
mv "$APP" "$PREV"
# A web request can recreate $APP (e.g. writing error_log) in the instant between the two moves; a plain
# `mv "$NEXT" "$APP"` would then move the release INSIDE it and take the site down. -T never nests: it
# renames onto a missing or empty folder and fails on a non-empty one, so clear any stray folder and retry.
swapped=0
for attempt in 1 2 3 4 5; do
    if [ -e "$APP" ]; then echo "    $APP reappeared (attempt $attempt), removing it"; rm -rf "$APP"; fi
    if mv -T "$NEXT" "$APP" 2>/dev/null; then swapped=1; break; fi
    sleep 1
done
if [ "$swapped" != 1 ]; then
    # $NEXT (with the real storage) is untouched here; $APP is at most a stray folder.
    echo "Swap failed - putting the previous release back"
    rm -rf "$APP"
    mv -T "$PREV" "$APP"
    mv "$NEXT/storage" "$APP/storage" 2>/dev/null || true
    (cd "$APP" && "$PHP" artisan up) || true
    exit 1
fi

echo "==> Migrating and caching"
cd "$APP"
mkdir -p storage/app/public storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
"$PHP" artisan migrate --force
"$PHP" artisan optimize:clear
"$PHP" artisan optimize

echo "==> Live"
"$PHP" artisan up
rm -f "$ARCHIVE"
