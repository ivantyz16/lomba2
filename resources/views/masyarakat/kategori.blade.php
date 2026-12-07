@extends('layouts.app')

@section('title', 'Kategori Sampah - DESA-SIRKULAR')
@section('page-title', 'Daftar Kategori & Harga Sampah')
@section('page-description', 'Informasi jenis sampah yang diterima dan harga standar per kilogram.')

@section('content')
    <section class="bg-surface-container border border-outline-variant rounded-md shadow-sm overflow-hidden">
        <header class="px-xl py-lg border-b border-outline-variant flex flex-wrap items-center justify-between gap-md">
            <div class="relative flex-1 max-w-sm">
                <i data-lucide="search" class="w-4 h-4 text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2"></i>
                <input id="cari-kategori" type="search" oninput="filterKategori()" placeholder="Cari jenis sampah..."
                    class="w-full pl-9 pr-md py-sm rounded border border-outline-variant bg-surface text-body-md">
            </div>
            <a href=""
                class="inline-flex items-center gap-sm px-lg py-sm rounded bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg shrink-0">
                <i data-lucide="package-plus" class="w-4 h-4"></i>
                <span>Setor Sekarang</span>
            </a>
        </header>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
                <thead class="bg-surface border-b border-outline-variant">
                    <tr>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Jenis Sampah</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Kategori</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Satuan</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Harga / kg</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Keterangan</th>
                    </tr>
                </thead>
                <tbody id="kategori-tbody" class="divide-y divide-outline-variant">
                    @foreach ($kategori as $item)
                        @php($hargaAktif = $item->hargaSampah instanceof \Illuminate\Support\Collection ? $item->hargaSampah->first() : $item->hargaSampah)
                        <tr data-item="{{ strtolower($item->nama_kategori . ' ' . $item->kode_kategori) }}" class="hover:bg-surface-container-low">
                            <td class="px-lg py-md font-semibold">{{ $item->nama_kategori }}</td>
                            <td class="px-lg py-md font-mono text-mono-sm">{{ $item->kode_kategori }}</td>
                            <td class="px-lg py-md">{{ $item->satuan ?? 'kg' }}</td>
                            <td class="px-lg py-md font-mono tabular-nums font-semibold text-primary">
                                Rp {{ number_format((float) ($hargaAktif?->harga_per_kg ?? 0), 0, ',', '.') }}
                            </td>
                            <td class="px-lg py-md text-body-sm text-on-surface-variant">
                                {{ $item->deskripsi ?? $item->keterangan ?? 'Tidak ada keterangan' }}
                            </td>
                        </tr>
                    @endforeach
                </tbody>
            </table>
        </div>
    </section>

    <dialog id="modal-keluar" role="alertdialog" aria-labelledby="modal-keluar-title"
        class="rounded-md border border-outline-variant bg-surface-container text-on-surface p-0 w-full max-w-md shadow-lg backdrop:bg-primary-deep/40">
        <header class="px-xl py-lg border-b border-outline-variant">
            <h2 id="modal-keluar-title" class="font-headline text-title-lg">Keluar dari Aplikasi?</h2>
        </header>
        <form action="{{ route('logout') }}" method="post">
            @csrf
            <div class="p-xl">
                <p class="font-body text-body-md text-on-surface-variant">Apakah Anda yakin ingin mengakhiri sesi dan keluar
                    dari DESA-SIRKULAR?</p>
            </div>
            <footer class="flex items-center justify-end gap-sm px-xl py-lg border-t border-outline-variant bg-surface">
                <button type="button" onclick="document.getElementById('modal-keluar').close()"
                    class="px-lg py-sm rounded border border-outline-variant bg-surface-container font-label text-label-lg">Batal</button>
                <button type="submit" onclick="document.getElementById('modal-keluar').close()"
                    class="px-lg py-sm rounded bg-error text-on-error font-label text-label-lg">Ya, Keluar</button>
            </footer>
        </form>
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

        function filterKategori() {
            const q = document.getElementById('cari-kategori').value.toLowerCase();
            document.querySelectorAll('#kategori-tbody tr').forEach(row => {
                row.classList.toggle('hidden', !row.dataset.item.includes(q));
            });
        }
    </script>
@endsection