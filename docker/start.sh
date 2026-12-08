#!/usr/bin/env bash
set -euo pipefail

PORT="${PORT:-8080}"

sed -ri "s/Listen 80/Listen ${PORT}/g" /etc/apache2/ports.conf
sed -ri "s/:80>/:${PORT}>/g" /etc/apache2/sites-available/000-default.conf

mkdir -p /var/www/html/storage
chown -R www-data:www-data /var/www/html/storage

if [[ -n "${DB_SQLITE_PATH:-}" && "${DB_SQLITE_PATH}" != ":memory:" ]]; then
    sqlite_dir="$(dirname "${DB_SQLITE_PATH}")"
    mkdir -p "${sqlite_dir}"
    chown -R www-data:www-data "${sqlite_dir}"
fi

exec apache2-foreground
