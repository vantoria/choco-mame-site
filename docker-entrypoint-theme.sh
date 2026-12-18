#!/bin/sh
# Copies the theme from this image into the WordPress folder on every start,
# so a new deploy always brings the latest theme. Everything else in
# /var/www/html (uploads, plugins, settings) lives in the volume and is kept.
set -e

SRC=/usr/src/chocomame-theme
DEST=/var/www/html/wp-content/themes/chocomame

mkdir -p "$DEST"
rm -rf "$DEST"
cp -a "$SRC" "$DEST"
chown -R www-data:www-data /var/www/html/wp-content/themes

# Always-on helpers (login attempt limit). WordPress loads everything in
# mu-plugins by itself; they cannot be switched off in the admin.
mkdir -p /var/www/html/wp-content/mu-plugins
cp -a /usr/src/site-mu-plugins/. /var/www/html/wp-content/mu-plugins/
chown -R www-data:www-data /var/www/html/wp-content/mu-plugins

exec docker-entrypoint.sh "$@"
