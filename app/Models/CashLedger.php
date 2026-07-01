<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class CashLedger extends Model
{
    use HasFactory;

    protected $table = 'cash_ledgers';

    protected $fillable = [
        'tanggal',
        'tipe',
        'nominal',
        'keterangan',
        'saldo_akhir',
    ];
}