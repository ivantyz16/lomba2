<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class PembayaranPembelian extends Model
{
    public const STATUS_PENDING = 'pending';

    public const STATUS_MENUNGGU_VERIFIKASI = 'menunggu_verifikasi';

    public const STATUS_PAID = 'paid';

    public const STATUS_FAILED = 'failed';

    public const STATUS_REFUND_PENDING = 'refund_pending';

    public const STATUS_REFUNDED = 'refunded';

    public const STATUS_REFUND_FAILED = 'refund_failed';

    protected $table = 'pembayaran_pembelian';

    protected $fillable = [
        'pembelian_id',
        'gateway',
        'gateway_order_id',
        'gateway_transaction_id',
        'metode_pembayaran',
        'nominal',
        'payment_url',
        'status',
        'paid_at',
        'expired_at',
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'decimal:2',
            'paid_at' => 'datetime',
            'expired_at' => 'datetime',
        ];
    }

    public function pembelian(): BelongsTo
    {
        return $this->belongsTo(Pembelian::class);
    }

    public function refunds(): HasMany
    {
        return $this->hasMany(RefundPembelian::class, 'pembayaran_pembelian_id');
    }

    public function refundTerbaru(): HasOne
    {
        return $this->hasOne(RefundPembelian::class, 'pembayaran_pembelian_id')->latestOfMany();
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(PembelianAuditLog::class, 'pembayaran_pembelian_id');
    }

    public function isPaid(): bool
    {
        return $this->status === self::STATUS_PAID && $this->paid_at !== null;
    }

    public function isRefundPending(): bool
    {
        return $this->status === self::STATUS_REFUND_PENDING;
    }

    public function isRefunded(): bool
    {
        return $this->status === self::STATUS_REFUNDED;
    }

    public function isRefundFailed(): bool
    {
        return $this->status === self::STATUS_REFUND_FAILED;
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_PENDING => 'Belum Dibayar',
            self::STATUS_MENUNGGU_VERIFIKASI => 'Menunggu Verifikasi',
            self::STATUS_PAID => 'Berhasil (Lunas)',
            self::STATUS_FAILED => 'Gagal / Kedaluwarsa',
            self::STATUS_REFUND_PENDING => 'Pengembalian Diproses',
            self::STATUS_REFUNDED => 'Dana Dikembalikan',
            self::STATUS_REFUND_FAILED => 'Pengembalian Gateway Gagal (Menunggu Admin)',
            default => strtoupper(str_replace('_', ' ', (string) $this->status)),
        };
    }
}
