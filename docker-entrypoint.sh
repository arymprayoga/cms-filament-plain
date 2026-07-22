#!/bin/sh
set -e

cd /var/www/html

# Validate required environment variables
if [ -z "${APP_KEY:-}" ] || [ "$APP_KEY" = "base64:" ]; then
    echo "ERROR: APP_KEY is not set."
    echo "Set APP_KEY in the environment or generate one with: php artisan key:generate --show"
    exit 1
fi

# Set default logging configuration
export LOG_CHANNEL="${LOG_CHANNEL:-daily}"
export LOG_DAILY_DAYS="${LOG_DAILY_DAYS:-14}"
export LOG_LEVEL="${LOG_LEVEL:-warning}"

# Wait for database connection
if [ -n "${DB_HOST:-}" ]; then
    DB_PORT="${DB_PORT:-3306}"

    echo "Waiting for database connection at ${DB_HOST}:${DB_PORT}..."

    while ! nc -z "$DB_HOST" "$DB_PORT"; do
        sleep 1
    done

    echo "Database is ready!"
fi

# Wait for Redis connection
if [ -n "${REDIS_HOST:-}" ]; then
    REDIS_PORT="${REDIS_PORT:-6379}"

    echo "Waiting for Redis connection at ${REDIS_HOST}:${REDIS_PORT}..."

    while ! nc -z "$REDIS_HOST" "$REDIS_PORT"; do
        sleep 1
    done

    echo "Redis is ready!"
fi

# Ensure required Laravel directories exist
mkdir -p \
    storage/logs \
    storage/framework/cache \
    storage/framework/sessions \
    storage/framework/views \
    storage/app/public \
    storage/app/backups \
    storage/app/backup-temp \
    bootstrap/cache

# Ensure Laravel directories are writable
chown -R www-data:www-data storage bootstrap/cache
chmod -R 775 storage bootstrap/cache

# Remove stale caches from previous builds or deployments
echo "Clearing Laravel caches..."
php artisan optimize:clear

# Discover packages before running migrations or seeders
echo "Discovering Laravel packages..."
php artisan package:discover --ansi

# Run migrations
if [ "${APP_AUTO_MIGRATE:-false}" = "true" ]; then
    echo "Running database migrations..."
    php artisan migrate --force
    echo "Database migrations completed!"
fi

# Run DatabaseSeeder
if [ "${APP_AUTO_SEED:-false}" = "true" ]; then
    echo "Running DatabaseSeeder..."
    php artisan db:seed --class=DatabaseSeeder --force
    echo "DatabaseSeeder completed!"
fi

# Create public storage symlink when it does not already exist
if [ ! -L public/storage ]; then
    echo "Creating storage symlink..."
    php artisan storage:link
fi

# Cache Laravel configuration for production
echo "Caching Laravel configuration..."
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Ensure log files and Supervisor directory exist
mkdir -p /var/log/supervisor

touch \
    /var/log/php-fpm.log \
    /var/log/horizon.log \
    /var/log/horizon.err.log \
    /var/log/nginx.log \
    /var/log/php-fpm-slow.log \
    /var/log/healthcheck.log

chown -R www-data:www-data /var/log

# Ensure PHP-FPM socket directory exists
mkdir -p /var/run
chown -R www-data:www-data /var/run

echo "Starting Supervisor..."

exec supervisord -c /var/www/html/supervisord.conf