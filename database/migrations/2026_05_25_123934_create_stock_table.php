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
    Schema::create('stock', function (Blueprint $table) {
        $table->id();
        // Relasi ke tabel products
        $table->foreignId('product_id')->constrained('products')->onDelete('cascade');
        
        // Pastikan dua kolom ini menggunakan nama ini, Boy:
        $table->integer('stok_bagus')->default(0);
        $table->integer('stok_rusak')->default(0);
        
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stock');
    }
};
