#!/usr/bin/env php
<?php
/**
 * Script to import PricelistE.txt and update products in database
 * Usage: php import-pricelist.php
 */

require __DIR__ . '/vendor/autoload.php';
require __DIR__ . '/bootstrap/app.php';

use Illuminate\Support\Facades\DB;
use App\Models\Product;

$file = __DIR__ . '/../PricelistE.txt';

if (!file_exists($file)) {
    echo "❌ File not found: $file\n";
    exit(1);
}

echo "📊 Starting PricelistE Import...\n";
echo "Reading from: $file\n\n";

$content = file_get_contents($file);
$lines = explode("\n", $content);

// Parse the tab-separated data
$products = [];
$skipped = 0;
$updated = 0;
$notFound = 0;

foreach ($lines as $line) {
    $line = trim($line);
    if (empty($line) || $line === 'Qty	ItemName	Price') {
        continue;
    }

    // Split by tab
    $parts = preg_split('/\t+/', $line);
    
    if (count($parts) < 3) {
        continue;
    }

    $qty = trim($parts[0]);
    $itemName = trim($parts[1]);
    $price = trim($parts[2]);

    // Remove quotes and commas from price
    $price = str_replace(['"', ','], '', $price);
    $price = (int)$price;

    // Extract unit type from qty if present (SETS, PAIRS, BOX, PACK, etc)
    $unit = 'pcs'; // default
    $qtyNumber = (int)$qty;

    if (preg_match('/SETS?/i', $qty)) {
        $unit = 'sets';
        $qtyNumber = (int)preg_replace('/[^0-9]/', '', $qty);
    } elseif (preg_match('/PAIRS?/i', $qty)) {
        $unit = 'pairs';
        $qtyNumber = (int)preg_replace('/[^0-9]/', '', $qty);
    } elseif (preg_match('/BOX/i', $qty)) {
        $unit = 'box';
        $qtyNumber = (int)preg_replace('/[^0-9]/', '', $qty);
    } elseif (preg_match('/PACK/i', $qty)) {
        $unit = 'pack';
        $qtyNumber = (int)preg_replace('/[^0-9]/', '', $qty);
    } else {
        $qtyNumber = (int)$qty;
    }

    if ($price <= 0) {
        echo "⚠️  Skipping: '$itemName' - Invalid price\n";
        $skipped++;
        continue;
    }

    // Find product by name (fuzzy match)
    $product = Product::where('name', 'LIKE', '%' . substr($itemName, 0, 30) . '%')
        ->first();

    if (!$product) {
        // Try exact match
        $product = Product::where('name', $itemName)->first();
    }

    if ($product) {
        // Update price and stock
        $oldPrice = $product->selling_price;
        $oldStock = $product->stock_quantity;

        $product->update([
            'selling_price' => $price,
            'stock_quantity' => $qtyNumber,
            'unit' => $unit,
        ]);

        echo "✅ Updated: {$product->name}\n";
        echo "   Price: ₱$oldPrice → ₱$price | Stock: $oldStock → $qtyNumber $unit\n";
        $updated++;
    } else {
        echo "❌ Not found: $itemName\n";
        $notFound++;
    }
}

echo "\n" . str_repeat("=", 60) . "\n";
echo "📈 IMPORT SUMMARY\n";
echo str_repeat("=", 60) . "\n";
echo "✅ Updated:     $updated products\n";
echo "❌ Not found:   $notFound products\n";
echo "⏭️  Skipped:    $skipped lines\n";
echo "\nImport completed!\n";
