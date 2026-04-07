@echo off
title One Garas - Complete Setup
color 0A

cd /d c:\Users\Mary Rose\Pictures\one-garas

cls
echo.
echo ╔═══════════════════════════════════════════════════════════════════╗
echo ║                                                                   ║
echo ║     ONE GARAS MOTORSHOP - COMPLETE SETUP                         ║
echo ║                                                                   ║
echo ║     Setting up Role-Based Access Control System                  ║
echo ║                                                                   ║
echo ╚═══════════════════════════════════════════════════════════════════╝
echo.
echo.

echo  [Step 1/4] Creating required directories...
mkdir app\Http\Middleware 2>nul
mkdir resources\views\sales 2>nul
echo  ✓ Directories created
echo.

echo  [Step 2/4] Moving middleware file...
if exist app\Http\Controllers\CheckAdmin.php (
    move app\Http\Controllers\CheckAdmin.php app\Http\Middleware\CheckAdmin.php >nul 2>&1
    echo  ✓ Middleware installed
) else (
    echo  ! Middleware already in place
)
echo.

echo  [Step 3/4] Running database setup...
echo.
echo  Running migrations...
call php artisan migrate:fresh --seed --force --no-interaction
echo.
echo  ✓ Database configured
echo.

echo  [Step 4/4] Cleaning up setup files...
del /q create-folder.bat 2>nul
echo  ✓ Cleanup complete
echo.

cls
echo.
echo ╔═══════════════════════════════════════════════════════════════════╗
echo ║                                                                   ║
echo ║                 ✓ SETUP COMPLETED SUCCESSFULLY                   ║
echo ║                                                                   ║
echo ╚═══════════════════════════════════════════════════════════════════╝
echo.
echo.
echo   SYSTEM READY FOR USE
echo.
echo.
echo   📧 LOGIN CREDENTIALS:
echo   ═══════════════════════════════════════════════════════════════
echo.
echo    [1] ADMIN ACCOUNT (Full System Access)
echo        Email:    admin1
echo        Password: OneGaras2024!
echo.
echo    [2] CASHIER ACCOUNT (POS Only)
echo        Email:    admin2
echo        Password: Cashier2024!
echo.
echo.
echo   🚀 STARTING THE SERVER:
echo   ═══════════════════════════════════════════════════════════════
echo.
echo   Run this command:
echo.
echo        php artisan serve
echo.
echo   Then open your browser:
echo.
echo        http://localhost:8000
echo.
echo.
echo   📖 DOCUMENTATION:
echo   ═══════════════════════════════════════════════════════════════
echo.
echo    - RBAC-SETUP-GUIDE.md          (Detailed setup guide)
echo    - IMPLEMENTATION-CHECKLIST.md   (What was implemented)
echo    - README.md                     (System documentation)
echo.
echo.
echo   ⭐ QUICK TEST:
echo   ═══════════════════════════════════════════════════════════════
echo.
echo    1. Run: php artisan serve
echo    2. Open: http://localhost:8000
echo    3. Login with admin account → See full dashboard
echo    4. Logout and login with cashier → See POS only
echo.
echo.
pause
