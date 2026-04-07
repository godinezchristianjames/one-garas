@echo off
cls
title One Garas - Stock Import Tool

cd /d "c:\Users\Mary Rose\Pictures\one-garas"

echo.
echo ╔════════════════════════════════════════════════╗
echo ║   ONE GARAS INVENTORY MANAGEMENT SYSTEM       ║
echo ║   Stock Import Tool                            ║
echo ╚════════════════════════════════════════════════╝
echo.
echo Importing 100+ motor parts from Pricelist.csv...
echo.

php artisan db:seed --class=ImportProductsSeeder

if %errorlevel% equ 0 (
    echo.
    echo ✅ SUCCESS! All products imported.
    echo.
) else (
    echo.
    echo ❌ ERROR during import. Check console output above.
    echo.
)

pause
