<?php

namespace Tests\Feature;

use App\Models\BuktiLaporan;
use App\Models\Desa;
use App\Models\LaporanPengaduan;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\MessageBag;
use Illuminate\Support\Str;
use Illuminate\Support\ViewErrorBag;
use Tests\TestCase;

class PelaporanTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_user_only_sees_their_own_reports(): void
    {
        $scenario = $this->createScenario();
        $milik = $this->createLaporan($scenario['pelapor']);
        $orangLain = $this->createLaporan($scenario['penggunaLain']);

        $this->actingAs($scenario['pelapor'])
            ->get(route('masyarakat.pelaporan.index'))
            ->assertOk()
            ->assertSee($milik->kode_laporan)
            ->assertDontSee($orangLain->kode_laporan);
    }

    public function test_user_cannot_view_another_users_report(): void
    {
        $scenario = $this->createScenario();
        $orangLain = $this->createLaporan($scenario['penggunaLain']);

        $this->actingAs($scenario['pelapor'])
            ->get(route('masyarakat.pelaporan.show', $orangLain->kode_laporan))
            ->assertNotFound();
    }

    public function test_reported_user_cannot_view_the_report_about_them(): void
    {
        $scenario = $this->createScenario();
        $laporan = $this->createLaporan($scenario['pelapor'], [
            'terlapor_id' => $scenario['terlapor']->id,
        ]);

        $this->actingAs($scenario['terlapor'])
            ->get(route('pengelola.pelaporan.show', $laporan->kode_laporan))
            ->assertNotFound();
    }

    public function test_reporter_sees_who_recorded_each_status_change(): void
    {
        $scenario = $this->createScenario();
        $laporan = $this->createLaporan($scenario['pelapor']);

        $this->actingAs($scenario['admin'])
            ->patch(route('admin.pengaduan.accept', $laporan->kode_laporan));

        $this->actingAs($scenario['pelapor'])
            ->get(route('masyarakat.pelaporan.show', $laporan->kode_laporan))
            ->assertOk()
            ->assertSee('Dicatat oleh '.$scenario['admin']->name)
            ->assertSee('Diverifikasi');
    }

    public function test_user_can_view_own_report_detail_with_handling_result(): void
    {
        $scenario = $this->createScenario();
        $laporan = $this->createLaporan($scenario['pelapor'], [
            'status' => 'selesai',
            'keputusan' => 'ditindaklanjuti',
            'hasil_pemeriksaan' => 'Temuan hasil pemeriksaan lengkap.',
            'tanggal_selesai' => now(),
            'ditangani_oleh' => $scenario['admin']->id,
        ]);

        $this->actingAs($scenario['pelapor'])
            ->get(route('masyarakat.pelaporan.show', $laporan->kode_laporan))
            ->assertOk()
            ->assertSee('Hasil Penanganan')
            ->assertSee('Temuan hasil pemeriksaan lengkap.')
            ->assertSee($scenario['admin']->name);
    }

    public function test_submitting_report_stores_evidence_privately_and_records_initial_history(): void
    {
        Storage::fake('local');
        Storage::fake('public');
        $scenario = $this->createScenario();

        $this->actingAs($scenario['pelapor'])
            ->post(route('masyarakat.pelaporan.store'), [
                'pihak' => $scenario['terlapor']->id,
                'kategori' => 'Lainnya',
                'judul' => 'Laporan uji coba pengaduan',
                'kronologi' => 'Kronologi laporan uji coba yang cukup panjang untuk validasi.',
                'bukti' => [UploadedFile::fake()->image('bukti.png')],
            ])
            ->assertRedirect();

        $laporan = LaporanPengaduan::where('pelapor_id', $scenario['pelapor']->id)->firstOrFail();

        $this->assertSame('diajukan', $laporan->status);

        $bukti = $laporan->bukti()->firstOrFail();
        Storage::disk('local')->assertExists($bukti->file);
        Storage::disk('public')->assertMissing($bukti->file);

        $this->assertDatabaseHas('riwayat_laporan', [
            'laporan_id' => $laporan->id,
            'user_id' => $scenario['pelapor']->id,
            'status_sebelumnya' => null,
            'status_baru' => 'diajukan',
        ]);
    }

    public function test_report_form_exposes_multipart_evidence_input(): void
    {
        $scenario = $this->createScenario();

        $this->actingAs($scenario['pelapor'])
            ->get(route('masyarakat.pelaporan.create'))
            ->assertOk()
            ->assertSee('enctype="multipart/form-data"', false)
            ->assertSee('name="bukti[]"', false)
            ->assertSee('multiple', false)
            ->assertSee('accept=".jpg,.jpeg,.png,.pdf"', false);
    }

    public function test_submitting_report_stores_multiple_evidence_files(): void
    {
        Storage::fake('local');
        $scenario = $this->createScenario();

        $this->actingAs($scenario['pelapor'])
            ->post(route('masyarakat.pelaporan.store'), [
                'pihak' => $scenario['terlapor']->id,
                'kategori' => 'Lainnya',
                'judul' => 'Laporan dengan dua bukti gambar',
                'kronologi' => 'Kronologi laporan uji coba dengan dua berkas bukti gambar.',
                'bukti' => [
                    UploadedFile::fake()->image('foto-pertama.jpg', 800, 600),
                    UploadedFile::fake()->image('foto-kedua.png', 800, 600),
                ],
            ])
            ->assertRedirect();

        $laporan = LaporanPengaduan::where('pelapor_id', $scenario['pelapor']->id)->firstOrFail();

        $this->assertCount(2, $laporan->bukti);

        foreach ($laporan->bukti as $bukti) {
            Storage::disk('local')->assertExists($bukti->file);
            $this->assertTrue($bukti->isGambar());
        }
    }

    public function test_oversized_evidence_is_rejected_before_a_report_is_created(): void
    {
        $scenario = $this->createScenario();

        $this->actingAs($scenario['pelapor'])
            ->post(route('masyarakat.pelaporan.store'), [
                'pihak' => $scenario['terlapor']->id,
                'kategori' => 'Lainnya',
                'judul' => 'Laporan dengan bukti terlalu besar',
                'kronologi' => 'Kronologi laporan uji coba dengan berkas bukti melebihi batas ukuran.',
                'bukti' => [UploadedFile::fake()->image('foto-besar.jpg')->size(6000)],
            ])
            ->assertSessionHasErrors('bukti.0');

        $errors = (new ViewErrorBag)->put('default', new MessageBag([
            'bukti.0' => ['Ukuran setiap berkas bukti maksimal 5 MB.'],
        ]));

        $this->view('components.pelaporan.formulir', [
            'role' => 'masyarakat',
            'pihakTerlapor' => collect(),
            'kategoriLaporan' => ['Lainnya'],
            'errors' => $errors,
        ])
            ->assertSee('Laporan belum terkirim')
            ->assertSee('Pilih ulang berkas bukti');

        $this->assertDatabaseCount('laporan_pengaduan', 0);
        $this->assertDatabaseCount('bukti_laporan', 0);
    }

    public function test_user_can_preview_their_own_image_evidence(): void
    {
        Storage::fake('local');
        $scenario = $this->createScenario();
        $laporan = $this->createLaporan($scenario['pelapor']);
        $bukti = $this->attachEvidence($laporan, 'bukti.png');

        $this->actingAs($scenario['pelapor'])
            ->get(route('masyarakat.pelaporan.bukti-pratinjau', [$laporan->kode_laporan, $bukti->id]))
            ->assertOk();

        $this->actingAs($scenario['pelapor'])
            ->get(route('masyarakat.pelaporan.show', $laporan->kode_laporan))
            ->assertOk()
            ->assertSee('Pratinjau bukti bukti.png')
            ->assertSee(route('masyarakat.pelaporan.bukti-pratinjau', [$laporan->kode_laporan, $bukti->id]));
    }

    public function test_non_image_evidence_cannot_be_previewed_inline(): void
    {
        Storage::fake('local');
        $scenario = $this->createScenario();
        $laporan = $this->createLaporan($scenario['pelapor']);
        $bukti = $this->attachEvidence($laporan, 'bukti.pdf');

        $this->actingAs($scenario['pelapor'])
            ->get(route('masyarakat.pelaporan.bukti-pratinjau', [$laporan->kode_laporan, $bukti->id]))
            ->assertNotFound();
    }

    public function test_user_can_download_their_own_evidence(): void
    {
        Storage::fake('local');
        $scenario = $this->createScenario();
        $laporan = $this->createLaporan($scenario['pelapor']);
        $bukti = $this->attachEvidence($laporan, 'bukti.pdf');

        $this->actingAs($scenario['pelapor'])
            ->get(route('masyarakat.pelaporan.bukti', [$laporan->kode_laporan, $bukti->id]))
            ->assertDownload('bukti.pdf');
    }

    public function test_user_cannot_download_another_users_evidence(): void
    {
        Storage::fake('local');
        $scenario = $this->createScenario();
        $laporanLain = $this->createLaporan($scenario['penggunaLain']);
        $bukti = $this->attachEvidence($laporanLain, 'bukti-lain.pdf');

        $this->actingAs($scenario['pelapor'])
            ->get(route('masyarakat.pelaporan.bukti', [$laporanLain->kode_laporan, $bukti->id]))
            ->assertNotFound();
    }

    public function test_village_admin_can_download_evidence_but_other_village_admin_cannot(): void
    {
        Storage::fake('local');
        $scenario = $this->createScenario();
        $laporan = $this->createLaporan($scenario['pelapor']);
        $bukti = $this->attachEvidence($laporan, 'bukti-admin.pdf');

        $this->actingAs($scenario['admin'])
            ->get(route('admin.pengaduan.bukti', [$laporan->kode_laporan, $bukti->id]))
            ->assertDownload('bukti-admin.pdf');

        $this->actingAs($scenario['adminLain'])
            ->get(route('admin.pengaduan.bukti', [$laporan->kode_laporan, $bukti->id]))
            ->assertNotFound();
    }

    /**
     * @return array{desa: Desa, desaLain: Desa, admin: User, adminLain: User, pelapor: User, terlapor: User, penggunaLain: User}
     */
    private function createScenario(): array
    {
        $desa = Desa::create([
            'nama_desa' => 'Desa Pelaporan',
            'kode_desa' => 'DS-PELAPORAN',
            'kecamatan' => 'Kecamatan Uji',
            'kabupaten' => 'Kabupaten Uji',
            'provinsi' => 'Provinsi Uji',
        ]);

        $desaLain = Desa::create([
            'nama_desa' => 'Desa Pelaporan Lain',
            'kode_desa' => 'DS-PELAPORAN-LAIN',
            'kecamatan' => 'Kecamatan Lain',
            'kabupaten' => 'Kabupaten Lain',
            'provinsi' => 'Provinsi Lain',
        ]);

        $admin = User::factory()->create([
            'desa_id' => $desa->id,
            'bank_sampah_id' => null,
            'role' => 'admin',
            'status' => 'aktif',
        ]);
        $adminLain = User::factory()->create([
            'desa_id' => $desaLain->id,
            'bank_sampah_id' => null,
            'role' => 'admin',
            'status' => 'aktif',
        ]);
        $pelapor = User::factory()->create([
            'desa_id' => $desa->id,
            'bank_sampah_id' => null,
            'role' => 'masyarakat',
            'status' => 'aktif',
        ]);
        $terlapor = User::factory()->create([
            'desa_id' => $desa->id,
            'bank_sampah_id' => null,
            'role' => 'pengelola',
            'status' => 'aktif',
        ]);
        $penggunaLain = User::factory()->create([
            'desa_id' => $desa->id,
            'bank_sampah_id' => null,
            'role' => 'masyarakat',
            'status' => 'aktif',
        ]);

        return compact('desa', 'desaLain', 'admin', 'adminLain', 'pelapor', 'terlapor', 'penggunaLain');
    }

    /**
     * @param  array<string, mixed>  $overrides
     */
    private function createLaporan(User $pelapor, array $overrides = []): LaporanPengaduan
    {
        return LaporanPengaduan::create(array_merge([
            'kode_laporan' => 'LP-TEST-'.Str::upper(Str::random(8)),
            'pelapor_id' => $pelapor->id,
            'terlapor_id' => null,
            'kategori' => 'Lainnya',
            'judul' => 'Laporan uji coba',
            'kronologi' => 'Kronologi laporan uji coba yang cukup panjang untuk pengujian.',
            'status' => 'diajukan',
        ], $overrides));
    }

    private function attachEvidence(LaporanPengaduan $laporan, string $nama): BuktiLaporan
    {
        $path = 'laporan/uji/'.$nama;
        Storage::disk('local')->put($path, 'isi bukti');

        return $laporan->bukti()->create([
            'file' => $path,
            'keterangan' => $nama,
        ]);
    }
}
