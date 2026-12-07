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
        Schema::table('penarikan_saldo', function (Blueprint $table) {
            $table->string('metode_penerimaan', 20)->default('transfer')->after('rekening_id');
            $table->foreignId('diproses_oleh')->nullable()->constrained('users')->restrictOnDelete();
            $table->foreignId('diselesaikan_oleh')->nullable()->constrained('users')->restrictOnDelete();
        });

        Schema::table('penarikan_saldo', function (Blueprint $table) {
            $table->foreignId('rekening_id')->nullable()->change();
        });
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        if (DB::table('penarikan_saldo')->whereNull('rekening_id')->exists()) {
            throw new RuntimeException('Hapus atau pindahkan penarikan tunai sebelum mengembalikan rekening_id menjadi wajib.');
        }

        Schema::table('penarikan_saldo', function (Blueprint $table) {
            $table->foreignId('rekening_id')->nullable(false)->change();
        });

        Schema::table('penarikan_saldo', function (Blueprint $table) {
            $table->dropConstrainedForeignId('diproses_oleh');
            $table->dropConstrainedForeignId('diselesaikan_oleh');
            $table->dropColumn('metode_penerimaan');
        });
    }
};
