#!/bin/sh
set -e

cd /var/www/html
mkdir -p storage/app/public/payments
php artisan storage:link --force
php artisan config:cache
php artisan route:cache
php artisan view:cache

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    php artisan migrate --force
fi

if [ "${RUN_SEED:-false}" = "true" ]; then
    php artisan db:seed --force
fi

chown -R www-data:www-data storage bootstrap/cache
exec /usr/bin/supervisord -c /etc/supervisord.conf
