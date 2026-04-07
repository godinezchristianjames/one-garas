<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cashier Dashboard - One Garas</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI'; background: #F9FAFB; color: #1B2B4D; }
        .navbar { background: linear-gradient(135deg, #0F1C2E 0%, #1B2B4D 100%); color: white; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 12px rgba(0,0,0,0.15); }
        .navbar-brand { font-size: 24px; font-weight: 700; }
        .navbar-actions { display: flex; gap: 15px; align-items: center; }
        .logout-btn { background: #FF6B35; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; font-weight: 600; transition: 0.3s; }
        .logout-btn:hover { background: #E55A25; }
        .container { max-width: 1200px; margin: 0 auto; padding: 40px 20px; }
        h1 { margin-bottom: 30px; font-size: 32px; }
        .welcome-text { color: #666; margin-bottom: 30px; font-size: 14px; }
        
        .stats-grid { display: grid; grid-template-columns: repeat(2, 1fr); gap: 20px; margin-bottom: 40px; }
        .stat-card { background: white; padding: 25px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .stat-label { color: #666; font-size: 13px; margin-bottom: 8px; }
        .stat-value { font-size: 32px; font-weight: 700; color: #FF6B35; }
        .stat-unit { color: #999; font-size: 14px; margin-top: 5px; }
        
        .button-group { display: flex; gap: 15px; margin-bottom: 40px; }
        .btn { padding: 14px 28px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; font-size: 15px; transition: 0.3s; text-decoration: none; display: inline-block; }
        .btn-primary { background: #FF6B35; color: white; }
        .btn-primary:hover { background: #E55A25; }
        .btn-secondary { background: #E5E7EB; color: #1B2B4D; }
        .btn-secondary:hover { background: #D1D5DB; }
        
        h2 { font-size: 20px; margin-bottom: 20px; margin-top: 40px; }
        .orders-table { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        table { width: 100%; border-collapse: collapse; }
        th { background: linear-gradient(135deg, #1B2B4D 0%, #2D3E52 100%); color: white; padding: 16px; text-align: left; font-weight: 700; }
        td { padding: 14px 16px; border-bottom: 1px solid #E5E7EB; }
        tr:hover { background: #F9FAFB; }
        .status-badge { padding: 6px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; }
        .status-completed { background: #D1FAE5; color: #065F46; }
        .price { color: #FF6B35; font-weight: 700; }
        .no-data { text-align: center; padding: 60px 20px; color: #999; }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-brand">One Garas - Cashier</div>
        <div class="navbar-actions">
            <div style="text-align: right; font-size: 13px; color: white;">
                <strong>{{ Auth::user()->name }}</strong><br>
                <small>💰 Cashier</small>
            </div>
            <form method="POST" action="/logout" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn">🚪 Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <h1>💳 Cashier Dashboard</h1>
        <p class="welcome-text">Welcome back! Here's your sales summary for today.</p>

        <!-- Stats Grid -->
        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">Today's Sales</div>
                <div class="stat-value">₱{{ number_format($todaySales, 0) }}</div>
                <div class="stat-unit">Total revenue</div>
            </div>
            <div class="stat-card">
                <div class="stat-label">Transactions</div>
                <div class="stat-value">{{ $todayTransactions }}</div>
                <div class="stat-unit">Completed orders</div>
            </div>
        </div>

        <!-- Action Buttons -->
        <div class="button-group">
            <a href="/sales/pos" class="btn btn-primary">💳 Start POS Terminal</a>
            <a href="/sales" class="btn btn-secondary">📋 View All Sales</a>
        </div>

        <!-- Recent Orders -->
        <h2>📦 Recent Orders</h2>
        @if($recentSales->count() > 0)
            <div class="orders-table">
                <table>
                    <thead>
                        <tr>
                            <th>Order ID</th>
                            <th>Date & Time</th>
                            <th>Items</th>
                            <th>Amount</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentSales as $sale)
                            <tr>
                                <td><strong>#{{ $sale->id }}</strong></td>
                                <td>{{ $sale->created_at->format('M d, Y h:i A') }}</td>
                                <td>
                                    @foreach($sale->items as $item)
                                        <div style="font-size: 12px;">
                                            {{ $item->product_name }} (x{{ $item->quantity }})
                                        </div>
                                    @endforeach
                                </td>
                                <td class="price">₱{{ number_format($sale->total, 2) }}</td>
                                <td><span class="status-badge status-completed">✓ Completed</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @else
            <div class="orders-table">
                <div class="no-data">
                    <p>📭 No orders yet today</p>
                    <a href="/sales/pos" class="btn btn-primary" style="margin-top: 15px;">Start a Sale</a>
                </div>
            </div>
        @endif
    </div>
</body>
</html>
