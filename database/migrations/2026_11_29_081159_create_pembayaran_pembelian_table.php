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
        Schema::create('pembayaran_pembelian', function (Blueprint $table) {
            $table->id();

            $table->foreignId('pembelian_id')
                ->constrained('pembelian')
                ->restrictOnDelete();

            $table->string('gateway', 50);
            $table->string('gateway_order_id', 150)->unique();
            $table->string('gateway_transaction_id', 150)->nullable();
            $table->string('metode_pembayaran', 50)->nullable();

            $table->decimal('nominal', 15, 2);
            $table->text('payment_url')->nullable();

            $table->string('status', 30)->default('pending');
            $table->dateTime('paid_at')->nullable();
            $table->dateTime('expired_at')->nullable();

            $table->timestamps();

            $table->index(['pembelian_id', 'status']);
            $table->index('gateway_transaction_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('pembayaran_pembelian');
    }
};
