<?php

namespace App\Http\Controllers;

use App\Models\HargaSampah;
use App\Models\KategoriSampah;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;

class KategoriSampahController extends Controller
{
    public function index()
{
    $kategoris = KategoriSampah::with(['hargaSampah' => function ($query) {
        $query->where('status', 'aktif')
            ->orderByDesc('berlaku_mulai');
    }])->orderBy('kode_kategori')->get();

    $totalKategori = $kategoris->count();
    $kategoriAktif = $kategoris->filter(fn (KategoriSampah $kategori) => strtolower((string) $kategori->status) === 'aktif')->count();
    $kategoriNonaktif = $kategoris->filter(fn (KategoriSampah $kategori) => strtolower((string) $kategori->status) === 'nonaktif')->count();
    $totalSatuan = $kategoris->pluck('satuan')->filter()->unique()->count();
    $kategoriBerharga = $kategoris->filter(fn (KategoriSampah $kategori) => $kategori->hargaSampah !== null)->count();

    $totalJenisSampah = Schema::hasTable('jenis_sampah')
        ? DB::table('jenis_sampah')->count()
        : 0;

    return view('admin.manajemen.kategori', compact(
        'kategoris',
        'totalKategori',
        'kategoriAktif',
        'kategoriNonaktif',
        'totalSatuan',
        'kategoriBerharga',
        'totalJenisSampah'
    ));
    }

    public function store(Request $request)
    {
        $request->merge([
            'kode_kategori' => strtoupper(trim((string) $request->kode_kategori)),
        ]);

        $validated = $this->validateKategori($request);

        $gambarPath = $request->hasFile('gambar')
            ? $request->file('gambar')->store('kategori-sampah', 'public')
            : null;

        DB::transaction(function () use ($validated, $gambarPath) {
            $kategori = KategoriSampah::create([
                'nama_kategori' => $validated['nama_kategori'],
                'kode_kategori' => $validated['kode_kategori'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'satuan' => $validated['satuan'],
                'status' => $validated['status'],
                'gambar' => $gambarPath,
            ]);

            $this->simpanHarga($kategori, (float) $validated['harga_per_kg']);
        });

        return back()->with('success', 'Kategori '.$validated['nama_kategori'].' beserta harganya berhasil ditambahkan.');
    }

    public function update(Request $request, $id)
    {
        $kategori = KategoriSampah::findOrFail($id);

        $request->merge([
            'kode_kategori' => strtoupper(trim((string) $request->kode_kategori)),
        ]);

        $validated = $this->validateKategori($request, $kategori);

        $gambarLama = $kategori->gambar;
        $gambarPath = $request->hasFile('gambar')
            ? $request->file('gambar')->store('kategori-sampah', 'public')
            : null;

        DB::transaction(function () use ($kategori, $validated, $gambarPath) {
            $kategori->update([
                'nama_kategori' => $validated['nama_kategori'],
                'kode_kategori' => $validated['kode_kategori'],
                'deskripsi' => $validated['deskripsi'] ?? null,
                'satuan' => $validated['satuan'],
                'status' => $validated['status'],
                'gambar' => $gambarPath ?? $kategori->gambar,
            ]);

            $this->simpanHarga($kategori, (float) $validated['harga_per_kg']);
        });

        if ($gambarPath && $gambarLama) {
            Storage::disk('public')->delete($gambarLama);
        }

        return back()->with('success', 'Kategori '.$kategori->nama_kategori.' beserta harganya berhasil diperbarui.');
    }

    public function toggleStatus($id)
    {
        $kategori = KategoriSampah::findOrFail($id);
        $statusBaru = strtolower($kategori->status) === 'aktif' ? 'nonaktif' : 'aktif';
        $kategori->update(['status' => $statusBaru]);

        return back()->with('success', 'Status kategori '.$kategori->nama_kategori.' diubah menjadi '.ucfirst($statusBaru).'.');
    }

    public function destroy($id)
    {
        $kategori = KategoriSampah::findOrFail($id);
        $nama = $kategori->nama_kategori;
        $gambar = $kategori->gambar;

        DB::transaction(function () use ($kategori) {
            $kategori->hargaSampah()->delete();
            $kategori->delete();
        });

        if ($gambar) {
            Storage::disk('public')->delete($gambar);
        }

        return back()->with('success', 'Kategori '.$nama.' berhasil dihapus.');
    }

    private function validateKategori(Request $request, ?KategoriSampah $kategori = null): array
    {
        $kodeRule = Rule::unique('kategori_sampah', 'kode_kategori');

        if ($kategori) {
            $kodeRule->ignore($kategori->id);
        }

        return $request->validate([
            'nama_kategori' => ['required', 'string', 'max:100'],
            'kode_kategori' => ['required', 'string', 'max:30', $kodeRule],
            'harga_per_kg' => ['required', 'numeric', 'min:0'],
            'satuan' => ['required', 'string', 'max:20'],
            'deskripsi' => ['nullable', 'string'],
            'status' => ['required', 'in:aktif,nonaktif'],
            'gambar' => ['nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:2048'],
        ], [
            'kode_kategori.unique' => 'Kode kategori sudah digunakan.',
            'harga_per_kg.required' => 'Harga per kilogram wajib diisi.',
            'harga_per_kg.numeric' => 'Harga per kilogram harus berupa angka.',
            'harga_per_kg.min' => 'Harga per kilogram tidak boleh negatif.',
            'gambar.image' => 'File gambar kategori harus berupa gambar.',
            'gambar.mimes' => 'Gambar kategori harus berformat JPG, PNG, atau WEBP.',
            'gambar.max' => 'Ukuran gambar kategori maksimal 2 MB.',
        ]);
    }

    private function simpanHarga(KategoriSampah $kategori, float $hargaPerKg): void
    {
        $hargaAktif = $kategori->hargaSampah()
            ->where('status', 'aktif')
            ->latest('berlaku_mulai')
            ->first();

        if ($hargaAktif) {
            $hargaAktif->update(['harga_per_kg' => $hargaPerKg]);

            return;
        }

        HargaSampah::create([
            'kategori_sampah_id' => $kategori->id,
            'harga_per_kg' => $hargaPerKg,
            'berlaku_mulai' => now()->toDateString(),
            'berlaku_sampai' => null,
            'status' => 'aktif',
        ]);
    }
}
