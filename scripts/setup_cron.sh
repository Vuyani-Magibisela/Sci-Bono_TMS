#!/bin/bash
##
# Session Reminder Cron Setup Script
#
# Sets up cron job to run session reminder processor every 5 minutes
#
# Usage: sudo bash scripts/setup_cron.sh
##

# Colors for output
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
BLUE='\033[0;34m'
NC='\033[0m' # No Color

# Script directory
SCRIPT_DIR="$( cd "$( dirname "${BASH_SOURCE[0]}" )" && pwd )"
PROJECT_DIR="$(dirname "$SCRIPT_DIR")"

echo -e "${BLUE}========================================${NC}"
echo -e "${BLUE}Session Reminder Cron Setup${NC}"
echo -e "${BLUE}========================================${NC}"
echo ""

# Check if running as root or with sudo
if [ "$EUID" -ne 0 ]; then
    echo -e "${RED}Please run with sudo${NC}"
    echo "Usage: sudo bash scripts/setup_cron.sh"
    exit 1
fi

# Determine the web server user
WEB_USER="www-data"
if command -v apache2 &> /dev/null; then
    WEB_USER="www-data"
elif command -v nginx &> /dev/null; then
    WEB_USER="www-data"
fi

echo -e "${BLUE}[INFO]${NC} Web server user: $WEB_USER"
echo -e "${BLUE}[INFO]${NC} Project directory: $PROJECT_DIR"

# Create necessary directories
echo ""
echo -e "${BLUE}[INFO]${NC} Creating storage directories..."

mkdir -p "$PROJECT_DIR/storage/locks"
mkdir -p "$PROJECT_DIR/storage/logs"

# Set permissions
chown -R $WEB_USER:$WEB_USER "$PROJECT_DIR/storage"
chmod -R 755 "$PROJECT_DIR/storage"

echo -e "${GREEN}✓${NC} Storage directories created"

# Make script executable
chmod +x "$PROJECT_DIR/scripts/process_session_reminders.php"
echo -e "${GREEN}✓${NC} Reminder processor script is executable"

# Create cron job entry
CRON_JOB="*/5 * * * * php $PROJECT_DIR/scripts/process_session_reminders.php >> $PROJECT_DIR/storage/logs/reminder-processor.log 2>&1"

echo ""
echo -e "${BLUE}[INFO]${NC} Setting up cron job for user: $WEB_USER"
echo -e "${YELLOW}Cron entry:${NC}"
echo "$CRON_JOB"
echo ""

# Check if cron job already exists
if crontab -u $WEB_USER -l 2>/dev/null | grep -q "process_session_reminders.php"; then
    echo -e "${YELLOW}⚠${NC} Cron job already exists. Skipping."
else
    # Add cron job
    (crontab -u $WEB_USER -l 2>/dev/null; echo "$CRON_JOB") | crontab -u $WEB_USER -
    echo -e "${GREEN}✓${NC} Cron job added successfully"
fi

# Verify cron job
echo ""
echo -e "${BLUE}[INFO]${NC} Verifying cron job..."
echo -e "${YELLOW}Current cron jobs for $WEB_USER:${NC}"
crontab -u $WEB_USER -l | grep "process_session_reminders.php" || echo "No cron job found"

# Test the reminder processor (dry run)
echo ""
echo -e "${BLUE}[INFO]${NC} Testing reminder processor..."
su -s /bin/bash -c "php $PROJECT_DIR/scripts/process_session_reminders.php" $WEB_USER

echo ""
echo -e "${BLUE}========================================${NC}"
echo -e "${GREEN}✓ Setup Complete${NC}"
echo -e "${BLUE}========================================${NC}"
echo ""
echo -e "${YELLOW}Next steps:${NC}"
echo "1. Check logs: tail -f $PROJECT_DIR/storage/logs/reminder-processor.log"
echo "2. Manually test: sudo -u $WEB_USER php $PROJECT_DIR/scripts/process_session_reminders.php"
echo "3. Remove cron job: crontab -u $WEB_USER -e (then delete the line)"
echo ""
