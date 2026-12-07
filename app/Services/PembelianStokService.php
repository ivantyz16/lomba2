<?php

namespace App\Services;

use App\Models\DetailPembelian;
use App\Models\MutasiStok;
use App\Models\PembayaranPembelian;
use App\Models\Pembelian;
use App\Models\PembelianAuditLog;
use App\Models\RefundPembelian;
use App\Models\StokSampah;
use App\Notifications\PembelianDitolakNotification;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use RuntimeException;

class PembelianStokService
{
    public function resolveGatewayPayment(
        int $purchaseId,
        bool $paid,
        bool $expired = false,
        ?string $gatewayTransactionId = null,
        ?array $auditMetadata = null,
    ): bool {
        return DB::transaction(function () use (
            $purchaseId,
            $paid,
            $expired,
            $gatewayTransactionId,
            $auditMetadata,
        ): bool {
            $purchase = Pembelian::with('detailPembelian')
                ->lockForUpdate()
                ->findOrFail($purchaseId);
            $payment = PembayaranPembelian::where('pembelian_id', $purchase->id)
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            if (
                ! $payment
                || $payment->gateway !== 'midtrans'
                || $payment->status !== PembayaranPembelian::STATUS_PENDING
                || ! in_array($purchase->status, [
                    Pembelian::STATUS_MENUNGGU,
                    Pembelian::STATUS_MENUNGGU_PEMBAYARAN,
                    Pembelian::STATUS_MENUNGGU_VERIFIKASI,
                ], true)
            ) {
                return false;
            }

            if ($gatewayTransactionId && empty($payment->gateway_transaction_id)) {
                $payment->gateway_transaction_id = $gatewayTransactionId;
            }

            $this->resolveLockedPayment($purchase, $payment, $paid, $expired, null, $auditMetadata);

            return true;
        }, attempts: 3);
    }

    public function resolveManualPayment(int $purchaseId, bool $paid, ?int $actorId = null): bool
    {
        return DB::transaction(function () use ($purchaseId, $paid, $actorId): bool {
            $purchase = Pembelian::with('detailPembelian')
                ->lockForUpdate()
                ->findOrFail($purchaseId);
            $payment = PembayaranPembelian::where('pembelian_id', $purchase->id)
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            if (
                ! $payment
                || $payment->gateway !== 'manual'
                || $payment->metode_pembayaran !== 'tunai'
                || ! in_array($payment->status, [
                    PembayaranPembelian::STATUS_PENDING,
                    PembayaranPembelian::STATUS_MENUNGGU_VERIFIKASI,
                ], true)
                || ! in_array($purchase->status, [
                    Pembelian::STATUS_MENUNGGU,
                    Pembelian::STATUS_MENUNGGU_PEMBAYARAN,
                    Pembelian::STATUS_MENUNGGU_VERIFIKASI,
                ], true)
            ) {
                return false;
            }

            $this->resolveLockedPayment($purchase, $payment, $paid, false, $actorId);

            return true;
        }, attempts: 3);
    }

