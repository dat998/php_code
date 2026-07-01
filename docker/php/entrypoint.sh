#!/bin/sh
set -e

cd /var/www/html

if [ ! -d vendor ]; then
    composer install --no-interaction --prefer-dist --optimize-autoloader
fi

mkdir -p storage/framework/cache storage/framework/sessions storage/framework/views bootstrap/cache
mkdir -p "${VIEW_COMPILED_PATH:-/tmp/laravel-views}"
chown -R www-data:www-data storage bootstrap/cache "${VIEW_COMPILED_PATH:-/tmp/laravel-views}" 2>/dev/null || true
chmod -R a+rwX storage bootstrap/cache "${VIEW_COMPILED_PATH:-/tmp/laravel-views}"

exec "$@"
