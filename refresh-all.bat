@echo off
cd /d "c:\Users\Mary Rose\Pictures\one-garas"
echo Clearing caches...
php artisan cache:clear
php artisan config:clear
php artisan route:clear

echo.
echo Clearing and refreshing database...
php artisan migrate:fresh --seed

echo.
echo Done! Your system is ready.
echo Admin: admin@onegaras.com / OneGaras2024!
echo Cashier: cashier@onegaras.com / Cashier2024!
pause
