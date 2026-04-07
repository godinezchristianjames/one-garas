<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model {
    protected $fillable = ['invoice_number','user_id','subtotal','discount','total','amount_tendered','change_amount','payment_method','notes'];
    protected $casts    = ['subtotal'=>'float','discount'=>'float','total'=>'float','amount_tendered'=>'float','change_amount'=>'float'];

    public function user()      { return $this->belongsTo(User::class); }
    public function items()     { return $this->hasMany(SaleItem::class); }

    public static function generateInvoice(): string {
        $date   = now()->format('Ymd');
        $count  = static::whereDate('created_at', today())->count() + 1;
        return 'OG-' . $date . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);
    }
}
