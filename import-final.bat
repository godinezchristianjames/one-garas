@echo off
echo ===== IMPORTING PRODUCTS =====
cd /d "c:\Users\Mary Rose\Pictures\one-garas"
php artisan migrate:fresh --seed
pause
