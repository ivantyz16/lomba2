<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use LogicException;

class PembelianAuditLog extends Model
{
    public const UPDATED_AT = null;

    protected $table = 'pembelian_audit_logs';

    protected $fillable = [
        'pembelian_id',
        'pembayaran_pembelian_id',
        'user_id',
        'jenis_tindakan',
        'status_pembelian_sebelum',
        'status_pembelian_sesudah',
        'status_pembayaran_sebelum',
        'status_pembayaran_sesudah',
        'alasan',
        'metadata',
        'created_at',
    ];

    protected function casts(): array
    {
        return [
            'metadata' => 'array',
            'created_at' => 'datetime',
        ];
    }

    protected static function booted(): void
    {
        static::updating(function (): void {
            throw new LogicException('Riwayat audit pembelian tidak dapat diubah.');
        });

        static::deleting(function (): void {
            throw new LogicException('Riwayat audit pembelian tidak dapat dihapus.');
        });
    }

    public function pembelian(): BelongsTo
    {
        return $this->belongsTo(Pembelian::class, 'pembelian_id');
    }

    public function pembayaranPembelian(): BelongsTo
    {
        return $this->belongsTo(PembayaranPembelian::class, 'pembayaran_pembelian_id');
    }

    public function user(): BelongsTo
    {
        return $this->belongsTo(User::class, 'user_id');
    }
}
