#!/bin/sh
set -eu
port="${PORT:-10000}"
case "$port" in *[!0-9]*|'') echo "PORT must be numeric" >&2; exit 1;; esac
if [ "${MEDIA_STORAGE_PATH:-}" = "/var/data/media" ]; then
    mkdir -p /var/data/media
    chown www-data:www-data /var/data /var/data/media
fi
printf 'Listen 0.0.0.0:%s\n' "$port" > /etc/apache2/ports.conf
sed -i "s/<VirtualHost \*:80>/<VirtualHost *:${port}>/" /etc/apache2/sites-available/000-default.conf
exec "$@"
