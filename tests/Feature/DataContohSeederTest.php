<?php

namespace Tests\Feature;

use App\Models\Dusun;
use App\Models\KategoriSampah;
use Database\Seeders\DataContohSeeder;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class DataContohSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_seeder_adds_dusun_and_kategori_sampah(): void
    {
        Storage::fake('public');

        $this->seed([
            UserSeeder::class,
            DataContohSeeder::class,
        ]);

        $this->assertDatabaseHas('dusun', [
            'kode_dusun' => 'D001',
            'nama_dusun' => 'Gandu',
            'status' => 'Aktif',
        ]);
        $this->assertDatabaseHas('kategori_sampah', [
            'kode_kategori' => 'KS001',
            'nama_kategori' => 'Sampah Organik',
            'status' => 'aktif',
        ]);

        $kategori = KategoriSampah::where('kode_kategori', 'KS001')->firstOrFail();
        $this->assertSame('kategori-sampah/ks001.svg', $kategori->gambar);
        Storage::disk('public')->assertExists($kategori->gambar);
    }

    public function test_seeder_can_run_again_without_duplicating_data(): void
    {
        Storage::fake('public');

        $this->seed([
            UserSeeder::class,
            DataContohSeeder::class,
        ]);
        $this->seed(DataContohSeeder::class);

        $this->assertSame(4, Dusun::count());
        $this->assertSame(8, KategoriSampah::count());
    }
}
