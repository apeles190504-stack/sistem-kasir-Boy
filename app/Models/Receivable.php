<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Receivable extends Model
{
    use HasFactory;

    protected $table = 'receivables';

    protected $fillable = [
        'sale_id',
        'jumlah_piutang',
        'sisa_piutang',
        'jatuh_tempo',
        'status',
    ];

    // Relasi BelongsTo: Piutang ini berasal dari satu transaksi penjualan kasir
    public function sale()
    {
        return $this->belongsTo(Sale::class, 'sale_id');
    }

    // Relasi One-to-Many: Satu data piutang bisa dicicil berkali-kali oleh pelanggan
    public function payments()
    {
        return $this->hasMany(ReceivablePayment::class, 'receivable_id');
    }
}