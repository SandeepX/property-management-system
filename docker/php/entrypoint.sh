#!/bin/sh
set -e

cd /var/www/html

mkdir -p \
    bootstrap/cache \
    storage/app/public \
    storage/framework/cache/data \
    storage/framework/sessions \
    storage/framework/testing \
    storage/framework/views \
    storage/logs \
    public/common/images/small \
    public/common/images/medium

if [ "${1:-}" = "php-fpm" ] && [ -z "${APP_KEY:-}" ]; then
    echo "ERROR: APP_KEY is not set. Set APP_KEY in the environment or in your Compose/.env configuration." >&2
    exit 1
fi

# Sync cache-busted Incognito brand assets into an existing public_uploads
# volume so deployments with older volumes never keep legacy logo files.
for brandAsset in incognito-logo.png incognito-favicon.png; do
    if [ -f "/usr/local/share/incognito-brand/${brandAsset}" ] && [ ! -f "public/common/images/${brandAsset}" ]; then
        cp "/usr/local/share/incognito-brand/${brandAsset}" "public/common/images/${brandAsset}"
    fi
done

rm -f \
    public/common/images/website-logo_1568012743.png \
    public/common/images/web-logo-01-01-01_1566974389.png

if [ "$(id -u)" = "0" ]; then
    chown -R www-data:www-data storage bootstrap/cache public/common/images
fi

wait_for_database() {
    if [ "${WAIT_FOR_DB:-true}" != "true" ] || [ "${DB_CONNECTION:-pgsql}" != "pgsql" ]; then
        return 0
    fi

    attempts="${DB_WAIT_ATTEMPTS:-60}"
    current=1

    echo "Waiting for PostgreSQL at ${DB_HOST:-db}:${DB_PORT:-5432}..."

    while [ "$current" -le "$attempts" ]; do
        if php -r '
            $host = getenv("DB_HOST") ?: "db";
            $port = getenv("DB_PORT") ?: "5432";
            $database = getenv("DB_DATABASE") ?: "property_management";
            $username = getenv("DB_USERNAME") ?: "property_app";
            $password = getenv("DB_PASSWORD") ?: "";

            try {
                new PDO(
                    "pgsql:host={$host};port={$port};dbname={$database};connect_timeout=2",
                    $username,
                    $password
                );
            } catch (Throwable $exception) {
                fwrite(STDERR, $exception->getMessage().PHP_EOL);
                exit(1);
            }
        '; then
            echo "PostgreSQL is ready."
            return 0
        fi

        sleep 2
        current=$((current + 1))
    done

    echo "ERROR: PostgreSQL did not become ready after ${attempts} attempts." >&2
    return 1
}

wait_for_database

if [ "${RUN_MIGRATIONS:-false}" = "true" ]; then
    php artisan migrate --force
fi

if [ "${RUN_SEEDERS:-false}" = "true" ]; then
    php artisan db:seed --force
fi

if [ ! -L public/storage ]; then
    php artisan storage:link >/dev/null 2>&1 || true
fi

if [ "$(id -u)" = "0" ] && [ "${1:-}" != "php-fpm" ]; then
    exec su-exec www-data "$@"
fi

exec "$@"
