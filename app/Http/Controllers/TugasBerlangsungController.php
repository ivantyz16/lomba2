<?php

namespace App\Http\Controllers;

use App\Models\PermintaanPenjemputan;
use App\Models\User;
use App\Services\PetugasKetersediaanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use RuntimeException;

class TugasBerlangsungController extends Controller
{
    public function index(?int $id = null): View
    {
        $daftarAktif = PermintaanPenjemputan::with([
            'masyarakat',
            'bankSampah',
            'details.kategoriSampah',
        ])
            ->where('petugas_id', Auth::id())
            ->whereIn('status', ['dijadwalkan', 'dalam_perjalanan'])
            ->orderByRaw("CASE status WHEN 'dalam_perjalanan' THEN 0 WHEN 'dijadwalkan' THEN 1 ELSE 2 END")
            ->orderBy('jadwal_penjemputan')
            ->get();

        $tugasAktif = $id
            ? $daftarAktif->firstWhere('id', $id)
            : $daftarAktif->first();

        abort_if($id && ! $tugasAktif, 404);

        return view('petugas.tugas-berlangsung', compact('tugasAktif', 'daftarAktif'));
    }

    public function updateStatus(
        Request $request,
        int $id,
        PetugasKetersediaanService $ketersediaan
    ): RedirectResponse {
        $validated = $request->validate([
            'status' => ['required', 'in:dalam_perjalanan,selesai'],
            'foto_bukti' => ['nullable', 'prohibited_if:status,selesai', 'image', 'mimes:jpg,jpeg,png,webp', 'max:4096'],
        ], [
            'foto_bukti.prohibited_if' => 'Simpan foto bukti terlebih dahulu sebelum mengonfirmasi tugas selesai.',
            'foto_bukti.image' => 'File harus berupa gambar.',
            'foto_bukti.max' => 'Ukuran foto maksimal 4 MB.',
        ]);

        $fotoBaru = null;
        $fotoLama = null;

        try {
            $tugas = DB::transaction(function () use (
                $id,
                $validated,
                $request,
                &$fotoBaru,
                &$fotoLama,
                $ketersediaan
            ) {
                $petugas = User::whereKey(Auth::id())
                    ->lockForUpdate()
                    ->firstOrFail();

                $tugas = PermintaanPenjemputan::where('petugas_id', $petugas->id)
                    ->lockForUpdate()
                    ->findOrFail($id);

                if ($validated['status'] === 'dalam_perjalanan') {
                    if ($tugas->status === 'dijadwalkan' && ! $request->hasFile('foto_bukti')) {
                        $tugas->status = 'dalam_perjalanan';
                        $tugas->save();

                        return $tugas;
                    }

                    if ($tugas->status === 'dalam_perjalanan') {
                        if (! $request->hasFile('foto_bukti')) {
                            throw ValidationException::withMessages([
                                'foto_bukti' => 'Pilih foto bukti kedatangan di Bank Sampah untuk disimpan.',
                            ]);
                        }

                        if ($tugas->tahap_penjemputan !== 'ke_bank_sampah') {
                            throw ValidationException::withMessages([
                                'tahap_penjemputan' => 'Tandai sampah sudah dijemput sebelum menyimpan foto bukti kedatangan di Bank Sampah.',
                            ]);
                        }

                        $fotoLama = $tugas->foto_bukti;
                        $fotoBaru = $request->file('foto_bukti')->store('bukti-penjemputan', 'public');

                        if (! $fotoBaru) {
                            throw new RuntimeException('Foto bukti penjemputan gagal disimpan.');
                        }

                        $tugas->foto_bukti = $fotoBaru;
                        $tugas->save();

                        return $tugas;
                    }

                    throw ValidationException::withMessages([
                        'status' => 'Mulai perjalanan terlebih dahulu sebelum menyimpan foto bukti kedatangan.',
                    ]);
                }

                if ($tugas->status !== 'dalam_perjalanan') {
                    throw ValidationException::withMessages([
                        'status' => 'Tugas hanya dapat diselesaikan setelah berstatus Dalam Perjalanan.',
                    ]);
                }

                if ($tugas->tahap_penjemputan !== 'ke_bank_sampah') {
                    throw ValidationException::withMessages([
                        'tahap_penjemputan' => 'Antarkan sampah ke Bank Sampah sebelum mengonfirmasi tugas selesai.',
                    ]);
                }

                if (! $tugas->foto_bukti) {
                    throw ValidationException::withMessages([
                        'foto_bukti' => 'Simpan foto bukti kedatangan di Bank Sampah sebelum mengonfirmasi tugas selesai.',
                    ]);
                }

                $tugas->status = 'selesai';
                $tugas->waktu_diambil = now();
                $tugas->save();

                $ketersediaan->synchronize($petugas);

                return $tugas;
            });
        } catch (\Throwable $exception) {
            if ($fotoBaru) {
                Storage::disk('public')->delete($fotoBaru);
            }

            throw $exception;
        }

        if ($fotoLama && $fotoBaru) {
            Storage::disk('public')->delete($fotoLama);
        }

        if ($validated['status'] === 'selesai') {
            return redirect()
                ->route('petugas.berlangsung.index')
                ->with('success', 'Tugas '.$tugas->kode_penjemputan.' selesai dikonfirmasi. Pengelola dapat melanjutkan pemeriksaan dan penimbangan.');
        }

        if ($request->hasFile('foto_bukti')) {
            return redirect()
                ->route('petugas.berlangsung.index', $tugas->id)
                ->with('success', 'Foto bukti kedatangan di Bank Sampah tersimpan. Status tugas tetap Dalam Perjalanan.');
        }

        return redirect()
            ->route('petugas.berlangsung.index', $tugas->id)
            ->with('success', 'Status tugas '.$tugas->kode_penjemputan.' diperbarui menjadi Dalam Perjalanan.');
    }

