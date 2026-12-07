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
        Schema::create('dusun', function (Blueprint $table) {

            $table->id();
            $table->foreignId('desa_id')
                ->constrained('desa')
                ->cascadeOnDelete();

            $table->string('nama_dusun');
            $table->string('kode_dusun');
            $table->text('keterangan')->nullable();
            $table->string('status')->default('aktif');

            $table->timestamps();

            $table->unique(['desa_id', 'kode_dusun']);
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::dropIfExists('dusun');
    }
};
