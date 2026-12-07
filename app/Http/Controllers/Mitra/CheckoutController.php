<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\StokSampah;
use App\Models\User;
use App\Services\MitraCheckoutService;
use App\Services\PembelianStokService;
use App\Services\PendingPurchaseAvailability;
use Illuminate\Contracts\View\View;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    public function __construct(private PendingPurchaseAvailability $pendingPurchaseAvailability) {}

    public function index(Request $request, bool $paymentSelection = false): View
    {
        $mitra = $request->user();
        $cart = $this->cartItems($request);
        $stocks = $this->stocksForCart($cart);
        $reservedQuantities = $this->pendingPurchaseAvailability->reservedQuantities($stocks);
        $groups = [];
        $checkoutReady = $cart !== [];

        foreach ($cart as $stockId => $cartItem) {
            $stock = $stocks->get((int) $stockId);
            $quantity = (float) $cartItem['quantity'];
            $category = $stock?->kategoriSampah;
            $bank = $stock?->bankSampah;
            $price = (float) ($category?->hargaSampah?->harga_per_kg ?? 0);
            $availableQuantity = $stock
                ? $this->pendingPurchaseAvailability->availableQuantity(
                    (int) $stock->bank_sampah_id,
                    (int) $stock->kategori_sampah_id,
                    (float) $stock->jumlah_tersedia,
                    $reservedQuantities,
                )
                : 0;
            $isAvailable = $stock !== null
                && $category?->status === 'aktif'
                && $price > 0
                && $quantity <= $availableQuantity;
            $bankId = $stock ? (int) $stock->bank_sampah_id : 0;
            $bankName = $bank?->nama_bank ?? 'Bank Sampah tidak tersedia';

            if (! isset($groups[$bankId])) {
                $groups[$bankId] = [
                    'bank_name' => $bankName,
                    'items' => [],
                    'total_weight' => 0.0,
                    'total' => 0,
                ];
            }

            $subtotal = (int) round($quantity * $price);
            $groups[$bankId]['items'][] = [
                'stock_id' => (int) $stockId,
                'category_name' => $category?->nama_kategori ?? 'Produk tidak tersedia',
                'image_url' => $category?->gambar ? $category->gambar_url : null,
                'unit' => $category?->satuan ?? 'kg',
                'quantity' => $quantity,
                'available_quantity' => $availableQuantity,
                'price_per_kg' => $price,
                'subtotal' => $subtotal,
                'is_available' => $isAvailable,
                'availability_message' => $this->availabilityMessage(
                    $stock !== null,
                    $category?->status === 'aktif',
                    $price,
                    $quantity,
                    $availableQuantity,
                    $category?->satuan ?? 'kg',
                ),
            ];
            $groups[$bankId]['total_weight'] += $quantity;
            $groups[$bankId]['total'] += $subtotal;
            $checkoutReady = $checkoutReady && $isAvailable;
        }

        $checkoutKey = null;

        if ($cart !== []) {
            $checkoutKey = $request->session()->get($this->checkoutSessionKey($mitra));

            if (! is_string($checkoutKey) || ! Str::isUuid($checkoutKey)) {
                $checkoutKey = (string) Str::uuid();
                $request->session()->put($this->checkoutSessionKey($mitra), $checkoutKey);
            }
        }

        return view('mitra.checkout', [
            'mitra' => $mitra,
            'groups' => $groups,
            'totalWeight' => collect($groups)->sum('total_weight'),
            'total' => collect($groups)->sum('total'),
            'checkoutReady' => $checkoutReady,
            'checkoutKey' => $checkoutKey,
            'paymentSelection' => $paymentSelection,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'checkout_key' => ['required', 'uuid'],
        ]);

        $this->assertCheckoutKey($request, $validated['checkout_key']);
        $this->assertCartIsNotEmpty($request);

        $request->session()->put($this->pendingCheckoutSessionKey($request->user()), $validated['checkout_key']);

        return redirect()
            ->route('mitra.checkout.payment');
    }

    public function payment(Request $request): View|RedirectResponse
    {
        $checkoutKey = $request->session()->get($this->pendingCheckoutSessionKey($request->user()));

        if (! is_string($checkoutKey) || ! Str::isUuid($checkoutKey)) {
            return redirect()->route('mitra.checkout.index');
        }

        try {
            $this->assertCheckoutKey($request, $checkoutKey);
            $this->assertCartIsNotEmpty($request);
        } catch (ValidationException) {
            $request->session()->forget($this->pendingCheckoutSessionKey($request->user()));

            return redirect()->route('mitra.checkout.index')
                ->withErrors(['checkout_key' => 'Keranjang berubah. Periksa kembali sebelum memilih pembayaran.']);
        }

        return $this->index($request, paymentSelection: true);
    }

    public function storePayment(
        Request $request,
        MitraCheckoutService $checkoutService,
        PembelianStokService $stokService,
    ): RedirectResponse {
        $validated = $request->validate([
            'checkout_key' => ['required', 'uuid'],
            'metode_pembayaran' => ['required', 'in:tunai,qris'],
        ]);
        $mitra = $request->user();
        $pendingCheckoutKey = $request->session()->get($this->pendingCheckoutSessionKey($mitra));

        $this->assertCheckoutKey($request, $validated['checkout_key']);

        if (! is_string($pendingCheckoutKey) || ! hash_equals($pendingCheckoutKey, $validated['checkout_key'])) {
            throw ValidationException::withMessages([
                'checkout_key' => 'Sesi pemilihan pembayaran sudah berakhir. Ulangi checkout.',
            ]);
        }

        if ($validated['metode_pembayaran'] === 'qris' && empty(config('midtrans.server_key'))) {
            throw ValidationException::withMessages([
                'metode_pembayaran' => 'QRIS belum tersedia. Pilih Tunai atau hubungi pengelola.',
            ]);
        }

        $cart = $this->cartItems($request);

        if ($cart === []) {
            throw ValidationException::withMessages([
                'items' => 'Keranjang kosong. Tambahkan material sebelum melanjutkan.',
            ]);
        }

        $purchaseResults = $checkoutService->createPurchases(
            $mitra,
            $cart,
            $validated['checkout_key'],
            $validated['metode_pembayaran'],
        );

        if ($validated['metode_pembayaran'] === 'qris') {
            $checkoutService->createQrisSessions($mitra, $purchaseResults, $stokService);
        }

        $purchaseIds = collect($purchaseResults)->pluck('id')->all();
        $request->session()->forget($this->cartSessionKey($mitra));
        $request->session()->forget($this->checkoutSessionKey($mitra));
        $request->session()->forget($this->pendingCheckoutSessionKey($mitra));

        return redirect()
            ->route('mitra.pembelian.pay', $purchaseIds[0])
            ->with('checkoutPaymentIds', $purchaseIds);
    }

    private function assertCheckoutKey(Request $request, string $checkoutKey): void
    {
        $expectedCheckoutKey = $request->session()->get($this->checkoutSessionKey($request->user()));

        if (! is_string($expectedCheckoutKey) || ! hash_equals($expectedCheckoutKey, $checkoutKey)) {
            throw ValidationException::withMessages([
                'checkout_key' => 'Keranjang berubah atau sesi checkout sudah berakhir. Muat ulang halaman checkout.',
            ]);
        }
    }

    private function assertCartIsNotEmpty(Request $request): void
    {
        if ($this->cartItems($request) === []) {
            throw ValidationException::withMessages([
                'items' => 'Keranjang kosong. Tambahkan material sebelum melanjutkan.',
            ]);
        }
    }

    /**
     * @param  array<string, array{stock_id: int, bank_sampah_id: int, quantity: string}>  $cart
     * @return EloquentCollection<int, StokSampah>
     */
    private function stocksForCart(array $cart): EloquentCollection
    {
        $stockIds = collect(array_keys($cart))
            ->map(fn (string|int $stockId): int => (int) $stockId)
            ->unique()
            ->values();

        if ($stockIds->isEmpty()) {
            return new EloquentCollection;
        }

        return StokSampah::query()
            ->with(['kategoriSampah.hargaSampah', 'bankSampah'])
            ->whereKey($stockIds)
            ->orderBy('id')
            ->get()
            ->keyBy(fn (StokSampah $stock): int => (int) $stock->getKey());
    }

    /**
     * @return array<string, array{stock_id: int, bank_sampah_id: int, quantity: string}>
     */
    private function cartItems(Request $request): array
    {
        $cart = $request->session()->get($this->cartSessionKey($request->user()), []);

        if (! is_array($cart)) {
            throw ValidationException::withMessages([
                'items' => 'Data keranjang tidak valid. Muat ulang keranjang sebelum melanjutkan.',
            ]);
        }

        foreach ($cart as $stockId => $item) {
            $quantity = is_array($item) ? ($item['quantity'] ?? null) : null;

            if (
                ! ctype_digit((string) $stockId)
                || ! is_array($item)
                || (int) ($item['stock_id'] ?? 0) !== (int) $stockId
                || ! is_numeric($quantity)
                || (float) $quantity <= 0
                || round((float) $quantity, 2) !== (float) $quantity
            ) {
                throw ValidationException::withMessages([
                    'items' => 'Data keranjang tidak valid. Perbarui keranjang sebelum melanjutkan.',
                ]);
            }
        }

        return $cart;
    }

    private function availabilityMessage(
        bool $stockExists,
        bool $categoryIsActive,
        float $price,
        float $quantity,
        float $availableQuantity,
        string $unit,
    ): ?string {
        return match (true) {
            ! $stockExists => 'Produk sudah tidak tersedia. Hapus item ini dari keranjang.',
            ! $categoryIsActive => 'Kategori produk sudah tidak aktif.',
            $price <= 0 => 'Harga produk belum tersedia.',
            $quantity > $availableQuantity => 'Stok yang dapat diajukan saat ini '.number_format($availableQuantity, 2, ',', '.').' '.$unit.'.',
            default => null,
        };
    }

    private function cartSessionKey(User $mitra): string
    {
        return 'mitra_cart.'.$mitra->getAuthIdentifier();
    }

    private function checkoutSessionKey(User $mitra): string
    {
        return 'mitra_checkout_key.'.$mitra->getAuthIdentifier();
    }

    private function pendingCheckoutSessionKey(User $mitra): string
    {
        return 'mitra_checkout_pending_key.'.$mitra->getAuthIdentifier();
    }
}
