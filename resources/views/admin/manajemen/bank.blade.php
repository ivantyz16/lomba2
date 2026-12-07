@extends('layouts.admin')

@section('title', 'Manajemen Bank — DESA-SIRKULAR')
@section('page-title', 'Manajemen Bank')
@section('page-description', 'Kelola data unit bank sampah, titik koordinat peta, dan akun pengelola di DESA-SIRKULAR.')

@push('styles')
  <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
@endpush

@section('content')
  {{-- Notifikasi Validasi Error --}}
 

  <!-- KPI Cards (Gaya Bento Card-Edge) -->
  <section aria-label="Ringkasan Statistik Bank Sampah" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 items-stretch">
    <!-- Card 1: Total Bank Sampah (Featured Primary Card) -->
    <article class="reveal-up card-edge-primary rounded-3xl text-on-primary p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 40ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-white/12 ring-1 ring-white/20 text-on-primary">
          <i data-lucide="building-2" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-success-container text-on-success-container font-semibold text-xs">
          Terdaftar
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-primary-container/90">Total Bank Sampah</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl tracking-tight tabular-nums">{{ $totalBank }}</span>
          <span class="font-display text-sm font-medium text-primary-container/80">Unit BSU</span>
        </div>
      </div>
    </article>

    <!-- Card 2: Bank Sampah Aktif -->
    <article class="reveal-up card-edge rounded-3xl p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 90ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-success-container/80 ring-1 ring-success/20 text-success">
          <i data-lucide="check-circle-2" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-success-container text-on-success-container font-semibold text-xs">
          Beroperasi
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-on-surface-variant">Bank Sampah Aktif</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl text-on-surface tracking-tight tabular-nums">{{ $bankAktif }}</span>
          <span class="font-display text-sm font-bold text-success">Unit Aktif</span>
        </div>
      </div>
    </article>

    <!-- Card 3: Bank Sampah Nonaktif -->
    <article class="reveal-up card-edge rounded-3xl p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 140ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-error-container/80 ring-1 ring-error/20 text-error">
          <i data-lucide="alert-triangle" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-error-container text-on-error-container font-semibold text-xs">
          Nonaktif
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-on-surface-variant">Bank Sampah Nonaktif</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl text-on-surface tracking-tight tabular-nums">{{ $bankNonaktif }}</span>
          <span class="font-display text-sm font-bold text-on-surface-variant">Unit</span>
        </div>
      </div>
    </article>

    <!-- Card 4: Cakupan Wilayah -->
    <article class="reveal-up card-edge rounded-3xl p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 190ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-accent-container/80 ring-1 ring-warning/25 text-on-accent-container">
          <i data-lucide="map-pin" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-warning-container text-on-warning-container font-semibold text-xs">
          Wilayah
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-on-surface-variant">Cakupan Wilayah</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl text-on-surface tracking-tight tabular-nums">{{ $totalDusunAktif }}</span>
          <span class="font-display text-sm font-bold text-on-surface-variant">Dusun</span>
        </div>
      </div>
    </article>
  </section>

  <!-- Form Tambah Bank Sampah & Pengelola -->
  <section class="reveal-up card-edge rounded-3xl overflow-hidden">
    <div class="p-6 pb-4 border-b border-outline-variant/60 flex flex-wrap items-center justify-between gap-4">
      <div>
        <h2 class="font-display font-bold text-2xl text-on-surface leading-tight">Tambah Bank Sampah &amp; Pengelola</h2>
        <p class="text-xs text-on-surface-variant mt-1">Daftarkan unit bank sampah baru, titik koordinat peta, sekaligus akun pengelolanya.</p>
      </div>
      <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-accent-container text-on-accent-container font-semibold text-xs shrink-0">
        <span class="w-2 h-2 rounded-full bg-warning"></span>
        Role: Pengelola
      </span>
    </div>

    <form action="{{ route('admin.manajemen.bank-sampah.store') }}" method="POST" class="p-6 grid grid-cols-1 md:grid-cols-3 gap-5">
      @csrf
      <div class="flex flex-col gap-1.5">
        <label for="bsu-nama" class="text-xs font-semibold text-on-surface">Nama Bank Sampah</label>
        <input id="bsu-nama" name="nama_bank" value="{{ old('nama_bank') }}" type="text" required placeholder="Contoh: Bank Sampah Melati"
          class="rounded-2xl border border-outline-variant bg-surface/70 px-4 py-2.5 text-sm text-on-surface focus:border-primary focus:bg-surface-container focus:ring-primary">
      </div>

      <div class="flex flex-col gap-1.5">
        <label for="bsu-kode" class="text-xs font-semibold text-on-surface">Kode Bank</label>
        <input id="bsu-kode" name="kode_bank" value="{{ old('kode_bank') }}" type="text" required placeholder="BSU-01"
          class="rounded-2xl border border-outline-variant bg-surface/70 px-4 py-2.5 text-sm font-mono text-on-surface focus:border-primary focus:bg-surface-container focus:ring-primary">
      </div>

      <div class="grid grid-cols-2 gap-3">
        <div class="flex flex-col gap-1.5">
          <label for="bsu-dusun" class="text-xs font-semibold text-on-surface">Dusun</label>
          <select id="bsu-dusun" name="dusun_id" required
            class="rounded-2xl border border-outline-variant bg-surface/70 px-4 py-2.5 text-sm text-on-surface focus:border-primary focus:bg-surface-container focus:ring-primary">
            <option value="">Pilih Dusun</option>
            @foreach($dusuns as $dusun)
              <option value="{{ $dusun->id }}" @selected(old('dusun_id') == $dusun->id)>{{ $dusun->nama_dusun }}</option>
            @endforeach
          </select>
        </div>
        <div class="flex flex-col gap-1.5">
          <label for="bsu-rw" class="text-xs font-semibold text-on-surface">RW</label>
          <input id="bsu-rw" name="rw" value="{{ old('rw', '01') }}" type="text" placeholder="01"
            class="rounded-2xl border border-outline-variant bg-surface/70 px-4 py-2.5 text-sm text-on-surface focus:border-primary focus:bg-surface-container focus:ring-primary">
        </div>
      </div>

      <div class="flex flex-col gap-1.5">
        <label for="bsu-alamat" class="text-xs font-semibold text-on-surface">Alamat Unit</label>
        <input id="bsu-alamat" name="alamat" value="{{ old('alamat') }}" type="text" required placeholder="Klik peta atau ketik alamat..."
          class="rounded-2xl border border-outline-variant bg-surface/70 px-4 py-2.5 text-sm text-on-surface focus:border-primary focus:bg-surface-container focus:ring-primary">
      </div>

      <div class="grid grid-cols-2 gap-3">
        <div class="flex flex-col gap-1.5">
          <label for="bsu-lat" class="text-xs font-semibold text-on-surface">Latitude</label>
          <input id="bsu-lat" name="latitude" value="{{ old('latitude', '-7.5961000') }}" type="text" readonly
            class="rounded-2xl border border-outline-variant bg-surface px-4 py-2.5 text-sm font-mono text-on-surface-variant">
        </div>
        <div class="flex flex-col gap-1.5">
          <label for="bsu-lng" class="text-xs font-semibold text-on-surface">Longitude</label>
          <input id="bsu-lng" name="longitude" value="{{ old('longitude', '110.9508000') }}" type="text" readonly
            class="rounded-2xl border border-outline-variant bg-surface px-4 py-2.5 text-sm font-mono text-on-surface-variant">
        </div>
      </div>

      <div class="flex flex-col gap-1.5">
        <label for="bsu-status" class="text-xs font-semibold text-on-surface">Status Unit</label>
        <select id="bsu-status" name="status"
          class="rounded-2xl border border-outline-variant bg-surface/70 px-4 py-2.5 text-sm text-on-surface focus:border-primary focus:bg-surface-container focus:ring-primary">
          <option value="aktif" @selected(old('status') == 'aktif')>Aktif</option>
          <option value="nonaktif" @selected(old('status') == 'nonaktif')>Nonaktif</option>
        </select>
      </div>

      <!-- Pemilih Lokasi Peta -->
      <div class="md:col-span-3 flex flex-col gap-2.5">
        <div class="flex flex-wrap items-center justify-between gap-2">
          <label class="text-xs font-semibold text-on-surface">Titik Lokasi Peta (Klik peta atau geser pin)</label>
          <button type="button" onclick="getCurrentLocation('add')"
            class="inline-flex items-center gap-1.5 px-3.5 py-1.5 rounded-full ring-1 ring-outline-variant bg-surface-container text-on-surface hover:bg-surface font-semibold text-xs transition">
            <i data-lucide="locate-fixed" class="w-3.5 h-3.5 text-primary"></i>
            <span>Gunakan Lokasi Saya</span>
          </button>
        </div>

        <div class="flex gap-2">
          <input id="map-search-add" type="text" placeholder="Cari desa, jalan, atau tempat di peta..."
            onkeydown="if(event.key==='Enter'){event.preventDefault(); searchMapLocation('add');}"
            class="flex-1 rounded-full border border-outline-variant bg-surface/70 px-4 py-2 text-sm text-on-surface focus:border-primary focus:bg-surface-container focus:ring-primary">
          <button type="button" onclick="searchMapLocation('add')"
            class="px-5 py-2 rounded-full ring-1 ring-outline-variant bg-surface-container hover:bg-surface font-semibold text-xs text-on-surface transition">
            Cari
          </button>
        </div>

        <div id="map-add" class="w-full h-72 rounded-2xl border border-outline-variant overflow-hidden z-0"></div>
      </div>

      <div class="md:col-span-3 pt-4 border-t border-outline-variant/60">
        <h3 class="font-display font-bold text-lg text-on-surface">Akun Pengelola Bank Sampah</h3>
      </div>

      <div class="flex flex-col gap-1.5">
        <label for="pengelola-nama" class="text-xs font-semibold text-on-surface">Nama Lengkap Pengelola</label>
        <input id="pengelola-nama" name="nama_pengelola" value="{{ old('nama_pengelola') }}" type="text" required placeholder="Contoh: Rina Kusuma"
          class="rounded-2xl border border-outline-variant bg-surface/70 px-4 py-2.5 text-sm text-on-surface focus:border-primary focus:bg-surface-container focus:ring-primary">
      </div>

      <div class="flex flex-col gap-1.5">
        <label for="pengelola-username" class="text-xs font-semibold text-on-surface">Username Pengelola</label>
        <input id="pengelola-username" name="username" value="{{ old('username') }}" type="text" required placeholder="rina.melati"
          class="rounded-2xl border border-outline-variant bg-surface/70 px-4 py-2.5 text-sm text-on-surface focus:border-primary focus:bg-surface-container focus:ring-primary">
      </div>

      <div class="flex flex-col gap-1.5">
        <label for="pengelola-hp" class="text-xs font-semibold text-on-surface">Nomor HP Unit / Pengelola</label>
        <input id="pengelola-hp" name="phone" value="{{ old('phone') }}" type="tel" required placeholder="0813xxxxxxxx"
          class="rounded-2xl border border-outline-variant bg-surface/70 px-4 py-2.5 text-sm text-on-surface focus:border-primary focus:bg-surface-container focus:ring-primary">
      </div>

      <div class="flex flex-col gap-1.5">
        <label for="pengelola-email" class="text-xs font-semibold text-on-surface">Email Pengelola</label>
        <input id="pengelola-email" name="email" value="{{ old('email') }}" type="email" required placeholder="pengelola@desasirkular.id"
          class="rounded-2xl border border-outline-variant bg-surface/70 px-4 py-2.5 text-sm text-on-surface focus:border-primary focus:bg-surface-container focus:ring-primary">
      </div>

      <div class="flex flex-col gap-1.5">
        <label for="pengelola-password" class="text-xs font-semibold text-on-surface">Password</label>
        <input id="pengelola-password" name="password" type="password" required placeholder="Minimal 8 karakter"
          class="rounded-2xl border border-outline-variant bg-surface/70 px-4 py-2.5 text-sm text-on-surface focus:border-primary focus:bg-surface-container focus:ring-primary">
      </div>

      <div class="flex flex-col gap-1.5">
        <label for="pengelola-konfirmasi" class="text-xs font-semibold text-on-surface">Konfirmasi Password</label>
        <input id="pengelola-konfirmasi" name="password_confirmation" type="password" required placeholder="Ulangi password"
          class="rounded-2xl border border-outline-variant bg-surface/70 px-4 py-2.5 text-sm text-on-surface focus:border-primary focus:bg-surface-container focus:ring-primary">
      </div>

      <div class="md:col-span-3 pt-4 border-t border-outline-variant/60 flex items-center justify-end gap-3">
        <button type="reset"
          class="px-5 py-2.5 rounded-full ring-1 ring-outline-variant bg-surface-container text-on-surface hover:bg-surface font-semibold text-xs transition">
          Reset Form
        </button>
        <button type="submit"
          class="inline-flex items-center gap-2 px-6 py-2.5 rounded-full bg-primary text-on-primary hover:bg-primary-hover font-semibold text-xs shadow-xs transition">
          <i data-lucide="plus" class="w-4 h-4 text-accent"></i>
          <span>Tambah Bank Sampah</span>
        </button>
      </div>
    </form>
  </section>

  <!-- Daftar Bank Sampah & Pengelola Table -->
  <section class="reveal-up card-edge rounded-3xl overflow-hidden">
    <div class="p-6 pb-4 border-b border-outline-variant/60 flex flex-wrap items-center justify-between gap-4">
      <div>
        <h2 class="font-display font-bold text-2xl text-on-surface leading-tight">Daftar Unit Bank Sampah</h2>
        <p class="text-xs text-on-surface-variant mt-1">Cari atau saring unit bank sampah berdasarkan dusun dan status operasional.</p>
      </div>

      <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
        <div class="relative min-w-[220px] flex-1 sm:w-64">
          <i data-lucide="search" class="w-4 h-4 text-on-surface-variant absolute left-3.5 top-1/2 -translate-y-1/2"></i>
          <input type="search" id="search-bsu" oninput="filterBank()" placeholder="Cari kode, bank, pengelola..."
            class="w-full pl-10 pr-4 py-2 rounded-full border border-outline-variant bg-surface/80 text-xs text-on-surface focus:border-primary focus:bg-surface-container focus:ring-primary">
        </div>
        <select id="filter-dusun" onchange="filterBank()"
          class="rounded-full border border-outline-variant bg-surface/80 text-xs font-semibold text-on-surface py-2 pl-4 pr-9 focus:border-primary focus:bg-surface-container focus:ring-primary">
          <option value="">Semua Dusun</option>
          @foreach($dusuns as $dusun)
            <option value="{{ $dusun->nama_dusun }}">Dusun {{ $dusun->nama_dusun }}</option>
          @endforeach
        </select>
        <select id="filter-status-bank" onchange="filterBank()"
          class="rounded-full border border-outline-variant bg-surface/80 text-xs font-semibold text-on-surface py-2 pl-4 pr-9 focus:border-primary focus:bg-surface-container focus:ring-primary">
          <option value="">Semua Status</option>
          <option value="aktif">Aktif</option>
          <option value="nonaktif">Nonaktif</option>
        </select>
      </div>
    </div>

    <div class="overflow-x-auto no-scrollbar">
      <table class="w-full text-left border-collapse" id="bsu-table">
        <thead class="bg-surface/70 border-b border-outline-variant/60">
          <tr>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Kode</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Bank Sampah</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Dusun / RW</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Pengelola</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Username</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">No. Telepon</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Status</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant/60 text-xs">
          @forelse($banks as $bank)
            <tr class="hover:bg-surface-container-low/80 transition-colors"
              data-dusun="{{ $bank->pengelola->dusun->nama_dusun ?? '' }}"
              data-status="{{ strtolower($bank->status) }}">
              <td class="px-4 py-3.5 font-mono text-on-surface-variant whitespace-nowrap">{{ $bank->kode_bank }}</td>
              <td class="px-4 py-3.5 font-semibold text-on-surface">{{ $bank->nama_bank }}</td>
              <td class="px-4 py-3.5 text-on-surface whitespace-nowrap">
                {{ $bank->pengelola->dusun->nama_dusun ?? '-' }}
                {{ $bank->pengelola?->rw ? '/ RW ' . $bank->pengelola->rw : '' }}
              </td>
              <td class="px-4 py-3.5 text-on-surface">{{ $bank->pengelola->name ?? '-' }}</td>
              <td class="px-4 py-3.5 font-mono text-on-surface-variant">{{ $bank->pengelola->username ?? '-' }}</td>
              <td class="px-4 py-3.5 font-mono tabular-nums whitespace-nowrap">{{ $bank->phone ?? '-' }}</td>
              <td class="px-4 py-3.5 whitespace-nowrap">
                @if(strtolower($bank->status) === 'aktif')
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-success-container text-on-success-container font-semibold text-[11px]">
                    <span class="w-1.5 h-1.5 rounded-full bg-success"></span>
                    Aktif
                  </span>
                @else
                  <span class="inline-flex items-center gap-1.5 px-2.5 py-1 rounded-full bg-error-container text-on-error-container font-semibold text-[11px]">
                    <span class="w-1.5 h-1.5 rounded-full bg-error"></span>
                    Nonaktif
                  </span>
                @endif
              </td>
              <td class="px-4 py-3.5 text-right whitespace-nowrap">
                <div class="inline-flex items-center justify-end gap-1.5">
                  @if($bank->latitude && $bank->longitude)
                    <a href="https://www.google.com/maps?q={{ $bank->latitude }},{{ $bank->longitude }}"
                      target="_blank"
                      rel="noopener noreferrer"
                      title="Buka di Google Maps"
                      aria-label="Buka lokasi {{ $bank->nama_bank }} di Google Maps"
                      class="w-8 h-8 rounded-full ring-1 ring-outline-variant bg-surface-container inline-flex items-center justify-center text-on-surface-variant hover:text-success hover:bg-surface transition">
                      <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                    </a>
                  @endif

                  <button type="button"
                    onclick="openEditBankModal(this)"
                    data-url="{{ route('admin.manajemen.bank-sampah.update', $bank->id) }}"
                    data-nama="{{ $bank->nama_bank }}"
                    data-kode="{{ $bank->kode_bank }}"
                    data-dusun="{{ $bank->pengelola->dusun_id ?? '' }}"
                    data-rw="{{ $bank->pengelola->rw ?? '' }}"
                    data-alamat="{{ $bank->alamat }}"
                    data-lat="{{ $bank->latitude ?? '-7.5961000' }}"
                    data-lng="{{ $bank->longitude ?? '110.9508000' }}"
                    data-status="{{ strtolower($bank->status) }}"
                    data-pengelola="{{ $bank->pengelola->name ?? '' }}"
                    data-phone="{{ $bank->phone ?? '' }}"
                    title="Edit"
                    aria-label="Edit {{ $bank->nama_bank }}"
                    class="w-8 h-8 rounded-full ring-1 ring-outline-variant bg-surface-container inline-flex items-center justify-center text-on-surface-variant hover:text-primary hover:bg-surface transition">
                    <i data-lucide="pencil" class="w-3.5 h-3.5"></i>
                  </button>

                  <form action="{{ route('admin.manajemen.bank-sampah.toggle-status', $bank->id) }}" method="POST" class="inline form-bank-action">
                    @csrf
                    @method('PATCH')
                    @if(strtolower($bank->status) === 'aktif')
                      <button type="button"
                        data-action="nonaktifkan"
                        data-name="{{ $bank->nama_bank }}"
                        class="btn-confirm-bank inline-flex items-center px-3 py-1 rounded-full ring-1 ring-error/25 bg-error-container/60 text-on-error-container hover:bg-error-container font-semibold text-[11px] transition">
                        Nonaktifkan
                      </button>
                    @else
                      <button type="button"
                        data-action="aktifkan"
                        data-name="{{ $bank->nama_bank }}"
                        class="btn-confirm-bank inline-flex items-center px-3 py-1 rounded-full ring-1 ring-success/25 bg-success-container/60 text-on-success-container hover:bg-success-container font-semibold text-[11px] transition">
                        Aktifkan
                      </button>
                    @endif
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="8" class="px-6 py-12 text-center text-on-surface-variant text-sm">
                Belum ada unit bank sampah terdaftar.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <div class="px-6 py-4 border-t border-outline-variant/60 bg-surface/40 flex items-center justify-between">
      <span class="text-xs font-medium text-on-surface-variant">Menampilkan {{ $totalBank }} unit bank sampah</span>
    </div>
  </section>
