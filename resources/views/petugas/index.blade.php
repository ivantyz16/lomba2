@extends('layouts.petugas')

@section('title', 'Dashboard Petugas - DESA-SIRKULAR')
@section('page-title', 'Dashboard Petugas')
@section('page-description', 'Pantau ketersediaan dan pekerjaan penjemputan maupun pengiriman yang ditugaskan kepada Anda.')

@section('content')
    @if ($errors->any())
        <div role="alert" class="rounded-2xl border border-error/40 bg-error-container p-lg text-body-sm text-on-error-container">
            <ul class="list-disc pl-lg space-y-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    @php
        $isTidakAktif = strtolower($petugas->status) !== 'aktif' || $petugas->status_petugas === \App\Services\PetugasKetersediaanService::TIDAK_AKTIF;
        $isBertugas = $petugas->status_petugas === \App\Services\PetugasKetersediaanService::BERTUGAS;
    @endphp

    {{-- 1. BANNER STATUS PETUGAS & PINTASAN TUGAS --}}
    <section aria-labelledby="petugas-welcome-heading"
        class="rounded-2xl bg-surface-container border border-outline-variant p-xl sm:p-2xl flex flex-col lg:flex-row lg:items-center justify-between gap-lg">
        <div class="flex items-start sm:items-center gap-lg min-w-0">
            <div class="w-12 h-12 rounded-2xl bg-primary-container border border-outline-variant text-primary flex items-center justify-center shrink-0">
                <i data-lucide="shield-check" aria-hidden="true" class="w-6 h-6"></i>
            </div>

            <div class="min-w-0">
                <div class="flex flex-wrap items-center gap-xs">
                    @if ($isTidakAktif)
                        <span class="px-sm py-0.5 rounded-md bg-error-container text-on-error-container font-title text-label-sm inline-flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-error"></span>
                            <span>Status: Tidak Aktif</span>
                        </span>
                    @elseif ($isBertugas)
                        <span class="px-sm py-0.5 rounded-md bg-warning-container text-on-warning-container font-title text-label-sm inline-flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-warning"></span>
                            <span>Status: Sedang Bertugas</span>
                        </span>
                    @else
                        <span class="px-sm py-0.5 rounded-md bg-success-container text-on-success-container font-title text-label-sm inline-flex items-center gap-1.5">
                            <span class="w-2 h-2 rounded-full bg-success"></span>
                            <span>Status: Tersedia</span>
                        </span>
                    @endif
                </div>

                <h2 id="petugas-welcome-heading" class="mt-xs font-headline text-headline-md text-on-surface truncate">
                    Halo, {{ $petugas->name }}
                </h2>
                <p class="font-body text-body-sm text-on-surface-variant">
                    @if ($canTakeTasks)
                        Anda siap mengambil pengajuan penjemputan baru dari Bank Sampah.
                    @elseif ($isBertugas)
                        Selesaikan tugas aktif terlebih dahulu sebelum mengambil pengajuan baru.
                    @else
                        Akun petugas Anda sedang dalam status tidak aktif.
                    @endif
                </p>
            </div>
        </div>

        <nav aria-label="Navigasi tugas Petugas" class="flex flex-wrap items-center gap-sm shrink-0">
            <a href="{{ route('petugas.daftar-tugas') }}"
                class="min-h-[44px] inline-flex items-center justify-center gap-xs px-lg py-sm rounded-lg border border-primary bg-primary text-on-primary hover:bg-primary-hover active:scale-[0.99] font-title text-label-md transition-all duration-150">
                <i data-lucide="clipboard-list" aria-hidden="true" class="w-4 h-4"></i>
                <span>Daftar Penjemputan</span>
            </a>
            <a href="{{ route('petugas.pengiriman') }}"
                class="min-h-[44px] inline-flex items-center justify-center gap-xs px-lg py-sm rounded-lg border border-outline-variant bg-surface hover:border-primary hover:bg-primary-container/40 text-on-surface font-title text-label-md transition-colors duration-150">
                <i data-lucide="package-check" aria-hidden="true" class="w-4 h-4 text-primary"></i>
                <span>Tugas Pengiriman</span>
            </a>
        </nav>
    </section>

    {{-- 2. RINGKASAN KPI TUGAS HARI INI --}}
    <section aria-label="Ringkasan tugas petugas" class="grid grid-cols-1 sm:grid-cols-3 gap-lg items-stretch">
        <article class="rounded-2xl bg-surface-container border border-outline-variant p-xl flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between gap-md">
                <div>
                    <span class="font-title text-label-md text-on-surface-variant">Pengajuan Tersedia</span>
                    <h3 class="font-headline text-display-md text-primary tabular-nums mt-xs">
                        {{ $pengajuanTersedia->count() }}
                    </h3>
                </div>
                <div class="w-11 h-11 rounded-xl bg-primary-container border border-outline-variant text-primary flex items-center justify-center shrink-0">
                    <i data-lucide="inbox" aria-hidden="true" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Menunggu petugas di Bank Sampah</p>
        </article>

        <article class="rounded-2xl bg-surface-container border border-outline-variant p-xl flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between gap-md">
                <div>
                    <span class="font-title text-label-md text-on-surface-variant">Penjemputan Aktif</span>
                    <h3 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">
                        {{ $penjemputanAktif->count() }}
                    </h3>
                </div>
                <div class="w-11 h-11 rounded-xl bg-primary-container border border-outline-variant text-primary flex items-center justify-center shrink-0">
                    <i data-lucide="truck" aria-hidden="true" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Penjemputan warga sedang dikerjakan</p>
        </article>

        <article class="rounded-2xl bg-surface-container border border-outline-variant p-xl flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between gap-md">
                <div>
                    <span class="font-title text-label-md text-on-surface-variant">Pengiriman Aktif</span>
                    <h3 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">
                        {{ $pengirimanAktif->count() }}
                    </h3>
                </div>
                <div class="w-11 h-11 rounded-xl bg-primary-container border border-outline-variant text-primary flex items-center justify-center shrink-0">
                    <i data-lucide="route" aria-hidden="true" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Pengantaran material ke gudang mitra</p>
        </article>
    </section>

    {{-- 3. TABEL PENGAJUAN PENJEMPUTAN TERSEDIA --}}
    <section aria-labelledby="heading-pengajuan-tersedia"
        class="rounded-2xl bg-surface-container border border-outline-variant overflow-hidden">
        <header class="px-xl sm:px-2xl py-lg border-b border-outline-variant flex flex-wrap items-center justify-between gap-md">
            <div>
                <h2 id="heading-pengajuan-tersedia" class="font-headline text-headline-md text-on-surface">
                    Pengajuan Penjemputan Tersedia
                </h2>
                <p class="font-body text-body-sm text-on-surface-variant">
                    Daftar permintaan penjemputan sampah dari masyarakat di unit Bank Sampah Anda.
                </p>
            </div>
            <a href="{{ route('petugas.daftar-tugas') }}"
                class="min-h-[44px] inline-flex items-center gap-xs px-md py-sm rounded-lg border border-outline-variant bg-surface hover:border-primary text-primary font-title text-label-md transition-colors">
                <span>Lihat Semua</span>
                <i data-lucide="arrow-right" aria-hidden="true" class="w-4 h-4"></i>
            </a>
        </header>

        {{-- Tampilan Tabel Desktop (Tanpa Scrollbar Horizontal) --}}
        <div class="hidden md:block">
            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant bg-surface text-on-surface-variant font-title text-label-sm uppercase tracking-wider">
                        <th scope="col" class="py-md px-xl w-36">Kode</th>
                        <th scope="col" class="py-md px-lg w-48">Warga / Pemohon</th>
                        <th scope="col" class="py-md px-lg">Alamat Penjemputan</th>
                        <th scope="col" class="py-md px-xl w-40 text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant font-body text-body-sm">
                    @forelse ($pengajuanTersedia as $pengajuan)
                        <tr class="hover:bg-surface/70 transition-colors">
                            <td class="py-md px-xl font-mono text-mono-sm font-semibold text-primary">
                                {{ $pengajuan->kode_penjemputan }}
                            </td>
                            <td class="py-md px-lg font-title text-on-surface">
                                {{ $pengajuan->masyarakat->name ?? '-' }}
                            </td>
                            <td class="py-md px-lg text-on-surface-variant">
                                <p class="line-clamp-2 break-words">{{ $pengajuan->alamat_penjemputan }}</p>
                            </td>
                            <td class="py-md px-xl text-right">
                                @if ($canTakeTasks)
                                    <form action="{{ route('petugas.daftar-tugas.ambil', $pengajuan->id) }}" method="POST" class="inline">
                                        @csrf
                                        <button type="submit"
                                            class="min-h-[40px] inline-flex items-center justify-center gap-xs px-md py-xs rounded-lg border border-primary bg-primary text-on-primary hover:bg-primary-hover active:scale-[0.99] font-title text-label-sm transition-all cursor-pointer">
                                            <i data-lucide="check" aria-hidden="true" class="w-4 h-4"></i>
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
                                Belum ada pengajuan penjemputan baru dari Bank Sampah Anda.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Tampilan Kartu Mobile --}}
        <ul class="md:hidden divide-y divide-outline-variant">
            @forelse ($pengajuanTersedia as $pengajuan)
                <li class="p-lg flex flex-col gap-sm">
                    <div class="flex items-center justify-between gap-sm">
                        <span class="font-mono text-mono-sm font-semibold text-primary">{{ $pengajuan->kode_penjemputan }}</span>
                        <span class="px-sm py-0.5 rounded-md bg-primary-container text-primary font-title text-label-sm">Menunggu</span>
                    </div>
                    <p class="font-title text-title-sm text-on-surface">{{ $pengajuan->masyarakat->name ?? '-' }}</p>
                    <p class="font-body text-body-sm text-on-surface-variant break-words">{{ $pengajuan->alamat_penjemputan }}</p>
                    @if ($canTakeTasks)
                        <form action="{{ route('petugas.daftar-tugas.ambil', $pengajuan->id) }}" method="POST" class="pt-xs">
                            @csrf
                            <button type="submit"
                                class="w-full min-h-[44px] inline-flex items-center justify-center gap-xs px-md py-sm rounded-lg border border-primary bg-primary text-on-primary hover:bg-primary-hover font-title text-label-md cursor-pointer">
                                <i data-lucide="check" aria-hidden="true" class="w-4 h-4"></i>
                                <span>Ambil Tugas</span>
                            </button>
                        </form>
                    @endif
                </li>
            @empty
                <li class="p-xl text-center font-body text-body-sm text-on-surface-variant">
                    Belum ada pengajuan penjemputan baru dari Bank Sampah Anda.
                </li>
            @endforelse
        </ul>
    </section>

    {{-- 4. TUGAS AKTIF (PENJEMPUTAN & PENGIRIMAN) --}}
    <section aria-label="Tugas aktif petugas" class="grid grid-cols-1 xl:grid-cols-2 gap-lg items-start">
        {{-- Penjemputan yang Dikerjakan --}}
        <article class="rounded-2xl bg-surface-container border border-outline-variant overflow-hidden">
            <header class="px-xl py-lg border-b border-outline-variant flex items-center justify-between gap-md">
                <div>
                    <h2 class="font-headline text-title-lg text-on-surface">Penjemputan Dikerjakan</h2>
                    <p class="font-body text-body-sm text-on-surface-variant">Tugas penjemputan warga yang sedang aktif.</p>
                </div>
                <span class="px-sm py-0.5 rounded-md bg-primary-container border border-outline-variant text-primary font-title text-label-sm tabular-nums shrink-0">
                    {{ $penjemputanAktif->count() }} Tugas
                </span>
            </header>

            {{-- Desktop Table --}}
            <div class="hidden sm:block">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-outline-variant bg-surface text-on-surface-variant font-title text-label-sm uppercase tracking-wider">
                            <th scope="col" class="py-sm px-xl">Kode</th>
                            <th scope="col" class="py-sm px-md">Warga</th>
                            <th scope="col" class="py-sm px-md">Status</th>
                            <th scope="col" class="py-sm px-xl text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant font-body text-body-sm">
                        @forelse ($penjemputanAktif as $tugas)
                            <tr class="hover:bg-surface/70 transition-colors">
                                <td class="py-md px-xl font-mono text-mono-sm font-semibold text-primary">
                                    {{ $tugas->kode_penjemputan }}
                                </td>
                                <td class="py-md px-md font-title text-on-surface">
                                    {{ $tugas->masyarakat->name ?? '-' }}
                                </td>
                                <td class="py-md px-md">
                                    @if ($tugas->status === 'dalam_perjalanan')
                                        <span class="inline-block px-sm py-0.5 rounded-md bg-warning-container text-on-warning-container font-title text-label-sm">
                                            Dalam Perjalanan
                                        </span>
                                    @else
                                        <span class="inline-block px-sm py-0.5 rounded-md bg-primary-container text-primary font-title text-label-sm">
                                            Dijadwalkan
                                        </span>
                                    @endif
                                </td>
                                <td class="py-md px-xl text-right">
                                    <a href="{{ route('petugas.berlangsung.index', $tugas->id) }}"
                                        class="min-h-[38px] inline-flex items-center gap-xs px-md py-xs rounded-lg border border-outline-variant bg-surface hover:border-primary text-primary font-title text-label-sm transition-colors">
                                        <span>Buka</span>
                                        <i data-lucide="chevron-right" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-xl px-xl text-center text-on-surface-variant">
                                    Tidak ada tugas penjemputan yang sedang dikerjakan.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <ul class="sm:hidden divide-y divide-outline-variant">
                @forelse ($penjemputanAktif as $tugas)
                    <li class="p-lg flex items-center justify-between gap-md">
                        <div class="min-w-0">
                            <p class="font-mono text-mono-sm font-semibold text-primary">{{ $tugas->kode_penjemputan }}</p>
                            <p class="font-title text-body-sm text-on-surface truncate">{{ $tugas->masyarakat->name ?? '-' }}</p>
                            <span class="inline-block mt-1 px-sm py-0.5 rounded-md bg-primary-container text-primary font-title text-label-sm">
                                {{ $tugas->status === 'dalam_perjalanan' ? 'Dalam Perjalanan' : 'Dijadwalkan' }}
                            </span>
                        </div>
                        <a href="{{ route('petugas.berlangsung.index', $tugas->id) }}"
                            class="min-h-[44px] inline-flex items-center justify-center px-md py-sm rounded-lg border border-outline-variant bg-surface text-primary font-title text-label-sm shrink-0">
                            Buka
                        </a>
                    </li>
                @empty
                    <li class="p-xl text-center font-body text-body-sm text-on-surface-variant">
                        Tidak ada tugas penjemputan yang sedang dikerjakan.
                    </li>
                @endforelse
            </ul>
        </article>

        {{-- Pengiriman yang Dikerjakan --}}
        <article class="rounded-2xl bg-surface-container border border-outline-variant overflow-hidden">
            <header class="px-xl py-lg border-b border-outline-variant flex items-center justify-between gap-md">
                <div>
                    <h2 class="font-headline text-title-lg text-on-surface">Pengiriman Dikerjakan</h2>
                    <p class="font-body text-body-sm text-on-surface-variant">Pengiriman ke Mitra yang belum selesai.</p>
                </div>
                <a href="{{ route('petugas.pengiriman') }}"
                    class="min-h-[40px] inline-flex items-center gap-xs px-md py-xs rounded-lg border border-outline-variant bg-surface hover:border-primary text-primary font-title text-label-sm transition-colors shrink-0">
                    <span>Semua</span>
                    <i data-lucide="arrow-right" aria-hidden="true" class="w-3.5 h-3.5"></i>
                </a>
            </header>

            {{-- Desktop Table --}}
            <div class="hidden sm:block">
                <table class="w-full text-left border-collapse">
                    <thead>
                        <tr class="border-b border-outline-variant bg-surface text-on-surface-variant font-title text-label-sm uppercase tracking-wider">
                            <th scope="col" class="py-sm px-xl">Kode</th>
                            <th scope="col" class="py-sm px-md">Mitra Tujuan</th>
                            <th scope="col" class="py-sm px-md">Status</th>
                            <th scope="col" class="py-sm px-xl text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody class="divide-y divide-outline-variant font-body text-body-sm">
                        @forelse ($pengirimanAktif as $tugas)
                            <tr class="hover:bg-surface/70 transition-colors">
                                <td class="py-md px-xl font-mono text-mono-sm font-semibold text-primary">
                                    {{ $tugas->kode_pembelian }}
                                </td>
                                <td class="py-md px-md font-title text-on-surface">
                                    {{ $tugas->mitra->name ?? '-' }}
                                </td>
                                <td class="py-md px-md">
                                    @if ($tugas->status_pengiriman === 'terkirim')
                                        <span class="inline-block px-sm py-0.5 rounded-md bg-success-container text-on-success-container font-title text-label-sm">
                                            Menunggu Konfirmasi
                                        </span>
                                    @elseif ($tugas->status_pengiriman === 'dalam_pengiriman')
                                        <span class="inline-block px-sm py-0.5 rounded-md bg-warning-container text-on-warning-container font-title text-label-sm">
                                            Dalam Pengiriman
                                        </span>
                                    @else
                                        <span class="inline-block px-sm py-0.5 rounded-md bg-primary-container text-primary font-title text-label-sm">
                                            Menunggu Pengiriman
                                        </span>
                                    @endif
                                </td>
                                <td class="py-md px-xl text-right">
                                    <a href="{{ route('petugas.pengiriman.detail', $tugas->id) }}"
                                        class="min-h-[38px] inline-flex items-center gap-xs px-md py-xs rounded-lg border border-outline-variant bg-surface hover:border-primary text-primary font-title text-label-sm transition-colors">
                                        <span>Detail</span>
                                        <i data-lucide="chevron-right" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="py-xl px-xl text-center text-on-surface-variant">
                                    Tidak ada tugas pengiriman aktif.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

            {{-- Mobile Cards --}}
            <ul class="sm:hidden divide-y divide-outline-variant">
                @forelse ($pengirimanAktif as $tugas)
                    <li class="p-lg flex items-center justify-between gap-md">
                        <div class="min-w-0">
                            <p class="font-mono text-mono-sm font-semibold text-primary">{{ $tugas->kode_pembelian }}</p>
                            <p class="font-title text-body-sm text-on-surface truncate">{{ $tugas->mitra->name ?? '-' }}</p>
                            <span class="inline-block mt-1 px-sm py-0.5 rounded-md bg-primary-container text-primary font-title text-label-sm">
                                @if ($tugas->status_pengiriman === 'terkirim')
                                    Menunggu Konfirmasi
                                @elseif ($tugas->status_pengiriman === 'dalam_pengiriman')
                                    Dalam Pengiriman
                                @else
                                    Menunggu Pengiriman
                                @endif
                            </span>
                        </div>
                        <a href="{{ route('petugas.pengiriman.detail', $tugas->id) }}"
                            class="min-h-[44px] inline-flex items-center justify-center px-md py-sm rounded-lg border border-outline-variant bg-surface text-primary font-title text-label-sm shrink-0">
                            Detail
                        </a>
                    </li>
                @empty
                    <li class="p-xl text-center font-body text-body-sm text-on-surface-variant">
                        Tidak ada tugas pengiriman aktif.
                    </li>
                @endforelse
            </ul>
        </article>
    </section>

    {{-- 5. RIWAYAT TUGAS TERBARU --}}
    <section aria-label="Riwayat tugas petugas" class="grid grid-cols-1 xl:grid-cols-2 gap-lg items-start">
        {{-- Riwayat Penjemputan --}}
        <article class="rounded-2xl bg-surface-container border border-outline-variant overflow-hidden">
            <header class="px-xl py-lg border-b border-outline-variant flex items-center justify-between gap-md">
                <h2 class="font-headline text-title-lg text-on-surface">Riwayat Penjemputan</h2>
                <a href="{{ route('petugas.riwayat.penjemputan') }}"
                    class="font-title text-label-sm text-primary hover:underline">
                    Semua Riwayat
                </a>
            </header>

            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant bg-surface text-on-surface-variant font-title text-label-sm uppercase tracking-wider">
                        <th scope="col" class="py-sm px-xl">Kode</th>
                        <th scope="col" class="py-sm px-md">Warga</th>
                        <th scope="col" class="py-sm px-xl text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant font-body text-body-sm">
                    @forelse ($riwayatPenjemputan as $tugas)
                        <tr class="hover:bg-surface/70 transition-colors">
                            <td class="py-md px-xl font-mono text-mono-sm font-semibold text-primary">
                                {{ $tugas->kode_penjemputan }}
                            </td>
                            <td class="py-md px-md text-on-surface">
                                {{ $tugas->masyarakat->name ?? '-' }}
                            </td>
                            <td class="py-md px-xl text-right">
                                @if ($tugas->status === 'selesai')
                                    <span class="inline-block px-sm py-0.5 rounded-md bg-success-container text-on-success-container font-title text-label-sm">
                                        Selesai
                                    </span>
                                @else
                                    <span class="inline-block px-sm py-0.5 rounded-md bg-error-container text-on-error-container font-title text-label-sm">
                                        Dibatalkan
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-xl px-xl text-center text-on-surface-variant">
                                Riwayat penjemputan akan muncul setelah tugas selesai atau dibatalkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </article>

        {{-- Riwayat Pengiriman --}}
        <article class="rounded-2xl bg-surface-container border border-outline-variant overflow-hidden">
            <header class="px-xl py-lg border-b border-outline-variant">
                <h2 class="font-headline text-title-lg text-on-surface">Riwayat Pengiriman</h2>
            </header>

            <table class="w-full text-left border-collapse">
                <thead>
                    <tr class="border-b border-outline-variant bg-surface text-on-surface-variant font-title text-label-sm uppercase tracking-wider">
                        <th scope="col" class="py-sm px-xl">Kode</th>
                        <th scope="col" class="py-sm px-md">Mitra</th>
                        <th scope="col" class="py-sm px-xl text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant font-body text-body-sm">
                    @forelse ($riwayatPengiriman as $tugas)
                        <tr class="hover:bg-surface/70 transition-colors">
                            <td class="py-md px-xl font-mono text-mono-sm font-semibold text-primary">
                                {{ $tugas->kode_pembelian }}
                            </td>
                            <td class="py-md px-md text-on-surface">
                                {{ $tugas->mitra->name ?? '-' }}
                            </td>
                            <td class="py-md px-xl text-right">
                                <span class="inline-block px-sm py-0.5 rounded-md bg-success-container text-on-success-container font-title text-label-sm">
                                    {{ $tugas->status === 'selesai' ? 'Dikonfirmasi Mitra' : 'Terkirim' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="3" class="py-xl px-xl text-center text-on-surface-variant">
                                Riwayat pengiriman akan muncul setelah barang terkirim.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </article>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });
    </script>
@endsection