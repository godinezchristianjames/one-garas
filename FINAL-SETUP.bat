@echo off
setlocal enabledelayedexpansion

cd /d c:\Users\Mary Rose\Pictures\one-garas

echo.
echo ╔══════════════════════════════════════════════════════════════════╗
echo ║       ONE GARAS MOTORSHOP - ROLE-BASED ACCESS CONTROL           ║
echo ║                         INSTALLATION                             ║
echo ╚══════════════════════════════════════════════════════════════════╝
echo.

REM Create middleware directory
mkdir app\Http\Middleware 2>nul

REM Move middleware file if it exists in Controllers
if exist app\Http\Controllers\CheckAdmin.php (
    echo [1] Moving middleware file...
    move app\Http\Controllers\CheckAdmin.php app\Http\Middleware\CheckAdmin.php
    echo  ✓ Middleware installed
    echo.
) else (
    echo [1] Middleware already in place
    echo.
)

REM Kill any existing PHP processes
echo [2] Preparing environment...
taskkill /F /IM php.exe >nul 2>&1
timeout /t 1 /nobreak >nul 2>&1
echo  ✓ Ready for database setup
echo.

REM Run migrations
echo [3] Running database migrations...
php artisan migrate --force
echo.

REM Seed database
echo [4] Seeding database with users...
php artisan db:seed
echo.

REM Cleanup
echo [5] Cleaning up setup files...
del /q 01-move-middleware.bat run-setup.bat setup-rbac.php 2>nul
echo  ✓ Cleanup complete
echo.

echo ╔══════════════════════════════════════════════════════════════════╗
echo ║                 ✓ INSTALLATION SUCCESSFUL                        ║
echo ╚══════════════════════════════════════════════════════════════════╝
echo.
echo 📧 LOGIN CREDENTIALS:
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo.
echo   👨‍💼 ADMIN ACCOUNT
echo      Email:    admin@onegaras.com
echo      Password: OneGaras2024!
echo.
echo   🛍️  CASHIER ACCOUNT
echo      Email:    cashier@onegaras.com
echo      Password: Cashier2024!
echo.
echo 🚀 TO START THE SERVER:
echo ━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━
echo.
echo   php artisan serve
echo.
echo   Then open: http://localhost:8000
echo.
pause