    /**
     * The caller must hold a row lock on the purchase and run inside its transaction.
     */
    public function approvePaidPurchase(Pembelian $purchase, int $approverId): bool
    {
        if (in_array($purchase->status, [
            Pembelian::STATUS_DISETUJUI,
            Pembelian::STATUS_DITOLAK,
            Pembelian::STATUS_DIBATALKAN,
            Pembelian::STATUS_SELESAI,
        ], true)) {
            return false;
        }

        if (! in_array($purchase->status, [
            Pembelian::STATUS_MENUNGGU_PERSETUJUAN,
            Pembelian::STATUS_DIBAYAR,
        ], true)) {
            return false;
        }

        $payment = PembayaranPembelian::where('pembelian_id', $purchase->id)
            ->orderByDesc('id')
            ->lockForUpdate()
            ->first();

        if (! $payment || ! $payment->isPaid()) {
            return false;
        }

        $previousPurchaseStatus = $purchase->status;

        if ($purchase->status === Pembelian::STATUS_MENUNGGU_PERSETUJUAN) {
            $purchase->loadMissing('detailPembelian');
            $details = $purchase->detailPembelian;

            if ($details->isEmpty()) {
                throw new RuntimeException('Detail pembelian tidak ditemukan saat persetujuan.');
            }

            $quantities = $details
                ->groupBy('kategori_sampah_id')
                ->map(fn ($categoryDetails) => (float) $categoryDetails->sum('jumlah'));
            $stocks = StokSampah::query()
                ->where('bank_sampah_id', $purchase->bank_sampah_id)
                ->whereIn('kategori_sampah_id', $quantities->keys())
                ->orderBy('kategori_sampah_id')
                ->lockForUpdate()
                ->get()
                ->keyBy('kategori_sampah_id');

            foreach ($quantities as $categoryId => $quantity) {
                $stock = $stocks->get($categoryId);

                if (! $stock || (float) $stock->jumlah_dipesan < $quantity) {
                    throw new RuntimeException('Cadangan stok pembelian tidak ditemukan atau tidak mencukupi.');
                }
            }

            foreach ($quantities as $categoryId => $quantity) {
                $stocks->get($categoryId)->decrement('jumlah_dipesan', $quantity);
            }

            foreach ($details as $detail) {
                MutasiStok::create([
                    'bank_sampah_id' => $purchase->bank_sampah_id,
                    'kategori_sampah_id' => $detail->kategori_sampah_id,
                    'jenis' => 'keluar',
                    'jumlah' => $detail->jumlah,
                    'referensi_tipe' => 'pembelian',
                    'referensi_id' => $purchase->id,
                    'keterangan' => 'Stok dikeluarkan setelah pembelian disetujui.',
                ]);
            }
        }

        $purchase->update([
            'status' => Pembelian::STATUS_DISETUJUI,
            'disetujui_oleh' => $approverId,
            'disetujui_at' => now(),
        ]);

        $this->recordAuditLog(
            purchase: $purchase,
            payment: $payment,
            userId: $approverId,
            action: 'pesanan_disetujui',
            prevPurchaseStatus: $previousPurchaseStatus,
            nextPurchaseStatus: Pembelian::STATUS_DISETUJUI,
            prevPaymentStatus: $payment->status,
            nextPaymentStatus: $payment->status,
        );

        return true;
    }

