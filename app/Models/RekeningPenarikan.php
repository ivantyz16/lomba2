<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class RekeningPenarikan extends Model
{
    protected $table = 'rekening_penarikan';

    protected $fillable = [
        'masyarakat_id',
        'jenis',
        'nama_provider',
        'nama_pemilik',
        'nomor_tujuan',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'nomor_tujuan' => 'encrypted',
        ];
    }

    public function masyarakat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'masyarakat_id');
    }

    public function penarikanSaldo(): HasMany
    {
        return $this->hasMany(PenarikanSaldo::class, 'rekening_id');
    }
}
