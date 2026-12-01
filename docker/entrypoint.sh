#!/usr/bin/env bash
set -e

# Otomatis gunakan RENDER_EXTERNAL_URL jika APP_URL belum diisi manual
if [ -z "${APP_URL}" ] && [ -n "${RENDER_EXTERNAL_URL}" ]; then
    export APP_URL="${RENDER_EXTERNAL_URL}"
fi

# Sesuaikan port Apache dengan environment variable PORT dari Render (default 10000)
LISTEN_PORT="${PORT:-10000}"
sed -ri -e "s/Listen 80$/Listen ${LISTEN_PORT}/g" /etc/apache2/ports.conf
sed -ri -e "s/<VirtualHost \*:80>/<VirtualHost *:${LISTEN_PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Pastikan direktori storage & cache memiliki izin tulis untuk www-data
mkdir -p \
    /var/www/html/storage/app/public \
    /var/www/html/storage/app/private/berkas/ktp \
    /var/www/html/storage/app/private/berkas/kk \
    /var/www/html/storage/app/private/bukti_surat \
    /var/www/html/storage/app/private/surat_keluar \
    /var/www/html/storage/framework/cache/data \
    /var/www/html/storage/framework/sessions \
    /var/www/html/storage/framework/views \
    /var/www/html/storage/logs \
    /var/www/html/bootstrap/cache

chown -R www-data:www-data /var/www/html/storage /var/www/html/bootstrap/cache

echo "==> Discovering packages & publishing Filament assets..."
php artisan package:discover --ansi
php artisan filament:upgrade
php artisan storage:link --force || true

echo "==> Caching configuration, routes, and Blade views..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

if [ "${RUN_MIGRATIONS:-true}" = "true" ]; then
    echo "==> Running database migrations..."
    php artisan migrate --force

    echo "==> Running initial database seeders..."
    php artisan db:seed --force
fi

echo "==> Starting Apache on port ${LISTEN_PORT}..."
exec apache2-foreground
