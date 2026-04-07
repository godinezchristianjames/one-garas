<?php
namespace App\Http\Controllers;
use App\Models\{Product, Category, StockMovement};
use Illuminate\Http\Request;
use Illuminate\Support\Str;

class InventoryController extends Controller {
    private function requireAdmin() {
        if (!auth()->user()->isAdmin()) abort(403, 'Unauthorized');
    }

    public function index(Request $request) {
        $this->requireAdmin();
        $query = Product::with('category');
        if ($request->filled('search'))   { $query->where('name','like','%'.$request->search.'%')->orWhere('sku','like','%'.$request->search.'%'); }
        if ($request->filled('category')) { $query->where('category_id',$request->category); }
        if ($request->filled('status')) {
            if ($request->status === 'low')  { $query->whereRaw('stock_quantity <= low_stock_threshold')->where('stock_quantity','>',0); }
            if ($request->status === 'out')  { $query->where('stock_quantity',0); }
            if ($request->status === 'good') { $query->whereRaw('stock_quantity > low_stock_threshold'); }
        }
        $products   = $query->where('is_active',true)->orderBy('name')->get();
        $categories = Category::all();
        return view('inventory-index', compact('products','categories'));
    }

    public function create() {
        $this->requireAdmin();
        $categories = Category::all();
        return view('inventory-create', compact('categories'));
    }

    public function store(Request $request) {
        $data = $request->validate([
            'name'                => 'required|string|max:255',
            'sku'                 => 'required|string|unique:products,sku',
            'category_id'         => 'required|exists:categories,id',
            'description'         => 'nullable|string',
            'unit'                => 'required|string',
            'cost_price'          => 'required|numeric|min:0',
            'selling_price'       => 'required|numeric|min:0',
            'stock_quantity'      => 'required|integer|min:0',
            'low_stock_threshold' => 'required|integer|min:1',
        ]);
        $data['is_active'] = true;
        $product = Product::create($data);
        // Log initial stock
        if ($product->stock_quantity > 0) {
            StockMovement::create([
                'product_id'       => $product->id,
                'user_id'          => auth()->id(),
                'type'             => 'restock',
                'quantity_before'  => 0,
                'quantity_changed' => $product->stock_quantity,
                'quantity_after'   => $product->stock_quantity,
                'notes'            => 'Initial stock upon product creation',
            ]);
        }
        return redirect()->route('inventory.index')->with('success', 'Product "'.$product->name.'" added successfully!');
    }

    public function edit(Product $product) {
        $this->requireAdmin();
        $categories = Category::all();
        return view('inventory-edit', compact('product','categories'));
    }

    public function update(Request $request, Product $product) {
        $this->requireAdmin();
        $data = $request->validate([
            'name'                => 'required|string|max:255',
            'sku'                 => 'required|string|unique:products,sku,'.$product->id,
            'category_id'         => 'required|exists:categories,id',
            'description'         => 'nullable|string',
            'unit'                => 'required|string',
            'cost_price'          => 'required|numeric|min:0',
            'selling_price'       => 'required|numeric|min:0',
            'stock_adjustment'    => 'nullable|integer|min:0',
            'stock_action'        => 'nullable|in:set,add,subtract',
            'stock_notes'         => 'nullable|string',
            'low_stock_threshold' => 'required|integer|min:1',
        ]);

        // Handle stock updates
        if ($request->filled('stock_adjustment') && $request->filled('stock_action')) {
            $oldStock = $product->stock_quantity;
            $adjustment = (int)$data['stock_adjustment'];
            
            if ($data['stock_action'] === 'set') {
                // Set to exact quantity
                $quantityChanged = $adjustment - $oldStock;
                $product->stock_quantity = $adjustment;
            } elseif ($data['stock_action'] === 'add') {
                // Add to existing stock
                $quantityChanged = $adjustment;
                $product->stock_quantity += $adjustment;
            } elseif ($data['stock_action'] === 'subtract') {
                // Subtract from existing stock
                $quantityChanged = -$adjustment;
                $product->stock_quantity = max(0, $product->stock_quantity - $adjustment);
            }
            
            // Log stock movement
            StockMovement::create([
                'product_id'       => $product->id,
                'user_id'          => auth()->id(),
                'type'             => 'adjustment',
                'quantity_before'  => $oldStock,
                'quantity_changed' => $quantityChanged,
                'quantity_after'   => $product->stock_quantity,
                'notes'            => $data['stock_notes'] ?? ucfirst($data['stock_action']) . ' stock via product edit',
            ]);
        }

        // Update other product fields
        $product->fill([
            'name' => $data['name'],
            'sku' => $data['sku'],
            'category_id' => $data['category_id'],
            'description' => $data['description'] ?? null,
            'unit' => $data['unit'],
            'cost_price' => $data['cost_price'],
            'selling_price' => $data['selling_price'],
            'low_stock_threshold' => $data['low_stock_threshold'],
        ])->save();

        return redirect(route('inventory.index'))->with('success', 'Product updated successfully!');
    }

    public function restock(Request $request, Product $product) {
        $data = $request->validate([
            'quantity' => 'required|integer|min:1',
            'notes'    => 'nullable|string|max:500',
        ]);
        $before = $product->stock_quantity;
        $product->increment('stock_quantity', $data['quantity']);
        StockMovement::create([
            'product_id'       => $product->id,
            'user_id'          => auth()->id(),
            'type'             => 'restock',
            'quantity_before'  => $before,
            'quantity_changed' => $data['quantity'],
            'quantity_after'   => $product->fresh()->stock_quantity,
            'notes'            => $data['notes'] ?? 'Manual restock',
        ]);
        return back()->with('success', 'Stock updated! Added '.$data['quantity'].' '.$product->unit.'.');
    }

    public function movements(Product $product) {
        $movements = $product->stockMovements()->with('user')->latest()->paginate(20);
        return view('inventory.movements', compact('product','movements'));
    }

    public function destroy(Product $product) {
        $product->update(['is_active' => false]);
        return redirect()->route('inventory.index')->with('success', 'Product archived successfully.');
    }
}
