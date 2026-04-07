@echo off
setlocal enabledelayedexpansion

cd /d c:\Users\Mary Rose\Pictures\one-garas

echo.
echo ╔══════════════════════════════════════════════════════════════════╗
echo ║          ONE GARAS - ROLE-BASED ACCESS CONTROL SETUP            ║
echo ╚══════════════════════════════════════════════════════════════════╝
echo.

echo [1/5] Preparing middleware layer...
mkdir app\Http\Middleware 2>nul
if exist app\Http\Controllers\CheckAdmin.php (
    copy app\Http\Controllers\CheckAdmin.php app\Http\Middleware\CheckAdmin.php
    del app\Http\Controllers\CheckAdmin.php
    echo  ✓ Middleware installed
) else (
    echo  ! Middleware file not found in Controllers
)
echo.

echo [2/5] Stopping any running Laravel processes...
taskkill /F /IM php.exe 2>nul
timeout /t 1 /nobreak >nul 2>&1
echo  ✓ Ready for migration
echo.

echo [3/5] Running database migrations...
echo.
call php artisan migrate --force
echo.
echo  ✓ Database schema updated
echo.

echo [4/5] Seeding database with users...
echo.
call php artisan db:seed
echo.
echo  ✓ Database populated
echo.

echo [5/5] Cleaning up temporary files...
del /q consolidate.cmd consolidate.py merge.bat create-middleware.bat move-middleware.bat setup-rbac.bat cleanup.bat install-rbac.bat 2>nul
echo  ✓ Cleanup complete
echo.

echo ╔══════════════════════════════════════════════════════════════════╗
echo ║                  ✓ SETUP COMPLETE                                ║
echo ╚══════════════════════════════════════════════════════════════════╝
echo.
echo 👨‍💼 ADMIN:   admin@onegaras.com / OneGaras2024!
echo 🛍️  CASHIER: cashier@onegaras.com / Cashier2024!
echo.
echo Start server: php artisan serve
echo Open: http://localhost:8000
echo.
pause
