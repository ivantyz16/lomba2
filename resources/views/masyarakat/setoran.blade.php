@extends('layouts.app')

@section('title', 'Riwayat Setoran - DESA-SIRKULAR')
@section('page-title', 'Riwayat Setoran')
@section('page-description', 'Daftar transaksi setoran sampah beserta rincian penimbangan dan nilai saldo.')

@section('content')
    <!-- A. 4 KPI Cards -->
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-lg items-stretch">
        <article class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between">
                <div>
                    <span class="font-label text-label-md text-on-surface-variant">Total Setoran</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">{{ $totalSetoran }}</h2>
                </div>
                <div class="w-10 h-10 rounded bg-primary-container text-primary flex items-center justify-center">
                    <i data-lucide="package-check" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Jumlah transaksi setoran Anda</p>
        </article>

        <article class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between">
                <div>
                    <span class="font-label text-label-md text-on-surface-variant">Total Berat</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">
                        {{ rtrim(rtrim(number_format($totalBerat, 2, ',', '.'), '0'), ',') }} kg
                    </h2>
                </div>
                <div class="w-10 h-10 rounded bg-primary-container text-primary flex items-center justify-center">
                    <i data-lucide="scale" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Akumulasi sampah terpilah</p>
        </article>

        <article class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between">
                <div>
                    <span class="font-label text-label-md text-on-surface-variant">Total Nilai Setoran</span>
                    <h2 class="font-headline text-display-md text-primary tabular-nums mt-xs">
                        Rp{{ number_format($totalNilai, 0, ',', '.') }}
                    </h2>
                </div>
                <div class="w-10 h-10 rounded bg-success-container text-success flex items-center justify-center">
                    <i data-lucide="wallet" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-success">Masuk ke saldo tabungan</p>
        </article>

        <article class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between">
                <div>
                    <span class="font-label text-label-md text-on-surface-variant">Menunggu Konfirmasi</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">{{ $menungguKonfirmasi }}</h2>
                </div>
                <div class="w-10 h-10 rounded bg-warning-container text-on-warning-container flex items-center justify-center">
                    <i data-lucide="clock" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Menunggu verifikasi pengelola</p>
        </article>
    </section>

    <!-- B. Riwayat Setoran & C. Detail Setoran -->
    <div class="grid grid-cols-1 lg:grid-cols-12 gap-xl items-start mt-lg">
        <!-- B. Riwayat Setoran -->
        <section class="lg:col-span-7 bg-surface-container border border-outline-variant rounded-md shadow-sm overflow-hidden">
            <div class="p-xl border-b border-outline-variant flex flex-col gap-xs">
                <h2 class="font-headline text-title-lg text-on-surface">Riwayat Setoran</h2>
                <p class="font-body text-body-sm text-on-surface-variant">Cari kode setoran atau filter berdasarkan tanggal dan status.</p>
            </div>

            <!-- Filter Bar -->
            <div class="p-lg bg-surface border-b border-outline-variant grid grid-cols-1 sm:grid-cols-3 gap-md">
                <div class="flex flex-col gap-xs">
                    <label for="search-kode" class="font-label text-label-sm text-on-surface-variant">Pencarian Kode Setoran</label>
                    <div class="relative">
                        <i data-lucide="search" class="w-4 h-4 text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2"></i>
                        <input id="search-kode" type="search" oninput="filterSetoran()" placeholder="Cari STR-..."
                            class="w-full pl-9 pr-md py-sm rounded border border-outline-variant bg-surface-container text-body-sm text-on-surface">
                    </div>
                </div>
                <div class="flex flex-col gap-xs">
                    <label for="filter-tanggal" class="font-label text-label-sm text-on-surface-variant">Filter Tanggal</label>
                    <input id="filter-tanggal" type="date" onchange="filterSetoran()"
                        class="w-full px-md py-sm rounded border border-outline-variant bg-surface-container text-body-sm text-on-surface">
                </div>
                <div class="flex flex-col gap-xs">
                    <label for="filter-status" class="font-label text-label-sm text-on-surface-variant">Filter Status</label>
                    <select id="filter-status" onchange="filterSetoran()"
                        class="w-full px-md py-sm rounded border border-outline-variant bg-surface-container text-body-sm text-on-surface">
                        <option value="">Semua Status</option>
                        <option value="Selesai">Selesai</option>
                        <option value="Menunggu">Menunggu</option>
                    </select>
                </div>
            </div>

            <div class="overflow-x-auto">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-surface border-b border-outline-variant">
                        <tr>
                            <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Kode Setoran</th>
                            <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Tanggal</th>
                            <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Berat</th>
                            <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Total Nilai</th>
                            <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Status</th>
                            <th class="px-lg py-md font-label text-label-md text-on-surface-variant text-right">Aksi</th>
                        </tr>
                    </thead>
                    <tbody id="tbody-setoran" class="divide-y divide-outline-variant">
                        @forelse ($setorans as $index => $str)
                            @php
                                $isSelesai = strtolower($str->status) === 'selesai';
                                $statusLabel = $isSelesai ? 'Selesai' : 'Menunggu';
                            @endphp
                            <tr data-kode="{{ $str->kode_setoran }}"
                                data-date="{{ $str->tanggal_setoran->format('Y-m-d') }}"
                                data-status="{{ $statusLabel }}"
                                class="setoran-row hover:bg-surface-container-low {{ $index === 0 ? 'bg-surface-container-low/60' : '' }}">
                                <td class="px-lg py-md font-mono text-mono-sm font-semibold text-primary whitespace-nowrap">
                                    {{ $str->kode_setoran }}
                                </td>
                                <td class="px-lg py-md text-body-sm tabular-nums whitespace-nowrap">
                                    {{ $str->tanggal_setoran->translatedFormat('d M Y') }}
                                </td>
                                <td class="px-lg py-md font-mono text-mono-sm tabular-nums whitespace-nowrap">
                                    {{ rtrim(rtrim(number_format($str->total_berat, 2, ',', '.'), '0'), ',') }} kg
                                </td>
                                <td class="px-lg py-md font-mono text-mono-sm font-semibold tabular-nums whitespace-nowrap">
                                    Rp{{ number_format($str->total_nilai, 0, ',', '.') }}
                                </td>
                                <td class="px-lg py-md whitespace-nowrap">
                                    @if ($isSelesai)
                                        <span class="px-sm py-xs rounded-full bg-success-container text-on-success-container font-label text-label-sm">
                                            Selesai
                                        </span>
                                    @else
                                        <span class="px-sm py-xs rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">
                                            Menunggu
                                        </span>
                                    @endif
                                </td>
                                <td class="px-lg py-md text-right whitespace-nowrap">
                                    <button type="button" onclick="showDetail('{{ $str->kode_setoran }}', this)"
                                        class="px-sm py-xs rounded border border-outline-variant bg-surface font-label text-label-sm hover:bg-surface-container-low">
                                        Detail
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="px-lg py-2xl text-center text-on-surface-variant font-body text-body-md">
                                    Belum ada riwayat transaksi setoran sampah.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </section>

        <!-- C. Detail Setoran -->
        <aside id="detail-setoran" class="lg:col-span-5 bg-surface-container border border-outline-variant rounded-md shadow-sm p-xl flex flex-col gap-lg">
            @if ($firstSetoran)
                @php
                    $firstIsSelesai = strtolower($firstSetoran->status) === 'selesai';
                @endphp
                <div class="border-b border-outline-variant pb-md flex flex-col items-start gap-xs">
                    <div class="w-full flex items-center justify-between gap-sm">
                        <h2 id="detail-title" class="font-headline text-title-lg text-on-surface">
                            Detail Setoran {{ $firstSetoran->kode_setoran }}
                        </h2>
                        <span id="detail-badge"
                            class="px-sm py-xs rounded-full font-label text-label-sm {{ $firstIsSelesai ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">
                            {{ $firstIsSelesai ? 'Selesai' : 'Menunggu' }}
                        </span>
                    </div>
                    <p id="detail-meta" class="font-body text-body-sm text-on-surface-variant">
                        {{ $firstSetoran->tanggal_setoran->translatedFormat('d F Y') }} · {{ $firstSetoran->bankSampah->nama_bank ?? 'Bank Sampah' }}
                    </p>
                    <p id="detail-sumber" class="font-body text-body-sm text-primary font-medium">
                        {{ $firstSetoran->penjemputan_id
                            ? 'Via Penjemputan (' . ($firstSetoran->permintaanPenjemputan->kode_penjemputan ?? '-') . ')'
                            : 'Setoran Langsung di Bank Sampah' }}
                    </p>
                </div>

                <div class="flex flex-col gap-sm">
                    <h3 class="font-headline text-title-sm text-on-surface">Rincian sampah</h3>
                    <div class="border border-outline-variant rounded overflow-hidden">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-surface border-b border-outline-variant">
                                <tr>
                                    <th class="px-md py-sm font-label text-label-sm text-on-surface-variant">Jenis</th>
                                    <th class="px-md py-sm font-label text-label-sm text-on-surface-variant">Berat</th>
                                    <th class="px-md py-sm font-label text-label-sm text-on-surface-variant">Harga/kg</th>
                                    <th class="px-md py-sm font-label text-label-sm text-on-surface-variant text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody id="detail-items" class="divide-y divide-outline-variant">
                                @foreach ($firstSetoran->detailSetoran as $det)
                                    <tr>
                                        <td class="px-md py-sm text-body-sm">{{ $det->kategoriSampah->nama_kategori ?? '-' }}</td>
                                        <td class="px-md py-sm font-mono text-mono-sm tabular-nums">
                                            {{ rtrim(rtrim(number_format($det->berat, 2, ',', '.'), '0'), ',') }} {{ $det->kategoriSampah->satuan ?? 'kg' }}
                                        </td>
                                        <td class="px-md py-sm font-mono text-mono-sm tabular-nums">
                                            Rp{{ number_format($det->harga_per_kg, 0, ',', '.') }}
                                        </td>
                                        <td class="px-md py-sm font-mono text-mono-sm font-semibold tabular-nums text-right">
                                            Rp{{ number_format($det->subtotal, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>

                <div class="p-md rounded border border-outline-variant bg-surface flex flex-col gap-xs">
                    <div class="flex items-center justify-between text-body-sm">
                        <span class="text-on-surface-variant">Total berat</span>
                        <span id="detail-total-berat" class="font-mono font-semibold text-on-surface tabular-nums">
                            {{ rtrim(rtrim(number_format($firstSetoran->total_berat, 2, ',', '.'), '0'), ',') }} kg
                        </span>
                    </div>
                    <div class="flex items-center justify-between text-body-md pt-xs border-t border-outline-variant">
                        <span class="font-label text-label-md text-on-surface">Total nilai</span>
                        <span id="detail-total-nilai" class="font-headline text-title-md text-primary font-mono tabular-nums">
                            Rp{{ number_format($firstSetoran->total_nilai, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                <div id="detail-note"
                    class="p-md rounded font-body text-body-sm flex items-start gap-sm {{ $firstIsSelesai ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">
                    <i data-lucide="{{ $firstIsSelesai ? 'check-circle-2' : 'clock' }}" class="w-4 h-4 shrink-0 mt-0.5"></i>
                    <span>
                        {{ $firstIsSelesai
                            ? 'Nilai setoran telah ditambahkan ke saldo tabungan Anda.'
                            : 'Menunggu konfirmasi penimbangan dari pengelola bank sampah.' }}
                    </span>
                </div>
            @else
                <div class="py-xl text-center flex flex-col items-center gap-sm text-on-surface-variant">
                    <i data-lucide="file-text" class="w-8 h-8"></i>
                    <p class="font-body text-body-sm">Pilih transaksi setoran di samping untuk melihat rincian penimbangan.</p>
                </div>
            @endif
        </aside>
    </div>

    <script>
        const SETORAN_DATA = @json($setoranMap);

        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });

        function filterSetoran() {
            const q = document.getElementById('search-kode').value.trim().toLowerCase();
            const d = document.getElementById('filter-tanggal').value;
            const s = document.getElementById('filter-status').value;

            document.querySelectorAll('#tbody-setoran tr.setoran-row').forEach(row => {
                const matchQ = !q || row.dataset.kode.toLowerCase().includes(q);
                const matchD = !d || row.dataset.date === d;
                const matchS = !s || row.dataset.status === s;
                row.classList.toggle('hidden', !(matchQ && matchD && matchS));
            });
        }

        function showDetail(kode, btnEl) {
            const d = SETORAN_DATA[kode];
            if (!d) return;

            // Highlight baris aktif
            document.querySelectorAll('#tbody-setoran tr.setoran-row').forEach(tr => {
                tr.classList.remove('bg-surface-container-low/60');
            });
            if (btnEl) {
                btnEl.closest('tr').classList.add('bg-surface-container-low/60');
            }

            document.getElementById('detail-title').textContent = 'Detail Setoran ' + d.kode;

            const badge = document.getElementById('detail-badge');
            badge.textContent = d.status;
            badge.className = d.isSelesai
                ? 'px-sm py-xs rounded-full bg-success-container text-on-success-container font-label text-label-sm'
                : 'px-sm py-xs rounded-full bg-warning-container text-on-warning-container font-label text-label-sm';

            document.getElementById('detail-meta').textContent = d.meta;
            document.getElementById('detail-sumber').textContent = d.sumber;
            document.getElementById('detail-total-berat').textContent = d.totalBerat;
            document.getElementById('detail-total-nilai').textContent = d.totalNilai;

            const note = document.getElementById('detail-note');
            note.className = d.isSelesai
                ? 'p-md rounded bg-success-container text-on-success-container font-body text-body-sm flex items-start gap-sm'
                : 'p-md rounded bg-warning-container text-on-warning-container font-body text-body-sm flex items-start gap-sm';
            note.querySelector('span').textContent = d.note;

            document.getElementById('detail-items').innerHTML = d.items.map(item => `
                <tr>
                    <td class="px-md py-sm text-body-sm">${item.jenis}</td>
                    <td class="px-md py-sm font-mono text-mono-sm tabular-nums">${item.berat}</td>
                    <td class="px-md py-sm font-mono text-mono-sm tabular-nums">${item.harga}</td>
                    <td class="px-md py-sm font-mono text-mono-sm font-semibold tabular-nums text-right">${item.subtotal}</td>
                </tr>
            `).join('');
        }
    </script>
@endsection