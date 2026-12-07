<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Dusun extends Model
{
    protected $table = 'dusun';

    protected $guarded = ['id'];

    protected $fillable = [
        'desa_id',
        'nama_dusun',
        'kode_dusun',
        'keterangan',
        'status',
    ];

    public function desa()
    {
        return $this->belongsTo(Desa::class);
    }

    public function users()
    {
        return $this->hasMany(User::class);
    }
}
