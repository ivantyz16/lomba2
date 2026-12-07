<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Desa extends Model
{
    protected $table = 'desa';

    protected $fillable = [
        'nama_desa',
        'kode_desa',
        'kecamatan',
        'kabupaten',
        'provinsi',
        'alamat',
        'status',
    ];

    public function bankSampah(): HasMany
    {
        return $this->hasMany(BankSampah::class);
    }

    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }
}