@endsection

@push('modals')
  <!-- Modal Edit Bank Sampah -->
  <dialog id="modal-edit-bank" class="rounded-3xl card-edge text-on-surface p-0 w-[calc(100%-2rem)] max-w-2xl shadow-xl backdrop:bg-primary-deep/40">
    <header class="flex items-center justify-between px-6 py-5 border-b border-outline-variant/60">
      <h2 class="font-display font-bold text-xl text-on-surface">Edit Bank Sampah</h2>
      <button type="button" onclick="document.getElementById('modal-edit-bank').close()" aria-label="Tutup modal edit"
        class="w-9 h-9 rounded-full inline-flex items-center justify-center text-on-surface-variant hover:bg-surface">
        <i data-lucide="x" class="w-4 h-4"></i>
      </button>
    </header>
    <form id="form-edit-bank" method="POST" class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-4">
      @csrf
      @method('PUT')
      <div class="flex flex-col gap-1.5">
        <label for="edit-nama" class="text-xs font-semibold text-on-surface">Nama Bank Sampah</label>
        <input id="edit-nama" name="nama_bank" type="text" required
          class="rounded-2xl border border-outline-variant bg-surface/70 px-4 py-2.5 text-sm focus:border-primary focus:bg-surface-container focus:ring-primary">
      </div>
      <div class="flex flex-col gap-1.5">
        <label for="edit-kode" class="text-xs font-semibold text-on-surface">Kode Bank</label>
        <input id="edit-kode" name="kode_bank" type="text" required
          class="rounded-2xl border border-outline-variant bg-surface/70 px-4 py-2.5 text-sm font-mono focus:border-primary focus:bg-surface-container focus:ring-primary">
      </div>
      <div class="flex flex-col gap-1.5">
        <label for="edit-dusun" class="text-xs font-semibold text-on-surface">Dusun</label>
        <select id="edit-dusun" name="dusun_id" required
          class="rounded-2xl border border-outline-variant bg-surface/70 px-4 py-2.5 text-sm focus:border-primary focus:bg-surface-container focus:ring-primary">
          @foreach($dusuns as $dusun)
            <option value="{{ $dusun->id }}">{{ $dusun->nama_dusun }}</option>
          @endforeach
        </select>
      </div>
      <div class="flex flex-col gap-1.5">
        <label for="edit-rw" class="text-xs font-semibold text-on-surface">RW</label>
        <input id="edit-rw" name="rw" type="text"
          class="rounded-2xl border border-outline-variant bg-surface/70 px-4 py-2.5 text-sm focus:border-primary focus:bg-surface-container focus:ring-primary">
      </div>
      <div class="sm:col-span-2 flex flex-col gap-1.5">
        <label for="edit-alamat" class="text-xs font-semibold text-on-surface">Alamat Unit</label>
        <input id="edit-alamat" name="alamat" type="text" required
          class="rounded-2xl border border-outline-variant bg-surface/70 px-4 py-2.5 text-sm focus:border-primary focus:bg-surface-container focus:ring-primary">
      </div>
      <div class="flex flex-col gap-1.5">
        <label for="edit-lat" class="text-xs font-semibold text-on-surface">Latitude</label>
        <input id="edit-lat" name="latitude" type="text" readonly
          class="rounded-2xl border border-outline-variant bg-surface px-4 py-2.5 text-sm font-mono text-on-surface-variant">
      </div>
      <div class="flex flex-col gap-1.5">
        <label for="edit-lng" class="text-xs font-semibold text-on-surface">Longitude</label>
        <input id="edit-lng" name="longitude" type="text" readonly
          class="rounded-2xl border border-outline-variant bg-surface px-4 py-2.5 text-sm font-mono text-on-surface-variant">
      </div>

      <!-- Peta di Modal Edit -->
      <div class="sm:col-span-2 flex flex-col gap-2">
        <div class="flex items-center justify-between">
          <label class="text-xs font-semibold text-on-surface">Geser Pin untuk Ubah Lokasi</label>
          <button type="button" onclick="getCurrentLocation('edit')" class="text-xs font-semibold text-primary hover:underline">
            Gunakan Lokasi Saya
          </button>
        </div>
        <div id="map-edit" class="w-full h-56 rounded-2xl border border-outline-variant overflow-hidden z-0"></div>
      </div>

      <div class="flex flex-col gap-1.5">
        <label for="edit-pengelola" class="text-xs font-semibold text-on-surface">Nama Pengelola</label>
        <input id="edit-pengelola" name="nama_pengelola" type="text" required
          class="rounded-2xl border border-outline-variant bg-surface/70 px-4 py-2.5 text-sm focus:border-primary focus:bg-surface-container focus:ring-primary">
      </div>
      <div class="flex flex-col gap-1.5">
        <label for="edit-phone" class="text-xs font-semibold text-on-surface">No. Telepon</label>
        <input id="edit-phone" name="phone" type="text"
          class="rounded-2xl border border-outline-variant bg-surface/70 px-4 py-2.5 text-sm focus:border-primary focus:bg-surface-container focus:ring-primary">
      </div>
      <div class="sm:col-span-2 flex flex-col gap-1.5">
        <label for="edit-status" class="text-xs font-semibold text-on-surface">Status</label>
        <select id="edit-status" name="status"
          class="rounded-2xl border border-outline-variant bg-surface/70 px-4 py-2.5 text-sm focus:border-primary focus:bg-surface-container focus:ring-primary">
          <option value="aktif">Aktif</option>
          <option value="nonaktif">Nonaktif</option>
        </select>
      </div>
      <div class="sm:col-span-2 pt-4 border-t border-outline-variant/60 flex justify-end gap-3">
        <button type="button" onclick="document.getElementById('modal-edit-bank').close()"
          class="px-5 py-2.5 rounded-full ring-1 ring-outline-variant bg-surface-container font-semibold text-xs hover:bg-surface transition">
          Batal
        </button>
        <button type="button" id="btn-trigger-confirm-edit"
          class="px-5 py-2.5 rounded-full bg-primary text-on-primary hover:bg-primary-hover font-semibold text-xs transition">
          Simpan Perubahan
        </button>
      </div>
    </form>
  </dialog>

  <!-- Modal Konfirmasi Aksi Bank Sampah (Edit & Ubah Status) -->
  <dialog id="modal-confirm-bank" role="alertdialog" aria-labelledby="modal-confirm-bank-title"
    class="rounded-3xl card-edge text-on-surface p-0 w-[calc(100%-2rem)] max-w-md shadow-xl backdrop:bg-primary-deep/40">
    <header class="px-6 py-5 border-b border-outline-variant/60">
      <h2 id="modal-confirm-bank-title" class="font-display font-bold text-xl text-on-surface">Konfirmasi Perubahan</h2>
    </header>
    <div class="p-6">
      <p class="text-sm text-on-surface-variant leading-relaxed" id="confirm-bank-message">
        Apakah Anda yakin ingin melanjutkan tindakan ini?
      </p>
    </div>
    <footer class="flex items-center justify-end gap-3 px-6 py-4 border-t border-outline-variant/60 bg-surface">
      <button type="button" id="btn-cancel-bank-confirm"
        class="px-5 py-2.5 rounded-full ring-1 ring-outline-variant bg-surface-container text-on-surface font-semibold text-xs hover:bg-surface-container-low transition">
        Batal
      </button>
      <button type="button" id="btn-yes-bank-confirm"
        class="px-5 py-2.5 rounded-full bg-primary text-on-primary font-semibold text-xs transition">
        Ya, Lanjutkan
      </button>
    </footer>
  </dialog>
