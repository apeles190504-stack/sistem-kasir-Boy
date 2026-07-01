<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::create('products', function (Blueprint $table) {
            $table->id();
            // Hubungan ke tabel distributor
            $table->foreignId('distributor_id')->constrained('distributors')->onDelete('cascade');
            
            // Menggunakan kode_barang & nama_barang sesuai Controller kita
            $table->string('kode_barang')->unique();
            $table->string('nama_barang');
            
            $table->decimal('harga_beli', 12, 2);
            $table->decimal('harga_jual', 12, 2);
            $table->decimal('profit_margin', 12, 2); // Kolom kalkulasi profit
            
            // Fitur alert stok minimum & maksimum punyamu tetap kita amankan di sini
            $table->integer('stok_minimum')->default(5); 
            $table->integer('stok_maksimum')->default(100); 
            
            $table->timestamps();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('products');
    }
};