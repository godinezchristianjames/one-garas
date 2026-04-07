<?php
namespace App\Http\Controllers;
use App\Models\Sale;
use App\Models\Product;
use App\Models\StockMovement;
use Illuminate\Http\Request;

class SalesController extends Controller {
    public function pos() {
        return view('pos');
    }

    public function checkout(Request $request) {
        $data = $request->validate([
            'items' => 'required|array',
            'items.*.product_id' => 'required|exists:products,id',
            'items.*.quantity' => 'required|integer|min:1',
            'discount' => 'nullable|numeric|min:0',
            'payment_method' => 'required|string',
            'amount_tendered' => 'required|numeric|min:0',
        ]);

        $subtotal = 0;
        $items = [];

        // Calculate subtotal and validate stock
        foreach ($data['items'] as $item) {
            $product = Product::findOrFail($item['product_id']);
            if ($product->stock_quantity < $item['quantity']) {
                return response()->json(['error' => "Insufficient stock for {$product->name}"], 400);
            }
            $itemTotal = $product->selling_price * $item['quantity'];
            $subtotal += $itemTotal;
            $items[] = [
                'product_id' => $product->id,
                'product_name' => $product->name,
                'unit_price' => $product->selling_price,
                'quantity' => $item['quantity'],
                'subtotal' => $itemTotal,
            ];
        }

        $discount = $data['discount'] ?? 0;
        $total = $subtotal - $discount;
        $change = $data['amount_tendered'] - $total;

        // Create sale record
        $sale = Sale::create([
            'invoice_number' => Sale::generateInvoice(),
            'user_id' => auth()->id(),
            'subtotal' => $subtotal,
            'discount' => $discount,
            'total' => $total,
            'amount_tendered' => $data['amount_tendered'],
            'change_amount' => $change,
            'payment_method' => $data['payment_method'],
        ]);

        // Create sale items and update inventory
        foreach ($items as $item) {
            $product = Product::find($item['product_id']);
            
            // Create sale item
            $sale->items()->create($item);

            // Update inventory
            $product->decrement('stock_quantity', $item['quantity']);

            // Log stock movement
            StockMovement::create([
                'product_id' => $product->id,
                'user_id' => auth()->id(),
                'type' => 'sale',
                'quantity_before' => $product->stock_quantity + $item['quantity'],
                'quantity_changed' => -$item['quantity'],
                'quantity_after' => $product->stock_quantity,
                'sale_id' => $sale->id,
                'notes' => 'Sale transaction',
            ]);
        }

        return response()->json(['success' => true, 'sale_id' => $sale->id, 'invoice' => $sale->invoice_number]);
    }

    public function index() {
        $sales = Sale::with('user', 'items')->latest()->paginate(20);
        return view('sales-index', compact('sales'));
    }

    public function show(Sale $sale) {
        return view('sales.show', compact('sale'));
    }

    public function void(Sale $sale) {
        $sale->update(['status' => 'voided']);
        return back()->with('success', 'Sale voided successfully');
    }
}
