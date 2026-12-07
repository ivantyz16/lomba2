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
        Schema::create('setoran_sampah', function (Blueprint $table) {
             $table->id();
            $table->string('kode_setoran', 40)->unique();

            $table->foreignId('masyarakat_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('bank_sampah_id')
                ->constrained('bank_sampah')
                ->restrictOnDelete();

            $table->foreignId('pengelola_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('penjemputan_id')
                ->nullable()
                ->constrained('permintaan_penjemputan')
                ->restrictOnDelete();

            $table->dateTime('tanggal_setoran');
            $table->decimal('total_berat', 12, 2)->default(0);
            $table->decimal('total_nilai', 15, 2)->default(0);

            $table->string('status', 30)->default('menunggu');
            $table->text('catatan')->nullable();

            $table->timestamps();

            $table->index(['bank_sampah_id', 'status']);
            $table->index(['masyarakat_id', 'tanggal_setoran']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('setoran_sampah');
    }
};
