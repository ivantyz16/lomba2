<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\PembelianAuditLog;
use App\Models\RefundPembelian;
use App\Services\PembelianStokService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;
use RuntimeException;

class RefundPembelianController extends Controller
{
    public function index(): View
    {
        $admin = Auth::user();
        abort_unless($admin?->desa_id, 403, 'Akun Admin belum terhubung ke Desa.');

        $baseQuery = RefundPembelian::query()
            ->whereHas('pembelian.bankSampah', fn (Builder $query) => $query->where('desa_id', $admin->desa_id));

        $refunds = (clone $baseQuery)
            ->with([
                'pembelian.mitra',
                'pembelian.bankSampah',
                'pembelian.ditolakOleh',
                'pembayaranPembelian',
                'diprosesOleh',
            ])
            ->latest()
            ->paginate(15);

        $auditLogs = PembelianAuditLog::query()
            ->with(['pembelian', 'user'])
            ->whereHas('pembelian.bankSampah', fn (Builder $query) => $query->where('desa_id', $admin->desa_id))
            ->latest('created_at')
            ->latest('id')
            ->limit(25)
            ->get();

        return view('admin.refund-pembelian.index', [
            'refunds' => $refunds,
            'auditLogs' => $auditLogs,
            'jumlahPending' => (clone $baseQuery)->whereIn('status', [
                RefundPembelian::STATUS_PENDING,
                RefundPembelian::STATUS_FAILED,
            ])->count(),
            'jumlahSelesai' => (clone $baseQuery)->where('status', RefundPembelian::STATUS_REFUNDED)->count(),
        ]);
    }

    public function show(RefundPembelian $refund): View
    {
        $admin = Auth::user();
        abort_unless($admin?->desa_id, 403, 'Akun Admin belum terhubung ke Desa.');

        $refund->load([
            'pembelian.mitra',
            'pembelian.bankSampah',
            'pembelian.ditolakOleh',
            'pembelian.detailPembelian.kategoriSampah',
            'pembelian.auditLogs.user',
            'pembayaranPembelian',
            'diprosesOleh',
        ]);

        abort_unless(
            (int) $refund->pembelian?->bankSampah?->desa_id === (int) $admin->desa_id,
            404
        );

        return view('admin.refund-pembelian.show', compact('refund'));
    }

    public function processManual(
        Request $request,
        RefundPembelian $refund,
        PembelianStokService $stokService,
    ): RedirectResponse {
        $admin = Auth::user();
        abort_unless($admin?->desa_id, 403, 'Akun Admin belum terhubung ke Desa.');

        $refund->loadMissing('pembelian.bankSampah', 'pembayaranPembelian');

        abort_unless(
            (int) $refund->pembelian?->bankSampah?->desa_id === (int) $admin->desa_id,
            404
        );

        $validated = $request->validate([
            'nominal' => ['required', 'numeric', 'gt:0'],
            'tanggal_pengembalian' => ['required', 'date'],
            'referensi_transaksi' => ['required', 'string', 'max:150'],
            'bukti_pengembalian' => ['required', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:2048'],
            'catatan' => ['nullable', 'string', 'max:1000'],
        ]);

        $buktiPath = $request->file('bukti_pengembalian')->store('bukti-refund', 'public');

        try {
            $stokService->processManualRefund(
                refundId: $refund->id,
                adminId: (int) $admin->id,
                nominal: (float) $validated['nominal'],
                referensiTransaksi: $validated['referensi_transaksi'],
                buktiPath: $buktiPath,
                tanggalPengembalian: $validated['tanggal_pengembalian'],
                catatan: $validated['catatan'] ?? null,
            );
        } catch (RuntimeException $exception) {
            return back()->withInput()->withErrors(['refund' => $exception->getMessage()]);
        }

        return redirect()
            ->route('admin.refund.show', $refund)
            ->with('success', 'Pengembalian dana manual berhasil dicatat dan status pembayaran diperbarui menjadi refunded.');
    }
}
