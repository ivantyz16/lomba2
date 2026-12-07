<?php

namespace App\Http\Controllers;

use App\Models\LaporanPengaduan;
use App\Models\User;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;
use Throwable;

class PelaporanController extends Controller
{
    private const KATEGORI = [
        'Transaksi Setoran',
        'Saldo & Penarikan',
        'Transaksi Mitra',
        'Penjemputan',
        'Lainnya',
    ];

    private const ROLE_TERLAPOR = ['pengelola', 'masyarakat', 'mitra', 'petugas'];

    public function index(Request $request): View
    {
        $user = $request->user();
        $laporans = $user->laporanDibuat()
            ->with('terlapor')
            ->latest('created_at')
            ->latest('id')
            ->paginate(10);

        return view($user->role.'.pelaporan.index', [
            'role' => $user->role,
            'laporans' => $laporans,
        ]);
    }

    public function create(Request $request): View
    {
        $user = $request->user();
        $pihakTerlapor = $this->pihakTerlapor($user)
            ->orderBy('name')
            ->get(['id', 'name', 'role']);

        return view($user->role.'.pelaporan.create', [
            'role' => $user->role,
            'pihakTerlapor' => $pihakTerlapor,
            'kategoriLaporan' => self::KATEGORI,
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validate([
            'pihak' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(function ($query) use ($user): void {
                    $query->whereIn('role', self::ROLE_TERLAPOR)
                        ->where('status', 'aktif')
                        ->where('id', '<>', $user->getKey());

                    if ($user->desa_id === null) {
                        $query->whereNotNull('desa_id');

                        return;
                    }

                    $query->where(function ($query) use ($user): void {
                        $query->where('desa_id', $user->desa_id)
                            ->orWhere(fn ($query) => $query->where('role', 'mitra')->whereNull('desa_id'));
                    });
                }),
            ],
            'kategori' => ['required', Rule::in(self::KATEGORI)],
            'judul' => ['required', 'string', 'max:255'],
            'kronologi' => ['required', 'string', 'min:20', 'max:10000'],
            'bukti' => ['nullable', 'array', 'max:5'],
            'bukti.*' => ['required', 'file', 'mimes:jpg,jpeg,png,pdf', 'extensions:jpg,jpeg,png,pdf', 'max:5120'],
        ], [
            'pihak.exists' => 'Pihak yang dilaporkan harus pengguna aktif lain dengan role yang dapat dipilih.',
            'kategori.in' => 'Kategori laporan yang dipilih tidak tersedia.',
            'kronologi.min' => 'Kronologi harus berisi setidaknya 20 karakter.',
            'bukti.max' => 'Maksimal 5 berkas bukti yang dapat diunggah.',
            'bukti.*.mimes' => 'Bukti harus berupa JPG, PNG, atau PDF.',
            'bukti.*.extensions' => 'Ekstensi bukti harus JPG, PNG, atau PDF.',
            'bukti.*.max' => 'Ukuran setiap berkas bukti maksimal 5 MB.',
        ]);

        $kodeLaporan = $this->buatKodeLaporan();
        $berkasTersimpan = [];

        try {
            foreach ($request->file('bukti', []) ?? [] as $berkas) {
                $path = $berkas->store('laporan/'.$kodeLaporan, 'local');

                if ($path === false) {
                    throw new \RuntimeException('Berkas bukti gagal disimpan.');
                }

                $berkasTersimpan[] = [
                    'path' => $path,
                    'nama' => $berkas->getClientOriginalName(),
                ];
            }

            $laporan = DB::transaction(function () use ($validated, $user, $kodeLaporan, $berkasTersimpan): LaporanPengaduan {
                $laporan = $user->laporanDibuat()->create([
                    'kode_laporan' => $kodeLaporan,
                    'terlapor_id' => $validated['pihak'],
                    'kategori' => $validated['kategori'],
                    'judul' => $validated['judul'],
                    'kronologi' => $validated['kronologi'],
                    'status' => 'diajukan',
                ]);

                foreach ($berkasTersimpan as $berkas) {
                    $laporan->bukti()->create([
                        'file' => $berkas['path'],
                        'keterangan' => $berkas['nama'],
                    ]);
                }

                $laporan->riwayat()->create([
                    'user_id' => $user->getKey(),
                    'status_sebelumnya' => null,
                    'status_baru' => 'diajukan',
                    'catatan' => 'Laporan diterima.',
                ]);

                return $laporan;
            });
        } catch (Throwable $exception) {
            Storage::disk('local')->delete(array_column($berkasTersimpan, 'path'));

            throw $exception;
        }

        return redirect()
            ->route($user->role.'.pelaporan.show', $laporan->kode_laporan)
            ->with('success', 'Laporan '.$laporan->kode_laporan.' berhasil dikirim.');
    }

    public function show(Request $request, string $nomor): View
    {
        $user = $request->user();
        $laporan = $user->laporanDibuat()
            ->with([
                'terlapor',
                'ditanganiOleh',
                'bukti' => fn ($query) => $query->orderBy('id'),
                'riwayat' => fn ($query) => $query->with('user')->orderBy('created_at')->orderBy('id'),
            ])
            ->where('kode_laporan', $nomor)
            ->firstOrFail();

        return view($user->role.'.pelaporan.show', [
            'role' => $user->role,
            'nomor' => $nomor,
            'laporan' => $laporan,
        ]);
    }

    public function downloadEvidence(Request $request, string $nomor, int $buktiId)
    {
        $laporan = $request->user()->laporanDibuat()
            ->where('kode_laporan', $nomor)
            ->firstOrFail();
        $bukti = $laporan->bukti()->findOrFail($buktiId);

        abort_unless(Storage::disk('local')->exists($bukti->file), 404);

        return Storage::disk('local')->download($bukti->file, $bukti->keterangan ?: basename($bukti->file));
    }

    public function previewEvidence(Request $request, string $nomor, int $buktiId): StreamedResponse
    {
        $laporan = $request->user()->laporanDibuat()
            ->where('kode_laporan', $nomor)
            ->firstOrFail();
        $bukti = $laporan->bukti()->findOrFail($buktiId);

        abort_unless($bukti->isGambar(), 404);
        abort_unless(Storage::disk('local')->exists($bukti->file), 404);

        return Storage::disk('local')->response($bukti->file);
    }

    private function buatKodeLaporan(): string
    {
        do {
            $kodeLaporan = 'LP-'.now()->format('Ymd').'-'.Str::upper(Str::random(6));
        } while (LaporanPengaduan::where('kode_laporan', $kodeLaporan)->exists());

        return $kodeLaporan;
    }

    private function pihakTerlapor(User $user): Builder
    {
        return User::query()
            ->whereIn('role', self::ROLE_TERLAPOR)
            ->where('status', 'aktif')
            ->where('id', '<>', $user->getKey())
            ->where(function (Builder $query) use ($user): void {
                if ($user->desa_id === null) {
                    $query->whereNotNull('desa_id');

                    return;
                }

                $query->where('desa_id', $user->desa_id)
                    ->orWhere(fn (Builder $query) => $query->where('role', 'mitra')->whereNull('desa_id'));
            });
    }
}
