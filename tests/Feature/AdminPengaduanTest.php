<?php

namespace Tests\Feature;

use App\Models\Desa;
use App\Models\LaporanPengaduan;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Tests\TestCase;

class AdminPengaduanTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_admin_only_sees_reports_in_own_village(): void
    {
        $scenario = $this->createScenario();
        $sendiri = $this->createLaporan($scenario['pelapor']);
        $lain = $this->createLaporan($scenario['pelaporLain']);

        $this->actingAs($scenario['admin'])
            ->get(route('admin.pengaduan.index'))
            ->assertOk()
            ->assertSee($sendiri->kode_laporan)
            ->assertDontSee($lain->kode_laporan);
    }

    public function test_admin_cannot_open_report_from_another_village(): void
    {
        $scenario = $this->createScenario();
        $lain = $this->createLaporan($scenario['pelaporLain']);

        $this->actingAs($scenario['admin'])
            ->get(route('admin.pengaduan.show', $lain->kode_laporan))
            ->assertNotFound();
    }

    public function test_admin_dashboard_summarizes_only_reports_from_their_village(): void
    {
        $scenario = $this->createScenario();
        $this->createLaporan($scenario['pelapor']);
        $this->createLaporan($scenario['pelapor'], ['status' => 'selesai']);
        $this->createLaporan($scenario['pelaporLain']);

        $this->actingAs($scenario['admin'])
            ->get(route('admin.dashboard'))
            ->assertOk()
            ->assertSee('Pengaduan Desa')
            ->assertViewHas('totalPengaduan', 2)
            ->assertViewHas('pengaduanPerluTindakan', 1)
            ->assertViewHas('pengaduanSelesai', 1);
    }

    public function test_admin_can_view_report_detail_with_handling_actions(): void
    {
        $scenario = $this->createScenario();
        $laporan = $this->createLaporan($scenario['pelapor']);

        $this->actingAs($scenario['admin'])
            ->get(route('admin.pengaduan.show', $laporan->kode_laporan))
            ->assertOk()
            ->assertSee('Tindakan Penanganan')
            ->assertSee('Terima Pengaduan')
            ->assertSee('Minta Klarifikasi')
            ->assertSee('Putuskan Laporan');
    }

    public function test_admin_can_preview_report_image_evidence_inline(): void
    {
        Storage::fake('local');
        $scenario = $this->createScenario();
        $laporan = $this->createLaporan($scenario['pelapor']);
        $path = 'laporan/uji/bukti.png';
        Storage::disk('local')->put($path, 'isi bukti');
        $bukti = $laporan->bukti()->create([
            'file' => $path,
            'keterangan' => 'bukti.png',
        ]);

        $this->actingAs($scenario['admin'])
            ->get(route('admin.pengaduan.bukti-pratinjau', [$laporan->kode_laporan, $bukti->id]))
            ->assertOk();

        $this->actingAs($scenario['admin'])
            ->get(route('admin.pengaduan.show', $laporan->kode_laporan))
            ->assertOk()
            ->assertSee('Pratinjau bukti bukti.png')
            ->assertSee(route('admin.pengaduan.bukti-pratinjau', [$laporan->kode_laporan, $bukti->id]));
    }

    public function test_completed_report_detail_shows_result_and_handler(): void
    {
        $scenario = $this->createScenario();
        $laporan = $this->createLaporan($scenario['pelapor'], [
            'status' => 'selesai',
            'keputusan' => 'ditindaklanjuti',
            'hasil_pemeriksaan' => 'Temuan hasil pemeriksaan lengkap.',
            'tanggal_selesai' => now(),
            'ditangani_oleh' => $scenario['admin']->id,
        ]);

        $this->actingAs($scenario['admin'])
            ->get(route('admin.pengaduan.show', $laporan->kode_laporan))
            ->assertOk()
            ->assertSee('Hasil Penanganan')
            ->assertSee('Temuan hasil pemeriksaan lengkap.')
            ->assertSee($scenario['admin']->name);
    }

    public function test_only_admin_role_can_change_report_status(): void
    {
        $scenario = $this->createScenario();
        $laporan = $this->createLaporan($scenario['pelapor']);

        $this->actingAs($scenario['pelapor'])
            ->patch(route('admin.pengaduan.accept', $laporan->kode_laporan))
            ->assertForbidden();

        $this->assertSame('diajukan', $laporan->fresh()->status);
    }

    public function test_accepting_report_records_status_history_and_handler(): void
    {
        $scenario = $this->createScenario();
        $laporan = $this->createLaporan($scenario['pelapor']);

        $this->actingAs($scenario['admin'])
            ->patch(route('admin.pengaduan.accept', $laporan->kode_laporan))
            ->assertRedirect(route('admin.pengaduan.show', $laporan->kode_laporan))
            ->assertSessionHas('success');

        $laporan->refresh();

        $this->assertSame('diverifikasi', $laporan->status);
        $this->assertSame($scenario['admin']->id, $laporan->ditangani_oleh);
        $this->assertDatabaseHas('riwayat_laporan', [
            'laporan_id' => $laporan->id,
            'user_id' => $scenario['admin']->id,
            'status_sebelumnya' => 'diajukan',
            'status_baru' => 'diverifikasi',
        ]);
    }

    public function test_clarification_requires_a_note_and_records_it_in_history(): void
    {
        $scenario = $this->createScenario();
        $laporan = $this->createLaporan($scenario['pelapor']);

        $this->actingAs($scenario['admin'])
            ->patch(route('admin.pengaduan.klarifikasi', $laporan->kode_laporan), [])
            ->assertSessionHasErrors('catatan');

        $this->assertSame('diajukan', $laporan->fresh()->status);
        $this->assertDatabaseCount('riwayat_laporan', 0);

        $this->actingAs($scenario['admin'])
            ->patch(route('admin.pengaduan.klarifikasi', $laporan->kode_laporan), [
                'catatan' => 'Mohon lampirkan bukti tambahan terkait transaksi.',
            ])
            ->assertRedirect(route('admin.pengaduan.show', $laporan->kode_laporan));

        $laporan->refresh();

        $this->assertSame('menunggu-klarifikasi', $laporan->status);
        $this->assertSame($scenario['admin']->id, $laporan->ditangani_oleh);
        $this->assertDatabaseHas('riwayat_laporan', [
            'laporan_id' => $laporan->id,
            'user_id' => $scenario['admin']->id,
            'status_sebelumnya' => 'diajukan',
            'status_baru' => 'menunggu-klarifikasi',
            'catatan' => 'Mohon lampirkan bukti tambahan terkait transaksi.',
        ]);
    }

    public function test_admin_can_complete_report_with_decision_and_audit_trail(): void
    {
        $scenario = $this->createScenario();
        $laporan = $this->createLaporan($scenario['pelapor']);

        $this->actingAs($scenario['admin'])
            ->patch(route('admin.pengaduan.putusan', $laporan->kode_laporan), [
                'status' => 'selesai',
                'keputusan' => 'ditindaklanjuti',
                'hasil_pemeriksaan' => 'Pelapor dan terlapor telah dimediasi dan selisih transaksi dikembalikan.',
            ])
            ->assertRedirect(route('admin.pengaduan.show', $laporan->kode_laporan))
            ->assertSessionHas('success');

        $laporan->refresh();

        $this->assertSame('selesai', $laporan->status);
        $this->assertSame('ditindaklanjuti', $laporan->keputusan);
        $this->assertNotNull($laporan->tanggal_selesai);
        $this->assertSame($scenario['admin']->id, $laporan->ditangani_oleh);
        $this->assertDatabaseHas('riwayat_laporan', [
            'laporan_id' => $laporan->id,
            'user_id' => $scenario['admin']->id,
            'status_sebelumnya' => 'diajukan',
            'status_baru' => 'selesai',
        ]);
    }

    public function test_admin_can_reject_report_with_rejection_decision(): void
    {
        $scenario = $this->createScenario();
        $laporan = $this->createLaporan($scenario['pelapor']);

        $this->actingAs($scenario['admin'])
            ->patch(route('admin.pengaduan.putusan', $laporan->kode_laporan), [
                'status' => 'ditolak',
                'keputusan' => 'ditolak',
                'hasil_pemeriksaan' => 'Hasil pemeriksaan tidak menemukan bukti yang cukup untuk menindaklanjuti laporan.',
            ])
            ->assertRedirect(route('admin.pengaduan.show', $laporan->kode_laporan));

        $laporan->refresh();

        $this->assertSame('ditolak', $laporan->status);
        $this->assertSame('ditolak', $laporan->keputusan);
        $this->assertDatabaseHas('riwayat_laporan', [
            'laporan_id' => $laporan->id,
            'status_baru' => 'ditolak',
        ]);
    }

    public function test_completing_a_report_requires_a_result_of_examination(): void
    {
        $scenario = $this->createScenario();
        $laporan = $this->createLaporan($scenario['pelapor']);

        $this->actingAs($scenario['admin'])
            ->patch(route('admin.pengaduan.putusan', $laporan->kode_laporan), [
                'status' => 'selesai',
                'keputusan' => 'ditindaklanjuti',
            ])
            ->assertSessionHasErrors('hasil_pemeriksaan');

        $this->assertSame('diajukan', $laporan->fresh()->status);
    }

    public function test_rejected_status_requires_rejected_decision(): void
    {
        $scenario = $this->createScenario();
        $laporan = $this->createLaporan($scenario['pelapor']);

        $this->actingAs($scenario['admin'])
            ->patch(route('admin.pengaduan.putusan', $laporan->kode_laporan), [
                'status' => 'ditolak',
                'keputusan' => 'ditindaklanjuti',
                'hasil_pemeriksaan' => 'Hasil pemeriksaan sudah lengkap dan terverifikasi oleh admin desa.',
            ])
            ->assertSessionHasErrors('keputusan');

        $this->assertSame('diajukan', $laporan->fresh()->status);
    }

    public function test_report_cannot_be_completed_twice(): void
    {
        $scenario = $this->createScenario();
        $laporan = $this->createLaporan($scenario['pelapor'], ['status' => 'selesai']);

        $this->actingAs($scenario['admin'])
            ->patch(route('admin.pengaduan.putusan', $laporan->kode_laporan), [
                'status' => 'selesai',
                'keputusan' => 'ditindaklanjuti',
                'hasil_pemeriksaan' => 'Percobaan perubahan status pada laporan yang sudah selesai.',
            ])
            ->assertStatus(422);

        $this->assertDatabaseCount('riwayat_laporan', 0);
    }

    /**
     * @return array{desa: Desa, desaLain: Desa, admin: User, adminLain: User, pelapor: User, terlapor: User, pelaporLain: User}
     */
    private function createScenario(): array
    {
        $desa = Desa::create([
            'nama_desa' => 'Desa Uji',
            'kode_desa' => 'DS-UJI',
            'kecamatan' => 'Kecamatan Uji',
            'kabupaten' => 'Kabupaten Uji',
            'provinsi' => 'Provinsi Uji',
        ]);

        $desaLain = Desa::create([
            'nama_desa' => 'Desa Lain',
            'kode_desa' => 'DS-LAIN',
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
        $pelaporLain = User::factory()->create([
            'desa_id' => $desaLain->id,
            'bank_sampah_id' => null,
            'role' => 'masyarakat',
            'status' => 'aktif',
        ]);

        return compact('desa', 'desaLain', 'admin', 'adminLain', 'pelapor', 'terlapor', 'pelaporLain');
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
}
