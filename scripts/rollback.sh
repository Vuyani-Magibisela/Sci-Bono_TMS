#!/bin/bash

################################################################################
# Emergency Rollback Script
#
# Restores system from backup when deployment fails or issues are discovered
# after deployment.
#
# Usage: sudo ./scripts/rollback.sh [backup_name]
#
# If no backup name specified, uses the latest backup
#
# Example: sudo ./scripts/rollback.sh backup-20250109-143022
################################################################################

set -e
set -u

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

# Configuration
APP_DIR="/var/www/html/Sci-Bono_TrainingSys"
BACKUP_DIR="/var/backups/sci-bono-tms"
LOG_FILE="/var/log/sci-bono-rollback.log"
BACKUP_NAME=${1:-"latest"}

log() {
    echo -e "${GREEN}[$(date +'%Y-%m-%d %H:%M:%S')]${NC} $1" | tee -a "$LOG_FILE"
}

log_error() {
    echo -e "${RED}[$(date +'%Y-%m-%d %H:%M:%S')] ERROR:${NC} $1" | tee -a "$LOG_FILE"
}

log_warning() {
    echo -e "${YELLOW}[$(date +'%Y-%m-%d %H:%M:%S')] WARNING:${NC} $1" | tee -a "$LOG_FILE"
}

log_info() {
    echo -e "${BLUE}[$(date +'%Y-%m-%d %H:%M:%S')] INFO:${NC} $1" | tee -a "$LOG_FILE"
}

################################################################################
# Pre-Rollback Checks
################################################################################

pre_rollback_checks() {
    log "Running pre-rollback checks..."

    # Check if running as root
    if [ "$EUID" -ne 0 ]; then
        log_error "Please run as root (use sudo)"
        exit 1
    fi

    # Check if backup directory exists
    if [ ! -d "$BACKUP_DIR" ]; then
        log_error "Backup directory not found: $BACKUP_DIR"
        exit 1
    fi

    # Determine backup path
    if [ "$BACKUP_NAME" == "latest" ]; then
        BACKUP_PATH="$BACKUP_DIR/latest"
        if [ ! -L "$BACKUP_PATH" ]; then
            log_error "Latest backup symlink not found"
            exit 1
        fi
        BACKUP_PATH=$(readlink -f "$BACKUP_PATH")
    else
        BACKUP_PATH="$BACKUP_DIR/$BACKUP_NAME"
    fi

    # Check if backup exists
    if [ ! -d "$BACKUP_PATH" ]; then
        log_error "Backup not found: $BACKUP_PATH"
        echo ""
        echo "Available backups:"
        ls -1 "$BACKUP_DIR" | grep "^backup-"
        exit 1
    fi

    # Verify backup files
    local required_files=("database.sql.gz" "storage.tar.gz" "uploads.tar.gz" ".env" "manifest.txt")
    for file in "${required_files[@]}"; do
        if [ ! -f "$BACKUP_PATH/$file" ]; then
            log_error "Backup incomplete. Missing: $file"
            exit 1
        fi
    done

    log "✓ Pre-rollback checks passed"
    log_info "Using backup: $(basename "$BACKUP_PATH")"
}

################################################################################
# Display Backup Info
################################################################################

display_backup_info() {
    log "Backup Information:"

    if [ -f "$BACKUP_PATH/manifest.txt" ]; then
        cat "$BACKUP_PATH/manifest.txt" | while read line; do
            log_info "$line"
        done
    fi

    echo ""
}

################################################################################
# Confirmation
################################################################################

confirm_rollback() {
    echo ""
    echo "=========================================="
    echo -e "${RED}WARNING: ROLLBACK OPERATION${NC}"
    echo "=========================================="
    echo "This will:"
    echo "  1. Stop all services"
    echo "  2. Restore database from backup"
    echo "  3. Restore files from backup"
    echo "  4. Restart services"
    echo ""
    echo "Backup to restore: $(basename "$BACKUP_PATH")"
    echo ""
    echo -n "Are you sure you want to continue? (yes/no): "
    read confirmation

    if [ "$confirmation" != "yes" ]; then
        log_warning "Rollback cancelled by user"
        exit 0
    fi

    echo ""
    log "Rollback confirmed. Starting..."
}

