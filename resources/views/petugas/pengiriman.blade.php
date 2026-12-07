@extends('layouts.petugas')

@section('title', 'Tugas Pengiriman - DESA-SIRKULAR')
@section('page-title', 'Tugas Pengiriman')

@section('content')
    @php
        $data = $pembelian instanceof \Illuminate\Pagination\AbstractPaginator ? $pembelian->getCollection() : collect($pembelian);
        $totalTugas = $pembelian instanceof \Illuminate\Pagination\AbstractPaginator ? $pembelian->total() : $data->count();
        $jumlahMenunggu = $data->where('status_pengiriman', 'menunggu')->count();
        $jumlahDalamPengiriman = $data->where('status_pengiriman', 'dalam_pengiriman')->count();
        $jumlahTerkirim = $data->where('status_pengiriman', 'terkirim')->count();
    @endphp

    {{-- 1. KPI RINGKASAN PENGIRIMAN --}}
    <section aria-label="Ringkasan tugas pengiriman" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-lg items-stretch">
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
            <p class="font-body text-body-sm text-on-surface-variant">Total pengantaran ke mitra</p>
        </article>

        <article class="rounded-2xl bg-surface-container border border-outline-variant p-xl flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between gap-md">
                <div>
                    <span class="font-title text-label-md text-on-surface-variant">Menunggu</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">{{ $jumlahMenunggu }}</h2>
                </div>
                <div class="w-11 h-11 rounded-xl bg-warning-container border border-warning/30 text-on-warning-container flex items-center justify-center shrink-0">
                    <i data-lucide="clock" aria-hidden="true" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Siap diambil dari bank sampah</p>
        </article>

        <article class="rounded-2xl bg-surface-container border border-outline-variant p-xl flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between gap-md">
                <div>
                    <span class="font-title text-label-md text-on-surface-variant">Dalam Pengiriman</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">{{ $jumlahDalamPengiriman }}</h2>
                </div>
                <div class="w-11 h-11 rounded-xl bg-accent-container border border-outline-variant text-on-accent-container flex items-center justify-center shrink-0">
                    <i data-lucide="truck" aria-hidden="true" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Sedang dalam perjalanan</p>
        </article>

        <article class="rounded-2xl bg-surface-container border border-outline-variant p-xl flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between gap-md">
                <div>
                    <span class="font-title text-label-md text-on-surface-variant">Terkirim</span>
                    <h2 class="font-headline text-display-md text-primary tabular-nums mt-xs">{{ $jumlahTerkirim }}</h2>
                </div>
                <div class="w-11 h-11 rounded-xl bg-success-container border border-success/30 text-success flex items-center justify-center shrink-0">
                    <i data-lucide="package-check" aria-hidden="true" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-primary">Sudah diterima oleh mitra</p>
        </article>
    </section>

    {{-- 2. DAFTAR PENGIRIMAN --}}
    <section aria-labelledby="heading-daftar-pengiriman"
        class="rounded-2xl bg-surface-container border border-outline-variant overflow-hidden">
        <header class="px-xl sm:px-2xl py-lg border-b border-outline-variant flex flex-col lg:flex-row lg:items-center justify-between gap-md">
            <div>
                <h2 id="heading-daftar-pengiriman" class="font-headline text-headline-md text-on-surface">
                    Daftar Pengiriman
                </h2>
                <p class="font-body text-body-sm text-on-surface-variant">
                    Pantau jadwal pengantaran dan perbarui status pengiriman pesanan mitra.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-sm">
                <div class="relative w-full sm:w-64">
                    <label for="search-pengiriman" class="sr-only">Cari kode atau nama mitra</label>
                    <i data-lucide="search" aria-hidden="true" class="w-4 h-4 text-on-surface-variant absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="search" id="search-pengiriman" oninput="filterPengiriman()"
                        placeholder="Cari kode atau nama mitra..."
                        class="w-full min-h-[44px] pl-10 pr-md py-sm rounded-lg border border-outline-variant bg-surface font-body text-body-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:border-primary">
                </div>

                <div class="relative">
                    <label for="filter-status-pengiriman" class="sr-only">Filter status pengiriman</label>
                    <select id="filter-status-pengiriman" onchange="filterPengiriman()"
                        class="appearance-none w-full sm:w-auto min-h-[44px] rounded-lg border border-outline-variant bg-surface font-body text-body-sm text-on-surface py-sm pl-md pr-10 focus:outline-none focus:border-primary cursor-pointer">
                        <option value="">Semua Status</option>
                        <option value="menunggu">Menunggu</option>
                        <option value="dalam_pengiriman">Dalam Pengiriman</option>
                        <option value="terkirim">Terkirim</option>
                    </select>
                    <i data-lucide="chevron-down" aria-hidden="true" class="w-4 h-4 text-on-surface-variant absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
            </div>
        </header>

        {{-- Tabel Desktop (Tanpa Scrollbar Horizontal) --}}
        <div class="hidden lg:block">
            <table class="w-full text-left border-collapse" id="pengiriman-table">
                <thead class="bg-surface border-b border-outline-variant">
                    <tr class="text-on-surface-variant font-title text-label-sm uppercase tracking-wider">
                        <th scope="col" class="py-md px-xl w-36">Kode</th>
                        <th scope="col" class="py-md px-md">Mitra</th>
                        <th scope="col" class="py-md px-md">Bank Sampah</th>
                        <th scope="col" class="py-md px-md w-40">Jadwal</th>
                        <th scope="col" class="py-md px-md w-44">Status</th>
                        <th scope="col" class="py-md px-xl w-36 text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-outline-variant font-body text-body-sm">
                    @forelse ($pembelian as $item)
                        @php
                            $statusKirim = $item->status_pengiriman ?? 'menunggu';
                            $namaBank = $item->bankSampah->nama_bank_sampah ?? $item->bankSampah->nama_bank ?? '-';
                        @endphp
                        <tr class="pengiriman-item hover:bg-surface/70 transition-colors" data-status="{{ $statusKirim }}">
                            <td class="py-md px-xl font-mono text-mono-sm font-semibold text-primary">
                                {{ $item->kode_pembelian }}
                            </td>

                            <td class="py-md px-md">
                                <span class="font-title text-on-surface block">{{ $item->mitra->name ?? '-' }}</span>
                                <span class="font-body text-label-sm text-on-surface-variant">{{ $item->mitra->email ?? '' }}</span>
                            </td>

                            <td class="py-md px-md text-on-surface">
                                {{ $namaBank }}
                            </td>

                            <td class="py-md px-md tabular-nums">
                                @if ($item->jadwal_pengiriman)
                                    <div class="flex flex-col">
                                        <span class="font-medium text-on-surface">
                                            {{ \Carbon\Carbon::parse($item->jadwal_pengiriman)->translatedFormat('d M Y') }}
                                        </span>
                                        <span class="font-mono text-mono-sm text-on-surface-variant">
                                            {{ \Carbon\Carbon::parse($item->jadwal_pengiriman)->format('H:i') }} WIB
                                        </span>
                                    </div>
                                @else
                                    <span class="text-on-surface-variant">-</span>
                                @endif
                            </td>

                            <td class="py-md px-md">
                                @if ($statusKirim === 'terkirim')
                                    <span class="inline-flex items-center gap-xs px-sm py-0.5 rounded-md bg-success-container text-on-success-container font-title text-label-sm">
                                        <i data-lucide="check-circle-2" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                        <span>Terkirim</span>
                                    </span>
                                @elseif ($statusKirim === 'dalam_pengiriman')
                                    <span class="inline-flex items-center gap-xs px-sm py-0.5 rounded-md bg-primary-container border border-outline-variant text-primary font-title text-label-sm">
                                        <i data-lucide="truck" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                        <span>Dalam Pengiriman</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-xs px-sm py-0.5 rounded-md bg-warning-container text-on-warning-container font-title text-label-sm">
                                        <i data-lucide="clock" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                        <span>Menunggu</span>
                                    </span>
                                @endif
                            </td>

                            <td class="py-md px-xl text-right">
                                <a href="{{ route('petugas.pengiriman.detail', ['id' => $item->id]) }}"
                                    class="min-h-[40px] inline-flex items-center justify-center gap-xs px-md py-xs rounded-lg border border-primary bg-primary text-on-primary hover:bg-primary-hover font-title text-label-sm transition-colors">
                                    <i data-lucide="eye" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                    <span>Detail</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-2xl px-xl text-center">
                                <div class="flex flex-col items-center gap-xs text-on-surface-variant">
                                    <div class="w-11 h-11 rounded-xl bg-surface border border-outline-variant flex items-center justify-center">
                                        <i data-lucide="truck" aria-hidden="true" class="w-5 h-5"></i>
                                    </div>
                                    <span class="font-headline text-title-md text-on-surface mt-xs">Belum ada tugas pengiriman</span>
                                    <p class="font-body text-body-sm">Pesanan mitra yang ditugaskan kepada Anda akan muncul di sini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Daftar Kartu Mobile & Tablet --}}
        <ul class="lg:hidden divide-y divide-outline-variant">
            @forelse ($pembelian as $item)
                @php
                    $statusKirim = $item->status_pengiriman ?? 'menunggu';
                    $namaBank = $item->bankSampah->nama_bank_sampah ?? $item->bankSampah->nama_bank ?? '-';
                @endphp
                <li class="pengiriman-item p-lg flex flex-col gap-sm" data-status="{{ $statusKirim }}">
                    <div class="flex items-center justify-between gap-sm">
                        <span class="font-mono text-mono-sm font-semibold text-primary">{{ $item->kode_pembelian }}</span>
                        @if ($statusKirim === 'terkirim')
                            <span class="inline-flex items-center gap-xs px-sm py-0.5 rounded-md bg-success-container text-on-success-container font-title text-label-sm">
                                <i data-lucide="check-circle-2" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                <span>Terkirim</span>
                            </span>
                        @elseif ($statusKirim === 'dalam_pengiriman')
                            <span class="inline-flex items-center gap-xs px-sm py-0.5 rounded-md bg-primary-container border border-outline-variant text-primary font-title text-label-sm">
                                <i data-lucide="truck" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                <span>Dalam Pengiriman</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-xs px-sm py-0.5 rounded-md bg-warning-container text-on-warning-container font-title text-label-sm">
                                <i data-lucide="clock" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                <span>Menunggu</span>
                            </span>
                        @endif
                    </div>

                    <div>
                        <p class="font-title text-title-sm text-on-surface">{{ $item->mitra->name ?? '-' }}</p>
                        <p class="font-body text-body-sm text-on-surface-variant">{{ $namaBank }}</p>
                    </div>

                    <p class="font-body text-label-sm text-on-surface-variant tabular-nums">
                        Jadwal:
                        {{ $item->jadwal_pengiriman
                            ? \Carbon\Carbon::parse($item->jadwal_pengiriman)->translatedFormat('d M Y, H:i') . ' WIB'
                            : '-' }}
                    </p>

                    <div class="pt-xs">
                        <a href="{{ route('petugas.pengiriman.detail', ['id' => $item->id]) }}"
                            class="w-full min-h-[44px] inline-flex items-center justify-center gap-xs px-md py-sm rounded-lg border border-primary bg-primary text-on-primary hover:bg-primary-hover font-title text-label-md transition-colors">
                            <i data-lucide="eye" aria-hidden="true" class="w-4 h-4"></i>
                            <span>Detail Tugas</span>
                        </a>
                    </div>
                </li>
            @empty
                <li class="p-2xl text-center">
                    <div class="flex flex-col items-center gap-xs text-on-surface-variant">
                        <div class="w-11 h-11 rounded-xl bg-surface border border-outline-variant flex items-center justify-center">
                            <i data-lucide="truck" aria-hidden="true" class="w-5 h-5"></i>
                        </div>
                        <span class="font-headline text-title-md text-on-surface mt-xs">Belum ada tugas pengiriman</span>
                        <p class="font-body text-body-sm">Pesanan mitra yang ditugaskan kepada Anda akan muncul di sini.</p>
                    </div>
                </li>
            @endforelse
        </ul>

        @if ($pembelian instanceof \Illuminate\Pagination\AbstractPaginator && $pembelian->hasPages())
            <footer class="px-xl sm:px-2xl py-md border-t border-outline-variant bg-surface">
                {{ $pembelian->links() }}
            </footer>
        @endif
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });

        function filterPengiriman() {
            const q = document.getElementById('search-pengiriman').value.toLowerCase();
            const status = document.getElementById('filter-status-pengiriman').value;

            document.querySelectorAll('.pengiriman-item[data-status]').forEach(el => {
                const matchQ = !q || el.innerText.toLowerCase().includes(q);
                const matchS = !status || el.dataset.status === status;
                el.classList.toggle('hidden', !(matchQ && matchS));
            });
        }
    </script>
@endsection