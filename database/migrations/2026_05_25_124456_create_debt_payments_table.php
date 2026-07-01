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
    Schema::create('debt_payments', function (Blueprint $table) {
        $table->id();
        // Menghubungkan ke tabel debts (jika data hutang dihapus, riwayat cicilan ikut terhapus)
        $table->foreignId('debt_id')->constrained('debts')->onDelete('cascade');
        $table->date('tanggal_bayar');
        $table->decimal('jumlah_bayar', 12, 2);
        $table->string('metode_pembayaran'); // Contoh: cash, transfer bank, dll.
        $table->string('nota_bukti')->nullable(); // Untuk menyimpan nama file foto/bukti transfer jika ada
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('debt_payments');
    }
};
