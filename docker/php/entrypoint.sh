#!/bin/sh
set -e

cd /var/www/html

mkdir -p storage/framework/cache/data
mkdir -p storage/framework/sessions
mkdir -p storage/framework/views
mkdir -p storage/logs
mkdir -p bootstrap/cache

chown -R app:app storage bootstrap/cache

if [ -f artisan ] && [ -f .env ]; then
    gosu app php artisan package:discover --ansi
    gosu app php artisan storage:link --force >/dev/null 2>&1 || true
fi

exec gosu app "$@"