    public function rejectPaidPurchase(
        int $purchaseId,
        int $rejectorId,
        string $alasanPenolakan,
    ): ?RefundPembelian {
        $alasan = trim($alasanPenolakan);

        if ($alasan === '') {
            throw new RuntimeException('Alasan penolakan wajib diisi.');
        }

        return DB::transaction(function () use ($purchaseId, $rejectorId, $alasan): ?RefundPembelian {
            $purchase = Pembelian::with(['detailPembelian', 'mitra'])
                ->lockForUpdate()
                ->findOrFail($purchaseId);

            if ($purchase->status === Pembelian::STATUS_DITOLAK) {
                return RefundPembelian::where('pembelian_id', $purchase->id)
                    ->whereIn('status', [RefundPembelian::STATUS_PENDING, RefundPembelian::STATUS_FAILED])
                    ->orderByDesc('id')
                    ->lockForUpdate()
                    ->first();
            }

            if (! in_array($purchase->status, [
                Pembelian::STATUS_MENUNGGU_PERSETUJUAN,
                Pembelian::STATUS_DIBAYAR,
            ], true)) {
                return null;
            }

            $payment = PembayaranPembelian::where('pembelian_id', $purchase->id)
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            if (! $payment || ! $payment->isPaid()) {
                return null;
            }

            $details = $purchase->detailPembelian;

            if ($details->isEmpty()) {
                throw new RuntimeException('Detail pembelian tidak ditemukan saat penolakan.');
            }

            $quantities = $details
                ->groupBy('kategori_sampah_id')
                ->map(fn ($categoryDetails) => (float) $categoryDetails->sum('jumlah'));
            $stocks = StokSampah::query()
                ->where('bank_sampah_id', $purchase->bank_sampah_id)
                ->whereIn('kategori_sampah_id', $quantities->keys())
                ->orderBy('kategori_sampah_id')
                ->lockForUpdate()
                ->get()
                ->keyBy('kategori_sampah_id');

            foreach ($quantities as $categoryId => $quantity) {
                $stock = $stocks->get($categoryId);

                if (! $stock) {
                    throw new RuntimeException('Stok pembelian tidak ditemukan saat penolakan.');
                }

                if ($purchase->status === Pembelian::STATUS_MENUNGGU_PERSETUJUAN && (float) $stock->jumlah_dipesan < $quantity) {
                    throw new RuntimeException('Cadangan stok pembelian tidak mencukupi saat penolakan.');
                }
            }

            foreach ($quantities as $categoryId => $quantity) {
                $stock = $stocks->get($categoryId);

                if ($purchase->status === Pembelian::STATUS_MENUNGGU_PERSETUJUAN) {
                    $stock->decrement('jumlah_dipesan', $quantity);
                }

                $stock->increment('jumlah_tersedia', $quantity);
            }

            foreach ($details as $detail) {
                MutasiStok::create([
                    'bank_sampah_id' => $purchase->bank_sampah_id,
                    'kategori_sampah_id' => $detail->kategori_sampah_id,
                    'jenis' => 'masuk',
                    'jumlah' => $detail->jumlah,
                    'referensi_tipe' => 'pembelian',
                    'referensi_id' => $purchase->id,
                    'keterangan' => 'Cadangan stok dikembalikan karena pembelian ditolak oleh Pengelola.',
                ]);
            }

            $prevPurchaseStatus = $purchase->status;
            $prevPaymentStatus = $payment->status;

            $payment->update(['status' => PembayaranPembelian::STATUS_REFUND_PENDING]);
            $purchase->update([
                'status' => Pembelian::STATUS_DITOLAK,
                'alasan_penolakan' => $alasan,
                'ditolak_oleh' => $rejectorId,
                'ditolak_at' => now(),
            ]);

            $refund = RefundPembelian::create([
                'pembelian_id' => $purchase->id,
                'pembayaran_pembelian_id' => $payment->id,
                'metode_refund' => $payment->gateway === 'midtrans'
                    ? RefundPembelian::METODE_MIDTRANS_AUTO
                    : RefundPembelian::METODE_MANUAL_ADMIN,
                'nominal' => $payment->nominal,
                'status' => RefundPembelian::STATUS_PENDING,
                'refund_key' => 'REFUND-'.$payment->gateway_order_id.'-'.$payment->id,
                'catatan' => $alasan,
            ]);

            $this->recordAuditLog(
                purchase: $purchase,
                payment: $payment,
                userId: $rejectorId,
                action: 'pesanan_ditolak',
                prevPurchaseStatus: $prevPurchaseStatus,
                nextPurchaseStatus: Pembelian::STATUS_DITOLAK,
                prevPaymentStatus: $prevPaymentStatus,
                nextPaymentStatus: PembayaranPembelian::STATUS_REFUND_PENDING,
                reason: $alasan,
                metadata: [
                    'refund_id' => $refund->id,
                    'nominal_refund' => (float) $refund->nominal,
                ],
            );

            $mitra = $purchase->mitra;
            if ($mitra) {
                DB::afterCommit(function () use ($mitra, $purchase, $alasan): void {
                    $mitra->notify(new PembelianDitolakNotification(
                        $purchase,
                        $alasan,
                        PembayaranPembelian::STATUS_REFUND_PENDING,
                    ));
                });
            }

            return $refund;
        }, attempts: 3);
    }

