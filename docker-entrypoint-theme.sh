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

exec docker-entrypoint.sh "$@"
