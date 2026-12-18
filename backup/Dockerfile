# Nightly backup job: database dump + wp-content, sent to the NAS over Tailscale.
# Built on the same image as the database so the dump tool always matches it.
FROM mariadb:11
RUN apt-get update && apt-get install -y --no-install-recommends smbclient && rm -rf /var/lib/apt/lists/*
COPY backup.sh backup-loop.sh /usr/local/bin/
RUN chmod +x /usr/local/bin/backup.sh /usr/local/bin/backup-loop.sh
ENTRYPOINT ["/usr/local/bin/backup-loop.sh"]
