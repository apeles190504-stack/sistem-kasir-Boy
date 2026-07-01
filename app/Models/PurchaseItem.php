<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class PurchaseItem extends Model
{
    use HasFactory;

    protected $table = 'purchase_items';

    protected $fillable = [
        'purchase_id',
        'product_id',
        'jumlah',
        'harga_satuan',
        'total_harga',
    ];

    // Relasi BelongsTo: Detail item ini merujuk ke satu nota pembelian utama
    public function purchase()
    {
        return $this->belongsTo(Purchase::class, 'purchase_id');
    }

    // Relasi BelongsTo: Detail item ini merujuk ke produk apa yang dibeli
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}