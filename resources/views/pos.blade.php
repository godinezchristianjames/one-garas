<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>POS - One Garas</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI', sans-serif; background: #0F1C2E; color: #1B2B4D; }
        .navbar { background: linear-gradient(135deg, #0F1C2E 0%, #1B2B4D 100%); color: white; padding: 20px 40px; display: flex; justify-content: space-between; align-items: center; box-shadow: 0 4px 15px rgba(0,0,0,0.2); }
        .navbar-brand { font-size: 28px; font-weight: 800; letter-spacing: -1px; }
        .navbar-time { font-size: 12px; opacity: 0.9; }
        .navbar-actions { display: flex; gap: 20px; align-items: center; }
        .logout-btn { background: #FF6B35; color: white; border: none; padding: 12px 24px; border-radius: 8px; cursor: pointer; font-weight: 700; transition: all 0.3s; }
        .logout-btn:hover { background: #E55A24; transform: translateY(-2px); }
        .container { max-width: 1400px; margin: 0 auto; padding: 25px; }
        h1 { color: white; margin-bottom: 8px; font-size: 32px; }
        .subtitle { color: #AAA; margin-bottom: 25px; font-size: 14px; }
        .pos-grid { display: grid; grid-template-columns: 1fr 420px; gap: 25px; }
        .products { background: white; padding: 30px; border-radius: 16px; box-shadow: 0 8px 32px rgba(0,0,0,0.1); }
        .search-box { margin-bottom: 20px; display: flex; gap: 10px; }
        .search-box input { flex: 1; padding: 12px 16px; border: 2px solid #E5E7EB; border-radius: 8px; font-size: 14px; transition: all 0.3s; }
        .search-box input:focus { outline: none; border-color: #FF6B35; box-shadow: 0 0 0 4px rgba(255, 107, 53, 0.1); }
        .products-list { display: grid; grid-template-columns: repeat(auto-fill, minmax(160px, 1fr)); gap: 15px; max-height: 600px; overflow-y: auto; padding-right: 10px; }
        .product { background: linear-gradient(135deg, #F9FAFB 0%, #FFF8F4 100%); border: 2px solid #E5E7EB; padding: 16px; text-align: center; border-radius: 12px; cursor: pointer; transition: all 0.3s; position: relative; }
        .product:hover { border-color: #FF6B35; box-shadow: 0 8px 24px rgba(255, 107, 53, 0.15); transform: translateY(-4px); }
        .product.out-of-stock { opacity: 0.6; cursor: not-allowed; }
        .product-icon { font-size: 40px; margin-bottom: 10px; }
        .product-name { font-size: 13px; font-weight: 700; margin-bottom: 8px; color: #1B2B4D; }
        .product-stock { font-size: 11px; color: #888; margin-bottom: 8px; }
        .product-price { font-size: 18px; font-weight: 800; color: #FF6B35; }
        .stock-badge { position: absolute; top: 8px; right: 8px; background: #10B981; color: white; padding: 4px 8px; border-radius: 6px; font-size: 10px; font-weight: 700; }
        .stock-badge.low { background: #F59E0B; }
        .stock-badge.out { background: #EF4444; }
        .sidebar { display: flex; flex-direction: column; gap: 20px; }
        .cart-container { background: white; padding: 25px; border-radius: 16px; box-shadow: 0 8px 32px rgba(0,0,0,0.1); }
        .cart-header { font-size: 20px; font-weight: 800; margin-bottom: 20px; color: #1B2B4D; }
        .cart-items { background: #F9FAFB; border-radius: 12px; padding: 15px; margin-bottom: 20px; max-height: 350px; overflow-y: auto; }
        .cart-item { background: white; padding: 14px; border-radius: 10px; margin-bottom: 10px; border-left: 4px solid #FF6B35; display: flex; justify-content: space-between; align-items: center; gap: 10px; }
        .cart-item-info { flex: 1; font-size: 13px; }
        .cart-item-name { font-weight: 700; color: #1B2B4D; }
        .cart-item-qty { color: #888; font-size: 12px; }
        .cart-item-price { font-weight: 700; color: #FF6B35; font-size: 14px; min-width: 80px; text-align: right; }
        .btn-remove { background: #EF4444; color: white; border: none; padding: 6px 10px; border-radius: 6px; cursor: pointer; font-size: 11px; font-weight: 700; transition: all 0.2s; }
        .btn-remove:hover { background: #DC2626; }
        .empty-cart { text-align: center; color: #888; padding: 30px 20px; font-size: 14px; }
        .cart-summary { background: linear-gradient(135deg, #FFF8F4 0%, #FFE8D6 100%); border: 2px solid #FF6B35; padding: 20px; border-radius: 12px; }
        .summary-row { display: flex; justify-content: space-between; margin-bottom: 12px; font-size: 14px; }
        .summary-row span:first-child { color: #666; }
        .summary-row span:last-child { font-weight: 700; color: #1B2B4D; }
        .summary-total { border-top: 2px solid #FF6B35; padding-top: 14px; margin-top: 14px; font-size: 20px; color: #FF6B35; font-weight: 800; }
        .btn-group { display: flex; flex-direction: column; gap: 12px; }
        .checkout-btn { width: 100%; background: linear-gradient(135deg, #FF6B35 0%, #FF8C42 100%); color: white; border: none; padding: 14px; border-radius: 10px; font-weight: 800; cursor: pointer; transition: all 0.3s; font-size: 15px; box-shadow: 0 4px 15px rgba(255, 107, 53, 0.3); }
        .checkout-btn:hover:not(:disabled) { transform: translateY(-2px); box-shadow: 0 6px 25px rgba(255, 107, 53, 0.4); }
        .checkout-btn:disabled { opacity: 0.5; cursor: not-allowed; }
        .clear-btn { width: 100%; background: #E5E7EB; color: #1B2B4D; border: none; padding: 12px; border-radius: 10px; cursor: pointer; font-weight: 700; transition: all 0.2s; }
        .clear-btn:hover { background: #D1D5DB; }
        .modal { display: none; position: fixed; top: 0; left: 0; width: 100%; height: 100%; background: rgba(0, 0, 0, 0.7); z-index: 1000; align-items: center; justify-content: center; }
        .modal.show { display: flex; }
        .modal-content { background: white; padding: 40px; border-radius: 16px; max-width: 400px; width: 90%; box-shadow: 0 20px 60px rgba(0, 0, 0, 0.3); }
        .modal-header { font-size: 24px; font-weight: 800; margin-bottom: 25px; color: #1B2B4D; text-align: center; }
        .form-group { margin-bottom: 20px; }
        .form-group label { display: block; font-weight: 700; margin-bottom: 8px; color: #1B2B4D; }
        .form-group input, .form-group select { width: 100%; padding: 12px; border: 2px solid #E5E7EB; border-radius: 8px; font-size: 14px; }
        .form-group input:focus, .form-group select:focus { outline: none; border-color: #FF6B35; box-shadow: 0 0 0 4px rgba(255, 107, 53, 0.1); }
        .form-group select { cursor: pointer; }
        .modal-buttons { display: flex; gap: 12px; margin-top: 25px; }
        .modal-buttons button { flex: 1; padding: 12px; border: none; border-radius: 8px; cursor: pointer; font-weight: 700; transition: all 0.2s; }
        .btn-pay { background: #FF6B35; color: white; }
        .btn-pay:hover { background: #E55A24; }
        .btn-cancel { background: #E5E7EB; color: #1B2B4D; }
        .btn-cancel:hover { background: #D1D5DB; }
        .success-message { text-align: center; color: #10B981; font-weight: 700; margin-bottom: 15px; }
        .loading { display: none; text-align: center; }
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #F9FAFB; border-radius: 4px; }
        ::-webkit-scrollbar-thumb { background: #E5E7EB; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #D1D5DB; }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-brand">One Garas POS</div>
        <div class="navbar-time" id="currentTime"></div>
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
        <h1>💳 Point of Sale Terminal</h1>
        <p class="subtitle">Select products and checkout</p>

        <div class="pos-grid">
            <!-- Products Section -->
            <div class="products">
                <div class="search-box">
                    <input type="text" id="searchInput" placeholder="🔍 Search products..." onkeyup="filterProducts()">
                </div>
                
                <!-- Category Filter -->
                <div style="margin-bottom: 20px; display: flex; gap: 10px; flex-wrap: wrap;" id="categoryFilter">
                    <button class="category-tab active" onclick="filterByCategory(null)" style="padding: 8px 14px; border: 2px solid #E5E7EB; background: white; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 12px; transition: all 0.2s;">
                        All
                    </button>
                </div>
                
                <div class="products-list" id="productsList">
                    <!-- Products will load here -->
                </div>
            </div>

            <!-- Cart & Checkout Section -->
            <div class="sidebar">
                <div class="cart-container">
                    <div class="cart-header">🛒 Cart</div>
                    
                    <div class="cart-items" id="cartItems">
                        <div class="empty-cart">Cart is empty</div>
                    </div>

                    <div id="cartSummary" style="display: none;">
                        <div class="cart-summary">
                            <div class="summary-row"><span>Subtotal:</span><span id="subtotal">₱0</span></div>
                            <div class="summary-row"><span>Discount:</span><span id="discount">₱0</span></div>
                            <div class="summary-row summary-total"><span>Total:</span><span id="total">₱0</span></div>
                        </div>
                    </div>

                    <div class="btn-group">
                        <button class="checkout-btn" onclick="openCheckoutModal()" id="checkoutBtn" disabled>✓ Proceed to Checkout</button>
                        <button class="clear-btn" onclick="clearCart()">Clear Cart</button>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Checkout Modal -->
    <div class="modal" id="checkoutModal">
        <div class="modal-content">
            <div class="modal-header">💳 Payment Details</div>
            <div class="success-message" id="successMessage" style="display: none;"></div>
            <div class="loading" id="loading"><p>Processing...</p></div>
            
            <div id="paymentForm">
                <div class="form-group">
                    <label>Payment Method</label>
                    <select id="paymentMethod" required>
                        <option value="">Select method</option>
                        <option value="cash">💵 Cash</option>
                        <option value="card">💳 Card</option>
                        <option value="check">✓ Check</option>
                        <option value="transfer">🏦 Bank Transfer</option>
                    </select>
                </div>

                <div class="form-group">
                    <label>Amount Tendered (₱)</label>
                    <input type="number" id="amountTendered" min="0" step="0.01" placeholder="Enter amount paid" required>
                </div>

                <div class="form-group">
                    <label id="changeLabel" style="display: none;">Change (₱)</label>
                    <input type="text" id="changeAmount" readonly style="display: none; background: #F9FAFB; cursor: not-allowed;">
                </div>

                <div class="modal-buttons">
                    <button type="button" class="btn-pay" onclick="processCheckout()">✓ Complete Sale</button>
                    <button type="button" class="btn-cancel" onclick="closeCheckoutModal()">Cancel</button>
                </div>
            </div>
        </div>
    </div>

    <script>
        let cart = [];
        let products = [];
        let allProducts = [];
        let currentCategory = null;
        const token = document.querySelector('meta[name="csrf-token"]')?.getAttribute('content') || '{{ csrf_token() }}';

        // Load products on page load
        document.addEventListener('DOMContentLoaded', loadProducts);

        // Update time
        function updateTime() {
            const now = new Date();
            document.getElementById('currentTime').textContent = now.toLocaleTimeString('en-US', { hour: '2-digit', minute: '2-digit' });
        }
        updateTime();
        setInterval(updateTime, 1000);

        function loadProducts() {
            fetch('/api/products')
                .then(response => response.json())
                .then(data => {
                    allProducts = data;
                    products = data;
                    buildCategoryFilter();
                    displayProducts(products);
                })
                .catch(err => console.error('Error loading products:', err));
        }

        function buildCategoryFilter() {
            const categories = {};
            allProducts.forEach(p => {
                if (p.category?.name) {
                    if (!categories[p.category.name]) categories[p.category.name] = 0;
                    categories[p.category.name]++;
                }
            });

            let html = `<button class="category-tab active" onclick="filterByCategory(null)" style="padding: 8px 14px; border: 2px solid #E5E7EB; background: white; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 12px; transition: all 0.2s;">All</button>`;
            
            Object.entries(categories).forEach(([cat, count]) => {
                html += `<button class="category-tab" onclick="filterByCategory('${cat}')" style="padding: 8px 14px; border: 2px solid #E5E7EB; background: white; border-radius: 6px; cursor: pointer; font-weight: 600; font-size: 12px; transition: all 0.2s;">${cat} (${count})</button>`;
            });

            document.getElementById('categoryFilter').innerHTML = html;
        }

        function filterByCategory(category) {
            currentCategory = category;
            
            document.querySelectorAll('#categoryFilter .category-tab').forEach(btn => {
                btn.style.background = 'white';
                btn.style.borderColor = '#E5E7EB';
                btn.style.color = '#1B2B4D';
            });
            event.target.style.background = '#FF6B35';
            event.target.style.borderColor = '#FF6B35';
            event.target.style.color = 'white';

            if (category === null) {
                products = allProducts;
            } else {
                products = allProducts.filter(p => p.category?.name === category);
            }
            
            filterProducts();
        }

        function displayProducts(items) {
            const container = document.getElementById('productsList');
            if (items.length === 0) {
                container.innerHTML = '<p style="text-align: center; color: #888; grid-column: 1/-1;">No products found</p>';
                return;
            }

            container.innerHTML = items.map(p => {
                const outOfStock = p.stock_quantity <= 0;
                const lowStock = p.stock_quantity <= p.low_stock_threshold && p.stock_quantity > 0;
                let badge = '';
                if (outOfStock) badge = '<div class="stock-badge out">OUT</div>';
                else if (lowStock) badge = '<div class="stock-badge low">LOW</div>';

                return `<div class="product ${outOfStock ? 'out-of-stock' : ''}" onclick="${outOfStock ? '' : `addToCart(${p.id}, '${p.name}', ${p.selling_price})`}" data-category="${p.category?.name || 'Other'}">
                    ${badge}
                    <div class="product-icon">📦</div>
                    <div class="product-name">${p.name}</div>
                    <div class="product-stock">${p.stock_quantity} ${p.unit || 'pcs'}</div>
                    <div class="product-price">₱${p.selling_price.toFixed(2)}</div>
                </div>`;
            }).join('');
        }

        function filterProducts() {
            const search = document.getElementById('searchInput').value.toLowerCase();
            let filtered = products.filter(p => p.name.toLowerCase().includes(search) || p.sku.toLowerCase().includes(search));
            
            if (currentCategory !== null) {
                filtered = filtered.filter(p => p.category?.name === currentCategory);
            }
            
            displayProducts(filtered);
        }

        function addToCart(id, name, price) {
            const product = products.find(p => p.id === id);
            if (!product || product.stock_quantity <= 0) return;

            const existing = cart.find(item => item.product_id === id);
            if (existing && existing.quantity < product.stock_quantity) {
                existing.quantity++;
            } else if (!existing) {
                cart.push({ product_id: id, name, price, quantity: 1, stock: product.stock_quantity });
            } else {
                alert(`Only ${product.stock_quantity} available!`);
            }
            updateCart();
        }

        function removeFromCart(productId) {
            cart = cart.filter(item => item.product_id !== productId);
            updateCart();
        }

        function updateQuantity(productId, change) {
            const item = cart.find(i => i.product_id === productId);
            if (item) {
                item.quantity += change;
                if (item.quantity <= 0) removeFromCart(productId);
                else updateCart();
            }
        }

        function updateCart() {
            const cartItemsEl = document.getElementById('cartItems');
            if (cart.length === 0) {
                cartItemsEl.innerHTML = '<div class="empty-cart">Cart is empty</div>';
                document.getElementById('cartSummary').style.display = 'none';
                document.getElementById('checkoutBtn').disabled = true;
                return;
            }

            let total = 0;
            cartItemsEl.innerHTML = cart.map(item => {
                const itemTotal = item.price * item.quantity;
                total += itemTotal;
                return `<div class="cart-item">
                    <div class="cart-item-info">
                        <div class="cart-item-name">${item.name}</div>
                        <div class="cart-item-qty">${item.quantity}x @ ₱${item.price}</div>
                    </div>
                    <div style="display: flex; gap: 5px; align-items: center;">
                        <div class="cart-item-price">₱${itemTotal.toFixed(2)}</div>
                        <button class="btn-remove" onclick="removeFromCart(${item.product_id})">✕</button>
                    </div>
                </div>`;
            }).join('');

            document.getElementById('subtotal').textContent = '₱' + total.toLocaleString('en-US', { minimumFractionDigits: 2 });
            document.getElementById('discount').textContent = '₱0.00';
            document.getElementById('total').textContent = '₱' + total.toLocaleString('en-US', { minimumFractionDigits: 2 });
            document.getElementById('cartSummary').style.display = 'block';
            document.getElementById('checkoutBtn').disabled = false;
        }

        function clearCart() {
            if (confirm('Clear the entire cart?')) {
                cart = [];
                updateCart();
            }
        }

        function openCheckoutModal() {
            document.getElementById('checkoutModal').classList.add('show');
            document.getElementById('paymentMethod').value = '';
            document.getElementById('amountTendered').value = '';
            document.getElementById('changeAmount').style.display = 'none';
            document.getElementById('changeLabel').style.display = 'none';
        }

        function closeCheckoutModal() {
            document.getElementById('checkoutModal').classList.remove('show');
            document.getElementById('paymentForm').style.display = 'block';
            document.getElementById('loading').style.display = 'none';
            document.getElementById('successMessage').style.display = 'none';
        }

        document.getElementById('amountTendered')?.addEventListener('input', function() {
            const total = parseFloat(document.getElementById('total').textContent.replace('₱', '').replace(/,/g, ''));
            const amount = parseFloat(this.value) || 0;
            if (amount >= total) {
                const change = amount - total;
                document.getElementById('changeAmount').value = '₱' + change.toLocaleString('en-US', { minimumFractionDigits: 2 });
                document.getElementById('changeAmount').style.display = 'block';
                document.getElementById('changeLabel').style.display = 'block';
            } else {
                document.getElementById('changeAmount').style.display = 'none';
                document.getElementById('changeLabel').style.display = 'none';
            }
        });

        function processCheckout() {
            const paymentMethod = document.getElementById('paymentMethod').value;
            const amountTendered = parseFloat(document.getElementById('amountTendered').value);
            const total = parseFloat(document.getElementById('total').textContent.replace('₱', '').replace(/,/g, ''));

            if (!paymentMethod) {
                alert('Please select a payment method');
                return;
            }
            if (!amountTendered || amountTendered < total) {
                alert('Insufficient payment amount');
                return;
            }

            document.getElementById('paymentForm').style.display = 'none';
            document.getElementById('loading').style.display = 'block';

            const items = cart.map(item => ({
                product_id: item.product_id,
                quantity: item.quantity
            }));

            fetch('/sales/checkout', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': token
                },
                body: JSON.stringify({
                    items: items,
                    discount: 0,
                    payment_method: paymentMethod,
                    amount_tendered: amountTendered
                })
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    document.getElementById('loading').style.display = 'none';
                    document.getElementById('successMessage').style.display = 'block';
                    document.getElementById('successMessage').innerHTML = `✓ Sale Complete!<br>Invoice: ${data.invoice}`;
                    setTimeout(() => {
                        cart = [];
                        updateCart();
                        closeCheckoutModal();
                    }, 1500);
                } else {
                    alert('Error: ' + (data.error || 'Unknown error'));
                    document.getElementById('paymentForm').style.display = 'block';
                    document.getElementById('loading').style.display = 'none';
                }
            })
            .catch(err => {
                alert('Error processing checkout: ' + err.message);
                document.getElementById('paymentForm').style.display = 'block';
                document.getElementById('loading').style.display = 'none';
            });
        }
    </script>
</body>
</html>
