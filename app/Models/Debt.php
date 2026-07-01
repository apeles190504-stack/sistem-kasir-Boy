<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Debt extends Model
{
    use HasFactory;

    protected $table = 'debts';

    protected $fillable = [
        'purchase_id',
        'jumlah_hutang',
        'sisa_hutang',
        'jatuh_tempo',
        'status',
    ];

    // Relasi BelongsTo: Hutang ini tercipta dari satu nota pembelian tertentu
    public function purchase()
    {
        return $this->belongsTo(Purchase::class, 'purchase_id');
    }

    // Relasi One-to-Many: Satu data hutang bisa memiliki banyak riwayat cicilan pembayaran
    public function payments()
    {
        return $this->hasMany(DebtPayment::class, 'debt_id');
    }
}