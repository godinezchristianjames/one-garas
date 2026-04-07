<?php

use Illuminate\Support\Facades\Route;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use App\Models\Product;
use App\Http\Controllers\{
    DashboardController,
    InventoryController,
    SalesController,
    ReportsController,
};

// ── API Routes (for AJAX) ──
Route::get('/api/products', function () {
    return Product::with('category')->where('is_active', true)->select('id', 'name', 'sku', 'selling_price', 'stock_quantity', 'unit', 'low_stock_threshold', 'category_id')->get();
});

Route::post('/api/import-pricelist', function (Request $request) {
    if (!auth()->check() || !auth()->user()->isAdmin()) {
        return response()->json(['success' => false, 'message' => 'Unauthorized'], 403);
    }

    $content = $request->input('content');
    $lines = explode("\n", $content);
    
    $updated = 0;
    $created = 0;
    $errors = 0;

    foreach ($lines as $line) {
        $line = trim($line);
        if (empty($line) || strpos($line, 'Qty') === 0) {
            continue;
        }

        // Split by tabs
        $parts = preg_split('/\t+/', $line);
        if (count($parts) < 3) {
            continue;
        }

        $qty_str = trim($parts[0]);
        $item_name = trim($parts[1]);
        $price_str = trim($parts[2]);

        // Parse price
        $price = (int)str_replace(['"', ','], '', $price_str);
        
        // Parse quantity and unit
        $unit = 'pcs';
        $qty = (int)preg_replace('/[^0-9]/', '', $qty_str);
        
        if (preg_match('/SETS?/i', $qty_str)) $unit = 'sets';
        elseif (preg_match('/PAIRS?/i', $qty_str)) $unit = 'pairs';
        elseif (preg_match('/BOX/i', $qty_str)) $unit = 'box';
        elseif (preg_match('/PACK/i', $qty_str)) $unit = 'pack';

        try {
            // Find product by similar name
            $product = Product::where('name', 'LIKE', '%' . substr($item_name, 0, 40) . '%')->first();
            
            if ($product) {
                $product->update([
                    'selling_price' => $price,
                    'stock_quantity' => $qty,
                    'unit' => $unit,
                ]);
                $updated++;
            } else {
                // Create new product
                $sku = substr(preg_replace('/[^a-z0-9]+/i', '-', $item_name), 0, 50);
                $costPrice = max(10, (int)($price * 0.55));

                Product::create([
                    'name' => $item_name,
                    'sku' => $sku,
                    'category_id' => 13, // Accessories & Misc
                    'cost_price' => $costPrice,
                    'selling_price' => $price,
                    'stock_quantity' => $qty,
                    'low_stock_threshold' => max(1, (int)($qty * 0.2)),
                    'unit' => $unit,
                    'is_active' => true,
                ]);
                $created++;
            }
        } catch (\Exception $e) {
            $errors++;
        }
    }

    return response()->json([
        'success' => true,
        'updated' => $updated,
        'created' => $created,
        'errors' => $errors,
    ]);
});

// ── Auth Routes ──
Route::get('/login', function () {
    return view('login');
})->name('login')->middleware('guest');

Route::post('/login', function (Request $request) {
    $credentials = $request->validate([
        'email' => 'required|email',
        'password' => 'required',
    ]);

    if (Auth::attempt($credentials)) {
        $request->session()->regenerate();
        return redirect()->intended('dashboard');
    }

    return back()->withErrors(['email' => 'Invalid credentials'])->onlyInput('email');
})->middleware('guest');

Route::post('/logout', function (Request $request) {
    Auth::logout();
    $request->session()->invalidate();
    $request->session()->regenerateToken();
    return redirect('/login');
})->name('logout')->middleware('auth');

// ── Protected Routes ──
Route::middleware(['auth'])->group(function () {

    // Dashboard
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index']);

    // Sales & POS (Available to all authenticated users)
    Route::prefix('sales')->name('sales.')->group(function () {
        Route::get('/pos', [SalesController::class, 'pos'])->name('pos');
        Route::post('/checkout', [SalesController::class, 'checkout'])->name('checkout');
        Route::get('/', [SalesController::class, 'index'])->name('index');
        Route::get('/{sale}', [SalesController::class, 'show'])->name('show');
        Route::post('/{sale}/void', [SalesController::class, 'void'])->name('void');
    });

    // Admin-only routes
    Route::group([], function () {

        // Inventory (Admin only)
        Route::prefix('inventory')->name('inventory.')->group(function () {
            Route::get('/', [InventoryController::class, 'index'])->name('index');
            Route::get('/create', [InventoryController::class, 'create'])->name('create');
            Route::post('/', [InventoryController::class, 'store'])->name('store');
            Route::get('/low-stock', [InventoryController::class, 'lowStock'])->name('low-stock');
            Route::get('/categories', [InventoryController::class, 'categories'])->name('categories');
            Route::post('/categories', [InventoryController::class, 'storeCategory'])->name('categories.store');
            Route::get('/export', [InventoryController::class, 'export'])->name('export');
            Route::get('/import', [InventoryController::class, 'import'])->name('import');
            Route::get('/{product}/edit', [InventoryController::class, 'edit'])->name('edit');
            Route::put('/{product}', [InventoryController::class, 'update'])->name('update');
            Route::delete('/{product}', [InventoryController::class, 'destroy'])->name('destroy');
            Route::get('/{product}/restock', [InventoryController::class, 'restockForm'])->name('restock-form');
            Route::post('/{product}/restock', [InventoryController::class, 'restock'])->name('restock');
            Route::patch('/{product}/adjust-stock', [InventoryController::class, 'adjustStock'])->name('adjust-stock');
        });

        // Reports (Admin only)
        Route::prefix('reports')->name('reports.')->group(function () {
            Route::get('/', [ReportsController::class, 'index'])->name('index');
            Route::get('/export', [ReportsController::class, 'export'])->name('export');
        });
    });
});
