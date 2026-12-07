<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class RefundPembelian extends Model
{
    public const METODE_MIDTRANS_AUTO = 'midtrans_auto';

    public const METODE_MANUAL_ADMIN = 'manual_admin';

    public const STATUS_PENDING = 'pending';

    public const STATUS_REFUNDED = 'refunded';

    public const STATUS_FAILED = 'failed';

    protected $table = 'refund_pembelian';

    protected $fillable = [
        'pembelian_id',
        'pembayaran_pembelian_id',
        'metode_refund',
        'nominal',
        'status',
        'refund_key',
        'gateway_refund_id',
        'referensi_transaksi',
        'bukti_pengembalian',
        'catatan',
        'gateway_response',
        'diproses_oleh',
        'requested_at',
        'refunded_at',
    ];

    protected function casts(): array
    {
        return [
            'nominal' => 'decimal:2',
            'gateway_response' => 'array',
            'requested_at' => 'datetime',
            'refunded_at' => 'datetime',
        ];
    }

    public function pembelian(): BelongsTo
    {
        return $this->belongsTo(Pembelian::class, 'pembelian_id');
    }

    public function pembayaranPembelian(): BelongsTo
    {
        return $this->belongsTo(PembayaranPembelian::class, 'pembayaran_pembelian_id');
    }

    public function diprosesOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'diproses_oleh');
    }
}