    public function requestGatewayRefund(RefundPembelian $refund, ?int $actorId = null): bool
    {
        $locked = DB::transaction(function () use ($refund): ?array {
            $lockedRefund = RefundPembelian::lockForUpdate()->find($refund->id);

            if (! $lockedRefund || $lockedRefund->status === RefundPembelian::STATUS_REFUNDED) {
                return null;
            }

            $payment = PembayaranPembelian::lockForUpdate()->find($lockedRefund->pembayaran_pembelian_id);
            $purchase = Pembelian::lockForUpdate()->find($lockedRefund->pembelian_id);

            if (
                ! $payment
                || ! $purchase
                || $payment->gateway !== 'midtrans'
                || $purchase->status !== Pembelian::STATUS_DITOLAK
                || ! in_array($payment->status, [
                    PembayaranPembelian::STATUS_REFUND_PENDING,
                    PembayaranPembelian::STATUS_REFUND_FAILED,
                ], true)
            ) {
                return null;
            }

            return [
                'refund' => $lockedRefund,
                'payment' => $payment,
                'purchase' => $purchase,
            ];
        }, attempts: 3);

        if (! $locked) {
            return false;
        }

        /** @var RefundPembelian $lockedRefund */
        $lockedRefund = $locked['refund'];
        /** @var PembayaranPembelian $payment */
        $payment = $locked['payment'];

        $serverKey = config('midtrans.server_key');

        if (! is_string($serverKey) || $serverKey === '') {
            $this->markGatewayRefundFailed($lockedRefund->id, 'Server Key Midtrans belum dikonfigurasi.', null, $actorId);

            return false;
        }

        $baseUrl = config('midtrans.is_production')
            ? 'https://api.midtrans.com/v2/'
            : 'https://api.sandbox.midtrans.com/v2/';

        $refundKey = $lockedRefund->refund_key ?: 'REFUND-'.$payment->gateway_order_id.'-'.$payment->id;

        try {
            $response = Http::withBasicAuth($serverKey, '')
                ->acceptJson()
                ->timeout(30)
                ->connectTimeout(15)
                ->post($baseUrl.$payment->gateway_order_id.'/refund', [
                    'refund_key' => $refundKey,
                    'amount' => (int) round((float) $lockedRefund->nominal),
                    'reason' => 'Pembelian ditolak oleh Pengelola.',
                ]);
        } catch (ConnectionException $exception) {
            report($exception);
            $this->markGatewayRefundFailed(
                $lockedRefund->id,
                'Koneksi ke Midtrans gagal saat memproses refund: '.$exception->getMessage(),
                null,
                $actorId,
            );

            return false;
        }

        $responseData = $response->json();

        if (! $response->successful()) {
            $errorMessage = is_array($responseData)
                ? ($responseData['status_message'] ?? $responseData['error_messages'][0] ?? $response->body())
                : $response->body();

            $this->markGatewayRefundFailed(
                $lockedRefund->id,
                'Midtrans menolak/tidak mendukung refund otomatis: '.$errorMessage,
                is_array($responseData) ? $responseData : ['raw' => $response->body(), 'status' => $response->status()],
                $actorId,
            );

            return false;
        }

        $isImmediatelyRefunded = is_array($responseData)
            && ($responseData['transaction_status'] ?? null) === 'refund'
            && isset($responseData['refund_amount'])
            && (int) round((float) $responseData['refund_amount'] * 100) >= (int) round((float) $payment->nominal * 100);

        if ($isImmediatelyRefunded) {
            return $this->markGatewayRefunded(
                purchaseId: $payment->pembelian_id,
                refundAmount: (float) $responseData['refund_amount'],
                gatewayRefundId: (string) ($responseData['refund_key'] ?? $refundKey),
                gatewayResponse: $responseData,
                actorId: $actorId,
            );
        }

        DB::transaction(function () use ($lockedRefund, $payment, $responseData, $refundKey, $actorId): void {
            $freshRefund = RefundPembelian::lockForUpdate()->find($lockedRefund->id);
            $freshPayment = PembayaranPembelian::lockForUpdate()->find($payment->id);
            $freshPurchase = Pembelian::lockForUpdate()->find($payment->pembelian_id);

            if (! $freshRefund || ! $freshPayment || ! $freshPurchase) {
                return;
            }

            $freshRefund->update([
                'status' => RefundPembelian::STATUS_PENDING,
                'refund_key' => $refundKey,
                'gateway_response' => is_array($responseData) ? $responseData : null,
                'requested_at' => now(),
            ]);

            if ($freshPayment->status === PembayaranPembelian::STATUS_REFUND_FAILED) {
                $freshPayment->update(['status' => PembayaranPembelian::STATUS_REFUND_PENDING]);
            }

            $this->recordAuditLog(
                purchase: $freshPurchase,
                payment: $freshPayment,
                userId: $actorId,
                action: 'refund_diminta',
                prevPurchaseStatus: $freshPurchase->status,
                nextPurchaseStatus: $freshPurchase->status,
                prevPaymentStatus: $freshPayment->status,
                nextPaymentStatus: PembayaranPembelian::STATUS_REFUND_PENDING,
                metadata: [
                    'refund_id' => $freshRefund->id,
                    'refund_key' => $refundKey,
                ],
            );
        }, attempts: 3);

        return true;
    }

