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

if [ "$1" = "php-fpm" ]; then
    sed -i 's/^user = .*/user = app/' /usr/local/etc/php-fpm.d/www.conf
    sed -i 's/^group = .*/group = app/' /usr/local/etc/php-fpm.d/www.conf
    exec "$@"
fi

exec gosu app "$@"
