#!/bin/bash

# Dell Solar Lab Program Seed Runner
# Executes seed files to populate the database with demo content

echo "======================================"
echo "Dell Solar Lab Program - Seed Runner"
echo "======================================"
echo ""

# Colors for output
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# Check if we're in the right directory
if [ ! -f "composer.json" ]; then
    echo -e "${RED}Error: Must run from project root directory${NC}"
    exit 1
fi

# Check if database exists
echo -e "${YELLOW}Checking database connection...${NC}"
php -r "
require 'vendor/autoload.php';
use App\Core\Database;
try {
    \$db = Database::getInstance();
    echo '✓ Database connection successful\n';
} catch (Exception \$e) {
    echo '✗ Database connection failed: ' . \$e->getMessage() . '\n';
    exit(1);
}
"

if [ $? -ne 0 ]; then
    exit 1
fi

echo ""
echo -e "${YELLOW}Running seed file: 004_dell_solar_lab_program.php${NC}"
echo ""

php database/seeds/004_dell_solar_lab_program.php

if [ $? -eq 0 ]; then
    echo ""
    echo -e "${GREEN}======================================"
    echo "Seeding completed successfully!"
    echo "======================================${NC}"
    echo ""
    echo "You can now:"
    echo "1. Login with demo accounts:"
    echo "   - Manager: ezekiel.shabe@sci-bono.co.za / DellSolar2024!"
    echo "   - Trainer: zelda.fynn@sci-bono.co.za / Trainer2024!"
    echo ""
    echo "2. View courses at: http://your-domain/courses"
    echo "3. Enroll learners and test functionality"
    echo ""
else
    echo ""
    echo -e "${RED}======================================"
    echo "Seeding failed!"
    echo "======================================${NC}"
    echo "Check error messages above"
    exit 1
fi
