<?php

namespace Tests\Feature;

use App\Models\BankSampah;
use App\Models\ProfilMitra;
use Database\Seeders\UserSeeder;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Tests\TestCase;

class UserSeederTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_user_seeder_fills_missing_bank_coordinates_without_replacing_saved_coordinates(): void
    {
        $this->seed(UserSeeder::class);
        $bank = BankSampah::where('kode_bank', 'BS001')->firstOrFail();
        $bank->update([
            'latitude' => null,
            'longitude' => null,
        ]);

        $this->seed(UserSeeder::class);

        $bank->refresh();
        $this->assertSame('-7.5965000', $bank->latitude);
        $this->assertSame('110.9508000', $bank->longitude);

        $bank->update([
            'latitude' => -7.58,
            'longitude' => 110.94,
        ]);

        $this->seed(UserSeeder::class);

        $bank->refresh();
        $this->assertSame('-7.5800000', $bank->latitude);
        $this->assertSame('110.9400000', $bank->longitude);
    }

    public function test_user_seeder_fills_missing_mitra_coordinates_without_replacing_saved_coordinates(): void
    {
        $this->seed(UserSeeder::class);
        $profilMitra = ProfilMitra::where('nama_perusahaan', 'PT Daur Ulang Sejahtera')->firstOrFail();
        $profilMitra->update([
            'latitude' => null,
            'longitude' => null,
        ]);

        $this->seed(UserSeeder::class);

        $profilMitra->refresh();
        $this->assertSame('-7.5940000', $profilMitra->latitude);
        $this->assertSame('110.9620000', $profilMitra->longitude);

        $profilMitra->update([
            'latitude' => -7.58,
            'longitude' => 110.94,
        ]);

        $this->seed(UserSeeder::class);

        $profilMitra->refresh();
        $this->assertSame('-7.5800000', $profilMitra->latitude);
        $this->assertSame('110.9400000', $profilMitra->longitude);
    }
}