################################################################################
# Stop Services
################################################################################

stop_services() {
    log "Stopping services..."

    # Stop web server
    if systemctl is-active --quiet apache2; then
        systemctl stop apache2
        log_info "Apache stopped"
    elif systemctl is-active --quiet httpd; then
        systemctl stop httpd
        log_info "Apache (httpd) stopped"
    fi

    # Stop PHP-FPM if present
    if systemctl is-active --quiet php8.2-fpm; then
        systemctl stop php8.2-fpm
        log_info "PHP-FPM stopped"
    fi

    log "✓ Services stopped"
}

################################################################################
# Create Pre-Rollback Backup
################################################################################

create_pre_rollback_backup() {
    log "Creating pre-rollback backup (safety measure)..."

    local timestamp=$(date +%Y%m%d-%H%M%S)
    local safety_backup="$BACKUP_DIR/pre-rollback-$timestamp"

    mkdir -p "$safety_backup"

    # Backup current database
    source "$APP_DIR/.env"
    mysqldump -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" | gzip > "$safety_backup/database.sql.gz" 2>/dev/null || log_warning "Database backup failed"

    # Backup current files
    tar -czf "$safety_backup/storage.tar.gz" -C "$APP_DIR" storage 2>/dev/null || log_warning "Storage backup failed"
    tar -czf "$safety_backup/uploads.tar.gz" -C "$APP_DIR/public" uploads 2>/dev/null || log_warning "Uploads backup failed"

    # Copy .env
    cp "$APP_DIR/.env" "$safety_backup/.env"

    log "✓ Pre-rollback backup created: $safety_backup"
}

################################################################################
# Restore Database
################################################################################

