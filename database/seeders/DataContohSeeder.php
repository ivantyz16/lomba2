<?php

namespace Database\Seeders;

use App\Models\Desa;
use App\Models\Dusun;
use App\Models\KategoriSampah;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Storage;

class DataContohSeeder extends Seeder
{
    public function run(): void
    {
        $desa = Desa::where('kode_desa', 'DS001')->firstOrFail();

        $dusuns = [
            ['kode' => 'D001', 'nama' => 'Gandu', 'keterangan' => 'Dusun pusat dan lokasi bank sampah desa'],
            ['kode' => 'D002', 'nama' => 'Sumberrejo', 'keterangan' => 'Dusun di sebelah utara desa'],
            ['kode' => 'D003', 'nama' => 'Ngipang', 'keterangan' => 'Dusun di sebelah barat desa'],
            ['kode' => 'D004', 'nama' => 'Wonorejo', 'keterangan' => 'Dusun di sebelah timur desa'],
        ];

        foreach ($dusuns as $dusun) {
            Dusun::firstOrCreate(
                [
                    'desa_id' => $desa->id,
                    'kode_dusun' => $dusun['kode'],
                ],
                [
                    'nama_dusun' => $dusun['nama'],
                    'keterangan' => $dusun['keterangan'],
                    'status' => 'Aktif',
                ]
            );
        }

        $kategoris = [
            ['kode' => 'KS001', 'nama' => 'Sampah Organik', 'deskripsi' => 'Sisa makanan, daun, dan sampah dapur lainnya'],
            ['kode' => 'KS002', 'nama' => 'Plastik', 'deskripsi' => 'Botol PET, kantong plastik, dan kemasan plastik'],
            ['kode' => 'KS003', 'nama' => 'Kertas', 'deskripsi' => 'Koran, kardus, dan kertas bekas'],
            ['kode' => 'KS004', 'nama' => 'Logam', 'deskripsi' => 'Kaleng, besi, dan aluminium bekas'],
            ['kode' => 'KS005', 'nama' => 'Kaca', 'deskripsi' => 'Botol kaca dan pecahan kaca'],
            ['kode' => 'KS006', 'nama' => 'Elektronik', 'deskripsi' => 'Perangkat elektronik bekas dan baterai'],
            ['kode' => 'KS007', 'nama' => 'Tekstil', 'deskripsi' => 'Pakaian dan kain bekas'],
            ['kode' => 'KS008', 'nama' => 'Kayu', 'deskripsi' => 'Serpihan kayu dan palet bekas'],
        ];

        foreach ($kategoris as $kategori) {
            $kategoriModel = KategoriSampah::firstOrCreate(
                ['kode_kategori' => $kategori['kode']],
                [
                    'nama_kategori' => $kategori['nama'],
                    'deskripsi' => $kategori['deskripsi'],
                    'satuan' => 'kg',
                    'status' => 'aktif',
                ]
            );

            $this->pasangGambarAcak($kategoriModel);
        }
    }

    private function pasangGambarAcak(KategoriSampah $kategori): void
    {
        if ($kategori->gambar) {
            return;
        }

        $path = 'kategori-sampah/'.strtolower($kategori->kode_kategori).'.svg';

        Storage::disk('public')->put($path, $this->buatGambarAcak($kategori->nama_kategori, $kategori->kode_kategori));

        $kategori->update(['gambar' => $path]);
    }

    private function buatGambarAcak(string $nama, string $kode): string
    {
        $hue = random_int(0, 359);
        $hueKedua = ($hue + random_int(25, 70)) % 360;

        $lingkaran = '';
        foreach (range(1, 3) as $i) {
            $lingkaran .= sprintf(
                '<circle cx="%d" cy="%d" r="%d" fill="#ffffff" fill-opacity="0.%d"/>',
                random_int(80, 560),
                random_int(60, 260),
                random_int(70, 160),
                random_int(6, 14)
            );
        }

        $namaAman = htmlspecialchars($nama, ENT_QUOTES, 'UTF-8');
        $kodeAman = htmlspecialchars($kode, ENT_QUOTES, 'UTF-8');

        return <<<SVG
<svg xmlns="http://www.w3.org/2000/svg" width="640" height="480" viewBox="0 0 640 480" role="img" aria-label="{$namaAman}">
    <defs>
        <linearGradient id="latar" x1="0" y1="0" x2="1" y2="1">
            <stop offset="0" stop-color="hsl({$hue}, 55%, 45%)"/>
            <stop offset="1" stop-color="hsl({$hueKedua}, 70%, 32%)"/>
        </linearGradient>
        <filter id="tekstur">
            <feTurbulence type="fractalNoise" baseFrequency="0.9" numOctaves="2" seed="{$hue}"/>
            <feColorMatrix type="saturate" values="0"/>
            <feComponentTransfer>
                <feFuncA type="linear" slope="0.08"/>
            </feComponentTransfer>
        </filter>
    </defs>
    <rect width="640" height="480" fill="url(#latar)"/>
    {$lingkaran}
    <rect width="640" height="480" filter="url(#tekstur)"/>
    <text x="40" y="404" font-family="Segoe UI, Arial, sans-serif" font-size="44" font-weight="700" fill="#ffffff">{$namaAman}</text>
    <text x="40" y="444" font-family="Segoe UI, Arial, sans-serif" font-size="22" letter-spacing="3" fill="#ffffff" fill-opacity="0.75">{$kodeAman}</text>
</svg>
SVG;
    }
}
