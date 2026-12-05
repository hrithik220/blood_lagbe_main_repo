#!/bin/sh
# ---------------------------------------------------------------------------
# Container entrypoint for Blood Lagbe.
#
# Prepares the writable directories, generates the application key when it is
# missing, applies migrations, seeds the demo data only on an empty database,
# and then hands over to the process supervisor.
# ---------------------------------------------------------------------------
set -e

cd /var/www/html

echo "[entrypoint] Preparing writable directories"
mkdir -p storage/framework/cache/data \
         storage/framework/sessions \
         storage/framework/views \
         storage/logs \
         bootstrap/cache
chown -R www-data:www-data storage bootstrap/cache
chmod -R ug+rwX storage bootstrap/cache

# Render injects APP_KEY as an environment variable. The image layers are
# read-only, so a generated key cannot be written back to .env. When no key
# was supplied one is generated in memory and kept for the lifetime of the
# container, which is enough for a session that starts from scratch.
if [ -n "${APP_KEY:-}" ] && [ "${APP_KEY}" != "base64:" ]; then
    echo "[entrypoint] APP_KEY is present, skipping key generation"
else
    echo "[entrypoint] APP_KEY is missing, generating one"
    php artisan key:generate --force
fi

echo "[entrypoint] Clearing cached configuration and routes"
php artisan package:discover --ansi || true
php artisan config:clear || true
php artisan route:clear || true
php artisan view:clear || true
php artisan cache:clear || true

echo "[entrypoint] Running database migrations"
php artisan migrate --force

# Seed only when the database is empty, so a redeploy never duplicates data
# and never overwrites live records.
echo "[entrypoint] Seeding the database when it is empty"
php artisan db:seed-if-empty --force

echo "[entrypoint] Ready, starting the service"

exec "$@"
