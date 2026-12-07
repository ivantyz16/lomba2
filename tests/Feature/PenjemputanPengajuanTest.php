<?php

namespace Tests\Feature;

use App\Models\BankSampah;
use App\Models\Desa;
use App\Models\KategoriSampah;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class PenjemputanPengajuanTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_form_only_lists_banks_that_have_an_active_petugas(): void
    {
        $desa = $this->createDesa();
        $masyarakat = $this->createUser($desa, null, 'masyarakat', 'masyarakat-uji');

        $bankDenganPetugas = $this->createBank($desa, 'Bank Sampah Punya Petugas');
        $this->createUser($desa, $bankDenganPetugas, 'petugas', 'petugas-aktif', 'aktif');

        $bankTanpaPetugas = $this->createBank($desa, 'Bank Sampah Tanpa Petugas');

        $bankPetugasNonaktif = $this->createBank($desa, 'Bank Sampah Petugas Nonaktif');
        $this->createUser($desa, $bankPetugasNonaktif, 'petugas', 'petugas-nonaktif', 'nonaktif');

        $this->actingAs($masyarakat)
            ->get(route('masyarakat.penjemputan.create'))
            ->assertOk()
            ->assertSee($bankDenganPetugas->nama_bank)
            ->assertDontSee($bankTanpaPetugas->nama_bank)
            ->assertDontSee($bankPetugasNonaktif->nama_bank);
    }

    public function test_masyarakat_cannot_submit_request_to_bank_without_active_petugas(): void
    {
        $desa = $this->createDesa();
        $masyarakat = $this->createUser($desa, null, 'masyarakat', 'masyarakat-uji');
        $bankTanpaPetugas = $this->createBank($desa, 'Bank Sampah Tanpa Petugas');
        $kategori = $this->createKategori();

        $this->actingAs($masyarakat)
            ->post(route('masyarakat.penjemputan.store'), [
                'bank_sampah_id' => $bankTanpaPetugas->id,
                'alamat_penjemputan' => 'Jl. Uji No. 1',
                'tanggal' => now()->addDay()->toDateString(),
                'waktu' => 'pagi',
                'items' => [
                    [
                        'kategori_sampah_id' => $kategori->id,
                        'perkiraan_berat' => 1.5,
                    ],
                ],
            ])
            ->assertSessionHasErrors('bank_sampah_id');

        $this->assertDatabaseCount('permintaan_penjemputan', 0);
    }

    public function test_masyarakat_can_submit_request_to_bank_with_active_petugas(): void
    {
        $desa = $this->createDesa();
        $masyarakat = $this->createUser($desa, null, 'masyarakat', 'masyarakat-uji');
        $bank = $this->createBank($desa, 'Bank Sampah Punya Petugas');
        $this->createUser($desa, $bank, 'petugas', 'petugas-aktif', 'aktif');
        $kategori = $this->createKategori();

        $this->actingAs($masyarakat)
            ->post(route('masyarakat.penjemputan.store'), [
                'bank_sampah_id' => $bank->id,
                'alamat_penjemputan' => 'Jl. Uji No. 1',
                'tanggal' => now()->addDay()->toDateString(),
                'waktu' => 'pagi',
                'latitude' => -7.5,
                'longitude' => 110.7,
                'items' => [
                    [
                        'kategori_sampah_id' => $kategori->id,
                        'perkiraan_berat' => 1.5,
                    ],
                ],
            ])
            ->assertRedirect(route('masyarakat.setoran'));

        $this->assertDatabaseHas('permintaan_penjemputan', [
            'masyarakat_id' => $masyarakat->id,
            'bank_sampah_id' => $bank->id,
            'status' => 'menunggu',
        ]);
    }

    private function createDesa(): Desa
    {
        return Desa::create([
            'nama_desa' => 'Desa Uji',
            'kode_desa' => 'DS-UJI-1',
            'kecamatan' => 'Kecamatan Uji',
            'kabupaten' => 'Kabupaten Uji',
            'provinsi' => 'Provinsi Uji',
            'status' => 'aktif',
        ]);
    }

    private function createBank(Desa $desa, string $nama): BankSampah
    {
        return BankSampah::create([
            'desa_id' => $desa->id,
            'nama_bank' => $nama,
            'kode_bank' => 'BS-'.strtoupper(substr(md5($nama), 0, 6)),
            'alamat' => 'Alamat Uji',
        ]);
    }

    private function createUser(
        Desa $desa,
        ?BankSampah $bank,
        string $role,
        string $username,
        string $status = 'aktif'
    ): User {
        return User::factory()->create([
            'desa_id' => $desa->id,
            'bank_sampah_id' => $bank?->id,
            'username' => $username,
            'role' => $role,
            'status' => $status,
        ]);
    }

    private function createKategori(): KategoriSampah
    {
        return KategoriSampah::create([
            'nama_kategori' => 'Sampah Plastik',
            'kode_kategori' => 'KS-UJI',
            'deskripsi' => 'Kategori untuk pengujian',
            'satuan' => 'kg',
            'status' => 'aktif',
        ]);
    }
}