    public function continueToBank(int $id): RedirectResponse
    {
        $tugas = DB::transaction(function () use ($id): PermintaanPenjemputan {
            $petugas = User::whereKey(Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            $tugas = PermintaanPenjemputan::where('petugas_id', $petugas->id)
                ->lockForUpdate()
                ->findOrFail($id);

            if ($tugas->status !== 'dalam_perjalanan') {
                throw ValidationException::withMessages([
                    'tahap_penjemputan' => 'Mulai penjemputan sebelum melanjutkan ke Bank Sampah.',
                ]);
            }

            if ($tugas->tahap_penjemputan !== 'ke_masyarakat') {
                throw ValidationException::withMessages([
                    'tahap_penjemputan' => 'Perjalanan menuju Bank Sampah sudah dimulai.',
                ]);
            }

            $tugas->tahap_penjemputan = 'ke_bank_sampah';
            $tugas->save();

            return $tugas;
        });

        return redirect()
            ->route('petugas.berlangsung.index', $tugas->id)
            ->with('success', 'Sampah sudah dijemput. Peta sekarang menunjukkan rute ke Bank Sampah.');
    }

    public function markFailed(
        Request $request,
        int $id,
        PetugasKetersediaanService $ketersediaan
    ): RedirectResponse {
        $validated = $request->validate([
            'alasan_gagal' => ['required', 'string', 'max:255'],
            'catatan_tambahan' => ['nullable', 'string', 'max:500'],
        ], [
            'alasan_gagal.required' => 'Pilih alasan penjemputan gagal.',
        ]);

        $tugas = DB::transaction(function () use ($id, $validated, $ketersediaan) {
            $petugas = User::whereKey(Auth::id())
                ->lockForUpdate()
                ->firstOrFail();

            $tugas = PermintaanPenjemputan::where('petugas_id', $petugas->id)
                ->whereIn('status', ['dijadwalkan', 'dalam_perjalanan'])
                ->lockForUpdate()
                ->findOrFail($id);

            $keteranganGagal = 'Gagal dijemput: '.$validated['alasan_gagal'];

            if (! empty($validated['catatan_tambahan'])) {
                $keteranganGagal .= ' ('.$validated['catatan_tambahan'].')';
            }

            $tugas->update([
                'status' => 'dibatalkan',
                'catatan' => $tugas->catatan
                    ? $tugas->catatan.' | '.$keteranganGagal
                    : $keteranganGagal,
            ]);

            $ketersediaan->synchronize($petugas);

            return $tugas;
        });

        return redirect()
            ->route('petugas.berlangsung.index')
            ->with('success', 'Tugas '.$tugas->kode_penjemputan.' ditandai gagal dengan alasan tercatat.');
    }

    public function riwayatPenjemputan(): View
    {
        $riwayatPenjemputan = PermintaanPenjemputan::with([
            'bankSampah',
            'petugas',
            'details.kategoriSampah',
        ])
            ->where('petugas_id', Auth::id())
            ->whereIn('status', ['selesai', 'dibatalkan'])
            ->latest('updated_at')
            ->get();

        $totalSelesai = $riwayatPenjemputan->where('status', 'selesai')->count();
        $totalGagal = $riwayatPenjemputan->where('status', 'dibatalkan')->count();

        return view('petugas.riwayat-penjemputan', compact(
            'riwayatPenjemputan',
            'totalSelesai',
            'totalGagal'
        ));
    }
}
