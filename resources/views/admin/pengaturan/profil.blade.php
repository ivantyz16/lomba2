@extends($layout ?? 'layouts.app')

@section('title', 'Profil Saya — DESA-SIRKULAR')
@section('page-title', 'Profil Saya')
@section('page-description', 'Kelola foto dan informasi akun Anda.')

@section('content')
  @if (session('success'))
    <div role="alert" class="card-edge rounded-2xl p-4 border border-success/30 bg-success-container text-on-success-container text-xs flex items-center gap-2.5">
      <i data-lucide="check-circle-2" class="w-4 h-4 text-success shrink-0"></i>
      <span class="font-medium">{{ session('success') }}</span>
    </div>
  @endif

  @if ($errors->any())
    <div role="alert" class="card-edge rounded-2xl p-4 border border-error/30 bg-error-container text-on-error-container text-xs">
      <ul class="list-disc list-inside space-y-1">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  @php
    $inisial = collect(explode(' ', trim($user->name ?? 'AD')))
        ->filter()
        ->take(2)
        ->map(fn ($part) => strtoupper(mb_substr($part, 0, 1)))
        ->implode('');
  @endphp

  <!-- Kartu Ringkasan Profil -->
  <section aria-label="Ringkasan Profil" class="card-edge rounded-3xl p-6 sm:p-8 flex flex-wrap items-center justify-between gap-6">
    <div class="flex flex-wrap items-center gap-5">
      <div class="relative shrink-0">
        @if ($user->avatar_url)
          <img
            id="avatar-preview"
            src="{{ $user->avatar_url }}"
            alt="{{ $user->name }}"
            class="w-20 h-20 sm:w-24 sm:h-24 rounded-full object-cover ring-4 ring-primary-container shadow-sm">
        @else
          <img
            id="avatar-preview"
            src=""
            alt="{{ $user->name ?? 'Avatar' }}"
            class="hidden w-20 h-20 sm:w-24 sm:h-24 rounded-full object-cover ring-4 ring-primary-container shadow-sm">
          <div id="avatar-initials"
            class="w-20 h-20 sm:w-24 sm:h-24 rounded-full bg-primary-deep text-on-primary font-display font-bold text-2xl sm:text-3xl flex items-center justify-center ring-4 ring-primary-container shadow-sm select-none">
            {{ $inisial ?: 'AD' }}
          </div>
        @endif
        <span class="absolute bottom-1 right-1 w-4 h-4 rounded-full bg-success ring-2 ring-surface-container" title="Akun Aktif"></span>
      </div>

      <div class="flex flex-col gap-1.5">
        <div class="flex flex-wrap items-center gap-2.5">
          <h2 class="font-display font-bold text-2xl text-on-surface leading-tight">
            {{ $user->name ?? 'Admin Desa' }}
          </h2>
          <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full {{ $user->status === 'aktif' ? 'bg-success-container text-on-success-container' : 'bg-error-container text-on-error-container' }} font-semibold text-xs">
            <span class="w-1.5 h-1.5 rounded-full {{ $user->status === 'aktif' ? 'bg-success' : 'bg-error' }}"></span>
            {{ ucfirst(str_replace('_', ' ', $user->status)) }}
          </span>
        </div>
        <p class="text-sm font-medium text-on-surface-variant">
          {{ $user->role_label }}
        </p>
        <p class="text-xs text-on-surface-variant">
          Bergabung sejak {{ $user?->created_at?->translatedFormat('d F Y') ?? '04 Desember 2026' }}
        </p>
      </div>
    </div>

    <label for="foto_profil"
      class="cursor-pointer inline-flex items-center gap-2 px-5 py-2.5 rounded-full ring-1 ring-outline-variant bg-surface-container text-on-surface hover:bg-surface font-semibold text-xs transition shrink-0">
      <i data-lucide="camera" class="w-4 h-4 text-primary"></i>
      <span>Pilih Foto Baru</span>
    </label>
  </section>

  <!-- Card Form Informasi Profil -->
  <section class="card-edge rounded-3xl overflow-hidden">
    <header class="p-6 pb-4 border-b border-outline-variant/60">
      <h2 class="font-display font-bold text-xl text-on-surface leading-tight">Informasi Profil</h2>
      <p class="text-xs text-on-surface-variant mt-1">Nama, nomor telepon, alamat, dan foto profil dapat diubah.</p>
    </header>

    <form action="{{ Route::has('profil.update') ? route('profil.update') : url()->current() }}"
      method="POST"
      enctype="multipart/form-data"
      class="p-6 sm:p-8 flex flex-col gap-6">
      @csrf
      @method('PUT')

      <div class="flex flex-col gap-2">
        <label for="foto_profil" class="text-xs font-semibold text-on-surface">Foto Profil</label>
        <div class="flex flex-wrap items-center gap-3 p-3 rounded-2xl border border-outline-variant bg-surface/60">
          <input
            id="foto_profil"
            name="foto_profil"
            type="file"
            accept="image/jpeg,image/png,image/webp"
            class="block w-full text-xs text-on-surface-variant file:mr-4 file:py-2 file:px-4 file:rounded-full file:border-0 file:text-xs file:font-semibold file:bg-primary file:text-on-primary hover:file:bg-primary-hover file:cursor-pointer cursor-pointer">
        </div>
        <p class="text-[11px] text-on-surface-variant">Format JPG, PNG, atau WebP. Ukuran maksimal 2 MB.</p>
      </div>

      <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
        <div class="flex flex-col gap-1.5">
          <label for="name" class="text-xs font-semibold text-on-surface">
            Nama Lengkap <span class="text-error">*</span>
          </label>
          <input id="name" name="name" type="text" required
            value="{{ old('name', $user->name ?? 'Admin Desa') }}"
            class="rounded-2xl border border-outline-variant bg-surface/80 px-4 py-2.5 text-sm text-on-surface focus:border-primary focus:bg-surface-container focus:ring-primary">
        </div>

        <div class="flex flex-col gap-1.5">
          <label for="username" class="text-xs font-semibold text-on-surface">Username</label>
          <input id="username" name="username" type="text" readonly
            value="{{ $user->username ?? 'admin' }}"
            class="rounded-2xl border border-outline-variant/70 bg-success-container/30 px-4 py-2.5 text-sm font-mono text-on-surface-variant cursor-not-allowed">
        </div>

        <div class="flex flex-col gap-1.5">
          <label for="email" class="text-xs font-semibold text-on-surface">Email</label>
          <input id="email" name="email" type="email" readonly
            value="{{ $user->email ?? 'admin@desa.test' }}"
            class="rounded-2xl border border-outline-variant/70 bg-success-container/30 px-4 py-2.5 text-sm text-on-surface-variant cursor-not-allowed">
        </div>

        <div class="flex flex-col gap-1.5">
          <label for="phone" class="text-xs font-semibold text-on-surface">Nomor Telepon</label>
          <input id="phone" name="phone" type="tel" maxlength="20"
            value="{{ old('phone', $user->phone) }}"
            class="rounded-2xl border border-outline-variant bg-surface/80 px-4 py-2.5 text-sm font-mono text-on-surface focus:border-primary focus:bg-surface-container focus:ring-primary">
        </div>

        <div class="flex flex-col gap-1.5">
          <label for="peran" class="text-xs font-semibold text-on-surface">Peran</label>
          <input id="peran" type="text" readonly
            value="{{ $user->role_label }}"
            class="rounded-2xl border border-outline-variant/70 bg-success-container/30 px-4 py-2.5 text-sm text-on-surface-variant cursor-not-allowed">
        </div>

        <div class="flex flex-col gap-1.5">
          <label for="tanggal_bergabung" class="text-xs font-semibold text-on-surface">Tanggal Bergabung</label>
          <input id="tanggal_bergabung" type="text" readonly
            value="{{ $user?->created_at?->translatedFormat('d F Y') ?? '04 Desember 2026' }}"
            class="rounded-2xl border border-outline-variant/70 bg-success-container/30 px-4 py-2.5 text-sm text-on-surface-variant cursor-not-allowed">
        </div>

        <div class="sm:col-span-2 flex flex-col gap-1.5">
          <label for="address" class="text-xs font-semibold text-on-surface">Alamat</label>
          <textarea id="address" name="address" rows="3"
            class="rounded-2xl border border-outline-variant bg-surface/80 px-4 py-2.5 text-sm text-on-surface focus:border-primary focus:bg-surface-container focus:ring-primary">{{ old('address', $user->address ?? '') }}</textarea>
        </div>
      </div>

      <div class="pt-4 border-t border-outline-variant/60 flex items-center justify-end gap-3">
        <button type="submit"
          class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-primary text-on-primary hover:bg-primary-hover font-semibold text-xs shadow-xs transition">
          <i data-lucide="check" class="w-4 h-4 text-accent"></i>
          <span>Simpan Perubahan</span>
        </button>
      </div>
    </form>
  </section>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if (window.lucide) lucide.createIcons();

      const fileInput = document.getElementById('foto_profil');
      const previewImg = document.getElementById('avatar-preview');
      const initialsEl = document.getElementById('avatar-initials');

      fileInput?.addEventListener('change', (e) => {
        const file = e.target.files?.[0];
        if (!file) return;

        previewImg.src = URL.createObjectURL(file);
        previewImg.classList.remove('hidden');
        initialsEl?.classList.add('hidden');
      });
    });
  </script>
@endsection
