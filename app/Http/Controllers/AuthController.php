<?php

namespace App\Http\Controllers;

use App\Models\Dusun;
use App\Models\ProfilMitra;
use App\Models\SaldoNasabah;
use App\Models\User;
use Illuminate\Database\Query\Builder;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\Rule;

class AuthController extends Controller
{
    public function index()
    {
        $dusuns = Dusun::whereRaw('LOWER(status) = ?', ['aktif'])
            ->orderBy('nama_dusun')
            ->get();

        return view('auth.index', compact('dusuns'));
    }

    public function login(Request $request)
    {
        $validated = $request->validate([
            'login' => ['required', 'string'],
            'password' => ['required', 'string'],
        ], [
            'login.required' => 'Email atau username wajib diisi.',
        ]);

        $user = User::where('email', $validated['login'])
            ->orWhere('username', $validated['login'])
            ->first();

        if (! $user || ! Hash::check($validated['password'], $user->password)) {
            return back()
                ->withErrors(['login' => 'Email atau username, atau password salah.'])
                ->withInput($request->only('login'));
        }

        Auth::login($user, $request->boolean('remember'));

        $request->session()->regenerate();

        if ($user->role === 'admin') {
            return redirect()->route('admin.dashboard');
        }

        if ($user->role === 'mitra') {
            return redirect()->route('mitra.dashboard');
        }

        if ($user->role === 'petugas') {
            return redirect()->route('petugas.dashboard');
        }

        if ($user->role === 'pengelola') {
            return redirect()->route('pengelola.dashboard');
        }

        if ($user->role === 'masyarakat') {
            return redirect()->route('masyarakat.dashboard');
        }

        // Role tidak dikenali
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->withErrors(['login' => 'Akun Anda tidak memiliki role yang valid.']);
    }

    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'role' => ['required', Rule::in(['masyarakat', 'mitra'])],
            'name' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'unique:users,username'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],

            'dusun_id' => [
                'required_if:role,masyarakat',
                'nullable',
                Rule::exists('dusun', 'id')->where(function (Builder $query) {
                    $query->whereRaw('LOWER(status) = ?', ['aktif']);
                }),
            ],

            'nama_perusahaan' => [
                'required_if:role,mitra',
                'nullable',
                'string',
                'max:255',
            ],

            'jenis_usaha' => [
                'required_if:role,mitra',
                'nullable',
                'string',
                'max:255',
            ],

            'alamat_perusahaan' => [
                'required_if:role,mitra',
                'nullable',
                'string',
            ],
        ], [
            'dusun_id.required_if' => 'Silakan pilih dusun domisili.',
            'dusun_id.exists' => 'Dusun yang dipilih tidak valid.',
        ]);

        DB::transaction(function () use ($validated) {
            $isMitra = $validated['role'] === 'mitra';
            $dusun = $isMitra ? null : Dusun::findOrFail($validated['dusun_id']);

            $user = User::create([
                'desa_id' => $dusun?->desa_id,
                'dusun_id' => $dusun?->id,
                'bank_sampah_id' => null,
                'name' => $validated['name'],
                'username' => $validated['username'],
                'email' => $validated['email'],
                'phone' => $validated['phone'],
                'address' => $isMitra
                    ? $validated['alamat_perusahaan']
                    : null,
                'password' => Hash::make($validated['password']),
                'role' => $validated['role'],
                'status' => $isMitra
                    ? 'menunggu_verifikasi'
                    : 'aktif',
            ]);

            if ($isMitra) {
                ProfilMitra::create([
                    'user_id' => $user->id,
                    'nama_perusahaan' => $validated['nama_perusahaan'],
                    'jenis_usaha' => $validated['jenis_usaha'],
                    'alamat_perusahaan' => $validated['alamat_perusahaan'],
                    'nomor_telepon' => $validated['phone'],
                    'deskripsi' => null,
                ]);
            } else {
                SaldoNasabah::create([
                    'masyarakat_id' => $user->id,
                    'saldo_tersedia' => 0,
                    'saldo_ditahan' => 0,
                ]);
            }
        });

        if ($validated['role'] === 'mitra') {
            return redirect()
                ->route('login')
                ->with('success', 'Pendaftaran berhasil. Akun menunggu verifikasi Admin Desa.');
        }

        $user = User::where('username', $validated['username'])->first();

        Auth::login($user);

        $request->session()->regenerate();

        return redirect()->route('login')
            ->with('success', 'Pendaftaran berhasil. Silakan masuk ke akun Anda.');
    }
}
