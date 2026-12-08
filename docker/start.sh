#!/usr/bin/env bash
# Container Boot Script (docker/start.sh)
# Cloud hosts (Railway, Render, Fly.io) inject a dynamic $PORT env var.
# This script configures Apache to listen on $PORT and ensures SQLite permissions.
set -euo pipefail

PORT="${PORT:-8080}"

# Update Apache's listening port from default 80 to $PORT.
sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

# Ensure local storage/ is writable by the Apache user (www-data).
mkdir -p /var/www/html/storage
chown -R www-data:www-data /var/www/html/storage

# If a custom persistent volume path is set (e.g. /data/database.sqlite), ensure its folder exists.
if [[ -n "${DB_SQLITE_PATH:-}" && "${DB_SQLITE_PATH}" != ":memory:" ]]; then
    sqlite_dir="$(dirname "${DB_SQLITE_PATH}")"
    mkdir -p "${sqlite_dir}"
    chown -R www-data:www-data "${sqlite_dir}"
fi

# Start Apache in the foreground so the container stays alive.
exec apache2-foreground