restore_database() {
    log "Restoring database..."

    # Load database credentials
    source "$APP_DIR/.env"

    # Drop all tables (clean slate)
    log_info "Dropping existing tables..."
    mysql -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" -e "SET FOREIGN_KEY_CHECKS = 0;" 2>/dev/null

    mysql -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" -e "
        SET FOREIGN_KEY_CHECKS = 0;
        SET @tables = NULL;
        SELECT GROUP_CONCAT('\`', table_name, '\`') INTO @tables
        FROM information_schema.tables
        WHERE table_schema = '$DB_NAME';
        SET @tables = CONCAT('DROP TABLE IF EXISTS ', @tables);
        PREPARE stmt FROM @tables;
        EXECUTE stmt;
        DEALLOCATE PREPARE stmt;
        SET FOREIGN_KEY_CHECKS = 1;
    " 2>/dev/null

    # Restore from backup
    log_info "Restoring database from backup..."
    zcat "$BACKUP_PATH/database.sql.gz" | mysql -u "$DB_USER" -p"$DB_PASS" "$DB_NAME"

    # Verify restoration
    local table_count=$(mysql -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" -e "SHOW TABLES;" -sN | wc -l)

    if [ "$table_count" -gt 20 ]; then
        log "✓ Database restored successfully ($table_count tables)"
    else
        log_error "Database restoration may have failed (only $table_count tables)"
        exit 1
    fi
}

################################################################################
# Restore Files
################################################################################

restore_files() {
    log "Restoring files..."

    cd "$APP_DIR"

    # Restore storage directory
    log_info "Restoring storage directory..."
    if [ -d "storage" ]; then
        rm -rf storage.backup
        mv storage storage.backup
    fi
    tar -xzf "$BACKUP_PATH/storage.tar.gz" -C .

    # Restore uploads directory
    log_info "Restoring uploads directory..."
    if [ -d "public/uploads" ]; then
        rm -rf public/uploads.backup
        mv public/uploads public/uploads.backup
    fi
    tar -xzf "$BACKUP_PATH/uploads.tar.gz" -C public

    # Restore .env file
    log_info "Restoring .env file..."
    cp "$BACKUP_PATH/.env" .env

    log "✓ Files restored successfully"
}

################################################################################
# Restore Code (Optional)
################################################################################

restore_code() {
    log "Checking code version..."

    cd "$APP_DIR"

    # If backup has git commit info, try to checkout that commit
    if [ -f "$BACKUP_PATH/manifest.txt" ]; then
        local git_commit=$(grep "Git Commit:" "$BACKUP_PATH/manifest.txt" | awk '{print $3}')

        if [ ! -z "$git_commit" ] && [ "$git_commit" != "N/A" ]; then
            log_info "Restoring code to commit: $git_commit"

            if [ -d ".git" ]; then
                git stash 2>/dev/null || true
                git checkout "$git_commit" 2>/dev/null || log_warning "Could not checkout commit $git_commit"
            fi
        fi
    fi

    log "✓ Code restoration complete"
}

################################################################################
# Set Permissions
################################################################################

set_permissions() {
    log "Setting file permissions..."

    cd "$APP_DIR"

    # Set ownership
    chown -R www-data:www-data .

    # Set directory permissions
    find . -type d -exec chmod 755 {} \;

    # Set file permissions
    find . -type f -exec chmod 644 {} \;

    # Make scripts executable
    chmod +x scripts/*.sh 2>/dev/null || true

    # Set writable directories
    chmod -R 775 storage/
    chmod -R 775 public/uploads/

    # Secure .env
    chmod 600 .env

    log "✓ Permissions set"
}

################################################################################
# Clear Caches
################################################################################

clear_caches() {
    log "Clearing caches..."

    cd "$APP_DIR"

    # Clear application cache
    if [ -d "storage/cache" ]; then
        rm -rf storage/cache/*
    fi

    log "✓ Caches cleared"
}

################################################################################
# Restart Services
################################################################################

restart_services() {
    log "Restarting services..."

    # Restart web server
    if systemctl list-units --type=service | grep -q apache2; then
        systemctl restart apache2
        log_info "Apache restarted"
    elif systemctl list-units --type=service | grep -q httpd; then
        systemctl restart httpd
        log_info "Apache (httpd) restarted"
    fi

    # Restart PHP-FPM if present
    if systemctl list-units --type=service | grep -q php8.2-fpm; then
        systemctl restart php8.2-fpm
        log_info "PHP-FPM restarted"
    fi

    log "✓ Services restarted"
}

################################################################################
# Verify Rollback
################################################################################

verify_rollback() {
    log "Verifying rollback..."

    cd "$APP_DIR"

    # Test database connection
    if php -r "
        require 'vendor/autoload.php';
        use App\Core\Database;
        try {
            \$db = Database::getInstance();
            \$pdo = \$db->getConnection();
            echo 'OK';
        } catch (Exception \$e) {
            echo 'FAILED';
            exit(1);
        }
    " | grep -q "OK"; then
        log_info "✓ Database connection working"
    else
        log_error "Database connection failed"
        exit 1
    fi

    # Test homepage
    local http_code=$(curl -s -o /dev/null -w "%{http_code}" http://localhost || echo "000")
    if [ "$http_code" == "200" ] || [ "$http_code" == "301" ] || [ "$http_code" == "302" ]; then
        log_info "✓ Homepage accessible (HTTP $http_code)"
    else
        log_warning "Homepage returned HTTP $http_code"
    fi

    # Check file permissions
    if [ -w "storage/logs" ]; then
        log_info "✓ File permissions correct"
    else
        log_warning "Storage directory not writable"
    fi

    log "✓ Rollback verification complete"
}

################################################################################
# Main
################################################################################

main() {
    echo ""
    echo "=========================================="
    echo "  Sci-Bono TMS Emergency Rollback"
    echo "=========================================="
    echo ""

    pre_rollback_checks
    display_backup_info
    confirm_rollback
    stop_services
    create_pre_rollback_backup
    restore_database
    restore_files
    restore_code
    set_permissions
    clear_caches
    restart_services
    verify_rollback

    echo ""
    echo "=========================================="
    echo -e "  ${GREEN}Rollback Completed Successfully${NC}"
    echo "=========================================="
    echo "Restored from: $(basename "$BACKUP_PATH")"
    echo "Pre-rollback backup: $(ls -t "$BACKUP_DIR" | grep "pre-rollback" | head -n1)"
    echo "=========================================="
    echo ""

    log "Rollback completed successfully"
}

main "$@"
