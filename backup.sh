#!/bin/bash
set -e

# Configuration
BACKUP_DIR="/var/www/helperssewatrust.org/backups"

# Navigate to the project root (where .env is located)
cd "$(dirname "$0")"

# Parse DB credentials from .env safely removing quotes and Windows return carriages
DB_USER=$(grep "^DB_USERNAME=" .env | cut -d '=' -f2- | tr -d '\r' | sed -e 's/^"//' -e 's/"$//' -e "s/^'//" -e "s/'$//")
DB_PASS=$(grep "^DB_PASSWORD=" .env | cut -d '=' -f2- | tr -d '\r' | sed -e 's/^"//' -e 's/"$//' -e "s/^'//" -e "s/'$//")
DB_NAME=$(grep "^DB_DATABASE=" .env | cut -d '=' -f2- | tr -d '\r' | sed -e 's/^"//' -e 's/"$//' -e "s/^'//" -e "s/'$//")
DB_HOST=$(grep "^DB_HOST=" .env | cut -d '=' -f2- | tr -d '\r' | sed -e 's/^"//' -e 's/"$//' -e "s/^'//" -e "s/'$//")

if [ -z "$DB_HOST" ]; then
    DB_HOST="127.0.0.1"
fi

DATE=$(date +%Y-%m-%d_%H%M%S)

# Create backup directory if it does not exist
mkdir -p "$BACKUP_DIR"

# Perform MySQL dump and compress it
echo "🚀 HST Backup: Dumping database $DB_NAME..."
mysqldump -h "$DB_HOST" -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" | gzip > "$BACKUP_DIR/backup_$DATE.sql.gz"

# Delete backups older than 7 days to save disk space
echo "🧹 HST Backup: Deleting local backups older than 7 days..."
find "$BACKUP_DIR" -type f -name "backup_*.sql.gz" -mtime +7 -delete

echo "✅ HST Backup: Successfully backed up to $BACKUP_DIR/backup_$DATE.sql.gz"
