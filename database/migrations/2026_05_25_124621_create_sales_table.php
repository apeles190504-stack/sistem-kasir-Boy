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
    Schema::create('sales', function (Blueprint $table) {
        $table->id();
        $table->string('no_faktur')->unique(); // Nomor Nota Penjualan otomatis
        $table->date('tanggal_penjualan');
        $table->decimal('subtotal', 12, 2)->default(0);
        $table->decimal('diskon', 12, 2)->default(0);
        $table->decimal('pajak', 12, 2)->default(0);
        $table->decimal('total_akhir', 12, 2)->default(0);
        $table->decimal('bayar', 12, 2)->default(0); // Uang yang diserahkan pembeli
        $table->decimal('kembali', 12, 2)->default(0); // Uang kembalian kasir
        $table->enum('metode_pembayaran', ['cash', 'qris', 'transfer'])->default('cash');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('sales');
    }
};
