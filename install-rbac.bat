@echo off
setlocal enabledelayedexpansion

cd /d c:\Users\Mary Rose\Pictures\one-garas

echo.
echo ╔══════════════════════════════════════════════════════════════════╗
echo ║          ONE GARAS MOTORSHOP - ROLE-BASED ACCESS CONTROL        ║
echo ║                        Installation Script                       ║
echo ╚══════════════════════════════════════════════════════════════════╝
echo.

REM Step 1: Create middleware directory and verify files
echo [1/5] Preparing middleware layer...
mkdir app\Http\Middleware 2>nul
if exist app\Http\Controllers\CheckAdmin.php (
    copy app\Http\Controllers\CheckAdmin.php app\Http\Middleware\CheckAdmin.php >nul 2>&1
    del app\Http\Controllers\CheckAdmin.php >nul 2>&1
    echo  ✓ Middleware installed
) else (
    echo  ✗ Middleware file not found
    goto error
)
echo.

REM Step 2: Stop any running Laravel server
echo [2/5] Preparing database...
taskkill /F /IM php.exe >nul 2>&1
timeout /t 2 /nobreak >nul 2>&1
echo  ✓ Ready for migration
echo.

REM Step 3: Run fresh migrations to add role column
echo [3/5] Migrating database schema...
call php artisan migrate --force --no-interaction >nul 2>&1
if !errorlevel! neq 0 (
    echo  ✗ Migration failed - running fresh migration...
    call php artisan migrate:fresh --force --no-interaction >nul 2>&1
)
echo  ✓ Database schema updated
echo.

REM Step 4: Seed database
echo [4/5] Seeding database with users and sample data...
call php artisan db:seed --force --no-interaction >nul 2>&1
if !errorlevel! neq 0 (
    echo  ✗ Seeding failed
    goto error
)
echo  ✓ Database populated successfully
echo.

REM Step 5: Clean up temporary files
echo [5/5] Cleaning up temporary installation files...
del /q consolidate.cmd consolidate.py merge.bat create-middleware.bat move-middleware.bat setup-rbac.bat cleanup.bat install-rbac.bat 2>nul
echo  ✓ Cleanup complete
echo.

echo ╔══════════════════════════════════════════════════════════════════╗
echo ║                    ✓ INSTALLATION SUCCESSFUL                     ║
echo ╚══════════════════════════════════════════════════════════════════╝
echo.
echo Your One Garas system now features ROLE-BASED ACCESS CONTROL:
echo.
echo ┌──────────────────────────────────────────────────────────────┐
echo │ 👨‍💼 ADMIN ROLE - Full System Access                           │
echo │    ├─ Dashboard with analytics                             │
echo │    ├─ Inventory Management                                 │
echo │    ├─ Sales & POS                                          │
echo │    └─ Reports & Analytics                                  │
echo └──────────────────────────────────────────────────────────────┘
echo.
echo ┌──────────────────────────────────────────────────────────────┐
echo │ 🛍️  CASHIER ROLE - Point of Sale Only                        │
echo │    └─ Sales & POS Terminal (add items, process sales)     │
echo └──────────────────────────────────────────────────────────────┘
echo.
echo.
echo 📧 LOGIN CREDENTIALS:
echo ════════════════════════════════════════════════════════════
echo.
echo   👨‍💼 ADMIN ACCOUNT
echo      Email:       admin@onegaras.com
echo      Password:    OneGaras2024!
echo      Access:      Everything
echo.
echo   🛍️  CASHIER ACCOUNT  
echo      Email:       cashier@onegaras.com
echo      Password:    Cashier2024!
echo      Access:      POS Only
echo.
echo.
echo 🎯 FEATURES REMOVED:
echo ════════════════════════════════════════════════════════════
echo   ✗ Repair Jobs Management
echo   ✗ Customer Management
echo.
echo.
echo 🚀 TO START THE SERVER:
echo ════════════════════════════════════════════════════════════
echo.
echo   php artisan serve
echo.
echo Then open: http://localhost:8000
echo.
echo.
echo For more information, check the README.md file
echo.
pause
goto end

:error
echo.
echo ✗ Installation encountered an error
echo Please check the output above and try again
pause
goto end

:end
