@extends(auth()->user()->role === 'admin' ? 'layouts.admin' : 'layouts.app')

@section('title', 'Profil Saya - DESA-SIRKULAR')
@section('page-title', 'Profil Saya')
@section('page-description', 'Kelola foto dan informasi akun Anda.')

@section('content')
    <div class="flex flex-col gap-xl">

        @if ($errors->any())
            <div role="alert" class="p-md rounded-md border border-error/30 bg-error-container text-on-error-container text-body-sm">
                <ul class="list-disc pl-lg space-y-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        <section class="bg-surface-container border border-outline-variant rounded-md shadow-sm p-xl flex flex-wrap items-center justify-between gap-lg">
            <div class="flex items-center gap-lg">
                @if ($user->avatar_url)
                    <img id="foto-preview" src="{{ $user->avatar_url }}" alt="Foto profil {{ $user->name }}" width="96" height="96"
                        class="w-24 h-24 rounded-full object-cover border-2 border-primary shrink-0">
                    <div id="foto-fallback" class="hidden w-24 h-24 rounded-full bg-primary text-on-primary flex items-center justify-center font-headline text-headline-lg shrink-0" aria-hidden="true">
                        {{ $user->avatar_initials }}
                    </div>
                @else
                    <img id="foto-preview" alt="Pratinjau foto profil {{ $user->name }}" width="96" height="96"
                        class="hidden w-24 h-24 rounded-full object-cover border-2 border-primary shrink-0">
                    <div id="foto-fallback" class="w-24 h-24 rounded-full bg-primary text-on-primary flex items-center justify-center font-headline text-headline-lg shrink-0" aria-hidden="true">
                        {{ $user->avatar_initials }}
                    </div>
                @endif

                <div class="flex flex-col gap-xs">
                    <div class="flex flex-wrap items-center gap-sm">
                        <h2 class="font-headline text-headline-md text-on-surface">{{ $user->name }}</h2>
                        <span class="px-sm py-xs rounded-full bg-success-container text-on-success-container font-label text-label-sm">
                            {{ ucfirst(str_replace('_', ' ', $user->status)) }}
                        </span>
                    </div>
                    <p class="font-body text-body-md text-on-surface-variant">{{ $user->role_label }}</p>
                    <p class="font-body text-body-sm text-on-surface-variant">
                        Bergabung sejak {{ $user->created_at?->locale('id')->translatedFormat('d F Y') ?? '-' }}
                    </p>
                </div>
            </div>

            <label for="foto_profil"
                class="inline-flex items-center gap-sm px-md py-sm rounded-md border border-outline-variant bg-surface text-on-surface hover:bg-surface-container-low font-label text-label-md">
                <i data-lucide="camera" class="w-4 h-4"></i>
                <span>Pilih Foto Baru</span>
            </label>
        </section>

        <section class="bg-surface-container border border-outline-variant rounded-md shadow-sm p-xl flex flex-col gap-lg">
            <div>
                <h3 class="font-headline text-title-md text-on-surface">Informasi Profil</h3>
                <p class="font-body text-body-sm text-on-surface-variant">Nama, nomor telepon, alamat, dan foto profil dapat diubah.</p>
            </div>

            <form action="{{ route('profil.update') }}" method="POST" enctype="multipart/form-data" class="grid grid-cols-1 md:grid-cols-2 gap-lg">
                @csrf
                @method('PUT')

                <div class="flex flex-col gap-xs md:col-span-2">
                    <label for="foto_profil" class="font-label text-label-md text-on-surface">Foto Profil</label>
                    <input id="foto_profil" type="file" name="foto_profil" accept="image/jpeg,image/png,image/webp"
                        aria-describedby="foto-hint"
                        class="w-full p-md rounded-md border border-outline-variant bg-surface text-on-surface file:mr-md file:px-md file:py-sm file:rounded-md file:border-0 file:bg-primary file:text-on-primary file:font-label file:text-label-md">
                    <p id="foto-hint" class="font-body text-body-sm text-on-surface-variant">Format JPG, PNG, atau WebP. Ukuran maksimal 2 MB.</p>
                    @error('foto_profil')
                        <p class="font-body text-body-sm text-error">{{ $message }}</p>
                    @enderror

                    @if ($user->foto_profil)
                        <label class="inline-flex items-center gap-sm mt-sm font-label text-label-md text-on-surface-variant">
                            <input id="hapus_foto_profil" type="checkbox" name="hapus_foto_profil" value="1"
                                @checked(old('hapus_foto_profil'))
                                class="rounded border-outline-variant text-error focus:ring-error">
                            <span>Hapus foto profil saat menyimpan</span>
                        </label>
                    @endif
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="name" class="font-label text-label-md text-on-surface">Nama Lengkap <span class="text-error">*</span></label>
                    <input id="name" type="text" name="name" value="{{ old('name', $user->name) }}" required maxlength="150"
                        class="w-full p-md rounded-md border border-outline-variant bg-surface text-on-surface focus:border-primary focus:ring-primary">
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="username" class="font-label text-label-md text-on-surface">Username</label>
                    <input id="username" type="text" value="{{ $user->username }}" readonly
                        class="w-full p-md rounded-md border border-outline-variant bg-surface-container-low text-on-surface-variant font-mono">
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="email" class="font-label text-label-md text-on-surface">Email</label>
                    <input id="email" type="email" value="{{ $user->email }}" readonly
                        class="w-full p-md rounded-md border border-outline-variant bg-surface-container-low text-on-surface-variant">
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="phone" class="font-label text-label-md text-on-surface">Nomor Telepon</label>
                    <input id="phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}" maxlength="20"
                        class="w-full p-md rounded-md border border-outline-variant bg-surface text-on-surface focus:border-primary focus:ring-primary">
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="role" class="font-label text-label-md text-on-surface">Peran</label>
                    <input id="role" type="text" value="{{ $user->role_label }}" readonly
                        class="w-full p-md rounded-md border border-outline-variant bg-surface-container-low text-on-surface-variant">
                </div>

                <div class="flex flex-col gap-xs">
                    <label for="created_at" class="font-label text-label-md text-on-surface">Tanggal Bergabung</label>
                    <input id="created_at" type="text" value="{{ $user->created_at?->locale('id')->translatedFormat('d F Y') ?? '-' }}" readonly
                        class="w-full p-md rounded-md border border-outline-variant bg-surface-container-low text-on-surface-variant">
                </div>

                <div class="flex flex-col gap-xs md:col-span-2">
                    <label for="address" class="font-label text-label-md text-on-surface">Alamat</label>
                    <textarea id="address" name="address" rows="3"
                        class="w-full p-md rounded-md border border-outline-variant bg-surface text-on-surface focus:border-primary focus:ring-primary"
                        placeholder="Masukkan alamat lengkap">{{ old('address', $user->address) }}</textarea>
                </div>

                <div class="md:col-span-2 flex justify-end pt-lg border-t border-outline-variant">
                    <button type="submit"
                        class="inline-flex items-center gap-xs px-xl py-md rounded-md bg-primary text-on-primary font-label text-label-lg hover:bg-primary-hover">
                        <i data-lucide="save" class="w-4 h-4"></i>
                        <span>Simpan Perubahan</span>
                    </button>
                </div>
            </form>
        </section>
    </div>

    @push('js')
        <script>
            document.addEventListener('DOMContentLoaded', () => {
                if (window.lucide) lucide.createIcons();

                const input = document.getElementById('foto_profil');
                const preview = document.getElementById('foto-preview');
                const fallback = document.getElementById('foto-fallback');
                const hapusFoto = document.getElementById('hapus_foto_profil');

                input?.addEventListener('change', () => {
                    const file = input.files?.[0];

                    if (!file) {
                        return;
                    }

                    const reader = new FileReader();

                    reader.addEventListener('load', (event) => {
                        preview.src = event.target.result;
                        preview.classList.remove('hidden');
                        fallback?.classList.add('hidden');

                        if (hapusFoto) {
                            hapusFoto.checked = false;
                        }
                    });

                    reader.readAsDataURL(file);
                });

                hapusFoto?.addEventListener('change', () => {
                    if (hapusFoto.checked) {
                        input.value = '';
                        preview.removeAttribute('src');
                        preview.classList.add('hidden');
                        fallback?.classList.remove('hidden');

                        return;
                    }

                    if (preview.getAttribute('src')) {
                        preview.classList.remove('hidden');
                        fallback?.classList.add('hidden');
                    }
                });
            });
        </script>
    @endpush
@endsection
