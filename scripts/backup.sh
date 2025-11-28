#!/bin/bash

###############################################
# Database Backup Script
# Sci-Bono Training Management System
###############################################
# Usage: ./scripts/backup.sh
# Creates a timestamped backup of the database
###############################################

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m' # No Color

# Get script directory
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
ROOT_DIR="$(dirname "$SCRIPT_DIR")"

# Load environment variables from .env file
if [ -f "$ROOT_DIR/.env" ]; then
    export $(grep -v '^#' "$ROOT_DIR/.env" | xargs)
else
    echo -e "${RED}✗ Error: .env file not found${NC}"
    echo "Please copy .env.example to .env and configure your database settings"
    exit 1
fi

# Database configuration
DB_HOST="${DB_HOST:-localhost}"
DB_PORT="${DB_PORT:-3306}"
DB_DATABASE="${DB_DATABASE:-sci_bono_tms}"
DB_USERNAME="${DB_USERNAME:-root}"
DB_PASSWORD="${DB_PASSWORD}"

# Backup configuration
BACKUP_DIR="$ROOT_DIR/storage/backups"
TIMESTAMP=$(date +"%Y%m%d_%H%M%S")
BACKUP_FILE="$BACKUP_DIR/${DB_DATABASE}_${TIMESTAMP}.sql"

# Create backup directory if it doesn't exist
mkdir -p "$BACKUP_DIR"

# Display header
echo "============================================"
echo "  Sci-Bono TMS - Database Backup"
echo "============================================"
echo ""
echo "Database: $DB_DATABASE"
echo "Host: $DB_HOST:$DB_PORT"
echo "Backup file: $BACKUP_FILE"
echo ""

# Perform backup
echo "Creating backup..."
if [ -n "$DB_PASSWORD" ]; then
    mysqldump -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USERNAME" -p"$DB_PASSWORD" \
        --single-transaction \
        --routines \
        --triggers \
        "$DB_DATABASE" > "$BACKUP_FILE" 2>&1
else
    mysqldump -h "$DB_HOST" -P "$DB_PORT" -u "$DB_USERNAME" \
        --single-transaction \
        --routines \
        --triggers \
        "$DB_DATABASE" > "$BACKUP_FILE" 2>&1
fi

# Check if backup was successful
if [ $? -eq 0 ]; then
    # Get file size
    FILE_SIZE=$(du -h "$BACKUP_FILE" | cut -f1)

    echo -e "${GREEN}✓ Backup completed successfully${NC}"
    echo ""
    echo "Backup details:"
    echo "  File: $BACKUP_FILE"
    echo "  Size: $FILE_SIZE"
    echo ""

    # Compress backup
    echo "Compressing backup..."
    gzip "$BACKUP_FILE"

    if [ $? -eq 0 ]; then
        COMPRESSED_SIZE=$(du -h "${BACKUP_FILE}.gz" | cut -f1)
        echo -e "${GREEN}✓ Backup compressed successfully${NC}"
        echo "  Compressed file: ${BACKUP_FILE}.gz"
        echo "  Compressed size: $COMPRESSED_SIZE"
    fi

    # Clean up old backups (keep last 30 days)
    echo ""
    echo "Cleaning up old backups (keeping last 30 days)..."
    find "$BACKUP_DIR" -name "*.sql.gz" -type f -mtime +30 -delete
    REMAINING=$(find "$BACKUP_DIR" -name "*.sql.gz" -type f | wc -l)
    echo -e "${GREEN}✓ Cleanup complete${NC}"
    echo "  Backups remaining: $REMAINING"

    echo ""
    echo "============================================"
    echo "  Backup completed successfully!"
    echo "============================================"
    echo ""
    exit 0
else
    echo -e "${RED}✗ Backup failed${NC}"
    echo ""
    echo "Please check:"
    echo "  1. Database credentials in .env file"
    echo "  2. mysqldump is installed and in PATH"
    echo "  3. Database exists and is accessible"
    echo ""
    # Remove failed backup file if it exists
    [ -f "$BACKUP_FILE" ] && rm "$BACKUP_FILE"
    exit 1
fi
