@echo off
cd /d "c:\Users\Mary Rose\Pictures\one-garas"

echo.
echo ===== SETTING UP ONE GARAS =====
echo.

echo Running migrations...
php artisan migrate

echo.
echo Running seeders...
php artisan db:seed

echo.
echo ===== SETUP COMPLETE =====
echo.
echo Starting development server...
php artisan serve
