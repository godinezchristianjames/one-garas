<?php
// Debug CSV parsing
$csvFile = 'C:\\Users\\Mary Rose\\Pictures\\Pricelist.csv';
$content = file_get_contents($csvFile);

// Show first 500 chars
echo "CSV Content (first 500 chars):\n";
echo substr($content, 0, 500) . "\n\n";

// Split by fgetcsv
$handle = fopen($csvFile, 'r');
$row = fgetcsv($handle);
fclose($handle);

echo "Total CSV fields: " . count($row) . "\n";
echo "First 10 fields:\n";
for ($i = 0; $i < 10 && $i < count($row); $i++) {
    echo "[$i] => " . substr($row[$i], 0, 50) . "\n";
}
