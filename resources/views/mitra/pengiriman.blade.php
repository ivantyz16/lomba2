@extends('layouts.mitra')

@section('title', 'Cek Pengiriman - DESA-SIRKULAR')
@section('page-title', 'Cek Pengiriman')
@section('page-description', 'Pantau proses pengiriman pembelian sampah Anda dari unit bank sampah.')

@section('content')
   

    <section class="bg-surface-container border border-outline-variant rounded-md shadow-sm overflow-hidden">
        <header class="p-xl border-b border-outline-variant flex flex-wrap items-center justify-between gap-md">
            <div>
                <h2 class="font-headline text-title-lg text-on-surface">Daftar Pengiriman</h2>
                <p class="font-body text-body-sm text-on-surface-variant">Klik "Lihat Detail" untuk memeriksa foto bukti pengiriman dan konfirmasi penerimaan.</p>
            </div>

            <div class="flex flex-wrap items-center gap-md">
                <div class="relative min-w-[240px]">
                    <i data-lucide="search" class="w-4 h-4 text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <input type="search" id="search-pengiriman-mitra" oninput="filterPengirimanMitra()"
                        placeholder="Cari kode pembelian, bank sampah, petugas..."
                        class="w-full pl-9 pr-md py-sm rounded border border-outline-variant bg-surface text-body-md text-on-surface focus:border-primary focus:ring-primary">
                </div>

                <div class="flex items-center gap-sm">
                    <label for="filter-status-pengiriman-mitra" class="font-label text-label-sm text-on-surface">Status</label>
                    <div class="relative">
                        <select id="filter-status-pengiriman-mitra" onchange="filterPengirimanMitra()"
                            class="appearance-none rounded border border-outline-variant bg-surface text-body-md text-on-surface py-sm pl-md pr-10 focus:border-primary focus:ring-primary cursor-pointer">
                            <option value="">Semua Status</option>
                            <option value="menunggu">Menunggu</option>
                            <option value="dalam_pengiriman">Dalam Pengiriman</option>
                            <option value="terkirim">Terkirim</option>
                            <option value="selesai">Selesai</option>
                            <option value="ditolak">Ditolak</option>
                            <option value="dibatalkan">Dibatalkan</option>
                        </select>
                        <i data-lucide="chevron-down" class="w-4 h-4 text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                </div>
            </div>
        </header>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="table-pengiriman-mitra">
                <thead class="bg-surface border-b border-outline-variant">
                    <tr>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Kode Pembelian</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Bank Sampah</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Petugas</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Jadwal</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Status</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-outline-variant">
                    @forelse ($pembelian as $item)
                        @php
                            $status = match (true) {
                                $item->status === 'selesai' => 'selesai',
                                $item->status === 'ditolak' => 'ditolak',
                                $item->status === 'dibatalkan' => 'dibatalkan',
                                default => $item->status_pengiriman ?? 'menunggu',
                            };
                            $bayar = $item->pembayaranPembelian;
                            $namaBank = $item->bankSampah->nama_bank_sampah ?? $item->bankSampah->nama_bank ?? '-';
                        @endphp
                        <tr class="hover:bg-surface-container-low" data-status="{{ $status }}">
                            <td class="px-lg py-md font-mono text-mono-sm font-semibold text-primary whitespace-nowrap">
                                {{ $item->kode_pembelian }}
                            </td>

                            <td class="px-lg py-md text-body-sm font-medium text-on-surface">
                                {{ $namaBank }}
                            </td>

                            <td class="px-lg py-md text-body-sm text-on-surface">
                                {{ $item->petugas->name ?? 'Belum ditugaskan' }}
                            </td>

                            <td class="px-lg py-md font-mono text-mono-sm text-on-surface-variant tabular-nums whitespace-nowrap">
                                {{ $item->jadwal_pengiriman
                                    ? \Carbon\Carbon::parse($item->jadwal_pengiriman)->format('d/m/Y H:i')
                                    : '-' }}
                            </td>

                            <td class="px-lg py-md whitespace-nowrap">
                                @if ($status === 'selesai')
                                    <span class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-success-container text-on-success-container font-label text-label-sm">
                                        <i data-lucide="package-check" class="w-3.5 h-3.5"></i>
                                        <span>Selesai</span>
                                    </span>
                                @elseif ($status === 'terkirim')
                                    <span class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-success-container text-on-success-container font-label text-label-sm">
                                        <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                                        <span>Terkirim</span>
                                    </span>
                                @elseif ($status === 'dalam_pengiriman')
                                    <span class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-primary-container text-primary font-label text-label-sm">
                                        <i data-lucide="truck" class="w-3.5 h-3.5"></i>
                                        <span>Dalam Pengiriman</span>
                                    </span>
                                @elseif ($status === 'ditolak')
                                    <div class="flex flex-col items-start gap-xs">
                                        <span class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-error-container text-on-error-container font-label text-label-sm">
                                            <i data-lucide="x-circle" class="w-3.5 h-3.5"></i>
                                            <span>Ditolak</span>
                                        </span>
                                        @if ($bayar)
                                            <span class="font-body text-body-sm text-on-surface-variant">{{ $bayar->statusLabel() }}</span>
                                        @endif
                                    </div>
                                @elseif ($status === 'dibatalkan')
                                    <span class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-error-container text-on-error-container font-label text-label-sm">
                                        <i data-lucide="ban" class="w-3.5 h-3.5"></i>
                                        <span>Dibatalkan</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">
                                        <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                                        <span>Menunggu</span>
                                    </span>
                                @endif
                            </td>

                            <td class="px-lg py-md text-right whitespace-nowrap">
                                <a href="{{ route('mitra.pengiriman.detail', $item->id) }}"
                                    class="inline-flex items-center gap-xs px-md py-xs rounded border border-primary/30 bg-primary-container/60 text-primary hover:bg-primary hover:text-on-primary font-label text-label-sm transition">
                                    <i data-lucide="eye" class="w-3.5 h-3.5"></i>
                                    <span>Lihat Detail</span>
                                </a>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="px-lg py-2xl text-center">
                                <div class="flex flex-col items-center gap-xs text-on-surface-variant">
                                    <i data-lucide="truck" class="w-8 h-8 opacity-60"></i>
                                    <span class="font-headline text-title-md text-on-surface">Belum ada pengiriman</span>
                                    <p class="font-body text-body-sm">Pesanan pembelian Anda yang sedang diproses pengiriman akan tampil di sini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        @if ($pembelian instanceof \Illuminate\Pagination\AbstractPaginator && $pembelian->hasPages())
            <div class="px-xl py-md border-t border-outline-variant bg-surface">
                {{ $pembelian->links() }}
            </div>
        @endif
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });

        function filterPengirimanMitra() {
            const q = document.getElementById('search-pengiriman-mitra').value.toLowerCase();
            const status = document.getElementById('filter-status-pengiriman-mitra').value;

            document.querySelectorAll('#table-pengiriman-mitra tbody tr[data-status]').forEach(row => {
                const matchQ = !q || row.innerText.toLowerCase().includes(q);
                const matchS = !status || row.dataset.status === status;
                row.style.display = (matchQ && matchS) ? '' : 'none';
            });
        }
    </script>
@endsection