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
    Schema::create('receivable_payments', function (Blueprint $table) {
        $table->id();
        // Menghubungkan ke tabel receivables (jika data piutang dihapus, riwayat cicilan ikut terhapus)
        $table->foreignId('receivable_id')->constrained('receivables')->onDelete('cascade');
        $table->date('tanggal_bayar');
        $table->decimal('jumlah_bayar', 12, 2);
        $table->string('metode_pembayaran'); // Contoh: cash, transfer, qris
        $table->string('nota_bukti')->nullable(); // Untuk simpan bukti transfer jika ada
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receivable_payments');
    }
};
