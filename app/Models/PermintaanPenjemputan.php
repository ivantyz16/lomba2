<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PermintaanPenjemputan extends Model
{
    protected $table = 'permintaan_penjemputan';

    protected $fillable = [
        'kode_penjemputan',
        'masyarakat_id',
        'bank_sampah_id',
        'petugas_id',
        'alamat_penjemputan',
        'latitude',
        'longitude',
        'jadwal_penjemputan',
        'catatan',
        'status',
        'waktu_diambil',
        'foto_bukti',
        'tahap_penjemputan',
    ];

    public function details()
    {
        return $this->hasMany(DetailPenjemputan::class, 'penjemputan_id');
    }

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
            'jadwal_penjemputan' => 'datetime',
            'waktu_diambil' => 'datetime',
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

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }
}
