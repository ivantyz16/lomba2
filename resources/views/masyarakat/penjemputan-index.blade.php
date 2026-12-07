@extends('layouts.app')

@section('title', 'Penjemputan Sampah - DESA-SIRKULAR')
@section('page-title', 'Penjemputan Sampah')
@section('page-description', 'Ajukan penjemputan sampah terpilah dari rumah dan pantau status kedatangan petugas.')

@section('content')
    @if (session('success'))
        <div role="alert" class="mb-lg p-md rounded-md border border-success/30 bg-success-container text-on-success-container text-body-sm flex items-center gap-sm">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-success shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if (session('error'))
        <div role="alert" class="mb-lg p-md rounded-md border border-error/30 bg-error-container text-on-error-container text-body-sm flex items-center gap-sm">
            <i data-lucide="alert-circle" class="w-4 h-4 text-error shrink-0"></i>
            <span>{{ session('error') }}</span>
        </div>
    @endif

    <!-- KPI Cards -->
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-lg items-stretch">
        <article class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between">
                <div>
                    <span class="font-label text-label-md text-on-surface-variant">Total Pengajuan</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">{{ $totalPengajuan }}</h2>
                </div>
                <div class="w-10 h-10 rounded bg-primary-container text-primary flex items-center justify-center">
                    <i data-lucide="clipboard-list" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Seluruh riwayat permintaan jemput</p>
        </article>

        <article class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between">
                <div>
                    <span class="font-label text-label-md text-on-surface-variant">Menunggu Konfirmasi</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">{{ $menunggu }}</h2>
                </div>
                <div class="w-10 h-10 rounded bg-warning-container text-on-warning-container flex items-center justify-center">
                    <i data-lucide="clock" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Menunggu penjadwalan bank sampah</p>
        </article>

        <article class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between">
                <div>
                    <span class="font-label text-label-md text-on-surface-variant">Dijadwalkan / Dijemput</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">{{ $diproses }}</h2>
                </div>
                <div class="w-10 h-10 rounded bg-accent-container text-on-accent-container flex items-center justify-center">
                    <i data-lucide="truck" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Petugas dalam proses penjemputan</p>
        </article>

        <article class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between">
                <div>
                    <span class="font-label text-label-md text-on-surface-variant">Selesai Dijemput</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">{{ $selesai }}</h2>
                </div>
                <div class="w-10 h-10 rounded bg-success-container text-success flex items-center justify-center">
                    <i data-lucide="check-circle" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-success">Sampah telah diterima bank sampah</p>
        </article>
    </section>

    <!-- Daftar Pengajuan Penjemputan -->
    <section class="bg-surface-container border border-outline-variant rounded-md shadow-sm overflow-hidden mt-lg">
        <div class="p-xl border-b border-outline-variant flex flex-wrap items-center justify-between gap-md">
            <div class="flex flex-wrap items-center gap-md flex-1">
                <div class="relative min-w-[240px] flex-1 max-w-sm">
                    <i data-lucide="search" class="w-4 h-4 text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <input type="search" id="search-jemput" oninput="filterJemput()"
                        placeholder="Cari kode penjemputan atau bank sampah..."
                        class="w-full pl-9 pr-md py-sm rounded border border-outline-variant bg-surface text-body-md text-on-surface focus:border-primary focus:ring-primary">
                </div>

                <div class="relative">
                    <select id="filter-status-jemput" onchange="filterJemput()"
                        class="appearance-none rounded border border-outline-variant bg-surface text-body-md text-on-surface py-sm pl-md pr-10 focus:border-primary focus:ring-primary cursor-pointer">
                        <option value="">Semua Status</option>
                        <option value="menunggu">Menunggu</option>
                        <option value="dijadwalkan">Dijadwalkan</option>
                        <option value="dalam_perjalanan">Dalam Perjalanan</option>
                        <option value="selesai">Selesai</option>
                        <option value="dibatalkan">Dibatalkan</option>
                    </select>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
            </div>

            <a href="{{ route('masyarakat.penjemputan.create') }}"
                class="inline-flex items-center gap-sm px-lg py-sm rounded bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Ajukan Penjemputan</span>
            </a>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="jemput-table">
                <thead class="bg-surface border-b border-outline-variant">
                    <tr>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Kode</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Jadwal Jemput</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Bank Sampah</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Rincian Sampah</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Petugas</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Status</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($riwayat as $item)
                        @php
                            $statusKey = strtolower($item->status);
                            $rincianList = $item->details->map(fn($d) => [
                                'nama'   => $d->kategoriSampah->nama_kategori ?? '-',
                                'berat'  => rtrim(rtrim(number_format($d->perkiraan_berat, 2, '.', ''), '0'), '.'),
                                'satuan' => $d->kategoriSampah->satuan ?? 'kg',
                            ])->values();
                        @endphp
                        <tr class="hover:bg-surface-container-low" data-status="{{ $statusKey }}">
                            <td class="px-lg py-md font-mono text-mono-sm text-on-surface whitespace-nowrap">
                                {{ $item->kode_penjemputan }}
                            </td>
                            <td class="px-lg py-md whitespace-nowrap">
                                <div class="flex flex-col">
                                    <span class="font-body text-title-sm text-on-surface tabular-nums">
                                        {{ $item->jadwal_penjemputan->translatedFormat('d M Y') }}
                                    </span>
                                    <span class="font-body text-body-sm text-on-surface-variant tabular-nums">
                                        Pukul {{ $item->jadwal_penjemputan->format('H:i') }} WIB
                                    </span>
                                </div>
                            </td>
                            <td class="px-lg py-md">
                                <div class="flex flex-col">
                                    <span class="font-body text-title-sm text-on-surface">
                                        {{ $item->bankSampah->nama_bank ?? '-' }}
                                    </span>
                                    <span class="font-body text-body-sm text-on-surface-variant line-clamp-1 max-w-[220px]">
                                        {{ $item->alamat_penjemputan }}
                                    </span>
                                </div>
                            </td>
                            <td class="px-lg py-md">
                                <div class="flex flex-wrap gap-xs max-w-[260px]">
                                    @forelse ($item->details as $det)
                                        <span class="inline-flex items-center gap-xs px-sm py-xs rounded bg-surface border border-outline-variant font-body text-body-sm text-on-surface tabular-nums">
                                            <span>{{ $det->kategoriSampah->nama_kategori ?? '-' }}</span>
                                            <strong class="font-mono text-mono-sm text-primary">
                                                {{ rtrim(rtrim(number_format($det->perkiraan_berat, 2, '.', ''), '0'), '.') }} {{ $det->kategoriSampah->satuan ?? 'kg' }}
                                            </strong>
                                        </span>
                                    @empty
                                        <span class="text-body-sm text-on-surface-variant">-</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="px-lg py-md text-body-sm text-on-surface whitespace-nowrap">
                                {{ $item->petugas->name ?? 'Belum ditugaskan' }}
                            </td>
                            <td class="px-lg py-md whitespace-nowrap">
                                @if ($statusKey === 'menunggu')
                                    <span class="px-sm py-xs rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">
                                        Menunggu
                                    </span>
                                @elseif (in_array($statusKey, ['dijadwalkan', 'dalam_perjalanan']))
                                    <span class="px-sm py-xs rounded-full bg-primary-container text-on-primary-container font-label text-label-sm">
                                        {{ $statusKey === 'dalam_perjalanan' ? 'Dalam Perjalanan' : 'Dijadwalkan' }}
                                    </span>
                                @elseif ($statusKey === 'selesai')
                                    <span class="px-sm py-xs rounded-full bg-success-container text-on-success-container font-label text-label-sm">
                                        Selesai
                                    </span>
                                @else
                                    <span class="px-sm py-xs rounded-full bg-error-container text-on-error-container font-label text-label-sm">
                                        Dibatalkan
                                    </span>
                                @endif
                            </td>
                            <td class="px-lg py-md text-right whitespace-nowrap">
                                <div class="inline-flex items-center justify-end gap-xs">
                                    <!-- Tombol Lihat Detail -->
                                    <button type="button"
                                        onclick="openDetailJemputModal(this)"
                                        data-kode="{{ $item->kode_penjemputan }}"
                                        data-bank="{{ $item->bankSampah->nama_bank ?? '-' }}"
                                        data-jadwal="{{ $item->jadwal_penjemputan->translatedFormat('l, d M Y • H:i') }} WIB"
                                        data-alamat="{{ $item->alamat_penjemputan }}"
                                        data-petugas="{{ $item->petugas->name ?? 'Belum ditugaskan' }}"
                                        data-status="{{ ucfirst(str_replace('_', ' ', $statusKey)) }}"
                                        data-catatan="{{ $item->catatan ?: '-' }}"
                                        data-lat="{{ $item->latitude ?? '' }}"
                                        data-lng="{{ $item->longitude ?? '' }}"
                                        data-diambil="{{ $item->waktu_diambil ? $item->waktu_diambil->translatedFormat('d M Y, H:i') . ' WIB' : '-' }}"
                                        data-items='@json($rincianList)'
                                        class="inline-flex items-center gap-xs px-sm py-xs rounded border border-outline-variant bg-surface hover:bg-surface-container-low text-on-surface font-label text-label-sm">
                                        <i data-lucide="eye" class="w-3.5 h-3.5 text-primary"></i>
                                        <span>Detail</span>
                                    </button>

                                    <!-- Tombol Batalkan (khusus status menunggu) -->
                                    @if ($statusKey === 'menunggu')
                                        <button type="button"
                                            onclick="openCancelJemputModal(this)"
                                            data-url="{{ route('masyarakat.penjemputan.cancel', $item->id) }}"
                                            data-kode="{{ $item->kode_penjemputan }}"
                                            class="inline-flex items-center gap-xs px-sm py-xs rounded border border-error/30 bg-error-container/50 text-on-error-container hover:bg-error-container font-label text-label-sm">
                                            Batalkan
                                        </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="7" class="px-lg py-2xl text-center">
                                <div class="flex flex-col items-center gap-sm max-w-md mx-auto">
                                    <div class="w-10 h-10 rounded-full bg-surface border border-outline-variant flex items-center justify-center text-on-surface-variant">
                                        <i data-lucide="truck" class="w-5 h-5"></i>
                                    </div>
                                    <p class="font-body text-title-sm text-on-surface">Belum ada pengajuan penjemputan</p>
                                    <p class="font-body text-body-sm text-on-surface-variant">
                                        Klik tombol Ajukan Penjemputan untuk menjadwalkan penjemputan sampah terpilah di rumah Anda.
                                    </p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-xl py-md border-t border-outline-variant flex items-center justify-between">
            <span class="font-body text-body-sm text-on-surface-variant">Menampilkan {{ $totalPengajuan }} pengajuan penjemputan</span>
        </div>
    </section>

    <!-- Modal Detail Pengajuan Penjemputan -->
    <dialog id="modal-detail-jemput" aria-labelledby="modal-detail-title"
        class="rounded-md border border-outline-variant bg-surface-container text-on-surface p-0 w-full max-w-lg shadow-lg backdrop:bg-primary-deep/40">
        <header class="flex items-center justify-between px-xl py-lg border-b border-outline-variant">
            <div>
                <span id="det-kode" class="font-mono text-mono-sm text-primary">-</span>
                <h2 id="modal-detail-title" class="font-headline text-title-lg text-on-surface">Rincian Penjemputan</h2>
            </div>
            <button type="button" onclick="document.getElementById('modal-detail-jemput').close()"
                aria-label="Tutup modal"
                class="w-9 h-9 rounded inline-flex items-center justify-center text-on-surface-variant hover:bg-surface">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </header>

        <div class="p-xl flex flex-col gap-md">
            <div class="grid grid-cols-2 gap-md p-md rounded bg-surface border border-outline-variant">
                <div>
                    <span class="font-label text-label-sm text-on-surface-variant block">Status</span>
                    <span id="det-status" class="font-body text-title-sm text-on-surface">-</span>
                </div>
                <div>
                    <span class="font-label text-label-sm text-on-surface-variant block">Bank Sampah</span>
                    <span id="det-bank" class="font-body text-title-sm text-on-surface">-</span>
                </div>
                <div>
                    <span class="font-label text-label-sm text-on-surface-variant block">Jadwal Penjemputan</span>
                    <span id="det-jadwal" class="font-body text-body-sm text-on-surface tabular-nums">-</span>
                </div>
                <div>
                    <span class="font-label text-label-sm text-on-surface-variant block">Petugas Lapangan</span>
                    <span id="det-petugas" class="font-body text-body-sm text-on-surface">-</span>
                </div>
            </div>

            <div>
                <span class="font-label text-label-md text-on-surface block mb-xs">Rincian Kategori Sampah</span>
                <ul id="det-items-list" class="divide-y divide-outline-variant rounded border border-outline-variant bg-surface"></ul>
            </div>

            <div class="flex flex-col gap-xs">
                <span class="font-label text-label-md text-on-surface">Alamat &amp; Titik Lokasi</span>
                <p id="det-alamat" class="font-body text-body-sm text-on-surface-variant">-</p>
                <div id="det-coords-wrap" class="hidden items-center justify-between pt-xs">
                    <span id="det-coords" class="font-mono text-mono-sm text-on-surface-variant tabular-nums">-</span>
                    <a id="det-maps-link" href="#" target="_blank" rel="noopener"
                        class="inline-flex items-center gap-xs font-label text-label-sm text-primary hover:underline">
                        <i data-lucide="map-pin" class="w-3.5 h-3.5"></i>
                        <span>Buka di Peta</span>
                    </a>
                </div>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-md pt-xs border-t border-outline-variant">
                <div>
                    <span class="font-label text-label-sm text-on-surface-variant block">Catatan</span>
                    <p id="det-catatan" class="font-body text-body-sm text-on-surface">-</p>
                </div>
                <div>
                    <span class="font-label text-label-sm text-on-surface-variant block">Waktu Diambil</span>
                    <p id="det-diambil" class="font-body text-body-sm text-on-surface tabular-nums">-</p>
                </div>
            </div>
        </div>

        <footer class="flex items-center justify-end px-xl py-md border-t border-outline-variant bg-surface">
            <button type="button" onclick="document.getElementById('modal-detail-jemput').close()"
                class="px-lg py-sm rounded bg-primary text-on-primary font-label text-label-lg">Tutup</button>
        </footer>
    </dialog>

    <!-- Modal Konfirmasi Pembatalan -->
    <dialog id="modal-cancel-jemput" role="alertdialog" aria-labelledby="modal-cancel-title"
        class="rounded-md border border-outline-variant bg-surface-container text-on-surface p-0 w-full max-w-md shadow-lg backdrop:bg-primary-deep/40">
        <header class="px-xl py-lg border-b border-outline-variant">
            <h2 id="modal-cancel-title" class="font-headline text-title-lg text-on-surface">Batalkan Pengajuan?</h2>
        </header>
        <form id="form-cancel-jemput" method="POST">
            @csrf
            @method('PATCH')
            <div class="p-xl">
                <p class="font-body text-body-md text-on-surface-variant">
                    Apakah Anda yakin ingin membatalkan permintaan penjemputan <strong id="cancel-jemput-kode" class="font-mono text-on-surface">-</strong>?
                </p>
            </div>
            <footer class="flex items-center justify-end gap-sm px-xl py-lg border-t border-outline-variant bg-surface">
                <button type="button" onclick="document.getElementById('modal-cancel-jemput').close()"
                    class="px-lg py-sm rounded border border-outline-variant bg-surface-container text-on-surface font-label text-label-lg">Kembali</button>
                <button type="submit"
                    class="px-lg py-sm rounded bg-error text-on-error font-label text-label-lg">Ya, Batalkan</button>
            </footer>
        </form>
    </dialog>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });

        function openDetailJemputModal(btn) {
            const d = btn.dataset;
            document.getElementById('det-kode').textContent    = d.kode;
            document.getElementById('det-status').textContent  = d.status;
            document.getElementById('det-bank').textContent    = d.bank;
            document.getElementById('det-jadwal').textContent  = d.jadwal;
            document.getElementById('det-petugas').textContent = d.petugas;
            document.getElementById('det-alamat').textContent  = d.alamat;
            document.getElementById('det-catatan').textContent = d.catatan;
            document.getElementById('det-diambil').textContent = d.diambil;

            const listEl = document.getElementById('det-items-list');
            const items  = JSON.parse(d.items || '[]');
            listEl.innerHTML = items.length
                ? items.map(item => `
                    <li class="px-md py-sm flex items-center justify-between text-body-sm">
                        <span class="text-on-surface font-medium">${item.nama}</span>
                        <span class="font-mono text-mono-sm text-primary font-semibold tabular-nums">${item.berat} ${item.satuan}</span>
                    </li>
                `).join('')
                : '<li class="px-md py-sm text-body-sm text-on-surface-variant">Tidak ada rincian kategori.</li>';

            const coordsWrap = document.getElementById('det-coords-wrap');
            if (d.lat && d.lng) {
                coordsWrap.classList.remove('hidden');
                coordsWrap.classList.add('flex');
                document.getElementById('det-coords').textContent = `Koordinat: ${d.lat}, ${d.lng}`;
                document.getElementById('det-maps-link').href = `https://www.openstreetmap.org/?mlat=${d.lat}&mlon=${d.lng}#map=17/${d.lat}/${d.lng}`;
            } else {
                coordsWrap.classList.add('hidden');
                coordsWrap.classList.remove('flex');
            }

            document.getElementById('modal-detail-jemput').showModal();
        }

        function openCancelJemputModal(btn) {
            document.getElementById('form-cancel-jemput').action = btn.dataset.url;
            document.getElementById('cancel-jemput-kode').textContent = btn.dataset.kode;
            document.getElementById('modal-cancel-jemput').showModal();
        }

        function filterJemput() {
            const q = document.getElementById('search-jemput').value.toLowerCase();
            const status = document.getElementById('filter-status-jemput').value.toLowerCase();

            document.querySelectorAll('#jemput-table tbody tr[data-status]').forEach(row => {
                const text = row.innerText.toLowerCase();
                const rowStatus = row.dataset.status;

                const matchQ = !q || text.includes(q);
                const matchS = !status || rowStatus === status;

                row.style.display = (matchQ && matchS) ? '' : 'none';
            });
        }
    </script>
@endsection