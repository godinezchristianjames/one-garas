<?php

// Direct import script - run with: php import-products-cli.php

require_once 'bootstrap/app.php';

use Illuminate\Support\Facades\Artisan;

$app = require_once 'bootstrap/app.php';
$kernel = $app->make('Illuminate\Contracts\Console\Kernel');

Artisan::call('db:seed', [
    '--class' => 'ImportProductsSeeder',
]);

echo Artisan::output();
