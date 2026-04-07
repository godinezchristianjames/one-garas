<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Inventory Management - One Garas</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI'; background: #F9FAFB; color: #1B2B4D; }
        .navbar { background: linear-gradient(135deg, #0F1C2E 0%, #1B2B4D 100%); color: white; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; }
        .navbar-brand { font-size: 24px; font-weight: 700; }
        .container { max-width: 1400px; margin: 0 auto; padding: 40px 20px; }
        h1 { margin-bottom: 10px; font-size: 28px; font-weight: 700; }
        .page-header { margin-bottom: 30px; }
        .page-subheader { color: #6B7280; font-size: 14px; margin-bottom: 20px; }
        .navbar-actions { display: flex; gap: 15px; }
        .logout-btn { background: #FF6B35; color: white; border: none; padding: 10px 20px; border-radius: 8px; cursor: pointer; transition: 0.3s; }
        .logout-btn:hover { background: #E55A2B; }
        .header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 30px; }
        .btn { background: #FF6B35; color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-weight: 600; transition: 0.3s; }
        .btn:hover { background: #E55A2B; }

        /* Search Bar */
        .search-box { margin-bottom: 25px; display: flex; gap: 10px; align-items: center; }
        .search-box input { padding: 12px 16px; border: 2px solid #E5E7EB; border-radius: 8px; width: 100%; max-width: 400px; font-size: 14px; transition: 0.3s; }
        .search-box input:focus { outline: none; border-color: #FF6B35; box-shadow: 0 0 0 3px rgba(255, 107, 53, 0.1); }

        /* Category Tabs */
        .category-tabs { display: flex; gap: 10px; margin-bottom: 25px; flex-wrap: wrap; }
        .category-tab { 
            padding: 10px 18px; 
            border: 2px solid #DDD; 
            background: white;
            border-radius: 8px; 
            cursor: pointer; 
            font-weight: 600;
            font-size: 14px;
            transition: all 0.3s;
            position: relative;
        }
        .category-tab:hover { border-color: #FF6B35; background: #FFF5F0; }
        .category-tab.active { 
            background: #FF6B35; 
            color: white; 
            border-color: #FF6B35; 
        }
        .category-count { font-size: 12px; opacity: 0.8; }

        .table-container { background: white; border-radius: 12px; overflow: hidden; box-shadow: 0 2px 12px rgba(0,0,0,0.08); }
        table { width: 100%; border-collapse: collapse; }
        th { background: linear-gradient(135deg, #1B2B4D 0%, #2D3E52 100%); color: white; padding: 16px 15px; text-align: left; font-weight: 700; font-size: 14px; }
        td { padding: 14px 15px; border-bottom: 1px solid #E5E7EB; }
        tr:hover { background: #F0F9FF; }
        .stock-badge { padding: 6px 12px; border-radius: 20px; font-size: 11px; font-weight: 700; }
        .stock-good { background: #D1FAE5; color: #065F46; }
        .stock-low { background: #FEF3C7; color: #92400E; }
        .stock-out { background: #FEE2E2; color: #991B1B; }
        .price { color: #FF6B35; font-weight: 700; font-size: 15px; }
        .actions { display: flex; gap: 8px; }
        .btn-small { padding: 7px 14px; font-size: 12px; border: none; border-radius: 6px; cursor: pointer; transition: 0.3s; }
        .btn-delete { background: #EF4444; color: white; }
        .btn-edit:hover { background: #2563EB; }
        .btn-delete:hover { background: #DC2626; }
        .no-products { text-align: center; padding: 60px 20px; color: #999; }
        .category-count { font-size: 12px; color: #666; margin-left: 5px; }
        .search-box { margin-bottom: 20px; }
        .search-box input { 
            width: 100%; 
            padding: 12px 15px; 
            border: 1px solid #DDD; 
            border-radius: 8px; 
            font-size: 14px;
        }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-brand">One Garas - Inventory</div>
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
        <div class="header">
            <h1>📦 Inventory Management</h1>
            <a href="/inventory/create" class="btn">➕ Add Product</a>
        </div>

        <!-- Search Box -->
        <div class="search-box">
            <input type="text" id="searchInput" placeholder="🔍 Search products by name or SKU..." onkeyup="filterProducts()">
        </div>

        <!-- Category Tabs -->
        <div class="category-tabs">
            <button class="category-tab active" onclick="filterByCategory(null)">
                📦 All Items <span class="category-count">({{ $products->count() }})</span>
            </button>
            @php
                $categories = \App\Models\Category::withCount('products')->get();
            @endphp
            @foreach ($categories as $category)
                @if ($category->products_count > 0)
                    <button class="category-tab" onclick="filterByCategory({{ $category->id }})">
                        {{ $category->name }} <span class="category-count">({{ $category->products_count }})</span>
                    </button>
                @endif
            @endforeach
        </div>

        <!-- Products Table -->
        <div class="table-container">
            @if($products->count() > 0)
                <table id="productsTable">
                    <thead>
                        <tr>
                            <th>Product Name</th>
                            <th>SKU</th>
                            <th>Category</th>
                            <th>Price</th>
                            <th>Stock</th>
                            <th>Status</th>
                            <th>Actions</th>
                        </tr>
                    </thead>
                    <tbody id="tableBody">
                        @foreach($products as $product)
                            <tr class="product-row" data-category="{{ $product->category_id }}" data-name="{{ strtolower($product->name) }}">
                                <td><strong>{{ $product->name }}</strong></td>
                                <td><code>{{ $product->sku }}</code></td>
                                <td>
                                    <span style="background: #E0E7FF; color: #3B3B99; padding: 4px 8px; border-radius: 4px; font-size: 12px;">
                                        {{ $product->category->name ?? 'N/A' }}
                                    </span>
                                </td>
                                <td class="price">₱{{ number_format($product->selling_price, 0) }}</td>
                                <td><strong>{{ $product->stock_quantity }}</strong> pcs</td>
                                <td>
                                    @if($product->stock_quantity == 0)
                                        <span class="stock-badge stock-out">🔴 Out of Stock</span>
                                    @elseif($product->stock_quantity <= $product->low_stock_threshold)
                                        <span class="stock-badge stock-low">🟡 Low Stock</span>
                                    @else
                                        <span class="stock-badge stock-good">🟢 In Stock</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="actions">
                                        <a href="/inventory/{{ $product->id }}/edit" class="btn-small btn-edit">✏️ Edit</a>
                                        <form action="/inventory/{{ $product->id }}" method="POST" style="display: inline;">
                                            @csrf @method('DELETE')
                                            <button class="btn-small btn-delete" onclick="return confirm('Delete this product?')">🗑️ Delete</button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <div class="no-products">
                    <p>📭 No products found</p>
                    <a href="/inventory/create" class="btn" style="display: inline-block; margin-top: 15px;">➕ Add First Product</a>
                </div>
            @endif
        </div>
    </div>

    <script>
        let currentCategory = null;

        function filterByCategory(categoryId) {
            currentCategory = categoryId;
            
            document.querySelectorAll('.category-tab').forEach(btn => btn.classList.remove('active'));
            if (categoryId === null) {
                document.querySelectorAll('.category-tab')[0].classList.add('active');
            } else {
                event.target.classList.add('active');
            }

            document.querySelectorAll('.product-row').forEach(row => {
                if (categoryId === null) {
                    row.style.display = '';
                } else {
                    row.style.display = row.dataset.category == categoryId ? '' : 'none';
                }
            });

            filterProducts();
        }

        function filterProducts() {
            const searchText = document.getElementById('searchInput').value.toLowerCase();
            
            document.querySelectorAll('.product-row').forEach(row => {
                const name = row.dataset.name;
                const matchesSearch = name.includes(searchText);
                const matchesCategory = currentCategory === null || row.dataset.category == currentCategory;
                
                row.style.display = (matchesSearch && matchesCategory) ? '' : 'none';
            });
        }
    </script>
</body>
</html>
