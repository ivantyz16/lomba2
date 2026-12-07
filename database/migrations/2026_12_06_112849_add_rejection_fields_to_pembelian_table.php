<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('pembelian', function (Blueprint $table): void {
            $table->text('alasan_penolakan')->nullable()->after('status');
            $table->foreignId('ditolak_oleh')
                ->nullable()
                ->after('disetujui_oleh')
                ->constrained('users')
                ->restrictOnDelete();
            $table->dateTime('ditolak_at')->nullable()->after('disetujui_at');
        });
    }

    public function down(): void
    {
        Schema::table('pembelian', function (Blueprint $table): void {
            $table->dropConstrainedForeignId('ditolak_oleh');
            $table->dropColumn(['alasan_penolakan', 'ditolak_at']);
        });
    }
};
