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
    Schema::create('receivables', function (Blueprint $table) {
        $table->id();
        // Menghubungkan ke tabel sales (nota penjualan terkait)
        $table->foreignId('sale_id')->constrained('sales')->onDelete('cascade');
        $table->decimal('jumlah_piutang', 12, 2);
        $table->decimal('sisa_piutang', 12, 2);
        $table->date('jatuh_tempo');
        // Status piutang pelanggan: belum lunas, dicicil, lunas
        $table->enum('status', ['unpaid', 'partial', 'paid'])->default('unpaid');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('receivables');
    }
};
