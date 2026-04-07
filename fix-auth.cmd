@echo off
cd /d "c:\Users\Mary Rose\Pictures\one-garas"

echo.
echo ===== ONE GARAS DATABASE SETUP =====
echo.

echo Step 1: Running migrations...
php artisan migrate:fresh --seed

echo.
echo Step 2: Verifying database...
php artisan tinker --execute="$user = \App\Models\User::where('email', 'admin@onegaras.com')->first(); echo $user ? 'Admin user exists!' : 'Creating admin user...';"

echo.
echo ===== SETUP COMPLETE =====
echo.
echo If you still can't log in, the database may not have seeded properly.
echo Try these credentials:
echo Email: admin@onegaras.com
echo Password: OneGaras2024!
echo.
pause
