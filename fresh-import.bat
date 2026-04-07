@echo off
cd /d "c:\Users\Mary Rose\Pictures\one-garas"

echo Clearing old products...
php artisan tinker --execute "App\Models\Product::truncate();"

echo.
echo Importing all products fresh...
php artisan db:seed --class=ImportProductsSeeder

echo.
echo Done! Check your inventory.
pause
