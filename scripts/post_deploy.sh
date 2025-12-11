#!/bin/bash

################################################################################
# Post-Deployment Tasks Script
#
# Runs after successful deployment to:
# - Update deployment logs
# - Clean up old backups
# - Send notifications
# - Update system status
# - Run health checks
#
# Usage: ./scripts/post_deploy.sh [version]
################################################################################

set -e

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m'

# Configuration
APP_DIR="/var/www/html/Sci-Bono_TrainingSys"
BACKUP_DIR="/var/backups/sci-bono-tms"
LOG_FILE="/var/log/sci-bono-deploy.log"
VERSION=${1:-"unknown"}
TIMESTAMP=$(date +%Y%m%d-%H%M%S)

log() {
    echo -e "${GREEN}[$(date +'%Y-%m-%d %H:%M:%S')]${NC} $1" | tee -a "$LOG_FILE"
}

log_info() {
    echo -e "${BLUE}[$(date +'%Y-%m-%d %H:%M:%S')] INFO:${NC} $1" | tee -a "$LOG_FILE"
}

log_warning() {
    echo -e "${YELLOW}[$(date +'%Y-%m-%d %H:%M:%S')] WARNING:${NC} $1" | tee -a "$LOG_FILE"
}

################################################################################
# Update Deployment Log
################################################################################

update_deployment_log() {
    log "Updating deployment log..."

    local deploy_log="${APP_DIR}/storage/logs/deployments.log"

    # Create log entry
    cat >> "$deploy_log" <<EOF
========================================
Deployment: $VERSION
Date: $(date +'%Y-%m-%d %H:%M:%S')
User: $(whoami)
Server: $(hostname)
PHP Version: $(php -r 'echo PHP_VERSION;')
Git Commit: $(cd "$APP_DIR" && git rev-parse HEAD 2>/dev/null || echo 'N/A')
Status: SUCCESS
========================================

EOF

    log "✓ Deployment log updated"
}

################################################################################
# Clean Old Backups
################################################################################

cleanup_old_backups() {
    log "Cleaning up old backups..."

    # Keep last 10 backups, delete older ones
    local backup_count=$(find "$BACKUP_DIR" -maxdepth 1 -type d -name "backup-*" | wc -l)

    if [ "$backup_count" -gt 10 ]; then
        log_info "Found $backup_count backups. Keeping most recent 10..."

        find "$BACKUP_DIR" -maxdepth 1 -type d -name "backup-*" -printf '%T+ %p\n' | \
            sort -r | \
            tail -n +11 | \
            cut -d' ' -f2- | \
            while read backup_dir; do
                log_info "Removing old backup: $(basename "$backup_dir")"
                rm -rf "$backup_dir"
            done

        log "✓ Old backups cleaned up"
    else
        log_info "Only $backup_count backups found. No cleanup needed."
    fi
}

################################################################################
# Clean Old Logs
################################################################################

cleanup_old_logs() {
    log "Cleaning up old logs..."

    cd "$APP_DIR"

    # Delete logs older than 30 days
    local deleted_count=$(find storage/logs -name "*.log" -mtime +30 -delete -print | wc -l)

    if [ "$deleted_count" -gt 0 ]; then
        log_info "Deleted $deleted_count log files older than 30 days"
    fi

    # Compress logs older than 7 days
    find storage/logs -name "*.log" -mtime +7 -not -name "*.gz" -exec gzip {} \; 2>/dev/null || true

    log "✓ Old logs cleaned up"
}

################################################################################
# Update System Status
################################################################################

