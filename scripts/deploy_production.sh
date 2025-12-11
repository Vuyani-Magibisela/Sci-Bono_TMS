#!/bin/bash

################################################################################
# Sci-Bono TMS - Production Deployment Script
#
# This script orchestrates the entire production deployment process:
# - Pre-deployment checks
# - Backup creation
# - Code deployment
# - Dependency installation
# - Database migrations
# - Permission setting
# - Service restart
# - Post-deployment verification
#
# Usage: sudo ./scripts/deploy_production.sh [version]
# Example: sudo ./scripts/deploy_production.sh v1.0.0
################################################################################

set -e  # Exit on error
set -u  # Exit on undefined variable

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Configuration
APP_DIR="/var/www/html/Sci-Bono_TrainingSys"
BACKUP_DIR="/var/backups/sci-bono-tms"
LOG_FILE="/var/log/sci-bono-deploy.log"
VERSION=${1:-"latest"}
DEPLOY_USER="www-data"

# Timestamp for this deployment
TIMESTAMP=$(date +%Y%m%d-%H%M%S)

################################################################################
# Logging Functions
################################################################################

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
# Pre-Deployment Checks
################################################################################

pre_deployment_checks() {
    log "Running pre-deployment checks..."

    # Check if running as root
    if [ "$EUID" -ne 0 ]; then
        log_error "Please run as root (use sudo)"
        exit 1
    fi

    # Check if application directory exists
    if [ ! -d "$APP_DIR" ]; then
        log_error "Application directory not found: $APP_DIR"
        exit 1
    fi

    # Check if .env file exists
    if [ ! -f "$APP_DIR/.env" ]; then
        log_error ".env file not found. Please configure environment variables."
        exit 1
    fi

    # Check required commands
    local required_commands=("git" "php" "composer" "mysql")
    for cmd in "${required_commands[@]}"; do
        if ! command -v "$cmd" &> /dev/null; then
            log_error "Required command not found: $cmd"
            exit 1
        fi
    done

    # Check PHP version
    local php_version=$(php -r 'echo PHP_VERSION;')
    local php_major=$(echo "$php_version" | cut -d. -f1)
    if [ "$php_major" -lt 8 ]; then
        log_error "PHP 8.0+ required. Current version: $php_version"
        exit 1
    fi

    # Check disk space (require at least 1GB free)
    local free_space=$(df -BG "$APP_DIR" | awk 'NR==2 {print $4}' | sed 's/G//')
    if [ "$free_space" -lt 1 ]; then
        log_error "Insufficient disk space. At least 1GB required."
        exit 1
    fi

    # Test database connection
    cd "$APP_DIR"
    if ! php -r "
        require 'vendor/autoload.php';
        use App\Core\Database;
        try {
            \$db = Database::getInstance();
            echo 'OK';
        } catch (Exception \$e) {
            echo 'FAILED';
            exit(1);
        }
    " > /dev/null 2>&1; then
        log_error "Database connection test failed"
        exit 1
    fi

    log "✓ Pre-deployment checks passed"
}

################################################################################
# Backup
################################################################################

create_backup() {
    log "Creating backup..."

    # Create backup directory if not exists
    mkdir -p "$BACKUP_DIR"

    local backup_name="backup-${TIMESTAMP}"
    local backup_path="${BACKUP_DIR}/${backup_name}"

    mkdir -p "$backup_path"

    # Backup database
    log_info "Backing up database..."
    source "$APP_DIR/.env"
    mysqldump -u "$DB_USER" -p"$DB_PASS" "$DB_NAME" | gzip > "${backup_path}/database.sql.gz"

    # Backup uploads and storage
    log_info "Backing up files..."
    tar -czf "${backup_path}/storage.tar.gz" -C "$APP_DIR" storage
    tar -czf "${backup_path}/uploads.tar.gz" -C "$APP_DIR/public" uploads

    # Backup .env
    cp "$APP_DIR/.env" "${backup_path}/.env"

    # Create backup manifest
    cat > "${backup_path}/manifest.txt" <<EOF
Backup Created: $(date)
Version: $VERSION
Application Directory: $APP_DIR
Database: $DB_NAME
PHP Version: $(php -v | head -n 1)
EOF

    # Create symlink to latest backup
    ln -sfn "$backup_path" "${BACKUP_DIR}/latest"

    log "✓ Backup created: $backup_path"
    echo "$backup_path" > /tmp/last_backup_path.txt
}

################################################################################
# Code Deployment
################################################################################

deploy_code() {
    log "Deploying code..."

    cd "$APP_DIR"

    # Stash any local changes
    if [ -d ".git" ]; then
        log_info "Stashing local changes..."
        git stash

        # Fetch latest changes
        log_info "Fetching latest code..."
        git fetch origin

        # Checkout specified version
        if [ "$VERSION" == "latest" ]; then
            log_info "Pulling latest from main branch..."
            git pull origin main
        else
            log_info "Checking out version: $VERSION"
            git checkout "$VERSION"
        fi
    else
        log_warning "Not a git repository. Skipping git operations."
    fi

    log "✓ Code deployed"
}

################################################################################
# Dependencies
################################################################################

install_dependencies() {
    log "Installing dependencies..."

    cd "$APP_DIR"

    # Install composer dependencies
    log_info "Running composer install..."
    sudo -u "$DEPLOY_USER" composer install --no-dev --optimize-autoloader --no-interaction

    # Clear composer cache
    composer clear-cache

    log "✓ Dependencies installed"
}

################################################################################
# Database Migration
################################################################################

