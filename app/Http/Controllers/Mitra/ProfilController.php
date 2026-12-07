<?php

namespace App\Http\Controllers\Mitra;

use App\Http\Controllers\Controller;
use App\Http\Requests\UpdateMitraProfileRequest;
use App\Models\ProfilMitra;
use App\Services\ProfilePhotoService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Arr;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class ProfilController extends Controller
{
    public function index(): View
    {
        $user = auth()->user();

        $profil = ProfilMitra::firstOrCreate(
            ['user_id' => $user->id],
            [
                'nama_perusahaan' => $user->name,
                'alamat_perusahaan' => null,
            ]
        );

        return view('mitra.profil', compact('profil', 'user'));
    }

    public function update(UpdateMitraProfileRequest $request, ProfilePhotoService $photoService): RedirectResponse
    {
        $user = $request->user();
        $validated = $request->validated();

        $userData = Arr::only($validated, ['name', 'phone']);
        $profilData = Arr::only($validated, [
            'nama_perusahaan',
            'jenis_usaha',
            'alamat_perusahaan',
            'nomor_telepon',
            'deskripsi',
            'latitude',
            'longitude',
        ]);

        DB::transaction(function () use ($user, $userData, $profilData, $request, $photoService): void {
            $photoService->apply(
                $user,
                $userData,
                $request->file('foto_profil'),
                $request->boolean('hapus_foto_profil'),
            );

            ProfilMitra::updateOrCreate(
                ['user_id' => $user->id],
                $profilData
            );
        });

        return back()->with('success', 'Profil mitra berhasil diperbarui.');
    }
}
