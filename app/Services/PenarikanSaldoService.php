<?php

namespace App\Services;

use App\Models\MutasiSaldo;
use App\Models\PenarikanSaldo;
use App\Models\QrisPenerimaan;
use App\Models\SaldoNasabah;
use App\Models\User;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\ValidationException;

class PenarikanSaldoService
{
    /**
     * @param  array{nominal: int|string, metode_penerimaan: string}  $data
     */
    public function ajukan(User $masyarakat, array $data): PenarikanSaldo
    {
        return DB::transaction(function () use ($masyarakat, $data): PenarikanSaldo {
            $saldo = SaldoNasabah::where('masyarakat_id', $masyarakat->id)
                ->lockForUpdate()
                ->firstOrFail();
            $nominal = (int) $data['nominal'];

            if ((float) $saldo->saldo_tersedia < $nominal) {
                throw ValidationException::withMessages([
                    'nominal' => 'Saldo tersedia tidak mencukupi untuk nominal penarikan ini.',
                ]);
            }

            $qrisPenerimaan = null;
            $tujuanSnapshot = 'Tunai melalui Pengelola desa';

            if ($data['metode_penerimaan'] === 'qris') {
                $qrisPenerimaan = QrisPenerimaan::where('masyarakat_id', $masyarakat->id)
                    ->where('status', 'aktif')
                    ->lockForUpdate()
                    ->orderByDesc('id')
                    ->first();

                if (! $qrisPenerimaan) {
                    throw ValidationException::withMessages([
                        'metode_penerimaan' => 'Simpan QRIS penerimaan terlebih dahulu sebelum mengajukan penarikan dengan QRIS.',
                    ]);
                }

                $tujuanSnapshot = 'QRIS penerimaan milik '.$masyarakat->name;
            }

            $penarikan = $masyarakat->penarikanSaldo()->create([
                'kode_penarikan' => 'PNR-'.now()->format('ymd').'-'.Str::upper(Str::random(8)),
                'saldo_nasabah_id' => $saldo->id,
                'rekening_id' => null,
                'qris_penerimaan_id' => $qrisPenerimaan?->id,
                'metode_penerimaan' => $data['metode_penerimaan'],
                'nominal' => $nominal,
                'biaya_admin' => 0,
                'nominal_diterima' => $nominal,
                'tujuan_snapshot' => $tujuanSnapshot,
                'status' => 'menunggu',
            ]);

            $saldo->decrement('saldo_tersedia', $nominal);
            $saldo->increment('saldo_ditahan', $nominal);

            return $penarikan;
        });
    }

    public function setujui(PenarikanSaldo $penarikan, User $pengelola): void
    {
        DB::transaction(function () use ($penarikan, $pengelola): void {
            $penarikanTerkunci = PenarikanSaldo::lockForUpdate()->findOrFail($penarikan->id);

            if ($penarikanTerkunci->status !== 'menunggu') {
                abort(422, 'Pengajuan ini tidak lagi menunggu persetujuan.');
            }

            $penarikanTerkunci->update([
                'status' => 'disetujui',
                'diproses_at' => now(),
                'diproses_oleh' => $pengelola->id,
            ]);
        });
    }

    public function tolak(PenarikanSaldo $penarikan, User $pengelola, string $alasan): void
    {
        DB::transaction(function () use ($penarikan, $pengelola, $alasan): void {
            $penarikanTerkunci = PenarikanSaldo::lockForUpdate()->findOrFail($penarikan->id);

            if ($penarikanTerkunci->status !== 'menunggu') {
                abort(422, 'Hanya pengajuan yang menunggu yang dapat ditolak.');
            }

            $saldo = SaldoNasabah::whereKey($penarikanTerkunci->saldo_nasabah_id)
                ->lockForUpdate()
                ->firstOrFail();
            $this->pastikanSaldoDitahanCukup($saldo, $penarikanTerkunci);

            $nominal = (float) $penarikanTerkunci->nominal;
            $saldo->decrement('saldo_ditahan', $nominal);
            $saldo->increment('saldo_tersedia', $nominal);

            $penarikanTerkunci->update([
                'status' => 'ditolak',
                'alasan_gagal' => $alasan,
                'diproses_at' => now(),
                'diproses_oleh' => $pengelola->id,
            ]);
        });
    }

    public function selesaikan(PenarikanSaldo $penarikan, User $pengelola): void
    {
        DB::transaction(function () use ($penarikan, $pengelola): void {
            $penarikanTerkunci = PenarikanSaldo::lockForUpdate()->findOrFail($penarikan->id);

            if ($penarikanTerkunci->status !== 'disetujui') {
                abort(422, 'Pembayaran hanya dapat dikonfirmasi untuk pengajuan yang disetujui.');
            }

            $saldo = SaldoNasabah::whereKey($penarikanTerkunci->saldo_nasabah_id)
                ->lockForUpdate()
                ->firstOrFail();
            $this->pastikanSaldoDitahanCukup($saldo, $penarikanTerkunci);

            $nominal = (float) $penarikanTerkunci->nominal;
            $saldo->decrement('saldo_ditahan', $nominal);

            MutasiSaldo::create([
                'saldo_nasabah_id' => $saldo->id,
                'jenis' => 'penarikan',
                'arah' => 'keluar',
                'nominal' => $nominal,
                'referensi_tipe' => 'penarikan_saldo',
                'referensi_id' => $penarikanTerkunci->id,
                'keterangan' => 'Penarikan '.$penarikanTerkunci->kode_penarikan.' telah dibayarkan.',
            ]);

            $penarikanTerkunci->update([
                'status' => 'selesai',
                'selesai_at' => now(),
                'diselesaikan_oleh' => $pengelola->id,
            ]);
        });
    }

    private function pastikanSaldoDitahanCukup(SaldoNasabah $saldo, PenarikanSaldo $penarikan): void
    {
        if ((float) $saldo->saldo_ditahan < (float) $penarikan->nominal) {
            abort(422, 'Saldo tertahan tidak mencukupi untuk menyelesaikan pengajuan ini.');
        }
    }
}
