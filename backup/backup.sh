#!/bin/bash
# One backup: dump the database, pack it with wp-content, send it to the NAS
# share, then delete all but the newest $BACKUP_KEEP files for this site.
set -euo pipefail

SITE="${SITE:?}"
KEEP="${BACKUP_KEEP:-14}"
HOST="${BACKUP_SMB_HOST:?}"
SHARE="${BACKUP_SMB_SHARE:?}"

if [ -z "${BACKUP_SMB_PASSWORD:-}" ]; then
	echo "backup: BACKUP_SMB_PASSWORD is not set, nothing done."
	exit 1
fi

work=$(mktemp -d /tmp/backup.XXXXXX)
cleanup() { [ -n "$work" ] && [ -d "$work" ] && rm -r -- "$work"; }
trap cleanup EXIT
chmod 700 "$work"

# Login details go in a private file, not on the command line.
printf 'username = %s\npassword = %s\n' "${BACKUP_SMB_USER:-backup}" "$BACKUP_SMB_PASSWORD" > "$work/auth"
chmod 600 "$work/auth"
smb() { smbclient "//$HOST/$SHARE" -A "$work/auth" -t 120 -c "$1"; }

name="$SITE-$(date -u +%Y%m%d-%H%M).tar.gz"

MYSQL_PWD="$DB_PASSWORD" mariadb-dump -h "$DB_HOST" -u "$DB_USER" --single-transaction --skip-ssl "$DB_NAME" > "$work/db.sql"
tar -czf "$work/$name" -C "$work" db.sql -C /site wp-content

smb "mkdir $SITE" >/dev/null 2>&1 || true
smb "cd $SITE; lcd $work; put $name"

# Check it arrived with the same size before pruning old ones.
size=$(stat -c %s "$work/$name")
listing=$(smb "cd $SITE; ls $name" || true)
case "$listing" in
	*" $size "*) ;;
	*) echo "backup: $name did not arrive intact"; exit 1 ;;
esac

all=$(smb "cd $SITE; ls" || true)
old=$(printf '%s\n' "$all" | grep -o "$SITE-[0-9]\{8\}-[0-9]\{4\}\.tar\.gz" | sort -u | head -n -"$KEEP" || true)
for f in $old; do
	smb "cd $SITE; del $f"
done

echo "backup: sent $name ($size bytes) to //$HOST/$SHARE/$SITE"
