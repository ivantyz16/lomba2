<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Facades\Storage;

class KategoriSampah extends Model
{
    protected $table = 'kategori_sampah';

    protected $fillable = [
        'nama_kategori',
        'kode_kategori',
        'deskripsi',
        'satuan',
        'status',
        'gambar',
    ];

   // app/Models/KategoriSampah.php
    public function hargaSampah()
    {
        // Mengambil 1 data harga terbaru dari tabel harga_sampah
        return $this->hasOne(HargaSampah::class, 'kategori_sampah_id')->latestOfMany();
    }

    public function detailSetoran(): HasMany
    {
        return $this->hasMany(DetailSetoran::class);
    }

    public function stokSampah(): HasMany
    {
        return $this->hasMany(StokSampah::class);
    }

    public function mutasiStok(): HasMany
    {
        return $this->hasMany(MutasiStok::class);
    }

    public function detailPembelian(): HasMany
    {
        return $this->hasMany(DetailPembelian::class);
    }

    public function getGambarUrlAttribute(): string
    {
        if ($this->gambar) {
            return str_starts_with($this->gambar, 'http')
                ? $this->gambar
                : Storage::url($this->gambar);
        }

        return asset('images/placeholder-sampah.jpg');
    }
}
