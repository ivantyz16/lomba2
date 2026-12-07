<?php

namespace App\Http\Controllers;

use App\Models\PenarikanSaldo;
use App\Models\QrisPenerimaan;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Storage;
use Symfony\Component\HttpFoundation\BinaryFileResponse;

class QrisPenerimaanController extends Controller
{
    public function showOwn(): BinaryFileResponse
    {
        $qrisPenerimaan = Auth::user()
            ->qrisPenerimaan()
            ->where('status', 'aktif')
            ->orderByDesc('id')
            ->firstOrFail();

        return $this->serveImage($qrisPenerimaan);
    }

    public function showForPengelola(int $id): BinaryFileResponse
    {
        $pengelola = Auth::user();
        abort_unless($pengelola->desa_id, 403, 'Akun Pengelola belum terhubung ke Desa.');

        $penarikan = PenarikanSaldo::query()
            ->whereKey($id)
            ->where('metode_penerimaan', 'qris')
            ->whereHas('masyarakat', fn (Builder $query) => $query->where('desa_id', $pengelola->desa_id))
            ->with('qrisPenerimaan')
            ->firstOrFail();
        $qrisPenerimaan = $penarikan->qrisPenerimaan;

        abort_if(! $qrisPenerimaan, 404);

        return $this->serveImage($qrisPenerimaan);
    }

    private function serveImage(QrisPenerimaan $qrisPenerimaan): BinaryFileResponse
    {
        $disk = Storage::disk('local');

        abort_unless($disk->exists($qrisPenerimaan->image_path), 404, 'Gambar QRIS tidak ditemukan.');

        return response()->file($disk->path($qrisPenerimaan->image_path), [
            'Content-Type' => $disk->mimeType($qrisPenerimaan->image_path) ?: 'application/octet-stream',
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store',
        ]);
    }
}
