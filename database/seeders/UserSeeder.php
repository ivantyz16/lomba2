<?php

namespace Database\Seeders;

use App\Models\BankSampah;
use App\Models\Desa;
use App\Models\ProfilMitra;
use App\Models\SaldoNasabah;
use App\Models\User;
use App\Services\PetugasKetersediaanService;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class UserSeeder extends Seeder
{
    public function run(): void
    {
        // Membuat data desa
        $desa = Desa::firstOrCreate(
            ['kode_desa' => 'DS001'],
            [
                'nama_desa' => 'Desa Karanganyar',
                'kecamatan' => 'Karanganyar',
                'kabupaten' => 'Karanganyar',
                'provinsi' => 'Jawa Tengah',
                'alamat' => 'Karanganyar, Jawa Tengah',
                'status' => 'aktif',
            ]
        );

        $koordinatAwalBank = [
            'latitude' => -7.5965,
            'longitude' => 110.9508,
        ];

        // Titik awal perkiraan di Karanganyar, dapat diperbarui pengelola.
        $bank = BankSampah::firstOrCreate(
            ['kode_bank' => 'BS001'],
            [
                'desa_id' => $desa->id,
                'nama_bank' => 'Bank Sampah Sejahtera',
                'alamat' => 'Desa Karanganyar',
                ...$koordinatAwalBank,
                'status' => 'aktif',
            ]
        );

        if (is_null($bank->latitude) || is_null($bank->longitude)) {
            $bank->update([
                'latitude' => $bank->latitude ?? $koordinatAwalBank['latitude'],
                'longitude' => $bank->longitude ?? $koordinatAwalBank['longitude'],
            ]);
        }

        // Admin Desa
        $admin = User::updateOrCreate(
            ['username' => 'admin'],
            [
                'desa_id' => $desa->id,
                'bank_sampah_id' => null,
                'name' => 'Admin Desa',
                'email' => 'admin@desa.test',
                'phone' => '081234567801',
                'address' => 'Desa Karanganyar',
                'password' => Hash::make('Admin123!'),
                'role' => 'admin',
                'status' => 'aktif',
            ]
        );
        // Pengelola
        User::updateOrCreate(
            ['username' => 'pengelola'],
            [
                'desa_id' => $desa->id,
                'bank_sampah_id' => $bank->id,
                'name' => 'Pengelola Bank Sampah',
                'email' => 'pengelola@desa.test',
                'phone' => '081234567802',
                'address' => 'Desa Karanganyar',
                'password' => Hash::make('Pengelola123!'),
                'role' => 'pengelola',
                'status' => 'aktif',
            ]
        );

        // Titik koordinat contoh untuk unit demo di Kecamatan Karanganyar.
        $bankSampahTambahan = [
            [
                'kode_bank' => 'BS002',
                'nama_bank' => 'Bank Sampah Contoh Bejen',
                'alamat' => 'Kelurahan Bejen, Kecamatan Karanganyar, Kabupaten Karanganyar',
                'latitude' => -7.5952222,
                'longitude' => 110.9775833,
                'phone' => '081234567806',
                'username_pengelola' => 'pengelola_bejen',
                'nama_pengelola' => 'Pengelola Contoh Bejen',
                'email_pengelola' => 'pengelola.bejen@desa.test',
                'phone_pengelola' => '081234567807',
            ],
            [
                'kode_bank' => 'BS003',
                'nama_bank' => 'Bank Sampah Contoh Jungke',
                'alamat' => 'Kelurahan Jungke, Kecamatan Karanganyar, Kabupaten Karanganyar',
                'latitude' => -7.6037500,
                'longitude' => 110.9480556,
                'phone' => '081234567808',
                'username_pengelola' => 'pengelola_jungke',
                'nama_pengelola' => 'Pengelola Contoh Jungke',
                'email_pengelola' => 'pengelola.jungke@desa.test',
                'phone_pengelola' => '081234567809',
            ],
            [
                'kode_bank' => 'BS004',
                'nama_bank' => 'Bank Sampah Contoh Popongan',
                'alamat' => 'Kelurahan Popongan, Kecamatan Karanganyar, Kabupaten Karanganyar',
                'latitude' => -7.6009444,
                'longitude' => 110.9808333,
                'phone' => '081234567810',
                'username_pengelola' => 'pengelola_popongan',
                'nama_pengelola' => 'Pengelola Contoh Popongan',
                'email_pengelola' => 'pengelola.popongan@desa.test',
                'phone_pengelola' => '081234567811',
            ],
        ];

        foreach ($bankSampahTambahan as $dataBank) {
            $bankTambahan = BankSampah::updateOrCreate(
                ['kode_bank' => $dataBank['kode_bank']],
                [
                    'desa_id' => $desa->id,
                    'nama_bank' => $dataBank['nama_bank'],
                    'alamat' => $dataBank['alamat'],
                    'latitude' => $dataBank['latitude'],
                    'longitude' => $dataBank['longitude'],
                    'phone' => $dataBank['phone'],
                    'status' => 'aktif',
                ]
            );

            User::updateOrCreate(
                ['username' => $dataBank['username_pengelola']],
                [
                    'desa_id' => $desa->id,
                    'bank_sampah_id' => $bankTambahan->id,
                    'name' => $dataBank['nama_pengelola'],
                    'email' => $dataBank['email_pengelola'],
                    'phone' => $dataBank['phone_pengelola'],
                    'address' => $dataBank['alamat'],
                    'password' => Hash::make('Pengelola123!'),
                    'role' => 'pengelola',
                    'status' => 'aktif',
                ]
            );
        }

        // Masyarakat
        $masyarakat = User::updateOrCreate(
            ['username' => 'masyarakat'],
            [
                'desa_id' => $desa->id,
                'bank_sampah_id' => null,
                'name' => 'Masyarakat Contoh',
                'email' => 'masyarakat@desa.test',
                'phone' => '081234567803',
                'address' => 'Desa Karanganyar',
                'password' => Hash::make('Masyarakat123!'),
                'role' => 'masyarakat',
                'status' => 'aktif',
            ]
        );

        // Membuat saldo masyarakat
        SaldoNasabah::firstOrCreate(
            ['masyarakat_id' => $masyarakat->id],
            [
                'saldo_tersedia' => 0,
                'saldo_ditahan' => 0,
            ]
        );

        // Mitra
        $mitra = User::updateOrCreate(
            ['username' => 'mitra'],
            [
                'desa_id' => null,
                'bank_sampah_id' => null,
                'name' => 'Mitra Daur Ulang',
                'email' => 'mitra@desa.test',
                'phone' => '081234567804',
                'address' => 'Karanganyar',
                'password' => Hash::make('Mitra123!'),
                'role' => 'mitra',
                'status' => 'aktif',
            ]
        );

        // Titik contoh perkiraan di Karanganyar, dapat diperbarui melalui profil mitra.
        $koordinatAwalMitra = [
            'latitude' => -7.5940,
            'longitude' => 110.9620,
        ];

        $profilMitra = ProfilMitra::updateOrCreate(
            ['user_id' => $mitra->id],
            [
                'nama_perusahaan' => 'PT Daur Ulang Sejahtera',
                'jenis_usaha' => 'Pengolahan Sampah',
                'alamat_perusahaan' => 'Karanganyar',
                'nomor_telepon' => '081234567804',
                'deskripsi' => 'Mitra pengolahan dan daur ulang sampah',
            ]
        );

        if (is_null($profilMitra->latitude) || is_null($profilMitra->longitude)) {
            $profilMitra->update([
                'latitude' => $profilMitra->latitude ?? $koordinatAwalMitra['latitude'],
                'longitude' => $profilMitra->longitude ?? $koordinatAwalMitra['longitude'],
            ]);
        }

        // Petugas
        $petugas = User::updateOrCreate(
            ['username' => 'petugas'],
            [
                'desa_id' => $desa->id,
                'bank_sampah_id' => $bank->id,
                'name' => 'Petugas Pengangkutan',
                'email' => 'petugas@desa.test',
                'phone' => '081234567805',
                'address' => 'Desa Karanganyar',
                'password' => Hash::make('Petugas123!'),
                'role' => 'petugas',
                'status' => 'aktif',
            ]
        );
        app(PetugasKetersediaanService::class)->synchronize($petugas);
    }
}
