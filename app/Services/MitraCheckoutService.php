<?php

namespace App\Services;

use App\Models\DetailPembelian;
use App\Models\MutasiStok;
use App\Models\PembayaranPembelian;
use App\Models\Pembelian;
use App\Models\StokSampah;
use App\Models\User;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\Client\ConnectionException;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Http;
use Illuminate\Validation\ValidationException;

class MitraCheckoutService
{
    public function __construct(private PendingPurchaseAvailability $pendingPurchaseAvailability) {}

    /**
     * @param  array<string, array{stock_id: int, bank_sampah_id: int, quantity: string}>  $cart
     * @return list<array{id: int, kode_pembelian: string, bank_name: string, total: int}>
     */
    public function createPurchases(User $mitra, array $cart, string $checkoutKey, string $paymentMethod): array
    {
        if (! in_array($paymentMethod, ['tunai', 'qris'], true)) {
            throw ValidationException::withMessages([
                'metode_pembayaran' => 'Pilih pembayaran Tunai atau QRIS.',
            ]);
        }

        return DB::transaction(function () use ($cart, $mitra, $checkoutKey, $paymentMethod): array {
            $stocks = $this->stocksForCart($cart);

            if ($stocks->count() !== count($cart)) {
                throw ValidationException::withMessages([
                    'items' => 'Ada material yang sudah tidak tersedia. Perbarui keranjang sebelum melanjutkan.',
                ]);
            }

            $itemsByBank = [];

            foreach ($cart as $stockId => $cartItem) {
                $stock = $stocks->get((int) $stockId);
                $category = $stock?->kategoriSampah;
                $bank = $stock?->bankSampah;
                $quantity = (float) $cartItem['quantity'];
                $price = (float) ($category?->hargaSampah?->harga_per_kg ?? 0);

                if (! $stock || ! $category || ! $bank || $category->status !== 'aktif' || $price <= 0) {
                    throw ValidationException::withMessages([
                        'items' => 'Ada material yang sudah tidak tersedia atau belum memiliki harga aktif.',
                    ]);
                }

                $itemsByBank[(int) $stock->bank_sampah_id][] = [
                    'stock' => $stock,
                    'category' => $category,
                    'quantity' => $quantity,
                    'price' => $price,
                ];
            }

            $codesByBank = collect(array_keys($itemsByBank))
                ->mapWithKeys(fn (int $bankId): array => [
                    $bankId => $this->purchaseCode($mitra, $checkoutKey, $bankId),
                ]);
            $existingPurchases = Pembelian::query()
                ->whereIn('kode_pembelian', $codesByBank->values())
                ->get()
                ->keyBy('kode_pembelian');

            if ($existingPurchases->isNotEmpty()) {
                if (
                    $existingPurchases->count() !== count($itemsByBank)
                    || $existingPurchases->contains(fn (Pembelian $purchase): bool => (int) $purchase->mitra_id !== (int) $mitra->id
                        || $purchase->metode_pembayaran !== $paymentMethod
                    )
                ) {
                    abort(409, 'Pengajuan checkout sebelumnya tidak dapat diproses ulang.');
                }

                return $existingPurchases
                    ->load('bankSampah')
                    ->map(fn (Pembelian $purchase): array => $this->purchaseResult($purchase))
                    ->values()
                    ->all();
            }

            $reservedQuantities = $this->pendingPurchaseAvailability->reservedQuantities($stocks);

            foreach ($itemsByBank as $bankItems) {
                foreach ($bankItems as $item) {
                    $stock = $item['stock'];
                    $availableQuantity = $this->pendingPurchaseAvailability->availableQuantity(
                        (int) $stock->bank_sampah_id,
                        (int) $stock->kategori_sampah_id,
                        (float) $stock->jumlah_tersedia,
                        $reservedQuantities,
                    );

                    if ($item['quantity'] > $availableQuantity) {
                        throw ValidationException::withMessages([
                            'items' => "Stok {$item['category']->nama_kategori} di {$stock->bankSampah->nama_bank} tidak mencukupi. Tersedia ".number_format($availableQuantity, 2, ',', '.').' '.$item['category']->satuan.'.',
                        ]);
                    }
                }
            }

            $results = [];

            foreach ($itemsByBank as $bankId => $bankItems) {
                $totalWeight = array_sum(array_column($bankItems, 'quantity'));
                $total = array_sum(array_map(
                    fn (array $item): int => (int) round($item['quantity'] * $item['price']),
                    $bankItems,
                ));
                $purchase = Pembelian::create([
                    'kode_pembelian' => $codesByBank->get($bankId),
                    'mitra_id' => $mitra->id,
                    'bank_sampah_id' => $bankId,
                    'tanggal_pengajuan' => now(),
                    'total_berat' => $totalWeight,
                    'total_harga' => $total,
                    'metode_pembayaran' => $paymentMethod,
                    'status' => 'menunggu_pembayaran',
                ]);

                foreach ($bankItems as $item) {
                    DetailPembelian::create([
                        'pembelian_id' => $purchase->id,
                        'kategori_sampah_id' => $item['category']->id,
                        'jumlah' => $item['quantity'],
                        'harga_per_kg' => $item['price'],
                        'subtotal' => (int) round($item['quantity'] * $item['price']),
                    ]);

                    $item['stock']->decrement('jumlah_tersedia', $item['quantity']);
                    $item['stock']->increment('jumlah_dipesan', $item['quantity']);

                    MutasiStok::create([
                        'bank_sampah_id' => $bankId,
                        'kategori_sampah_id' => $item['category']->id,
                        'jenis' => 'reservasi',
                        'jumlah' => $item['quantity'],
                        'referensi_tipe' => 'pembelian',
                        'referensi_id' => $purchase->id,
                        'keterangan' => 'Stok dicadangkan untuk menunggu pembayaran.',
                    ]);
                }

                PembayaranPembelian::create([
                    'pembelian_id' => $purchase->id,
                    'gateway' => $paymentMethod === 'qris' ? 'midtrans' : 'manual',
                    'gateway_order_id' => $purchase->kode_pembelian,
                    'metode_pembayaran' => $paymentMethod,
                    'nominal' => $total,
                    'status' => $paymentMethod === 'tunai' ? 'menunggu_verifikasi' : 'pending',
                ]);

                $results[] = [
                    'id' => (int) $purchase->id,
                    'kode_pembelian' => $purchase->kode_pembelian,
                    'bank_name' => $bankItems[0]['stock']->bankSampah->nama_bank,
                    'total' => $total,
                ];
            }

            return $results;
        }, attempts: 3);
    }

