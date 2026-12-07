<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\MorphTo;

class LaporanPengaduan extends Model
{
    protected $table = 'laporan_pengaduan';

    protected $fillable = [
        'kode_laporan',
        'pelapor_id',
        'terlapor_id',
        'kategori',
        'judul',
        'kronologi',
        'referensi_tipe',
        'referensi_id',
        'status',
        'keputusan',
        'hasil_pemeriksaan',
        'ditangani_oleh',
        'tanggal_selesai',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_selesai' => 'datetime',
        ];
    }

    public function pelapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'pelapor_id');
    }

    public function terlapor(): BelongsTo
    {
        return $this->belongsTo(User::class, 'terlapor_id');
    }

    public function ditanganiOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditangani_oleh');
    }

    public function bukti(): HasMany
    {
        return $this->hasMany(BuktiLaporan::class, 'laporan_id');
    }

    public function riwayat(): HasMany
    {
        return $this->hasMany(RiwayatLaporan::class, 'laporan_id');
    }

    public function referensi(): MorphTo
    {
        return $this->morphTo(__FUNCTION__, 'referensi_tipe', 'referensi_id');
    }
}
