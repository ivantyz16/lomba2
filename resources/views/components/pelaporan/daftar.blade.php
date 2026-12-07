@php
    $filterId = 'filter-status-' . $role;
    $searchId = 'search-laporan-' . $role;
    $tableId = 'tabel-laporan-' . $role;
    $routePrefix = $routePrefix ?? $role . '.pelaporan';
    $showCreate = $showCreate ?? true;
@endphp

<section class="bg-surface-container border border-outline-variant rounded-md shadow-sm overflow-hidden">
    <header class="p-xl border-b border-outline-variant flex flex-col gap-md sm:flex-row sm:items-center sm:justify-between">
        <div>
            <h2 class="font-headline text-title-lg text-on-surface">Daftar Laporan</h2>
            <p class="font-body text-body-sm text-on-surface-variant mt-xs">
                {{ ! empty($adminView) ? 'Laporan yang masuk di desa Anda beserta perkembangan penanganannya.' : 'Laporan yang telah Anda ajukan beserta perkembangan penanganannya.' }}
            </p>
        </div>
        @if ($showCreate)
        <a href="{{ route($routePrefix.'.create') }}"
            class="inline-flex min-h-11 items-center justify-center gap-sm px-lg py-sm rounded bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
            <i data-lucide="plus" aria-hidden="true" class="w-4 h-4"></i>
            <span>Buat Laporan</span>
        </a>
        @endif
    </header>

    <div class="p-lg bg-surface border-b border-outline-variant grid grid-cols-1 sm:grid-cols-2 gap-md">
        <div class="flex flex-col gap-xs">
            <label for="{{ $searchId }}" class="font-label text-label-sm text-on-surface-variant">Cari laporan</label>
            <div class="relative">
                <i data-lucide="search" aria-hidden="true" class="w-4 h-4 text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input type="search" id="{{ $searchId }}" oninput="filterLaporan('{{ $role }}')"
                    placeholder="Nomor, judul, atau pihak dilaporkan"
                    class="w-full pl-9 pr-md py-sm rounded border border-outline-variant bg-surface-container text-body-sm text-on-surface focus:border-primary focus:ring-primary">
            </div>
        </div>
        <div class="flex flex-col gap-xs">
            <label for="{{ $filterId }}" class="font-label text-label-sm text-on-surface-variant">Filter status</label>
            <select id="{{ $filterId }}" onchange="filterLaporan('{{ $role }}')"
                class="w-full px-md py-sm rounded border border-outline-variant bg-surface-container text-body-sm text-on-surface focus:border-primary focus:ring-primary">
                <option value="">Semua Status</option>
                <option value="diajukan">Diajukan</option>
                <option value="diverifikasi">Diverifikasi</option>
                <option value="diproses">Diproses</option>
                <option value="menunggu-klarifikasi">Menunggu Klarifikasi</option>
                <option value="selesai">Selesai</option>
                <option value="ditolak">Ditolak</option>
            </select>
        </div>
    </div>

    <div class="overflow-x-auto">
        <table class="w-full text-left border-collapse min-w-[760px]" id="{{ $tableId }}">
            <thead class="bg-surface border-b border-outline-variant">
                <tr>
                    <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Nomor Laporan</th>
                    @if (! empty($adminView))
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Pelapor</th>
                    @endif
                    <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Kategori</th>
                    <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Pihak Dilaporkan</th>
                    <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Tanggal</th>
                    <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Status</th>
                    <th class="px-lg py-md font-label text-label-md text-on-surface-variant text-right">Aksi</th>
                </tr>
            </thead>
            <tbody class="divide-y divide-outline-variant">
                @forelse ($laporans as $laporan)
                    <tr class="laporan-baris hover:bg-surface-container-low" data-status="{{ $laporan->status }}">
                        <td class="px-lg py-md">
                            <span class="font-mono text-mono-sm font-semibold text-primary whitespace-nowrap">{{ $laporan->kode_laporan }}</span>
                            <span class="block font-body text-body-sm text-on-surface mt-xs max-w-[240px] truncate">{{ $laporan->judul }}</span>
                        </td>
                        @if (! empty($adminView))
                            <td class="px-lg py-md text-body-sm text-on-surface">{{ $laporan->pelapor?->name ?? '-' }}</td>
                        @endif
                        <td class="px-lg py-md text-body-sm text-on-surface">{{ $laporan->kategori }}</td>
                        <td class="px-lg py-md text-body-sm text-on-surface">{{ $laporan->terlapor?->name ?? '-' }}</td>
                        <td class="px-lg py-md text-body-sm text-on-surface-variant tabular-nums whitespace-nowrap">
                            {{ $laporan->created_at->translatedFormat('d M Y') }}
                        </td>
                        <td class="px-lg py-md whitespace-nowrap">
                            @include('components.pelaporan.status-badge', ['status' => $laporan->status, 'label' => \Illuminate\Support\Str::headline(str_replace('-', ' ', $laporan->status))])
                        </td>
                        <td class="px-lg py-md text-right whitespace-nowrap">
                            <a href="{{ route($routePrefix.'.show', $laporan->kode_laporan) }}"
                                class="inline-flex items-center gap-xs px-md py-xs rounded border border-outline-variant bg-surface hover:bg-primary-container hover:text-primary font-label text-label-sm focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                                <i data-lucide="eye" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                <span>Detail</span>
                            </a>
                        </td>
                    </tr>
                @empty
                    <tr class="laporan-kosong">
                        <td colspan="{{ ! empty($adminView) ? 7 : 6 }}" class="px-lg py-2xl text-center">
                            <div class="flex flex-col items-center gap-xs text-on-surface-variant">
                                <i data-lucide="file-text" aria-hidden="true" class="w-8 h-8"></i>
                                <span class="font-headline text-title-md text-on-surface">Belum ada laporan</span>
                                <p class="font-body text-body-sm">{{ ! empty($adminView) ? 'Laporan yang masuk akan tampil di sini.' : 'Laporan yang Anda buat akan tampil di sini.' }}</p>
                            </div>
                        </td>
                    </tr>
                @endforelse
                <tr id="laporan-tidak-ditemukan-{{ $role }}" class="hidden">
                    <td colspan="{{ ! empty($adminView) ? 7 : 6 }}" class="px-lg py-2xl text-center">
                        <div class="flex flex-col items-center gap-xs text-on-surface-variant">
                            <i data-lucide="search-x" aria-hidden="true" class="w-8 h-8"></i>
                            <span class="font-headline text-title-md text-on-surface">Laporan tidak ditemukan</span>
                            <p class="font-body text-body-sm">Coba kata kunci lain atau ubah filter status.</p>
                        </div>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>

    <footer class="px-xl py-md border-t border-outline-variant bg-surface">
        <p class="font-body text-body-sm text-on-surface-variant">{{ $laporans->firstItem() ?? 0 }}–{{ $laporans->lastItem() ?? 0 }} dari {{ $laporans->total() }} laporan</p>
        <div class="mt-md">{{ $laporans->links() }}</div>
    </footer>
</section>

<script>
    function filterLaporan(peran) {
        const query = document.getElementById('search-laporan-' + peran).value.trim().toLowerCase();
        const status = document.getElementById('filter-status-' + peran).value;
        const table = document.getElementById('tabel-laporan-' + peran);
        const baris = table.querySelectorAll('tr.laporan-baris');
        const kosong = table.querySelector('tr.laporan-kosong');
        const tidakDitemukan = document.getElementById('laporan-tidak-ditemukan-' + peran);
        let terlihat = 0;

        baris.forEach((row) => {
            const cocokTeks = !query || row.innerText.toLowerCase().includes(query);
            const cocokStatus = !status || row.dataset.status === status;
            const tampil = cocokTeks && cocokStatus;
            row.classList.toggle('hidden', !tampil);
            if (tampil) terlihat++;
        });

        if (kosong) {
            kosong.classList.toggle('hidden', baris.length > 0);
        }
        tidakDitemukan.classList.toggle('hidden', baris.length === 0 || terlihat > 0);
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) lucide.createIcons();
    });
</script>
