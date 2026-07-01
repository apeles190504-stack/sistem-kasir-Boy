<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class ReceivablePayment extends Model
{
    use HasFactory;

    protected $table = 'receivable_payments';

    protected $fillable = [
        'receivable_id',
        'tanggal_bayar',
        'jumlah_bayar',
        'metode_pembayaran',
        'nota_bukti',
    ];

    // Relasi BelongsTo: Catatan cicilan ini merujuk ke satu data piutang pelanggan
    public function receivable()
    {
        return $this->belongsTo(Receivable::class, 'receivable_id');
    }
}