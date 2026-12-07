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
    Schema::table('pembelian', function (Blueprint $table) {
        $table->string('metode_pembayaran')->default('qris')->after('total_harga');
        $table->string('bukti_gambar')->nullable()->after('status');
    });
}

public function down(): void
{
    Schema::table('pembelian', function (Blueprint $table) {$table->dropColumn(['metode_pembayaran', 'bukti_gambar']);
    });
}
};
