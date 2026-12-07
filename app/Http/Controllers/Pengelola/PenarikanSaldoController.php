<?php

namespace App\Http\Controllers\Pengelola;

use App\Http\Controllers\Controller;
use App\Models\PenarikanSaldo;
use App\Models\User;
use App\Services\PenarikanSaldoService;
use Illuminate\Database\Eloquent\Builder;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class PenarikanSaldoController extends Controller
{
    public function index(): View
    {
        $pengelola = User::findOrFail(Auth::id());
        $query = $this->penarikanUntukDesa($pengelola);
        $penarikan = (clone $query)
            ->with(['masyarakat', 'rekening', 'qrisPenerimaan', 'diprosesOleh', 'diselesaikanOleh'])
            ->latest()
            ->orderByDesc('id')
            ->paginate(15);

        return view('pengelola.penarikan.index', [
            'penarikan' => $penarikan,
            'jumlahMenunggu' => (clone $query)->where('status', 'menunggu')->count(),
            'jumlahDisetujui' => (clone $query)->where('status', 'disetujui')->count(),
            'jumlahSelesai' => (clone $query)->where('status', 'selesai')->count(),
        ]);
    }

    public function setujui(int $id, PenarikanSaldoService $service): RedirectResponse
    {
        $pengelola = User::findOrFail(Auth::id());
        $penarikan = $this->penarikanUntukDesa($pengelola)->findOrFail($id);
        $service->setujui($penarikan, $pengelola);

        return back()->with('success', 'Pengajuan disetujui. Lakukan pembayaran sebelum mengonfirmasi penarikan.');
    }

    public function tolak(Request $request, int $id, PenarikanSaldoService $service): RedirectResponse
    {
        $validated = $request->validate([
            'alasan_gagal' => ['required', 'string', 'max:1000'],
        ]);

        $pengelola = User::findOrFail(Auth::id());
        $penarikan = $this->penarikanUntukDesa($pengelola)->findOrFail($id);
        $service->tolak($penarikan, $pengelola, $validated['alasan_gagal']);

        return back()->with('success', 'Pengajuan ditolak dan saldo yang ditahan dikembalikan.');
    }

    public function selesaikan(int $id, PenarikanSaldoService $service): RedirectResponse
    {
        $pengelola = User::findOrFail(Auth::id());
        $penarikan = $this->penarikanUntukDesa($pengelola)->findOrFail($id);
        $service->selesaikan($penarikan, $pengelola);

        return back()->with('success', 'Pembayaran dikonfirmasi. Saldo dan mutasi penarikan telah diperbarui.');
    }

    private function penarikanUntukDesa(User $pengelola): Builder
    {
        abort_unless($pengelola->desa_id, 403, 'Akun Pengelola belum terhubung ke Desa.');

        return PenarikanSaldo::query()
            ->whereHas('masyarakat', fn (Builder $query) => $query->where('desa_id', $pengelola->desa_id));
    }
}
