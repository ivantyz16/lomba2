<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\PermintaanPenjemputan;
use App\Models\User;
use App\Services\PetugasKetersediaanService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use RuntimeException;

class PetugasController extends Controller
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

        $canTakeTasks = $petugas->status_petugas === PetugasKetersediaanService::TERSEDIA
            && strtolower($petugas->status) === 'aktif';

        $pengajuanTersedia = PermintaanPenjemputan::with('masyarakat')
            ->where('bank_sampah_id', $petugas->bank_sampah_id)
            ->whereNull('petugas_id')
            ->where('status', 'menunggu')
            ->orderBy('jadwal_penjemputan')
            ->limit(5)
            ->get();

        $penjemputanAktif = PermintaanPenjemputan::with('masyarakat')
            ->where('petugas_id', $petugas->id)
            ->whereIn('status', ['dijadwalkan', 'dalam_perjalanan'])
            ->orderBy('jadwal_penjemputan')
            ->limit(5)
            ->get();

        $pengirimanAktif = Pembelian::with(['mitra', 'bankSampah'])
            ->where('petugas_id', $petugas->id)
            ->whereNotIn('status', ['selesai', 'dibatalkan', 'ditolak'])
            ->whereIn('status_pengiriman', ['menunggu', 'dalam_pengiriman', 'terkirim'])
            ->latest('jadwal_pengiriman')
            ->limit(5)
            ->get();

        $riwayatPenjemputan = PermintaanPenjemputan::with('masyarakat')
            ->where('petugas_id', $petugas->id)
            ->whereIn('status', ['selesai', 'dibatalkan'])
            ->latest('updated_at')
            ->limit(5)
            ->get();

        $riwayatPengiriman = Pembelian::with('mitra')
            ->where('petugas_id', $petugas->id)
            ->where('status', 'selesai')
            ->latest('updated_at')
            ->limit(5)
            ->get();

        return view('petugas.index', compact(
            'petugas',
            'canTakeTasks',
            'pengajuanTersedia',
            'penjemputanAktif',
            'pengirimanAktif',
            'riwayatPenjemputan',
            'riwayatPengiriman'
        ));
    }

    public function pengiriman(): View
    {
        $pembelian = Pembelian::with([
            'mitra',
            'bankSampah',
            'petugas',
        ])
            ->where('petugas_id', Auth::id())
            ->whereNotNull('jadwal_pengiriman')
            ->latest()
            ->paginate(10);

        return view('petugas.pengiriman', compact('pembelian'));
    }

    public function detailPengiriman(int $id): View
    {
        $pembelian = Pembelian::with([
            'mitra.Mitra',
            'bankSampah',
            'detailPembelian',
            'petugas',
        ])
            ->where('petugas_id', Auth::id())
            ->findOrFail($id);

        return view('petugas.pengiriman-detail', compact('pembelian'));
    }

    public function updatePengiriman(
        Request $request,
        int $id,
        PetugasKetersediaanService $ketersediaan
    ): RedirectResponse {
        $validated = $request->validate([
            'status_pengiriman' => [
                'required',
                Rule::in(['menunggu', 'dalam_pengiriman', 'terkirim']),
            ],
            'catatan_petugas' => ['nullable', 'string', 'max:1000'],
            'foto_bukti_pengiriman' => [
                'required_if:status_pengiriman,terkirim',
                'nullable',
                'image',
                'mimes:jpg,jpeg,png',
                'max:2048',
            ],
        ], [
            'foto_bukti_pengiriman.required_if' => 'Foto bukti pengiriman wajib diunggah ketika status terkirim.',
            'foto_bukti_pengiriman.image' => 'File harus berupa gambar.',
            'foto_bukti_pengiriman.mimes' => 'Format foto harus JPG, JPEG, atau PNG.',
            'foto_bukti_pengiriman.max' => 'Ukuran foto maksimal 2 MB.',
        ]);

        $fotoLama = null;
        $fotoBaru = null;

        if ($request->hasFile('foto_bukti_pengiriman')) {
            $fotoBaru = $request->file('foto_bukti_pengiriman')->store('bukti-pengiriman', 'public');

            if (! $fotoBaru) {
                throw new RuntimeException('Foto bukti pengiriman gagal disimpan.');
            }
        }

        try {
            DB::transaction(function () use (
                $validated,
                $id,
                &$fotoLama,
                $fotoBaru,
                $ketersediaan
            ): void {
                $pembelian = Pembelian::where('petugas_id', Auth::id())
                    ->lockForUpdate()
                    ->findOrFail($id);

                $petugas = User::whereKey(Auth::id())
                    ->lockForUpdate()
                    ->firstOrFail();

                if ($pembelian->status === 'selesai' || $pembelian->status === 'dibatalkan') {
                    abort(422, 'Tugas pengiriman ini sudah tidak aktif.');
                }

                $pembayaran = $pembelian->pembayaranPembelian;

                if (! $pembayaran || $pembayaran->status !== 'paid' || ! $pembayaran->paid_at) {
                    abort(403, 'Pembayaran belum berhasil.');
                }

                $statusSekarang = $pembelian->status_pengiriman;
                $statusBaru = $validated['status_pengiriman'];
                $alurStatus = [
                    'menunggu' => ['dalam_pengiriman'],
                    'dalam_pengiriman' => ['terkirim'],
                    'terkirim' => [],
                ];

                if (
                    $statusSekarang !== $statusBaru
                    && ! in_array($statusBaru, $alurStatus[$statusSekarang] ?? [], true)
                ) {
                    abort(422, 'Perubahan status pengiriman tidak valid.');
                }

                if ($fotoBaru) {
                    $fotoLama = $pembelian->foto_bukti_pengiriman;
                    $pembelian->foto_bukti_pengiriman = $fotoBaru;
                }

                if (array_key_exists('catatan_petugas', $validated)) {
                    $pembelian->catatan_pengiriman = $validated['catatan_petugas'];
                }

                $pembelian->status_pengiriman = $statusBaru;
                $pembelian->save();
                $ketersediaan->synchronize($petugas);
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

        return redirect()
            ->route('petugas.pengiriman.detail', $id)
            ->with('success', 'Status pengiriman berhasil diperbarui.');
    }
}
