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
    Schema::create('purchase_items', function (Blueprint $table) {
        $table->id();
        // Menghubungkan ke tabel purchases (jika nota dihapus, detailnya ikut terhapus)
        $table->foreignId('purchase_id')->constrained('purchases')->onDelete('cascade');
        // Menghubungkan ke tabel products
        $table->foreignId('product_id')->constrained('products')->onDelete('restrict');
        $table->integer('jumlah');
        $table->decimal('harga_satuan', 12, 2);
        $table->decimal('total_harga', 12, 2); // Hasil dari jumlah x harga_satuan
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchase_items');
    }
};
