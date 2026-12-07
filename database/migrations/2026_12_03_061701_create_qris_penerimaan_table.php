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
        Schema::create('qris_penerimaan', function (Blueprint $table) {
            $table->id();
            $table->foreignId('masyarakat_id')
                ->constrained('users')
                ->restrictOnDelete();
            $table->string('image_path');
            $table->string('status', 20)->default('aktif');
            $table->timestamps();

            $table->index(['masyarakat_id', 'status']);
        });

        Schema::table('penarikan_saldo', function (Blueprint $table) {
            $table->foreignId('qris_penerimaan_id')
                ->nullable()
                ->constrained('qris_penerimaan')
                ->restrictOnDelete();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('penarikan_saldo', function (Blueprint $table) {
            $table->dropConstrainedForeignId('qris_penerimaan_id');
        });

        Schema::dropIfExists('qris_penerimaan');
    }
};
