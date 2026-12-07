<?php

namespace App\Http\Controllers;

use App\Models\PermintaanPenjemputan;
use App\Models\User;
use App\Services\PetugasKetersediaanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class TugasPenjemputanController extends Controller
{
    public function index(PetugasKetersediaanService $ketersediaan): View
    {
        $petugas = DB::transaction(function () use ($ketersediaan): User {
            $petugas = User::whereKey(Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            $ketersediaan->synchronize($petugas);

            return $petugas;
        });

        $pengajuanTersedia = PermintaanPenjemputan::with([
            'masyarakat',
            'bankSampah',
            'details.kategoriSampah',
        ])
            ->where('bank_sampah_id', $petugas->bank_sampah_id)
            ->whereNull('petugas_id')
            ->where('status', 'menunggu')
            ->orderBy('jadwal_penjemputan')
            ->get();

        $tugasList = PermintaanPenjemputan::with([
            'masyarakat',
            'bankSampah',
            'details.kategoriSampah',
        ])
            ->where('petugas_id', $petugas->id)
            ->whereIn('status', ['dijadwalkan', 'dalam_perjalanan', 'selesai'])
            ->orderByRaw("FIELD(status, 'dalam_perjalanan', 'dijadwalkan', 'selesai')")
            ->orderBy('jadwal_penjemputan')
            ->get();

        $totalTugas = $tugasList->count();
        $dijadwalkan = $tugasList->where('status', 'dijadwalkan')->count();
        $dalamPerjalanan = $tugasList->where('status', 'dalam_perjalanan')->count();
        $selesai = $tugasList->where('status', 'selesai')->count();
        $canTakeTasks = $petugas->status_petugas === PetugasKetersediaanService::TERSEDIA
            && strtolower($petugas->status) === 'aktif';

        return view('petugas.daftar-tugas', compact(
            'pengajuanTersedia',
            'tugasList',
            'canTakeTasks',
            'totalTugas',
            'dijadwalkan',
            'dalamPerjalanan',
            'selesai'
        ));
    }

    public function take(int $id, PetugasKetersediaanService $ketersediaan): RedirectResponse
    {
        DB::transaction(function () use ($id, $ketersediaan): void {
            $petugas = User::whereKey(Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            if ($petugas->role !== 'petugas' || strtolower($petugas->status) !== 'aktif') {
                abort(403, 'Akun Petugas tidak aktif.');
            }

            $ketersediaan->synchronize($petugas);

            if ($petugas->status_petugas !== PetugasKetersediaanService::TERSEDIA) {
                throw ValidationException::withMessages([
                    'penjemputan' => 'Anda sedang bertugas atau tidak aktif dan belum dapat mengambil pengajuan lain.',
                ]);
            }

            if (! $petugas->bank_sampah_id) {
                abort(403, 'Akun Petugas belum terhubung ke Bank Sampah.');
            }

            $penjemputan = PermintaanPenjemputan::where('bank_sampah_id', $petugas->bank_sampah_id)
                ->whereNull('petugas_id')
                ->where('status', 'menunggu')
                ->lockForUpdate()
                ->findOrFail($id);

            $penjemputan->update([
                'petugas_id' => $petugas->id,
                'status' => 'dijadwalkan',
            ]);

            $ketersediaan->synchronize($petugas);
        });

        return back()->with('success', 'Pengajuan penjemputan berhasil diambil.');
    }

    public function lokasipenjemputan(): View
    {
        $lokasis = PermintaanPenjemputan::with([
            'masyarakat',
            'bankSampah',
            'details.kategoriSampah',
        ])
            ->where('petugas_id', Auth::id())
            ->whereIn('status', ['dijadwalkan', 'dalam_perjalanan'])
            ->orderByRaw("FIELD(status, 'dalam_perjalanan', 'dijadwalkan')")
            ->orderBy('jadwal_penjemputan')
            ->get();

        $mapPoints = $lokasis->filter(fn ($item) => ! is_null($item->latitude) && ! is_null($item->longitude))
            ->values()
            ->map(function ($item, $index) {
                $sampahRingkas = $item->details->map(function ($detail) {
                    $berat = rtrim(rtrim(number_format($detail->perkiraan_berat, 2, '.', ''), '0'), '.');

                    return ($detail->kategoriSampah->nama_kategori ?? '-').' (~'.$berat.' '.($detail->kategoriSampah->satuan ?? 'kg').')';
                })->implode(', ');

                return [
                    'id' => $item->id,
                    'urutan' => $index + 1,
                    'kode' => $item->kode_penjemputan,
                    'warga' => $item->masyarakat->name ?? '-',
                    'telepon' => $item->masyarakat->phone ?? '-',
                    'alamat' => $item->alamat_penjemputan,
                    'jadwal' => $item->jadwal_penjemputan->format('H:i').' WIB',
                    'status' => $item->status,
                    'sampah' => $sampahRingkas ?: '-',
                    'lat' => (float) $item->latitude,
                    'lng' => (float) $item->longitude,
                ];
            });

        return view('petugas.lokasi-penjemputan', compact('lokasis', 'mapPoints'));
    }
}
