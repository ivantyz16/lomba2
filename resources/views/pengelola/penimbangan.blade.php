@extends('layouts.pengelola')

@section('title', 'Riwayat Penimbangan - DESA-SIRKULAR')
@section('page-title', 'Riwayat Penimbangan')

@section('content')
    {{-- 1. KPI CARDS RINGKASAN PENIMBANGAN --}}
    <section aria-label="Ringkasan penimbangan sampah" class="grid grid-cols-1 sm:grid-cols-3 gap-lg items-stretch">
        <article class="rounded-2xl bg-surface-container border border-outline-variant p-xl flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between gap-md">
                <div>
                    <span class="font-title text-label-md text-on-surface-variant">Total Penimbangan</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">
                        {{ number_format($totalPenimbanganBulanIni, 0, ',', '.') }}
                    </h2>
                </div>
                <div class="w-11 h-11 rounded-xl bg-primary-container border border-outline-variant text-primary flex items-center justify-center shrink-0">
                    <i data-lucide="scale" aria-hidden="true" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Transaksi bulan ini</p>
        </article>

        <article class="rounded-2xl bg-surface-container border border-outline-variant p-xl flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between gap-md">
                <div>
                    <span class="font-title text-label-md text-on-surface-variant">Total Berat Ditimbang</span>
                    <h2 class="font-headline text-display-md text-primary tabular-nums mt-xs">
                        {{ rtrim(rtrim(number_format($totalBeratDitimbang, 2, ',', '.'), '0'), ',') }} kg
                    </h2>
                </div>
                <div class="w-11 h-11 rounded-xl bg-success-container border border-success/30 text-success flex items-center justify-center shrink-0">
                    <i data-lucide="package-check" aria-hidden="true" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-primary">Masuk ke stok bank sampah</p>
        </article>

        <article class="rounded-2xl bg-surface-container border border-outline-variant p-xl flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between gap-md">
                <div>
                    <span class="font-title text-label-md text-on-surface-variant">Penimbangan Hari Ini</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">
                        {{ number_format($penimbanganHariIni, 0, ',', '.') }}
                    </h2>
                </div>
                <div class="w-11 h-11 rounded-xl bg-primary-container border border-outline-variant text-primary flex items-center justify-center shrink-0">
                    <i data-lucide="clock" aria-hidden="true" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">{{ now()->translatedFormat('l, d M Y') }}</p>
        </article>
    </section>

    {{-- 2. TABEL & DAFTAR RIWAYAT PENIMBANGAN --}}
    <section aria-labelledby="heading-riwayat-penimbangan"
        class="rounded-2xl bg-surface-container border border-outline-variant overflow-hidden">
        <header class="px-xl sm:px-2xl py-lg border-b border-outline-variant flex flex-col lg:flex-row lg:items-center justify-between gap-md">
            <div>
                <h2 id="heading-riwayat-penimbangan" class="font-headline text-headline-md text-on-surface">
                    Daftar Riwayat Penimbangan
                </h2>
                <p class="font-body text-body-sm text-on-surface-variant">
                    Data penimbangan tercatat otomatis dari transaksi setoran yang telah dikonfirmasi.
                </p>
            </div>

            <div class="flex flex-col sm:flex-row items-stretch sm:items-center gap-sm">
                <div class="relative w-full sm:w-64">
                    <label for="search-timbang" class="sr-only">Cari kode atau nasabah</label>
                    <i data-lucide="search" aria-hidden="true" class="w-4 h-4 text-on-surface-variant absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="search" id="search-timbang" oninput="filterRiwayat()"
                        placeholder="Cari kode atau nasabah..."
                        class="w-full min-h-[44px] pl-10 pr-md py-sm rounded-lg border border-outline-variant bg-surface font-body text-body-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:border-primary">
                </div>

                <div class="relative">
                    <label for="filter-sumber" class="sr-only">Filter sumber setoran</label>
                    <select id="filter-sumber" onchange="filterRiwayat()"
                        class="appearance-none w-full sm:w-auto min-h-[44px] rounded-lg border border-outline-variant bg-surface font-body text-body-sm text-on-surface py-sm pl-md pr-10 focus:outline-none focus:border-primary cursor-pointer">
                        <option value="">Semua Sumber</option>
                        <option value="Langsung">Langsung</option>
                        <option value="Penjemputan">Penjemputan</option>
                    </select>
                    <i data-lucide="chevron-down" aria-hidden="true" class="w-4 h-4 text-on-surface-variant absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
            </div>
        </header>

        {{-- Tabel Desktop (Tanpa Scrollbar Horizontal) --}}
        <div class="hidden lg:block">
            <table class="w-full text-left border-collapse">
                <thead class="bg-surface border-b border-outline-variant">
                    <tr class="text-on-surface-variant font-title text-label-sm uppercase tracking-wider">
                        <th scope="col" class="py-md px-xl w-36">Tanggal</th>
                        <th scope="col" class="py-md px-md w-36">Kode</th>
                        <th scope="col" class="py-md px-md">Nasabah</th>
                        <th scope="col" class="py-md px-md w-36">Sumber</th>
                        <th scope="col" class="py-md px-md">Jenis Sampah</th>
                        <th scope="col" class="py-md px-md w-32">Berat</th>
                        <th scope="col" class="py-md px-xl w-36 text-right">Total Nilai</th>
                    </tr>
                </thead>
                <tbody id="tbody-riwayat" class="divide-y divide-outline-variant font-body text-body-sm">
                    @forelse ($riwayatPenimbangan as $item)
                        @php
                            $setoran     = $item->setoranSampah;
                            $isJemput    = !empty($setoran?->penjemputan_id);
                            $sumberLabel = $isJemput ? 'Penjemputan' : 'Langsung';
                            $satuan      = $item->kategoriSampah->satuan ?? 'kg';
                        @endphp
                        <tr data-sumber="{{ $sumberLabel }}" class="riwayat-timbang-item hover:bg-surface/70 transition-colors">
                            <td class="py-md px-xl font-mono text-mono-sm tabular-nums text-on-surface-variant">
                                {{ $setoran?->tanggal_setoran?->format('d/m/y H:i') ?? '-' }}
                            </td>
                            <td class="py-md px-md font-mono text-mono-sm font-semibold text-primary">
                                {{ $setoran->kode_setoran ?? '-' }}
                            </td>
                            <td class="py-md px-md font-title text-on-surface">
                                {{ $setoran?->masyarakat?->name ?? '-' }}
                            </td>
                            <td class="py-md px-md">
                                @if ($isJemput)
                                    <span class="inline-block px-sm py-0.5 rounded-md bg-surface border border-outline-variant text-on-surface-variant font-title text-label-sm">
                                        Penjemputan
                                    </span>
                                @else
                                    <span class="inline-block px-sm py-0.5 rounded-md bg-primary-container border border-outline-variant text-primary font-title text-label-sm">
                                        Langsung
                                    </span>
                                @endif
                            </td>
                            <td class="py-md px-md text-on-surface">
                                {{ $item->kategoriSampah->nama_kategori ?? '-' }}
                            </td>
                            <td class="py-md px-md font-mono text-mono-sm tabular-nums text-on-surface">
                                {{ rtrim(rtrim(number_format($item->berat, 2, ',', '.'), '0'), ',') }} {{ $satuan }}
                            </td>
                            <td class="py-md px-xl font-mono text-mono-sm font-semibold text-primary text-right tabular-nums">
                                Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="py-2xl px-xl text-center text-on-surface-variant font-body text-body-sm">
                                Belum ada riwayat penimbangan sampah yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Daftar Kartu Mobile & Tablet --}}
        <ul class="lg:hidden divide-y divide-outline-variant">
            @forelse ($riwayatPenimbangan as $item)
                @php
                    $setoran     = $item->setoranSampah;
                    $isJemput    = !empty($setoran?->penjemputan_id);
                    $sumberLabel = $isJemput ? 'Penjemputan' : 'Langsung';
                    $satuan      = $item->kategoriSampah->satuan ?? 'kg';
                @endphp
                <li data-sumber="{{ $sumberLabel }}" class="riwayat-timbang-item p-lg flex flex-col gap-sm">
                    <div class="flex items-center justify-between gap-sm">
                        <span class="font-mono text-mono-sm font-semibold text-primary">{{ $setoran->kode_setoran ?? '-' }}</span>
                        @if ($isJemput)
                            <span class="px-sm py-0.5 rounded-md bg-surface border border-outline-variant text-on-surface-variant font-title text-label-sm">
                                Penjemputan
                            </span>
                        @else
                            <span class="px-sm py-0.5 rounded-md bg-primary-container border border-outline-variant text-primary font-title text-label-sm">
                                Langsung
                            </span>
                        @endif
                    </div>

                    <div>
                        <p class="font-title text-title-sm text-on-surface">{{ $setoran?->masyarakat?->name ?? '-' }}</p>
                        <p class="font-body text-label-sm text-on-surface-variant tabular-nums">
                            {{ $setoran?->tanggal_setoran?->translatedFormat('d M Y, H:i') ?? '-' }} WIB
                        </p>
                    </div>

                    <div class="flex items-center justify-between gap-md pt-xs border-t border-outline-variant text-body-sm">
                        <span class="text-on-surface">
                            {{ $item->kategoriSampah->nama_kategori ?? '-' }}
                            <strong class="font-mono text-mono-sm text-on-surface tabular-nums">
                                ({{ rtrim(rtrim(number_format($item->berat, 2, ',', '.'), '0'), ',') }} {{ $satuan }})
                            </strong>
                        </span>
                        <span class="font-mono text-mono-sm font-semibold text-primary tabular-nums">
                            Rp {{ number_format($item->subtotal, 0, ',', '.') }}
                        </span>
                    </div>
                </li>
            @empty
                <li class="p-2xl text-center font-body text-body-sm text-on-surface-variant">
                    Belum ada riwayat penimbangan sampah yang tercatat.
                </li>
            @endforelse
        </ul>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });

        function filterRiwayat() {
            const q = document.getElementById('search-timbang').value.toLowerCase();
            const s = document.getElementById('filter-sumber').value;

            document.querySelectorAll('.riwayat-timbang-item[data-sumber]').forEach(el => {
                const matchQ = !q || el.innerText.toLowerCase().includes(q);
                const matchS = !s || el.dataset.sumber === s;
                el.classList.toggle('hidden', !(matchQ && matchS));
            });
        }
    </script>
@endsection