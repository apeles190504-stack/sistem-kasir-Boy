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
    Schema::create('distributors', function (Blueprint $table) {
        $table->id();
        $table->string('nama_distributor');
        $table->string('kontak');
        $table->text('alamat')->nullable();
        $table->decimal('credit_limit', 12, 2)->default(0); // Sesuai fitur kelola credit limit di modul
        $table->softDeletes(); // Sesuai instruksi fitur soft delete di modul
        $table->timestamps();
    });
}

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('distributors');
    }
};
