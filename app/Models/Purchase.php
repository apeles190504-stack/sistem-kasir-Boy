<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Purchase extends Model
{
    use HasFactory;

    protected $table = 'purchases';

    // Mendaftarkan semua kolom agar diizinkan lewat oleh Laravel ke MySQL
    protected $fillable = [
        'no_po',
        'distributor_id',
        'tanggal_pembelian',
        'subtotal',
        'diskon',
        'pajak',
        'total_harga',
        'status',
        'status_pembayaran'
    ];

    public function distributor()
    {
        return $this->belongsTo(Distributor::class, 'distributor_id');
    }

    public function items()
    {
        return $this->hasMany(PurchaseItem::class, 'purchase_id');
    }

    public function debt()
    {
        return $this->hasOne(Debt::class, 'purchase_id');
    }
}