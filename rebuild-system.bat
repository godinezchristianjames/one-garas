@echo off
cd /d "c:\Users\Mary Rose\Pictures\one-garas"

echo ===== CLEANING AND REBUILDING SYSTEM =====
echo.
echo Step 1: Clearing all data...
php artisan migrate:fresh --seed

echo.
echo ===== COMPLETE! =====
echo Your system is now fresh with all 120+ motor parts imported!
echo.
echo Login:
echo Admin: admin@onegaras.com | Password: 6015
echo Cashier: cashier@onegaras.com | Password: 6015
echo.
pause
