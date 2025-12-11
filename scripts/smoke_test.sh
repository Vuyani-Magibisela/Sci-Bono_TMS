#!/bin/bash

################################################################################
# Smoke Test Script
#
# Verifies critical functionality after deployment
#
# Usage: ./scripts/smoke_test.sh
################################################################################

set -e

# Colors
RED='\033[0;31m'
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
NC='\033[0m'

TESTS_RUN=0
TESTS_PASSED=0
TESTS_FAILED=0

APP_URL="${APP_URL:-http://localhost}"

test_pass() {
    echo -e "${GREEN}✓${NC} $1"
    ((TESTS_PASSED++))
    ((TESTS_RUN++))
}

test_fail() {
    echo -e "${RED}✗${NC} $1"
    ((TESTS_FAILED++))
    ((TESTS_RUN++))
}

echo "========================================"
echo "  Smoke Tests"
echo "========================================"
echo ""

# Test 1: Homepage Accessible
echo "Testing homepage..."
HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" "$APP_URL" || echo "000")
if [ "$HTTP_CODE" == "200" ] || [ "$HTTP_CODE" == "301" ] || [ "$HTTP_CODE" == "302" ]; then
    test_pass "Homepage accessible (HTTP $HTTP_CODE)"
else
    test_fail "Homepage not accessible (HTTP $HTTP_CODE)"
fi

# Test 2: Database Connection
echo ""
echo "Testing database connection..."
cd /var/www/html/Sci-Bono_TrainingSys
if php -r "
    require 'vendor/autoload.php';
    use App\Core\Database;
    try {
        \$db = Database::getInstance();
        \$pdo = \$db->getConnection();
        \$stmt = \$pdo->query('SELECT 1');
        exit(0);
    } catch (Exception \$e) {
        exit(1);
    }
" 2>/dev/null; then
    test_pass "Database connection successful"
else
    test_fail "Database connection failed"
fi

# Test 3: Database Tables Exist
echo ""
echo "Testing database schema..."
TABLE_COUNT=$(php -r "
    require 'vendor/autoload.php';
    use App\Core\Database;
    \$db = Database::getInstance();
    \$pdo = \$db->getConnection();
    \$stmt = \$pdo->query('SHOW TABLES');
    echo \$stmt->rowCount();
" 2>/dev/null)

if [ "$TABLE_COUNT" -gt 20 ]; then
    test_pass "Database tables exist (${TABLE_COUNT} tables)"
else
    test_fail "Database tables missing (only ${TABLE_COUNT} tables)"
fi

# Test 4: Login Page Accessible
echo ""
echo "Testing login page..."
HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" "${APP_URL}/auth/login" || echo "000")
if [ "$HTTP_CODE" == "200" ]; then
    test_pass "Login page accessible"
else
    test_fail "Login page not accessible (HTTP $HTTP_CODE)"
fi

# Test 5: Static Assets
echo ""
echo "Testing static assets..."
HTTP_CODE=$(curl -s -o /dev/null -w "%{http_code}" "${APP_URL}/assets/css/style.css" || echo "000")
if [ "$HTTP_CODE" == "200" ] || [ "$HTTP_CODE" == "304" ]; then
    test_pass "CSS assets accessible"
else
    test_fail "CSS assets not accessible (HTTP $HTTP_CODE)"
fi

# Test 6: File Permissions
echo ""
echo "Testing file permissions..."
if [ -w "/var/www/html/Sci-Bono_TrainingSys/storage/logs" ]; then
    test_pass "Log directory writable"
else
    test_fail "Log directory not writable"
fi

if [ -w "/var/www/html/Sci-Bono_TrainingSys/public/uploads" ]; then
    test_pass "Upload directory writable"
else
    test_fail "Upload directory not writable"
fi

# Test 7: PHP Configuration
echo ""
echo "Testing PHP configuration..."
UPLOAD_MAX=$(php -r 'echo ini_get("upload_max_filesize");')
if [ ! -z "$UPLOAD_MAX" ]; then
    test_pass "PHP upload_max_filesize: $UPLOAD_MAX"
else
    test_fail "PHP upload_max_filesize not set"
fi

# Test 8: Required PHP Extensions
echo ""
echo "Testing PHP extensions..."
EXTS=("pdo_mysql" "mbstring" "xml" "curl")
for ext in "${EXTS[@]}"; do
    if php -m | grep -q "$ext"; then
        test_pass "PHP extension loaded: $ext"
    else
        test_fail "PHP extension missing: $ext"
    fi
    ((TESTS_RUN++))
done

# Test 9: Web Server
echo ""
echo "Testing web server..."
if pgrep -x "apache2" > /dev/null || pgrep -x "httpd" > /dev/null; then
    test_pass "Web server running"
else
    test_fail "Web server not running"
fi

# Test 10: Application Bootstrap
echo ""
echo "Testing application bootstrap..."
if php -r "
    require 'vendor/autoload.php';
    echo 'OK';
" 2>/dev/null | grep -q "OK"; then
    test_pass "Composer autoload works"
else
    test_fail "Composer autoload failed"
fi

# Summary
echo ""
echo "========================================"
echo "  Smoke Test Summary"
echo "========================================"
echo "Tests Run: $TESTS_RUN"
echo -e "Passed: ${GREEN}${TESTS_PASSED}${NC}"
if [ $TESTS_FAILED -gt 0 ]; then
    echo -e "Failed: ${RED}${TESTS_FAILED}${NC}"
fi
echo "========================================"
echo ""

if [ $TESTS_FAILED -eq 0 ]; then
    echo -e "${GREEN}All smoke tests passed!${NC}"
    exit 0
else
    echo -e "${RED}Some smoke tests failed.${NC}"
    exit 1
fi
