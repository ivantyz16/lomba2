<?php

namespace App\Services;

use App\Models\Pembelian;
use App\Models\PermintaanPenjemputan;
use App\Models\User;

class PetugasKetersediaanService
{
    public const TERSEDIA = 'tersedia';

    public const BERTUGAS = 'bertugas';

    public const TIDAK_AKTIF = 'tidak_aktif';

    public function hasActiveAssignments(User $petugas, ?int $exceptPembelianId = null): bool
    {
        $hasActivePickup = PermintaanPenjemputan::query()
            ->where('petugas_id', $petugas->id)
            ->whereIn('status', ['dijadwalkan', 'dalam_perjalanan'])
            ->exists();

        if ($hasActivePickup) {
            return true;
        }

        return Pembelian::query()
            ->where('petugas_id', $petugas->id)
            ->whereNotIn('status', ['selesai', 'dibatalkan'])
            ->whereIn('status_pengiriman', ['menunggu', 'dalam_pengiriman', 'terkirim'])
            ->when(
                $exceptPembelianId !== null,
                fn ($query) => $query->where('id', '!=', $exceptPembelianId)
            )
            ->exists();
    }

    public function isAvailable(User $petugas, ?int $exceptPembelianId = null): bool
    {
        return $petugas->role === 'petugas'
            && strtolower($petugas->status) === 'aktif'
            && $petugas->status_petugas === self::TERSEDIA
            && ! $this->hasActiveAssignments($petugas, $exceptPembelianId);
    }

    public function synchronize(User $petugas): void
    {
        if (strtolower($petugas->status) !== 'aktif') {
            $availability = self::TIDAK_AKTIF;
        } elseif ($this->hasActiveAssignments($petugas)) {
            $availability = self::BERTUGAS;
        } else {
            $availability = self::TERSEDIA;
        }

        if ($petugas->status_petugas !== $availability) {
            $petugas->status_petugas = $availability;
            $petugas->save();
        }
    }
}
