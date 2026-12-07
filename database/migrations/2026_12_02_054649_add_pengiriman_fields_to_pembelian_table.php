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
        $table->dateTime('jadwal_pengiriman')->nullable();
        $table->text('catatan_pengiriman')->nullable();
    });
}

public function down(): void
{
    Schema::table('pembelian', function (Blueprint $table) {
        $table->dropColumn([
            'jadwal_pengiriman',
            'catatan_pengiriman',
        ]);
    });
}
};
