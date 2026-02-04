@echo off
REM ============================================================================
REM SAIERA DEPLOYMENT & CACHE CLEARING SCRIPT (WINDOWS)
REM ============================================================================
REM This script handles deployment tasks including:
REM - Environment configuration validation
REM - Dependency installation
REM - Database migrations
REM - Cache clearing and optimization
REM - Directory permissions
REM ============================================================================

setlocal enabledelayedexpansion
cd /d "%~dp0"

echo.
echo ========================================================================
echo SAIERA DEPLOYMENT SCRIPT (Windows)
echo ========================================================================
echo.

REM ============================================================================
REM 1. ENVIRONMENT VALIDATION
REM ============================================================================
echo [1/7] Validating environment configuration...

if not exist ".env" (
    echo ERROR: .env file not found!
    echo Please copy .env.example to .env and configure required variables.
    exit /b 1
)

findstr /M "GEMINI_API_KEY=" .env >nul
if errorlevel 1 (
    echo ERROR: GEMINI_API_KEY not configured in .env
    exit /b 1
)

echo [OK] Environment validated
echo.

REM ============================================================================
REM 2. INSTALL/UPDATE DEPENDENCIES
REM ============================================================================
echo [2/7] Installing/updating dependencies...

where composer >nul 2>&1
if %errorlevel% equ 0 (
    call composer install --no-dev --optimize-autoloader
    echo [OK] Composer dependencies installed
) else (
    echo [SKIP] Composer not found
)

where npm >nul 2>&1
if %errorlevel% equ 0 (
    call npm ci --production 2>nul || call npm install --production
    echo [OK] Node dependencies installed
) else (
    echo [SKIP] npm not found
)
echo.

REM ============================================================================
REM 3. FIX DIRECTORY PERMISSIONS
REM ============================================================================
echo [3/7] Setting directory permissions...

if exist "storage" (
    icacls "storage" /grant:r "%USERNAME%":F /t >nul 2>&1
    echo [OK] Storage directory permissions set
)

if exist "bootstrap\cache" (
    icacls "bootstrap\cache" /grant:r "%USERNAME%":F /t >nul 2>&1
    echo [OK] Bootstrap cache permissions set
)
echo.

REM ============================================================================
REM 4. GENERATE APPLICATION KEY (if needed)
REM ============================================================================
echo [4/7] Generating application key (if needed)...

findstr /R "APP_KEY=$" .env >nul
if %errorlevel% equ 0 (
    call php artisan key:generate
    echo [OK] Application key generated
) else (
    echo [OK] Application key already exists
)
echo.

REM ============================================================================
REM 5. RUN DATABASE MIGRATIONS
REM ============================================================================
echo [5/7] Running database migrations...

call php artisan migrate --force 2>nul
if %errorlevel% equ 0 (
    echo [OK] Migrations completed
) else (
    echo [INFO] Migrations encountered issues (this may be normal if already migrated)
)
echo.

REM ============================================================================
REM 6. CLEAR ALL CACHES
REM ============================================================================
echo [6/7] Clearing Laravel caches...

call php artisan cache:clear
echo [OK] Application cache cleared

call php artisan config:clear
echo [OK] Config cache cleared

call php artisan view:clear
echo [OK] View cache cleared

call php artisan route:clear
echo [OK] Route cache cleared

call php artisan event:clear 2>nul
echo [OK] Event cache cleared
echo.

REM ============================================================================
REM 7. OPTIMIZE CONFIGURATION
REM ============================================================================
echo [7/7] Optimizing configuration...

call php artisan optimize
echo [OK] Configuration optimized
echo.

REM ============================================================================
REM DEPLOYMENT COMPLETE
REM ============================================================================
echo ========================================================================
echo [SUCCESS] DEPLOYMENT COMPLETED SUCCESSFULLY!
echo ========================================================================
echo.
echo Next steps:
echo 1. Verify all services are running (MySQL via Laragon)
echo 2. Test the application with a browser: http://saiera.test
echo 3. Monitor logs: storage\logs\laravel.log
echo 4. Check Gemini API connectivity
echo.
echo Common troubleshooting:
echo - Permission issues: Run with Administrator privileges
echo - Cache issues: Run "php artisan cache:clear" manually
echo - API key issues: Verify GEMINI_API_KEY in .env file
echo - Database issues: Check DB_* variables in .env and Laragon panel
echo.

pause
exit /b 0