    /**
     * @param  list<array{id: int, kode_pembelian: string, bank_name: string, total: int}>  $purchaseResults
     */
    public function createQrisSessions(
        User $mitra,
        array $purchaseResults,
        PembelianStokService $stokService,
    ): void {
        $serverKey = config('midtrans.server_key');
        $snapUrl = config('midtrans.snap_url');

        if (! is_string($serverKey) || $serverKey === '' || ! is_string($snapUrl) || $snapUrl === '') {
            throw ValidationException::withMessages([
                'midtrans' => 'Gateway QRIS belum dikonfigurasi. Pilih Tunai atau hubungi pengelola.',
            ]);
        }

        $purchaseIds = collect($purchaseResults)->pluck('id')->all();
        $purchases = Pembelian::query()
            ->with(['detailPembelian.kategoriSampah', 'pembayaranPembelian'])
            ->where('mitra_id', $mitra->id)
            ->whereIn('id', $purchaseIds)
            ->get();

        foreach ($purchases as $purchase) {
            $payment = $purchase->pembayaranPembelian;

            if (! $payment || $payment->status !== 'pending' || $payment->gateway_transaction_id) {
                continue;
            }

            $itemDetails = $purchase->detailPembelian->map(fn (DetailPembelian $detail): array => [
                'id' => 'KAT-'.$detail->kategori_sampah_id,
                'price' => (int) $detail->subtotal,
                'quantity' => 1,
                'name' => substr(
                    $detail->kategoriSampah->nama_kategori.' ('.$detail->jumlah.' '.($detail->kategoriSampah->satuan ?? 'kg').')',
                    0,
                    50,
                ),
            ])->all();

            try {
                $response = Http::withBasicAuth($serverKey, '')
                    ->acceptJson()
                    ->timeout(30)
                    ->connectTimeout(15)
                    ->post($snapUrl, [
                        'transaction_details' => [
                            'order_id' => $payment->gateway_order_id,
                            'gross_amount' => (int) round((float) $payment->nominal),
                        ],
                        'enabled_payments' => ['other_qris'],
                        'item_details' => $itemDetails,
                        'customer_details' => [
                            'first_name' => $mitra->name,
                            'email' => $mitra->email,
                        ],
                        'callbacks' => [
                            'finish' => route('mitra.pembelian.pay', $purchase->id),
                        ],
                    ]);
            } catch (ConnectionException $exception) {
                report($exception);

                continue;
            }

            if ($response->clientError()) {
                $stokService->resolveGatewayPayment($purchase->id, paid: false);

                continue;
            }

            $snapData = $response->json();

            if ($response->failed() || empty($snapData['token']) || empty($snapData['redirect_url'])) {
                continue;
            }

            $payment->update([
                'gateway_transaction_id' => $snapData['token'],
                'payment_url' => $snapData['redirect_url'],
                'expired_at' => $snapData['expiry_time'] ?? null,
            ]);
        }
    }

    /**
     * @param  array<string, array{stock_id: int, bank_sampah_id: int, quantity: string}>  $cart
     * @return EloquentCollection<int, StokSampah>
     */
    private function stocksForCart(array $cart): EloquentCollection
    {
        return StokSampah::query()
            ->with(['kategoriSampah.hargaSampah', 'bankSampah'])
            ->whereKey(collect(array_keys($cart))->map(fn (string|int $stockId): int => (int) $stockId)->unique())
            ->orderBy('id')
            ->lockForUpdate()
            ->get()
            ->keyBy(fn (StokSampah $stock): int => (int) $stock->getKey());
    }

    private function purchaseCode(User $mitra, string $checkoutKey, int $bankId): string
    {
        $idempotencyHash = substr(hash('sha256', $mitra->id.'|'.$checkoutKey.'|'.$bankId), 0, 32);

        return 'PB-'.$idempotencyHash;
    }

    /**
     * @return array{id: int, kode_pembelian: string, bank_name: string, total: int}
     */
    private function purchaseResult(Pembelian $purchase): array
    {
        return [
            'id' => (int) $purchase->id,
            'kode_pembelian' => $purchase->kode_pembelian,
            'bank_name' => $purchase->bankSampah->nama_bank,
            'total' => (int) $purchase->total_harga,
        ];
    }
}