    public function markGatewayRefunded(
        int $purchaseId,
        ?float $refundAmount = null,
        ?string $gatewayRefundId = null,
        ?array $gatewayResponse = null,
        ?int $actorId = null,
    ): bool {
        return DB::transaction(function () use (
            $purchaseId,
            $refundAmount,
            $gatewayRefundId,
            $gatewayResponse,
            $actorId,
        ): bool {
            $purchase = Pembelian::lockForUpdate()->find($purchaseId);
            $payment = PembayaranPembelian::where('pembelian_id', $purchaseId)
                ->where('gateway', 'midtrans')
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            if (! $purchase || ! $payment) {
                return false;
            }

            if ($payment->status === PembayaranPembelian::STATUS_REFUNDED) {
                return false;
            }

            if (! in_array($payment->status, [
                PembayaranPembelian::STATUS_REFUND_PENDING,
                PembayaranPembelian::STATUS_REFUND_FAILED,
            ], true)) {
                return false;
            }

            if (
                $refundAmount !== null
                && (int) round($refundAmount * 100) < (int) round((float) $payment->nominal * 100)
            ) {
                return false;
            }

            $prevPaymentStatus = $payment->status;
            $payment->update(['status' => PembayaranPembelian::STATUS_REFUNDED]);

            $refund = RefundPembelian::where('pembayaran_pembelian_id', $payment->id)
                ->orderByDesc('id')
                ->lockForUpdate()
                ->first();

            if ($refund) {
                $refund->update([
                    'status' => RefundPembelian::STATUS_REFUNDED,
                    'gateway_refund_id' => $gatewayRefundId ?? $refund->gateway_refund_id,
                    'gateway_response' => $gatewayResponse ?? $refund->gateway_response,
                    'refunded_at' => now(),
                ]);
            }

            $this->recordAuditLog(
                purchase: $purchase,
                payment: $payment,
                userId: $actorId,
                action: 'refund_selesai',
                prevPurchaseStatus: $purchase->status,
                nextPurchaseStatus: $purchase->status,
                prevPaymentStatus: $prevPaymentStatus,
                nextPaymentStatus: PembayaranPembelian::STATUS_REFUNDED,
                metadata: array_filter([
                    'refund_id' => $refund?->id,
                    'gateway_refund_id' => $gatewayRefundId,
                    'refund_amount' => $refundAmount,
                ]),
            );

            return true;
        }, attempts: 3);
    }

