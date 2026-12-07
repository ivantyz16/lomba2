<?php

namespace App\Http\Controllers;

use App\Models\BankSampah;
use App\Models\DetailSetoran;
use App\Models\KategoriSampah;
use App\Models\MutasiSaldo;
use App\Models\MutasiStok;
use App\Models\Pembelian;
use App\Models\PermintaanPenjemputan;
use App\Models\SaldoNasabah;
use App\Models\SetoranSampah;
use App\Models\StokSampah;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;
use Illuminate\View\View;

class PengelolaController extends Controller
{
     public function index()
    {
        $user = auth()->user();

        abort_unless($user->bank_sampah_id, 403, 'Akun belum terhubung dengan bank sampah.');

        $bankSampahId = $user->bank_sampah_id;

        // Query dasar setoran milik bank sampah pengelola
        $querySetoran = SetoranSampah::where('bank_sampah_id', $bankSampahId);

        // Statistik setoran
        $totalPengajuan = (clone $querySetoran)
            ->whereIn('status', ['menunggu', 'diajukan', 'diproses'])
            ->count();

        $setoranHariIni = (clone $querySetoran)
            ->whereDate('tanggal_setoran', today())
            ->count();

        // Statistik stok
        $totalStok = StokSampah::where('bank_sampah_id', $bankSampahId)
            ->sum('jumlah_tersedia');

        // Statistik pembelian mitra
        $queryPembelian = Pembelian::where('bank_sampah_id', $bankSampahId);

        $totalPembelianMenunggu = (clone $queryPembelian)
            ->whereIn('status', ['menunggu', 'diajukan', 'menunggu_persetujuan'])
            ->count();

        // Data setoran terbaru
        $setoranTerbaru = (clone $querySetoran)
            ->with([
                'masyarakat',
                'detailSetoran.kategoriSampah',
            ])
            ->latest()
            ->take(5)
            ->get();

        // Data pembelian terbaru
        $pembelianTerbaru = (clone $queryPembelian)
            ->with('mitra')
            ->latest()
            ->take(5)
            ->get();

        // Data penjemputan terbaru
        $penjemputanTerbaru = PermintaanPenjemputan::where(
                'bank_sampah_id',
                $bankSampahId
            )
            ->with('masyarakat')
            ->latest()
            ->take(5)
            ->get();

        return view('pengelola.index', compact(
            'user',
            'totalPengajuan',
            'setoranHariIni',
            'totalStok',
            'totalPembelianMenunggu',
            'setoranTerbaru',
            'pembelianTerbaru',
            'penjemputanTerbaru'
        ));
    }
    public function setoran(): View
    {
        $user = Auth::user();
        $bankSampahId = $user->bank_sampah_id;
        abort_unless($bankSampahId, 403, 'Akun Pengelola belum terhubung ke Bank Sampah.');

        // 1. Riwayat Setoran Sampah
        $setoranQuery = SetoranSampah::with([
            'masyarakat',
            'pengelola',
            'bankSampah',
            'permintaanPenjemputan',
            'detailSetoran.kategoriSampah',
        ])->latest('tanggal_setoran');

        $setoranQuery->where('bank_sampah_id', $bankSampahId);

        $setorans = $setoranQuery->get();

        // 2. Daftar Masyarakat (Nasabah)
        $masyarakats = User::where('role', 'masyarakat')
            ->where('desa_id', $user->desa_id)
            ->orderBy('name')
            ->get();

        // 3. Kategori Sampah Aktif beserta Harga Aktif Terbaru
        $today = now()->toDateString();
        $kategoris = KategoriSampah::with(['hargaSampah' => function ($q) use ($today) {
            $q->where('status', 'aktif')
                ->whereDate('berlaku_mulai', '<=', $today)
                ->where(function ($sub) use ($today) {
                    $sub->whereNull('berlaku_sampai')
                        ->orWhereDate('berlaku_sampai', '>=', $today);
                })
                ->latest('berlaku_mulai');
        }])
            ->where('status', 'aktif')
            ->orderBy('nama_kategori')
            ->get()
            ->map(function ($kat) {
                $hargaAktif = $kat->hargaSampah instanceof Collection
                    ? $kat->hargaSampah->first()
                    : $kat->hargaSampah;

                return [
                    'id' => $kat->id,
                    'kode' => $kat->kode_kategori,
                    'nama' => $kat->nama_kategori,
                    'satuan' => $kat->satuan ?? 'kg',
                    'harga_per_kg' => $hargaAktif ? (float) $hargaAktif->harga_per_kg : 0,
                ];
            })
            ->values();

        // 4. Permintaan Penjemputan yang sudah "selesai" diangkut petugas & belum dibuatkan setoran
        $penjemputanSudahSetorIds = SetoranSampah::whereNotNull('penjemputan_id')
            ->pluck('penjemputan_id');

        $penjemputanQuery = PermintaanPenjemputan::with(['masyarakat', 'details.kategoriSampah'])
            ->where('status', 'selesai')
            ->whereNotIn('id', $penjemputanSudahSetorIds)
            ->latest('waktu_diambil');

        $penjemputanQuery->where('bank_sampah_id', $bankSampahId);

        $penjemputanSiapSetor = $penjemputanQuery->get()->map(function ($p) {
            return [
                'id' => $p->id,
                'kode' => $p->kode_penjemputan,
                'masyarakat_id' => $p->masyarakat_id,
                'masyarakat' => $p->masyarakat->name ?? '-',
                'tanggal' => ($p->waktu_diambil ?? $p->jadwal_penjemputan)?->format('d M Y H:i') ?? '-',
                'items' => $p->details->map(fn ($d) => [
                    'kategori_sampah_id' => $d->kategori_sampah_id,
                    'estimasi_berat' => (float) $d->perkiraan_berat,
                ])->values(),
            ];
        })->values();

        // 5. Statistik KPI
        $totalTransaksi = $setorans->count();
        $totalBerat = $setorans->sum('total_berat');
        $totalNilai = $setorans->sum('total_nilai');
        $setoranPenjemputan = $setorans->whereNotNull('penjemputan_id')->count();

        return view('pengelola.setoran', compact(
            'setorans',
            'masyarakats',
            'kategoris',
            'penjemputanSiapSetor',
            'totalTransaksi',
            'totalBerat',
            'totalNilai',
            'setoranPenjemputan'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $user = Auth::user();
        $bankSampahId = $user->bank_sampah_id;
        abort_unless($bankSampahId, 403, 'Akun Pengelola belum terhubung ke Bank Sampah.');

        $validated = $request->validate([
            'jenis_transaksi' => 'required|in:langsung,penjemputan',
            'penjemputan_id' => 'nullable|required_if:jenis_transaksi,penjemputan|exists:permintaan_penjemputan,id',
            'masyarakat_id' => 'required|exists:users,id',
            'tanggal_setoran' => 'required|date',
            'catatan' => 'nullable|string|max:1000',
            'items' => 'required|array|min:1',
            'items.*.kategori_sampah_id' => 'required|exists:kategori_sampah,id',
            'items.*.berat' => 'required|numeric|min:0.01',
            'items.*.harga_per_kg' => 'required|numeric|min:0',
        ], [
            'masyarakat_id.required' => 'Pilih nasabah / masyarakat penyetor.',
            'penjemputan_id.required_if' => 'Pilih kode penjemputan yang akan diproses.',
            'items.required' => 'Minimal harus ada 1 rincian jenis sampah.',
            'items.*.kategori_sampah_id.required' => 'Kategori sampah wajib dipilih.',
            'items.*.berat.min' => 'Berat aktual minimal 0.01 kg.',
        ]);

        if (! User::whereKey($validated['masyarakat_id'])
            ->where('role', 'masyarakat')
            ->where('desa_id', $user->desa_id)
            ->exists()) {
            abort(422, 'Nasabah tidak terdaftar pada desa yang menjadi tanggung jawab Anda.');
        }

        // Hitung total berat dan total nilai aktual
        $totalBerat = 0;
        $totalNilai = 0;
        $preparedItems = [];

        foreach ($validated['items'] as $row) {
            $berat = round((float) $row['berat'], 2);
            $hargaPerKg = round((float) $row['harga_per_kg'], 2);
            $subtotal = round($berat * $hargaPerKg, 2);

            $totalBerat += $berat;
            $totalNilai += $subtotal;

            $preparedItems[] = [
                'kategori_sampah_id' => $row['kategori_sampah_id'],
                'berat' => $berat,
                'harga_per_kg' => $hargaPerKg,
                'subtotal' => $subtotal,
            ];
        }

        DB::transaction(function () use ($validated, $user, $bankSampahId, $totalBerat, $totalNilai, $preparedItems) {
            $penjemputanId = null;

            if ($validated['jenis_transaksi'] === 'penjemputan') {
                $penjemputan = PermintaanPenjemputan::where('bank_sampah_id', $bankSampahId)
                    ->where('status', 'selesai')
                    ->lockForUpdate()
                    ->findOrFail($validated['penjemputan_id']);

                if ($penjemputan->masyarakat_id !== (int) $validated['masyarakat_id']) {
                    abort(422, 'Nasabah tidak sesuai dengan pengajuan penjemputan.');
                }

                if (SetoranSampah::where('penjemputan_id', $penjemputan->id)->exists()) {
                    abort(422, 'Penjemputan ini sudah diproses menjadi setoran.');
                }

                $penjemputanId = $penjemputan->id;
            }

            $kodeSetoran = 'STR-'.now()->format('Ymd').'-'.strtoupper(Str::random(4));

            // 1. Simpan Header Setoran Sampah
            $setoran = SetoranSampah::create([
                'kode_setoran' => $kodeSetoran,
                'masyarakat_id' => $validated['masyarakat_id'],
                'bank_sampah_id' => $bankSampahId,
                'pengelola_id' => $user->id,
                'penjemputan_id' => $penjemputanId,
                'tanggal_setoran' => $validated['tanggal_setoran'],
                'total_berat' => $totalBerat,
                'total_nilai' => $totalNilai,
                'status' => 'selesai',
                'catatan' => $validated['catatan'] ?? null,
            ]);

            // 2. Simpan Detail Setoran + Perbarui Stok Sampah & Catat Mutasi Stok
            foreach ($preparedItems as $item) {
                DetailSetoran::create([
                    'setoran_id' => $setoran->id,
                    'kategori_sampah_id' => $item['kategori_sampah_id'],
                    'berat' => $item['berat'],
                    'harga_per_kg' => $item['harga_per_kg'],
                    'subtotal' => $item['subtotal'],
                ]);

                $stok = StokSampah::firstOrCreate(
                    [
                        'bank_sampah_id' => $bankSampahId,
                        'kategori_sampah_id' => $item['kategori_sampah_id'],
                    ],
                    [
                        'jumlah_tersedia' => 0,
                        'jumlah_dipesan' => 0,
                    ]
                );

                $stok->increment('jumlah_tersedia', $item['berat']);

                MutasiStok::create([
                    'bank_sampah_id' => $bankSampahId,
                    'kategori_sampah_id' => $item['kategori_sampah_id'],
                    'jenis' => 'masuk',
                    'jumlah' => $item['berat'],
                    'referensi_tipe' => 'setoran_sampah',
                    'referensi_id' => $setoran->id,
                    'keterangan' => 'Setoran sampah '.$kodeSetoran,
                ]);
            }

            // 3. Perbarui Saldo Nasabah & Catat Mutasi Saldo
            $saldoNasabah = SaldoNasabah::firstOrCreate(
                ['masyarakat_id' => $validated['masyarakat_id']],
                [
                    'saldo_tersedia' => 0,
                    'saldo_ditahan' => 0,
                ]
            );

            $saldoNasabah->increment('saldo_tersedia', $totalNilai);

            MutasiSaldo::create([
                'saldo_nasabah_id' => $saldoNasabah->id,
                'jenis' => 'setoran',
                'arah' => 'masuk',
                'nominal' => $totalNilai,
                'referensi_tipe' => 'setoran_sampah',
                'referensi_id' => $setoran->id,
                'keterangan' => 'Hasil setoran sampah '.$kodeSetoran,
            ]);
        });

        return back()->with('success', 'Transaksi setoran berhasil disimpan. Saldo nasabah dan stok bank sampah telah diperbarui.');
    }

    public function stok(): View
    {
        $user = Auth::user();
        $bankSampahId = $user->bank_sampah_id;
        abort_unless($bankSampahId, 403, 'Akun Pengelola belum terhubung ke Bank Sampah.');
        $bankSampah = $bankSampahId ? BankSampah::find($bankSampahId) : null;

        // Ambang batas stok menipis (kg)
        $batasMenipis = 50;

        // 1. Ambil seluruh kategori sampah aktif dan gabungkan dengan data stok_sampah bank aktif
        $stokByKategori = StokSampah::where('bank_sampah_id', $bankSampahId)
            ->get()
            ->keyBy('kategori_sampah_id');

        $daftarStok = KategoriSampah::where('status', 'aktif')
            ->orderBy('nama_kategori')
            ->get()
            ->map(function ($kat) use ($stokByKategori, $batasMenipis) {
                $stokRow = $stokByKategori->get($kat->id);
                $tersedia = $stokRow ? (float) $stokRow->jumlah_tersedia : 0;
                $dipesan = $stokRow ? (float) $stokRow->jumlah_dipesan : 0;
                $total = $tersedia + $dipesan;

                if ($tersedia <= 0) {
                    $statusKey = 'habis';
                    $statusLabel = 'Habis';
                } elseif ($tersedia <= $batasMenipis) {
                    $statusKey = 'menipis';
                    $statusLabel = 'Menipis';
                } else {
                    $statusKey = 'tersedia';
                    $statusLabel = 'Tersedia';
                }

                return [
                    'id' => $kat->id,
                    'kode' => $kat->kode_kategori,
                    'nama_kategori' => $kat->nama_kategori,
                    'satuan' => $kat->satuan ?? 'kg',
                    'jumlah_tersedia' => $tersedia,
                    'jumlah_dipesan' => $dipesan,
                    'total_fisik' => $total,
                    'status_key' => $statusKey,
                    'status_label' => $statusLabel,
                ];
            });

        // 2. Hitung 4 KPI Ringkasan Stok
        $totalKategori = $daftarStok->count();
        $totalStok = $daftarStok->sum('total_fisik');
        $stokTersedia = $daftarStok->sum('jumlah_tersedia');
        $stokMenipis = $daftarStok->whereIn('status_key', ['menipis', 'habis'])->count();

        // 3. Riwayat Mutasi Stok (otomatis dari setoran_sampah & pembelian mitra)
        $mutasiQuery = MutasiStok::with('kategoriSampah')
            ->latest('created_at');

        $mutasiQuery->where('bank_sampah_id', $bankSampahId);

        $riwayatMutasi = $mutasiQuery->take(30)->get();

        return view('pengelola.stok', compact(
            'bankSampah',
            'daftarStok',
            'totalKategori',
            'totalStok',
            'stokTersedia',
            'stokMenipis',
            'riwayatMutasi',
            'batasMenipis'
        ));
    }

    public function kategori()
    {
        $today = now()->toDateString();

        $kategoris = KategoriSampah::with(['hargaSampah' => function ($query) use ($today) {
            $query->where('status', 'aktif')
                ->whereDate('berlaku_mulai', '<=', $today)
                ->where(function ($sub) use ($today) {
                    $sub->whereNull('berlaku_sampai')
                        ->orWhereDate('berlaku_sampai', '>=', $today);
                })
                ->latest('berlaku_mulai');
        }])
            ->orderBy('nama_kategori')
            ->get();

        $totalKategori = $kategoris->count();
        $kategoriAktif = $kategoris->where('status', 'aktif')->count();

        return view('pengelola.kategori', compact(
            'kategoris',
            'totalKategori',
            'kategoriAktif'
        ));
    }

    public function riwayatpenimbangan(): View
    {
        $user = Auth::user();
        $bankSampahId = $user->bank_sampah_id;
        abort_unless($bankSampahId, 403, 'Akun Pengelola belum terhubung ke Bank Sampah.');

        $now = Carbon::now();
        $awalBulan = $now->copy()->startOfMonth();
        $akhirBulan = $now->copy()->endOfMonth();

        // Base query transaksi setoran untuk bank sampah aktif
        $setoranBaseQuery = SetoranSampah::where('bank_sampah_id', $bankSampahId);

        // 1. KPI: Total penimbangan (transaksi setoran bulan ini)
        $totalPenimbanganBulanIni = (clone $setoranBaseQuery)
            ->whereBetween('tanggal_setoran', [$awalBulan, $akhirBulan])
            ->count();

        // 2. KPI: Total berat ditimbang (bulan ini, otomatis masuk ke stok)
        $totalBeratDitimbang = (float) (clone $setoranBaseQuery)
            ->whereBetween('tanggal_setoran', [$awalBulan, $akhirBulan])
            ->sum('total_berat');

        // 3. KPI: Penimbangan hari ini
        $penimbanganHariIni = (clone $setoranBaseQuery)
            ->whereDate('tanggal_setoran', $now->toDateString())
            ->count();

        // 4. Daftar rincian penimbangan per item sampah (diurutkan terbaru)
        $riwayatPenimbangan = DetailSetoran::with([
            'setoranSampah.masyarakat',
            'setoranSampah.permintaanPenjemputan',
            'kategoriSampah',
        ])
            ->whereHas('setoranSampah', fn ($query) => $query->where('bank_sampah_id', $bankSampahId))
            ->latest('id')
            ->get();

        return view('pengelola.penimbangan', compact(
            'totalPenimbanganBulanIni',
            'totalBeratDitimbang',
            'penimbanganHariIni',
            'riwayatPenimbangan'
        ));
    }
}
