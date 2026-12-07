<?php

namespace Tests\Feature;

use App\Models\Desa;
use App\Models\HargaSampah;
use App\Models\KategoriSampah;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PengelolaKategoriTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_index_displays_active_price_from_harga_table(): void
    {
        $pengelola = $this->pengelolaUser();
        $kategori = $this->makeKategori('KS200');
        $this->makeHarga($kategori, 6500);

        $response = $this->actingAs($pengelola)->get(route('pengelola.kategori-sampah.index'));

        $response->assertOk();
        $response->assertSee('KS200');
        $response->assertSee('Rp 6.500/kg');
    }

    public function test_index_ignores_expired_price(): void
    {
        $pengelola = $this->pengelolaUser();
        $kategori = $this->makeKategori('KS201');
        $this->makeHarga($kategori, 9000, now()->subMonth()->toDateString(), now()->subDay()->toDateString());

        $response = $this->actingAs($pengelola)->get(route('pengelola.kategori-sampah.index'));

        $response->assertOk();
        $response->assertSee('KS201');
        $response->assertSee('Belum ada harga');
        $response->assertDontSee('Rp 9.000/kg');
    }

    private function pengelolaUser(): User
    {
        $desa = Desa::create([
            'nama_desa' => 'Desa Karanganyar',
            'kode_desa' => 'DS200',
            'kecamatan' => 'Karanganyar',
            'kabupaten' => 'Karanganyar',
            'provinsi' => 'Jawa Tengah',
            'status' => 'aktif',
        ]);

        return User::factory()->create([
            'desa_id' => $desa->id,
            'username' => 'pengelola',
            'role' => 'pengelola',
            'status' => 'aktif',
        ]);
    }

    private function makeKategori(string $kode): KategoriSampah
    {
        return KategoriSampah::create([
            'nama_kategori' => 'Kategori '.$kode,
            'kode_kategori' => $kode,
            'deskripsi' => 'Kategori untuk pengujian',
            'satuan' => 'kg',
            'status' => 'aktif',
        ]);
    }

    private function makeHarga(
        KategoriSampah $kategori,
        float $hargaPerKg,
        ?string $berlakuMulai = null,
        ?string $berlakuSampai = null
    ): HargaSampah {
        return HargaSampah::create([
            'kategori_sampah_id' => $kategori->id,
            'harga_per_kg' => $hargaPerKg,
            'berlaku_mulai' => $berlakuMulai ?? now()->toDateString(),
            'berlaku_sampai' => $berlakuSampai,
            'status' => 'aktif',
        ]);
    }
}
