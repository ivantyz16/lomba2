<?php

namespace App\Http\Controllers;

use App\Models\Pembelian;
use App\Models\StokSampah;
use App\Models\User;
use App\Services\PendingPurchaseAvailability;
use App\Services\PetugasKetersediaanService;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class MitraController extends Controller
{
    public function index(PendingPurchaseAvailability $pendingPurchaseAvailability): View
    {
        $mitra = Auth::user();

        $rekomendasiSampah = StokSampah::with([
            'kategoriSampah.hargaSampah',
            'bankSampah',
        ])
            ->where('jumlah_tersedia', '>', 0)
            ->whereHas('kategoriSampah', fn ($q) => $q->where('status', 'aktif'))
            ->orderByDesc('jumlah_tersedia')
            ->take(8)
            ->get();

        $reservedQuantities = $pendingPurchaseAvailability->reservedQuantities($rekomendasiSampah);
        $rekomendasiSampah = $rekomendasiSampah
            ->map(function (StokSampah $stock) use ($pendingPurchaseAvailability, $reservedQuantities): StokSampah {
                $stock->setAttribute('jumlah_dapat_diajukan', $pendingPurchaseAvailability->availableQuantity(
                    (int) $stock->bank_sampah_id,
                    (int) $stock->kategori_sampah_id,
                    (float) $stock->jumlah_tersedia,
                    $reservedQuantities,
                ));

                return $stock;
            })
            ->filter(fn (StokSampah $stock): bool => (float) $stock->jumlah_dapat_diajukan > 0)
            ->values();

        $kategoriSampah = $rekomendasiSampah
            ->pluck('kategoriSampah')
            ->filter()
            ->unique('id')
            ->values();

        $bankSampah = $rekomendasiSampah
            ->pluck('bankSampah')
            ->filter()
            ->unique('id')
            ->values();

        $notifikasiPenolakan = $mitra->unreadNotifications()
            ->latest()
            ->take(5)
            ->get();

        return view('mitra.index', compact(
            'mitra',
            'rekomendasiSampah',
            'kategoriSampah',
            'bankSampah',
            'notifikasiPenolakan'
        ));
    }

    public function cekPengiriman(): View
    {
        $pembelian = Pembelian::with([
            'bankSampah',
            'petugas',
            'pembayaranPembelian',
            'refundTerbaru',
        ])
            ->where('mitra_id', auth()->id())
            ->latest()
            ->paginate(10);

        return view('mitra.pengiriman', compact('pembelian'));
    }

    public function detailPengiriman(int $id): View
    {
        $pembelian = Pembelian::with([
            'bankSampah',
            'mitra.Mitra',
            'petugas',
            'detailPembelian.kategoriSampah',
            'pembayaranPembelian',
            'refundTerbaru',
            'ditolakOleh',
        ])
            ->where('mitra_id', auth()->id())
            ->findOrFail($id);

        return view('mitra.pengiriman-detail', compact('pembelian'));
    }

    public function konfirmasiPengiriman(
        int $id,
        PetugasKetersediaanService $ketersediaan
    ): RedirectResponse {
        DB::transaction(function () use ($id, $ketersediaan): void {

            $pembelian = Pembelian::where('mitra_id', auth()->id())
                ->lockForUpdate()
                ->findOrFail($id);

            // Cegah konfirmasi dua kali
            if ($pembelian->status === 'selesai') {
                abort(422, 'Pembelian sudah dikonfirmasi.');
            }

            // Pastikan pengiriman sudah terkirim
            if (
                $pembelian->status_pengiriman !== 'terkirim' ||
                ! $pembelian->foto_bukti_pengiriman
            ) {
                abort(422, 'Pengiriman belum memenuhi syarat konfirmasi.');
            }

            // Pastikan pembayaran berhasil
            $pembayaran = $pembelian->pembayaranPembelian;

            if (
                ! $pembayaran ||
                $pembayaran->status !== 'paid' ||
                ! $pembayaran->paid_at
            ) {
                abort(422, 'Pembayaran belum berhasil.');
            }

            $pembelian->update([
                'status' => 'selesai',
                'selesai_at' => Carbon::now(),
            ]);

            if ($pembelian->petugas_id) {
                $petugas = User::whereKey($pembelian->petugas_id)
                    ->lockForUpdate()
                    ->firstOrFail();
                $ketersediaan->synchronize($petugas);
            }
        });

        return redirect()
            ->route('mitra.pengiriman.detail', $id)
            ->with('success', 'Barang berhasil dikonfirmasi.');
    }
}
