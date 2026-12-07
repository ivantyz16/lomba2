<?php

namespace App\Http\Controllers;

use App\Models\BankSampah;
use App\Models\LaporanPengaduan;
use App\Models\MutasiSaldo;
use App\Models\Pembelian;
use App\Models\PenarikanSaldo;
use App\Models\PermintaanPenjemputan;
use App\Models\SetoranSampah;
use App\Models\StokSampah;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class AdminController extends Controller
{
    public function index()
    {
        // =====================================
        // STATISTIK UTAMA
        // =====================================

        $totalNasabah = User::where('role', 'masyarakat')->count();

        $totalBankSampah = BankSampah::count();

        $totalSetoran = SetoranSampah::count();

        $totalBeratSampah = SetoranSampah::sum('total_berat');

        $totalNilaiSetoran = SetoranSampah::sum('total_nilai');

        $totalPenjemputan = PermintaanPenjemputan::count();

        $totalPembelian = Pembelian::count();

        $totalStokTersedia = StokSampah::sum('jumlah_tersedia');

        $totalStokDipesan = StokSampah::sum('jumlah_dipesan');

        // =====================================
        // RINGKASAN PENGADUAN DESA
        // =====================================

        $adminDesaId = Auth::user()?->desa_id;

        $pengaduanQuery = LaporanPengaduan::query()
            ->when(
                $adminDesaId !== null,
                fn (Builder $query) => $query->where(function (Builder $query) use ($adminDesaId): void {
                    $query->whereHas('pelapor', fn (Builder $query) => $query->where('desa_id', $adminDesaId))
                        ->orWhereHas('terlapor', fn (Builder $query) => $query->where('desa_id', $adminDesaId));
                }),
                fn (Builder $query) => $query->whereRaw('1 = 0'),
            );

        $totalPengaduan = (clone $pengaduanQuery)->count();

        $pengaduanPerluTindakan = (clone $pengaduanQuery)
            ->whereIn('status', ['menunggu', 'diajukan', 'diverifikasi', 'diproses', 'menunggu-klarifikasi'])
            ->count();

        $pengaduanSelesai = (clone $pengaduanQuery)->where('status', 'selesai')->count();

        // =====================================
        // GRAFIK SETORAN 12 BULAN
        // =====================================

        $awalTahun = Carbon::now()->startOfYear();

        $dataSetoranBulanan = SetoranSampah::where(
            'tanggal_setoran',
            '>=',
            $awalTahun
        )
            ->get(['tanggal_setoran', 'total_berat', 'total_nilai'])
            ->groupBy(function ($item) {
                return Carbon::parse($item->tanggal_setoran)->format('m');
            });

        $labelBulan = [];
        $grafikBerat = [];
        $grafikNilai = [];

        for ($bulan = 1; $bulan <= 12; $bulan++) {
            $key = str_pad($bulan, 2, '0', STR_PAD_LEFT);

            $labelBulan[] = Carbon::create(
                Carbon::now()->year,
                $bulan,
                1
            )->translatedFormat('M');

            $data = $dataSetoranBulanan->get($key, collect());

            $grafikBerat[] = round(
                $data->sum('total_berat'),
                2
            );

            $grafikNilai[] = (float) $data->sum('total_nilai');
        }

        // =====================================
        // REKAP STATUS PENJEMPUTAN
        // =====================================

        $rekapPenjemputan = PermintaanPenjemputan::selectRaw(
            'status, COUNT(*) as total'
        )
            ->groupBy('status')
            ->get();

        // =====================================
        // REKAP STATUS PEMBELIAN
        // =====================================

        $rekapPembelian = Pembelian::selectRaw(
            'status, COUNT(*) as total'
        )
            ->groupBy('status')
            ->get();

        // =====================================
        // RINGKASAN BANK SAMPAH
        // =====================================

        $ringkasanBank = BankSampah::withCount([
            'setoranSampah',
        ])
            ->withSum(
                'stokSampah as total_stok',
                'jumlah_tersedia'
            )
            ->orderBy('nama_bank')
            ->get();

        // =====================================
        // SETORAN TERBARU
        // =====================================

        $setoranTerbaru = SetoranSampah::with([
            'masyarakat',
            'bankSampah',
        ])
            ->latest('tanggal_setoran')
            ->take(5)
            ->get();

        // =====================================
        // PENJEMPUTAN TERBARU
        // =====================================

        $penjemputanTerbaru = PermintaanPenjemputan::with([
            'masyarakat',
            'bankSampah',
            'petugas',
        ])
            ->latest('created_at')
            ->take(5)
            ->get();

        return view('admin.index', compact(
            'totalNasabah',
            'totalBankSampah',
            'totalSetoran',
            'totalBeratSampah',
            'totalNilaiSetoran',
            'totalPenjemputan',
            'totalPembelian',
            'totalStokTersedia',
            'totalStokDipesan',
            'totalPengaduan',
            'pengaduanPerluTindakan',
            'pengaduanSelesai',
            'labelBulan',
            'grafikBerat',
            'grafikNilai',
            'rekapPenjemputan',
            'rekapPembelian',
            'ringkasanBank',
            'setoranTerbaru',
            'penjemputanTerbaru'
        ));
    }

    public function penarikan(): View
    {
        $admin = User::findOrFail(Auth::id());
        abort_unless($admin->desa_id, 403, 'Akun Admin belum terhubung ke Desa.');

        $query = PenarikanSaldo::query()
            ->whereHas('masyarakat', fn (Builder $query) => $query->where('desa_id', $admin->desa_id));

        return view('admin.penarikan', [
            'penarikan' => (clone $query)
                ->with(['masyarakat.dusun', 'diprosesOleh', 'diselesaikanOleh'])
                ->latest()
                ->orderByDesc('id')
                ->paginate(15),
            'jumlahMenunggu' => (clone $query)->where('status', 'menunggu')->count(),
            'jumlahDisetujui' => (clone $query)->where('status', 'disetujui')->count(),
            'jumlahSelesai' => (clone $query)->where('status', 'selesai')->count(),
            'jumlahDitolak' => (clone $query)->where('status', 'ditolak')->count(),
        ]);
    }

    public function stok(Request $request)
    {
        // Query utama stok
        $query = StokSampah::with([
            'bankSampah',
            'kategoriSampah',
        ]);

        // Pencarian bank sampah dan kategori
        if ($request->filled('search')) {
            $search = $request->search;

            $query->where(function ($q) use ($search) {
                $q->whereHas('bankSampah', function ($bank) use ($search) {
                    $bank->where('nama_bank', 'like', "%{$search}%")
                        ->orWhere('kode_bank', 'like', "%{$search}%");
                })
                    ->orWhereHas('kategoriSampah', function ($kategori) use ($search) {
                        $kategori->where('nama_kategori', 'like', "%{$search}%");
                    });
            });
        }

        // Filter berdasarkan Bank Sampah
        if ($request->filled('bank_sampah_id')) {
            $query->where('bank_sampah_id', $request->bank_sampah_id);
        }

        // Data stok dengan pagination
        $stok = $query->latest()->paginate(10)->withQueryString();

        // Statistik keseluruhan
        $totalStok = StokSampah::sum('jumlah_tersedia');

        $totalKategori = StokSampah::where('jumlah_tersedia', '>', 0)
            ->distinct()
            ->count('kategori_sampah_id');

        // Ambang batas stok menipis: di bawah 20 kg
        $stokMenipis = StokSampah::where('jumlah_tersedia', '>', 0)
            ->where('jumlah_tersedia', '<', 20)
            ->count();

        // Total stok yang dipesan
        $stokDipesan = StokSampah::sum('jumlah_dipesan');

        // Daftar Bank Sampah untuk filter
        $bankSampah = BankSampah::orderBy('nama_bank')->get();

        // Ringkasan stok masing-masing Bank Sampah
        $ringkasanBank = BankSampah::withSum(
            'stokSampah as total_stok',
            'jumlah_tersedia'
        )
            ->withSum(
                'stokSampah as total_dipesan',
                'jumlah_dipesan'
            )
            ->orderBy('nama_bank')
            ->get();

        return view('admin.monitoring.stok', compact(
            'stok',
            'totalStok',
            'totalKategori',
            'stokMenipis',
            'stokDipesan',
            'bankSampah',
            'ringkasanBank'
        ));
    }

    public function laporan(Request $request)
    {
        $request->validate([
            'tanggal_mulai' => ['nullable', 'date'],
            'tanggal_selesai' => ['nullable', 'date'],
            'bank_sampah_id' => ['nullable', 'exists:bank_sampah,id'],
        ]);

        if (
            $request->filled('tanggal_mulai') &&
            $request->filled('tanggal_selesai') &&
            $request->tanggal_selesai < $request->tanggal_mulai
        ) {
            throw ValidationException::withMessages([
                'tanggal_selesai' => 'Tanggal selesai tidak boleh sebelum tanggal mulai.',
            ]);
        }

        $tanggalMulai = $request->tanggal_mulai;
        $tanggalSelesai = $request->tanggal_selesai;
        $bankId = $request->bank_sampah_id;

        // Filter tanggal
        $filterTanggal = function ($query, $kolom) use (
            $tanggalMulai,
            $tanggalSelesai
        ) {
            if ($tanggalMulai) {
                $query->whereDate($kolom, '>=', $tanggalMulai);
            }

            if ($tanggalSelesai) {
                $query->whereDate($kolom, '<=', $tanggalSelesai);
            }
        };

        // =========================
        // LAPORAN SETORAN
        // =========================

        $setoran = SetoranSampah::with([
            'masyarakat',
            'bankSampah',
        ])
            ->when($bankId, fn ($q) => $q->where('bank_sampah_id', $bankId)
            )
            ->where(function ($q) use ($filterTanggal) {
                $filterTanggal($q, 'tanggal_setoran');
            });

        $totalSetoran = (clone $setoran)->count();

        $totalBeratSetoran = (clone $setoran)->sum('total_berat');

        $totalNilaiSetoran = (clone $setoran)->sum('total_nilai');

        $dataSetoran = (clone $setoran)
            ->latest('tanggal_setoran')
            ->take(10)
            ->get();

        // =========================
        // LAPORAN PENJEMPUTAN
        // =========================

        $penjemputan = PermintaanPenjemputan::with([
            'masyarakat',
            'bankSampah',
            'petugas',
        ])
            ->when($bankId, fn ($q) => $q->where('bank_sampah_id', $bankId)
            )
            ->where(function ($q) use ($filterTanggal) {
                $filterTanggal($q, 'jadwal_penjemputan');
            });

        $totalPenjemputan = (clone $penjemputan)->count();

        $dataPenjemputan = (clone $penjemputan)
            ->latest('jadwal_penjemputan')
            ->take(10)
            ->get();

        $rekapPenjemputan = (clone $penjemputan)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->get();

        // =========================
        // LAPORAN PEMBELIAN
        // =========================

        $pembelian = Pembelian::with([
            'mitra',
            'bankSampah',
        ])
            ->when($bankId, fn ($q) => $q->where('bank_sampah_id', $bankId)
            )
            ->where(function ($q) use ($filterTanggal) {
                $filterTanggal($q, 'tanggal_pengajuan');
            });

        $totalPembelian = (clone $pembelian)->count();

        $totalBeratPembelian = (clone $pembelian)->sum('total_berat');

        $totalNilaiPembelian = (clone $pembelian)->sum('total_harga');

        $dataPembelian = (clone $pembelian)
            ->latest('tanggal_pengajuan')
            ->take(10)
            ->get();

        $rekapPembelian = (clone $pembelian)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->get();

        // =========================
        // LAPORAN STOK
        // =========================

        $stok = StokSampah::with([
            'bankSampah',
            'kategoriSampah',
        ])
            ->when($bankId, fn ($q) => $q->where('bank_sampah_id', $bankId)
            );

        $totalStokTersedia = (clone $stok)->sum('jumlah_tersedia');

        $totalStokDipesan = (clone $stok)->sum('jumlah_dipesan');

        $dataStok = (clone $stok)
            ->latest()
            ->take(10)
            ->get();

        $ringkasanStokBank = BankSampah::query()
            ->when($bankId, fn ($q) => $q->where('id', $bankId)
            )
            ->withSum('stokSampah as total_stok', 'jumlah_tersedia')
            ->withSum('stokSampah as total_dipesan', 'jumlah_dipesan')
            ->orderBy('nama_bank')
            ->get();

        // =========================
        // LAPORAN MUTASI SALDO
        // =========================

        $mutasiSaldo = MutasiSaldo::with('saldoNasabah')
            ->where(function ($q) use ($filterTanggal) {
                $filterTanggal($q, 'created_at');
            });

        $totalMutasiSaldo = (clone $mutasiSaldo)->count();

        $totalNominalMutasi = (clone $mutasiSaldo)->sum('nominal');

        $rekapMutasiSaldo = (clone $mutasiSaldo)
            ->selectRaw('arah, SUM(nominal) as total_nominal, COUNT(*) as total_transaksi')
            ->groupBy('arah')
            ->get();

        $dataMutasiSaldo = (clone $mutasiSaldo)
            ->latest()
            ->take(10)
            ->get();

        // =========================
        // DATA FILTER
        // =========================

        $bankSampah = BankSampah::orderBy('nama_bank')->get();

        return view('admin.pengaturan.laporan', compact(
            'tanggalMulai',
            'tanggalSelesai',
            'bankId',
            'bankSampah',

            'totalSetoran',
            'totalBeratSetoran',
            'totalNilaiSetoran',
            'dataSetoran',

            'totalPenjemputan',
            'dataPenjemputan',
            'rekapPenjemputan',

            'totalPembelian',
            'totalBeratPembelian',
            'totalNilaiPembelian',
            'dataPembelian',
            'rekapPembelian',

            'totalStokTersedia',
            'totalStokDipesan',
            'dataStok',
            'ringkasanStokBank',

            'totalMutasiSaldo',
            'totalNominalMutasi',
            'rekapMutasiSaldo',
            'dataMutasiSaldo'
        ));
    }
}
