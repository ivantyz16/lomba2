<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class QrisPenerimaan extends Model
{
    protected $table = 'qris_penerimaan';

    protected $fillable = [
        'masyarakat_id',
        'image_path',
        'status',
    ];

    public function masyarakat(): BelongsTo
    {
        return $this->belongsTo(User::class, 'masyarakat_id');
    }

    public function penarikanSaldo(): HasMany
    {
        return $this->hasMany(PenarikanSaldo::class, 'qris_penerimaan_id');
    }
}
