<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class SetoranSampah extends Model
{
    protected $table = 'setoran_sampah';

    protected $fillable = [
        'kode_setoran',
        'masyarakat_id',
        'bank_sampah_id',
        'pengelola_id',
        'penjemputan_id',
        'tanggal_setoran',
        'total_berat',
        'total_nilai',
        'status',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_setoran' => 'datetime',
            'total_berat' => 'decimal:2',
            'total_nilai' => 'decimal:2',
        ];
    }

    public function masyarakat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'masyarakat_id');
    }

    public function bankSampah(): BelongsTo
    {
        return $this->belongsTo(BankSampah::class);
    }

    public function pengelola(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pengelola_id');
    }

    public function permintaanPenjemputan(): BelongsTo
    {
        return $this->belongsTo(PermintaanPenjemputan::class, 'penjemputan_id');
    }

    public function detailSetoran(): HasMany
    {
        return $this->hasMany(DetailSetoran::class, 'setoran_id');
    }
}
