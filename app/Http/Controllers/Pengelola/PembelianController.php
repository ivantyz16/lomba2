<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\Pembelian;
use App\Models\RefundPembelian;
use App\Models\User;
use App\Services\PembelianStokService;
use App\Services\PetugasKetersediaanService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class PembelianController extends Controller
{
    // Menampilkan daftar pembelian mitra
    public function index(): View
    {
        $bankSampahId = auth()->user()->bank_sampah_id;
        abort_unless($bankSampahId, 403, 'Akun Pengelola belum terhubung ke Bank Sampah.');

        $pembelian = Pembelian::with([
            'mitra',
            'bankSampah',
            'petugas',
            'pembayaran',
            'refundTerbaru',
        ])
            ->where('bank_sampah_id', $bankSampahId)
            ->where(function (Builder $query): void {
                $query->whereIn('status', [
                    'menunggu_persetujuan',
                    'dibayar',
                    'disetujui',
                    'diproses',
                    'selesai',
                    'ditolak',
                ])->orWhereHas('pembayaran', function (Builder $paymentQuery): void {
                    $paymentQuery
                        ->where('gateway', 'manual')
                        ->whereIn('status', ['pending', 'menunggu_verifikasi']);
                });
            })
            ->latest()
            ->paginate(10);

        return view('pengelola.pembelian.index', compact('pembelian'));
    }

    // Menampilkan form penugasan petugas
    public function editPengiriman(int $id): View
    {
        $bankSampahId = auth()->user()->bank_sampah_id;
        abort_unless($bankSampahId, 403, 'Akun Pengelola belum terhubung ke Bank Sampah.');

        $pembelian = Pembelian::with([
            'mitra',
            'bankSampah',
            'pembayaran',
            'petugas',
            'detailPembelian.kategoriSampah',
        ])->where('bank_sampah_id', $bankSampahId)->findOrFail($id);

        // Pastikan sudah ada pembayaran berhasil
        $sudahDibayar = $pembelian->pembayaran()
            ->where('status', 'paid')
            ->whereNotNull('paid_at')
            ->exists();

        abort_unless($sudahDibayar, 403, 'Pembelian belum dibayar.');

        $petugas = User::where('role', 'petugas')
            ->whereRaw('LOWER(status) = ?', ['aktif'])
            ->where('status_petugas', PetugasKetersediaanService::TERSEDIA)
            ->where('bank_sampah_id', $pembelian->bank_sampah_id)
            ->orderBy('name')
            ->get();

        return view('pengelola.pembelian.create', compact(
            'pembelian',
            'petugas'
        ));
    }

    // Menyimpan penugasan petugas
    public function updatePengiriman(
        Request $request,
        int $id,
        PetugasKetersediaanService $ketersediaan,
        PembelianStokService $stokService,
    ): RedirectResponse {
        $bankSampahId = auth()->user()->bank_sampah_id;
        abort_unless($bankSampahId, 403, 'Akun Pengelola belum terhubung ke Bank Sampah.');

        $validated = $request->validate([
            'petugas_id' => ['required', 'exists:users,id'],
            'jadwal_pengiriman' => ['required', 'date'],
            'catatan_pengiriman' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($id, $bankSampahId, $validated, $ketersediaan, $stokService): void {
            $pembelian = Pembelian::where('bank_sampah_id', $bankSampahId)
                ->lockForUpdate()
                ->findOrFail($id);

            if (in_array($pembelian->status, ['selesai', 'dibatalkan', 'ditolak'], true)) {
                abort(422, 'Pembelian yang sudah selesai atau ditolak tidak dapat ditugaskan.');
            }

            $sudahDibayar = $pembelian->pembayaran()
                ->where('status', 'paid')
                ->whereNotNull('paid_at')
                ->exists();

            if (! $sudahDibayar) {
                abort(422, 'Pembayaran belum berhasil.');
            }

            $petugasLamaId = $pembelian->petugas_id;
            $petugasIds = array_values(array_unique(array_filter([
                $petugasLamaId,
                (int) $validated['petugas_id'],
            ])));
            $petugasTerkunci = User::whereIn('id', $petugasIds)
                ->orderBy('id')
                ->lockForUpdate()
                ->get()
                ->keyBy('id');
            $petugas = $petugasTerkunci->get((int) $validated['petugas_id']);

            if (
                ! $petugas
                || $petugas->role !== 'petugas'
                || strtolower($petugas->status) !== 'aktif'
                || (int) $petugas->bank_sampah_id !== (int) $pembelian->bank_sampah_id
            ) {
                abort(422, 'Petugas tidak valid untuk Bank Sampah ini.');
            }

            if ((int) $petugas->id !== (int) $petugasLamaId && ! $ketersediaan->isAvailable($petugas)) {
                abort(422, 'Petugas yang dipilih sedang bertugas atau tidak tersedia.');
            }

            if (in_array($pembelian->status, ['menunggu_persetujuan', 'dibayar'], true)) {
                abort_unless(
                    $stokService->approvePaidPurchase($pembelian, (int) auth()->id()),
                    422,
                    'Pembelian tidak lagi menunggu persetujuan.'
                );
            } elseif ($pembelian->status !== 'disetujui') {
                abort(422, 'Pembelian belum siap untuk penugasan.');
            }

            $pembelian->petugas_id = $petugas->id;
            $pembelian->jadwal_pengiriman = $validated['jadwal_pengiriman'];
            $pembelian->catatan_pengiriman = $validated['catatan_pengiriman'] ?? null;
            $pembelian->save();

            if ($petugasLamaId && (int) $petugasLamaId !== (int) $petugas->id) {
                $petugasLama = $petugasTerkunci->get($petugasLamaId);

                if ($petugasLama) {
                    $ketersediaan->synchronize($petugasLama);
                }
            }

            $ketersediaan->synchronize($petugas);
        });

        return redirect()
            ->route('pengelola.pembelian.index')
            ->with('success', 'Pembelian disetujui dan petugas berhasil ditugaskan.');
    }

    public function approveManualPayment(
        Pembelian $pembelian,
        PembelianStokService $stokService,
    ): RedirectResponse {
        abort_unless(
            (int) $pembelian->bank_sampah_id === (int) auth()->user()->bank_sampah_id,
            404
        );

        if (! $stokService->resolveManualPayment($pembelian->id, paid: true, actorId: (int) auth()->id())) {
            return back()->with('error', 'Pembayaran tunai tidak dapat diverifikasi. Pastikan uang sudah diterima dan statusnya masih menunggu.');
        }

        return redirect()
            ->route('pengelola.pembelian.index')
            ->with('success', 'Uang tunai diterima dan diverifikasi. Pesanan diteruskan untuk persetujuan.');
    }

    public function rejectManualPayment(
        Pembelian $pembelian,
        PembelianStokService $stokService,
    ): RedirectResponse {
        abort_unless(
            (int) $pembelian->bank_sampah_id === (int) auth()->user()->bank_sampah_id,
            404
        );

        if (! $stokService->resolveManualPayment($pembelian->id, paid: false, actorId: (int) auth()->id())) {
            return back()->with('error', 'Status pembayaran tunai sudah berubah dan tidak dapat dibatalkan.');
        }

        return redirect()
            ->route('pengelola.pembelian.index')
            ->with('success', 'Pembayaran tunai belum diterima. Pesanan dibatalkan dan stok dikembalikan.');
    }

    public function rejectPurchase(
        Request $request,
        Pembelian $pembelian,
        PembelianStokService $stokService,
    ): RedirectResponse {
        abort_unless(
            (int) $pembelian->bank_sampah_id === (int) auth()->user()->bank_sampah_id,
            404
        );

        $validated = $request->validate([
            'alasan_penolakan' => ['required', 'string', 'min:5', 'max:1000'],
        ], [
            'alasan_penolakan.required' => 'Alasan penolakan wajib diisi.',
            'alasan_penolakan.min' => 'Alasan penolakan minimal 5 karakter.',
        ]);

        $refund = $stokService->rejectPaidPurchase(
            purchaseId: $pembelian->id,
            rejectorId: (int) auth()->id(),
            alasanPenolakan: $validated['alasan_penolakan'],
        );

        if (! $refund) {
            return back()->with('error', 'Pembelian tidak lagi menunggu persetujuan atau pembayarannya belum lunas.');
        }

        $refundRequested = $refund->metode_refund === RefundPembelian::METODE_MIDTRANS_AUTO
            ? $stokService->requestGatewayRefund($refund, (int) auth()->id())
            : false;

        $message = $refund->metode_refund === RefundPembelian::METODE_MIDTRANS_AUTO
            ? ($refundRequested
                ? 'Pembelian ditolak. Permintaan pengembalian dana QRIS dikirim ke Midtrans.'
                : 'Pembelian ditolak. Refund otomatis Midtrans gagal atau tidak tersedia; dialihkan ke proses refund manual oleh Admin Desa.')
            : 'Pembelian ditolak. Pembayaran tunai ditandai menunggu pengembalian oleh Admin Desa.';

        return redirect()
            ->route('pengelola.pembelian.index')
            ->with('success', $message);
    }

    public function retryRefund(
        Pembelian $pembelian,
        PembelianStokService $stokService,
    ): RedirectResponse {
        abort_unless(
            (int) $pembelian->bank_sampah_id === (int) auth()->user()->bank_sampah_id,
            404
        );

        $refund = $pembelian->refundTerbaru;

        if (! $refund || $refund->metode_refund !== RefundPembelian::METODE_MIDTRANS_AUTO) {
            return back()->with('error', 'Transaksi ini tidak memiliki permintaan refund otomatis Midtrans.');
        }

        if ($refund->status === RefundPembelian::STATUS_REFUNDED) {
            return back()->with('info', 'Pengembalian dana untuk pesanan ini sudah selesai.');
        }

        $ok = $stokService->requestGatewayRefund($refund, (int) auth()->id());

        return redirect()
            ->route('pengelola.pembelian.index')
            ->with(
                $ok ? 'success' : 'error',
                $ok
                    ? 'Permintaan pengembalian dana QRIS berhasil dikirim ulang ke Midtrans.'
                    : 'Refund otomatis Midtrans gagal. Admin Desa dapat memproses refund manual.'
            );
    }
}
