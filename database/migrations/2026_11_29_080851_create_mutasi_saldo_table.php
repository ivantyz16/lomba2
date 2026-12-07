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
        Schema::create('mutasi_saldo', function (Blueprint $table) {
            $table->id();

            $table->foreignId('saldo_nasabah_id')
                ->constrained('saldo_nasabah')
                ->restrictOnDelete();

            $table->string('jenis', 30);
            $table->string('arah', 10);
            $table->decimal('nominal', 15, 2);

            $table->string('referensi_tipe', 50)->nullable();
            $table->unsignedBigInteger('referensi_id')->nullable();

            $table->text('keterangan')->nullable();
            $table->timestamps();

            $table->index(['referensi_tipe', 'referensi_id']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('mutasi_saldo');
    }
};
