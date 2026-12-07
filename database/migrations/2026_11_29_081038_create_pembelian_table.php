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
        Schema::create('pembelian', function (Blueprint $table) {
            $table->id();
            $table->string('kode_pembelian', 40)->unique();

            $table->foreignId('mitra_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('bank_sampah_id')
                ->constrained('bank_sampah')
                ->restrictOnDelete();

            $table->dateTime('tanggal_pengajuan');
            $table->decimal('total_berat', 12, 2)->default(0);
            $table->decimal('total_harga', 15, 2)->default(0);

            $table->string('status', 40)->default('menunggu');

            $table->foreignId('disetujui_oleh')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->dateTime('disetujui_at')->nullable();
            $table->dateTime('selesai_at')->nullable();

            $table->timestamps();

            $table->index(['bank_sampah_id', 'status']);
            $table->index(['mitra_id', 'status']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembelian');
    }
};
