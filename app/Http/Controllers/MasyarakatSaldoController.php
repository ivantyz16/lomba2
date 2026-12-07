<?php

namespace App\Http\Controllers;

use App\Models\MutasiSaldo;
use App\Models\QrisPenerimaan;
use App\Models\User;
use App\Services\PenarikanSaldoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class MasyarakatSaldoController extends Controller
{
    public function index(): View
    {
        $masyarakat = Auth::user();
        $saldo = $masyarakat->saldoNasabah()->firstOrFail();
        $qrisPenerimaan = $masyarakat->qrisPenerimaan()
            ->where('status', 'aktif')
            ->orderByDesc('id')
            ->first();
        $penarikan = $masyarakat->penarikanSaldo()
            ->latest()
            ->orderByDesc('id')
            ->paginate(10);
        $mutasiSaldo = MutasiSaldo::where('saldo_nasabah_id', $saldo->id)
            ->latest()
            ->limit(10)
            ->get();

        return view('masyarakat.saldo', [
            'saldo' => $saldo,
            'qrisPenerimaan' => $qrisPenerimaan,
            'penarikan' => $penarikan,
            'mutasiSaldo' => $mutasiSaldo,
            'totalMasuk' => $saldo->mutasiSaldo()->where('arah', 'masuk')->sum('nominal'),
            'totalPenarikan' => $saldo->mutasiSaldo()
                ->where('jenis', 'penarikan')
                ->where('arah', 'keluar')
                ->sum('nominal'),
        ]);
    }

    public function storeQris(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'qris_image' => ['required', 'image', 'mimes:jpg,jpeg,png,webp', 'extensions:jpg,jpeg,png,webp', 'max:5120'],
        ], [
            'qris_image.required' => 'Unggah gambar QRIS penerimaan terlebih dahulu.',
            'qris_image.image' => 'File QRIS harus berupa gambar.',
            'qris_image.mimes' => 'Gambar QRIS harus berformat JPG, PNG, atau WEBP.',
            'qris_image.extensions' => 'Gambar QRIS harus berformat JPG, PNG, atau WEBP.',
            'qris_image.max' => 'Ukuran gambar QRIS maksimal 5 MB.',
        ]);

        $masyarakat = Auth::user();
        $imagePath = $validated['qris_image']->store('qris-penerimaan/'.$masyarakat->id, 'local');
        abort_unless(is_string($imagePath), 500, 'Gambar QRIS gagal disimpan.');

        DB::transaction(function () use ($masyarakat, $imagePath): void {
            User::query()->whereKey($masyarakat->id)->lockForUpdate()->firstOrFail();

            QrisPenerimaan::where('masyarakat_id', $masyarakat->id)
                ->where('status', 'aktif')
                ->update(['status' => 'nonaktif']);

            $masyarakat->qrisPenerimaan()->create([
                'image_path' => $imagePath,
                'status' => 'aktif',
            ]);
        });

        return redirect()
            ->route('masyarakat.saldo.index')
            ->with('success', 'QRIS penerimaan berhasil disimpan.');
    }

    public function storePenarikan(Request $request, PenarikanSaldoService $penarikanSaldo): RedirectResponse
    {
        $masyarakat = Auth::user();
        $validated = $request->validate([
            'nominal' => ['required', 'integer', 'min:1', 'max:9999999999999'],
            'metode_penerimaan' => ['required', Rule::in(['qris', 'tunai'])],
        ]);

        $penarikanSaldo->ajukan($masyarakat, $validated);

        return redirect()
            ->route('masyarakat.saldo.index')
            ->with('success', 'Pengajuan penarikan berhasil dikirim dan saldonya ditahan selama proses pemeriksaan.');
    }
}
