#!/bin/bash

# Daily database backup script

BACKUP_DIR="/backups/mysql"
RETENTION_DAYS=30
DATE=$(date +%Y%m%d_%H%M%S)
BACKUP_FILE="$BACKUP_DIR/db_antrian_rs_$DATE.sql.gz"

# Create backup directory
mkdir -p $BACKUP_DIR

echo "[*] Starting database backup at $(date)"

# Backup database
docker exec antrian-mysql mysqldump \
    -u${DB_USER} \
    -p${DB_PASSWORD} \
    --all-databases \
    --single-transaction \
    --quick \
    --lock-tables=false | gzip > $BACKUP_FILE

if [ $? -eq 0 ]; then
    echo "[+] Backup completed: $BACKUP_FILE"
    
    # gsutil cp $BACKUP_FILE gs://hospital-backups/
    
    # Remove old backups
    find $BACKUP_DIR -name "db_antrian_rs_*.sql.gz" -mtime +$RETENTION_DAYS -delete
    echo "[+] Old backups cleaned (retention: $RETENTION_DAYS days)"
else
    echo "[-] Backup failed!"
    exit 1
fi
