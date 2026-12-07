<?php

namespace App\Http\Controllers;

use App\Models\LaporanPengaduan;
use App\Services\LaporanPengaduanService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class AdminPengaduanController extends Controller
{
    private const KEPUTUSAN = [
        'ditindaklanjuti' => 'Ditindaklanjuti',
        'tidak_terbukti' => 'Tidak terbukti',
        'ditolak' => 'Ditolak',
    ];

    public function index(Request $request): View
    {
        $laporans = $this->laporanDesa($request)
            ->with(['pelapor', 'terlapor'])
            ->latest('created_at')
            ->latest('id')
            ->paginate(15);

        $ringkasanStatus = $this->laporanDesa($request)
            ->selectRaw('status, COUNT(*) as total')
            ->groupBy('status')
            ->pluck('total', 'status');

        return view('admin.pengaduan.index', [
            'laporans' => $laporans,
            'ringkasanStatus' => $ringkasanStatus,
        ]);
    }

    public function show(Request $request, string $nomor): View
    {
        $laporan = $this->laporanDesa($request)
            ->with([
                'pelapor',
                'terlapor',
                'ditanganiOleh',
                'bukti' => fn ($query) => $query->orderBy('id'),
                'riwayat' => fn ($query) => $query->with('user')->orderBy('created_at')->orderBy('id'),
            ])
            ->where('kode_laporan', $nomor)
            ->firstOrFail();

        return view('admin.pengaduan.show', [
            'laporan' => $laporan,
            'keputusanTersedia' => self::KEPUTUSAN,
        ]);
    }

    public function accept(
        Request $request,
        string $nomor,
        LaporanPengaduanService $service,
    ): RedirectResponse {
        $service->ubahStatus(
            $this->temukanLaporan($request, $nomor),
            'diverifikasi',
            $request->user(),
            'Pengaduan diterima dan akan ditindaklanjuti.',
        );

        return redirect()
            ->route('admin.pengaduan.show', $nomor)
            ->with('success', 'Pengaduan berhasil diterima.');
    }

    public function requestClarification(
        Request $request,
        string $nomor,
        LaporanPengaduanService $service,
    ): RedirectResponse {
        $validated = $request->validate([
            'catatan' => ['required', 'string', 'min:10', 'max:2000'],
        ], [
            'catatan.required' => 'Tuliskan hal yang perlu diklarifikasi terlebih dahulu.',
            'catatan.min' => 'Catatan klarifikasi minimal 10 karakter.',
        ]);

        $service->ubahStatus(
            $this->temukanLaporan($request, $nomor),
            'menunggu-klarifikasi',
            $request->user(),
            $validated['catatan'],
        );

        return redirect()
            ->route('admin.pengaduan.show', $nomor)
            ->with('success', 'Permintaan klarifikasi berhasil dikirim.');
    }

    public function process(
        Request $request,
        string $nomor,
        LaporanPengaduanService $service,
    ): RedirectResponse {
        $service->ubahStatus(
            $this->temukanLaporan($request, $nomor),
            'diproses',
            $request->user(),
            'Pemeriksaan laporan dilanjutkan.',
        );

        return redirect()
            ->route('admin.pengaduan.show', $nomor)
            ->with('success', 'Pengaduan ditandai sedang diproses.');
    }

    public function decide(
        Request $request,
        string $nomor,
        LaporanPengaduanService $service,
    ): RedirectResponse {
        $validated = $request->validate([
            'status' => ['required', Rule::in(['selesai', 'ditolak'])],
            'keputusan' => ['required', Rule::in(array_keys(self::KEPUTUSAN))],
            'hasil_pemeriksaan' => ['required', 'string', 'min:20', 'max:10000'],
        ], [
            'status.required' => 'Pilih status akhir laporan.',
            'status.in' => 'Status akhir laporan tidak valid.',
            'keputusan.required' => 'Pilih keputusan penanganan.',
            'keputusan.in' => 'Keputusan penanganan tidak valid.',
            'hasil_pemeriksaan.required' => 'Isi hasil pemeriksaan terlebih dahulu.',
            'hasil_pemeriksaan.min' => 'Hasil pemeriksaan minimal 20 karakter.',
        ]);

        if ($validated['status'] === 'ditolak' && $validated['keputusan'] !== 'ditolak') {
            throw ValidationException::withMessages([
                'keputusan' => 'Laporan yang ditolak harus memakai keputusan "Ditolak".',
            ]);
        }

        if ($validated['status'] === 'selesai' && $validated['keputusan'] === 'ditolak') {
            throw ValidationException::withMessages([
                'keputusan' => 'Laporan yang diselesaikan tidak dapat memakai keputusan "Ditolak".',
            ]);
        }

        $statusAkhir = $validated['status'];

        $service->ubahStatus(
            $this->temukanLaporan($request, $nomor),
            $statusAkhir,
            $request->user(),
            $statusAkhir === 'selesai'
                ? 'Pengaduan diselesaikan dengan keputusan: '.self::KEPUTUSAN[$validated['keputusan']].'.'
                : 'Pengaduan ditolak dengan keputusan: '.self::KEPUTUSAN[$validated['keputusan']].'.',
            [
                'keputusan' => $validated['keputusan'],
                'hasil_pemeriksaan' => $validated['hasil_pemeriksaan'],
                'tanggal_selesai' => now(),
            ],
        );

        return redirect()
            ->route('admin.pengaduan.show', $nomor)
            ->with('success', $statusAkhir === 'selesai'
                ? 'Pengaduan berhasil diselesaikan.'
                : 'Pengaduan berhasil ditolak.');
    }

    public function downloadEvidence(Request $request, string $nomor, int $buktiId): StreamedResponse
    {
        $laporan = $this->temukanLaporan($request, $nomor);
        $bukti = $laporan->bukti()->findOrFail($buktiId);

        abort_unless(Storage::disk('local')->exists($bukti->file), 404);

        return Storage::disk('local')->download($bukti->file, $bukti->keterangan ?: basename($bukti->file));
    }

    public function previewEvidence(Request $request, string $nomor, int $buktiId): StreamedResponse
    {
        $laporan = $this->temukanLaporan($request, $nomor);
        $bukti = $laporan->bukti()->findOrFail($buktiId);

        abort_unless($bukti->isGambar(), 404);
        abort_unless(Storage::disk('local')->exists($bukti->file), 404);

        return Storage::disk('local')->response($bukti->file);
    }

    private function temukanLaporan(Request $request, string $nomor): LaporanPengaduan
    {
        return $this->laporanDesa($request)
            ->where('kode_laporan', $nomor)
            ->firstOrFail();
    }

    private function laporanDesa(Request $request): Builder
    {
        abort_if($request->user()->desa_id === null, 403, 'Akun Admin belum terhubung ke desa.');

        $desaId = $request->user()->desa_id;

        return LaporanPengaduan::query()
            ->where(function (Builder $query) use ($desaId): void {
                $query->whereHas('pelapor', fn (Builder $query) => $query->where('desa_id', $desaId))
                    ->orWhereHas('terlapor', fn (Builder $query) => $query->where('desa_id', $desaId));
            });
    }
}
