<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard - One Garas Motorshop</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        
        body { 
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            background: #F9FAFB;
            color: #1B2B4D;
        }
        
        .navbar {
            background: linear-gradient(135deg, #0F1C2E 0%, #1B2B4D 100%);
            color: white;
            padding: 20px 40px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            box-shadow: 0 4px 12px rgba(0, 0, 0, 0.15);
        }
        
        .navbar-brand {
            display: flex;
            align-items: center;
            gap: 15px;
            font-size: 24px;
            font-weight: 700;
        }
        
        .navbar-brand .icon {
            font-size: 32px;
        }
        
        .navbar-actions {
            display: flex;
            gap: 15px;
            align-items: center;
        }
        
        .user-info {
            text-align: right;
            font-size: 13px;
            opacity: 0.9;
        }
        
        .logout-btn {
            background: #FF6B35;
            color: white;
            border: none;
            padding: 10px 20px;
            border-radius: 8px;
            cursor: pointer;
            font-weight: 600;
            font-size: 13px;
            transition: all 0.3s ease;
        }
        
        .logout-btn:hover {
            background: #E55A25;
            transform: translateY(-2px);
        }
        
        .container {
            max-width: 1400px;
            margin: 0 auto;
            padding: 40px 20px;
        }
        
        .welcome-section {
            margin-bottom: 40px;
        }
        
        .welcome-section h1 {
            font-size: 32px;
            color: #1B2B4D;
            margin-bottom: 5px;
        }
        
        .welcome-section p {
            color: #888;
            font-size: 14px;
        }
        
        .stats-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }
        
        .stat-card {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            border-left: 5px solid #FF6B35;
            transition: all 0.3s ease;
        }
        
        .stat-card:hover {
            box-shadow: 0 8px 20px rgba(0, 0, 0, 0.12);
            transform: translateY(-4px);
        }
        
        .stat-card.secondary {
            border-left-color: #1B2B4D;
        }
        
        .stat-card.success {
            border-left-color: #10B981;
        }
        
        .stat-card.warning {
            border-left-color: #F59E0B;
        }
        
        .stat-label {
            color: #888;
            font-size: 13px;
            text-transform: uppercase;
            letter-spacing: 0.5px;
            margin-bottom: 10px;
            font-weight: 600;
        }
        
        .stat-value {
            font-size: 36px;
            font-weight: 700;
            color: #FF6B35;
        }
        
        .stat-card.secondary .stat-value {
            color: #1B2B4D;
        }
        
        .stat-card.success .stat-value {
            color: #10B981;
        }
        
        .stat-card.warning .stat-value {
            color: #F59E0B;
        }
        
        .modules-grid {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
            gap: 20px;
        }
        
        .module-card {
            background: white;
            padding: 30px;
            border-radius: 12px;
            box-shadow: 0 2px 8px rgba(0, 0, 0, 0.08);
            text-align: center;
            transition: all 0.3s ease;
            border-top: 4px solid transparent;
        }
        
        .module-card:hover {
            box-shadow: 0 12px 25px rgba(0, 0, 0, 0.12);
            transform: translateY(-6px);
            border-top-color: #FF6B35;
        }
        
        .module-icon {
            font-size: 48px;
            margin-bottom: 15px;
        }
        
        .module-title {
            font-size: 18px;
            font-weight: 700;
            color: #1B2B4D;
            margin-bottom: 10px;
        }
        
        .module-description {
            font-size: 13px;
            color: #888;
            margin-bottom: 20px;
            line-height: 1.5;
        }
        
        .module-btn {
            background: linear-gradient(135deg, #FF6B35 0%, #FF8C42 100%);
            color: white;
            border: none;
            padding: 12px 24px;
            border-radius: 8px;
            font-weight: 600;
            font-size: 13px;
            cursor: pointer;
            transition: all 0.3s ease;
            text-decoration: none;
            display: inline-block;
        }
        
        .module-btn:hover {
            transform: translateY(-2px);
            box-shadow: 0 8px 20px rgba(255, 107, 53, 0.3);
        }
        
        .footer {
            text-align: center;
            padding: 30px;
            color: #888;
            font-size: 13px;
            margin-top: 40px;
        }
        
        .footer strong {
            color: #FF6B35;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-brand">
            <span>One Garas</span>
        </div>
        <div class="navbar-actions">
            <div class="user-info">
                Welcome,<br><strong>{{ Auth::user()->name }}</strong>
            </div>
            <form method="POST" action="/logout" style="display: inline;">
                @csrf
                <button type="submit" class="logout-btn">🚪 Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <div class="welcome-section">
            <h1>Dashboard</h1>
            <p>Welcome to One Garas Motorshop Management System</p>
        </div>

        <div class="stats-grid">
            <div class="stat-card">
                <div class="stat-label">💰 Today's Sales</div>
                <div class="stat-value">₱{{ number_format($todaySales, 2) }}</div>
            </div>
            <div class="stat-card secondary">
                <div class="stat-label">📦 Total Products</div>
                <div class="stat-value">{{ $totalProducts }}</div>
            </div>
            <div class="stat-card warning">
                <div class="stat-label">⚠️ Low Stock Items</div>
                <div class="stat-value">{{ count($lowStockItems) }}</div>
            </div>
            <div class="stat-card success">
                <div class="stat-label">📊 Month Sales</div>
                <div class="stat-value">₱{{ number_format($monthSales, 2) }}</div>
            </div>
        </div>

        <h2 style="margin: 40px 0 25px; font-size: 22px; color: #1B2B4D;">
            @if(Auth::user()->isAdmin())
                Admin Dashboard - Full System Access
            @else
                POS Terminal - Sales Only
            @endif
        </h2>
        
        <div class="modules-grid">
            {{-- Sales & POS - Available to all --}}
            <div class="module-card">
                <div class="module-icon">💳</div>
                <div class="module-title">Sales & POS</div>
                <div class="module-description">Process sales transactions and manage point of sale operations</div>
                <a href="/sales/pos" class="module-btn">Go to POS →</a>
            </div>

            {{-- Admin-only modules --}}
            @if(Auth::user()->isAdmin())
                <div class="module-card">
                    <div class="module-icon">📦</div>
                    <div class="module-title">Inventory Management</div>
                    <div class="module-description">Manage products, categories, and track stock levels in real-time</div>
                    <a href="/inventory" class="module-btn">Access Inventory →</a>
                </div>
                
                <div class="module-card">
                    <div class="module-icon">📊</div>
                    <div class="module-title">Reports & Analytics</div>
                    <div class="module-description">View detailed sales reports and business analytics</div>
                    <a href="/reports" class="module-btn">View Reports →</a>
                </div>
            @endif
        </div>

        <div class="footer">
            <strong>One Garas Motorshop</strong><br>
            Purok Ipil-ipil, Brgy. Estaca Compostela, Cebu<br>
            📞 0906 525 7278 | KUSOG MO PAHINAY
        </div>
    </div>
</body>
</html>