@endpush

@push('js')
  <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
  <script>
    let mapAdd, markerAdd;
    let mapEdit, markerEdit;

    function createGoogleLayer() {
      return L.tileLayer('https://{s}.google.com/vt/lyrs=m&x={x}&y={y}&z={z}', {
        maxZoom: 20,
        subdomains: ['mt0', 'mt1', 'mt2', 'mt3'],
        attribution: '&copy; Google Maps'
      });
    }

    document.addEventListener('DOMContentLoaded', () => {
      if (window.lucide) lucide.createIcons();

      const defaultLat = parseFloat(document.getElementById('bsu-lat').value) || -7.5961;
      const defaultLng = parseFloat(document.getElementById('bsu-lng').value) || 110.9508;

      mapAdd = L.map('map-add').setView([defaultLat, defaultLng], 15);
      createGoogleLayer().addTo(mapAdd);

      markerAdd = L.marker([defaultLat, defaultLng], { draggable: true }).addTo(mapAdd);

      mapAdd.on('click', (e) => setCoords('add', e.latlng.lat, e.latlng.lng, true));
      markerAdd.on('dragend', () => {
        const pos = markerAdd.getLatLng();
        setCoords('add', pos.lat, pos.lng, true);
      });

      const modalConfirmBank = document.getElementById('modal-confirm-bank');
      const confirmBankTitle = document.getElementById('modal-confirm-bank-title');
      const confirmBankMsg   = document.getElementById('confirm-bank-message');
      const btnYesConfirm    = document.getElementById('btn-yes-bank-confirm');
      const btnCancelConfirm = document.getElementById('btn-cancel-bank-confirm');

      let pendingBankForm = null;

      document.getElementById('btn-trigger-confirm-edit')?.addEventListener('click', () => {
        const formEdit = document.getElementById('form-edit-bank');
        if (!formEdit.reportValidity()) return;

        const namaBank = document.getElementById('edit-nama').value || 'ini';
        pendingBankForm = formEdit;

        confirmBankTitle.textContent = 'Konfirmasi Edit Bank Sampah';
        confirmBankMsg.innerHTML = `Apakah Anda yakin ingin menyimpan perubahan data <strong>${namaBank}</strong>?`;
        btnYesConfirm.className = 'px-5 py-2.5 rounded-full bg-primary text-on-primary hover:bg-primary-hover font-semibold text-xs transition';

        modalConfirmBank.showModal();
      });

      document.querySelectorAll('.btn-confirm-bank').forEach(btn => {
        btn.addEventListener('click', function () {
          pendingBankForm = this.closest('.form-bank-action');
          const action = this.dataset.action;
          const name   = this.dataset.name;

          confirmBankTitle.textContent = 'Konfirmasi Ubah Status';
          confirmBankMsg.innerHTML = `Apakah Anda yakin ingin <strong>${action}</strong> bank sampah <strong>${name}</strong>?`;

          if (action === 'nonaktifkan') {
            btnYesConfirm.className = 'px-5 py-2.5 rounded-full bg-error text-on-primary font-semibold text-xs transition';
          } else {
            btnYesConfirm.className = 'px-5 py-2.5 rounded-full bg-success text-on-primary font-semibold text-xs transition';
          }

          modalConfirmBank.showModal();
        });
      });

      btnYesConfirm.addEventListener('click', () => {
        if (pendingBankForm) pendingBankForm.submit();
      });

      btnCancelConfirm.addEventListener('click', () => {
        modalConfirmBank.close();
        pendingBankForm = null;
      });

      modalConfirmBank.addEventListener('click', e => {
        if (e.target === modalConfirmBank) {
          modalConfirmBank.close();
          pendingBankForm = null;
        }
      });
    });

    function setCoords(mode, lat, lng, reverseGeocode = false) {
      const fixedLat = parseFloat(lat).toFixed(7);
      const fixedLng = parseFloat(lng).toFixed(7);

      if (mode === 'add') {
        markerAdd.setLatLng([fixedLat, fixedLng]);
        mapAdd.panTo([fixedLat, fixedLng]);
        document.getElementById('bsu-lat').value = fixedLat;
        document.getElementById('bsu-lng').value = fixedLng;
      } else if (markerEdit && mapEdit) {
        markerEdit.setLatLng([fixedLat, fixedLng]);
        mapEdit.panTo([fixedLat, fixedLng]);
        document.getElementById('edit-lat').value = fixedLat;
        document.getElementById('edit-lng').value = fixedLng;
      }

      if (reverseGeocode) {
        fetch(`https://nominatim.openstreetmap.org/reverse?format=json&lat=${fixedLat}&lon=${fixedLng}`)
          .then(res => res.json())
          .then(data => {
            if (data && data.display_name) {
              const targetInput = mode === 'add' ? 'bsu-alamat' : 'edit-alamat';
              document.getElementById(targetInput).value = data.display_name;
            }
          })
          .catch(() => {});
      }
    }

    function searchMapLocation(mode) {
      const query = document.getElementById('map-search-' + mode).value.trim();
      if (!query) return;

      fetch(`https://nominatim.openstreetmap.org/search?format=json&q=${encodeURIComponent(query)}`)
        .then(res => res.json())
        .then(results => {
          if (results && results.length > 0) {
            const place = results[0];
            if (mode === 'add' && mapAdd) {
              mapAdd.setView([place.lat, place.lon], 17);
              document.getElementById('bsu-alamat').value = place.display_name;
            } else if (mode === 'edit' && mapEdit) {
              mapEdit.setView([place.lat, place.lon], 17);
              document.getElementById('edit-alamat').value = place.display_name;
            }
            setCoords(mode, place.lat, place.lon, false);
          } else {
            alert('Lokasi tidak ditemukan. Coba kata kunci yang lebih spesifik.');
          }
        })
        .catch(() => alert('Gagal mencari lokasi.'));
    }

    function getCurrentLocation(mode) {
      if (!navigator.geolocation) {
        alert('Browser tidak mendukung deteksi lokasi GPS.');
        return;
      }
      navigator.geolocation.getCurrentPosition(
        (pos) => {
          const lat = pos.coords.latitude;
          const lng = pos.coords.longitude;
          if (mode === 'add' && mapAdd) mapAdd.setView([lat, lng], 17);
          else if (mode === 'edit' && mapEdit) mapEdit.setView([lat, lng], 17);
          setCoords(mode, lat, lng, true);
        },
        () => alert('Gagal mengambil lokasi. Pastikan izin GPS browser diaktifkan.')
      );
    }

    function openEditBankModal(btn) {
      const d = btn.dataset;
      document.getElementById('form-edit-bank').action = d.url;
      document.getElementById('edit-nama').value = d.nama;
      document.getElementById('edit-kode').value = d.kode;
      document.getElementById('edit-dusun').value = d.dusun;
      document.getElementById('edit-rw').value = d.rw;
      document.getElementById('edit-alamat').value = d.alamat;
      document.getElementById('edit-lat').value = d.lat;
      document.getElementById('edit-lng').value = d.lng;
      document.getElementById('edit-pengelola').value = d.pengelola;
      document.getElementById('edit-phone').value = d.phone;
      document.getElementById('edit-status').value = d.status;

      document.getElementById('modal-edit-bank').showModal();

      const lat = parseFloat(d.lat) || -7.5961;
      const lng = parseFloat(d.lng) || 110.9508;

      setTimeout(() => {
        if (!mapEdit) {
          mapEdit = L.map('map-edit').setView([lat, lng], 16);
          createGoogleLayer().addTo(mapEdit);
          markerEdit = L.marker([lat, lng], { draggable: true }).addTo(mapEdit);

          mapEdit.on('click', (e) => setCoords('edit', e.latlng.lat, e.latlng.lng, true));
          markerEdit.on('dragend', () => {
            const pos = markerEdit.getLatLng();
            setCoords('edit', pos.lat, pos.lng, true);
          });
        } else {
          mapEdit.invalidateSize();
          mapEdit.setView([lat, lng], 16);
          markerEdit.setLatLng([lat, lng]);
        }
      }, 150);
    }

    function filterBank() {
      const q = document.getElementById('search-bsu').value.toLowerCase();
      const dusun = document.getElementById('filter-dusun').value.toLowerCase();
      const status = document.getElementById('filter-status-bank').value.toLowerCase();

      document.querySelectorAll('#bsu-table tbody tr[data-status]').forEach(row => {
        const text = row.innerText.toLowerCase();
        const rowDusun = (row.dataset.dusun || '').toLowerCase();
        const rowStatus = row.dataset.status;

        const matchQ = !q || text.includes(q);
        const matchD = !dusun || rowDusun === dusun;
        const matchS = !status || rowStatus === status;

        row.style.display = (matchQ && matchD && matchS) ? '' : 'none';
      });
    }
  </script>
@endpush