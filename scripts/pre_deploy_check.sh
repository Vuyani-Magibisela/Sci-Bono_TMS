#!/bin/bash

################################################################################
# Pre-Deployment Check Script
#
# Validates environment and dependencies before deployment
# Run this before deploying to catch issues early
#
# Usage: ./scripts/pre_deploy_check.sh
################################################################################

set -e

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

ERRORS=0
WARNINGS=0

check_pass() {
    echo -e "${GREEN}✓${NC} $1"
}

check_fail() {
    echo -e "${RED}✗${NC} $1"
    ((ERRORS++))
}

check_warn() {
    echo -e "${YELLOW}⚠${NC} $1"
    ((WARNINGS++))
}

echo "========================================"
echo "  Pre-Deployment Checks"
echo "========================================"
echo ""

# Check 1: Root/Sudo Access
echo "Checking permissions..."
if [ "$EUID" -eq 0 ]; then
    check_pass "Running with sudo/root privileges"
else
    check_fail "Must run with sudo/root privileges"
fi

# Check 2: PHP Version
echo ""
echo "Checking PHP..."
if command -v php &> /dev/null; then
    PHP_VERSION=$(php -r 'echo PHP_VERSION;')
    PHP_MAJOR=$(echo "$PHP_VERSION" | cut -d. -f1)

    if [ "$PHP_MAJOR" -ge 8 ]; then
        check_pass "PHP version: $PHP_VERSION"
    else
        check_fail "PHP 8.0+ required. Found: $PHP_VERSION"
    fi

    # Check required extensions
    REQUIRED_EXTS=("mbstring" "xml" "curl" "zip" "gd" "mysql")
    for ext in "${REQUIRED_EXTS[@]}"; do
        if php -m | grep -q "$ext"; then
            check_pass "PHP extension: $ext"
        else
            check_fail "Missing PHP extension: $ext"
        fi
    done
else
    check_fail "PHP not found"
fi

# Check 3: Composer
echo ""
echo "Checking Composer..."
if command -v composer &> /dev/null; then
    COMPOSER_VERSION=$(composer --version | head -n1)
    check_pass "Composer installed: $COMPOSER_VERSION"
else
    check_fail "Composer not found"
fi

# Check 4: MySQL/MariaDB
echo ""
echo "Checking Database..."
if command -v mysql &> /dev/null; then
    MYSQL_VERSION=$(mysql --version)
    check_pass "MySQL/MariaDB installed"

    # Test connection if .env exists
    if [ -f "/var/www/html/Sci-Bono_TrainingSys/.env" ]; then
        cd /var/www/html/Sci-Bono_TrainingSys
        if php -r "
            require 'vendor/autoload.php';
            use App\Core\Database;
            try {
                \$db = Database::getInstance();
                exit(0);
            } catch (Exception \$e) {
                exit(1);
            }
        " 2>/dev/null; then
            check_pass "Database connection successful"
        else
            check_fail "Database connection failed"
        fi
    else
        check_warn ".env file not found - cannot test database connection"
    fi
else
    check_fail "MySQL/MariaDB not found"
fi

# Check 5: Web Server
echo ""
echo "Checking Web Server..."
if systemctl is-active --quiet apache2 || systemctl is-active --quiet httpd; then
    check_pass "Web server running"
else
    check_warn "Web server not running or not found"
fi

# Check 6: Git
echo ""
echo "Checking Git..."
if command -v git &> /dev/null; then
    GIT_VERSION=$(git --version)
    check_pass "Git installed: $GIT_VERSION"
else
    check_warn "Git not found (manual deployment will be needed)"
fi

# Check 7: Disk Space
echo ""
echo "Checking Disk Space..."
FREE_SPACE=$(df -BG /var/www | awk 'NR==2 {print $4}' | sed 's/G//')
if [ "$FREE_SPACE" -ge 5 ]; then
    check_pass "Disk space: ${FREE_SPACE}GB available"
elif [ "$FREE_SPACE" -ge 1 ]; then
    check_warn "Disk space: ${FREE_SPACE}GB available (low)"
else
    check_fail "Disk space: ${FREE_SPACE}GB available (insufficient)"
fi

# Check 8: File Permissions
echo ""
echo "Checking File Permissions..."
if [ -d "/var/www/html/Sci-Bono_TrainingSys" ]; then
    if [ -w "/var/www/html/Sci-Bono_TrainingSys/storage" ]; then
        check_pass "Storage directory writable"
    else
        check_fail "Storage directory not writable"
    fi

    if [ -w "/var/www/html/Sci-Bono_TrainingSys/public/uploads" ]; then
        check_pass "Uploads directory writable"
    else
        check_fail "Uploads directory not writable"
    fi
else
    check_fail "Application directory not found"
fi

# Check 9: SSL Certificate
echo ""
echo "Checking SSL Certificate..."
if [ -d "/etc/letsencrypt/live" ]; then
    CERT_COUNT=$(find /etc/letsencrypt/live -mindepth 1 -maxdepth 1 -type d | wc -l)
    if [ "$CERT_COUNT" -gt 0 ]; then
        check_pass "SSL certificate found"
    else
        check_warn "No SSL certificates found"
    fi
else
    check_warn "Let's Encrypt not configured"
fi

# Check 10: Firewall
echo ""
echo "Checking Firewall..."
if command -v ufw &> /dev/null; then
    if ufw status | grep -q "Status: active"; then
        check_pass "UFW firewall active"

        if ufw status | grep -q "80/tcp"; then
            check_pass "HTTP port (80) open"
        else
            check_warn "HTTP port (80) not open"
        fi

        if ufw status | grep -q "443/tcp"; then
            check_pass "HTTPS port (443) open"
        else
            check_warn "HTTPS port (443) not open"
        fi
    else
        check_warn "UFW firewall not active"
    fi
else
    check_warn "UFW not found"
fi

# Summary
echo ""
echo "========================================"
echo "  Check Summary"
echo "========================================"

if [ $ERRORS -eq 0 ] && [ $WARNINGS -eq 0 ]; then
    echo -e "${GREEN}All checks passed!${NC} Ready for deployment."
    exit 0
elif [ $ERRORS -eq 0 ]; then
    echo -e "${YELLOW}${WARNINGS} warning(s) found.${NC}"
    echo "Review warnings before deploying."
    exit 0
else
    echo -e "${RED}${ERRORS} error(s) found.${NC}"
    if [ $WARNINGS -gt 0 ]; then
        echo -e "${YELLOW}${WARNINGS} warning(s) found.${NC}"
    fi
    echo "Fix errors before deploying."
    exit 1
fi
