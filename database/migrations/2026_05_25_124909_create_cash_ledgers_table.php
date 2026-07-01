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
    Schema::create('cash_ledgers', function (Blueprint $table) {
        $table->id();
        $table->date('tanggal');
        $table->enum('tipe', ['in', 'out']); // 'in' untuk uang masuk, 'out' untuk uang keluar
        $table->decimal('nominal', 12, 2);
        $table->string('keterangan'); // Contoh: "Penjualan Faktur #001" atau "Bayar Cicilan Hutang"
        $table->decimal('saldo_akhir', 12, 2); // Untuk melacak sisa saldo kas terakhir secara real-time
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('cash_ledgers');
    }
};
