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
        Schema::table('users', function (Blueprint $table) {
            $table->string('status_petugas', 20)->nullable()->after('status');
            $table->index(
                ['bank_sampah_id', 'role', 'status_petugas'],
                'users_bank_role_status_petugas_index'
            );
        });

        DB::table('users')
            ->where('role', 'petugas')
            ->update([
                'status_petugas' => DB::raw(
                    "CASE WHEN LOWER(status) = 'aktif' THEN 'tersedia' ELSE 'tidak_aktif' END"
                ),
            ]);

        DB::table('users')
            ->where('role', 'petugas')
            ->whereRaw('LOWER(status) = ?', ['aktif'])
            ->where(function ($query): void {
                $query->whereExists(function ($subquery): void {
                    $subquery->selectRaw('1')
                        ->from('permintaan_penjemputan')
                        ->whereColumn('permintaan_penjemputan.petugas_id', 'users.id')
                        ->whereIn('permintaan_penjemputan.status', ['dijadwalkan', 'dalam_perjalanan']);
                })->orWhereExists(function ($subquery): void {
                    $subquery->selectRaw('1')
                        ->from('pembelian')
                        ->whereColumn('pembelian.petugas_id', 'users.id')
                        ->whereNotIn('pembelian.status', ['selesai', 'dibatalkan'])
                        ->whereIn('pembelian.status_pengiriman', ['menunggu', 'dalam_pengiriman', 'terkirim']);
                });
            })
            ->update(['status_petugas' => 'bertugas']);
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        Schema::table('users', function (Blueprint $table) {
            $table->dropIndex('users_bank_role_status_petugas_index');
            $table->dropColumn('status_petugas');
        });
    }
};
