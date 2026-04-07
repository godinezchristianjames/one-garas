<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Product extends Model {
    protected $fillable = ['name','sku','category_id','description','unit','cost_price','selling_price','stock_quantity','low_stock_threshold','is_active'];
    protected $casts = ['is_active' => 'boolean', 'cost_price' => 'float', 'selling_price' => 'float'];

    public function category()        { return $this->belongsTo(Category::class); }
    public function saleItems()       { return $this->hasMany(SaleItem::class); }
    public function stockMovements()  { return $this->hasMany(StockMovement::class); }

    public function isLowStock(): bool { return $this->stock_quantity <= $this->low_stock_threshold; }
    public function isOutOfStock(): bool { return $this->stock_quantity <= 0; }
    public function getMarginAttribute(): float {
        if ($this->cost_price <= 0) return 0;
        return round((($this->selling_price - $this->cost_price) / $this->cost_price) * 100, 1);
    }
}
