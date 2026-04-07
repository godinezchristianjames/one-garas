<?php
namespace App\Http\Controllers;
use App\Models\{Product, Sale, Category};
use Illuminate\Support\Facades\DB;

class DashboardController extends Controller {
    public function index() {
        $user = auth()->user();

        // CASHIER DASHBOARD - Show recent sales
        if ($user->isCashier()) {
            $todaySales = Sale::whereDate('created_at', today())->sum('total');
            $todayTransactions = Sale::whereDate('created_at', today())->count();
            $recentSales = Sale::with(['user','items'])->latest()->take(10)->get();
            
            return view('cashier-dashboard', compact(
                'todaySales', 'todayTransactions', 'recentSales'
            ));
        }

        // ADMIN DASHBOARD - Full analytics
        $today       = today();
        $todaySales  = Sale::whereDate('created_at', $today)->sum('total');
        $todayCount  = Sale::whereDate('created_at', $today)->count();
        $monthSales  = Sale::whereMonth('created_at', now()->month)->whereYear('created_at', now()->year)->sum('total');
        $totalProducts = Product::where('is_active', true)->count();
        $lowStockItems = Product::where('is_active', true)->whereRaw('stock_quantity <= low_stock_threshold')->get();
        $outOfStock    = Product::where('is_active', true)->where('stock_quantity', 0)->count();

        $recentSales = Sale::with(['user','items'])->latest()->take(8)->get();

        $salesChart = Sale::select(
            DB::raw('DATE(created_at) as date'),
            DB::raw('SUM(total) as total')
        )->where('created_at', '>=', now()->subDays(7))
         ->groupBy('date')->orderBy('date')->get();

        $topProducts = DB::table('sale_items')
            ->select('product_name', DB::raw('SUM(quantity) as qty_sold'), DB::raw('SUM(subtotal) as revenue'))
            ->groupBy('product_name')
            ->orderByDesc('qty_sold')->take(5)->get();

        return view('dashboard', compact(
            'todaySales','todayCount','monthSales','totalProducts',
            'lowStockItems','outOfStock','recentSales','salesChart','topProducts'
        ));
    }
}
