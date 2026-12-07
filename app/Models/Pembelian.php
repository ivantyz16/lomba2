<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;

class Pembelian extends Model
{
    public const STATUS_MENUNGGU = 'menunggu';

    public const STATUS_MENUNGGU_PEMBAYARAN = 'menunggu_pembayaran';

    public const STATUS_MENUNGGU_VERIFIKASI = 'menunggu_verifikasi';

    public const STATUS_MENUNGGU_PERSETUJUAN = 'menunggu_persetujuan';

    public const STATUS_DIBAYAR = 'dibayar';

    public const STATUS_DISETUJUI = 'disetujui';

    public const STATUS_DIPROSES = 'diproses';

    public const STATUS_DITOLAK = 'ditolak';

    public const STATUS_SELESAI = 'selesai';

    public const STATUS_DIBATALKAN = 'dibatalkan';

    protected $table = 'pembelian';

    protected $fillable = [
        'kode_pembelian',
        'mitra_id',
        'bank_sampah_id',
        'petugas_id',
        'tanggal_pengajuan',
        'jadwal_pengiriman',
        'catatan_pengiriman',
        'total_berat',
        'total_harga',
        'metode_pembayaran',
        'bukti_gambar',
        'status',
        'alasan_penolakan',
        'disetujui_oleh',
        'ditolak_oleh',
        'disetujui_at',
        'ditolak_at',
        'selesai_at',
    ];

    protected function casts(): array
    {
        return [
            'tanggal_pengajuan' => 'datetime',
            'jadwal_pengiriman' => 'datetime',
            'total_berat' => 'decimal:2',
            'total_harga' => 'decimal:2',
            'disetujui_at' => 'datetime',
            'ditolak_at' => 'datetime',
            'selesai_at' => 'datetime',
        ];
    }

    public function mitra(): BelongsTo
    {
        return $this->belongsTo(User::class, 'mitra_id');
    }

    public function petugas(): BelongsTo
    {
        return $this->belongsTo(User::class, 'petugas_id');
    }

    public function bankSampah(): BelongsTo
    {
        return $this->belongsTo(BankSampah::class, 'bank_sampah_id');
    }

    public function disetujuiOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'disetujui_oleh');
    }

    public function ditolakOleh(): BelongsTo
    {
        return $this->belongsTo(User::class, 'ditolak_oleh');
    }

    public function detailPembelian(): HasMany
    {
        return $this->hasMany(DetailPembelian::class, 'pembelian_id');
    }

    public function pembayaranPembelian(): HasOne
    {
        return $this->hasOne(PembayaranPembelian::class, 'pembelian_id')->latestOfMany();
    }

    public function pembayaran(): HasOne
    {
        return $this->hasOne(PembayaranPembelian::class, 'pembelian_id')
            ->latestOfMany();
    }

    public function refundPembelian(): HasMany
    {
        return $this->hasMany(RefundPembelian::class, 'pembelian_id');
    }

    public function refundTerbaru(): HasOne
    {
        return $this->hasOne(RefundPembelian::class, 'pembelian_id')->latestOfMany();
    }

    public function auditLogs(): HasMany
    {
        return $this->hasMany(PembelianAuditLog::class, 'pembelian_id')->latest('created_at')->latest('id');
    }

    public function statusLabel(): string
    {
        return match ($this->status) {
            self::STATUS_MENUNGGU, self::STATUS_MENUNGGU_PEMBAYARAN => 'Menunggu Pembayaran',
            self::STATUS_MENUNGGU_VERIFIKASI => 'Menunggu Verifikasi',
            self::STATUS_MENUNGGU_PERSETUJUAN, self::STATUS_DIBAYAR => 'Menunggu Persetujuan',
            self::STATUS_DISETUJUI => 'Disetujui',
            self::STATUS_DIPROSES => 'Diproses',
            self::STATUS_DITOLAK => 'Ditolak',
            self::STATUS_SELESAI => 'Selesai',
            self::STATUS_DIBATALKAN => 'Dibatalkan',
            default => strtoupper(str_replace('_', ' ', (string) $this->status)),
        };
    }
}
