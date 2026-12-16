#!/bin/sh
set -eu

port="${PORT:-10000}"
sed -ri "s/Listen [0-9]+/Listen ${port}/" /etc/apache2/ports.conf
sed -ri "s/<VirtualHost \*:[0-9]+>/<VirtualHost *:${port}>/" /etc/apache2/sites-enabled/000-default.conf

export APP_URL="${RENDER_EXTERNAL_URL:-${APP_URL:-http://localhost}}"

php artisan config:cache
php artisan migrate --force
if [ "${RUN_DEMO_SEED:-true}" = "true" ]; then
    php artisan db:seed --force
fi
php artisan storage:link || true

exec apache2-foreground