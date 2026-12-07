<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('detail_penjemputan', function (Blueprint $table) {
            $table->id();

            $table->foreignId('penjemputan_id')
                ->constrained('permintaan_penjemputan')
                ->cascadeOnDelete();

            $table->foreignId('kategori_sampah_id')
                ->constrained('kategori_sampah')
                ->restrictOnDelete();

            $table->decimal('perkiraan_berat', 12, 2);

            $table->timestamps();

            $table->unique(['penjemputan_id', 'kategori_sampah_id']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('detail_penjemputan');
    }
};