<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Distributor extends Model
{
    use HasFactory;

    // Menentukan nama tabel (opsional, tapi bagus untuk memastikan)
    protected $table = 'distributors';

    // Kolom yang boleh diisi massal
    protected $fillable = [
        'nama_distributor',
        'kontak',
        'alamat',
        'credit_limit',
    ];

    // Relasi One-to-Many: Satu distributor bisa menyuplai banyak produk
    public function products()
    {
        return $this->hasMany(Product::class, 'distributor_id');
    }

    // Relasi One-to-Many: Satu distributor bisa punya banyak nota pembelian
    public function purchases()
    {
        return $this->hasMany(Purchase::class, 'distributor_id');
    }
}