@echo off
cd /d c:\Users\Mary Rose\Pictures\one-garas

echo Clearing Laravel cache and configuration...
php artisan cache:clear
php artisan config:clear
php artisan route:clear
php artisan view:clear

echo.
echo ✓ Cache cleared
echo.
echo Try logging in again with:
echo   Email: admin1
echo   Password: OneGaras2024!
echo.
pause
