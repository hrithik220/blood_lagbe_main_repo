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
# read-only and the .env file is deliberately excluded from the image by
# .dockerignore, so the key cannot be written back to a file. When no key was
# supplied one is generated in memory and exported for the lifetime of the
# container, which is enough for a session that starts from scratch.
#
# "php artisan key:generate" must not be used for this. It only writes to an
# .env file and exits with code 1 when no .env file exists, which would abort
# the container because of the "set -e" above. The key is therefore generated
# with the same base64 encoding that Laravel uses.
if [ -n "${APP_KEY:-}" ] && [ "${APP_KEY}" != "base64:" ]; then
    echo "[entrypoint] APP_KEY is present, skipping key generation"
else
    echo "[entrypoint] APP_KEY is missing, generating one in memory"
    APP_KEY="base64:$(head -c 32 /dev/urandom | base64)"
    export APP_KEY
fi

echo "[entrypoint] Clearing cached configuration and routes"
php artisan package:discover --ansi || true
php artisan config:clear || true
php artisan route:clear || true
php artisan view:clear || true

echo "[entrypoint] Running database migrations"
php artisan migrate --force

# The cache is cleared after the migrations, because render.yaml selects the
# database cache store and that store needs the "cache" table. Clearing it
# before the migrations would silently do nothing on a first deploy.
php artisan cache:clear || true

# Seed only when the database is empty, so a redeploy never duplicates data
# and never overwrites live records.
echo "[entrypoint] Seeding the database when it is empty"
php artisan db:seed-if-empty --force || true

echo "[entrypoint] Ready, starting the service"

exec "$@"
