<?php

namespace App\Http\Controllers;

use App\Models\BankSampah;
use App\Models\KategoriSampah;
use Illuminate\Http\Request;
use App\Models\PermintaanPenjemputan;
use App\Models\PenarikanSaldo;
use App\Models\SaldoNasabah;
use App\Models\SetoranSampah;
use Illuminate\Support\Facades\Auth;

class MasyarakatController extends Controller


{
    public function index()
    {
        $user = Auth::user();

        // 1. Saldo Tabungan Sampah
        $saldoNasabah  = SaldoNasabah::where('masyarakat_id', $user->id)->first();
        $saldoTersedia = $saldoNasabah ? (float) $saldoNasabah->saldo_tersedia : 0;

        // 2. Total Setoran Selesai
        $totalSetoran = SetoranSampah::where('masyarakat_id', $user->id)
            ->where('status', 'selesai')
            ->count();

        // 3. Pengajuan Penjemputan Aktif (menunggu / dijadwalkan / dalam_perjalanan)
        $pengajuanAktif = PermintaanPenjemputan::where('masyarakat_id', $user->id)
            ->whereIn('status', ['menunggu', 'dijadwalkan', 'dalam_perjalanan'])
            ->count();

        $pengajuanPenjemputan = PermintaanPenjemputan::where('masyarakat_id', $user->id)
            ->latest()
            ->take(5)
            ->get()
            ->map(fn (PermintaanPenjemputan $item): array => [
                'jenis' => 'Pengajuan Sampah',
                'kode' => $item->kode_penjemputan,
                'tanggal' => $item->created_at,
                'status' => strtolower($item->status),
                'nominal' => null,
            ]);

        $pengajuanPenarikan = PenarikanSaldo::where('masyarakat_id', $user->id)
            ->latest()
            ->take(5)
            ->get()
            ->map(fn (PenarikanSaldo $item): array => [
                'jenis' => 'Penarikan Saldo',
                'kode' => $item->kode_penarikan,
                'tanggal' => $item->created_at,
                'status' => strtolower($item->status),
                'nominal' => 'Rp ' . number_format((float) $item->nominal, 0, ',', '.'),
            ]);

        $statusPengajuan = $pengajuanPenjemputan->concat($pengajuanPenarikan)
            ->sortByDesc('tanggal')
            ->take(6)
            ->values();

        // 4. Gabungan 5 Aktivitas Terbaru (Setoran & Penjemputan)
        $setoranTerbaru = SetoranSampah::with('detailSetoran.kategoriSampah')
            ->where('masyarakat_id', $user->id)
            ->latest('tanggal_setoran')
            ->take(5)
            ->get()
            ->map(function ($item) {
                $kategori = $item->detailSetoran
                    ->map(fn($d) => $d->kategoriSampah->nama_kategori ?? null)
                    ->filter()
                    ->implode(', ');

                return [
                    'jenis'     => 'Setoran',
                    'judul'     => 'Setoran ' . ($kategori ?: 'Sampah') . ' (' . $item->kode_setoran . ')',
                    'tanggal'   => $item->tanggal_setoran,
                    'status'    => strtolower($item->status),
                    'nominal'   => '+ Rp ' . number_format($item->total_nilai, 0, ',', '.'),
                ];
            });

        $penjemputanTerbaru = PermintaanPenjemputan::with('details.kategoriSampah')
            ->where('masyarakat_id', $user->id)
            ->latest('created_at')
            ->take(5)
            ->get()
            ->map(function ($item) {
                $kategori = $item->details
                    ->map(fn($d) => $d->kategoriSampah->nama_kategori ?? null)
                    ->filter()
                    ->implode(', ');

                return [
                    'jenis'     => 'Penjemputan',
                    'judul'     => 'Penjemputan ' . ($kategori ?: 'Sampah') . ' (' . $item->kode_penjemputan . ')',
                    'tanggal'   => $item->jadwal_penjemputan ?? $item->created_at,
                    'status'    => strtolower($item->status),
                    'nominal'   => null,
                ];
            });

        $aktivitasTerbaru = $setoranTerbaru
            ->concat($penjemputanTerbaru)
            ->sortByDesc('tanggal')
            ->take(5)
            ->values();

        return view('masyarakat.index', compact(
            'user',
            'saldoTersedia',
            'totalSetoran',
            'pengajuanAktif',
            'statusPengajuan',
            'aktivitasTerbaru'
        ));
    
    }
    public function lokasiBankSampah()
{
    $user = Auth::user();

    $bankSampah = BankSampah::with('pengelola')
        ->where('desa_id', $user->desa_id)
        ->where('status', 'aktif')
        ->latest()
        ->get();

    return view('masyarakat.lokasi-bank', compact('bankSampah'));
}
    public function kategoriSampah()
    {
        $kategori = KategoriSampah::with(['hargaSampah' => function ($query) {
            $query->where('status', 'aktif')
                ->orderByDesc('berlaku_mulai');
        }])->orderBy('kode_kategori')->get();
        return view('masyarakat.kategori', compact('kategori'));
    }

