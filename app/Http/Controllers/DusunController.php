<?php

namespace App\Http\Controllers;

use App\Http\Controllers\Controller;
use App\Models\Desa;
use App\Models\Dusun;
use Illuminate\Http\Request;

class DusunController extends Controller
{
    public function index()
    {
        $desa = Desa::first();
        $dusuns = Dusun::latest()->get();

        $totalDusun    = $dusuns->count();
        $dusunAktif    = $dusuns->where('status', 'Aktif')->count();
        $dusunNonaktif = $dusuns->where('status', 'Nonaktif')->count();

        return view('admin.manajemen.dusun', compact(
            'desa',
            'dusuns',
            'totalDusun',
            'dusunAktif',
            'dusunNonaktif'
        ));
    }

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_dusun' => 'required|string|max:100',
            'kode_dusun' => 'required|string|max:20|unique:dusun,kode_dusun',
            'status'     => 'required|in:Aktif,Nonaktif',
        ], [
            'kode_dusun.unique' => 'Kode dusun sudah digunakan.',
        ]);

        $desa = Desa::first();
        if (!$desa) {
            return back()->with('error', 'Data desa belum tersedia. Silakan isi profil desa terlebih dahulu.');
        }

        $validated['desa_id'] = $desa->id;
        Dusun::create($validated);

        return back()->with('success', 'Dusun ' . $validated['nama_dusun'] . ' berhasil ditambahkan.');
    }

    public function update(Request $request, Dusun $dusun)
    {
        $validated = $request->validate([
            'nama_dusun' => 'required|string|max:100',
            'kode_dusun' => 'required|string|max:20|unique:dusun,kode_dusun,' . $dusun->id,
            'status'     => 'required|in:Aktif,Nonaktif',
        ], [
            'kode_dusun.unique' => 'Kode dusun sudah digunakan dusun lain.',
        ]);

        $dusun->update($validated);

        return back()->with('success', 'Data dusun ' . $dusun->nama_dusun . ' berhasil diperbarui.');
    }

    public function destroy(Dusun $dusun)
    {
        if ($dusun->users()->exists()) {
            return back()->with('error', 'Dusun tidak dapat dihapus karena masih memiliki warga/pengguna terdaftar.');
        }

        $nama = $dusun->nama_dusun;
        $dusun->delete();

        return back()->with('success', 'Dusun ' . $nama . ' berhasil dihapus.');
    }
}
