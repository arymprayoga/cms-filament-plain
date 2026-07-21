#!/bin/sh
set -e

# Validate required environment variables
if [ -z "$APP_KEY" ] || [ "$APP_KEY" = "base64:" ]; then
    echo "ERROR: APP_KEY is not set. Please set APP_KEY in your .env file or run 'php artisan key:generate'."
    exit 1
fi

# Set default logging for production Docker
export LOG_CHANNEL="${LOG_CHANNEL:-daily}"
export LOG_DAILY_DAYS="${LOG_DAILY_DAYS:-14}"
export LOG_LEVEL="${LOG_LEVEL:-warning}"

# Wait for database connection
if [ ! -z "$DB_HOST" ]; then
    echo "Waiting for database connection..."
    while ! nc -z $DB_HOST ${DB_PORT:-3306}; do
        sleep 1
    done
    echo "Database is ready!"
fi

# Wait for Redis connection
if [ ! -z "$REDIS_HOST" ]; then
    echo "Waiting for Redis connection..."
    while ! nc -z $REDIS_HOST ${REDIS_PORT:-6379}; do
        sleep 1
    done
    echo "Redis is ready!"
fi

# Run migrations if APP_AUTO_MIGRATE is true
if [ "$APP_AUTO_MIGRATE" = "true" ]; then
    echo "Running migrations..."
    php artisan migrate --force
fi

# Create storage symlink
php artisan storage:link

# Discover packages before caching config (ensures service providers are registered)
php artisan package:discover

# Clear and cache configs
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Ensure log directories exist with proper permissions
mkdir -p /var/log/supervisor
touch /var/log/php-fpm.log /var/log/horizon.log /var/log/horizon.err.log /var/log/nginx.log /var/log/php-fpm-slow.log /var/log/healthcheck.log
chown -R www-data:www-data /var/log

# Ensure storage directories are writable
mkdir -p /var/www/html/storage/app/backups /var/www/html/storage/app/backup-temp
chown -R www-data:www-data /var/www/html/storage
chown -R www-data:www-data /var/www/html/bootstrap/cache

# Ensure PHP-FPM socket directory exists
mkdir -p /var/run
chown -R www-data:www-data /var/run

# Start supervisor
exec supervisord -c /var/www/html/supervisord.conf