    public function processManualRefund(
        int $refundId,
        int $adminId,
        float $nominal,
        string $referensiTransaksi,
        string $buktiPath,
        string $tanggalPengembalian,
        ?string $catatan = null,
    ): RefundPembelian {
        return DB::transaction(function () use (
            $refundId,
            $adminId,
            $nominal,
            $referensiTransaksi,
            $buktiPath,
            $tanggalPengembalian,
            $catatan,
        ): RefundPembelian {
            $refund = RefundPembelian::lockForUpdate()->findOrFail($refundId);
            $payment = PembayaranPembelian::lockForUpdate()->findOrFail($refund->pembayaran_pembelian_id);
            $purchase = Pembelian::lockForUpdate()->findOrFail($refund->pembelian_id);

            if ($purchase->status !== Pembelian::STATUS_DITOLAK) {
                throw new RuntimeException('Refund manual hanya dapat diproses untuk pembelian yang berstatus ditolak.');
            }

            if ($payment->status === PembayaranPembelian::STATUS_REFUNDED || $refund->status === RefundPembelian::STATUS_REFUNDED) {
                throw new RuntimeException('Pengembalian dana untuk transaksi ini sudah selesai dan tidak dapat diproses ulang.');
            }

            if (! in_array($payment->status, [
                PembayaranPembelian::STATUS_REFUND_PENDING,
                PembayaranPembelian::STATUS_REFUND_FAILED,
            ], true)) {
                throw new RuntimeException('Status pembayaran tidak valid untuk pengembalian dana.');
            }

            $nominalCents = (int) round($nominal * 100);
            $paymentCents = (int) round((float) $payment->nominal * 100);

            if ($nominalCents <= 0 || $nominalCents > $paymentCents) {
                throw new RuntimeException('Nominal pengembalian harus lebih besar dari 0 dan tidak boleh melebihi nominal pembayaran.');
            }

            $prevPaymentStatus = $payment->status;

            $refund->update([
                'metode_refund' => RefundPembelian::METODE_MANUAL_ADMIN,
                'nominal' => $nominal,
                'status' => RefundPembelian::STATUS_REFUNDED,
                'referensi_transaksi' => $referensiTransaksi,
                'bukti_pengembalian' => $buktiPath,
                'catatan' => $catatan ?: $refund->catatan,
                'diproses_oleh' => $adminId,
                'refunded_at' => $tanggalPengembalian,
            ]);

            $payment->update(['status' => PembayaranPembelian::STATUS_REFUNDED]);

            $this->recordAuditLog(
                purchase: $purchase,
                payment: $payment,
                userId: $adminId,
                action: 'refund_manual',
                prevPurchaseStatus: $purchase->status,
                nextPurchaseStatus: $purchase->status,
                prevPaymentStatus: $prevPaymentStatus,
                nextPaymentStatus: PembayaranPembelian::STATUS_REFUNDED,
                reason: $catatan,
                metadata: [
                    'refund_id' => $refund->id,
                    'nominal' => $nominal,
                    'referensi_transaksi' => $referensiTransaksi,
                    'bukti_pengembalian' => $buktiPath,
                ],
            );

            return $refund->fresh();
        }, attempts: 3);
    }

    private function markGatewayRefundFailed(
        int $refundId,
        string $reason,
        ?array $gatewayResponse,
        ?int $actorId = null,
    ): void {
        DB::transaction(function () use ($refundId, $reason, $gatewayResponse, $actorId): void {
            $refund = RefundPembelian::lockForUpdate()->find($refundId);

            if (! $refund || $refund->status === RefundPembelian::STATUS_REFUNDED) {
                return;
            }

            $payment = PembayaranPembelian::lockForUpdate()->find($refund->pembayaran_pembelian_id);
            $purchase = Pembelian::lockForUpdate()->find($refund->pembelian_id);

            if (! $payment || ! $purchase || $payment->status === PembayaranPembelian::STATUS_REFUNDED) {
                return;
            }

            $prevPaymentStatus = $payment->status;

            $refund->update([
                'status' => RefundPembelian::STATUS_FAILED,
                'catatan' => $reason,
                'gateway_response' => $gatewayResponse,
                'requested_at' => $refund->requested_at ?? now(),
            ]);

            $payment->update(['status' => PembayaranPembelian::STATUS_REFUND_FAILED]);

            $this->recordAuditLog(
                purchase: $purchase,
                payment: $payment,
                userId: $actorId,
                action: 'refund_gagal',
                prevPurchaseStatus: $purchase->status,
                nextPurchaseStatus: $purchase->status,
                prevPaymentStatus: $prevPaymentStatus,
                nextPaymentStatus: PembayaranPembelian::STATUS_REFUND_FAILED,
                reason: $reason,
                metadata: [
                    'refund_id' => $refund->id,
                ],
            );
        }, attempts: 3);
    }

