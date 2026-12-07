<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Casts\Attribute;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Database\Eloquent\Relations\HasOne;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

class User extends Authenticatable
{
    use HasFactory, Notifiable;

    protected $table = 'users';

    protected $fillable = [
        'desa_id',
        'dusun_id',
        'bank_sampah_id',
        'name',
        'username',
        'email',
        'phone',
        'address',
        'foto_profil',
        'password',
        'role',
        'status',
        'armada',
    ];

    protected $hidden = [
        'password',
        'remember_token',
    ];

    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * @return Attribute<string|null, never>
     */
    protected function avatarUrl(): Attribute
    {
        return Attribute::get(function (): ?string {
            if (! $this->foto_profil) {
                return null;
            }

            if (! Storage::disk('public')->exists($this->foto_profil)) {
                return null;
            }

            return asset('storage/'.$this->foto_profil);
        });
    }

    /**
     * @return Attribute<string, never>
     */
    protected function avatarInitials(): Attribute
    {
        return Attribute::get(function (): string {
            $words = explode(' ', Str::squish((string) $this->name));
            $initials = array_map(
                fn (string $word): string => mb_substr($word, 0, 1),
                array_slice($words, 0, 2)
            );

            return strtoupper(implode('', $initials)) ?: '?';
        });
    }

    /**
     * @return Attribute<string, never>
     */
    protected function roleLabel(): Attribute
    {
        return Attribute::get(fn (): string => match ($this->role) {
            'admin' => 'Admin Desa',
            'masyarakat' => 'Masyarakat',
            'mitra' => 'Mitra Daur Ulang',
            'pengelola' => 'Pengelola Bank Sampah',
            'petugas' => 'Petugas Lapangan',
            default => ucfirst((string) $this->role),
        });
    }

    public function desa(): BelongsTo
    {
        return $this->belongsTo(Desa::class);
    }

    public function bankSampah(): BelongsTo
    {
        return $this->belongsTo(BankSampah::class);
    }

    public function Mitra(): HasOne
    {
        return $this->hasOne(ProfilMitra::class);
    }

    public function permintaanPenjemputan(): HasMany
    {
        return $this->hasMany(PermintaanPenjemputan::class, 'masyarakat_id');
    }

    public function penjemputanDitugaskan(): HasMany
    {
        return $this->hasMany(PermintaanPenjemputan::class, 'petugas_id');
    }

    public function pengirimanDitugaskan(): HasMany
    {
        return $this->hasMany(Pembelian::class, 'petugas_id');
    }

    public function setoranSampah(): HasMany
    {
        return $this->hasMany(SetoranSampah::class, 'masyarakat_id');
    }

    public function setoranDikelola(): HasMany
    {
        return $this->hasMany(SetoranSampah::class, 'pengelola_id');
    }

    public function saldoNasabah(): HasOne
    {
        return $this->hasOne(SaldoNasabah::class, 'masyarakat_id');
    }

    public function rekeningPenarikan(): HasMany
    {
        return $this->hasMany(RekeningPenarikan::class, 'masyarakat_id');
    }

    public function qrisPenerimaan(): HasMany
    {
        return $this->hasMany(QrisPenerimaan::class, 'masyarakat_id');
    }

    public function penarikanSaldo(): HasMany
    {
        return $this->hasMany(PenarikanSaldo::class, 'masyarakat_id');
    }

    public function pembelianMitra(): HasMany
    {
        return $this->hasMany(Pembelian::class, 'mitra_id');
    }

    public function pembelianDisetujui(): HasMany
    {
        return $this->hasMany(Pembelian::class, 'disetujui_oleh');
    }

    public function dusun(): BelongsTo
    {
        return $this->belongsTo(Dusun::class);
    }

    public function laporanDibuat(): HasMany
    {
        return $this->hasMany(LaporanPengaduan::class, 'pelapor_id');
    }

    public function laporanSebagaiTerlapor(): HasMany
    {
        return $this->hasMany(LaporanPengaduan::class, 'terlapor_id');
    }

    public function laporanDitangani(): HasMany
    {
        return $this->hasMany(LaporanPengaduan::class, 'ditangani_oleh');
    }

    public function riwayatLaporan(): HasMany
    {
        return $this->hasMany(RiwayatLaporan::class, 'user_id');
    }
}
