<?php
namespace App\Models;
use Illuminate\Database\Eloquent\Model;

class Transaction extends Model
{
    protected $fillable = [
        'receipt_number','user_id','customer_name','subtotal',
        'discount','total','amount_tendered','change_given',
        'payment_method','status','notes'
    ];

    public function user()  { return $this->belongsTo(User::class); }
    public function items() { return $this->hasMany(TransactionItem::class); }

    public static function generateReceiptNumber(): string
    {
        $prefix = 'OG-' . date('Ymd') . '-';
        $last   = self::where('receipt_number', 'like', $prefix . '%')
                      ->orderBy('id', 'desc')->first();
        $seq    = $last ? (int) substr($last->receipt_number, -4) + 1 : 1;
        return $prefix . str_pad($seq, 4, '0', STR_PAD_LEFT);
    }
}
