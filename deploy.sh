#!/bin/bash

# ============================================================================
# SAIERA DEPLOYMENT & CACHE CLEARING SCRIPT
# ============================================================================
# This script handles deployment tasks including:
# - Environment configuration validation
# - Dependency installation
# - Database migrations
# - Cache clearing and optimization
# - Directory permissions
# ============================================================================

set -e  # Exit on any error

echo "════════════════════════════════════════════════════════════════════════"
echo "SAIERA DEPLOYMENT SCRIPT"
echo "════════════════════════════════════════════════════════════════════════"

# Color codes for output
GREEN='\033[0;32m'
YELLOW='\033[1;33m'
RED='\033[0;31m'
NC='\033[0m' # No Color

# Get script directory
SCRIPT_DIR="$(cd "$(dirname "${BASH_SOURCE[0]}")" && pwd)"
cd "$SCRIPT_DIR"

# ============================================================================
# 1. ENVIRONMENT VALIDATION
# ============================================================================
echo -e "\n${YELLOW}[1/7]${NC} Validating environment configuration..."

if [ ! -f ".env" ]; then
    echo -e "${RED}ERROR: .env file not found!${NC}"
    echo "Please copy .env.example to .env and configure required variables."
    exit 1
fi

# Check for GEMINI_API_KEY
if ! grep -q "GEMINI_API_KEY=" .env || [ -z "$(grep 'GEMINI_API_KEY=' .env | cut -d '=' -f2)" ]; then
    echo -e "${RED}ERROR: GEMINI_API_KEY not configured in .env${NC}"
    exit 1
fi

echo -e "${GREEN}✓ Environment validated${NC}"

# ============================================================================
# 2. INSTALL/UPDATE DEPENDENCIES
# ============================================================================
echo -e "\n${YELLOW}[2/7]${NC} Installing/updating dependencies..."

if command -v composer &> /dev/null; then
    composer install --no-dev --optimize-autoloader
    echo -e "${GREEN}✓ Composer dependencies installed${NC}"
else
    echo -e "${YELLOW}⚠ Composer not found, skipping PHP dependencies${NC}"
fi

if command -v npm &> /dev/null; then
    npm ci --production 2>/dev/null || npm install --production
    echo -e "${GREEN}✓ Node dependencies installed${NC}"
else
    echo -e "${YELLOW}⚠ npm not found, skipping JavaScript dependencies${NC}"
fi

# ============================================================================
# 3. FIX DIRECTORY PERMISSIONS
# ============================================================================
echo -e "\n${YELLOW}[3/7]${NC} Setting directory permissions..."

# Ensure storage and bootstrap/cache are writable
if [ -d "storage" ]; then
    find storage -type d -exec chmod 755 {} \;
    find storage -type f -exec chmod 644 {} \;
    chmod 777 storage storage/logs storage/framework storage/framework/cache storage/framework/sessions storage/framework/views
    echo -e "${GREEN}✓ Storage directory permissions set${NC}"
fi

if [ -d "bootstrap/cache" ]; then
    find bootstrap/cache -type d -exec chmod 755 {} \;
    find bootstrap/cache -type f -exec chmod 644 {} \;
    chmod 777 bootstrap/cache
    echo -e "${GREEN}✓ Bootstrap cache permissions set${NC}"
fi

# ============================================================================
# 4. GENERATE APPLICATION KEY (if needed)
# ============================================================================
echo -e "\n${YELLOW}[4/7]${NC} Generating application key (if needed)..."

if grep -q "APP_KEY=$" .env; then
    php artisan key:generate
    echo -e "${GREEN}✓ Application key generated${NC}"
else
    echo -e "${GREEN}✓ Application key already exists${NC}"
fi

# ============================================================================
# 5. RUN DATABASE MIGRATIONS
# ============================================================================
echo -e "\n${YELLOW}[5/7]${NC} Running database migrations..."

if php artisan migrate --force 2>/dev/null; then
    echo -e "${GREEN}✓ Migrations completed${NC}"
else
    echo -e "${YELLOW}⚠ Migrations encountered issues (this may be normal if already migrated)${NC}"
fi

# ============================================================================
# 6. CLEAR ALL CACHES
# ============================================================================
echo -e "\n${YELLOW}[6/7]${NC} Clearing Laravel caches..."

# Clear all cache types
php artisan cache:clear
echo -e "${GREEN}✓ Application cache cleared${NC}"

php artisan config:clear
echo -e "${GREEN}✓ Config cache cleared${NC}"

php artisan view:clear
echo -e "${GREEN}✓ View cache cleared${NC}"

php artisan route:clear
echo -e "${GREEN}✓ Route cache cleared${NC}"

# Clear event cache if Laravel version supports it
php artisan event:clear 2>/dev/null || true
echo -e "${GREEN}✓ Event cache cleared${NC}"

# ============================================================================
# 7. OPTIMIZE CONFIGURATION
# ============================================================================
echo -e "\n${YELLOW}[7/7]${NC} Optimizing configuration..."

# Optimize autoloader
php artisan optimize

# Cache routes and config for production
# Uncomment these lines only for production deployments:
# php artisan route:cache
# php artisan config:cache

echo -e "${GREEN}✓ Configuration optimized${NC}"

# ============================================================================
# DEPLOYMENT COMPLETE
# ============================================================================
echo -e "\n${GREEN}════════════════════════════════════════════════════════════════════════${NC}"
echo -e "${GREEN}✓ DEPLOYMENT COMPLETED SUCCESSFULLY!${NC}"
echo -e "${GREEN}════════════════════════════════════════════════════════════════════════${NC}"

echo -e "\n${YELLOW}Next steps:${NC}"
echo "1. Verify all services are running (MySQL, Redis if configured)"
echo "2. Test the application with a browser: http://saiera.test"
echo "3. Monitor logs: tail -f storage/logs/laravel.log"
echo "4. Check Gemini API connectivity"
echo ""
echo -e "${YELLOW}Common troubleshooting:${NC}"
echo "- Permission issues: Run 'chmod -R 777 storage bootstrap/cache'"
echo "- Cache issues: Run 'php artisan cache:clear && php artisan config:clear'"
echo "- API key issues: Verify GEMINI_API_KEY in .env file"
echo "- Database issues: Check DB_* variables in .env"
echo ""

exit 0
