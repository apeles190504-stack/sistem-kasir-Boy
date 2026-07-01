<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Product extends Model
{
    use HasFactory;

    protected $table = 'products';

    protected $fillable = [
        'distributor_id',
        'kode_barang',
        'nama_barang',
        'gambar', 
        'harga_beli',
        'harga_jual',
        'profit_margin',
    ];

    // Relasi BelongsTo: Produk ini dimiliki oleh/berasal dari suatu distributor
    public function distributor()
    {
        return $this->belongsTo(Distributor::class, 'distributor_id');
    }

    // Relasi One-to-One: Satu produk punya satu catatan stok
    public function stock()
    {
        return $this->hasOne(Stock::class, 'product_id');
    }
}