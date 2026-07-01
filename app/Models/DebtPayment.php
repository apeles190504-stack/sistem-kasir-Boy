<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class DebtPayment extends Model
{
    use HasFactory;

    protected $table = 'debt_payments';

    protected $fillable = [
        'debt_id',
        'tanggal_bayar',
        'jumlah_bayar',
        'metode_pembayaran',
        'nota_bukti',
    ];

    // Relasi BelongsTo: Cicilan ini ditujukan untuk mengurangi satu data hutang tertentu
    public function debt()
    {
        return $this->belongsTo(Debt::class, 'debt_id');
    }
}