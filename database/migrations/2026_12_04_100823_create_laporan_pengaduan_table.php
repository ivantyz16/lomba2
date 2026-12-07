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
        Schema::create('laporan_pengaduan', function (Blueprint $table) {
            $table->id();

            $table->string('kode_laporan', 40)->unique();
            $table->foreignId('pelapor_id')
                ->constrained('users')
                ->restrictOnDelete();
            $table->foreignId('terlapor_id')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('kategori', 50);
            $table->string('judul', 255);
            $table->text('kronologi');

            $table->string('referensi_tipe', 50)->nullable();
            $table->unsignedBigInteger('referensi_id')->nullable();

            $table->string('status', 30)->default('menunggu');
            $table->string('keputusan', 50)->nullable();
            $table->longText('hasil_pemeriksaan')->nullable();
            $table->foreignId('ditangani_oleh')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();
            $table->dateTime('tanggal_selesai')->nullable();

            $table->timestamps();

            $table->index(['pelapor_id', 'created_at']);
            $table->index(['status', 'created_at']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('laporan_pengaduan');
    }
};
