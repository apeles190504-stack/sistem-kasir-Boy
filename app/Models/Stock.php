<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Stock extends Model
{
    use HasFactory;

    protected $table = 'stock';

    protected $fillable = [
        'product_id',
        'stok_bagus',
        'stok_rusak',
    ];

    // Relasi BelongsTo: Catatan stok ini merujuk ke satu produk tertentu
    public function product()
    {
        return $this->belongsTo(Product::class, 'product_id');
    }
}