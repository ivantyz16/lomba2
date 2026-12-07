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
        Schema::create('penarikan_saldo', function (Blueprint $table) {
            $table->id();
            $table->string('kode_penarikan', 40)->unique();

            $table->foreignId('masyarakat_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->foreignId('saldo_nasabah_id')
                ->constrained('saldo_nasabah')
                ->restrictOnDelete();

            $table->foreignId('rekening_id')
                ->constrained('rekening_penarikan')
                ->restrictOnDelete();

            $table->decimal('nominal', 15, 2);
            $table->decimal('biaya_admin', 15, 2)->default(0);
            $table->decimal('nominal_diterima', 15, 2);

            $table->text('tujuan_snapshot')->nullable();

            $table->string('gateway', 50)->nullable();
            $table->string('gateway_reference', 150)->nullable();

            $table->string('status', 30)->default('menunggu');
            $table->text('alasan_gagal')->nullable();

            $table->dateTime('diproses_at')->nullable();
            $table->dateTime('selesai_at')->nullable();

            $table->timestamps();

            $table->index(['masyarakat_id', 'status']);
            $table->index('gateway_reference');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('penarikan_saldo');
    }
};
