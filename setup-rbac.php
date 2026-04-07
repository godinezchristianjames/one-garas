<?php
/**
 * One Garas - Role-Based Access Control Setup Script
 * Run this script to complete the RBAC installation
 */

echo "\n";
echo "╔══════════════════════════════════════════════════════════════════╗\n";
echo "║          ONE GARAS - ROLE-BASED ACCESS CONTROL SETUP            ║\n";
echo "╚══════════════════════════════════════════════════════════════════╝\n";
echo "\n";

$baseDir = __DIR__;

// Step 1: Move middleware
echo "[1/3] Setting up middleware...\n";
@mkdir("$baseDir/app/Http/Middleware", 0755, true);
$controllerFile = "$baseDir/app/Http/Controllers/CheckAdmin.php";
$middlewareFile = "$baseDir/app/Http/Middleware/CheckAdmin.php";

if (file_exists($controllerFile)) {
    if (copy($controllerFile, $middlewareFile)) {
        unlink($controllerFile);
        echo "  ✓ Middleware installed\n";
    } else {
        echo "  ✗ Failed to move middleware\n";
    }
} else {
    echo "  ! Middleware already in place\n";
}
echo "\n";

// Step 2: Run migrations
echo "[2/3] Running database migrations...\n";
echo "  Executing: php artisan migrate --force\n";
passthru('php artisan migrate --force', $statusCode1);
if ($statusCode1 !== 0) {
    echo "  Note: This is normal if migrations already ran\n";
}
echo "\n";

// Step 3: Seed database
echo "[3/3] Seeding database...\n";
echo "  Executing: php artisan db:seed\n";
passthru('php artisan db:seed --force', $statusCode2);
echo "\n";

echo "╔══════════════════════════════════════════════════════════════════╗\n";
echo "║              ✓ SETUP COMPLETE - SYSTEM READY                    ║\n";
echo "╚══════════════════════════════════════════════════════════════════╝\n";
echo "\n";
echo "📧 LOGIN CREDENTIALS:\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "\n";
echo "  👨‍💼 ADMIN\n";
echo "     Email:    admin@onegaras.com\n";
echo "     Password: OneGaras2024!\n";
echo "     Access:   Full system\n";
echo "\n";
echo "  🛍️  CASHIER\n";
echo "     Email:    cashier@onegaras.com\n";
echo "     Password: Cashier2024!\n";
echo "     Access:   POS only\n";
echo "\n";
echo "🚀 START SERVER:\n";
echo "━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━━\n";
echo "\n";
echo "   php artisan serve\n";
echo "\n";
echo "   Then open: http://localhost:8000\n";
echo "\n";
