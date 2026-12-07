<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        Schema::table('permintaan_penjemputan', function (Blueprint $table) {
            $table->string('tahap_penjemputan', 30)->default('ke_masyarakat');
        });

        DB::table('permintaan_penjemputan')
            ->where('status', 'dalam_perjalanan')
            ->whereNotNull('foto_bukti')
            ->update(['tahap_penjemputan' => 'ke_bank_sampah']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('permintaan_penjemputan', function (Blueprint $table) {
            $table->dropColumn('tahap_penjemputan');
        });
    }
};
