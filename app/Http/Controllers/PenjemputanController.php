<?php

namespace App\Http\Controllers;

use App\Models\BankSampah;
use App\Models\KategoriSampah;
use App\Models\PermintaanPenjemputan;
use Carbon\Carbon;
use Closure;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenjemputanController extends Controller
{
    public function index(): View
    {
        $riwayat = PermintaanPenjemputan::with(['bankSampah', 'petugas', 'details.kategoriSampah'])
            ->where('masyarakat_id', Auth::id())
            ->latest()
            ->get();

        $totalPengajuan = $riwayat->count();
        $menunggu = $riwayat->where('status', 'menunggu')->count();
        $diproses = $riwayat->whereIn('status', ['dijadwalkan', 'dalam_perjalanan'])->count();
        $selesai = $riwayat->where('status', 'selesai')->count();

        return view('masyarakat.penjemputan-index', compact(
            'riwayat',
            'totalPengajuan',
            'menunggu',
            'diproses',
            'selesai'
        ));
    }

    public function cancel(int $id): RedirectResponse
    {
        $penjemputan = DB::transaction(function () use ($id) {
            $penjemputan = PermintaanPenjemputan::where('masyarakat_id', Auth::id())
                ->lockForUpdate()
                ->findOrFail($id);

            if ($penjemputan->status !== 'menunggu' || $penjemputan->petugas_id !== null) {
                abort(422, 'Pengajuan yang sudah diambil Petugas tidak dapat dibatalkan.');
            }

            $penjemputan->update(['status' => 'dibatalkan']);

            return $penjemputan;
        });

        return back()->with('success', 'Pengajuan penjemputan '.$penjemputan->kode_penjemputan.' berhasil dibatalkan.');
    }

    public function create(): View
    {
        $bankSampahs = $this->bankSampahDenganPetugasAktif()
            ->orderBy('nama_bank')
            ->get();
        $kategoris = KategoriSampah::where('status', 'aktif')->get();

        return view('masyarakat.penjemputan', compact('bankSampahs', 'kategoris'));
    }

    private function bankSampahDenganPetugasAktif(): Builder
    {
        return BankSampah::query()
            ->where('status', 'aktif')
            ->whereHas('users', fn (Builder $query) => $query
                ->where('role', 'petugas')
                ->whereRaw('LOWER(status) = ?', ['aktif']));
    }

    public function store(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'bank_sampah_id' => [
                'required',
                Rule::exists('bank_sampah', 'id')->where('status', 'aktif'),
                function (string $attribute, mixed $value, Closure $fail): void {
                    $tersedia = $this->bankSampahDenganPetugasAktif()
                        ->whereKey($value)
                        ->exists();

                    if (! $tersedia) {
                        $fail('Bank sampah yang dipilih belum memiliki petugas aktif. Silakan pilih bank sampah lain.');
                    }
                },
            ],
            'alamat_penjemputan' => 'required|string|max:1000',
            'tanggal' => 'required|date|after_or_equal:today',
            'waktu' => 'required|in:pagi,siang',
            'latitude' => 'nullable|numeric|between:-90,90',
            'longitude' => 'nullable|numeric|between:-180,180',
            'catatan' => 'nullable|string|max:1000',
            'items' => 'required|array|min:1',
            'items.*.kategori_sampah_id' => 'required|distinct|exists:kategori_sampah,id',
            'items.*.perkiraan_berat' => 'required|numeric|min:0.1',
        ], [
            'bank_sampah_id.required' => 'Silakan pilih bank sampah tujuan.',
            'alamat_penjemputan.required' => 'Alamat penjemputan wajib diisi.',
            'tanggal.required' => 'Tanggal penjemputan wajib dipilih.',
            'tanggal.after_or_equal' => 'Tanggal penjemputan minimal hari ini.',
            'waktu.required' => 'Sesi waktu penjemputan wajib dipilih.',
            'items.required' => 'Minimal tambahkan 1 kategori sampah yang akan dijemput.',
            'items.*.kategori_sampah_id.required' => 'Kategori sampah pada setiap baris wajib dipilih.',
            'items.*.kategori_sampah_id.distinct' => 'Kategori sampah tidak boleh dipilih ganda dalam satu pengajuan.',
            'items.*.perkiraan_berat.required' => 'Perkiraan berat/jumlah sampah wajib diisi.',
            'items.*.perkiraan_berat.min' => 'Perkiraan berat minimal 0.1.',
        ]);

        $jamMulai = $validated['waktu'] === 'siang' ? '13:00:00' : '08:00:00';
        $jadwalPenjemputan = Carbon::parse($validated['tanggal'].' '.$jamMulai);

        $kode = DB::transaction(function () use ($validated, $jadwalPenjemputan) {
            do {
                $kodeBaru = 'JPT-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));
            } while (PermintaanPenjemputan::where('kode_penjemputan', $kodeBaru)->exists());

            $penjemputan = PermintaanPenjemputan::create([
                'kode_penjemputan' => $kodeBaru,
                'masyarakat_id' => Auth::id(),
                'bank_sampah_id' => $validated['bank_sampah_id'],
                'petugas_id' => null,
                'alamat_penjemputan' => $validated['alamat_penjemputan'],
                'latitude' => $validated['latitude'],
                'longitude' => $validated['longitude'],
                'jadwal_penjemputan' => $jadwalPenjemputan,
                'catatan' => $validated['catatan'] ?? null,
                'status' => 'menunggu',
            ]);

            foreach ($validated['items'] as $item) {
                $penjemputan->details()->create([
                    'kategori_sampah_id' => $item['kategori_sampah_id'],
                    'perkiraan_berat' => $item['perkiraan_berat'],
                ]);
            }

            return $kodeBaru;
        });

        return redirect()
            ->route('masyarakat.setoran')
            ->with('success', 'Pengajuan penjemputan dengan kode '.$kode.' berhasil dikirim dan menunggu Petugas tersedia mengambil tugas.');
    }

    public function penugasan(): View
    {
        $admin = Auth::user();
        $permintaans = PermintaanPenjemputan::with([
            'masyarakat',
            'bankSampah',
            'petugas',
            'details.kategoriSampah',
        ])->whereHas('bankSampah', fn ($query) => $query->where('desa_id', $admin->desa_id))
            ->latest('jadwal_penjemputan')
            ->get();

        $bankSampahs = BankSampah::where('desa_id', $admin->desa_id)
            ->orderBy('nama_bank')
            ->get();

        $totalPermintaan = $permintaans->count();
        $menunggu = $permintaans->where('status', 'menunggu')->count();
        $dalamPerjalanan = $permintaans->where('status', 'dalam_perjalanan')->count();
        $selesai = $permintaans->where('status', 'selesai')->count();

        return view('pengelola.jemputan', compact(
            'permintaans',
            'bankSampahs',
            'totalPermintaan',
            'menunggu',
            'dalamPerjalanan',
            'selesai'
        ));
    }

    public function monitoringPengelola(): View
    {
        $bankSampahId = Auth::user()->bank_sampah_id;
        abort_unless($bankSampahId, 403, 'Akun Pengelola belum terhubung ke Bank Sampah.');

        $permintaans = PermintaanPenjemputan::with([
            'masyarakat',
            'bankSampah',
            'petugas',
            'details.kategoriSampah',
        ])->where('bank_sampah_id', $bankSampahId)
            ->latest('jadwal_penjemputan')
            ->get();

        $bankSampahs = BankSampah::whereKey($bankSampahId)->get();
        $totalPermintaan = $permintaans->count();
        $menunggu = $permintaans->where('status', 'menunggu')->count();
        $dalamPerjalanan = $permintaans->where('status', 'dalam_perjalanan')->count();
        $selesai = $permintaans->where('status', 'selesai')->count();

        return view('pengelola.jemputan', compact(
            'permintaans',
            'bankSampahs',
            'totalPermintaan',
            'menunggu',
            'dalamPerjalanan',
            'selesai'
        ));
    }
}
