<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Add Product - One Garas</title>
    <style>
        * { margin: 0; padding: 0; box-sizing: border-box; }
        body { font-family: 'Segoe UI'; background: #F9FAFB; color: #1B2B4D; }
        .navbar { background: linear-gradient(135deg, #0F1C2E 0%, #1B2B4D 100%); color: white; padding: 20px 40px; display: flex; justify-content: space-between; }
        .navbar-brand { font-size: 24px; font-weight: 700; }
        .container { max-width: 800px; margin: 0 auto; padding: 40px 20px; }
        h1 { margin-bottom: 30px; color: #1B2B4D; }
        .form-container { background: white; padding: 30px; border-radius: 12px; box-shadow: 0 2px 8px rgba(0,0,0,0.08); }
        .form-group { margin-bottom: 20px; }
        label { display: block; margin-bottom: 8px; font-weight: 600; color: #1B2B4D; }
        input, select, textarea { width: 100%; padding: 12px; border: 1px solid #E5E7EB; border-radius: 8px; font-size: 14px; }
        input:focus, select:focus, textarea:focus { outline: none; border-color: #FF6B35; box-shadow: 0 0 0 3px rgba(255, 107, 53, 0.1); }
        .form-row { display: grid; grid-template-columns: 1fr 1fr; gap: 20px; }
        .btn-group { display: flex; gap: 10px; margin-top: 30px; }
        .btn { padding: 12px 20px; border: none; border-radius: 8px; cursor: pointer; font-weight: 600; }
        .btn-save { background: #FF6B35; color: white; flex: 1; }
        .btn-cancel { background: #E5E7EB; color: #1B2B4D; }
        .btn:hover { opacity: 0.9; }
        .error { color: #EF4444; font-size: 12px; margin-top: 4px; }
        textarea { resize: vertical; min-height: 100px; }
    </style>
</head>
<body>
    <div class="navbar">
        <div class="navbar-brand">One Garas - Add Product</div>
        <div style="text-align: right;">
            <form method="POST" action="/logout" style="display: inline;">
                @csrf
                <button type="submit" class="btn btn-cancel">🚪 Logout</button>
            </form>
        </div>
    </div>

    <div class="container">
        <h1>📦 Add New Product</h1>

        <div class="form-container">
            <form method="POST" action="{{ route('inventory.store') }}">
                @csrf

                <div class="form-row">
                    <div class="form-group">
                        <label for="name">Product Name *</label>
                        <input type="text" id="name" name="name" required value="{{ old('name') }}">
                        @error('name')<div class="error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="sku">SKU (Code) *</label>
                        <input type="text" id="sku" name="sku" required value="{{ old('sku') }}">
                        @error('sku')<div class="error">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="category_id">Category *</label>
                        <select id="category_id" name="category_id" required>
                            <option value="">Select a category</option>
                            @foreach($categories as $cat)
                                <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </select>
                        @error('category_id')<div class="error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="unit">Unit (pcs, set, etc) *</label>
                        <input type="text" id="unit" name="unit" required value="{{ old('unit', 'pcs') }}">
                        @error('unit')<div class="error">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="form-group">
                    <label for="description">Description</label>
                    <textarea id="description" name="description">{{ old('description') }}</textarea>
                    @error('description')<div class="error">{{ $message }}</div>@enderror
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="cost_price">Cost Price (₱) *</label>
                        <input type="number" id="cost_price" name="cost_price" required min="0" step="0.01" value="{{ old('cost_price') }}">
                        @error('cost_price')<div class="error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="selling_price">Selling Price (₱) *</label>
                        <input type="number" id="selling_price" name="selling_price" required min="0" step="0.01" value="{{ old('selling_price') }}">
                        @error('selling_price')<div class="error">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="form-row">
                    <div class="form-group">
                        <label for="stock_quantity">Initial Stock Quantity *</label>
                        <input type="number" id="stock_quantity" name="stock_quantity" required min="0" value="{{ old('stock_quantity', 0) }}">
                        @error('stock_quantity')<div class="error">{{ $message }}</div>@enderror
                    </div>
                    <div class="form-group">
                        <label for="low_stock_threshold">Low Stock Alert At *</label>
                        <input type="number" id="low_stock_threshold" name="low_stock_threshold" required min="1" value="{{ old('low_stock_threshold', 5) }}">
                        @error('low_stock_threshold')<div class="error">{{ $message }}</div>@enderror
                    </div>
                </div>

                <div class="btn-group">
                    <button type="submit" class="btn btn-save">✓ Save Product</button>
                    <a href="{{ route('inventory.index') }}" class="btn btn-cancel" style="text-decoration: none; text-align: center;">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</body>
</html>