    public function setoran()
    {
       $user = Auth::user();

        $setorans = SetoranSampah::with([
            'bankSampah',
            'permintaanPenjemputan',
            'detailSetoran.kategoriSampah',
        ])
            ->where('masyarakat_id', $user->id)
            ->latest('tanggal_setoran')
            ->get();

        // Statistik 4 KPI Card
        $setoranSelesai     = $setorans->filter(fn($s) => strtolower($s->status) === 'selesai');
        $totalSetoran       = $setorans->count();
        $totalBerat         = $setoranSelesai->sum('total_berat');
        $totalNilai         = $setoranSelesai->sum('total_nilai');
        $menungguKonfirmasi = $setorans->filter(fn($s) => strtolower($s->status) !== 'selesai')->count();

        // Struktur JSON untuk panel Detail Setoran di sisi kanan
        $setoranMap = $setorans->mapWithKeys(function ($str) {
            $statusKey = strtolower($str->status);
            $isSelesai = $statusKey === 'selesai';

            return [
                $str->kode_setoran => [
                    'kode'       => $str->kode_setoran,
                    'status'     => $isSelesai ? 'Selesai' : 'Menunggu',
                    'isSelesai'  => $isSelesai,
                    'meta'       => $str->tanggal_setoran->translatedFormat('d F Y') . ' · ' . ($str->bankSampah->nama_bank ?? 'Bank Sampah'),
                    'sumber'     => $str->penjemputan_id
                        ? 'Via Penjemputan (' . ($str->permintaanPenjemputan->kode_penjemputan ?? '-') . ')'
                        : 'Setoran Langsung di Bank Sampah',
                    'totalBerat' => rtrim(rtrim(number_format($str->total_berat, 2, ',', '.'), '0'), ',') . ' kg',
                    'totalNilai' => 'Rp' . number_format($str->total_nilai, 0, ',', '.'),
                    'note'       => $isSelesai
                        ? 'Nilai setoran telah ditambahkan ke saldo tabungan Anda.'
                        : 'Menunggu konfirmasi penimbangan dari pengelola bank sampah.',
                    'items'      => $str->detailSetoran->map(function ($d) {
                        $berat = rtrim(rtrim(number_format($d->berat, 2, ',', '.'), '0'), ',');
                        return [
                            'jenis'    => $d->kategoriSampah->nama_kategori ?? '-',
                            'berat'    => $berat . ' ' . ($d->kategoriSampah->satuan ?? 'kg'),
                            'harga'    => 'Rp' . number_format($d->harga_per_kg, 0, ',', '.'),
                            'subtotal' => 'Rp' . number_format($d->subtotal, 0, ',', '.'),
                        ];
                    })->values(),
                ],
            ];
        });

        $firstSetoran = $setorans->first();

        return view('masyarakat.setoran', compact(
            'setorans',
            'totalSetoran',
            'totalBerat',
            'totalNilai',
            'menungguKonfirmasi',
            'setoranMap',
            'firstSetoran'
        ));
    }


public function riwayatTransaksi()
{
    $user = auth()->user();

    $saldoNasabah = $user->saldoNasabah;

    $mutasiSaldo = $saldoNasabah
        ? $saldoNasabah->mutasiSaldo()
            ->orderByDesc('created_at')
            ->orderByDesc('id')
            ->get()
        : collect();

    $saldoAkhir = $saldoNasabah->saldo ?? 0;

    return view('masyarakat.riwayat', compact(
        'mutasiSaldo',
        'saldoAkhir'
    ));
}
public function statusPengajuan()
{
    $userId = auth()->id();

    // Pengajuan setoran milik masyarakat yang login
    $setoran = SetoranSampah::with([
            'detailSetoran.kategoriSampah',
            'bankSampah',
        ])
        ->where('masyarakat_id', $userId)
        ->get()
        ->map(function ($item) {
            $jenisSampah = $item->detailSetoran
                ->map(function ($detail) {
                    $nama = $detail->kategoriSampah->nama_kategori ?? 'Sampah';
                    $berat = number_format((float) $detail->berat, 2, ',', '.');

                    return $nama . ' (' . $berat . ' kg)';
                })
                ->implode(', ');

            return [
                'kode' => $item->kode_setoran,
                'layanan' => 'Setoran Sampah',
                'jenis_sampah' => $jenisSampah ?: '-',
                'tanggal' => $item->tanggal_setoran ?? $item->created_at,
                'status' => $item->status,
                'keterangan' => $item->catatan ?: 'Pengajuan setoran sampah',
                'created_at' => $item->created_at,
            ];
        });

    // Pengajuan penjemputan milik masyarakat yang login
    $penjemputan = PermintaanPenjemputan::where('masyarakat_id', $userId)
        ->with(['bankSampah', 'petugas'])
        ->get()
        ->map(function ($item) {
            return [
                'kode' => $item->kode_penjemputan,
                'layanan' => 'Penjemputan',
                'jenis_sampah' => 'Permintaan penjemputan sampah',
                'tanggal' => $item->jadwal_penjemputan ?? $item->created_at,
                'status' => $item->status,
                'keterangan' => $item->catatan
                    ?: ($item->petugas
                        ? 'Petugas: ' . $item->petugas->name
                        : 'Menunggu proses pengelola'),
                'created_at' => $item->created_at,
            ];
        });

    // Gabungkan dan urutkan dari pengajuan terbaru
    $pengajuan = $setoran
        ->concat($penjemputan)
        ->sortByDesc('created_at')
        ->values();

    return view('masyarakat.status', compact('pengajuan'));
}
    
}
