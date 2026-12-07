<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class DetailPenjemputan extends Model
{
    protected $table = 'detail_penjemputan';

    protected $guarded = ['id'];

    protected $casts = [
        'perkiraan_berat' => 'decimal:2',
    ];

    public function penjemputan()
    {
        return $this->belongsTo(PermintaanPenjemputan::class, 'penjemputan_id');
    }

    public function kategoriSampah()
    {
        return $this->belongsTo(KategoriSampah::class, 'kategori_sampah_id');
    }
}