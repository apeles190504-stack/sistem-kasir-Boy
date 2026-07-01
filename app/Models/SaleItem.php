<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SaleItem extends Model
{
    use HasFactory;

    protected $table = 'sale_items';

    protected $fillable = [
        'sale_id',
        'product_id',
        'jumlah',
        'harga_satuan',
        'total_harga',
    ];

    // Relasi BelongsTo: Item detail kasir ini merujuk ke nota penjualan utamanya
    public function sale()
    {
        return $this->belongsTo(Sale::class, 'sale_id');
    }

    // Relasi BelongsTo: Item detail kasir ini merujuk ke produk apa yang terjual
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}