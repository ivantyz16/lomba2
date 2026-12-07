<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('refund_pembelian', function (Blueprint $table): void {
            $table->id();

            $table->foreignId('pembelian_id')
                ->constrained('pembelian')
                ->restrictOnDelete();

            $table->foreignId('pembayaran_pembelian_id')
                ->constrained('pembayaran_pembelian')
                ->restrictOnDelete();

            $table->string('metode_refund', 30); // midtrans_auto, manual_admin
            $table->decimal('nominal', 15, 2);
            $table->string('status', 30)->default('pending'); // pending, refunded, failed

            $table->string('refund_key', 150)->nullable()->unique();
            $table->string('gateway_refund_id', 150)->nullable();
            $table->string('referensi_transaksi', 150)->nullable();
            $table->string('bukti_pengembalian')->nullable();
            $table->text('catatan')->nullable();
            $table->json('gateway_response')->nullable();

            $table->foreignId('diproses_oleh')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->dateTime('requested_at')->nullable();
            $table->dateTime('refunded_at')->nullable();
            $table->timestamps();

            $table->index(['pembelian_id', 'status']);
            $table->index(['pembayaran_pembelian_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('refund_pembelian');
    }
};
