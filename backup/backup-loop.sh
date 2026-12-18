#!/bin/bash
# Waits for the backup hour (UTC) each day, then runs backup.sh.
# 19:00 UTC = 04:00 in Japan.
HOUR="${BACKUP_HOUR_UTC:-19}"
echo "backup: waiting for ${HOUR}:00 UTC each day. Run 'backup.sh' by hand to back up now."
while true; do
	now=$(date -u +%s)
	next=$(date -u -d "today ${HOUR}:00" +%s)
	[ "$next" -le "$now" ] && next=$(date -u -d "tomorrow ${HOUR}:00" +%s)
	sleep $((next - now))
	/usr/local/bin/backup.sh || echo "backup: FAILED at $(date -u)"
done
