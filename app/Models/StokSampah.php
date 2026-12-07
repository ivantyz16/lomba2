<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class StokSampah extends Model
{
    protected $table = 'stok_sampah';

    protected $fillable = [
        'bank_sampah_id',
        'kategori_sampah_id',
        'jumlah_tersedia',
        'jumlah_dipesan',
    ];

    protected function casts(): array
    {
        return [
            'jumlah_tersedia' => 'decimal:2',
            'jumlah_dipesan' => 'decimal:2',
        ];
    }

    public function bankSampah(): BelongsTo
    {
        return $this->belongsTo(BankSampah::class);
    }

    public function kategoriSampah(): BelongsTo
    {
        return $this->belongsTo(KategoriSampah::class);
    }
}
