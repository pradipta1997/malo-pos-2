#!/usr/bin/env sh
set -e

PORT_NUM="${PORT:-80}"
sed -ri "s/Listen 80/Listen ${PORT_NUM}/g" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT_NUM}>/g" /etc/apache2/sites-available/000-default.conf

mkdir -p storage/framework/cache/data storage/framework/sessions storage/framework/views storage/logs bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache

php artisan storage:link || true

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    php artisan migrate --seed --force
fi

if [ "${RUN_DEMO_SEED:-false}" = "true" ]; then
    php artisan seed:demo --force
fi

php artisan config:clear
php artisan route:clear
php artisan view:clear

exec apache2-foreground