run_migrations() {
    log "Running database migrations..."

    cd "$APP_DIR"

    # Check if migration script exists
    if [ -f "scripts/migrate_sprint6.php" ]; then
        log_info "Running Sprint 6 migrations..."
        php scripts/migrate_sprint6.php
    fi

    # Run any pending migrations
    if [ -d "database/migrations" ]; then
        for migration in database/migrations/*.sql; do
            if [ -f "$migration" ]; then
                log_info "Checking migration: $(basename "$migration")"
                # Migration logic here (would need migration tracking table)
            fi
        done
    fi

    log "✓ Migrations completed"
}

################################################################################
# Permissions
################################################################################

set_permissions() {
    log "Setting file permissions..."

    cd "$APP_DIR"

    # Set ownership
    chown -R "$DEPLOY_USER:$DEPLOY_USER" .

    # Set directory permissions
    find . -type d -exec chmod 755 {} \;

    # Set file permissions
    find . -type f -exec chmod 644 {} \;

    # Make scripts executable
    chmod +x scripts/*.sh

    # Set writable directories
    chmod -R 775 storage/
    chmod -R 775 public/uploads/

    # Secure .env
    chmod 600 .env

    log "✓ Permissions set"
}

################################################################################
# Cache Management
################################################################################

clear_caches() {
    log "Clearing caches..."

    cd "$APP_DIR"

    # Clear application cache
    if [ -d "storage/cache" ]; then
        rm -rf storage/cache/*
    fi

    # Clear logs older than 30 days
    find storage/logs -name "*.log" -mtime +30 -delete 2>/dev/null || true

    # Clear OPcache
    service apache2 reload 2>/dev/null || service httpd reload 2>/dev/null || true

    log "✓ Caches cleared"
}

################################################################################
# Service Restart
################################################################################

restart_services() {
    log "Restarting services..."

    # Restart web server
    if systemctl is-active --quiet apache2; then
        systemctl restart apache2
        log_info "Apache restarted"
    elif systemctl is-active --quiet httpd; then
        systemctl restart httpd
        log_info "Apache (httpd) restarted"
    else
        log_warning "Web server not found or not running"
    fi

    # Restart PHP-FPM if present
    if systemctl is-active --quiet php8.2-fpm; then
        systemctl restart php8.2-fpm
        log_info "PHP-FPM restarted"
    fi

    log "✓ Services restarted"
}

################################################################################
# Post-Deployment Verification
################################################################################

run_smoke_tests() {
    log "Running smoke tests..."

    cd "$APP_DIR"

    if [ -f "scripts/smoke_test.sh" ]; then
        bash scripts/smoke_test.sh
    else
        # Basic smoke test
        log_info "Testing application homepage..."
        if curl -s -o /dev/null -w "%{http_code}" http://localhost | grep -q "200\|301\|302"; then
            log_info "✓ Homepage accessible"
        else
            log_error "Homepage not accessible"
            return 1
        fi

        log_info "Testing database connection..."
        if php -r "
            require 'vendor/autoload.php';
            use App\Core\Database;
            \$db = Database::getInstance();
            echo 'OK';
        " > /dev/null 2>&1; then
            log_info "✓ Database accessible"
        else
            log_error "Database not accessible"
            return 1
        fi
    fi

    log "✓ Smoke tests passed"
}

################################################################################
# Post-Deployment Tasks
################################################################################

post_deployment() {
    log "Running post-deployment tasks..."

    cd "$APP_DIR"

    if [ -f "scripts/post_deploy.sh" ]; then
        bash scripts/post_deploy.sh
    fi

    # Send deployment notification (if configured)
    # slack_notify "Deployment $VERSION completed successfully" || true
    # email_notify "admin@sci-bono.co.za" "Deployment Complete" || true

    log "✓ Post-deployment tasks completed"
}

################################################################################
# Rollback
################################################################################

rollback() {
    log_error "Deployment failed. Initiating rollback..."

    if [ -f /tmp/last_backup_path.txt ]; then
        local backup_path=$(cat /tmp/last_backup_path.txt)

        if [ -d "$backup_path" ]; then
            log "Restoring from backup: $backup_path"

            # Restore database
            source "$APP_DIR/.env"
            zcat "${backup_path}/database.sql.gz" | mysql -u "$DB_USER" -p"$DB_PASS" "$DB_NAME"

            # Restore files
            tar -xzf "${backup_path}/storage.tar.gz" -C "$APP_DIR"
            tar -xzf "${backup_path}/uploads.tar.gz" -C "$APP_DIR/public"

            # Restore .env
            cp "${backup_path}/.env" "$APP_DIR/.env"

            restart_services

            log "✓ Rollback completed"
        else
            log_error "Backup not found. Manual restoration required."
        fi
    else
        log_error "Backup path not found. Manual restoration required."
    fi

    exit 1
}

################################################################################
# Main Deployment Flow
################################################################################

main() {
    echo ""
    echo "=========================================="
    echo "  Sci-Bono TMS Production Deployment"
    echo "=========================================="
    echo "Version: $VERSION"
    echo "Timestamp: $TIMESTAMP"
    echo "=========================================="
    echo ""

    # Set trap for errors
    trap rollback ERR

    # Run deployment steps
    pre_deployment_checks
    create_backup
    deploy_code
    install_dependencies
    run_migrations
    set_permissions
    clear_caches
    restart_services
    run_smoke_tests
    post_deployment

    # Remove error trap on success
    trap - ERR

    echo ""
    echo "=========================================="
    echo -e "  ${GREEN}Deployment Completed Successfully!${NC}"
    echo "=========================================="
    echo "Version: $VERSION"
    echo "Deployed: $(date)"
    echo "Backup: $(cat /tmp/last_backup_path.txt 2>/dev/null || echo 'N/A')"
    echo "=========================================="
    echo ""

    log "Deployment completed successfully"
}

# Run main deployment
main "$@"
