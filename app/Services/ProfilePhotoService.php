<?php

namespace App\Services;

use App\Models\User;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\ValidationException;

class ProfilePhotoService
{
    /**
     * Apply the submitted profile photo and remove the previous file.
     *
     * @param  array<string, mixed>  $attributes
     */
    public function apply(User $user, array $attributes, ?UploadedFile $photo, bool $remove): void
    {
        $previousPhoto = $user->foto_profil;
        $photoChanged = false;

        if ($remove) {
            $attributes['foto_profil'] = null;
            $photoChanged = true;
        } elseif ($photo) {
            $path = $photo->store('foto-profil', 'public');

            if (! $path) {
                throw ValidationException::withMessages([
                    'foto_profil' => 'Foto profil gagal disimpan. Silakan coba lagi.',
                ]);
            }

            $attributes['foto_profil'] = $path;
            $photoChanged = true;
        }

        $user->update($attributes);

        if ($photoChanged && $previousPhoto && $previousPhoto !== $user->foto_profil) {
            Storage::disk('public')->delete($previousPhoto);
        }
    }
}
