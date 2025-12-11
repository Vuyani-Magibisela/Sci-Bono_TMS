# Backup and Recovery Guide

Comprehensive backup and disaster recovery procedures for Sci-Bono Training Management System.

**Purpose:** Ensure data integrity and business continuity through reliable backup and recovery procedures.

**Target Audience:** System Administrators, DevOps Engineers

---

## Table of Contents

1. [Backup Strategy](#backup-strategy)
2. [Automated Backup Setup](#automated-backup-setup)
3. [Manual Backup Procedures](#manual-backup-procedures)
4. [Backup Verification](#backup-verification)
5. [Recovery Procedures](#recovery-procedures)
6. [Disaster Recovery Plan](#disaster-recovery-plan)
7. [Testing and Maintenance](#testing-and-maintenance)

---

## Backup Strategy

### What to Backup

The Sci-Bono TMS requires backing up three critical components:

1. **Database** - All application data
   - User accounts and enrollments
   - Courses, modules, and lessons
   - Assessments and submissions
   - Progress tracking

2. **User Files** - Uploaded content
   - `storage/` directory - certificates, logs, cache
   - `public/uploads/` directory - course resources, submissions

3. **Configuration** - System settings
   - `.env` file - environment variables
   - Web server configuration files
   - SSL certificates

### Backup Schedule

| Backup Type | Frequency | Retention | Storage Location |
|-------------|-----------|-----------|------------------|
| **Full Backup** | Daily at 2:00 AM | 30 days | Local + Off-site |
| **Incremental** | Every 6 hours | 7 days | Local only |
| **Pre-Deployment** | Before each deployment | 10 versions | Local |
| **Monthly Archive** | 1st of month | 12 months | Off-site only |

### Backup Locations

- **Primary:** Local server - `/var/backups/sci-bono-tms/`
- **Secondary:** Off-site cloud storage (AWS S3, Backblaze, Wasabi)
- **Tertiary:** External hard drive (monthly, stored off-site)

### Recovery Time Objective (RTO)

- **Database:** 30 minutes
- **Full System:** 2 hours
- **Individual Files:** 15 minutes

### Recovery Point Objective (RPO)

- **Maximum data loss acceptable:** 6 hours
- **Target data loss:** < 24 hours

---

## Automated Backup Setup

### Daily Backup Script

The system includes an automated backup script at `scripts/backup_production.sh`.

**Features:**
- Database dump with compression
- File system backup (storage and uploads)
- Configuration backup
- Automatic old backup cleanup
- Email notifications on failure

### Installation

1. **Verify backup script exists:**
   ```bash
   ls -l /var/www/html/Sci-Bono_TrainingSys/scripts/backup_production.sh
   ```

2. **Make script executable:**
   ```bash
   chmod +x /var/www/html/Sci-Bono_TrainingSys/scripts/backup_production.sh
   ```

3. **Test backup script:**
   ```bash
   sudo /var/www/html/Sci-Bono_TrainingSys/scripts/backup_production.sh
   ```

4. **Verify backup created:**
   ```bash
   ls -lh /var/backups/sci-bono-tms/
   ```

### Automated Schedule

Set up automated backups using cron:

```bash
# Edit root crontab
sudo crontab -e

# Add the following lines:

# Daily full backup at 2:00 AM
0 2 * * * /var/www/html/Sci-Bono_TrainingSys/scripts/backup_production.sh >> /var/log/sci-bono-backup.log 2>&1

# Incremental backup every 6 hours (6 AM, 12 PM, 6 PM, 12 AM)
0 */6 * * * /var/www/html/Sci-Bono_TrainingSys/scripts/backup_incremental.sh >> /var/log/sci-bono-backup.log 2>&1

# Weekly backup verification every Sunday at 3:00 AM
0 3 * * 0 /var/www/html/Sci-Bono_TrainingSys/scripts/verify_backup.sh >> /var/log/sci-bono-backup.log 2>&1
```

### Email Notifications

Configure email alerts for backup failures:

```bash
# Install mail utilities
sudo apt install mailutils

# Configure email in backup script
ADMIN_EMAIL="admin@sci-bono.co.za"
BACKUP_EMAIL="backups@sci-bono.co.za"
```

The backup script will automatically send emails on:
- Backup failures
- Low disk space warnings
- Verification failures

---

## Manual Backup Procedures

### Full Manual Backup

Use when:
- Before major system changes
- Before software updates
- For testing purposes

**Steps:**

1. **Create backup directory:**
   ```bash
   BACKUP_DIR="/var/backups/sci-bono-tms/manual-$(date +%Y%m%d-%H%M%S)"
   sudo mkdir -p "$BACKUP_DIR"
   ```

2. **Backup database:**
   ```bash
   cd /var/www/html/Sci-Bono_TrainingSys
   source .env

   sudo mysqldump -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" | gzip > "$BACKUP_DIR/database.sql.gz"
   ```

3. **Backup files:**
   ```bash
   sudo tar -czf "$BACKUP_DIR/storage.tar.gz" -C /var/www/html/Sci-Bono_TrainingSys storage
   sudo tar -czf "$BACKUP_DIR/uploads.tar.gz" -C /var/www/html/Sci-Bono_TrainingSys/public uploads
   ```

4. **Backup configuration:**
   ```bash
   sudo cp /var/www/html/Sci-Bono_TrainingSys/.env "$BACKUP_DIR/.env"
   sudo cp -r /etc/apache2/sites-available "$BACKUP_DIR/apache-config"
   ```

5. **Create manifest:**
   ```bash
   cat > "$BACKUP_DIR/manifest.txt" <<EOF
   Backup Created: $(date)
   Type: Manual Full Backup
   Database: $DB_NAME
   PHP Version: $(php -v | head -n 1)
   Server: $(hostname)
   Created By: $(whoami)
   EOF
   ```

6. **Verify backup:**
   ```bash
   ls -lh "$BACKUP_DIR"
   du -sh "$BACKUP_DIR"
   ```

### Database-Only Backup

Quick backup of database only:

```bash
cd /var/www/html/Sci-Bono_TrainingSys
source .env

mysqldump -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" | gzip > "/tmp/sci-bono-db-$(date +%Y%m%d-%H%M%S).sql.gz"
```

### Files-Only Backup

Backup uploaded files only:

```bash
tar -czf "/tmp/sci-bono-files-$(date +%Y%m%d-%H%M%S).tar.gz" \
    -C /var/www/html/Sci-Bono_TrainingSys \
    storage \
    public/uploads
```

---

## Backup Verification

### Automated Verification

Create verification script: `scripts/verify_backup.sh`

```bash
#!/bin/bash

BACKUP_DIR="/var/backups/sci-bono-tms"
LATEST_BACKUP="$BACKUP_DIR/latest"

echo "Verifying latest backup..."

# Check if backup exists
if [ ! -L "$LATEST_BACKUP" ]; then
    echo "ERROR: Latest backup not found"
    exit 1
fi

BACKUP_PATH=$(readlink -f "$LATEST_BACKUP")

# Verify required files exist
FILES=("database.sql.gz" "storage.tar.gz" "uploads.tar.gz" ".env")
for file in "${FILES[@]}"; do
    if [ ! -f "$BACKUP_PATH/$file" ]; then
        echo "ERROR: Missing file: $file"
        exit 1
    fi
done

# Verify database dump integrity
if ! gunzip -t "$BACKUP_PATH/database.sql.gz" 2>/dev/null; then
    echo "ERROR: Database backup is corrupted"
    exit 1
fi

# Verify tar archives integrity
if ! tar -tzf "$BACKUP_PATH/storage.tar.gz" >/dev/null 2>&1; then
    echo "ERROR: Storage backup is corrupted"
    exit 1
fi

if ! tar -tzf "$BACKUP_PATH/uploads.tar.gz" >/dev/null 2>&1; then
    echo "ERROR: Uploads backup is corrupted"
    exit 1
fi

# Check backup age
BACKUP_AGE=$(find "$BACKUP_PATH" -type d -mtime +2 | wc -l)
if [ "$BACKUP_AGE" -gt 0 ]; then
    echo "WARNING: Latest backup is more than 2 days old"
fi

echo "✓ Backup verification passed"
exit 0
```

### Manual Verification

Verify a backup manually:

```bash
BACKUP_PATH="/var/backups/sci-bono-tms/backup-20250109-020000"

# 1. Check files exist
ls -lh "$BACKUP_PATH"

# 2. Test database dump
gunzip -t "$BACKUP_PATH/database.sql.gz"
echo "Database: OK"

# 3. Test tar archives
tar -tzf "$BACKUP_PATH/storage.tar.gz" | head -10
tar -tzf "$BACKUP_PATH/uploads.tar.gz" | head -10
echo "Archives: OK"

# 4. Check file sizes
du -sh "$BACKUP_PATH"/*
```

Expected output:
```
10M     database.sql.gz     (varies based on data)
50M     storage.tar.gz      (varies based on files)
200M    uploads.tar.gz      (varies based on uploads)
4.0K    .env
4.0K    manifest.txt
```

---

## Recovery Procedures

### Full System Recovery

Use when:
- Complete system failure
- Catastrophic data loss
- Migrating to new server

**Steps:**

1. **Prepare new server** (if applicable)
   - Install Ubuntu 22.04 LTS
   - Follow DEPLOYMENT_GUIDE.md sections 1-4
   - Do NOT run migrations or seeds yet

2. **Locate backup:**
   ```bash
   BACKUP_PATH="/var/backups/sci-bono-tms/backup-20250109-020000"
   # Or use latest
   BACKUP_PATH="/var/backups/sci-bono-tms/latest"
   ```

3. **Restore database:**
   ```bash
   cd /var/www/html/Sci-Bono_TrainingSys
   source .env

   # Create database if it doesn't exist
   mysql -u root -p -e "CREATE DATABASE IF NOT EXISTS $DB_NAME;"

   # Restore from backup
   zcat "$BACKUP_PATH/database.sql.gz" | mysql -u "$DB_USER" -p"$DB_PASS" "$DB_NAME"

   # Verify restoration
   mysql -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" -e "SHOW TABLES;"
   ```

4. **Restore files:**
   ```bash
   cd /var/www/html/Sci-Bono_TrainingSys

   # Backup current files (if any)
   [ -d storage ] && mv storage storage.old
   [ -d public/uploads ] && mv public/uploads public/uploads.old

   # Restore from backup
   tar -xzf "$BACKUP_PATH/storage.tar.gz" -C .
   tar -xzf "$BACKUP_PATH/uploads.tar.gz" -C public

   # Set permissions
   chown -R www-data:www-data storage
   chown -R www-data:www-data public/uploads
   chmod -R 775 storage
   chmod -R 775 public/uploads
   ```

5. **Restore configuration:**
   ```bash
   cp "$BACKUP_PATH/.env" .env
   chmod 600 .env
   chown www-data:www-data .env
   ```

6. **Verify and restart:**
   ```bash
   # Test database connection
   php -r "
       require 'vendor/autoload.php';
       use App\Core\Database;
       \$db = Database::getInstance();
       echo 'Database: OK\n';
   "

   # Restart services
   systemctl restart apache2
   systemctl restart mysql

   # Run smoke tests
   bash scripts/smoke_test.sh
   ```

**Expected time:** 30-60 minutes

### Database-Only Recovery

Use when:
- Database corruption
- Accidental data deletion
- Rollback needed

**Steps:**

1. **Stop application (prevent new writes):**
   ```bash
   systemctl stop apache2
   ```

2. **Backup current database:**
   ```bash
   cd /var/www/html/Sci-Bono_TrainingSys
   source .env

   mysqldump -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" | gzip > "/tmp/pre-restore-$(date +%Y%m%d-%H%M%S).sql.gz"
   ```

3. **Drop and recreate database:**
   ```bash
   mysql -u root -p -e "DROP DATABASE $DB_NAME;"
   mysql -u root -p -e "CREATE DATABASE $DB_NAME CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci;"
   ```

4. **Restore from backup:**
   ```bash
   BACKUP_PATH="/var/backups/sci-bono-tms/latest"
   zcat "$BACKUP_PATH/database.sql.gz" | mysql -u "$DB_USER" -p"$DB_PASS" "$DB_NAME"
   ```

5. **Verify restoration:**
   ```bash
   mysql -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" -e "
       SELECT COUNT(*) as user_count FROM users;
       SELECT COUNT(*) as course_count FROM courses;
       SELECT COUNT(*) as enrollment_count FROM enrollments;
   "
   ```

6. **Restart application:**
   ```bash
   systemctl start apache2
   ```

**Expected time:** 15-20 minutes

### File Recovery

Use when:
- Accidental file deletion
- File corruption
- Need specific files restored

**Restore specific uploaded file:**

```bash
BACKUP_PATH="/var/backups/sci-bono-tms/latest"

# List files in backup
tar -tzf "$BACKUP_PATH/uploads.tar.gz" | grep "filename.pdf"

# Extract specific file
tar -xzf "$BACKUP_PATH/uploads.tar.gz" -C /tmp uploads/courses/123/filename.pdf

# Copy to correct location
cp /tmp/uploads/courses/123/filename.pdf /var/www/html/Sci-Bono_TrainingSys/public/uploads/courses/123/
chown www-data:www-data /var/www/html/Sci-Bono_TrainingSys/public/uploads/courses/123/filename.pdf
```

**Restore entire uploads directory:**

```bash
cd /var/www/html/Sci-Bono_TrainingSys/public

# Backup current uploads
mv uploads uploads.backup

# Restore from backup
tar -xzf "$BACKUP_PATH/uploads.tar.gz" -C .

# Set permissions
chown -R www-data:www-data uploads
chmod -R 775 uploads
```

### Point-in-Time Recovery

For recovering to a specific date/time:

1. **List available backups:**
   ```bash
   ls -lh /var/backups/sci-bono-tms/ | grep "backup-"
   ```

2. **Select backup closest to desired time:**
   ```bash
   # Example: Restore to January 8, 2025 at 14:00
   BACKUP_PATH="/var/backups/sci-bono-tms/backup-20250108-140000"
   ```

3. **Follow full recovery or database-only recovery procedures above**

---

## Disaster Recovery Plan

### Disaster Scenarios

| Scenario | Impact | Recovery Procedure | RTO |
|----------|--------|-------------------|-----|
| **Server hardware failure** | Total system down | Full system recovery on new hardware | 4 hours |
| **Database corruption** | Data integrity issues | Database-only recovery | 30 min |
| **Ransomware attack** | Data encrypted | Full system recovery from clean backup | 4 hours |
| **Accidental deletion** | Specific data lost | Point-in-time recovery | 1 hour |
| **Data center outage** | Total system down | Recovery on backup data center | 8 hours |
| **Natural disaster** | Complete loss | Recovery from off-site backups | 24 hours |

### Emergency Contact List

```
Primary Administrator:    [Name] [Phone] [Email]
Backup Administrator:     [Name] [Phone] [Email]
Database Administrator:   [Name] [Phone] [Email]
Hosting Provider Support: [Support Number] [Email]
Management Contact:       [Name] [Phone] [Email]
```

### Disaster Recovery Steps

1. **Assess the situation**
   - Identify the type and scope of disaster
   - Determine data loss extent
   - Activate incident response team

2. **Notify stakeholders**
   - Management team
   - IT team
   - Users (if extended downtime expected)

3. **Secure environment**
   - Isolate compromised systems
   - Preserve evidence (if security incident)
   - Document everything

4. **Execute recovery plan**
   - Follow appropriate recovery procedure
   - Verify data integrity
   - Test critical functions

5. **Resume operations**
   - Bring system online
   - Monitor closely for 24-48 hours
   - Update users on status

6. **Post-incident review**
   - Document lessons learned
   - Update disaster recovery plan
   - Improve backup procedures

---

## Testing and Maintenance

### Monthly Backup Test

Perform monthly recovery testing:

```bash
# Test script: scripts/test_backup_recovery.sh

#!/bin/bash
echo "Monthly Backup Recovery Test"
echo "Date: $(date)"

# 1. Create test database
mysql -u root -p -e "CREATE DATABASE sci_bono_tms_test;"

# 2. Restore latest backup to test database
LATEST_BACKUP="/var/backups/sci-bono-tms/latest"
zcat "$LATEST_BACKUP/database.sql.gz" | mysql -u root -p sci_bono_tms_test

# 3. Verify data
mysql -u root -p sci_bono_tms_test -e "
    SELECT 'Users:' as '', COUNT(*) as count FROM users UNION ALL
    SELECT 'Courses:', COUNT(*) FROM courses UNION ALL
    SELECT 'Enrollments:', COUNT(*) FROM enrollments;
"

# 4. Cleanup
mysql -u root -p -e "DROP DATABASE sci_bono_tms_test;"

echo "✓ Backup recovery test completed"
```

### Quarterly Full Recovery Drill

Every 3 months, perform full disaster recovery drill:

1. Set up isolated test environment
2. Perform complete system recovery
3. Verify all functionality
4. Document time taken
5. Identify improvement areas
6. Update procedures

### Backup Monitoring

Monitor backup health:

```bash
# Create monitoring script: scripts/monitor_backups.sh

#!/bin/bash

BACKUP_DIR="/var/backups/sci-bono-tms"
ALERT_EMAIL="admin@sci-bono.co.za"

# Check if backup exists from last 24 hours
RECENT_BACKUP=$(find "$BACKUP_DIR" -type d -name "backup-*" -mtime -1 | wc -l)

if [ "$RECENT_BACKUP" -eq 0 ]; then
    echo "ALERT: No backup in last 24 hours" | mail -s "Backup Alert" "$ALERT_EMAIL"
fi

# Check disk space
DISK_USAGE=$(df -h "$BACKUP_DIR" | awk 'NR==2 {print $5}' | sed 's/%//')

if [ "$DISK_USAGE" -gt 80 ]; then
    echo "ALERT: Backup disk usage at $DISK_USAGE%" | mail -s "Backup Disk Alert" "$ALERT_EMAIL"
fi

# Check backup sizes
LATEST_DB_SIZE=$(du -m "$BACKUP_DIR/latest/database.sql.gz" | cut -f1)

if [ "$LATEST_DB_SIZE" -lt 5 ]; then
    echo "WARNING: Database backup unusually small: ${LATEST_DB_SIZE}MB" | mail -s "Backup Size Warning" "$ALERT_EMAIL"
fi
```

Run monitoring daily via cron:
```bash
0 9 * * * /var/www/html/Sci-Bono_TrainingSys/scripts/monitor_backups.sh
```

### Backup Retention Cleanup

Automatic cleanup of old backups:

```bash
# Keep last 30 daily backups
find /var/backups/sci-bono-tms -type d -name "backup-*" -mtime +30 -exec rm -rf {} \;

# Keep monthly backups for 12 months
# Monthly backups are those from the 1st of the month
```

---

## Off-Site Backup Configuration

### AWS S3 Setup

1. **Install AWS CLI:**
   ```bash
   apt install awscli
   aws configure
   ```

2. **Create S3 bucket:**
   ```bash
   aws s3 mb s3://sci-bono-tms-backups --region af-south-1
   ```

3. **Configure encryption:**
   ```bash
   aws s3api put-bucket-encryption \
       --bucket sci-bono-tms-backups \
       --server-side-encryption-configuration \
       '{"Rules": [{"ApplyServerSideEncryptionByDefault": {"SSEAlgorithm": "AES256"}}]}'
   ```

4. **Sync backups to S3:**
   ```bash
   # Add to backup script
   aws s3 sync /var/backups/sci-bono-tms/ s3://sci-bono-tms-backups/ \
       --exclude "latest" \
       --storage-class STANDARD_IA
   ```

### Backblaze B2 Setup

1. **Install B2 CLI:**
   ```bash
   pip install b2
   b2 authorize-account <applicationKeyId> <applicationKey>
   ```

2. **Create bucket:**
   ```bash
   b2 create-bucket sci-bono-tms-backups allPrivate
   ```

3. **Sync backups:**
   ```bash
   b2 sync /var/backups/sci-bono-tms/ b2://sci-bono-tms-backups
   ```

---

## Backup Checklist

### Daily Tasks
- [ ] Verify automated backup completed
- [ ] Check backup log for errors
- [ ] Monitor disk space

### Weekly Tasks
- [ ] Review backup sizes
- [ ] Test backup file integrity
- [ ] Check off-site sync status

### Monthly Tasks
- [ ] Perform recovery test
- [ ] Review retention policy
- [ ] Clean up old backups
- [ ] Update documentation

### Quarterly Tasks
- [ ] Full disaster recovery drill
- [ ] Review and update procedures
- [ ] Test off-site restore
- [ ] Audit backup security

---

## Troubleshooting

### Backup Fails

**Problem:** Backup script exits with error

**Solutions:**
1. Check disk space: `df -h /var/backups`
2. Verify MySQL credentials in `.env`
3. Check permissions: `ls -ld /var/backups/sci-bono-tms`
4. Review error log: `tail -50 /var/log/sci-bono-backup.log`

### Cannot Restore Database

**Problem:** Database restore fails

**Solutions:**
1. Verify backup integrity: `gunzip -t database.sql.gz`
2. Check MySQL is running: `systemctl status mysql`
3. Verify database exists: `mysql -e "SHOW DATABASES;"`
4. Check for disk space: `df -h /var/lib/mysql`

### Slow Backup Process

**Problem:** Backups taking too long

**Solutions:**
1. Use `--single-transaction` for mysqldump
2. Exclude unnecessary data
3. Compress with `pigz` instead of `gzip` (parallel compression)
4. Consider incremental backups

---

**Last Updated:** Sprint 6 - Production Deployment
**Review Frequency:** Monthly
**Next Review:** [Date]
