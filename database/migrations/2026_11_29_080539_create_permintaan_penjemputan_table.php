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
        Schema::create('permintaan_penjemputan', function (Blueprint $table) {
            $table->id();
            $table->string('kode_penjemputan', 40)->unique();

            $table->foreignId('masyarakat_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('bank_sampah_id')
                ->constrained('bank_sampah')
                ->restrictOnDelete();

            $table->foreignId('petugas_id')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->text('alamat_penjemputan');
            $table->decimal('latitude', 10, 7)->nullable();
            $table->decimal('longitude', 10, 7)->nullable();
            $table->dateTime('jadwal_penjemputan');
            $table->text('catatan')->nullable();

            $table->string('status', 30)->default('menunggu');
            $table->dateTime('waktu_diambil')->nullable();

            $table->timestamps();

            $table->index(['bank_sampah_id', 'status']);
            $table->index(['petugas_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('permintaan_penjemputan');
    }
};
