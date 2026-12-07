<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RiwayatLaporan extends Model
{
    protected $table = 'riwayat_laporan';

    protected $fillable = [
        'laporan_id',
        'user_id',
        'status_sebelumnya',
        'status_baru',
        'catatan',
    ];

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(LaporanPengaduan::class, 'laporan_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class);
    }
}
