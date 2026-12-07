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
        Schema::create('detail_pembelian', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pembelian_id')
                ->constrained('pembelian')
                ->restrictOnDelete();

            $table->foreignId('kategori_sampah_id')
                ->constrained('kategori_sampah')
                ->restrictOnDelete();

            $table->decimal('jumlah', 12, 2);
            $table->decimal('harga_per_kg', 15, 2);
            $table->decimal('subtotal', 15, 2);

            $table->timestamps();

            $table->index('pembelian_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('detail_pembelian');
    }
};