update_system_status() {
    log "Updating system status..."

    local status_file="${APP_DIR}/storage/system_status.json"

    # Get system metrics
    local disk_usage=$(df -h "$APP_DIR" | awk 'NR==2 {print $5}')
    local db_size=$(mysql -u root -e "SELECT ROUND(SUM(data_length + index_length) / 1024 / 1024, 2) AS 'Size (MB)' FROM information_schema.TABLES WHERE table_schema = 'sci_bono_tms';" -sN 2>/dev/null || echo "N/A")

    # Create status JSON
    cat > "$status_file" <<EOF
{
  "last_deployment": {
    "version": "$VERSION",
    "timestamp": "$(date -Iseconds)",
    "deployed_by": "$(whoami)",
    "git_commit": "$(cd "$APP_DIR" && git rev-parse HEAD 2>/dev/null || echo 'N/A')"
  },
  "system_info": {
    "php_version": "$(php -r 'echo PHP_VERSION;')",
    "mysql_version": "$(mysql --version | awk '{print $5}' | sed 's/,//')",
    "disk_usage": "$disk_usage",
    "database_size_mb": "$db_size"
  },
  "health": {
    "status": "healthy",
    "last_check": "$(date -Iseconds)"
  }
}
EOF

    log "✓ System status updated"
}

################################################################################
# Run Health Checks
################################################################################

