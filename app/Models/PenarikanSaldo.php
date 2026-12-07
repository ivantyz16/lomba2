<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PenarikanSaldo extends Model
{
    protected $table = 'penarikan_saldo';

    protected $fillable = [
        'kode_penarikan',
        'masyarakat_id',
        'saldo_nasabah_id',
        'rekening_id',
        'qris_penerimaan_id',
        'metode_penerimaan',
        'nominal',
        'biaya_admin',
        'nominal_diterima',
        'tujuan_snapshot',
        'gateway',
        'gateway_reference',
        'status',
        'alasan_gagal',
        'diproses_at',
        'diproses_oleh',
        'selesai_at',
        'diselesaikan_oleh',
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'decimal:2',
            'biaya_admin' => 'decimal:2',
            'nominal_diterima' => 'decimal:2',
            'diproses_at' => 'datetime',
            'selesai_at' => 'datetime',
        ];
    }

    public function masyarakat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'masyarakat_id');
    }

    public function saldoNasabah(): BelongsTo
    {
        return $this->belongsTo(SaldoNasabah::class);
    }

    public function rekening(): BelongsTo
    {
        return $this->belongsTo(RekeningPenarikan::class, 'rekening_id');
    }

    public function qrisPenerimaan(): BelongsTo
    {
        return $this->belongsTo(QrisPenerimaan::class, 'qris_penerimaan_id');
    }

    public function diprosesOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }

    public function diselesaikanOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diselesaikan_oleh');
    }
}
