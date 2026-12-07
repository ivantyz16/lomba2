<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class BuktiLaporan extends Model
{
    protected $table = 'bukti_laporan';

    protected $fillable = [
        'laporan_id',
        'file',
        'keterangan',
    ];

    public function laporan(): BelongsTo
    {
        return $this->belongsTo(LaporanPengaduan::class, 'laporan_id');
    }

    public function isGambar(): bool
    {
        return in_array(strtolower(pathinfo($this->file, PATHINFO_EXTENSION)), ['jpg', 'jpeg', 'png'], true);
    }
}
