<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class BankSampah extends Model
{
    protected $table = 'bank_sampah';

    protected $fillable = [
        'desa_id',
        'nama_bank',
        'kode_bank',
        'alamat',
        'latitude',
        'longitude',
        'phone',
        'status',
    ];

    protected function casts(): array
    {
        return [
            'latitude' => 'decimal:7',
            'longitude' => 'decimal:7',
        ];
    }

    public function desa(): BelongsTo
    {
        return $this->belongsTo(Desa::class);
    }

   public function pengelola()
    {
        return $this->hasOne(User::class, 'bank_sampah_id')->where('role', 'pengelola');
    }

    // Alias agar pemanggilan ->with('user') atau $bank->user tetap jalan
    public function user()
    {
        return $this->hasOne(User::class, 'bank_sampah_id')->where('role', 'pengelola');
    }

    // Semua user (pengelola, petugas, nasabah) di unit ini
    public function users()
    {
        return $this->hasMany(User::class, 'bank_sampah_id');
    }


    public function permintaanPenjemputan(): HasMany
    {
        return $this->hasMany(PermintaanPenjemputan::class);
    }

    public function setoranSampah(): HasMany
    {
        return $this->hasMany(SetoranSampah::class);
    }

    public function stokSampah(): HasMany
    {
        return $this->hasMany(StokSampah::class);
    }

    public function mutasiStok(): HasMany
    {
        return $this->hasMany(MutasiStok::class);
    }

    public function pembelian(): HasMany
    {
        return $this->hasMany(Pembelian::class);
    }
}
