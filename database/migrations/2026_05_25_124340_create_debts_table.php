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
    Schema::create('debts', function (Blueprint $table) {
        $table->id();
        // Menghubungkan ke tabel purchases
        $table->foreignId('purchase_id')->constrained('purchases')->onDelete('cascade');
        $table->decimal('jumlah_hutang', 12, 2);
        $table->decimal('sisa_hutang', 12, 2);
        $table->date('jatuh_tempo');
        // Status pembayaran hutang: unpaid, partial, paid
        $table->enum('status', ['unpaid', 'partial', 'paid'])->default('unpaid');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('debts');
    }
};
