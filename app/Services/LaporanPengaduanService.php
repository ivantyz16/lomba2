<?php

namespace App\Services;

use App\Models\LaporanPengaduan;
use App\Models\User;
use Illuminate\Support\Facades\DB;

class LaporanPengaduanService
{
    /**
     * Transisi status yang diizinkan untuk setiap status laporan.
     *
     * @var array<string, list<string>>
     */
    private const TRANSISI = [
        'menunggu' => ['diverifikasi', 'diproses', 'menunggu-klarifikasi', 'selesai', 'ditolak'],
        'diajukan' => ['diverifikasi', 'diproses', 'menunggu-klarifikasi', 'selesai', 'ditolak'],
        'diverifikasi' => ['diproses', 'menunggu-klarifikasi', 'selesai', 'ditolak'],
        'diproses' => ['menunggu-klarifikasi', 'selesai', 'ditolak'],
        'menunggu-klarifikasi' => ['diproses', 'selesai', 'ditolak'],
        'selesai' => [],
        'ditolak' => [],
    ];

    /**
     * Ubah status laporan dan catat riwayatnya dalam satu transaksi.
     *
     * @param  array<string, mixed>  $atribut
     */
    public function ubahStatus(
        LaporanPengaduan $laporan,
        string $statusBaru,
        User $pelaksana,
        ?string $catatan = null,
        array $atribut = [],
    ): LaporanPengaduan {
        return DB::transaction(function () use ($laporan, $statusBaru, $pelaksana, $catatan, $atribut): LaporanPengaduan {
            $laporan = LaporanPengaduan::query()
                ->whereKey($laporan->getKey())
                ->lockForUpdate()
                ->firstOrFail();

            $statusSebelumnya = $laporan->status;

            abort_unless(
                in_array($statusBaru, self::TRANSISI[$statusSebelumnya] ?? [], true),
                422,
                'Status laporan tidak dapat diubah dari '.$statusSebelumnya.' ke '.$statusBaru.'.',
            );

            $laporan->update(array_merge($atribut, [
                'status' => $statusBaru,
                'ditangani_oleh' => $pelaksana->getKey(),
            ]));

            $laporan->riwayat()->create([
                'user_id' => $pelaksana->getKey(),
                'status_sebelumnya' => $statusSebelumnya,
                'status_baru' => $statusBaru,
                'catatan' => $catatan,
            ]);

            return $laporan;
        });
    }
}