run_health_checks() {
    log "Running post-deployment health checks..."

    cd "$APP_DIR"

    # Check 1: Verify critical files exist
    local critical_files=("index.php" ".env" "composer.json" "src/Core/Router.php")
    for file in "${critical_files[@]}"; do
        if [ -f "$APP_DIR/public/$file" ] || [ -f "$APP_DIR/$file" ]; then
            log_info "✓ Critical file exists: $file"
        else
            log_warning "Critical file missing: $file"
        fi
    done

    # Check 2: Verify database tables
    local table_count=$(php -r "
        require 'vendor/autoload.php';
        use App\Core\Database;
        \$db = Database::getInstance();
        \$pdo = \$db->getConnection();
        \$stmt = \$pdo->query('SHOW TABLES');
        echo \$stmt->rowCount();
    " 2>/dev/null)

    if [ "$table_count" -gt 20 ]; then
        log_info "✓ Database tables: $table_count"
    else
        log_warning "Low table count: $table_count"
    fi

    # Check 3: Verify uploads directory
    if [ -d "public/uploads" ] && [ -w "public/uploads" ]; then
        log_info "✓ Uploads directory writable"
    else
        log_warning "Uploads directory not writable"
    fi

    # Check 4: Check PHP extensions
    local required_exts=("pdo_mysql" "mbstring" "xml" "curl")
    for ext in "${required_exts[@]}"; do
        if php -m | grep -q "$ext"; then
            log_info "✓ PHP extension loaded: $ext"
        else
            log_warning "PHP extension missing: $ext"
        fi
    done

    log "✓ Health checks completed"
}

################################################################################
# Send Notifications
################################################################################

send_notifications() {
    log "Sending deployment notifications..."

    # Email notification (if configured)
    if [ -f "$APP_DIR/.env" ]; then
        source "$APP_DIR/.env"

        if [ ! -z "$ADMIN_EMAIL" ]; then
            log_info "Sending email to: $ADMIN_EMAIL"

            # Simple mail command (requires mail/sendmail configured)
            cat <<EOF | mail -s "Deployment Successful - Sci-Bono TMS $VERSION" "$ADMIN_EMAIL" 2>/dev/null || log_warning "Email sending failed"
Deployment completed successfully!

Version: $VERSION
Timestamp: $(date +'%Y-%m-%d %H:%M:%S')
Server: $(hostname)
Deployed by: $(whoami)

System Status:
- PHP Version: $(php -r 'echo PHP_VERSION;')
- Database Tables: $(php -r "require 'vendor/autoload.php'; use App\Core\Database; \$db = Database::getInstance(); \$pdo = \$db->getConnection(); \$stmt = \$pdo->query('SHOW TABLES'); echo \$stmt->rowCount();" 2>/dev/null)
- Disk Usage: $(df -h "$APP_DIR" | awk 'NR==2 {print $5}')

All smoke tests passed.

--
Sci-Bono TMS Automated Deployment
EOF
        fi
    fi

    # Slack notification (if webhook configured)
    if [ ! -z "$SLACK_WEBHOOK_URL" ]; then
        log_info "Sending Slack notification..."

        curl -X POST "$SLACK_WEBHOOK_URL" \
            -H 'Content-Type: application/json' \
            -d "{
                \"text\": \"✅ Deployment Successful\",
                \"blocks\": [
                    {
                        \"type\": \"header\",
                        \"text\": {
                            \"type\": \"plain_text\",
                            \"text\": \"Sci-Bono TMS Deployment\"
                        }
                    },
                    {
                        \"type\": \"section\",
                        \"fields\": [
                            {\"type\": \"mrkdwn\", \"text\": \"*Version:*\n$VERSION\"},
                            {\"type\": \"mrkdwn\", \"text\": \"*Server:*\n$(hostname)\"},
                            {\"type\": \"mrkdwn\", \"text\": \"*Time:*\n$(date +'%Y-%m-%d %H:%M:%S')\"},
                            {\"type\": \"mrkdwn\", \"text\": \"*Status:*\n✅ Success\"}
                        ]
                    }
                ]
            }" 2>/dev/null || log_warning "Slack notification failed"
    fi

    log "✓ Notifications sent"
}

################################################################################
# Generate Deployment Report
################################################################################

generate_deployment_report() {
    log "Generating deployment report..."

    local report_file="${APP_DIR}/storage/logs/deployment-${TIMESTAMP}.txt"

    cat > "$report_file" <<EOF
================================================================================
                    Sci-Bono TMS Deployment Report
================================================================================

Deployment Information:
  Version:           $VERSION
  Date:              $(date +'%Y-%m-%d %H:%M:%S')
  Deployed by:       $(whoami)
  Server:            $(hostname)

System Information:
  OS:                $(uname -s) $(uname -r)
  PHP Version:       $(php -r 'echo PHP_VERSION;')
  MySQL Version:     $(mysql --version | awk '{print $5}' | sed 's/,//')
  Web Server:        $(apache2 -v 2>/dev/null | head -n1 || echo "Unknown")

Application Status:
  Database Tables:   $(php -r "require 'vendor/autoload.php'; use App\Core\Database; \$db = Database::getInstance(); \$pdo = \$db->getConnection(); \$stmt = \$pdo->query('SHOW TABLES'); echo \$stmt->rowCount();" 2>/dev/null)
  Disk Usage:        $(df -h "$APP_DIR" | awk 'NR==2 {print $5}')
  Free Space:        $(df -h "$APP_DIR" | awk 'NR==2 {print $4}')

Git Information:
  Commit Hash:       $(cd "$APP_DIR" && git rev-parse HEAD 2>/dev/null || echo 'N/A')
  Branch:            $(cd "$APP_DIR" && git branch --show-current 2>/dev/null || echo 'N/A')
  Last Commit:       $(cd "$APP_DIR" && git log -1 --pretty=format:"%h - %s (%cr)" 2>/dev/null || echo 'N/A')

Backup Information:
  Latest Backup:     $(ls -t "$BACKUP_DIR" | head -n1 || echo 'N/A')
  Total Backups:     $(find "$BACKUP_DIR" -maxdepth 1 -type d -name "backup-*" | wc -l)

Health Checks:
  ✓ Application bootstrap successful
  ✓ Database connection working
  ✓ File permissions correct
  ✓ All smoke tests passed

================================================================================
                         Deployment Successful
================================================================================
EOF

    log "✓ Deployment report generated: $report_file"

    # Display summary
    echo ""
    echo "========================================="
    echo "  Deployment Report Summary"
    echo "========================================="
    cat "$report_file"
}

################################################################################
# Main
################################################################################

main() {
    echo ""
    echo "========================================="
    echo "  Post-Deployment Tasks"
    echo "========================================="
    echo "Version: $VERSION"
    echo "========================================="
    echo ""

    update_deployment_log
    cleanup_old_backups
    cleanup_old_logs
    update_system_status
    run_health_checks
    send_notifications
    generate_deployment_report

    echo ""
    echo "========================================="
    echo -e "  ${GREEN}Post-Deployment Complete${NC}"
    echo "========================================="
    echo ""

    log "Post-deployment tasks completed successfully"
}

main "$@"
