<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class MutasiSaldo extends Model
{
    protected $table = 'mutasi_saldo';

    protected $fillable = [
        'saldo_nasabah_id',
        'jenis',
        'arah',
        'nominal',
        'referensi_tipe',
        'referensi_id',
        'keterangan',
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'decimal:2',
        ];
    }

    public function saldoNasabah(): BelongsTo
    {
        return $this->belongsTo(SaldoNasabah::class);
    }
}
