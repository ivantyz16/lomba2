@extends('layouts.pengelola')

@section('title', 'Dashboard Pengelola - DESA-SIRKULAR')
@section('page-title', 'Dashboard')

@section('content')
    @php
        $formatRupiah = fn ($nilai) => 'Rp ' . number_format((float) $nilai, 0, ',', '.');
        $formatBerat  = fn ($nilai) => rtrim(rtrim(number_format((float) $nilai, 2, ',', '.'), '0'), ',') . ' kg';

        $setoranTerbaru     = $setoranTerbaru ?? collect();
        $pembelianTerbaru   = $pembelianTerbaru ?? collect();
        $penjemputanTerbaru = $penjemputanTerbaru ?? collect();

        $totalPengajuan         = $totalPengajuan ?? 0;
        $setoranHariIni         = $setoranHariIni ?? 0;
        $totalStok              = $totalStok ?? 0;
        $totalPembelianMenunggu = $totalPembelianMenunggu ?? 0;
    @endphp

    {{-- 1. BANNER SAMBUTAN & RINGKASAN PENGELOLA --}}
    <section aria-labelledby="pengelola-welcome-heading"
        class="rounded-2xl bg-surface-container border border-outline-variant p-xl sm:p-2xl flex flex-col lg:flex-row lg:items-center justify-between gap-lg">
        <div class="flex items-start sm:items-center gap-lg min-w-0">
            <div class="w-12 h-12 rounded-2xl bg-primary-container border border-outline-variant text-primary flex items-center justify-center shrink-0">
                <i data-lucide="recycle" aria-hidden="true" class="w-6 h-6"></i>
            </div>

            <div class="min-w-0">
                <span class="px-sm py-0.5 rounded-md bg-primary-container border border-outline-variant text-primary font-title text-label-sm inline-flex items-center gap-1.5">
                    <span class="w-2 h-2 rounded-full bg-primary"></span>
                    <span>Operasional Unit Aktif</span>
                </span>

                <h2 id="pengelola-welcome-heading" class="mt-xs font-headline text-headline-md text-on-surface">
                    Ringkasan Operasional Bank Sampah
                </h2>
                <p class="font-body text-body-sm text-on-surface-variant">
                    Pantau pengajuan setoran warga, ketersediaan stok terpilah, pembelian mitra, dan jadwal penjemputan.
                </p>
            </div>
        </div>

        <div class="flex flex-wrap items-center gap-sm shrink-0">
            <a href="{{ route('pengelola.setoran') }}"
                class="min-h-[44px] inline-flex items-center justify-center gap-xs px-lg py-sm rounded-lg border border-primary bg-primary text-on-primary hover:bg-primary-hover active:scale-[0.99] font-title text-label-md transition-all">
                <i data-lucide="inbox" aria-hidden="true" class="w-4 h-4"></i>
                <span>Kelola Setoran</span>
            </a>

            <a href="{{ route('pengelola.stok') }}"
                class="min-h-[44px] inline-flex items-center justify-center gap-xs px-lg py-sm rounded-lg border border-outline-variant bg-surface hover:border-primary text-on-surface hover:text-primary font-title text-label-md transition-colors">
                <i data-lucide="package" aria-hidden="true" class="w-4 h-4 text-primary"></i>
                <span>Monitoring Stok</span>
            </a>
        </div>
    </section>

    {{-- 2. 4 KPI CARDS RINGKASAN OPERASIONAL --}}
    <section aria-label="Ringkasan statistik operasional" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-lg items-stretch">
        {{-- Pengajuan Setoran --}}
        <article class="rounded-2xl bg-surface-container border border-outline-variant p-xl flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between gap-md">
                <div>
                    <span class="font-title text-label-md text-on-surface-variant">Pengajuan Setoran</span>
                    <h3 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">
                        {{ number_format($totalPengajuan, 0, ',', '.') }}
                    </h3>
                </div>
                <div class="w-11 h-11 rounded-xl bg-warning-container border border-warning/30 text-on-warning-container flex items-center justify-center shrink-0">
                    <i data-lucide="clock" aria-hidden="true" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Menunggu proses pengelola</p>
        </article>

        {{-- Setoran Hari Ini --}}
        <article class="rounded-2xl bg-surface-container border border-outline-variant p-xl flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between gap-md">
                <div>
                    <span class="font-title text-label-md text-on-surface-variant">Setoran Hari Ini</span>
                    <h3 class="font-headline text-display-md text-primary tabular-nums mt-xs">
                        {{ number_format($setoranHariIni, 0, ',', '.') }}
                    </h3>
                </div>
                <div class="w-11 h-11 rounded-xl bg-success-container border border-success/30 text-success flex items-center justify-center shrink-0">
                    <i data-lucide="check-circle-2" aria-hidden="true" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-primary">Transaksi hari ini</p>
        </article>

        {{-- Total Stok Tersedia --}}
        <article class="rounded-2xl bg-surface-container border border-outline-variant p-xl flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between gap-md">
                <div>
                    <span class="font-title text-label-md text-on-surface-variant">Total Stok Tersedia</span>
                    <h3 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">
                        {{ $formatBerat($totalStok) }}
                    </h3>
                </div>
                <div class="w-11 h-11 rounded-xl bg-primary-container border border-outline-variant text-primary flex items-center justify-center shrink-0">
                    <i data-lucide="package" aria-hidden="true" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Akumulasi berat sampah</p>
        </article>

        {{-- Pembelian Menunggu --}}
        <article class="rounded-2xl bg-surface-container border border-outline-variant p-xl flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between gap-md">
                <div>
                    <span class="font-title text-label-md text-on-surface-variant">Pembelian Menunggu</span>
                    <h3 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">
                        {{ number_format($totalPembelianMenunggu, 0, ',', '.') }}
                    </h3>
                </div>
                <div class="w-11 h-11 rounded-xl bg-accent-container border border-outline-variant text-on-accent-container flex items-center justify-center shrink-0">
                    <i data-lucide="handshake" aria-hidden="true" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Pengajuan dari mitra</p>
        </article>
    </section>

    {{-- 3. SETORAN TERBARU & PEMBELIAN MITRA --}}
    <section aria-label="Setoran terbaru dan pembelian mitra" class="grid grid-cols-1 xl:grid-cols-12 gap-lg items-stretch">
        {{-- Kolom Kiri (8 Kolom): Setoran Terbaru --}}
        <article aria-labelledby="heading-setoran-terbaru"
            class="xl:col-span-8 rounded-2xl bg-surface-container border border-outline-variant flex flex-col justify-between overflow-hidden">
            <div>
                <header class="px-xl sm:px-2xl py-lg border-b border-outline-variant flex flex-wrap items-center justify-between gap-md">
                    <div>
                        <h2 id="heading-setoran-terbaru" class="font-headline text-headline-md text-on-surface">
                            Setoran Terbaru
                        </h2>
                        <p class="font-body text-body-sm text-on-surface-variant">
                            Aktivitas penyetoran sampah dari masyarakat.
                        </p>
                    </div>
                    <a href="{{ route('pengelola.setoran') }}"
                        class="min-h-[38px] inline-flex items-center gap-xs px-md py-xs rounded-lg border border-outline-variant bg-surface hover:border-primary text-primary font-title text-label-sm transition-colors shrink-0">
                        <span>Lihat Semua</span>
                        <i data-lucide="arrow-right" aria-hidden="true" class="w-3.5 h-3.5"></i>
                    </a>
                </header>

                {{-- Tabel Desktop (Tanpa Scrollbar Horizontal) --}}
                <div class="hidden md:block">
                    <table class="w-full text-left border-collapse">
                        <thead class="bg-surface border-b border-outline-variant">
                            <tr class="text-on-surface-variant font-title text-label-sm uppercase tracking-wider">
                                <th scope="col" class="py-md px-xl w-36">Kode</th>
                                <th scope="col" class="py-md px-md">Masyarakat</th>
                                <th scope="col" class="py-md px-md w-28">Berat</th>
                                <th scope="col" class="py-md px-md w-36 text-right">Total Nilai</th>
                                <th scope="col" class="py-md px-xl w-36 text-right">Status</th>
                            </tr>
                        </thead>
                        <tbody class="divide-y divide-outline-variant font-body text-body-sm">
                            @forelse ($setoranTerbaru as $setoran)
                                @php
                                    $status = strtolower($setoran->status ?? '');
                                    $statusClass = match ($status) {
                                        'selesai', 'diterima', 'disetujui' => 'bg-success-container text-on-success-container',
                                        'ditolak', 'dibatalkan' => 'bg-error-container text-on-error-container',
                                        'diproses', 'diajukan' => 'bg-primary-container border border-outline-variant text-primary',
                                        default => 'bg-warning-container text-on-warning-container',
                                    };
                                @endphp
                                <tr class="hover:bg-surface/70 transition-colors">
                                    <td class="py-md px-xl font-mono text-mono-sm font-semibold text-primary">
                                        {{ $setoran->kode_setoran }}
                                    </td>
                                    <td class="py-md px-md font-title text-on-surface">
                                        {{ $setoran->masyarakat->name ?? 'Masyarakat' }}
                                    </td>
                                    <td class="py-md px-md font-mono text-mono-sm tabular-nums text-on-surface-variant">
                                        {{ $formatBerat($setoran->total_berat) }}
                                    </td>
                                    <td class="py-md px-md text-right font-mono text-mono-sm font-semibold tabular-nums text-on-surface">
                                        {{ $formatRupiah($setoran->total_nilai) }}
                                    </td>
                                    <td class="py-md px-xl text-right">
                                        <span class="inline-block rounded-md px-sm py-0.5 font-title text-label-sm {{ $statusClass }}">
                                            {{ ucfirst(str_replace('_', ' ', $setoran->status ?? 'Menunggu')) }}
                                        </span>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="py-2xl px-xl text-center">
                                        <p class="font-title text-title-sm text-on-surface">Belum ada data setoran</p>
                                        <p class="mt-xs font-body text-body-sm text-on-surface-variant">
                                            Setoran masyarakat akan muncul di sini.
                                        </p>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>

                {{-- Daftar Kartu Mobile --}}
                <ul class="md:hidden divide-y divide-outline-variant">
                    @forelse ($setoranTerbaru as $setoran)
                        @php
                            $status = strtolower($setoran->status ?? '');
                            $statusClass = match ($status) {
                                'selesai', 'diterima', 'disetujui' => 'bg-success-container text-on-success-container',
                                'ditolak', 'dibatalkan' => 'bg-error-container text-on-error-container',
                                'diproses', 'diajukan' => 'bg-primary-container border border-outline-variant text-primary',
                                default => 'bg-warning-container text-on-warning-container',
                            };
                        @endphp
                        <li class="p-lg flex flex-col gap-xs">
                            <div class="flex items-center justify-between gap-sm">
                                <span class="font-mono text-mono-sm font-semibold text-primary">{{ $setoran->kode_setoran }}</span>
                                <span class="rounded-md px-sm py-0.5 font-title text-label-sm {{ $statusClass }}">
                                    {{ ucfirst(str_replace('_', ' ', $setoran->status ?? 'Menunggu')) }}
                                </span>
                            </div>
                            <p class="font-title text-title-sm text-on-surface">{{ $setoran->masyarakat->name ?? 'Masyarakat' }}</p>
                            <div class="flex items-center justify-between gap-sm pt-xs border-t border-outline-variant text-label-sm">
                                <span class="font-mono text-on-surface-variant tabular-nums">{{ $formatBerat($setoran->total_berat) }}</span>
                                <span class="font-mono font-semibold text-primary tabular-nums">{{ $formatRupiah($setoran->total_nilai) }}</span>
                            </div>
                        </li>
                    @empty
                        <li class="p-2xl text-center">
                            <p class="font-title text-title-sm text-on-surface">Belum ada data setoran</p>
                            <p class="mt-xs font-body text-body-sm text-on-surface-variant">
                                Setoran masyarakat akan muncul di sini.
                            </p>
                        </li>
                    @endforelse
                </ul>
            </div>

            <footer class="px-xl sm:px-2xl py-md border-t border-outline-variant bg-surface">
                <p class="font-body text-body-sm text-on-surface-variant">
                    Menampilkan maksimal 5 transaksi setoran terbaru.
                </p>
            </footer>
        </article>

        {{-- Kolom Kanan (4 Kolom): Pembelian Mitra Terbaru --}}
        <article aria-labelledby="heading-pembelian-mitra"
            class="xl:col-span-4 rounded-2xl bg-surface-container border border-outline-variant flex flex-col justify-between overflow-hidden">
            <div>
                <header class="px-xl py-lg border-b border-outline-variant flex items-center justify-between gap-md">
                    <div>
                        <h2 id="heading-pembelian-mitra" class="font-headline text-headline-md text-on-surface">
                            Pembelian Mitra
                        </h2>
                        <p class="font-body text-body-sm text-on-surface-variant">
                            Pengajuan pembelian terbaru
                        </p>
                    </div>
                    <a href="{{ route('pengelola.pembelian.index') }}"
                        class="min-h-[38px] inline-flex items-center gap-xs px-md py-xs rounded-lg border border-outline-variant bg-surface hover:border-primary text-primary font-title text-label-sm transition-colors shrink-0">
                        <span>Kelola</span>
                        <i data-lucide="arrow-right" aria-hidden="true" class="w-3.5 h-3.5"></i>
                    </a>
                </header>

                <div class="divide-y divide-outline-variant">
                    @forelse ($pembelianTerbaru as $pembelian)
                        @php
                            $statusBeli = strtolower($pembelian->status ?? '');
                            $kelasBeli = match ($statusBeli) {
                                'selesai', 'disetujui', 'diterima' => 'bg-success-container text-on-success-container',
                                'ditolak', 'dibatalkan' => 'bg-error-container text-on-error-container',
                                default => 'bg-warning-container text-on-warning-container',
                            };
                        @endphp
                        <div class="px-xl py-lg hover:bg-surface/70 transition-colors">
                            <div class="flex items-start justify-between gap-sm">
                                <div class="min-w-0">
                                    <p class="font-title text-title-sm text-on-surface truncate">
                                        {{ $pembelian->mitra->name ?? 'Mitra' }}
                                    </p>
                                    <p class="mt-0.5 font-mono text-mono-sm text-on-surface-variant">
                                        {{ $pembelian->kode_pembelian }}
                                    </p>
                                </div>
                                <span class="rounded-md px-sm py-0.5 font-title text-label-sm shrink-0 {{ $kelasBeli }}">
                                    {{ ucfirst(str_replace('_', ' ', $pembelian->status ?? 'Menunggu')) }}
                                </span>
                            </div>
                            <div class="mt-sm pt-sm border-t border-outline-variant flex items-center justify-between gap-sm">
                                <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">
                                    {{ $formatBerat($pembelian->total_berat) }}
                                </span>
                                <span class="font-mono text-mono-sm font-semibold text-primary tabular-nums">
                                    {{ $formatRupiah($pembelian->total_harga) }}
                                </span>
                            </div>
                        </div>
                    @empty
                        <div class="px-xl py-2xl text-center">
                            <p class="font-title text-title-sm text-on-surface">Belum ada pembelian</p>
                            <p class="mt-xs font-body text-body-sm text-on-surface-variant">
                                Pengajuan pembelian mitra akan muncul di sini.
                            </p>
                        </div>
                    @endforelse
                </div>
            </div>

            <footer class="px-xl py-md border-t border-outline-variant bg-surface">
                <p class="font-body text-body-sm text-on-surface-variant">
                    Pembaruan pengajuan pembelian stok oleh mitra.
                </p>
            </footer>
        </article>
    </section>

    {{-- 4. PERMINTAAN PENJEMPUTAN TERBARU --}}
    <section aria-labelledby="heading-penjemputan-terbaru"
        class="rounded-2xl bg-surface-container border border-outline-variant overflow-hidden">
        <header class="px-xl sm:px-2xl py-lg border-b border-outline-variant flex flex-wrap items-center justify-between gap-md">
            <div>
                <h2 id="heading-penjemputan-terbaru" class="font-headline text-headline-md text-on-surface">
                    Permintaan Penjemputan
                </h2>
                <p class="font-body text-body-sm text-on-surface-variant">
                    Permintaan penjemputan sampah terbaru dari masyarakat.
                </p>
            </div>
            <a href="{{ route('pengelola.monitoring.penjemputan') }}"
                class="min-h-[38px] inline-flex items-center gap-xs px-md py-xs rounded-lg border border-outline-variant bg-surface hover:border-primary text-primary font-title text-label-sm transition-colors shrink-0">
                <span>Monitoring Penjemputan</span>
                <i data-lucide="arrow-right" aria-hidden="true" class="w-3.5 h-3.5"></i>
            </a>
        </header>

        {{-- Tabel Desktop (Tanpa Scrollbar Horizontal) --}}
        <div class="hidden lg:block">
            <table class="w-full text-left border-collapse">
                <thead class="bg-surface border-b border-outline-variant">
                    <tr class="text-on-surface-variant font-title text-label-sm uppercase tracking-wider">
                        <th scope="col" class="py-md px-xl w-36">Kode</th>
                        <th scope="col" class="py-md px-md w-44">Masyarakat</th>
                        <th scope="col" class="py-md px-md">Alamat Penjemputan</th>
                        <th scope="col" class="py-md px-md w-40">Jadwal</th>
                        <th scope="col" class="py-md px-md w-40">Petugas</th>
                        <th scope="col" class="py-md px-xl w-40 text-right">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant font-body text-body-sm">
                    @forelse ($penjemputanTerbaru as $item)
                        @php
                            $statusJemput = strtolower($item->status ?? '');
                            $warnaJemput = match ($statusJemput) {
                                'selesai', 'diambil' => 'bg-success-container text-on-success-container',
                                'ditolak', 'dibatalkan' => 'bg-error-container text-on-error-container',
                                'dijadwalkan' => 'bg-primary-container border border-outline-variant text-primary',
                                'diproses', 'dalam_perjalanan' => 'bg-accent-container text-on-accent-container',
                                default => 'bg-warning-container text-on-warning-container',
                            };
                        @endphp
                        <tr class="hover:bg-surface/70 transition-colors">
                            <td class="py-md px-xl font-mono text-mono-sm font-semibold text-primary">
                                {{ $item->kode_penjemputan }}
                            </td>
                            <td class="py-md px-md font-title text-on-surface">
                                {{ $item->masyarakat->name ?? 'Masyarakat' }}
                            </td>
                            <td class="py-md px-md text-on-surface-variant">
                                <span class="line-clamp-2 break-words">{{ $item->alamat_penjemputan ?? '-' }}</span>
                            </td>
                            <td class="py-md px-md font-mono text-mono-sm tabular-nums text-on-surface">
                                {{ $item->jadwal_penjemputan
                                    ? \Carbon\Carbon::parse($item->jadwal_penjemputan)->translatedFormat('d M Y, H:i')
                                    : '-' }}
                            </td>
                            <td class="py-md px-md">
                                @if ($item->petugas)
                                    <span class="font-title text-on-surface">{{ $item->petugas->name }}</span>
                                @else
                                    <span class="text-on-surface-variant italic">Belum ditugaskan</span>
                                @endif
                            </td>
                            <td class="py-md px-xl text-right">
                                <span class="inline-block rounded-md px-sm py-0.5 font-title text-label-sm {{ $warnaJemput }}">
                                    {{ ucfirst(str_replace('_', ' ', $item->status ?? 'Menunggu')) }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-2xl px-xl text-center">
                                <p class="font-title text-title-sm text-on-surface">Belum ada permintaan penjemputan</p>
                                <p class="mt-xs font-body text-body-sm text-on-surface-variant">
                                    Permintaan penjemputan dari masyarakat akan ditampilkan di sini.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Daftar Kartu Mobile & Tablet --}}
        <ul class="lg:hidden divide-y divide-outline-variant">
            @forelse ($penjemputanTerbaru as $item)
                @php
                    $statusJemput = strtolower($item->status ?? '');
                    $warnaJemput = match ($statusJemput) {
                        'selesai', 'diambil' => 'bg-success-container text-on-success-container',
                        'ditolak', 'dibatalkan' => 'bg-error-container text-on-error-container',
                        'dijadwalkan' => 'bg-primary-container border border-outline-variant text-primary',
                        'diproses', 'dalam_perjalanan' => 'bg-accent-container text-on-accent-container',
                        default => 'bg-warning-container text-on-warning-container',
                    };
                @endphp
                <li class="p-lg flex flex-col gap-xs">
                    <div class="flex items-center justify-between gap-sm">
                        <span class="font-mono text-mono-sm font-semibold text-primary">{{ $item->kode_penjemputan }}</span>
                        <span class="rounded-md px-sm py-0.5 font-title text-label-sm {{ $warnaJemput }}">
                            {{ ucfirst(str_replace('_', ' ', $item->status ?? 'Menunggu')) }}
                        </span>
                    </div>
                    <p class="font-title text-title-sm text-on-surface">{{ $item->masyarakat->name ?? 'Masyarakat' }}</p>
                    <p class="font-body text-body-sm text-on-surface-variant break-words">{{ $item->alamat_penjemputan ?? '-' }}</p>
                    <div class="flex flex-wrap items-center justify-between gap-sm pt-xs border-t border-outline-variant text-label-sm text-on-surface-variant">
                        <span class="tabular-nums">
                            {{ $item->jadwal_penjemputan
                                ? \Carbon\Carbon::parse($item->jadwal_penjemputan)->translatedFormat('d M Y, H:i')
                                : '-' }}
                        </span>
                        <span>Petugas: <strong class="font-title text-on-surface">{{ $item->petugas->name ?? 'Belum ditugaskan' }}</strong></span>
                    </div>
                </li>
            @empty
                <li class="p-2xl text-center">
                    <p class="font-title text-title-sm text-on-surface">Belum ada permintaan penjemputan</p>
                    <p class="mt-xs font-body text-body-sm text-on-surface-variant">
                        Permintaan penjemputan dari masyarakat akan ditampilkan di sini.
                    </p>
                </li>
            @endforelse
        </ul>
    </section>

    {{-- 5. INFORMASI PENGELOLAAN --}}
    <aside aria-label="Informasi pengelolaan bank sampah"
        class="rounded-2xl border border-outline-variant bg-primary-container/50 p-xl flex items-start gap-md">
        <div class="w-10 h-10 rounded-xl bg-surface-container border border-outline-variant text-primary flex items-center justify-center shrink-0">
            <i data-lucide="info" aria-hidden="true" class="w-5 h-5"></i>
        </div>
        <div>
            <h3 class="font-headline text-title-md text-on-surface">Informasi Pengelolaan</h3>
            <p class="mt-xs font-body text-body-sm text-on-surface-variant leading-relaxed">
                Pantau pengajuan setoran, ketersediaan stok, pembelian mitra, dan permintaan penjemputan secara berkala agar operasional bank sampah berjalan lancar.
            </p>
        </div>
    </aside>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });
    </script>
@endsection