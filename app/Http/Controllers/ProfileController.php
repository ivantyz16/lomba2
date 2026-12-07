<?php

namespace App\Http\Controllers;

use App\Http\Requests\UpdateProfileRequest;
use App\Services\ProfilePhotoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\View\View;

class ProfileController extends Controller
{
    public function index(Request $request): View|RedirectResponse
    {
        if ($request->user()->role === 'mitra') {
            return redirect()->route('mitra.profil');
        }

        if ($request->user()->role === 'admin') {
            return view('admin.pengaturan.profil', [
                'user' => $request->user(),
                'layout' => 'layouts.admin',
            ]);
        }

        return view('profil.index', [
            'user' => $request->user(),
        ]);
    }

    public function update(UpdateProfileRequest $request, ProfilePhotoService $photoService): RedirectResponse
    {
        $user = $request->user();

        if ($user->role === 'mitra') {
            return redirect()->route('mitra.profil');
        }

        $photoService->apply(
            $user,
            $request->safe()->only(['name', 'phone', 'address']),
            $request->file('foto_profil'),
            $request->boolean('hapus_foto_profil'),
        );

        return back()->with('success', 'Profil berhasil diperbarui.');
    }
}
