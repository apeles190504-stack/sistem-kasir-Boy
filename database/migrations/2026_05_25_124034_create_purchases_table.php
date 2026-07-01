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
    Schema::create('purchases', function (Blueprint $table) {
        $table->id();
        $table->string('no_po')->unique(); // Nomor Purchase Order
        // Menghubungkan ke tabel distributors (One-to-Many)
        $table->foreignId('distributor_id')->constrained('distributors')->onDelete('restrict');
        $table->date('tanggal_pembelian');
        $table->decimal('subtotal', 12, 2)->default(0);
        $table->decimal('diskon', 12, 2)->default(0);
        $table->decimal('pajak', 12, 2)->default(0);
        $table->decimal('total_harga', 12, 2)->default(0);
        // Status tracking sesuai modul: draft, confirmed, received, completed
        $table->enum('status', ['draft', 'confirmed', 'received', 'completed'])->default('draft');
        // Status pembayaran: unpaid, partial, paid
        $table->enum('status_pembayaran', ['unpaid', 'partial', 'paid'])->default('unpaid');
        $table->timestamps();
    });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('purchases');
    }
};
