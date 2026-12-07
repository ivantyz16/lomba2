<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('pembelian_audit_logs', function (Blueprint $table): void {
            $table->id();

            $table->foreignId('pembelian_id')
                ->constrained('pembelian')
                ->restrictOnDelete();

            $table->foreignId('pembayaran_pembelian_id')
                ->nullable()
                ->constrained('pembayaran_pembelian')
                ->restrictOnDelete();

            $table->foreignId('user_id')
                ->nullable()
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('jenis_tindakan', 60);
            $table->string('status_pembelian_sebelum', 40)->nullable();
            $table->string('status_pembelian_sesudah', 40)->nullable();
            $table->string('status_pembayaran_sebelum', 30)->nullable();
            $table->string('status_pembayaran_sesudah', 30)->nullable();
            $table->text('alasan')->nullable();
            $table->json('metadata')->nullable();
            $table->timestamp('created_at')->useCurrent();

            $table->index(['pembelian_id', 'created_at']);
            $table->index('jenis_tindakan');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('pembelian_audit_logs');
    }
};
