@extends('layouts.app')

@section('title', 'Dashboard Masyarakat - DESA-SIRKULAR')
@section('page-title', 'Dashboard')

@section('content')
    @php
        $routePenjemputan = Route::has('masyarakat.penjemputan.index')
            ? route('masyarakat.penjemputan.index')
            : url('/masyarakat/penjemputan');
        $routeRiwayatTransaksi = Route::has('masyarakat.riwayat.transaksi')
            ? route('masyarakat.riwayat.transaksi')
            : (Route::has('masyarakat.riwayat') ? route('masyarakat.riwayat') : url('/masyarakat/riwayat-transaksi'));
    @endphp

    {{-- 1. BANNER SAMBUTAN & AKSI CEPAT PENJEMPUTAN --}}
    <section aria-labelledby="masyarakat-welcome-heading"
        class="rounded-2xl bg-surface-container border border-outline-variant p-xl sm:p-2xl flex flex-col lg:flex-row lg:items-center justify-between gap-lg">
        <div class="flex items-start sm:items-center gap-lg min-w-0">
            <div class="w-12 h-12 rounded-2xl bg-primary-container border border-outline-variant text-primary flex items-center justify-center shrink-0">
                <i data-lucide="sprout" aria-hidden="true" class="w-6 h-6"></i>
            </div>

            <div class="min-w-0">
                <span class="px-sm py-0.5 rounded-md bg-primary-container border border-outline-variant text-primary font-title text-label-sm inline-flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-primary"></span>
                    <span>Nasabah Aktif</span>
                </span>

                <h2 id="masyarakat-welcome-heading" class="mt-xs font-headline text-headline-md text-on-surface">
                    Selamat Datang, {{ \Illuminate\Support\Str::words($user->name, 2, '') }}!
                </h2>
                <p class="font-body text-body-sm text-on-surface-variant">
                    Kelola sampah terpilah dan pantau saldo tabungan sampah Anda melalui DESA-SIRKULAR.
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-sm shrink-0">
            <a href="{{ $routePenjemputan }}"
                class="min-h-[44px] inline-flex items-center justify-center gap-xs px-lg py-sm rounded-lg border border-primary bg-primary text-on-primary hover:bg-primary-hover active:scale-[0.99] font-title text-label-md transition-all">
                <i data-lucide="plus" aria-hidden="true" class="w-4 h-4"></i>
                <span>Ajukan Penjemputan</span>
            </a>
        </div>
    </section>

    {{-- 2. RINGKASAN 3 KPI TABUNGAN MASYARAKAT --}}
    <section aria-label="Ringkasan Tabungan Masyarakat" class="grid grid-cols-1 md:grid-cols-3 gap-lg items-stretch">
        <article class="rounded-2xl bg-surface-container border border-outline-variant p-xl flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between gap-md">
                <div>
                    <span class="font-title text-label-md text-on-surface-variant">Saldo Tabungan Sampah</span>
                    <h3 class="font-headline text-display-md text-primary tabular-nums mt-xs">
                        Rp {{ number_format($saldoTersedia, 0, ',', '.') }}
                    </h3>
                </div>
                <div class="w-11 h-11 rounded-xl bg-success-container border border-success/30 text-success flex items-center justify-center shrink-0">
                    <i data-lucide="wallet" aria-hidden="true" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-primary">Saldo tersedia dapat ditarik</p>
        </article>

        <article class="rounded-2xl bg-surface-container border border-outline-variant p-xl flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between gap-md">
                <div>
                    <span class="font-title text-label-md text-on-surface-variant">Total Setoran</span>
                    <h3 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">
                        {{ number_format($totalSetoran, 0, ',', '.') }}
                    </h3>
                </div>
                <div class="w-11 h-11 rounded-xl bg-primary-container border border-outline-variant text-primary flex items-center justify-center shrink-0">
                    <i data-lucide="recycle" aria-hidden="true" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Transaksi setoran selesai</p>
        </article>

        <article class="rounded-2xl bg-surface-container border border-outline-variant p-xl flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between gap-md">
                <div>
                    <span class="font-title text-label-md text-on-surface-variant">Pengajuan Aktif</span>
                    <h3 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">
                        {{ number_format($pengajuanAktif, 0, ',', '.') }}
                    </h3>
                </div>
                <div class="w-11 h-11 rounded-xl bg-warning-container border border-warning/30 text-on-warning-container flex items-center justify-center shrink-0">
                    <i data-lucide="clock" aria-hidden="true" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Sedang menunggu atau dijemput</p>
        </article>
    </section>

    {{-- 3. LAYANAN CEPAT & RIWAYAT AKTIVITAS TERBARU --}}
    <section aria-label="Layanan dan aktivitas nasabah" class="grid grid-cols-1 xl:grid-cols-12 gap-lg items-stretch">
        {{-- Kolom Kiri (5 Kolom): Layanan Cepat --}}
        <div class="xl:col-span-5 flex flex-col gap-md">
            <h2 class="font-headline text-headline-md text-on-surface">Layanan Cepat</h2>

            <div class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-1 gap-md">
                <a href="{{ $routePenjemputan }}"
                    class="rounded-2xl bg-surface-container border border-outline-variant hover:border-primary p-xl transition-colors flex items-center justify-between gap-md group">
                    <div class="flex items-center gap-md min-w-0">
                        <div class="w-11 h-11 rounded-xl bg-accent-container border border-outline-variant text-on-accent-container flex items-center justify-center shrink-0">
                            <i data-lucide="truck" aria-hidden="true" class="w-5 h-5"></i>
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-headline text-title-md text-on-surface group-hover:text-primary transition-colors">
                                Jemput Sampah
                            </h3>
                            <p class="font-body text-body-sm text-on-surface-variant">
                                Ajukan jadwal penjemputan ke rumah
                            </p>
                        </div>
                    </div>
                    <i data-lucide="chevron-right" aria-hidden="true" class="w-5 h-5 text-on-surface-variant group-hover:text-primary transition-colors shrink-0"></i>
                </a>

                <a href="{{ $routeRiwayatTransaksi }}"
                    class="rounded-2xl bg-surface-container border border-outline-variant hover:border-primary p-xl transition-colors flex items-center justify-between gap-md group">
                    <div class="flex items-center gap-md min-w-0">
                        <div class="w-11 h-11 rounded-xl bg-primary-container border border-outline-variant text-primary flex items-center justify-center shrink-0">
                            <i data-lucide="history" aria-hidden="true" class="w-5 h-5"></i>
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-headline text-title-md text-on-surface group-hover:text-primary transition-colors">
                                Riwayat Transaksi
                            </h3>
                            <p class="font-body text-body-sm text-on-surface-variant">
                                Lihat seluruh riwayat setoran &amp; penarikan
                            </p>
                        </div>
                    </div>
                    <i data-lucide="chevron-right" aria-hidden="true" class="w-5 h-5 text-on-surface-variant group-hover:text-primary transition-colors shrink-0"></i>
                </a>

                <a href="{{ route('masyarakat.saldo.index') }}"
                    class="rounded-2xl bg-surface-container border border-outline-variant hover:border-primary p-xl transition-colors flex items-center justify-between gap-md group sm:col-span-2 xl:col-span-1">
                    <div class="flex items-center gap-md min-w-0">
                        <div class="w-11 h-11 rounded-xl bg-success-container border border-success/30 text-success flex items-center justify-center shrink-0">
                            <i data-lucide="banknote" aria-hidden="true" class="w-5 h-5"></i>
                        </div>
                        <div class="min-w-0">
                            <h3 class="font-headline text-title-md text-on-surface group-hover:text-primary transition-colors">
                                Saldo &amp; Penarikan
                            </h3>
                            <p class="font-body text-body-sm text-on-surface-variant">
                                Cek mutasi dan ajukan pencairan saldo
                            </p>
                        </div>
                    </div>
                    <i data-lucide="chevron-right" aria-hidden="true" class="w-5 h-5 text-on-surface-variant group-hover:text-primary transition-colors shrink-0"></i>
                </a>
            </div>
        </div>

        {{-- Kolom Kanan (7 Kolom): Riwayat Aktivitas Terbaru --}}
        <article aria-labelledby="heading-riwayat-aktivitas"
            class="xl:col-span-7 rounded-2xl bg-surface-container border border-outline-variant flex flex-col justify-between overflow-hidden">
            <div>
                <header class="px-xl sm:px-2xl py-lg border-b border-outline-variant flex flex-wrap items-center justify-between gap-md">
                    <div>
                        <h2 id="heading-riwayat-aktivitas" class="font-headline text-headline-md text-on-surface">
                            Riwayat Aktivitas Terbaru
                        </h2>
                        <p class="font-body text-body-sm text-on-surface-variant">
                            Pantau status setoran dan transaksi terakhir Anda.
                        </p>
                    </div>
                    <a href="{{ $routeRiwayatTransaksi }}"
                        class="min-h-[38px] inline-flex items-center gap-xs px-md py-xs rounded-lg border border-outline-variant bg-surface hover:border-primary text-primary font-title text-label-sm transition-colors shrink-0">
                        <span>Riwayat Transaksi</span>
                        <i data-lucide="arrow-right" aria-hidden="true" class="w-3.5 h-3.5"></i>
                    </a>
                </header>

                {{-- Tabel Desktop (Tanpa Scrollbar Horizontal) --}}
                <div class="hidden sm:block">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-surface border-b border-outline-variant">
                            <tr class="text-on-surface-variant font-title text-label-sm uppercase tracking-wider">
                                <th scope="col" class="py-md px-xl">Aktivitas</th>
                                <th scope="col" class="py-md px-md w-36">Tanggal</th>
                                <th scope="col" class="py-md px-xl w-40 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant font-body text-body-sm">
                            @forelse ($aktivitasTerbaru as $act)
                                <tr class="hover:bg-surface/70 transition-colors">
                                    <td class="py-md px-xl">
                                        <div class="flex flex-col">
                                            <span class="font-title text-on-surface">{{ $act['judul'] }}</span>
                                            @if ($act['nominal'])
                                                <span class="font-mono text-mono-sm font-semibold text-primary tabular-nums mt-0.5">
                                                    {{ $act['nominal'] }}
                                                </span>
                                            @endif
                                        </div>
                                    </td>
                                    <td class="py-md px-md tabular-nums text-on-surface-variant">
                                        {{ $act['tanggal']->translatedFormat('d M Y') }}
                                    </td>
                                    <td class="py-md px-xl text-right">
                                        @if ($act['status'] === 'selesai')
                                            <span class="inline-flex items-center gap-1.5 px-sm py-0.5 rounded-md bg-success-container text-on-success-container font-title text-label-sm">
                                                <span class="w-1.5 h-1.5 rounded-full bg-success"></span>
                                                <span>Selesai</span>
                                            </span>
                                        @elseif ($act['status'] === 'dalam_perjalanan')
                                            <span class="inline-flex items-center gap-1.5 px-sm py-0.5 rounded-md bg-accent-container text-on-accent-container font-title text-label-sm">
                                                <span class="w-1.5 h-1.5 rounded-full bg-warning"></span>
                                                <span>Dalam Perjalanan</span>
                                            </span>
                                        @elseif ($act['status'] === 'dijadwalkan')
                                            <span class="inline-flex items-center gap-1.5 px-sm py-0.5 rounded-md bg-primary-container border border-outline-variant text-primary font-title text-label-sm">
                                                <span class="w-1.5 h-1.5 rounded-full bg-primary"></span>
                                                <span>Dijadwalkan</span>
                                            </span>
                                        @elseif ($act['status'] === 'dibatalkan')
                                            <span class="inline-flex items-center gap-1.5 px-sm py-0.5 rounded-md bg-error-container text-on-error-container font-title text-label-sm">
                                                <span class="w-1.5 h-1.5 rounded-full bg-error"></span>
                                                <span>Dibatalkan</span>
                                            </span>
                                        @else
                                            <span class="inline-flex items-center gap-1.5 px-sm py-0.5 rounded-md bg-warning-container text-on-warning-container font-title text-label-sm">
                                                <span class="w-1.5 h-1.5 rounded-full bg-warning"></span>
                                                <span>Menunggu</span>
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="3" class="py-2xl px-xl text-center text-on-surface-variant font-body text-body-sm">
                                        Belum ada aktivitas setoran maupun transaksi sampah.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Daftar Kartu Mobile --}}
                <ul class="sm:hidden divide-y divide-outline-variant">
                    @forelse ($aktivitasTerbaru as $act)
                        <li class="p-lg flex items-center justify-between gap-md">
                            <div class="min-w-0">
                                <p class="font-title text-title-sm text-on-surface truncate">{{ $act['judul'] }}</p>
                                <div class="flex flex-wrap items-center gap-xs mt-0.5">
                                    <span class="font-body text-label-sm text-on-surface-variant tabular-nums">
                                        {{ $act['tanggal']->translatedFormat('d M Y') }}
                                    </span>
                                    @if ($act['nominal'])
                                        <span class="text-on-surface-variant">&bull;</span>
                                        <span class="font-mono text-mono-sm font-semibold text-primary tabular-nums">
                                            {{ $act['nominal'] }}
                                        </span>
                                    @endif
                                </div>
                            </div>

                            <div class="shrink-0">
                                @if ($act['status'] === 'selesai')
                                    <span class="inline-flex items-center gap-1 px-sm py-0.5 rounded-md bg-success-container text-on-success-container font-title text-label-sm">
                                        Selesai
                                    </span>
                                @elseif ($act['status'] === 'dalam_perjalanan')
                                    <span class="inline-flex items-center gap-1 px-sm py-0.5 rounded-md bg-accent-container text-on-accent-container font-title text-label-sm">
                                        Perjalanan
                                    </span>
                                @elseif ($act['status'] === 'dijadwalkan')
                                    <span class="inline-flex items-center gap-1 px-sm py-0.5 rounded-md bg-primary-container text-primary font-title text-label-sm">
                                        Dijadwalkan
                                    </span>
                                @elseif ($act['status'] === 'dibatalkan')
                                    <span class="inline-flex items-center gap-1 px-sm py-0.5 rounded-md bg-error-container text-on-error-container font-title text-label-sm">
                                        Dibatalkan
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-1 px-sm py-0.5 rounded-md bg-warning-container text-on-warning-container font-title text-label-sm">
                                        Menunggu
                                    </span>
                                @endif
                            </div>
                        </li>
                    @empty
                        <li class="p-2xl text-center font-body text-body-sm text-on-surface-variant">
                            Belum ada aktivitas setoran maupun transaksi sampah.
                        </li>
                    @endforelse
                </ul>
            </div>

            <footer class="px-xl sm:px-2xl py-md border-t border-outline-variant bg-surface">
                <p class="font-body text-body-sm text-on-surface-variant">
                    Menampilkan maksimal 5 transaksi setoran dan penjemputan terbaru Anda.
                </p>
            </footer>
        </article>
    </section>

    <section aria-labelledby="status-pengajuan-heading" class="rounded-2xl bg-surface-container border border-outline-variant overflow-hidden">
        <header class="px-xl sm:px-2xl py-lg border-b border-outline-variant">
            <h2 id="status-pengajuan-heading" class="font-headline text-headline-md text-on-surface">Status Pengajuan</h2>
            <p class="font-body text-body-sm text-on-surface-variant">Pantau pengajuan penjemputan sampah dan penarikan saldo Anda.</p>
        </header>
        <div class="divide-y divide-outline-variant">
            @forelse ($statusPengajuan as $pengajuan)
                <div class="px-xl sm:px-2xl py-md flex flex-wrap items-center justify-between gap-md">
                    <div>
                        <p class="font-title text-title-sm text-on-surface">{{ $pengajuan['jenis'] }} <span class="text-on-surface-variant">· {{ $pengajuan['kode'] }}</span></p>
                        <p class="font-body text-body-sm text-on-surface-variant">{{ $pengajuan['tanggal']->translatedFormat('d M Y') }}@if ($pengajuan['nominal']) · {{ $pengajuan['nominal'] }}@endif</p>
                    </div>
                    @php
                        $labelStatus = match ($pengajuan['status']) {
                            'selesai' => 'Selesai',
                            'dijadwalkan' => 'Dijadwalkan',
                            'dalam_perjalanan' => 'Dalam Perjalanan',
                            'diproses' => 'Diproses',
                            'disetujui' => 'Disetujui',
                            'ditolak', 'gagal' => 'Ditolak',
                            'dibatalkan' => 'Dibatalkan',
                            default => 'Menunggu',
                        };
                        $warnaStatus = in_array($pengajuan['status'], ['selesai'], true)
                            ? 'bg-success-container text-on-success-container'
                            : (in_array($pengajuan['status'], ['ditolak', 'gagal', 'dibatalkan'], true)
                                ? 'bg-error-container text-on-error-container'
                                : 'bg-warning-container text-on-warning-container');
                    @endphp
                    <span class="inline-flex items-center px-sm py-0.5 rounded-md font-title text-label-sm {{ $warnaStatus }}">{{ $labelStatus }}</span>
                </div>
            @empty
                <p class="px-xl sm:px-2xl py-xl font-body text-body-sm text-on-surface-variant">Belum ada pengajuan sampah atau penarikan.</p>
            @endforelse
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });
    </script>
@endsection
