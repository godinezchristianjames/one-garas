<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Sales - One Garas</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI'; background: #F9FAFB; color: #1B2B4D; }
        .navbar { background: linear-gradient(135deg, #0F1C2E 0%, #1B2B4D 100%); color: white; padding: 20px 40px; display: flex; justify-content: space-between; }
        .navbar-brand { font-size: 24px; font-weight: 700; }
        .container { max-width: 1200px; margin: 0 auto; padding: 40px 20px; }
        h1 { margin-bottom: 20px; }
        .navbar-actions { display: flex; gap: 15px; align-items: center; }
        .logout-btn { background: #FF6B35; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; }
        .sales-table { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        table { width: 100%; border-collapse: collapse; }
        th { background: #1B2B4D; color: white; padding: 15px; text-align: left; font-weight: 600; }
        td { padding: 12px 15px; border-bottom: 1px solid #E5E7EB; }
        tr:hover { background: #F9FAFB; }
        .badge { display: inline-block; padding: 4px 12px; border-radius: 20px; font-size: 12px; font-weight: 600; }
        .badge-completed { background: #D1FAE5; color: #065F46; }
        .price { color: #FF6B35; font-weight: 700; }
        .no-sales { text-align: center; padding: 40px; color: #888; }
        .btn { padding: 10px 15px; border: none; border-radius: 6px; cursor: pointer; font-size: 12px; font-weight: 600; }
        .btn-pos { background: #FF6B35; color: white; }
        .btn-pos:hover { background: #E55A24; }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-brand">One Garas - Sales</div>
        <div class="navbar-actions">
            <div style="text-align: right; font-size: 13px;">
                <strong>{{ Auth::user()->name }}</strong>
            </div>
            <form method="POST" action="/logout" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn">🚪 Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <h1>📊 Sales History</h1>
        
        <div style="margin-bottom: 20px;">
            <a href="/sales/pos" class="btn btn-pos">+ New Sale</a>
        </div>

        <div class="sales-table">
            @if($sales->count() > 0)
                <table>
                    <thead>
                        <tr>
                            <th>Invoice</th>
                            <th>Date</th>
                            <th>Cashier</th>
                            <th>Items</th>
                            <th>Total</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($sales as $sale)
                            <tr>
                                <td><strong>{{ $sale->invoice_number }}</strong></td>
                                <td>{{ $sale->created_at->format('M d, Y H:i') }}</td>
                                <td>{{ $sale->user->name ?? 'N/A' }}</td>
                                <td>{{ $sale->items->count() }} items</td>
                                <td class="price">₱{{ number_format($sale->total, 2) }}</td>
                                <td><span class="badge badge-completed">Completed</span></td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
                <div style="padding: 15px; text-align: center;">
                    {{ $sales->links() }}
                </div>
            @else
                <div class="no-sales">
                    <p>📭 No sales yet</p>
                    <p style="font-size: 12px;">Start by going to <strong>Sales & POS</strong></p>
                </div>
            @endif
        </div>
    </div>
</body>
</html>
