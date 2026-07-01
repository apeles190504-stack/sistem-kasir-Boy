<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Distributor;
use App\Models\Product;
use App\Models\Stock;
use App\Models\CashLedger;

class MasterDataSeeder extends Seeder
{
    public function run(): void
    {
        // 1. Masukkan Data Distributor Contoh
        $distributor = Distributor::create([
            'nama_distributor' => 'PT Sumber Sembako Bersama',
            'kontak'           => '081234567890',
            'alamat'           => 'Jl. Industri No. 45, Jakarta',
            'credit_limit'     => 50000000.00,
        ]);

        // 2. Masukkan Data Produk Contoh
        $produk1 = Product::create([
            'distributor_id' => $distributor->id,
            'kode_barang'    => 'BRG001',
            'nama_barang'    => 'Minyak Goreng Kita 2L',
            'harga_beli'     => 28000.00,
            'harga_jual'     => 32000.00,
            'profit_margin'  => 4000.00,
        ]);

        $produk2 = Product::create([
            'distributor_id' => $distributor->id,
            'kode_barang'    => 'BRG002',
            'nama_barang'    => 'Beras Premium 5kg',
            'harga_beli'     => 60000.00,
            'harga_jual'     => 68000.00,
            'profit_margin'  => 8000.00,
        ]);

        // 3. Beri Stok Awal ke Masing-Masing Produk
        Stock::create([
            'product_id' => $produk1->id,
            'stok_bagus' => 50, // Mulai dengan 50 pcs
            'stok_rusak' => 0,
        ]);

        Stock::create([
            'product_id' => $produk2->id,
            'stok_bagus' => 30, // Mulai dengan 30 pcs
            'stok_rusak' => 0,
        ]);

        // 4. Set Saldo Awal Buku Kas Toko (Modal Awal)
        CashLedger::create([
            'tanggal'     => date('Y-m-d'),
            'tipe'        => 'in',
            'nominal'     => 5000000.00, // Modal Awal 5 Juta
            'keterangan'  => 'Setoran Modal Awal Toko',
            'saldo_akhir' => 5000000.00,
        ]);
    }
}