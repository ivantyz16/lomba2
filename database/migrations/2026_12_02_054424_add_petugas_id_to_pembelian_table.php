<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembelian', function (Blueprint $table) {
            $table->foreignId('petugas_id')
                ->nullable()
                ->after('bank_sampah_id')
                ->constrained('users')
                ->restrictOnDelete();

            $table->index(['petugas_id', 'status']);
        });
    }

    public function down(): void
    {
        Schema::table('pembelian', function (Blueprint $table) {
            $table->dropIndex(['petugas_id', 'status']);
            $table->dropConstrainedForeignId('petugas_id');
        });
    }
};