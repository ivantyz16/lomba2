@extends('layouts.petugas')

@section('title', 'Daftar Tugas Penjemputan - DESA-SIRKULAR')
@section('page-title', 'Daftar Tugas Penjemputan')
@section('page-description', 'Daftar jadwal penjemputan sampah warga yang ditugaskan kepada Anda.')

@section('content')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    @if ($errors->any())
        <div role="alert" class="rounded-2xl border border-error/40 bg-error-container p-lg text-body-sm text-on-error-container">
            <ul class="list-disc pl-lg space-y-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- 1. KPI RINGKASAN PENJEMPUTAN --}}
    <section aria-label="Ringkasan tugas penjemputan" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-lg items-stretch">
        <article class="rounded-2xl bg-surface-container border border-outline-variant p-xl flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between gap-md">
                <div>
                    <span class="font-title text-label-md text-on-surface-variant">Total Tugas</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">{{ $totalTugas }}</h2>
                </div>
                <div class="w-11 h-11 rounded-xl bg-primary-container border border-outline-variant text-primary flex items-center justify-center shrink-0">
                    <i data-lucide="clipboard-list" aria-hidden="true" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Seluruh penjemputan yang ditugaskan</p>
        </article>

        <article class="rounded-2xl bg-surface-container border border-outline-variant p-xl flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between gap-md">
                <div>
                    <span class="font-title text-label-md text-on-surface-variant">Dijadwalkan</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">{{ $dijadwalkan }}</h2>
                </div>
                <div class="w-11 h-11 rounded-xl bg-warning-container border border-warning/30 text-on-warning-container flex items-center justify-center shrink-0">
                    <i data-lucide="clock" aria-hidden="true" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Siap berangkat menuju lokasi warga</p>
        </article>

        <article class="rounded-2xl bg-surface-container border border-outline-variant p-xl flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between gap-md">
                <div>
                    <span class="font-title text-label-md text-on-surface-variant">Dalam Perjalanan</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">{{ $dalamPerjalanan }}</h2>
                </div>
                <div class="w-11 h-11 rounded-xl bg-accent-container border border-outline-variant text-on-accent-container flex items-center justify-center shrink-0">
                    <i data-lucide="truck" aria-hidden="true" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Sedang dalam perjalanan penjemputan</p>
        </article>

        <article class="rounded-2xl bg-surface-container border border-outline-variant p-xl flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between gap-md">
                <div>
                    <span class="font-title text-label-md text-on-surface-variant">Selesai</span>
                    <h2 class="font-headline text-display-md text-primary tabular-nums mt-xs">{{ $selesai }}</h2>
                </div>
                <div class="w-11 h-11 rounded-xl bg-success-container border border-success/30 text-success flex items-center justify-center shrink-0">
                    <i data-lucide="check-circle-2" aria-hidden="true" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-primary">Tugas selesai dikonfirmasi di Bank Sampah</p>
        </article>
    </section>

    {{-- 2. PENGAJUAN PENJEMPUTAN TERSEDIA --}}
    <section aria-labelledby="heading-pengajuan-tersedia"
        class="rounded-2xl bg-surface-container border border-outline-variant overflow-hidden">
        <header class="px-xl sm:px-2xl py-lg border-b border-outline-variant flex flex-wrap items-center justify-between gap-md">
            <div>
                <h2 id="heading-pengajuan-tersedia" class="font-headline text-headline-md text-on-surface">
                    Pengajuan Penjemputan Tersedia
                </h2>
                <p class="font-body text-body-sm text-on-surface-variant">
                    Daftar ini memuat pengajuan baru dari unit Bank Sampah Anda.
                </p>
            </div>
            <span class="px-sm py-0.5 rounded-md bg-primary-container border border-outline-variant text-primary font-title text-label-sm tabular-nums">
                {{ $pengajuanTersedia->count() }} Pengajuan
            </span>
        </header>

        @if (! $canTakeTasks)
            <div role="status" class="mx-xl sm:mx-2xl mt-lg p-md rounded-xl border border-warning/40 bg-warning-container text-on-warning-container font-body text-body-sm flex items-center gap-sm">
                <i data-lucide="alert-circle" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                <span>Status Petugas Anda belum tersedia. Selesaikan tugas aktif atau hubungi Admin jika akun tidak aktif.</span>
            </div>
        @endif

        {{-- Tabel Desktop (Tanpa Scrollbar Horizontal) --}}
        <div class="hidden md:block">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant bg-surface text-on-surface-variant font-title text-label-sm uppercase tracking-wider">
                        <th scope="col" class="py-md px-xl w-36">Kode</th>
                        <th scope="col" class="py-md px-lg">Masyarakat &amp; Alamat</th>
                        <th scope="col" class="py-md px-lg w-48">Jadwal</th>
                        <th scope="col" class="py-md px-xl w-44 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant font-body text-body-sm">
                    @forelse ($pengajuanTersedia as $pengajuan)
                        <tr class="hover:bg-surface/70 transition-colors">
                            <td class="py-md px-xl font-mono text-mono-sm font-semibold text-primary">
                                {{ $pengajuan->kode_penjemputan }}
                            </td>
                            <td class="py-md px-lg">
                                <span class="block font-title text-on-surface">{{ $pengajuan->masyarakat->name ?? '-' }}</span>
                                <span class="block text-body-sm text-on-surface-variant line-clamp-2 break-words">{{ $pengajuan->alamat_penjemputan }}</span>
                            </td>
                            <td class="py-md px-lg text-on-surface tabular-nums">
                                {{ $pengajuan->jadwal_penjemputan->translatedFormat('d M Y, H:i') }} WIB
                            </td>
                            <td class="py-md px-xl text-right">
                                @if ($canTakeTasks)
                                    <form action="{{ route('petugas.daftar-tugas.ambil', $pengajuan->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                            class="min-h-[44px] inline-flex items-center justify-center gap-xs px-md py-sm rounded-lg border border-primary bg-primary text-on-primary hover:bg-primary-hover active:scale-[0.99] font-title text-label-sm transition-all cursor-pointer">
                                            <i data-lucide="hand" aria-hidden="true" class="w-4 h-4"></i>
                                            <span>Ambil Tugas</span>
                                        </button>
                                    </form>
                                @else
                                    <span class="px-sm py-1 rounded-md bg-surface border border-outline-variant font-title text-label-sm text-on-surface-variant">
                                        Tidak Tersedia
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="py-2xl px-xl text-center text-on-surface-variant">
                                Tidak ada pengajuan baru dari Bank Sampah Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Kartu Mobile --}}
        <ul class="md:hidden divide-y divide-outline-variant">
            @forelse ($pengajuanTersedia as $pengajuan)
                <li class="p-lg flex flex-col gap-sm">
                    <div class="flex items-center justify-between gap-sm">
                        <span class="font-mono text-mono-sm font-semibold text-primary">{{ $pengajuan->kode_penjemputan }}</span>
                        <span class="font-body text-label-sm text-on-surface-variant tabular-nums">
                            {{ $pengajuan->jadwal_penjemputan->translatedFormat('d M Y, H:i') }} WIB
                        </span>
                    </div>
                    <p class="font-title text-title-sm text-on-surface">{{ $pengajuan->masyarakat->name ?? '-' }}</p>
                    <p class="font-body text-body-sm text-on-surface-variant break-words">{{ $pengajuan->alamat_penjemputan }}</p>
                    @if ($canTakeTasks)
                        <form action="{{ route('petugas.daftar-tugas.ambil', $pengajuan->id) }}" method="POST" class="pt-xs">
                            @csrf
                            <button type="submit"
                                class="w-full min-h-[44px] inline-flex items-center justify-center gap-xs px-md py-sm rounded-lg border border-primary bg-primary text-on-primary hover:bg-primary-hover font-title text-label-md cursor-pointer">
                                <i data-lucide="hand" aria-hidden="true" class="w-4 h-4"></i>
                                <span>Ambil Tugas</span>
                            </button>
                        </form>
                    @endif
                </li>
            @empty
                <li class="p-xl text-center font-body text-body-sm text-on-surface-variant">
                    Tidak ada pengajuan baru dari Bank Sampah Anda.
                </li>
            @endforelse
        </ul>
    </section>

    {{-- 3. DAFTAR TUGAS PENJEMPUTAN SAYA --}}
    <section aria-labelledby="heading-daftar-tugas"
        class="rounded-2xl bg-surface-container border border-outline-variant overflow-hidden">
        <header class="px-xl sm:px-2xl py-lg border-b border-outline-variant flex flex-col gap-lg">
            <div>
                <h2 id="heading-daftar-tugas" class="font-headline text-headline-md text-on-surface">
                    Tugas Penjemputan Saya
                </h2>
                <p class="font-body text-body-sm text-on-surface-variant">
                    Kelola status keberangkatan, bukti kedatangan, dan rincian lokasi penjemputan warga.
                </p>
            </div>

            <div class="flex flex-col lg:flex-row lg:items-center justify-between gap-md">
                <div class="flex flex-wrap items-center gap-xs">
                    <button type="button" onclick="filterTugas('all', this)"
                        class="tgs-btn min-h-[40px] px-md py-xs rounded-lg border border-primary bg-primary text-on-primary font-title text-label-sm transition-colors cursor-pointer">
                        Semua
                    </button>
                    <button type="button" onclick="filterTugas('dijadwalkan', this)"
                        class="tgs-btn min-h-[40px] px-md py-xs rounded-lg border border-outline-variant bg-surface text-on-surface hover:border-primary font-title text-label-sm transition-colors cursor-pointer">
                        Dijadwalkan
                    </button>
                    <button type="button" onclick="filterTugas('dalam_perjalanan', this)"
                        class="tgs-btn min-h-[40px] px-md py-xs rounded-lg border border-outline-variant bg-surface text-on-surface hover:border-primary font-title text-label-sm transition-colors cursor-pointer">
                        Dalam Perjalanan
                    </button>
                    <button type="button" onclick="filterTugas('selesai', this)"
                        class="tgs-btn min-h-[40px] px-md py-xs rounded-lg border border-outline-variant bg-surface text-on-surface hover:border-primary font-title text-label-sm transition-colors cursor-pointer">
                        Selesai
                    </button>
                </div>

                <div class="relative w-full lg:max-w-xs">
                    <label for="search-tugas" class="sr-only">Cari kode tugas atau nama warga</label>
                    <i data-lucide="search" aria-hidden="true" class="w-4 h-4 text-on-surface-variant absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="search" id="search-tugas" oninput="searchTugas()"
                        placeholder="Cari kode tugas atau nama warga..."
                        class="w-full min-h-[44px] pl-10 pr-md py-sm rounded-lg border border-outline-variant bg-surface font-body text-body-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:border-primary">
                </div>
            </div>
        </header>

        {{-- Tabel Desktop (Tanpa Scrollbar Horizontal) --}}
        <div class="hidden lg:block">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant bg-surface text-on-surface-variant font-title text-label-sm uppercase tracking-wider">
                        <th scope="col" class="py-md px-xl w-32">Kode</th>
                        <th scope="col" class="py-md px-md w-44">Masyarakat</th>
                        <th scope="col" class="py-md px-md">Alamat &amp; Jenis Sampah</th>
                        <th scope="col" class="py-md px-md w-36">Jadwal</th>
                        <th scope="col" class="py-md px-md w-36">Status</th>
                        <th scope="col" class="py-md px-xl text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody id="tugas-tbody" class="divide-y divide-outline-variant font-body text-body-sm">
                    @forelse ($tugasList as $tugas)
                        @php
                            $statusKey = strtolower($tugas->status);
                            $rincianList = $tugas->details->map(fn($d) => [
                                'nama'   => $d->kategoriSampah->nama_kategori ?? '-',
                                'berat'  => rtrim(rtrim(number_format($d->perkiraan_berat, 2, '.', ''), '0'), '.'),
                                'satuan' => $d->kategoriSampah->satuan ?? 'kg',
                            ])->values();
                            $fotoUrl = $tugas->foto_bukti ? asset('storage/' . $tugas->foto_bukti) : '';
                        @endphp
                        <tr data-status="{{ $statusKey }}" class="tugas-item hover:bg-surface/70 transition-colors">
                            <td class="py-md px-xl font-mono text-mono-sm font-semibold text-primary align-top">
                                {{ $tugas->kode_penjemputan }}
                            </td>
                            <td class="py-md px-md align-top">
                                <span class="block font-title text-on-surface">{{ $tugas->masyarakat->name ?? '-' }}</span>
                                <span class="block font-mono text-mono-sm text-on-surface-variant tabular-nums">
                                    {{ $tugas->masyarakat->phone ?? '-' }}
                                </span>
                            </td>
                            <td class="py-md px-md align-top">
                                <p class="text-on-surface line-clamp-2 break-words">{{ $tugas->alamat_penjemputan }}</p>
                                <div class="flex flex-wrap gap-xs mt-xs">
                                    @forelse ($tugas->details as $det)
                                        <span class="inline-flex items-center gap-xs px-sm py-0.5 rounded-md bg-surface border border-outline-variant text-label-sm tabular-nums">
                                            <span>{{ $det->kategoriSampah->nama_kategori ?? '-' }}</span>
                                            <strong class="font-mono text-primary">
                                                ~{{ rtrim(rtrim(number_format($det->perkiraan_berat, 2, '.', ''), '0'), '.') }} {{ $det->kategoriSampah->satuan ?? 'kg' }}
                                            </strong>
                                        </span>
                                    @empty
                                        <span class="text-label-sm text-on-surface-variant">-</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="py-md px-md align-top">
                                <span class="block tabular-nums font-medium text-on-surface">
                                    {{ $tugas->jadwal_penjemputan->translatedFormat('d M Y') }}
                                </span>
                                <span class="block tabular-nums font-mono text-mono-sm text-on-surface-variant">
                                    {{ $tugas->jadwal_penjemputan->format('H:i') }} WIB
                                </span>
                            </td>
                            <td class="py-md px-md align-top">
                                @if ($statusKey === 'dijadwalkan')
                                    <span class="inline-block px-sm py-0.5 rounded-md bg-warning-container text-on-warning-container font-title text-label-sm">
                                        Dijadwalkan
                                    </span>
                                @elseif ($statusKey === 'dalam_perjalanan')
                                    <span class="inline-block px-sm py-0.5 rounded-md bg-accent-container text-on-accent-container font-title text-label-sm">
                                        Dalam Perjalanan
                                    </span>
                                @else
                                    <span class="inline-block px-sm py-0.5 rounded-md bg-primary-container text-primary font-title text-label-sm">
                                        Selesai
                                    </span>
                                @endif
                            </td>
                            <td class="py-md px-xl text-right align-top">
                                <div class="flex flex-wrap items-center justify-end gap-xs">
                                    @if ($statusKey === 'dijadwalkan')
                                        <form action="{{ route('petugas.berlangsung.update-status', $tugas->id) }}" method="POST" class="inline">
                                            @csrf
                                            @method('PATCH')
                                            <input type="hidden" name="status" value="dalam_perjalanan">
                                            <button type="submit"
                                                class="min-h-[38px] inline-flex items-center gap-xs px-md py-xs rounded-lg border border-primary/40 bg-primary-container text-primary hover:bg-primary hover:text-on-primary font-title text-label-sm transition-colors cursor-pointer">
                                                <i data-lucide="navigation" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                                <span>Berangkat</span>
                                            </button>
                                        </form>
                                    @elseif ($statusKey === 'dalam_perjalanan')
                                        <button type="button"
                                            onclick="openBuktiTibaModal('{{ route('petugas.berlangsung.update-status', $tugas->id) }}', '{{ $tugas->kode_penjemputan }}')"
                                            class="min-h-[38px] inline-flex items-center gap-xs px-md py-xs rounded-lg bg-success text-on-success hover:opacity-90 font-title text-label-sm transition-opacity cursor-pointer">
                                            <i data-lucide="camera" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                            <span>{{ $tugas->foto_bukti ? 'Ubah Foto' : 'Foto Tiba' }}</span>
                                        </button>

                                        @if ($tugas->foto_bukti)
                                            <form action="{{ route('petugas.berlangsung.update-status', $tugas->id) }}" method="POST" class="inline">
                                                @csrf
                                                @method('PATCH')
                                                <input type="hidden" name="status" value="selesai">
                                                <button type="submit"
                                                    class="min-h-[38px] inline-flex items-center gap-xs px-md py-xs rounded-lg bg-success-container text-on-success-container hover:opacity-90 font-title text-label-sm cursor-pointer">
                                                    <i data-lucide="check" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                                    <span>Selesai</span>
                                                </button>
                                            </form>
                                        @endif
                                    @endif

                                    <button type="button"
                                        onclick="openDetailTugasModal(this)"
                                        data-kode="{{ $tugas->kode_penjemputan }}"
                                        data-warga="{{ $tugas->masyarakat->name ?? '-' }}"
                                        data-telepon="{{ $tugas->masyarakat->phone ?? '-' }}"
                                        data-bank="{{ $tugas->bankSampah->nama_bank ?? '-' }}"
                                        data-alamat="{{ $tugas->alamat_penjemputan }}"
                                        data-jadwal="{{ $tugas->jadwal_penjemputan->translatedFormat('l, d M Y • H:i') }} WIB"
                                        data-status="{{ ucfirst(str_replace('_', ' ', $statusKey)) }}"
                                        data-catatan="{{ $tugas->catatan ?: '-' }}"
                                        data-lat="{{ $tugas->latitude ?? '' }}"
                                        data-lng="{{ $tugas->longitude ?? '' }}"
                                        data-diambil="{{ $tugas->waktu_diambil ? $tugas->waktu_diambil->translatedFormat('d M Y, H:i') . ' WIB' : '-' }}"
                                        data-foto="{{ $fotoUrl }}"
                                        data-update-url="{{ route('petugas.berlangsung.update-status', $tugas->id) }}"
                                        data-status-raw="{{ $statusKey }}"
                                        data-items='@json($rincianList)'
                                        class="min-h-[38px] inline-flex items-center justify-center px-md py-xs rounded-lg border border-primary bg-primary text-on-primary hover:bg-primary-hover font-title text-label-sm transition-colors cursor-pointer">
                                        Detail
                                    </button>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-2xl px-xl text-center text-on-surface-variant font-body text-body-md">
                                Belum ada tugas penjemputan yang ditugaskan kepada Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Daftar Kartu Mobile & Tablet --}}
        <ul id="tugas-mobile-list" class="lg:hidden divide-y divide-outline-variant">
            @forelse ($tugasList as $tugas)
                @php
                    $statusKey = strtolower($tugas->status);
                    $rincianList = $tugas->details->map(fn($d) => [
                        'nama'   => $d->kategoriSampah->nama_kategori ?? '-',
                        'berat'  => rtrim(rtrim(number_format($d->perkiraan_berat, 2, '.', ''), '0'), '.'),
                        'satuan' => $d->kategoriSampah->satuan ?? 'kg',
                    ])->values();
                    $fotoUrl = $tugas->foto_bukti ? asset('storage/' . $tugas->foto_bukti) : '';
                @endphp
                <li data-status="{{ $statusKey }}" class="tugas-item p-lg flex flex-col gap-sm">
                    <div class="flex items-center justify-between gap-sm">
                        <span class="font-mono text-mono-sm font-semibold text-primary">{{ $tugas->kode_penjemputan }}</span>
                        @if ($statusKey === 'dijadwalkan')
                            <span class="px-sm py-0.5 rounded-md bg-warning-container text-on-warning-container font-title text-label-sm">
                                Dijadwalkan
                            </span>
                        @elseif ($statusKey === 'dalam_perjalanan')
                            <span class="px-sm py-0.5 rounded-md bg-accent-container text-on-accent-container font-title text-label-sm">
                                Dalam Perjalanan
                            </span>
                        @else
                            <span class="px-sm py-0.5 rounded-md bg-primary-container text-primary font-title text-label-sm">
                                Selesai
                            </span>
                        @endif
                    </div>

                    <div>
                        <p class="font-title text-title-sm text-on-surface">{{ $tugas->masyarakat->name ?? '-' }}</p>
                        <p class="font-mono text-mono-sm text-on-surface-variant tabular-nums">{{ $tugas->masyarakat->phone ?? '-' }}</p>
                    </div>

                    <p class="font-body text-body-sm text-on-surface-variant break-words">{{ $tugas->alamat_penjemputan }}</p>

                    <div class="flex flex-wrap gap-xs">
                        @forelse ($tugas->details as $det)
                            <span class="inline-flex items-center gap-xs px-sm py-0.5 rounded-md bg-surface border border-outline-variant text-label-sm tabular-nums">
                                <span>{{ $det->kategoriSampah->nama_kategori ?? '-' }}</span>
                                <strong class="font-mono text-primary">
                                    ~{{ rtrim(rtrim(number_format($det->perkiraan_berat, 2, '.', ''), '0'), '.') }} {{ $det->kategoriSampah->satuan ?? 'kg' }}
                                </strong>
                            </span>
                        @empty
                            <span class="text-label-sm text-on-surface-variant">-</span>
                        @endforelse
                    </div>

                    <p class="font-body text-label-sm text-on-surface-variant tabular-nums">
                        Jadwal: {{ $tugas->jadwal_penjemputan->translatedFormat('d M Y, H:i') }} WIB
                    </p>

                    <div class="pt-xs flex flex-wrap items-center gap-xs">
                        @if ($statusKey === 'dijadwalkan')
                            <form action="{{ route('petugas.berlangsung.update-status', $tugas->id) }}" method="POST" class="flex-1">
                                @csrf
                                @method('PATCH')
                                <input type="hidden" name="status" value="dalam_perjalanan">
                                <button type="submit"
                                    class="w-full min-h-[44px] inline-flex items-center justify-center gap-xs px-md py-sm rounded-lg border border-primary/40 bg-primary-container text-primary font-title text-label-sm cursor-pointer">
                                    <i data-lucide="navigation" aria-hidden="true" class="w-4 h-4"></i>
                                    <span>Berangkat</span>
                                </button>
                            </form>
                        @elseif ($statusKey === 'dalam_perjalanan')
                            <button type="button"
                                onclick="openBuktiTibaModal('{{ route('petugas.berlangsung.update-status', $tugas->id) }}', '{{ $tugas->kode_penjemputan }}')"
                                class="flex-1 min-h-[44px] inline-flex items-center justify-center gap-xs px-md py-sm rounded-lg bg-success text-on-success font-title text-label-sm cursor-pointer">
                                <i data-lucide="camera" aria-hidden="true" class="w-4 h-4"></i>
                                <span>{{ $tugas->foto_bukti ? 'Ubah Foto' : 'Foto Tiba' }}</span>
                            </button>

                            @if ($tugas->foto_bukti)
                                <form action="{{ route('petugas.berlangsung.update-status', $tugas->id) }}" method="POST" class="flex-1">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="selesai">
                                    <button type="submit"
                                        class="w-full min-h-[44px] inline-flex items-center justify-center gap-xs px-md py-sm rounded-lg bg-success-container text-on-success-container font-title text-label-sm cursor-pointer">
                                        <i data-lucide="check" aria-hidden="true" class="w-4 h-4"></i>
                                        <span>Selesai</span>
                                    </button>
                                </form>
                            @endif
                        @endif

                        <button type="button"
                            onclick="openDetailTugasModal(this)"
                            data-kode="{{ $tugas->kode_penjemputan }}"
                            data-warga="{{ $tugas->masyarakat->name ?? '-' }}"
                            data-telepon="{{ $tugas->masyarakat->phone ?? '-' }}"
                            data-bank="{{ $tugas->bankSampah->nama_bank ?? '-' }}"
                            data-alamat="{{ $tugas->alamat_penjemputan }}"
                            data-jadwal="{{ $tugas->jadwal_penjemputan->translatedFormat('l, d M Y • H:i') }} WIB"
                            data-status="{{ ucfirst(str_replace('_', ' ', $statusKey)) }}"
                            data-catatan="{{ $tugas->catatan ?: '-' }}"
                            data-lat="{{ $tugas->latitude ?? '' }}"
                            data-lng="{{ $tugas->longitude ?? '' }}"
                            data-diambil="{{ $tugas->waktu_diambil ? $tugas->waktu_diambil->translatedFormat('d M Y, H:i') . ' WIB' : '-' }}"
                            data-foto="{{ $fotoUrl }}"
                            data-update-url="{{ route('petugas.berlangsung.update-status', $tugas->id) }}"
                            data-status-raw="{{ $statusKey }}"
                            data-items='@json($rincianList)'
                            class="min-h-[44px] inline-flex items-center justify-center px-lg py-sm rounded-lg border border-primary bg-primary text-on-primary font-title text-label-sm cursor-pointer">
                            Detail
                        </button>
                    </div>
                </li>
            @empty
                <li class="p-xl text-center font-body text-body-sm text-on-surface-variant">
                    Belum ada tugas penjemputan yang ditugaskan kepada Anda.
                </li>
            @endforelse
        </ul>

        <footer class="px-xl sm:px-2xl py-md border-t border-outline-variant bg-surface flex items-center justify-between">
            <span class="font-body text-body-sm text-on-surface-variant">Menampilkan {{ $totalTugas }} tugas penjemputan</span>
        </footer>
    </section>

    {{-- MODAL BUKTI KEDATANGAN DI BANK SAMPAH --}}
    <dialog id="modal-bukti-tiba" aria-labelledby="modal-bukti-tiba-title"
        class="rounded-2xl border border-outline-variant bg-surface-container text-on-surface p-0 w-[95vw] max-w-md overflow-hidden backdrop:bg-on-surface/40">
        <header class="flex items-center justify-between px-xl py-lg border-b border-outline-variant">
            <div class="flex items-center gap-sm">
                <span id="bukti-tiba-kode" class="px-sm py-0.5 rounded-md bg-primary-container font-mono text-mono-sm font-semibold text-primary">-</span>
                <h2 id="modal-bukti-tiba-title" class="font-headline text-title-lg text-on-surface">Simpan Foto Kedatangan</h2>
            </div>
            <button type="button" onclick="document.getElementById('modal-bukti-tiba').close()"
                aria-label="Tutup modal"
                class="w-10 h-10 rounded-lg inline-flex items-center justify-center text-on-surface-variant hover:bg-surface cursor-pointer">
                <i data-lucide="x" aria-hidden="true" class="w-4 h-4"></i>
            </button>
        </header>

        <form id="form-bukti-tiba" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PATCH')
            <input type="hidden" name="status" value="dalam_perjalanan">

            <div class="p-xl flex flex-col gap-md">
                <p class="font-body text-body-sm text-on-surface-variant">
                    Simpan foto setelah sampah tiba dan diserahkan kepada Pengelola. Status tetap Dalam Perjalanan sampai Anda mengonfirmasi penyelesaian.
                </p>

                <div class="flex flex-col gap-xs">
                    <label for="input-foto-bukti" class="font-title text-label-md text-on-surface">
                        Foto Bukti Kedatangan <span class="text-error">*</span>
                    </label>
                    <input id="input-foto-bukti" name="foto_bukti" type="file" accept="image/*" capture="environment" required
                        onchange="previewFotoBukti(this)"
                        class="block w-full text-body-sm text-on-surface file:mr-md file:py-sm file:px-md file:rounded-lg file:border-0 file:bg-primary-container file:text-primary file:font-title file:text-label-sm hover:file:bg-primary-container/80 border border-outline-variant rounded-lg bg-surface p-xs">
                    <span class="font-body text-body-sm text-on-surface-variant">Format JPG, PNG, atau WEBP (maks. 4 MB).</span>
                </div>

                <div id="preview-foto-wrap" class="hidden flex-col gap-xs">
                    <span class="font-title text-label-sm text-on-surface-variant">Pratinjau Foto</span>
                    <img id="preview-foto-img" src="" alt="Pratinjau bukti pengambilan"
                        class="w-full h-44 object-cover rounded-xl border border-outline-variant">
                </div>
            </div>

            <footer class="flex items-center justify-end gap-sm px-xl py-lg border-t border-outline-variant bg-surface">
                <button type="button" onclick="document.getElementById('modal-bukti-tiba').close()"
                    class="min-h-[44px] px-lg py-sm rounded-lg border border-outline-variant bg-surface-container text-on-surface font-title text-label-md cursor-pointer">
                    Batal
                </button>
                <button type="submit"
                    class="min-h-[44px] inline-flex items-center gap-xs px-lg py-sm rounded-lg bg-success text-on-success hover:opacity-90 font-title text-label-md cursor-pointer">
                    <i data-lucide="check" aria-hidden="true" class="w-4 h-4"></i>
                    <span>Simpan Foto</span>
                </button>
            </footer>
        </form>
    </dialog>

    {{-- MODAL DETAIL TUGAS PENJEMPUTAN --}}
    <dialog id="modal-detail-tugas" aria-labelledby="modal-detail-tugas-title"
        class="rounded-2xl border border-outline-variant bg-surface-container text-on-surface p-0 w-[95vw] max-w-4xl max-h-[92vh] overflow-y-auto backdrop:bg-on-surface/40">
        <header class="flex items-center justify-between px-xl py-lg border-b border-outline-variant sticky top-0 bg-surface-container z-10">
            <div class="flex items-center gap-md">
                <span id="tgs-det-kode" class="px-sm py-0.5 rounded-md bg-primary-container font-mono text-mono-sm font-semibold text-primary">-</span>
                <h2 id="modal-detail-tugas-title" class="font-headline text-title-lg text-on-surface">Detail Tugas Penjemputan</h2>
            </div>
            <button type="button" onclick="document.getElementById('modal-detail-tugas').close()"
                aria-label="Tutup modal"
                class="w-10 h-10 rounded-lg inline-flex items-center justify-center text-on-surface-variant hover:bg-surface cursor-pointer">
                <i data-lucide="x" aria-hidden="true" class="w-4 h-4"></i>
            </button>
        </header>

        <div class="p-xl grid grid-cols-1 lg:grid-cols-12 gap-md items-stretch">
            {{-- Kolom Kiri: Info Nasabah & Peta Lokasi --}}
            <div class="lg:col-span-7 flex flex-col gap-md">
                <div class="grid grid-cols-1 sm:grid-cols-3 gap-sm p-md rounded-xl bg-surface border border-outline-variant">
                    <div>
                        <span class="font-title text-label-sm text-on-surface-variant block">Nasabah</span>
                        <span id="tgs-det-warga" class="font-title text-title-sm text-on-surface block truncate">-</span>
                        <span id="tgs-det-telepon" class="font-mono text-mono-sm text-on-surface-variant block tabular-nums">-</span>
                    </div>
                    <div>
                        <span class="font-title text-label-sm text-on-surface-variant block">Status &amp; Tujuan</span>
                        <span id="tgs-det-status" class="font-title text-title-sm text-primary block">-</span>
                        <span id="tgs-det-bank" class="font-body text-body-sm text-on-surface-variant block truncate">-</span>
                    </div>
                    <div>
                        <span class="font-title text-label-sm text-on-surface-variant block">Jadwal Jemput</span>
                        <span id="tgs-det-jadwal" class="font-body text-body-sm text-on-surface tabular-nums block">-</span>
                    </div>
                </div>

                <div class="flex-1 flex flex-col justify-between gap-sm p-md rounded-xl bg-surface border border-outline-variant">
                    <div>
                        <div class="flex flex-wrap items-center justify-between gap-sm">
                            <div class="flex items-center gap-xs">
                                <i data-lucide="map-pin" aria-hidden="true" class="w-4 h-4 text-primary"></i>
                                <span class="font-title text-label-md text-on-surface">Lokasi Titik Penjemputan</span>
                            </div>
                            <div id="tgs-det-nav-links" class="hidden items-center gap-xs">
                                <a id="tgs-det-gmaps-link" href="#" target="_blank" rel="noopener"
                                    class="min-h-[34px] inline-flex items-center gap-xs px-sm py-xs rounded-lg bg-primary text-on-primary hover:bg-primary-hover font-title text-label-sm">
                                    <i data-lucide="navigation" aria-hidden="true" class="w-3 h-3"></i>
                                    <span>Google Maps</span>
                                </a>
                                <a id="tgs-det-osm-link" href="#" target="_blank" rel="noopener"
                                    class="min-h-[34px] inline-flex items-center gap-xs px-sm py-xs rounded-lg border border-outline-variant bg-surface-container hover:bg-surface-container-low font-title text-label-sm text-on-surface">
                                    <span>OSM</span>
                                </a>
                            </div>
                        </div>
                        <p id="tgs-det-alamat" class="font-body text-body-sm text-on-surface-variant mt-xs">-</p>
                    </div>

                    <div id="tgs-det-map-box" class="hidden flex-col gap-xs mt-xs">
                        <div id="detail-tugas-map" class="w-full h-[185px] rounded-xl border border-outline-variant z-0"></div>
                        <span id="tgs-det-coords" class="font-mono text-mono-sm text-on-surface-variant tabular-nums"></span>
                    </div>

                    <div id="tgs-det-no-map" class="hidden p-lg rounded-xl border border-dashed border-outline-variant bg-surface-container text-center font-body text-body-sm text-on-surface-variant">
                        Koordinat titik peta tidak tersedia pada pengajuan ini.
                    </div>
                </div>
            </div>

            {{-- Kolom Kanan: Rincian Sampah, Foto Bukti & Catatan --}}
            <div class="lg:col-span-5 flex flex-col justify-between gap-md">
                <div class="flex flex-col gap-md">
                    <div>
                        <span class="font-title text-label-md text-on-surface block mb-xs">Rincian Sampah yang Dijemput</span>
                        <ul id="tgs-det-items" class="divide-y divide-outline-variant rounded-xl border border-outline-variant bg-surface overflow-hidden"></ul>
                    </div>

                    <div id="tgs-det-foto-col" class="hidden flex-col gap-xs">
                        <span class="font-title text-label-md text-on-surface block">Foto Bukti Diambil</span>
                        <a id="tgs-det-foto-link" href="#" target="_blank" rel="noopener" class="block">
                            <img id="tgs-det-foto-img" src="" alt="Foto bukti pengambilan sampah"
                                class="w-full h-32 object-cover rounded-xl border border-outline-variant hover:opacity-90">
                        </a>
                    </div>
                </div>

                <div class="grid grid-cols-2 gap-sm p-md rounded-xl bg-surface border border-outline-variant">
                    <div>
                        <span class="font-title text-label-sm text-on-surface-variant block">Catatan</span>
                        <p id="tgs-det-catatan" class="font-body text-body-sm text-on-surface line-clamp-2">-</p>
                    </div>
                    <div>
                        <span class="font-title text-label-sm text-on-surface-variant block">Waktu Selesai</span>
                        <p id="tgs-det-diambil" class="font-body text-body-sm text-on-surface tabular-nums">-</p>
                    </div>
                </div>
            </div>
        </div>

        <footer class="flex flex-wrap items-center justify-between gap-sm px-xl py-lg border-t border-outline-variant bg-surface">
            <button type="button" onclick="document.getElementById('modal-detail-tugas').close()"
                class="min-h-[44px] px-lg py-sm rounded-lg border border-outline-variant bg-surface-container text-on-surface font-title text-label-md cursor-pointer">
                Tutup
            </button>

            <div class="flex flex-wrap items-center gap-sm">
                <form id="tgs-det-berangkat-form" method="POST" class="hidden">
                    @csrf
                    @method('PATCH')
                    <input type="hidden" name="status" value="dalam_perjalanan">
                    <button type="submit"
                        class="min-h-[44px] px-lg py-sm rounded-lg bg-primary text-on-primary hover:bg-primary-hover font-title text-label-md cursor-pointer">
                        Mulai Perjalanan
                    </button>
                </form>

                <button type="button" id="tgs-det-bukti-btn"
                    class="hidden min-h-[44px] inline-flex items-center gap-xs px-lg py-sm rounded-lg bg-success text-on-success hover:opacity-90 font-title text-label-md cursor-pointer">
                    <i data-lucide="camera" aria-hidden="true" class="w-4 h-4"></i>
                    <span>Simpan Foto Tiba di Bank Sampah</span>
                </button>
            </div>
        </footer>
    </dialog>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        let currentStatusFilter = 'all';
        let detailMap = null;
        let detailMarker = null;

        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });

        function filterTugas(st, btn) {
            currentStatusFilter = st;

            document.querySelectorAll('.tgs-btn').forEach(b => {
                b.classList.remove('border-primary', 'bg-primary', 'text-on-primary');
                b.classList.add('border-outline-variant', 'bg-surface', 'text-on-surface');
            });
            btn.classList.add('border-primary', 'bg-primary', 'text-on-primary');
            btn.classList.remove('border-outline-variant', 'bg-surface', 'text-on-surface');

            applyTugasFilters();
        }

        function searchTugas() {
            applyTugasFilters();
        }

        function applyTugasFilters() {
            const q = document.getElementById('search-tugas').value.toLowerCase();

            document.querySelectorAll('.tugas-item[data-status]').forEach(el => {
                const matchStatus = (currentStatusFilter === 'all' || el.dataset.status === currentStatusFilter);
                const matchText   = (!q || el.innerText.toLowerCase().includes(q));
                el.classList.toggle('hidden', !(matchStatus && matchText));
            });
        }

        function openBuktiTibaModal(updateUrl, kode) {
            const form = document.getElementById('form-bukti-tiba');
            form.action = updateUrl;
            document.getElementById('bukti-tiba-kode').textContent = kode;

            const fileInput = document.getElementById('input-foto-bukti');
            fileInput.value = '';
            document.getElementById('preview-foto-wrap').classList.add('hidden');
            document.getElementById('preview-foto-wrap').classList.remove('flex');

            document.getElementById('modal-bukti-tiba').showModal();
        }

        function previewFotoBukti(input) {
            const wrap = document.getElementById('preview-foto-wrap');
            const img  = document.getElementById('preview-foto-img');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    img.src = e.target.result;
                    wrap.classList.remove('hidden');
                    wrap.classList.add('flex');
                };
                reader.readAsDataURL(input.files[0]);
            } else {
                wrap.classList.add('hidden');
                wrap.classList.remove('flex');
            }
        }

        function renderDetailMap(lat, lng, wargaName, alamat) {
            const customPin = L.divIcon({
                className: 'custom-pickup-pin',
                html: `<div style="width:28px;height:28px;background:#194B3A;border:3px solid #F4C735;border-radius:50%;box-shadow:0 2px 6px rgba(0,0,0,0.35);"></div>`,
                iconSize: [28, 28],
                iconAnchor: [14, 14]
            });

            if (!detailMap) {
                detailMap = L.map('detail-tugas-map').setView([lat, lng], 16);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap'
                }).addTo(detailMap);

                detailMarker = L.marker([lat, lng], { icon: customPin }).addTo(detailMap);
            } else {
                detailMap.setView([lat, lng], 16);
                detailMarker.setLatLng([lat, lng]);
            }

            detailMarker.bindPopup(`<strong>${wargaName}</strong><br><span style="font-size:12px;">${alamat}</span>`).openPopup();

            setTimeout(() => {
                detailMap.invalidateSize();
            }, 120);
        }

        function openDetailTugasModal(btn) {
            const d = btn.dataset;
            document.getElementById('tgs-det-kode').textContent    = d.kode;
            document.getElementById('tgs-det-warga').textContent   = d.warga;
            document.getElementById('tgs-det-telepon').textContent = d.telepon;
            document.getElementById('tgs-det-status').textContent  = d.status;
            document.getElementById('tgs-det-bank').textContent    = d.bank;
            document.getElementById('tgs-det-jadwal').textContent  = d.jadwal;
            document.getElementById('tgs-det-alamat').textContent  = d.alamat;
            document.getElementById('tgs-det-catatan').textContent = d.catatan;
            document.getElementById('tgs-det-diambil').textContent = d.diambil;

            const listEl = document.getElementById('tgs-det-items');
            const items  = JSON.parse(d.items || '[]');
            listEl.innerHTML = items.length
                ? items.map(item => `
                    <li class="px-md py-sm flex items-center justify-between text-body-sm">
                        <span class="text-on-surface font-medium">${item.nama}</span>
                        <span class="font-mono text-mono-sm text-primary font-semibold tabular-nums">~${item.berat} ${item.satuan}</span>
                    </li>
                `).join('')
                : '<li class="px-md py-sm text-body-sm text-on-surface-variant">Tidak ada rincian sampah.</li>';

            const fotoCol = document.getElementById('tgs-det-foto-col');
            if (d.foto) {
                fotoCol.classList.remove('hidden');
                fotoCol.classList.add('flex');
                document.getElementById('tgs-det-foto-img').src  = d.foto;
                document.getElementById('tgs-det-foto-link').href = d.foto;
            } else {
                fotoCol.classList.add('hidden');
                fotoCol.classList.remove('flex');
            }

            const mapBox   = document.getElementById('tgs-det-map-box');
            const noMapBox = document.getElementById('tgs-det-no-map');
            const navLinks = document.getElementById('tgs-det-nav-links');

            const lat = parseFloat(d.lat);
            const lng = parseFloat(d.lng);

            document.getElementById('modal-detail-tugas').showModal();

            if (!isNaN(lat) && !isNaN(lng)) {
                mapBox.classList.remove('hidden');
                mapBox.classList.add('flex');
                noMapBox.classList.add('hidden');
                navLinks.classList.remove('hidden');
                navLinks.classList.add('flex');

                document.getElementById('tgs-det-coords').textContent = `Koordinat: ${d.lat}, ${d.lng}`;
                document.getElementById('tgs-det-gmaps-link').href = `https://www.google.com/maps/dir/?api=1&destination=${lat},${lng}`;
                document.getElementById('tgs-det-osm-link').href   = `https://www.openstreetmap.org/?mlat=${lat}&mlon=${lng}#map=17/${lat}/${lng}`;

                renderDetailMap(lat, lng, d.warga, d.alamat);
            } else {
                mapBox.classList.add('hidden');
                mapBox.classList.remove('flex');
                noMapBox.classList.remove('hidden');
                navLinks.classList.add('hidden');
                navLinks.classList.remove('flex');
            }

            const berangkatForm = document.getElementById('tgs-det-berangkat-form');
            const buktiBtn      = document.getElementById('tgs-det-bukti-btn');

            if (d.statusRaw === 'dijadwalkan') {
                berangkatForm.action = d.updateUrl;
                berangkatForm.classList.remove('hidden');
                buktiBtn.classList.add('hidden');
            } else if (d.statusRaw === 'dalam_perjalanan') {
                berangkatForm.classList.add('hidden');
                buktiBtn.classList.remove('hidden');
                buktiBtn.onclick = () => {
                    document.getElementById('modal-detail-tugas').close();
                    openBuktiTibaModal(d.updateUrl, d.kode);
                };
            } else {
                berangkatForm.classList.add('hidden');
                buktiBtn.classList.add('hidden');
            }
        }
    </script>
@endsection