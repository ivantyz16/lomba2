<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SaldoNasabah extends Model
{
    protected $table = 'saldo_nasabah';

    protected $fillable = [
        'masyarakat_id',
        'saldo_tersedia',
        'saldo_ditahan',
    ];

    protected function casts(): array
    {
        return [
            'saldo_tersedia' => 'decimal:2',
            'saldo_ditahan' => 'decimal:2',
        ];
    }

    public function masyarakat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'masyarakat_id');
    }

    public function mutasiSaldo(): HasMany
    {
        return $this->hasMany(MutasiSaldo::class);
    }

    public function penarikanSaldo(): HasMany
    {
        return $this->hasMany(PenarikanSaldo::class);
    }
}
