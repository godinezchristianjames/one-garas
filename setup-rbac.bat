@echo off
setlocal enabledelayedexpansion

cd /d c:\Users\Mary Rose\Pictures\one-garas

echo.
echo ===== SETTING UP ROLE-BASED ACCESS CONTROL =====
echo.

REM Create Middleware directory
echo Creating middleware directory...
mkdir app\Http\Middleware 2>nul
if exist app\Http\Controllers\CheckAdmin.php (
    copy app\Http\Controllers\CheckAdmin.php app\Http\Middleware\CheckAdmin.php >nul
    del app\Http\Controllers\CheckAdmin.php
    echo ✓ Middleware created and moved
)

REM Run migrations
echo.
echo Running migrations...
call php artisan migrate --force
if !errorlevel! neq 0 (
    echo ✗ Migration failed
    goto error
)
echo ✓ Migrations completed

REM Seed database
echo.
echo Seeding database with admin and cashier users...
call php artisan db:seed
if !errorlevel! neq 0 (
    echo ✗ Seeding failed
    goto error
)
echo ✓ Database seeded successfully

echo.
echo ===== SETUP COMPLETE =====
echo.
echo Your system now has:
echo - ✓ Admin role (full system access)
echo - ✓ Cashier role (POS only access)
echo.
echo Login credentials:
echo 👨‍💼 Admin:   admin@onegaras.com / OneGaras2024!
echo 🛍️  Cashier: cashier@onegaras.com / Cashier2024!
echo.
echo ✓ Repair Jobs and Customer Management have been removed
echo ✓ Cashier can only access POS/Sales
echo.
pause
goto end

:error
echo.
echo ✗ Setup encountered an error. Check the output above.
pause
goto end

:end
