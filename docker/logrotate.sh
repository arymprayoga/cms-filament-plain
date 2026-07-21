#!/bin/sh
set -e

RETENTION_DAYS=7
MAX_SIZE_MB=50
MAX_SIZE_BYTES=$((MAX_SIZE_MB * 1024 * 1024))

ROTATE_LOGS="
/var/log/nginx/access.log
/var/log/nginx/error.log
/var/log/php-fpm.log
/var/log/php-fpm-slow.log
/var/log/supervisor/supervisord.log
/var/log/horizon.log
/var/log/horizon.err.log
/var/log/nginx.log
"

rotate_log() {
    log_file="$1"

    if [ ! -f "$log_file" ]; then
        return 0
    fi

    file_size=$(stat -c%s "$log_file" 2>/dev/null || echo 0)

    if [ "$file_size" -lt "$MAX_SIZE_BYTES" ]; then
        return 0
    fi

    timestamp=$(date +%Y%m%d%H%M%S)
    backup="${log_file}.${timestamp}"
    mv "$log_file" "$backup"
    touch "$log_file"
    chown www-data:www-data "$log_file" 2>/dev/null || true

    gzip -f "$backup" 2>/dev/null || true
}

cleanup_old() {
    find /var/log/nginx/ -name '*.gz' -mtime +${RETENTION_DAYS} -delete 2>/dev/null || true
    find /var/log/ -maxdepth 1 -name '*.gz' -mtime +${RETENTION_DAYS} -delete 2>/dev/null || true
    find /var/log/supervisor/ -name '*.gz' -mtime +${RETENTION_DAYS} -delete 2>/dev/null || true
}

echo "$(date '+%Y-%m-%d %H:%M:%S') [logrotate] Starting log rotation"

for log in $ROTATE_LOGS; do
    rotate_log "$log"
done

cleanup_old

# Signal nginx to reopen log files after rotation
nginx -s reopen 2>/dev/null || true

# Signal php-fpm to reopen log files (USR1 reopens logs)
pid=$(cat /var/run/php-fpm.pid 2>/dev/null || true)
if [ -n "$pid" ]; then
    kill -USR1 "$pid" 2>/dev/null || true
fi

echo "$(date '+%Y-%m-%d %H:%M:%S') [logrotate] Log rotation complete"