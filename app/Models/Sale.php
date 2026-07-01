<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Sale extends Model
{
    use HasFactory;

    protected $table = 'sales';

    protected $fillable = [
        'no_faktur',
        'tanggal_penjualan',
        'subtotal',
        'diskon',
        'pajak',
        'total_akhir',
        'bayar',
        'kembali',
        'metode_pembayaran',
    ];

    // Relasi One-to-Many: Satu nota kasir/penjualan memiliki banyak item barang yang dibeli pelanggan
    public function items()
    {
        return $this->hasMany(SaleItem::class, 'sale_id');
    }

    // Relasi One-to-One: Satu nota penjualan bisa menghasilkan satu catatan piutang (jika pelanggan ngutang)
    public function receivable()
    {
        return $this->hasOne(Receivable::class, 'sale_id');
    }
}