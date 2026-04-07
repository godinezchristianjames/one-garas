<?php
// Direct import check and execution
require_once __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';

$kernel = $app->make('Illuminate\Contracts\Console\Kernel');

// Check existing products
$productCount = \App\Models\Product::count();
echo "Current products in system: " . $productCount . "\n\n";

if ($productCount === 0) {
    echo "No products found. Running import...\n\n";
    
    $exitCode = \Illuminate\Support\Facades\Artisan::call('db:seed', [
        '--class' => 'ImportProductsSeeder'
    ]);
    
    echo \Illuminate\Support\Facades\Artisan::output();
    
    $newCount = \App\Models\Product::count();
    echo "\n✅ Import complete! Total products now: " . $newCount . "\n";
} else {
    echo "✅ Products already in system. Total: " . $productCount . "\n";
}
