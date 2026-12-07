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
        Schema::create('rekening_penarikan', function (Blueprint $table) {
           $table->id();

            $table->foreignId('masyarakat_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->string('jenis', 20);
            $table->string('nama_provider', 100);
            $table->string('nama_pemilik', 150);

            // Simpan dengan Laravel encrypted cast.
            $table->text('nomor_tujuan');

            $table->string('status', 20)->default('aktif');
            $table->timestamps();

            $table->index('masyarakat_id');
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('rekening_penarikan');
    }
};
