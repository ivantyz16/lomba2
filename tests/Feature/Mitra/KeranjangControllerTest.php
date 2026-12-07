<?php

namespace Tests\Feature\Mitra;

use App\Models\BankSampah;
use App\Models\Desa;
use App\Models\DetailPembelian;
use App\Models\HargaSampah;
use App\Models\KategoriSampah;
use App\Models\Pembelian;
use App\Models\StokSampah;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class KeranjangControllerTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_cart_uses_database_price_and_persists_in_the_mitra_session(): void
    {
        $scenario = $this->createStockScenario();

        $this->actingAs($scenario['mitra'])
            ->postJson(route('mitra.cart.items.store'), [
                'stock_id' => $scenario['stock']->id,
                'quantity' => '2.00',
                'price_per_kg' => 1,
            ])
            ->assertOk()
            ->assertJsonPath('item_count', 1)
            ->assertJsonPath('total', 200)
            ->assertJsonPath('items.0.quantity', '2.00')
            ->assertJsonPath('items.0.price_per_kg', 100);

        $this->getJson(route('mitra.cart.index'))
            ->assertOk()
            ->assertJsonPath('items.0.category_name', 'Plastik')
            ->assertJsonPath('items.0.bank_name', 'Bank Sampah Uji')
            ->assertJsonPath('total', 200);

        $this->assertDatabaseHas('stok_sampah', [
            'id' => $scenario['stock']->id,
            'jumlah_tersedia' => 10,
            'jumlah_dipesan' => 0,
        ]);
    }

    public function test_cart_rejects_a_quantity_above_available_stock(): void
    {
        $scenario = $this->createStockScenario(availableStock: 1);

        $this->actingAs($scenario['mitra'])
            ->postJson(route('mitra.cart.items.store'), [
                'stock_id' => $scenario['stock']->id,
                'quantity' => '1.01',
            ])
            ->assertUnprocessable()
            ->assertJsonPath('errors.quantity.0', 'Jumlah yang diminta melebihi stok tersedia.');

        $this->getJson(route('mitra.cart.index'))
            ->assertOk()
            ->assertJsonPath('item_count', 0);

        $this->assertDatabaseHas('stok_sampah', [
            'id' => $scenario['stock']->id,
            'jumlah_tersedia' => 1,
            'jumlah_dipesan' => 0,
        ]);
    }

    public function test_cart_rechecks_stock_when_a_saved_quantity_is_updated(): void
    {
        $scenario = $this->createStockScenario();
        $this->actingAs($scenario['mitra'])
            ->postJson(route('mitra.cart.items.store'), [
                'stock_id' => $scenario['stock']->id,
                'quantity' => '2.00',
            ])
            ->assertOk();

        $scenario['stock']->update(['jumlah_tersedia' => 1]);

        $this->patchJson(route('mitra.cart.items.update', $scenario['stock']), [
            'quantity' => '1.50',
        ])
            ->assertUnprocessable()
            ->assertJsonPath('errors.quantity.0', 'Jumlah yang diminta melebihi stok tersedia.');

        $this->getJson(route('mitra.cart.index'))
            ->assertOk()
            ->assertJsonPath('items.0.quantity', '2.00')
            ->assertJsonPath('items.0.available', false);

        $this->assertDatabaseHas('stok_sampah', [
            'id' => $scenario['stock']->id,
            'jumlah_tersedia' => 1,
            'jumlah_dipesan' => 0,
        ]);
    }

    public function test_cart_counts_pending_purchases_against_available_stock(): void
    {
        $scenario = $this->createStockScenario();
        $purchase = Pembelian::create([
            'kode_pembelian' => 'PB-CART-PENDING-001',
            'mitra_id' => $scenario['mitra']->id,
            'bank_sampah_id' => $scenario['bank']->id,
            'tanggal_pengajuan' => now(),
            'total_berat' => 6,
            'total_harga' => 600,
            'metode_pembayaran' => 'belum_dipilih',
            'status' => 'menunggu',
        ]);
        DetailPembelian::create([
            'pembelian_id' => $purchase->id,
            'kategori_sampah_id' => $scenario['stock']->kategori_sampah_id,
            'jumlah' => 6,
            'harga_per_kg' => 100,
            'subtotal' => 600,
        ]);

        $this->actingAs($scenario['mitra'])
            ->postJson(route('mitra.cart.items.store'), [
                'stock_id' => $scenario['stock']->id,
                'quantity' => '5.00',
            ])
            ->assertUnprocessable()
            ->assertJsonPath('errors.quantity.0', 'Jumlah yang diminta melebihi stok tersedia.');

        $this->postJson(route('mitra.cart.items.store'), [
            'stock_id' => $scenario['stock']->id,
            'quantity' => '4.00',
        ])
            ->assertOk()
            ->assertJsonPath('items.0.available_stock', 4)
            ->assertJsonPath('items.0.available', true);

        $this->assertDatabaseHas('stok_sampah', [
            'id' => $scenario['stock']->id,
            'jumlah_tersedia' => 10,
            'jumlah_dipesan' => 0,
        ]);
    }

    public function test_cart_removes_an_item_without_changing_stock(): void
    {
        $scenario = $this->createStockScenario();
        $this->actingAs($scenario['mitra'])
            ->postJson(route('mitra.cart.items.store'), [
                'stock_id' => $scenario['stock']->id,
                'quantity' => '1.00',
            ])
            ->assertOk();

        $this->deleteJson(route('mitra.cart.items.destroy', $scenario['stock']))
            ->assertOk()
            ->assertJsonPath('items', [])
            ->assertJsonPath('item_count', 0)
            ->assertJsonPath('total', 0);

        $this->assertDatabaseHas('stok_sampah', [
            'id' => $scenario['stock']->id,
            'jumlah_tersedia' => 10,
            'jumlah_dipesan' => 0,
        ]);
    }

    public function test_cart_accepts_products_from_multiple_bank_sampah(): void
    {
        $scenario = $this->createStockScenario();

        $this->actingAs($scenario['mitra'])
            ->postJson(route('mitra.cart.items.store'), [
                'stock_id' => $scenario['stock']->id,
                'quantity' => '1.00',
            ])
            ->assertOk();

        $this->postJson(route('mitra.cart.items.store'), [
            'stock_id' => $scenario['other_stock']->id,
            'quantity' => '1.00',
        ])
            ->assertOk()
            ->assertJsonPath('item_count', 2)
            ->assertJsonPath('total', 200);

        $this->getJson(route('mitra.cart.index'))
            ->assertOk()
            ->assertJsonPath('item_count', 2)
            ->assertJsonPath('items.0.stock_id', $scenario['stock']->id)
            ->assertJsonPath('items.1.stock_id', $scenario['other_stock']->id);
    }

    public function test_only_mitra_can_read_the_cart(): void
    {
        $scenario = $this->createStockScenario();
        $masyarakat = User::factory()->create([
            'desa_id' => $scenario['desa']->id,
            'bank_sampah_id' => $scenario['bank']->id,
            'role' => 'masyarakat',
            'status' => 'aktif',
        ]);

        $this->actingAs($masyarakat)
            ->getJson(route('mitra.cart.index'))
            ->assertForbidden();
    }

    public function test_dashboard_renders_the_quantity_modal_and_cart_controls(): void
    {
        $scenario = $this->createStockScenario();

        $this->actingAs($scenario['mitra'])
            ->get(route('mitra.dashboard'))
            ->assertOk()
            ->assertSee('id="product-detail-quantity"', false)
            ->assertSee('Tambah ke Keranjang')
            ->assertSee('Batal')
            ->assertSee('id="cart-items-list"', false);
    }

    /**
     * @return array{
     *     desa: Desa,
     *     bank: BankSampah,
     *     mitra: User,
     *     stock: StokSampah,
     *     other_stock: StokSampah
     * }
     */
    private function createStockScenario(float $availableStock = 10): array
    {
        $desa = Desa::create([
            'nama_desa' => 'Desa Uji Keranjang',
            'kode_desa' => 'DS-KER',
            'kecamatan' => 'Kecamatan Uji',
            'kabupaten' => 'Kabupaten Uji',
            'provinsi' => 'Provinsi Uji',
        ]);
        $bank = BankSampah::create([
            'desa_id' => $desa->id,
            'nama_bank' => 'Bank Sampah Uji',
            'kode_bank' => 'BS-KER-001',
            'alamat' => 'Alamat Uji',
        ]);
        $otherBank = BankSampah::create([
            'desa_id' => $desa->id,
            'nama_bank' => 'Bank Sampah Uji Dua',
            'kode_bank' => 'BS-KER-002',
            'alamat' => 'Alamat Uji',
        ]);
        $mitra = User::factory()->create([
            'desa_id' => $desa->id,
            'bank_sampah_id' => $bank->id,
            'role' => 'mitra',
            'status' => 'aktif',
        ]);
        $kategori = KategoriSampah::create([
            'nama_kategori' => 'Plastik',
            'kode_kategori' => 'KS-KER',
            'satuan' => 'kg',
            'status' => 'aktif',
        ]);
        HargaSampah::create([
            'kategori_sampah_id' => $kategori->id,
            'harga_per_kg' => 100,
            'berlaku_mulai' => now()->toDateString(),
            'status' => 'aktif',
        ]);
        $stock = StokSampah::create([
            'bank_sampah_id' => $bank->id,
            'kategori_sampah_id' => $kategori->id,
            'jumlah_tersedia' => $availableStock,
            'jumlah_dipesan' => 0,
        ]);
        $otherStock = StokSampah::create([
            'bank_sampah_id' => $otherBank->id,
            'kategori_sampah_id' => $kategori->id,
            'jumlah_tersedia' => $availableStock,
            'jumlah_dipesan' => 0,
        ]);

        return [
            'desa' => $desa,
            'bank' => $bank,
            'mitra' => $mitra,
            'stock' => $stock,
            'other_stock' => $otherStock,
        ];
    }
}
