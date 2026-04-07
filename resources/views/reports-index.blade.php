<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reports & Analytics - One Garas</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI'; background: #F9FAFB; color: #1B2B4D; }
        .navbar { background: linear-gradient(135deg, #0F1C2E 0%, #1B2B4D 100%); color: white; padding: 20px 40px; display: flex; justify-content: space-between; }
        .navbar-brand { font-size: 24px; font-weight: 700; }
        .container { max-width: 1200px; margin: 0 auto; padding: 40px 20px; }
        h1 { margin-bottom: 20px; color: #1B2B4D; }
        .navbar-actions { display: flex; gap: 15px; }
        .logout-btn { background: #FF6B35; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600; }
        .stats-grid { display: grid; grid-template-columns: repeat(auto-fit, minmax(250px, 1fr)); gap: 20px; margin-bottom: 30px; }
        .stat-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); border-left: 5px solid #FF6B35; }
        .stat-label { color: #888; font-size: 13px; text-transform: uppercase; margin-bottom: 10px; letter-spacing: 1px; }
        .stat-value { font-size: 32px; font-weight: 700; color: #FF6B35; }
        .report-section { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); margin-bottom: 20px; }
        .report-section h2 { font-size: 18px; margin-bottom: 15px; color: #1B2B4D; border-bottom: 2px solid #FF6B35; padding-bottom: 10px; }
        table { width: 100%; border-collapse: collapse; margin-top: 15px; }
        th { background: #F3F4F6; padding: 12px; text-align: left; font-weight: 600; color: #1B2B4D; border-bottom: 2px solid #E5E7EB; }
        td { padding: 12px; border-bottom: 1px solid #E5E7EB; }
        tr:hover { background: #F9FAFB; }
        .price { color: #FF6B35; font-weight: 700; }
        .no-data { text-align: center; padding: 30px; color: #888; }
        .btn { background: #FF6B35; color: white; border: none; padding: 12px 20px; border-radius: 8px; cursor: pointer; font-weight: 600; }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-brand">One Garas - Reports</div>
        <div class="navbar-actions">
            <div style="text-align: right; font-size: 13px; color: white;">
                <strong>{{ Auth::user()->name }}</strong>
            </div>
            <form method="POST" action="/logout" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn">🚪 Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <h1>📊 Reports & Analytics</h1>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">💰 Today's Sales</div>
                <div class="stat-value">₱{{ number_format($todaySales, 2) }}</div>
            </div>
            <div class="stat-card" style="border-left-color: #10B981;">
                <div class="stat-label">📦 Transactions</div>
                <div class="stat-value" style="color: #10B981;">{{ $todayCount }}</div>
            </div>
            <div class="stat-card" style="border-left-color: #3B82F6;">
                <div class="stat-label">📊 Total Products</div>
                <div class="stat-value" style="color: #3B82F6;">{{ $totalProducts }}</div>
            </div>
            <div class="stat-card" style="border-left-color: #F59E0B;">
                <div class="stat-label">⚠️ Low Stock Items</div>
                <div class="stat-value" style="color: #F59E0B;">{{ $lowStockItems }}</div>
            </div>
        </div>

        <div class="report-section">
            <h2>🏆 Top Selling Products</h2>
            @if($topProducts->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>Quantity Sold</th>
                            <th>Revenue</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($topProducts as $product)
                            <tr>
                                <td><strong>{{ $product->product_name }}</strong></td>
                                <td>{{ $product->qty_sold }}</td>
                                <td class="price">₱{{ number_format($product->revenue, 2) }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="no-data">No sales data available yet</div>
            @endif
        </div>

        <div class="report-section">
            <h2>📝 Recent Transactions</h2>
            @if($recentSales->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Cashier</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Date</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentSales as $sale)
                            <tr>
                                <td><strong>{{ $sale->invoice_number }}</strong></td>
                                <td>{{ $sale->user->name }}</td>
                                <td>{{ $sale->items->count() }} item(s)</td>
                                <td class="price">₱{{ number_format($sale->total, 2) }}</td>
                                <td>{{ $sale->created_at->format('M d, Y H:i') }}</td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="no-data">No sales recorded yet</div>
            @endif
        </div>
    </div>
</body>
</html>