    private function resolveLockedPayment(
        Pembelian $purchase,
        PembayaranPembelian $payment,
        bool $paid,
        bool $expired = false,
        ?int $actorId = null,
        ?array $auditMetadata = null,
    ): void {
        $details = $purchase->detailPembelian;

        if ($details->isEmpty()) {
            throw new RuntimeException('Detail pembelian tidak ditemukan saat menyelesaikan pembayaran.');
        }

        if (! $paid) {
            $this->releaseReservedStock($purchase, $details->all());
        }

        $prevPurchaseStatus = $purchase->status;
        $prevPaymentStatus = $payment->status;
        $nextPurchaseStatus = $paid ? Pembelian::STATUS_MENUNGGU_PERSETUJUAN : Pembelian::STATUS_DIBATALKAN;
        $nextPaymentStatus = $paid ? PembayaranPembelian::STATUS_PAID : PembayaranPembelian::STATUS_FAILED;

        $payment->update([
            'status' => $nextPaymentStatus,
            'paid_at' => $paid ? now() : null,
            'expired_at' => ! $paid && $expired ? now() : $payment->expired_at,
        ]);

        $purchase->update([
            'status' => $nextPurchaseStatus,
        ]);

        $this->recordAuditLog(
            purchase: $purchase,
            payment: $payment,
            userId: $actorId,
            action: $paid ? 'pembayaran_berhasil' : 'pembayaran_gagal',
            prevPurchaseStatus: $prevPurchaseStatus,
            nextPurchaseStatus: $nextPurchaseStatus,
            prevPaymentStatus: $prevPaymentStatus,
            nextPaymentStatus: $nextPaymentStatus,
            metadata: $auditMetadata,
        );
    }

    /**
     * @param  list<DetailPembelian>  $details
     */
    private function releaseReservedStock(Pembelian $purchase, array $details): void
    {
        $quantities = collect($details)
            ->groupBy('kategori_sampah_id')
            ->map(fn ($categoryDetails) => (float) $categoryDetails->sum('jumlah'));
        $stocks = StokSampah::query()
            ->where('bank_sampah_id', $purchase->bank_sampah_id)
            ->whereIn('kategori_sampah_id', $quantities->keys())
            ->orderBy('kategori_sampah_id')
            ->lockForUpdate()
            ->get()
            ->keyBy('kategori_sampah_id');

        foreach ($quantities as $categoryId => $quantity) {
            $stock = $stocks->get($categoryId);

            if (! $stock || (float) $stock->jumlah_dipesan < $quantity) {
                throw new RuntimeException('Cadangan stok pembelian tidak ditemukan atau tidak mencukupi.');
            }
        }

        foreach ($quantities as $categoryId => $quantity) {
            $stock = $stocks->get($categoryId);
            $stock->decrement('jumlah_dipesan', $quantity);
            $stock->increment('jumlah_tersedia', $quantity);
        }

        foreach ($details as $detail) {
            MutasiStok::create([
                'bank_sampah_id' => $purchase->bank_sampah_id,
                'kategori_sampah_id' => $detail->kategori_sampah_id,
                'jenis' => 'masuk',
                'jumlah' => $detail->jumlah,
                'referensi_tipe' => 'pembelian',
                'referensi_id' => $purchase->id,
                'keterangan' => 'Cadangan stok dikembalikan karena pembayaran gagal.',
            ]);
        }
    }

    /**
     * @param  array<string, mixed>|null  $metadata
     */
    private function recordAuditLog(
        Pembelian $purchase,
        ?PembayaranPembelian $payment,
        ?int $userId,
        string $action,
        ?string $prevPurchaseStatus,
        ?string $nextPurchaseStatus,
        ?string $prevPaymentStatus,
        ?string $nextPaymentStatus,
        ?string $reason = null,
        ?array $metadata = null,
    ): void {
        PembelianAuditLog::create([
            'pembelian_id' => $purchase->id,
            'pembayaran_pembelian_id' => $payment?->id,
            'user_id' => $userId,
            'jenis_tindakan' => $action,
            'status_pembelian_sebelum' => $prevPurchaseStatus,
            'status_pembelian_sesudah' => $nextPurchaseStatus,
            'status_pembayaran_sebelum' => $prevPaymentStatus,
            'status_pembayaran_sesudah' => $nextPaymentStatus,
            'alasan' => $reason,
            'metadata' => $metadata,
            'created_at' => now(),
        ]);
    }
}
