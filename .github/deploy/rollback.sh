#!/usr/bin/env bash
# Runs ON THE SERVER. Puts the previous release back (the one kept as <app>_prev by activate.sh).
# Database migrations are NOT undone. Usage: bash -s -- <app-path> <php-binary>
set -euo pipefail

APP="${1:?app path missing}"
PHP="${2:?php binary missing}"
PREV="${APP}_prev"
BROKEN="${APP}_failed"

test -d "$PREV" || { echo "No previous release at $PREV"; exit 1; }

(cd "$APP" && "$PHP" artisan down --retry=30) || true
rm -rf "$PREV/storage"
mv "$APP/storage" "$PREV/storage"
cp -p "$APP/.env" "$PREV/.env"
rm -rf "$BROKEN"
mv "$APP" "$BROKEN"
mv "$PREV" "$APP"

cd "$APP"
"$PHP" artisan optimize:clear
"$PHP" artisan optimize
"$PHP" artisan up
echo "Rolled back. The failed release is kept at $BROKEN"
