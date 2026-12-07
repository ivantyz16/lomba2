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
        Schema::create('stok_sampah', function (Blueprint $table) {
           $table->id();

            $table->foreignId('bank_sampah_id')
                ->constrained('bank_sampah')
                ->restrictOnDelete();

            $table->foreignId('kategori_sampah_id')
                ->constrained('kategori_sampah')
                ->restrictOnDelete();

            $table->decimal('jumlah_tersedia', 12, 2)->default(0);
            $table->decimal('jumlah_dipesan', 12, 2)->default(0);
            $table->timestamps();

            $table->unique([
                'bank_sampah_id',
                'kategori_sampah_id'
            ]);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('stok_sampah');
    }
};
