<?php

namespace App\Http\Controllers;

use App\Models\BankSampah;
use App\Models\Desa;
use App\Models\Dusun;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;

class BankSampahController extends Controller
{
    public function index()
{
    $banks  = BankSampah::with(['pengelola.dusun'])->latest()->get();
    $dusuns = Dusun::orderBy('nama_dusun')->get();

    $totalBank       = $banks->count();
    $bankAktif       = $banks->filter(fn($b) => strtolower($b->status) === 'aktif')->count();
    $bankNonaktif    = $banks->filter(fn($b) => strtolower($b->status) === 'nonaktif')->count();
    
    // Hitung total dusun aktif langsung dari tabel dusun (tahan huruf besar/kecil)
    $totalDusunAktif = $dusuns->filter(fn($d) => strtolower($d->status) === 'aktif')->count();

    return view('admin.manajemen.bank', compact(
        'banks',
        'dusuns',
        'totalBank',
        'bankAktif',
        'bankNonaktif',
        'totalDusunAktif'
    ));
}

    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama_bank'      => 'required|string|max:150',
            'kode_bank'      => 'required|string|max:30|unique:bank_sampah,kode_bank',
            'dusun_id'       => 'required|exists:dusun,id',
            'rw'             => 'nullable|string|max:10',
            'alamat'         => 'required|string',
            'latitude'       => 'nullable|numeric|between:-90,90',
            'longitude'      => 'nullable|numeric|between:-180,180',
            'status'         => 'required|in:aktif,nonaktif',
            'nama_pengelola' => 'required|string|max:150',
            'username'       => 'required|string|max:50|unique:users,username',
            'phone'          => 'required|string|max:20',
            'email'          => 'required|email|max:150|unique:users,email',
            'password'       => 'required|string|min:8|confirmed',
        ]);

        $desa = Desa::first();
        if (!$desa) {
            return back()->withInput()->with('error', 'Data desa belum tersedia.');
        }

        DB::transaction(function () use ($validated, $desa) {
            $bank = BankSampah::create([
                'desa_id'   => $desa->id,
                'nama_bank' => $validated['nama_bank'],
                'kode_bank' => $validated['kode_bank'],
                'alamat'    => $validated['alamat'],
                'latitude'  => $validated['latitude'] ?? null,
                'longitude' => $validated['longitude'] ?? null,
                'phone'     => $validated['phone'],
                'status'    => $validated['status'],
            ]);
            user::create([
                'desa_id'        => $desa->id,
                'dusun_id'       => $validated['dusun_id'],
                'bank_sampah_id' => $bank->id,
                'rw'             => $validated['rw'] ?? null,
                'name'           => $validated['nama_pengelola'],
                'username'       => $validated['username'],
                'email'          => $validated['email'],
                'phone'          => $validated['phone'],
                'address'        => $validated['alamat'],
                'password'       => Hash::make($validated['password']),
                'role'           => 'pengelola',
                'status'         => $validated['status'],
            ]);
        });

        return back()->with('success', 'Unit ' . $validated['nama_bank'] . ' dan akun pengelola berhasil ditambahkan.');
    }

    public function update(Request $request, BankSampah $bankSampah)
    {
        $validated = $request->validate([
            'nama_bank'      => 'required|string|max:150',
            'kode_bank'      => 'required|string|max:30|unique:bank_sampah,kode_bank,' . $bankSampah->id,
            'dusun_id'       => 'required|exists:dusun,id',
            'rw'             => 'nullable|string|max:10',
            'alamat'         => 'required|string',
            'latitude'       => 'nullable|numeric|between:-90,90',
            'longitude'      => 'nullable|numeric|between:-180,180',
            'status'         => 'required|in:aktif,nonaktif',
            'nama_pengelola' => 'required|string|max:150',
            'phone'          => 'nullable|string|max:20',
        ]);

        DB::transaction(function () use ($validated, $bankSampah) {
            $bankSampah->update([
                'nama_bank' => $validated['nama_bank'],
                'kode_bank' => $validated['kode_bank'],
                'alamat'    => $validated['alamat'],
                'latitude'  => $validated['latitude'] ?? null,
                'longitude' => $validated['longitude'] ?? null,
                'phone'     => $validated['phone'] ?? $bankSampah->phone,
                'status'    => $validated['status'],
            ]);

            if ($bankSampah->pengelola) {
                $bankSampah->pengelola->update([
                    'dusun_id' => $validated['dusun_id'],
                    'rw'       => $validated['rw'],
                    'name'     => $validated['nama_pengelola'],
                    'phone'    => $validated['phone'] ?? $bankSampah->pengelola->phone,
                    'address'  => $validated['alamat'],
                    'status'   => $validated['status'],
                ]);
            }
        });

        return back()->with('success', 'Data ' . $bankSampah->nama_bank . ' berhasil diperbarui.');
    }

    public function toggleStatus(BankSampah $bankSampah)
    {
        $statusBaru = (strtolower($bankSampah->status) === 'aktif') ? 'nonaktif' : 'aktif';

        DB::transaction(function () use ($bankSampah, $statusBaru) {
            $bankSampah->update(['status' => $statusBaru]);

            if ($bankSampah->pengelola) {
                $bankSampah->pengelola->update(['status' => $statusBaru]);
            }
        });

        return back()->with('success', 'Status ' . $bankSampah->nama_bank . ' diubah menjadi ' . ucfirst($statusBaru) . '.');
    }
}
