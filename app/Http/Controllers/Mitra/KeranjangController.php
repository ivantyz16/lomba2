<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Models\StokSampah;
use App\Services\PendingPurchaseAvailability;
use Illuminate\Database\Eloquent\Collection as EloquentCollection;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\ValidationException;

class KeranjangController extends Controller
{
    public function __construct(private PendingPurchaseAvailability $pendingPurchaseAvailability) {}

    public function index(Request $request): JsonResponse
    {
        return response()->json($this->cartPayload($request));
    }

    public function store(Request $request): JsonResponse
    {
        $validated = $request->validate([
            'stock_id' => ['required', 'integer', 'min:1', 'exists:stok_sampah,id'],
            'quantity' => ['required', 'numeric', 'decimal:0,2', 'gt:0'],
        ]);

        $stock = $this->availableProduct((int) $validated['stock_id']);
        $cart = $this->cartItems($request);
        $stockId = (string) $stock->getKey();
        $quantity = (float) $validated['quantity'];
        $existingQuantity = (float) ($cart[$stockId]['quantity'] ?? 0);
        $newQuantity = round($existingQuantity + $quantity, 2);

        if ($newQuantity > $this->availableQuantity($stock)) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah yang diminta melebihi stok tersedia.',
            ]);
        }

        $cart[$stockId] = [
            'stock_id' => (int) $stock->getKey(),
            'bank_sampah_id' => (int) $stock->bank_sampah_id,
            'quantity' => number_format($newQuantity, 2, '.', ''),
        ];

        $request->session()->put($this->sessionKey($request), $cart);
        $request->session()->forget($this->checkoutKey($request));

        return response()->json($this->cartPayload($request));
    }

    public function update(Request $request, StokSampah $stokSampah): JsonResponse
    {
        $validated = $request->validate([
            'quantity' => ['required', 'numeric', 'decimal:0,2', 'gt:0'],
        ]);

        $cart = $this->cartItems($request);
        $stockId = (string) $stokSampah->getKey();

        abort_unless(array_key_exists($stockId, $cart), 404);

        $stock = $this->availableProduct((int) $stokSampah->getKey());
        $quantity = (float) $validated['quantity'];

        if ($quantity > $this->availableQuantity($stock)) {
            throw ValidationException::withMessages([
                'quantity' => 'Jumlah yang diminta melebihi stok tersedia.',
            ]);
        }

        $cart[$stockId]['quantity'] = number_format($quantity, 2, '.', '');
        $request->session()->put($this->sessionKey($request), $cart);
        $request->session()->forget($this->checkoutKey($request));

        return response()->json($this->cartPayload($request));
    }

    public function destroy(Request $request, StokSampah $stokSampah): JsonResponse
    {
        $cart = $this->cartItems($request);
        $stockId = (string) $stokSampah->getKey();

        abort_unless(array_key_exists($stockId, $cart), 404);

        unset($cart[$stockId]);

        if ($cart === []) {
            $request->session()->forget($this->sessionKey($request));
        } else {
            $request->session()->put($this->sessionKey($request), $cart);
        }
        $request->session()->forget($this->checkoutKey($request));

        return response()->json($this->cartPayload($request));
    }

    /**
     * @return array{
     *     items: list<array{
     *         stock_id: int,
     *         category_name: string,
     *         bank_name: string,
     *         image_url: string|null,
     *         price_per_kg: float,
     *         quantity: string,
     *         available_stock: float,
     *         unit: string,
     *         subtotal: int,
     *         available: bool,
     *         can_adjust: bool,
     *         availability_message: string|null
     *     }>,
     *     item_count: int,
     *     total: int
     * }
     */
    private function cartPayload(Request $request): array
    {
        $cart = $this->cartItems($request);
        $stockIds = collect(array_keys($cart))
            ->map(fn (string|int $stockId): int => (int) $stockId)
            ->filter(fn (int $stockId): bool => $stockId > 0)
            ->unique()
            ->all();

        $stocks = $stockIds === []
            ? new EloquentCollection
            : StokSampah::query()
                ->with(['kategoriSampah.hargaSampah', 'bankSampah'])
                ->whereKey($stockIds)
                ->get()
                ->keyBy(fn (StokSampah $stock): int => (int) $stock->getKey());
        $reservedQuantities = $this->pendingPurchaseAvailability->reservedQuantities($stocks);

        $items = [];

        foreach ($cart as $stockId => $cartItem) {
            $stock = $stocks->get((int) $stockId);
            $quantity = (float) ($cartItem['quantity'] ?? 0);

            if (! $stock) {
                $items[] = [
                    'stock_id' => (int) $stockId,
                    'category_name' => 'Produk tidak tersedia',
                    'bank_name' => 'Bank Sampah tidak tersedia',
                    'image_url' => null,
                    'price_per_kg' => 0.0,
                    'quantity' => number_format($quantity, 2, '.', ''),
                    'available_stock' => 0.0,
                    'unit' => 'kg',
                    'subtotal' => 0,
                    'available' => false,
                    'can_adjust' => false,
                    'availability_message' => 'Produk sudah tidak tersedia. Hapus item ini dari keranjang.',
                ];

                continue;
            }

            $category = $stock->kategoriSampah;
            $bank = $stock->bankSampah;
            $price = (float) ($category?->hargaSampah?->harga_per_kg ?? 0);
            $availableStock = $this->pendingPurchaseAvailability->availableQuantity(
                (int) $stock->bank_sampah_id,
                (int) $stock->kategori_sampah_id,
                (float) $stock->jumlah_tersedia,
                $reservedQuantities,
            );
            $canAdjust = $category?->status === 'aktif' && $price > 0 && $availableStock > 0;
            $availabilityMessage = match (true) {
                ! $category || $category->status !== 'aktif' => 'Kategori produk sudah tidak aktif.',
                $price <= 0 => 'Harga produk belum tersedia.',
                $availableStock <= 0 => 'Stok produk habis.',
                $quantity > $availableStock => 'Stok tersisa '.number_format($availableStock, 2, ',', '.').' '.$category->satuan.'.',
                default => null,
            };

            $items[] = [
                'stock_id' => (int) $stock->getKey(),
                'category_name' => $category?->nama_kategori ?? 'Produk tidak tersedia',
                'bank_name' => $bank?->nama_bank ?? 'Bank Sampah tidak tersedia',
                'image_url' => $category?->gambar ? $category->gambar_url : null,
                'price_per_kg' => $price,
                'quantity' => number_format($quantity, 2, '.', ''),
                'available_stock' => $availableStock,
                'unit' => $category?->satuan ?? 'kg',
                'subtotal' => (int) round($quantity * $price),
                'available' => $availabilityMessage === null,
                'can_adjust' => $canAdjust,
                'availability_message' => $availabilityMessage,
            ];
        }

        return [
            'items' => $items,
            'item_count' => count($items),
            'total' => array_sum(array_column($items, 'subtotal')),
        ];
    }

    /**
     * @return array<string, array{stock_id: int, bank_sampah_id: int, quantity: string}>
     */
    private function cartItems(Request $request): array
    {
        return $request->session()->get($this->sessionKey($request), []);
    }

    private function sessionKey(Request $request): string
    {
        return 'mitra_cart.'.$request->user()->getAuthIdentifier();
    }

    private function checkoutKey(Request $request): string
    {
        return 'mitra_checkout_key.'.$request->user()->getAuthIdentifier();
    }

    private function availableProduct(int $stockId): StokSampah
    {
        $stock = StokSampah::query()
            ->with(['kategoriSampah.hargaSampah', 'bankSampah'])
            ->findOrFail($stockId);

        if (
            ! $stock->kategoriSampah ||
            $stock->kategoriSampah->status !== 'aktif' ||
            (float) $stock->jumlah_tersedia <= 0 ||
            ! $stock->kategoriSampah->hargaSampah
        ) {
            throw ValidationException::withMessages([
                'stock_id' => 'Produk ini tidak tersedia untuk dibeli.',
            ]);
        }

        return $stock;
    }

    private function availableQuantity(StokSampah $stock): float
    {
        $reservedQuantities = $this->pendingPurchaseAvailability->reservedQuantities(
            new EloquentCollection([$stock]),
        );

        return $this->pendingPurchaseAvailability->availableQuantity(
            (int) $stock->bank_sampah_id,
            (int) $stock->kategori_sampah_id,
            (float) $stock->jumlah_tersedia,
            $reservedQuantities,
        );
    }
}
