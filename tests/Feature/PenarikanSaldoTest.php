<?php

namespace Tests\Feature;

use App\Models\Desa;
use App\Models\MutasiSaldo;
use App\Models\PenarikanSaldo;
use App\Models\QrisPenerimaan;
use App\Models\SaldoNasabah;
use App\Models\User;
use Illuminate\Foundation\Testing\LazilyRefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PenarikanSaldoTest extends TestCase
{
    use LazilyRefreshDatabase;

    public function test_masyarakat_can_request_qris_and_amount_is_reserved(): void
    {
        Storage::fake('local');
        $scenario = $this->createScenario();
        $qris = $this->createQris($scenario);

        $response = $this->actingAs($scenario['masyarakat'])
            ->post(route('masyarakat.saldo.penarikan.store'), [
                'nominal' => 8000,
                'metode_penerimaan' => 'qris',
            ]);

        $response->assertRedirect(route('masyarakat.saldo.index'))
            ->assertSessionHas('success');

        $penarikan = PenarikanSaldo::where('masyarakat_id', $scenario['masyarakat']->id)->firstOrFail();
        $this->assertDatabaseHas('penarikan_saldo', [
            'id' => $penarikan->id,
            'qris_penerimaan_id' => $qris->id,
            'metode_penerimaan' => 'qris',
            'nominal' => 8000,
            'status' => 'menunggu',
        ]);
        $this->assertSame('12000.00', $scenario['saldo']->fresh()->saldo_tersedia);
        $this->assertSame('8000.00', $scenario['saldo']->fresh()->saldo_ditahan);
        $this->assertDatabaseMissing('mutasi_saldo', [
            'referensi_tipe' => 'penarikan_saldo',
            'referensi_id' => $penarikan->id,
        ]);

        $this->actingAs($scenario['masyarakat'])
            ->get(route('masyarakat.saldo.index'))
            ->assertOk()
            ->assertSee($penarikan->kode_penarikan)
            ->assertSee('QRIS penerimaan')
            ->assertSee('Menunggu pemeriksaan');
    }

    public function test_masyarakat_can_request_cash_without_a_saved_account(): void
    {
        $scenario = $this->createScenario();

        $response = $this->actingAs($scenario['masyarakat'])
            ->post(route('masyarakat.saldo.penarikan.store'), [
                'nominal' => 5000,
                'metode_penerimaan' => 'tunai',
            ]);

        $response->assertRedirect(route('masyarakat.saldo.index'));
        $this->assertDatabaseHas('penarikan_saldo', [
            'masyarakat_id' => $scenario['masyarakat']->id,
            'rekening_id' => null,
            'qris_penerimaan_id' => null,
            'metode_penerimaan' => 'tunai',
            'status' => 'menunggu',
        ]);
        $this->assertSame('15000.00', $scenario['saldo']->fresh()->saldo_tersedia);
        $this->assertSame('5000.00', $scenario['saldo']->fresh()->saldo_ditahan);
    }

    public function test_masyarakat_cannot_request_more_than_available_balance(): void
    {
        $scenario = $this->createScenario();

        $this->actingAs($scenario['masyarakat'])
            ->from(route('masyarakat.saldo.index'))
            ->post(route('masyarakat.saldo.penarikan.store'), [
                'nominal' => 25000,
                'metode_penerimaan' => 'tunai',
            ])
            ->assertRedirect(route('masyarakat.saldo.index'))
            ->assertSessionHasErrors('nominal');

        $this->assertSame('20000.00', $scenario['saldo']->fresh()->saldo_tersedia);
        $this->assertSame('0.00', $scenario['saldo']->fresh()->saldo_ditahan);
        $this->assertDatabaseMissing('penarikan_saldo', [
            'masyarakat_id' => $scenario['masyarakat']->id,
        ]);
    }

    public function test_masyarakat_cannot_request_amount_that_exceeds_database_precision(): void
    {
        $scenario = $this->createScenario();

        $this->actingAs($scenario['masyarakat'])
            ->from(route('masyarakat.saldo.index'))
            ->post(route('masyarakat.saldo.penarikan.store'), [
                'nominal' => 10000000000000,
                'metode_penerimaan' => 'tunai',
            ])
            ->assertRedirect(route('masyarakat.saldo.index'))
            ->assertSessionHasErrors('nominal');

        $this->assertSame('20000.00', $scenario['saldo']->fresh()->saldo_tersedia);
        $this->assertSame('0.00', $scenario['saldo']->fresh()->saldo_ditahan);
        $this->assertDatabaseMissing('penarikan_saldo', [
            'masyarakat_id' => $scenario['masyarakat']->id,
        ]);
    }

    public function test_masyarakat_cannot_request_qris_without_own_saved_qris(): void
    {
        $scenario = $this->createScenario();
        $otherScenario = $this->createScenario('lain');
        Storage::fake('local');
        $this->createQris($otherScenario);

        $this->actingAs($scenario['masyarakat'])
            ->from(route('masyarakat.saldo.index'))
            ->post(route('masyarakat.saldo.penarikan.store'), [
                'nominal' => 5000,
                'metode_penerimaan' => 'qris',
            ])
            ->assertRedirect(route('masyarakat.saldo.index'))
            ->assertSessionHasErrors('metode_penerimaan');

        $this->assertSame('20000.00', $scenario['saldo']->fresh()->saldo_tersedia);
        $this->assertSame('0.00', $scenario['saldo']->fresh()->saldo_ditahan);
        $this->assertDatabaseMissing('penarikan_saldo', [
            'masyarakat_id' => $scenario['masyarakat']->id,
        ]);
    }

    public function test_pengelola_rejection_returns_held_balance_and_saves_reason(): void
    {
        $scenario = $this->createScenario();
        $penarikan = $this->createPendingWithdrawal($scenario);

        $response = $this->actingAs($scenario['pengelola'])
            ->from(route('pengelola.penarikan.index'))
            ->post(route('pengelola.penarikan.tolak', $penarikan->id), [
                'alasan_gagal' => 'Data penerima tidak dapat diverifikasi.',
            ]);

        $response->assertRedirect(route('pengelola.penarikan.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('penarikan_saldo', [
            'id' => $penarikan->id,
            'status' => 'ditolak',
            'alasan_gagal' => 'Data penerima tidak dapat diverifikasi.',
            'diproses_oleh' => $scenario['pengelola']->id,
        ]);
        $this->assertSame('20000.00', $scenario['saldo']->fresh()->saldo_tersedia);
        $this->assertSame('0.00', $scenario['saldo']->fresh()->saldo_ditahan);
        $this->assertDatabaseMissing('mutasi_saldo', [
            'referensi_tipe' => 'penarikan_saldo',
            'referensi_id' => $penarikan->id,
        ]);
    }

    public function test_pengelola_confirms_payment_once_and_records_withdrawal_mutation(): void
    {
        $scenario = $this->createScenario();
        $penarikan = $this->createPendingWithdrawal($scenario, 'disetujui');

        $this->actingAs($scenario['pengelola'])
            ->from(route('pengelola.penarikan.index'))
            ->post(route('pengelola.penarikan.selesaikan', $penarikan->id))
            ->assertRedirect(route('pengelola.penarikan.index'))
            ->assertSessionHas('success');

        $this->assertDatabaseHas('penarikan_saldo', [
            'id' => $penarikan->id,
            'status' => 'selesai',
            'diselesaikan_oleh' => $scenario['pengelola']->id,
        ]);
        $this->assertNotNull($penarikan->fresh()->selesai_at);
        $this->assertSame('12000.00', $scenario['saldo']->fresh()->saldo_tersedia);
        $this->assertSame('0.00', $scenario['saldo']->fresh()->saldo_ditahan);
        $this->assertDatabaseHas('mutasi_saldo', [
            'saldo_nasabah_id' => $scenario['saldo']->id,
            'jenis' => 'penarikan',
            'arah' => 'keluar',
            'nominal' => 8000,
            'referensi_tipe' => 'penarikan_saldo',
            'referensi_id' => $penarikan->id,
        ]);

        $this->actingAs($scenario['pengelola'])
            ->post(route('pengelola.penarikan.selesaikan', $penarikan->id))
            ->assertUnprocessable();

        $this->assertSame(1, MutasiSaldo::where('referensi_tipe', 'penarikan_saldo')
            ->where('referensi_id', $penarikan->id)
            ->count());
    }

    public function test_admin_can_monitor_but_cannot_process_withdrawals(): void
    {
        Storage::fake('local');
        $scenario = $this->createScenario();
        $qris = $this->createQris($scenario);
        $penarikan = $this->createQrisWithdrawal($scenario, $qris);

        $this->actingAs($scenario['admin'])
            ->get(route('admin.penarikan.index'))
            ->assertOk()
            ->assertSee($penarikan->kode_penarikan)
            ->assertSee('QRIS')
            ->assertDontSee('Setujui pengajuan');

        $this->actingAs($scenario['admin'])
            ->post(route('pengelola.penarikan.setujui', $penarikan->id))
            ->assertForbidden();
    }

    public function test_pengelola_cannot_view_or_process_requests_from_another_village(): void
    {
        $scenario = $this->createScenario();
        $otherScenario = $this->createScenario('lain');
        $penarikan = $this->createPendingWithdrawal($otherScenario);

        $this->actingAs($scenario['pengelola'])
            ->get(route('pengelola.penarikan.index'))
            ->assertOk()
            ->assertDontSee($penarikan->kode_penarikan);

        $this->actingAs($scenario['pengelola'])
            ->post(route('pengelola.penarikan.setujui', $penarikan->id))
            ->assertNotFound();
    }

    public function test_masyarakat_can_save_and_preview_qris_privately(): void
    {
        Storage::fake('local');
        $scenario = $this->createScenario();

        $this->actingAs($scenario['masyarakat'])
            ->post(route('masyarakat.saldo.qris.store'), [
                'qris_image' => UploadedFile::fake()->image('qris.png'),
            ])
            ->assertRedirect(route('masyarakat.saldo.index'))
            ->assertSessionHas('success');

        $qris = $scenario['masyarakat']->qrisPenerimaan()
            ->where('status', 'aktif')
            ->firstOrFail();
        Storage::disk('local')->assertExists($qris->image_path);

        $this->actingAs($scenario['masyarakat'])
            ->get(route('masyarakat.saldo.qris'))
            ->assertOk();

        $this->actingAs($scenario['masyarakat'])
            ->get(route('masyarakat.saldo.index'))
            ->assertOk()
            ->assertSee(route('masyarakat.saldo.qris'));
    }

    public function test_masyarakat_cannot_upload_a_non_image_as_qris(): void
    {
        Storage::fake('local');
        $scenario = $this->createScenario();

        $this->actingAs($scenario['masyarakat'])
            ->from(route('masyarakat.saldo.index'))
            ->post(route('masyarakat.saldo.qris.store'), [
                'qris_image' => UploadedFile::fake()->create('qris.pdf', 10, 'application/pdf'),
            ])
            ->assertRedirect(route('masyarakat.saldo.index'))
            ->assertSessionHasErrors('qris_image');

        $this->assertSame(0, $scenario['masyarakat']->qrisPenerimaan()->count());
    }

    public function test_pengelola_can_view_only_qris_for_withdrawals_in_their_village(): void
    {
        Storage::fake('local');
        $scenario = $this->createScenario();
        $otherScenario = $this->createScenario('lain');
        $qris = $this->createQris($scenario);
        $otherQris = $this->createQris($otherScenario);
        $penarikan = $this->createQrisWithdrawal($scenario, $qris);
        $otherPenarikan = $this->createQrisWithdrawal($otherScenario, $otherQris);

        $this->actingAs($scenario['pengelola'])
            ->get(route('pengelola.penarikan.qris', $penarikan->id))
            ->assertOk();

        $this->actingAs($scenario['pengelola'])
            ->get(route('pengelola.penarikan.index'))
            ->assertOk()
            ->assertSee(route('pengelola.penarikan.qris', $penarikan->id))
            ->assertSee('Lihat QRIS warga');

        $this->actingAs($scenario['pengelola'])
            ->get(route('pengelola.penarikan.qris', $otherPenarikan->id))
            ->assertNotFound();
    }

    public function test_updating_qris_does_not_change_qris_attached_to_existing_withdrawal(): void
    {
        Storage::fake('local');
        $scenario = $this->createScenario();
        $oldQris = $this->createQris($scenario);
        $penarikan = $this->createQrisWithdrawal($scenario, $oldQris);

        $this->actingAs($scenario['masyarakat'])
            ->post(route('masyarakat.saldo.qris.store'), [
                'qris_image' => UploadedFile::fake()->image('qris-baru.png'),
            ])
            ->assertRedirect(route('masyarakat.saldo.index'));

        $this->assertSame('nonaktif', $oldQris->fresh()->status);
        $this->assertSame($oldQris->id, $penarikan->fresh()->qrisPenerimaan->id);
        Storage::disk('local')->assertExists($oldQris->image_path);
    }

    /**
     * @return array{desa: Desa, masyarakat: User, pengelola: User, admin: User, saldo: SaldoNasabah}
     */
    private function createScenario(string $suffix = 'utama'): array
    {
        $desa = Desa::create([
            'nama_desa' => 'Desa Penarikan '.ucfirst($suffix),
            'kode_desa' => 'DS-'.strtoupper($suffix),
            'kecamatan' => 'Kecamatan Uji',
            'kabupaten' => 'Kabupaten Uji',
            'provinsi' => 'Provinsi Uji',
        ]);

        $masyarakat = User::factory()->create([
            'desa_id' => $desa->id,
            'bank_sampah_id' => null,
            'username' => 'masyarakat-'.$suffix,
            'email' => 'masyarakat-'.$suffix.'@example.test',
            'role' => 'masyarakat',
            'status' => 'aktif',
        ]);
        $pengelola = User::factory()->create([
            'desa_id' => $desa->id,
            'bank_sampah_id' => null,
            'username' => 'pengelola-'.$suffix,
            'email' => 'pengelola-'.$suffix.'@example.test',
            'role' => 'pengelola',
            'status' => 'aktif',
        ]);
        $admin = User::factory()->create([
            'desa_id' => $desa->id,
            'bank_sampah_id' => null,
            'username' => 'admin-'.$suffix,
            'email' => 'admin-'.$suffix.'@example.test',
            'role' => 'admin',
            'status' => 'aktif',
        ]);
        $saldo = SaldoNasabah::create([
            'masyarakat_id' => $masyarakat->id,
            'saldo_tersedia' => 20000,
            'saldo_ditahan' => 0,
        ]);

        return compact('desa', 'masyarakat', 'pengelola', 'admin', 'saldo');
    }

    /**
     * @param  array{desa: Desa, masyarakat: User, pengelola: User, admin: User, saldo: SaldoNasabah}  $scenario
     */
    private function createPendingWithdrawal(array $scenario, string $status = 'menunggu'): PenarikanSaldo
    {
        $scenario['saldo']->update([
            'saldo_tersedia' => 12000,
            'saldo_ditahan' => 8000,
        ]);

        return $scenario['masyarakat']->penarikanSaldo()->create([
            'kode_penarikan' => 'PNR-TEST-'.strtoupper(substr($scenario['masyarakat']->username, -5)),
            'saldo_nasabah_id' => $scenario['saldo']->id,
            'rekening_id' => null,
            'metode_penerimaan' => 'tunai',
            'nominal' => 8000,
            'biaya_admin' => 0,
            'nominal_diterima' => 8000,
            'tujuan_snapshot' => 'Tunai melalui Pengelola desa',
            'status' => $status,
        ]);
    }

    /**
     * @param  array{masyarakat: User}  $scenario
     */
    private function createQris(array $scenario): QrisPenerimaan
    {
        $imagePath = UploadedFile::fake()
            ->image('qris.png')
            ->store('qris-penerimaan/'.$scenario['masyarakat']->id, 'local');

        return $scenario['masyarakat']->qrisPenerimaan()->create([
            'image_path' => $imagePath,
            'status' => 'aktif',
        ]);
    }

    /**
     * @param  array{masyarakat: User, saldo: SaldoNasabah}  $scenario
     */
    private function createQrisWithdrawal(array $scenario, QrisPenerimaan $qris): PenarikanSaldo
    {
        return $scenario['masyarakat']->penarikanSaldo()->create([
            'kode_penarikan' => 'PNR-QRIS-'.strtoupper(substr($scenario['masyarakat']->username, -5)),
            'saldo_nasabah_id' => $scenario['saldo']->id,
            'rekening_id' => null,
            'qris_penerimaan_id' => $qris->id,
            'metode_penerimaan' => 'qris',
            'nominal' => 5000,
            'biaya_admin' => 0,
            'nominal_diterima' => 5000,
            'tujuan_snapshot' => 'QRIS penerimaan milik '.$scenario['masyarakat']->name,
            'status' => 'menunggu',
        ]);
    }
}
