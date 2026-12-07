@extends('layouts.app')
@section('content')
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-lg items-stretch">
        <article
            class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between">
                <div><span class="font-label text-label-md text-on-surface-variant">Total Transaksi</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">1.428</h2>
                </div>
                <div class="w-10 h-10 rounded bg-primary-container text-primary flex items-center justify-center"><i
                        data-lucide="receipt" class="w-5 h-5"></i></div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Bulan berjalan November 2026</p>
        </article>
        <article
            class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between">
                <div><span class="font-label text-label-md text-on-surface-variant">Total Berat Setoran</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">18,6 ton</h2>
                </div>
                <div class="w-10 h-10 rounded bg-success-container text-success flex items-center justify-center"><i
                        data-lucide="scale" class="w-5 h-5"></i></div>
            </div>
            <p class="font-body text-body-sm text-success">Terkumpul di 8 unit bank sampah</p>
        </article>
        <article
            class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between">
                <div><span class="font-label text-label-md text-on-surface-variant">Total Nilai Setoran</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">Rp 52,4 jt</h2>
                </div>
                <div
                    class="w-10 h-10 rounded bg-accent-container text-on-accent-container flex items-center justify-center">
                    <i data-lucide="wallet" class="w-5 h-5"></i></div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Saldo terdistribusi ke nasabah</p>
        </article>
        <article
            class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between">
                <div><span class="font-label text-label-md text-on-surface-variant">Transaksi Menunggu</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">6</h2>
                </div>
                <div
                    class="w-10 h-10 rounded bg-warning-container text-on-warning-container flex items-center justify-center">
                    <i data-lucide="clock" class="w-5 h-5"></i></div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Perlu konfirmasi pengelola unit</p>
        </article>
    </section>

    <section class="bg-surface-container border border-outline-variant rounded-md shadow-sm overflow-hidden">
        <div class="p-xl border-b border-outline-variant flex flex-wrap items-center justify-between gap-md">
            <div class="flex flex-wrap items-center gap-md flex-1">
                <div class="relative min-w-[220px] flex-1 max-w-xs">
                    <i data-lucide="search"
                        class="w-4 h-4 text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <input type="search" id="search-trx" oninput="filterTrx()" placeholder="Cari ID atau nama nasabah..."
                        class="w-full pl-9 pr-md py-sm rounded border border-outline-variant bg-surface text-body-md">
                </div>
                <select id="filter-status-trx" onchange="filterTrx()"
                    class="rounded border border-outline-variant bg-surface text-body-md py-sm px-md">
                    <option value>Semua Status</option>
                    <option value="Menunggu">Menunggu</option>
                    <option value="Diproses">Diproses</option>
                    <option value="Selesai">Selesai</option>
                    <option value="Ditolak">Ditolak</option>
                </select>
            </div>
            <a href="../../screens/laporan/LaporanPengelolaanSampah.html"
                class="inline-flex items-center gap-sm px-lg py-sm rounded border border-outline-variant bg-surface text-on-surface hover:bg-surface-container-low font-label text-label-lg">
                <i data-lucide="download" class="w-4 h-4"></i>
                <span>Ekspor Laporan</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="trx-table">
                <thead class="bg-surface border-b border-outline-variant">
                    <tr>
                        <th class="px-md py-md font-label text-label-md text-on-surface-variant">ID Transaksi</th>
                        <th class="px-md py-md font-label text-label-md text-on-surface-variant">Tanggal</th>
                        <th class="px-md py-md font-label text-label-md text-on-surface-variant">Nasabah</th>
                        <th class="px-md py-md font-label text-label-md text-on-surface-variant">Bank Sampah</th>
                        <th class="px-md py-md font-label text-label-md text-on-surface-variant">Kategori</th>
                        <th class="px-md py-md font-label text-label-md text-on-surface-variant">Berat</th>
                        <th class="px-md py-md font-label text-label-md text-on-surface-variant">Harga/Kg</th>
                        <th class="px-md py-md font-label text-label-md text-on-surface-variant">Total Nilai</th>
                        <th class="px-md py-md font-label text-label-md text-on-surface-variant">Poin</th>
                        <th class="px-md py-md font-label text-label-md text-on-surface-variant">Status</th>
                        <th class="px-md py-md font-label text-label-md text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    <tr class="hover:bg-surface-container-low" data-status="Selesai">
                        <td class="px-md py-md font-mono text-mono-sm">TRX-241101</td>
                        <td class="px-md py-md text-body-sm tabular-nums">24 Nov 2026</td>
                        <td class="px-md py-md font-body text-title-sm">Siti Aminah</td>
                        <td class="px-md py-md text-body-sm">BSU Melati</td>
                        <td class="px-md py-md">Plastik PET</td>
                        <td class="px-md py-md font-mono text-mono-sm tabular-nums">12,5 kg</td>
                        <td class="px-md py-md font-mono text-mono-sm tabular-nums">Rp 4.500</td>
                        <td class="px-md py-md font-body text-title-sm tabular-nums">Rp 56.250</td>
                        <td class="px-md py-md font-mono text-mono-sm text-primary tabular-nums">+56</td>
                        <td class="px-md py-md"><span
                                class="px-sm py-xs rounded-full bg-success-container text-on-success-container font-label text-label-sm">Selesai</span>
                        </td>
                        <td class="px-md py-md text-right"><button type="button"
                                onclick="document.getElementById('modal-trx-detail').showModal()"
                                class="p-xs rounded hover:bg-surface text-on-surface-variant hover:text-primary"><i
                                    data-lucide="eye" class="w-4 h-4"></i></button></td>
                    </tr>
                    <tr class="hover:bg-surface-container-low" data-status="Diproses">
                        <td class="px-md py-md font-mono text-mono-sm">TRX-241103</td>
                        <td class="px-md py-md text-body-sm tabular-nums">24 Nov 2026</td>
                        <td class="px-md py-md font-body text-title-sm">Ratna Dewi</td>
                        <td class="px-md py-md text-body-sm">BSU Anggrek</td>
                        <td class="px-md py-md">Logam</td>
                        <td class="px-md py-md font-mono text-mono-sm tabular-nums">6,4 kg</td>
                        <td class="px-md py-md font-mono text-mono-sm tabular-nums">Rp 8.000</td>
                        <td class="px-md py-md font-body text-title-sm tabular-nums">Rp 51.200</td>
                        <td class="px-md py-md font-mono text-mono-sm text-primary tabular-nums">+51</td>
                        <td class="px-md py-md"><span
                                class="px-sm py-xs rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">Diproses</span>
                        </td>
                        <td class="px-md py-md text-right"><button type="button"
                                onclick="document.getElementById('modal-trx-detail').showModal()"
                                class="p-xs rounded hover:bg-surface text-on-surface-variant hover:text-primary"><i
                                    data-lucide="eye" class="w-4 h-4"></i></button></td>
                    </tr>
                    <tr class="hover:bg-surface-container-low" data-status="Menunggu">
                        <td class="px-md py-md font-mono text-mono-sm">TRX-241105</td>
                        <td class="px-md py-md text-body-sm tabular-nums">24 Nov 2026</td>
                        <td class="px-md py-md font-body text-title-sm">Lestari Wulandari</td>
                        <td class="px-md py-md text-body-sm">BSU Mawar</td>
                        <td class="px-md py-md">Kaca</td>
                        <td class="px-md py-md font-mono text-mono-sm tabular-nums">9,5 kg</td>
                        <td class="px-md py-md font-mono text-mono-sm tabular-nums">Rp 1.500</td>
                        <td class="px-md py-md font-body text-title-sm tabular-nums">Rp 14.250</td>
                        <td class="px-md py-md font-mono text-mono-sm text-primary tabular-nums">+14</td>
                        <td class="px-md py-md"><span
                                class="px-sm py-xs rounded-full bg-accent-container text-on-accent-container font-label text-label-sm">Menunggu</span>
                        </td>
                        <td class="px-md py-md text-right"><button type="button"
                                onclick="document.getElementById('modal-trx-detail').showModal()"
                                class="p-xs rounded hover:bg-surface text-on-surface-variant hover:text-primary"><i
                                    data-lucide="eye" class="w-4 h-4"></i></button></td>
                    </tr>
                </tbody>
            </table>
        </div>
    </section>

    <dialog id="modal-trx-detail" aria-labelledby="modal-trx-title"
        class="rounded-md border border-outline-variant bg-surface-container text-on-surface p-0 w-full max-w-lg shadow-lg backdrop:bg-primary-deep/40">
        <header class="flex items-center justify-between px-xl py-lg border-b border-outline-variant">
            <h2 id="modal-trx-title" class="font-headline text-title-lg text-on-surface">Detail Transaksi TRX-241105</h2>
            <button type="button" onclick="document.getElementById('modal-trx-detail').close()"
                class="w-8 h-8 rounded inline-flex items-center justify-center text-on-surface-variant hover:bg-surface"><i
                    data-lucide="x" class="w-4 h-4"></i></button>
        </header>
        <div class="p-xl flex flex-col gap-md text-body-md">
            <div class="grid grid-cols-2 gap-md p-md rounded bg-surface border border-outline-variant text-body-sm">
                <div><span class="text-on-surface-variant">Nasabah</span>
                    <p class="font-semibold">Lestari Wulandari</p>
                </div>
                <div><span class="text-on-surface-variant">Unit Bank Sampah</span>
                    <p class="font-semibold">BSU Mawar RW 04</p>
                </div>
                <div><span class="text-on-surface-variant">Kategori &amp; Berat</span>
                    <p class="font-semibold tabular-nums">Kaca • 9,5 kg</p>
                </div>
                <div><span class="text-on-surface-variant">Total Nilai &amp; Poin</span>
                    <p class="font-semibold text-primary tabular-nums">Rp 14.250 (+14 Poin)</p>
                </div>
            </div>
            <div>
                <h3 class="font-label text-label-md text-on-surface-variant mb-xs">Riwayat Perubahan Status</h3>
                <ul class="text-body-sm flex flex-col gap-xs">
                    <li class="flex justify-between"><span>24 Nov, 08:12 — Setoran dicatat</span><span
                            class="text-on-surface-variant">Menunggu</span></li>
                </ul>
            </div>
        </div>
        <footer class="flex items-center justify-end gap-sm px-xl py-lg border-t border-outline-variant bg-surface">
            <button type="button" onclick="document.getElementById('modal-trx-detail').close()"
                class="px-lg py-sm rounded border border-outline-variant bg-surface-container font-label text-label-lg">Tutup</button>
            <button type="button" onclick="document.getElementById('modal-trx-detail').close()"
                class="px-lg py-sm rounded bg-primary text-on-primary font-label text-label-lg">Konfirmasi Setoran</button>
        </footer>
    </dialog>

    <dialog id="modal-keluar" role="alertdialog" aria-labelledby="modal-keluar-title"
        class="rounded-md border border-outline-variant bg-surface-container text-on-surface p-0 w-full max-w-md shadow-lg backdrop:bg-primary-deep/40">
        <header class="px-xl py-lg border-b border-outline-variant">
            <h2 id="modal-keluar-title" class="font-headline text-title-lg text-on-surface">Keluar dari Aplikasi?</h2>
        </header>
        <div class="p-xl">
            <p class="font-body text-body-md text-on-surface-variant">Apakah Anda yakin ingin mengakhiri sesi dan keluar
                dari DESA-SIRKULAR?</p>
        </div>
        <footer class="flex items-center justify-end gap-sm px-xl py-lg border-t border-outline-variant bg-surface">
            <button type="button" onclick="document.getElementById('modal-keluar').close()"
                class="px-lg py-sm rounded border border-outline-variant bg-surface-container text-on-surface font-label text-label-lg">Batal</button>
            <button type="button" onclick="document.getElementById('modal-keluar').close()"
                class="px-lg py-sm rounded bg-error text-on-error font-label text-label-lg">Ya, Keluar</button>
        </footer>
    </dialog>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });

        function toggleMobileSidebar() {
            document.getElementById('sidebar').classList.toggle('-translate-x-full');
            document.getElementById('sidebar-backdrop').classList.toggle('hidden');
        }

        function toggleSidebarCollapse() {
            document.getElementById('sidebar').classList.toggle('w-64');
            document.getElementById('sidebar').classList.toggle('w-20');
            document.querySelectorAll('.sidebar-label').forEach(el => el.classList.toggle('hidden'));
        }

        function filterTrx() {
            const q = document.getElementById('search-trx').value.toLowerCase();
            const s = document.getElementById('filter-status-trx').value;
            document.querySelectorAll('#trx-table tbody tr').forEach(r => {
                r.style.display = (r.innerText.toLowerCase().includes(q) && (!s || r.dataset.status === s)) ? '' :
                    'none';
            });
        }
    </script>
@endsection
