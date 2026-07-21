#!/bin/sh
# Health check script that logs diagnostic information
# This runs periodically and appends state info to a log file

LOGFILE="/var/log/healthcheck.log"

echo "=== $(date '+%Y-%m-%d %H:%M:%S') Health Check ===" >> "$LOGFILE"

# Memory info
echo "--- Memory ---" >> "$LOGFILE"
if [ -f /proc/meminfo ]; then
    cat /proc/meminfo | head -5 >> "$LOGFILE"
fi

# Free command (Alpine)
free_output=$(free -m 2>/dev/null)
if [ -n "$free_output" ]; then
    echo "$free_output" >> "$LOGFILE"
fi

# Container cgroup memory limits (Docker)
if [ -f /sys/fs/cgroup/memory/memory.limit_in_bytes ]; then
    echo "Memory limit: $(cat /sys/fs/cgroup/memory/memory.limit_in_bytes)" >> "$LOGFILE"
    echo "Memory usage: $(cat /sys/fs/cgroup/memory/memory.usage_in_bytes)" >> "$LOGFILE"
fi
# cgroup v2
if [ -f /sys/fs/cgroup/memory.max ]; then
    echo "Memory max: $(cat /sys/fs/cgroup/memory.max)" >> "$LOGFILE"
    echo "Memory current: $(cat /sys/fs/cgroup/memory.current)" >> "$LOGFILE"
fi

# Process info
echo "--- Processes ---" >> "$LOGFILE"
ps aux >> "$LOGFILE" 2>/dev/null || ps >> "$LOGFILE" 2>/dev/null

# PHP-FPM processes
echo "--- PHP-FPM Processes ---" >> "$LOGFILE"
pgrep -a php-fpm >> "$LOGFILE" 2>/dev/null || echo "pgrep not available" >> "$LOGFILE"

# PHP-FPM pool status via socket connection
if command -v cgi-fcgi >/dev/null 2>&1; then
    echo "--- PHP-FPM Status ---" >> "$LOGFILE"
    SCRIPT_NAME=/status SCRIPT_FILENAME=/status REQUEST_METHOD=GET cgi-fcgi -bind -connect /var/run/php-fpm.sock >> "$LOGFILE" 2>/dev/null
fi

# Nginx status
echo "--- Nginx ---" >> "$LOGFILE"
curl -s -o /dev/null -w "HTTP Status: %{http_code}\n" http://localhost/ >> "$LOGFILE" 2>/dev/null || echo "Nginx unreachable!" >> "$LOGFILE"

# Horizon process
echo "--- Horizon ---" >> "$LOGFILE"
pgrep -f "horizon" >> "$LOGFILE" 2>/dev/null || echo "Horizon NOT running" >> "$LOGFILE"

# Supervisor status
echo "--- Supervisor Status ---" >> "$LOGFILE"
supervisorctl status >> "$LOGFILE" 2>/dev/null || echo "supervisorctl not available" >> "$LOGFILE"

# Disk usage for storage
echo "--- Disk Usage ---" >> "$LOGFILE"
df -h /var/www/html/storage >> "$LOGFILE" 2>/dev/null
du -sh /var/www/html/storage >> "$LOGFILE" 2>/dev/null

echo "" >> "$LOGFILE"

# Keep only last 500 lines of the health check log
tail -500 "$LOGFILE" > "$LOGFILE.tmp" 2>/dev/null && mv "$LOGFILE.tmp" "$LOGFILE"