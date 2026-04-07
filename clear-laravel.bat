@echo off
cd /d "c:\Users\Mary Rose\Pictures\one-garas"
php artisan cache:clear
php artisan config:clear
php artisan route:clear
echo Cache cleared successfully!
