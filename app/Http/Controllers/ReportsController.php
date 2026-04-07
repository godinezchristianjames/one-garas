<?php
namespace App\Http\Controllers;
use App\Models\{Sale, Product};
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class ReportsController extends Controller {
    private function requireAdmin() {
        if (!auth()->user()->isAdmin()) abort(403, 'Unauthorized');
    }

    public function index() {
        $this->requireAdmin();
        
        $todaySales = Sale::whereDate('created_at', today())->sum('total');
        $todayCount = Sale::whereDate('created_at', today())->count();
        $totalProducts = Product::where('is_active', true)->count();
        $lowStockItems = Product::where('is_active', true)->whereRaw('stock_quantity <= low_stock_threshold')->count();
        
        $recentSales = Sale::with(['user','items'])->latest()->take(10)->get();
        
        $topProducts = DB::table('sale_items')
            ->select('product_name', DB::raw('SUM(quantity) as qty_sold'), DB::raw('SUM(subtotal) as revenue'))
            ->groupBy('product_name')
            ->orderByDesc('qty_sold')->take(5)->get();
        
        return view('reports-index', compact('todaySales','todayCount','totalProducts','lowStockItems','recentSales','topProducts'));
    }

    public function export(Request $request) {
        $this->requireAdmin();
        return response()->json(['success' => true]);
    }
}
