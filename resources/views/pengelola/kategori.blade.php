@extends('layouts.pengelola')

@section('title', 'Kategori & Harga Sampah - DESA-SIRKULAR')
@section('page-title', 'Kategori & Harga Sampah')
@section('page-description', 'Daftar acuan jenis sampah dan standar harga beli resmi yang ditetapkan oleh Admin Desa.')

@section('content')
    <!-- KPI Cards -->
    <section class="grid grid-cols-1 sm:grid-cols-2 gap-lg items-stretch">
        <article class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between">
                <div>
                    <span class="font-label text-label-md text-on-surface-variant">Total kategori</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">
                        {{ number_format($totalKategori, 0, ',', '.') }}
                    </h2>
                </div>
                <div class="w-10 h-10 rounded bg-primary-container text-primary flex items-center justify-center">
                    <i data-lucide="tags" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Seluruh jenis sampah terdaftar</p>
        </article>

        <article class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between">
                <div>
                    <span class="font-label text-label-md text-on-surface-variant">Kategori aktif</span>
                    <h2 class="font-headline text-display-md text-primary tabular-nums mt-xs">
                        {{ number_format($kategoriAktif, 0, ',', '.') }}
                    </h2>
                </div>
                <div class="w-10 h-10 rounded bg-success-container text-success flex items-center justify-center">
                    <i data-lucide="check-circle-2" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-success">Berlaku untuk transaksi setoran</p>
        </article>
    </section>

    <!-- Tabel Kategori & Harga -->
    <section class="bg-surface-container border border-outline-variant rounded-md shadow-sm overflow-hidden mt-lg">
        <div class="p-xl border-b border-outline-variant flex flex-wrap items-center justify-between gap-md">
            <div class="flex flex-wrap items-center gap-md flex-1">
                <div class="relative min-w-[240px] flex-1 max-w-sm">
                    <i data-lucide="search" class="w-4 h-4 text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <input type="search" id="search-kh" oninput="filterKH()"
                        placeholder="Cari kode, nama kategori, atau deskripsi..."
                        class="w-full pl-9 pr-md py-sm rounded border border-outline-variant bg-surface text-body-md text-on-surface focus:border-primary focus:ring-primary">
                </div>

                <div class="relative">
                    <select id="filter-status-kh" onchange="filterKH()"
                        class="appearance-none rounded border border-outline-variant bg-surface text-body-md text-on-surface py-sm pl-md pr-10 focus:border-primary focus:ring-primary cursor-pointer">
                        <option value="">Semua Status</option>
                        <option value="aktif">Aktif</option>
                        <option value="nonaktif">Nonaktif</option>
                    </select>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
            </div>

            <span class="inline-flex items-center gap-xs px-md py-xs rounded-full bg-surface text-on-surface-variant border border-outline-variant font-label text-label-md">
                <i data-lucide="eye" class="w-4 h-4 text-primary"></i>
                <span>Hanya Lihat • Dikelola Admin Desa</span>
            </span>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="kh-table">
                <thead class="bg-surface border-b border-outline-variant">
                    <tr>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Kode</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Jenis Sampah</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Deskripsi</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Harga Standar</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($kategoris as $kat)
                        @php
                            $isAktif    = ($kat->status ?? '') === 'aktif';
                            $satuan     = $kat->satuan ?? 'kg';
                            $hargaAktif = $kat->hargaSampah;
                        @endphp
                        <tr class="hover:bg-surface-container-low" data-status="{{ strtolower($kat->status ?? 'nonaktif') }}">
                            <td class="px-lg py-md font-mono text-mono-sm font-semibold text-primary whitespace-nowrap">
                                {{ $kat->kode_kategori ?? '-' }}
                            </td>
                            <td class="px-lg py-md font-body text-title-sm font-semibold text-on-surface">
                                {{ $kat->nama_kategori }}
                            </td>
                            <td class="px-lg py-md text-body-sm text-on-surface-variant max-w-md">
                                {{ $kat->deskripsi ?: '-' }}
                            </td>
                            <td class="px-lg py-md font-headline text-title-sm text-primary tabular-nums whitespace-nowrap">
                                @if ($hargaAktif)
                                    Rp {{ number_format((float) $hargaAktif->harga_per_kg, 0, ',', '.') }}/{{ $satuan }}
                                @else
                                    <span class="font-body text-body-sm text-on-surface-variant">Belum ada harga</span>
                                @endif
                            </td>
                            <td class="px-lg py-md whitespace-nowrap">
                                @if ($isAktif)
                                    <span class="px-sm py-xs rounded-full bg-success-container text-on-success-container font-label text-label-sm">
                                        Aktif
                                    </span>
                                @else
                                    <span class="px-sm py-xs rounded-full bg-surface border border-outline-variant text-on-surface-variant font-label text-label-sm">
                                        Nonaktif
                                    </span>
                                @endif
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-lg py-2xl text-center text-on-surface-variant font-body text-body-md">
                                Belum ada data kategori dan harga sampah yang ditambahkan oleh Admin Desa.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-xl py-md border-t border-outline-variant bg-surface flex flex-wrap items-center justify-between gap-sm">
            <p class="font-body text-body-sm text-on-surface-variant">
                Penambahan, perubahan harga, atau penonaktifan kategori sampah dilakukan oleh Admin Desa.
            </p>
            <span class="font-body text-body-sm text-on-surface-variant">
                Menampilkan {{ $totalKategori }} kategori
            </span>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });

        function filterKH() {
            const q = document.getElementById('search-kh').value.toLowerCase();
            const status = document.getElementById('filter-status-kh').value;

            document.querySelectorAll('#kh-table tbody tr[data-status]').forEach(row => {
                const matchQ = !q || row.innerText.toLowerCase().includes(q);
                const matchS = !status || row.dataset.status === status;
                row.style.display = (matchQ && matchS) ? '' : 'none';
            });
        }
    </script>
@endsection