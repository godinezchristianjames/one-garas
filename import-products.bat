@echo off
setlocal enabledelayedexpansion

cd /d "c:\Users\Mary Rose\Pictures\one-garas"

echo ===== IMPORTING PRODUCTS FROM PRICELIST =====
echo.

REM Run the seeder
php artisan db:seed --class=ImportProductsSeeder

if %errorlevel% equ 0 (
    echo.
    echo ===== SUCCESS =====
    echo Products have been imported successfully.
    echo You can now access them in the inventory system.
) else (
    echo.
    echo ===== ERROR =====
    echo There was an error importing products. Check the output above.
)

echo.
pause
