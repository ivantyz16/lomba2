
@extends('layouts.pengelola')

@section('title', 'Pembelian Mitra - DESA-SIRKULAR')
@section('page-title', 'Pembelian Mitra')
@section('page-description', 'Kelola pesanan pembelian sampah, verifikasi pembayaran, dan penugasan pengiriman kepada mitra daur ulang.')

@section('content')


    {{-- Perhitungan Statistik --}}
    @php
        $koleksi = $pembelian instanceof \Illuminate\Pagination\AbstractPaginator
            ? $pembelian->getCollection()
            : collect($pembelian);

        $totalPesanan = $pembelian instanceof \Illuminate\Pagination\AbstractPaginator
            ? $pembelian->total()
            : $koleksi->count();

        $jumlahLunas = $koleksi->filter(function ($row) {
            $bayar = $row->pembayaran ?? null;

            return $bayar
                && $bayar->status === 'paid'
                && $bayar->paid_at !== null;
        })->count();

        $jumlahPending = $koleksi->filter(function ($row) {
            $bayar = $row->pembayaran ?? null;

            return $bayar && $bayar->status === 'pending';
        })->count();

        $jumlahDitugaskan = $koleksi->whereNotNull('petugas_id')->count();
    @endphp

    {{-- KPI Cards --}}
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-lg items-stretch">

        <article class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between">
                <div>
                    <span class="font-label text-label-md text-on-surface-variant">Total Pesanan</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">
                        {{ $totalPesanan }}
                    </h2>
                </div>
                <div class="w-10 h-10 rounded bg-primary-container text-primary flex items-center justify-center">
                    <i data-lucide="shopping-bag" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Pengajuan pembelian dari mitra</p>
        </article>

        <article class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between">
                <div>
                    <span class="font-label text-label-md text-on-surface-variant">Pembayaran Lunas</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">
                        {{ $jumlahLunas }}
                    </h2>
                </div>
                <div class="w-10 h-10 rounded bg-success-container text-success flex items-center justify-center">
                    <i data-lucide="badge-check" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-success">Siap diproses &amp; dijadwalkan kirim</p>
        </article>

        <article class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between">
                <div>
                    <span class="font-label text-label-md text-on-surface-variant">Menunggu Pembayaran</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">
                        {{ $jumlahPending }}
                    </h2>
                </div>
                <div class="w-10 h-10 rounded bg-warning-container text-on-warning-container flex items-center justify-center">
                    <i data-lucide="clock" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Menunggu pelunasan atau verifikasi bukti tunai</p>
        </article>

        <article class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between">
                <div>
                    <span class="font-label text-label-md text-on-surface-variant">Petugas Ditugaskan</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">
                        {{ $jumlahDitugaskan }}
                    </h2>
                </div>
                <div class="w-10 h-10 rounded bg-accent-container text-on-accent-container flex items-center justify-center">
                    <i data-lucide="truck" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Pesanan dengan kurir pengantar</p>
        </article>

    </section>

    {{-- Tabel Daftar Pembelian --}}
    <section class="bg-surface-container border border-outline-variant rounded-md shadow-sm overflow-hidden mt-lg">

        <header class="p-xl border-b border-outline-variant flex flex-wrap items-center justify-between gap-md">
            <div>
                <h2 class="font-headline text-title-lg text-on-surface">Daftar Pesanan Mitra</h2>
                <p class="font-body text-body-sm text-on-surface-variant">
                    Pantau status pembayaran dan penugasan petugas pengantar.
                </p>
            </div>

            <div class="flex flex-wrap items-center gap-md">

                <div class="relative min-w-[240px]">
                    <i data-lucide="search" class="w-4 h-4 text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2"></i>

                    <input type="search"
                        id="search-pembelian"
                        oninput="filterPembelian()"
                        placeholder="Cari kode atau nama mitra..."
                        class="w-full pl-9 pr-md py-sm rounded border border-outline-variant bg-surface text-body-md text-on-surface focus:border-primary focus:ring-primary">
                </div>

                <div class="relative">
                    <select id="filter-status-bayar"
                        onchange="filterPembelian()"
                        class="appearance-none rounded border border-outline-variant bg-surface text-body-md text-on-surface py-sm pl-md pr-10 focus:border-primary focus:ring-primary cursor-pointer">

                        <option value="">Semua Status</option>
                        <option value="lunas">Lunas</option>
                        <option value="verifikasi">Menunggu Verifikasi Tunai</option>
                        <option value="belum">Belum Dibayar</option>

                    </select>

                    <i data-lucide="chevron-down" class="w-4 h-4 text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>

            </div>
        </header>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="pembelian-table">

                <thead class="bg-surface border-b border-outline-variant">
                    <tr>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Kode Pembelian</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Mitra</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Bank Sampah</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant text-right">Total Berat</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant text-right">Total Harga</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Pembayaran</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Petugas &amp; Pengiriman</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>

                <tbody class="divide-y divide-outline-variant">

                    @forelse ($pembelian as $item)

                        @php
                            $bayar = $item->pembayaran ?? null;

                            $pembayaranLunas = $bayar
                                && $bayar->status === 'paid'
                                && $bayar->paid_at !== null;

                            $menungguVerifikasiTunai = in_array($item->status, ['menunggu_pembayaran', 'menunggu_verifikasi'], true)
                                && $bayar?->gateway === 'manual'
                                && in_array($bayar?->status, ['pending', 'menunggu_verifikasi'], true);

                            $metodePembayaran = $bayar->metode_pembayaran
                                ?? $item->metode_pembayaran
                                ?? 'qris';
                            $belumMemilihMetode = ! $bayar && $metodePembayaran === 'belum_dipilih';
                            $metode = $belumMemilihMetode ? 'Belum dipilih' : strtoupper($metodePembayaran);

                            $namaBank = $item->bankSampah->nama_bank
                                ?? $item->bankSampah->nama_bank_sampah
                                ?? '-';

                            $totalBerat = $item->total_berat
                                ?? $item->detailPembelian?->sum('jumlah')
                                ?? 0;
                        @endphp

                        <tr class="hover:bg-surface-container-low"
                            data-bayar="{{ $pembayaranLunas ? 'lunas' : ($menungguVerifikasiTunai ? 'verifikasi' : 'belum') }}">

                            <td class="px-lg py-md whitespace-nowrap">
                                <span class="font-mono text-mono-sm font-semibold text-primary block">
                                    {{ $item->kode_pembelian }}
                                </span>

                                <span class="font-body text-body-sm text-on-surface-variant tabular-nums">
                                    {{ $item->tanggal_pengajuan?->translatedFormat('d M Y') ?? '-' }}
                                </span>
                            </td>

                            <td class="px-lg py-md">
                                <span class="font-semibold text-on-surface block">
                                    {{ $item->mitra->name ?? '-' }}
                                </span>

                                <span class="font-body text-body-sm text-on-surface-variant">
                                    {{ $item->mitra->email ?? '' }}
                                </span>
                            </td>

                            <td class="px-lg py-md text-body-sm text-on-surface">
                                {{ $namaBank }}
                            </td>

                            <td class="px-lg py-md text-right font-mono text-mono-sm tabular-nums whitespace-nowrap">
                                {{ rtrim(rtrim(number_format((float) $totalBerat, 2, ',', '.'), '0'), ',') }} kg
                            </td>

                            <td class="px-lg py-md text-right font-mono text-mono-sm font-semibold text-on-surface tabular-nums whitespace-nowrap">
                                Rp {{ number_format((float) $item->total_harga, 0, ',', '.') }}
                            </td>

                            <td class="px-lg py-md whitespace-nowrap">
                                <div class="flex flex-col items-start gap-xs">

                                    @if ($pembayaranLunas)
                                        <span class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-success-container text-on-success-container font-label text-label-sm">
                                            <i data-lucide="check-circle-2" class="w-3 h-3"></i>
                                            <span>Lunas ({{ $metode }})</span>
                                        </span>
                                    @elseif ($menungguVerifikasiTunai)
                                        <span class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">
                                            <i data-lucide="clock" class="w-3 h-3"></i>
                                            <span>Menunggu Verifikasi Tunai</span>
                                        </span>
                                    @elseif ($belumMemilihMetode)
                                        <span class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-surface border border-outline-variant text-on-surface-variant font-label text-label-sm">
                                            <i data-lucide="clock" class="w-3 h-3"></i>
                                            <span>Pembayaran belum dimulai</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">
                                            <i data-lucide="clock" class="w-3 h-3"></i>
                                            <span>Belum Dibayar ({{ $metode }})</span>
                                        </span>
                                    @endif

                                    @if (!empty($item->bukti_gambar))
                                        <button type="button"
                                            onclick="openBuktiModal('{{ $item->kode_pembelian }}', '{{ asset('storage/' . $item->bukti_gambar) }}')"
                                            class="inline-flex items-center gap-xs font-label text-label-sm text-primary hover:underline">

                                            <i data-lucide="image" class="w-3.5 h-3.5"></i>
                                            <span>Lihat Bukti Foto</span>

                                        </button>
                                    @endif

                                </div>
                            </td>

                            <td class="px-lg py-md whitespace-nowrap">
                                <div class="flex flex-col items-start gap-xs">

                                    <span class="text-body-sm font-medium text-on-surface">
                                        {{ $item->petugas->name ?? 'Belum ditugaskan' }}
                                    </span>

                                    @if ($item->petugas_id)
                                        <span class="inline-flex items-center gap-xs px-sm py-0.5 rounded-full bg-primary-container text-primary font-label text-label-sm">
                                            <i data-lucide="truck" class="w-3 h-3"></i>
                                            <span>Petugas Ditugaskan</span>
                                        </span>
                                    @else
                                        <span class="inline-flex items-center gap-xs px-sm py-0.5 rounded-full bg-surface border border-outline-variant text-on-surface-variant font-label text-label-sm">
                                            <span>Menunggu Penugasan</span>
                                        </span>
                                    @endif

                                </div>
                            </td>

                            <td class="px-lg py-md text-right whitespace-nowrap">

                                @if ($menungguVerifikasiTunai)

                                    <div class="flex flex-col items-stretch gap-xs">
                                        <form method="POST" action="{{ route('pengelola.pembelian.pembayaran.setujui', $item) }}">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="inline-flex min-h-[44px] w-full items-center justify-center gap-xs rounded bg-success px-md py-sm font-label text-label-sm text-on-success transition-colors hover:opacity-90 active:opacity-80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                                                Setujui pembayaran tunai
                                            </button>
                                        </form>

                                        <form method="POST"
                                            action="{{ route('pengelola.pembelian.pembayaran.tolak', $item) }}"
                                            onsubmit="return confirm('Konfirmasi uang belum diterima dan batalkan pesanan?')">
                                            @csrf
                                            @method('PATCH')
                                            <button type="submit"
                                                class="inline-flex min-h-[44px] w-full items-center justify-center gap-xs rounded border border-error/30 bg-error-container px-md py-sm font-label text-label-sm text-on-error-container transition-colors hover:border-error active:opacity-80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                                                Batalkan pembayaran tunai
                                            </button>
                                        </form>
                                    </div>

                                @elseif ($pembayaranLunas && in_array($item->status, ['menunggu_persetujuan', 'dibayar'], true))

                                    <div class="flex flex-col items-stretch gap-xs">
                                        <a href="{{ route('pengelola.pembelian.pengiriman', ['id' => $item->id]) }}"
                                            class="inline-flex min-h-[44px] items-center justify-center gap-xs rounded bg-primary px-md py-xs text-on-primary hover:bg-primary-hover font-label text-label-sm">
                                            <i data-lucide="clipboard-check" class="w-3.5 h-3.5"></i>
                                            <span>Setujui &amp; Tugaskan</span>
                                        </a>
                                        <button type="button"
                                            onclick="openTolakModal('{{ route('pengelola.pembelian.tolak', $item) }}', '{{ $item->kode_pembelian }}')"
                                            class="inline-flex min-h-[44px] w-full items-center justify-center gap-xs rounded border border-error/30 bg-error-container px-md py-xs font-label text-label-sm text-on-error-container hover:border-error">
                                            Tolak Pembelian
                                        </button>
                                    </div>

                                @elseif ($pembayaranLunas && $item->status === 'disetujui')

                                    {{-- Perbaikan: parameter ID eksplisit --}}
                                    <a href="{{ route('pengelola.pembelian.pengiriman', ['id' => $item->id]) }}"
                                        class="inline-flex items-center gap-xs px-md py-xs rounded bg-primary text-on-primary hover:bg-primary-hover font-label text-label-sm">

                                        <i data-lucide="{{ $item->petugas_id ? 'user-check' : 'user-plus' }}" class="w-3.5 h-3.5"></i>

                                        <span>
                                            {{ $item->petugas_id ? 'Ubah Petugas' : 'Tugaskan' }}
                                        </span>

                                    </a>

                                @elseif ($item->status === 'ditolak')
                                    <div class="flex flex-col items-end gap-xs">
                                        <span class="inline-flex items-center gap-xs px-md py-xs rounded border border-error/30 bg-error-container text-on-error-container font-label text-label-sm">
                                            <span>Ditolak</span>
                                        </span>
                                        <span class="font-body text-body-sm text-on-surface-variant">
                                            {{ $bayar?->statusLabel() ?? 'Refund Diproses' }}
                                        </span>
                                        @if ($bayar?->gateway === 'midtrans' && in_array($bayar?->status, ['refund_pending', 'refund_failed'], true))
                                            <form method="POST" action="{{ route('pengelola.pembelian.refund.retry', $item) }}">
                                                @csrf
                                                @method('PATCH')
                                                <button type="submit" class="inline-flex min-h-[44px] items-center rounded border border-outline-variant px-md py-xs font-label text-label-sm text-on-surface-variant hover:bg-surface-container-low">
                                                    Coba kirim ulang pengembalian
                                                </button>
                                            </form>
                                        @endif
                                    </div>

                                @else

                                    <span class="inline-flex items-center gap-xs px-md py-xs rounded border border-outline-variant bg-surface text-on-surface-variant font-label text-label-sm cursor-not-allowed">
                                        <i data-lucide="hourglass" class="w-3.5 h-3.5"></i>
                                        <span>Menunggu Bayar</span>
                                    </span>

                                @endif

                            </td>

                        </tr>

                    @empty

                        <tr>
                            <td colspan="8" class="px-lg py-2xl text-center">
                                <div class="flex flex-col items-center gap-xs text-on-surface-variant">
                                    <i data-lucide="inbox" class="w-8 h-8 opacity-60"></i>
                                    <span class="font-headline text-title-md text-on-surface">
                                        Belum ada pembelian
                                    </span>
                                    <p class="font-body text-body-sm">
                                        Pesanan pembelian dari mitra daur ulang akan muncul di halaman ini.
                                    </p>
                                </div>
                            </td>
                        </tr>

                    @endforelse

                </tbody>
            </table>
        </div>

        {{-- Pagination --}}
        @if ($pembelian instanceof \Illuminate\Pagination\AbstractPaginator && $pembelian->hasPages())
            <div class="px-xl py-md border-t border-outline-variant bg-surface">
                {{ $pembelian->links() }}
            </div>
        @endif

    </section>

    {{-- Modal Bukti Pembayaran --}}
    <dialog id="modal-bukti-pembayaran"
        aria-labelledby="modal-bukti-title"
        class="rounded-md border border-outline-variant bg-surface-container text-on-surface p-0 w-[95vw] max-w-lg overflow-hidden shadow-lg backdrop:bg-primary-deep/40">

        <header class="flex items-center justify-between px-lg py-md border-b border-outline-variant">

            <div class="flex items-center gap-sm">
                <span id="bukti-kode-label" class="px-sm py-xs rounded bg-primary-container font-mono text-mono-sm font-semibold text-primary">-</span>
                <h2 id="modal-bukti-title" class="font-headline text-title-lg text-on-surface">
                    Bukti Pembayaran Mitra
                </h2>
            </div>

            <button type="button"
                onclick="document.getElementById('modal-bukti-pembayaran').close()"
                aria-label="Tutup"
                class="w-8 h-8 rounded inline-flex items-center justify-center text-on-surface-variant hover:bg-surface">

                <i data-lucide="x" class="w-4 h-4"></i>
            </button>

        </header>

        <div class="p-lg bg-surface flex items-center justify-center">
            <img id="bukti-preview-image"
                src=""
                alt="Bukti Pembayaran"
                class="max-h-[70vh] w-auto rounded border border-outline-variant object-contain">
        </div>

        <footer class="flex items-center justify-end gap-sm px-lg py-md border-t border-outline-variant bg-surface-container">

            <a id="bukti-open-newtab"
                href="#"
                target="_blank"
                rel="noopener"
                class="px-md py-sm rounded border border-outline-variant bg-surface text-on-surface font-label text-label-md">
                Buka Ukuran Penuh
            </a>

            <button type="button"
                onclick="document.getElementById('modal-bukti-pembayaran').close()"
                class="px-lg py-sm rounded bg-primary text-on-primary font-label text-label-md">
                Tutup
            </button>

        </footer>

    </dialog>

    {{-- Modal Tolak Pembelian --}}
    <dialog id="modal-tolak-pembelian"
        aria-labelledby="modal-tolak-title"
        class="rounded-md border border-outline-variant bg-surface-container text-on-surface p-0 w-[95vw] max-w-lg overflow-hidden shadow-lg backdrop:bg-primary-deep/40">

        <header class="flex items-center justify-between px-lg py-md border-b border-outline-variant">
            <div class="flex items-center gap-sm">
                <span id="tolak-kode-label" class="px-sm py-xs rounded bg-error-container font-mono text-mono-sm font-semibold text-on-error-container">-</span>
                <h2 id="modal-tolak-title" class="font-headline text-title-lg text-on-surface">
                    Tolak Pesanan Pembelian
                </h2>
            </div>

            <button type="button"
                onclick="document.getElementById('modal-tolak-pembelian').close()"
                aria-label="Tutup"
                class="w-8 h-8 rounded inline-flex items-center justify-center text-on-surface-variant hover:bg-surface">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </header>

        <form id="form-tolak-pembelian" method="POST" action="" class="p-lg flex flex-col gap-md">
            @csrf
            @method('PATCH')

            <p class="font-body text-body-sm text-on-surface-variant">
                Pembayaran yang sudah lunas tidak akan dihapus dan akan masuk ke proses pengembalian dana (<span class="font-semibold">refund_pending</span>).
            </p>

            <div class="flex flex-col gap-xs">
                <label for="input-alasan-penolakan" class="font-label text-label-md text-on-surface">
                    Alasan Penolakan <span class="text-error">*</span>
                </label>
                <textarea id="input-alasan-penolakan" name="alasan_penolakan" rows="3" required minlength="5" maxlength="1000"
                    placeholder="Contoh: Stok material di gudang rusak atau tidak memenuhi standar kualitas..."
                    class="w-full rounded border border-outline-variant bg-surface px-md py-sm text-body-md text-on-surface focus:border-primary focus:ring-primary"></textarea>
            </div>

            <footer class="flex items-center justify-end gap-sm pt-sm border-t border-outline-variant">
                <button type="button"
                    onclick="document.getElementById('modal-tolak-pembelian').close()"
                    class="px-md py-sm rounded border border-outline-variant bg-surface text-on-surface font-label text-label-md">
                    Batal
                </button>
                <button type="submit"
                    class="px-lg py-sm rounded bg-error text-on-error font-label text-label-md hover:opacity-90">
                    Tolak &amp; Proses Pengembalian Dana
                </button>
            </footer>
        </form>
    </dialog>

    {{-- Script --}}
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) {
                lucide.createIcons();
            }
        });

        function openTolakModal(actionUrl, kode) {
            document.getElementById('form-tolak-pembelian').action = actionUrl;
            document.getElementById('tolak-kode-label').textContent = kode;
            document.getElementById('input-alasan-penolakan').value = '';
            document.getElementById('modal-tolak-pembelian').showModal();
        }

        function openBuktiModal(kode, imageUrl) {
            document.getElementById('bukti-kode-label').textContent = kode;
            document.getElementById('bukti-preview-image').src = imageUrl;
            document.getElementById('bukti-open-newtab').href = imageUrl;

            document.getElementById('modal-bukti-pembayaran').showModal();
        }

        function filterPembelian() {
            const q = document.getElementById('search-pembelian').value.toLowerCase();
            const status = document.getElementById('filter-status-bayar').value;

            document.querySelectorAll('#pembelian-table tbody tr[data-bayar]').forEach(row => {
                const matchQ = !q || row.innerText.toLowerCase().includes(q);
                const matchS = !status || row.dataset.bayar === status;

                row.style.display = (matchQ && matchS) ? '' : 'none';
            });
        }
    </script>

@endsection
