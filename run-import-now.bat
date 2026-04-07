@echo off
cd /d "c:\Users\Mary Rose\Pictures\one-garas"
php artisan db:seed --class=ImportProductsSeeder
pause
