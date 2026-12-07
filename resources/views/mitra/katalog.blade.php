@extends('layouts.mitra')

@section('title', 'Katalog Sampah - DESA-SIRKULAR')
@section('page-title', 'Katalog Stok Sampah Desa')
@section('page-description', 'Pilih kategori sampah siap beli dari unit bank sampah desa, tambahkan ke keranjang, lalu lanjutkan ke checkout.')

@section('content')
    @unless ($lokasiLengkap)
        <section role="alert"
            class="rounded-2xl bg-warning-container border border-warning/40 p-xl flex flex-wrap items-center justify-between gap-md">
            <div class="flex items-start gap-md min-w-0">
                <div class="w-11 h-11 rounded-xl bg-surface-container border border-warning/30 text-on-warning-container flex items-center justify-center shrink-0">
                    <i data-lucide="map-pin-off" aria-hidden="true" class="w-5 h-5"></i>
                </div>
                <div class="min-w-0">
                    <h2 class="font-headline text-title-md text-on-warning-container">Lokasi gudang belum ditentukan</h2>
                    <p class="font-body text-body-sm text-on-warning-container mt-xs">
                        Tentukan titik lokasi gudang di halaman profil sebelum melakukan checkout.
                    </p>
                </div>
            </div>
            <a href="{{ route('mitra.profil') }}"
                class="min-h-[44px] inline-flex items-center justify-center gap-xs px-xl py-sm rounded-lg border border-primary bg-primary text-on-primary hover:bg-primary-hover active:scale-[0.99] font-title text-label-md transition-all duration-150 shrink-0">
                <i data-lucide="map-pin" aria-hidden="true" class="w-4 h-4"></i>
                <span>Atur Lokasi</span>
            </a>
        </section>
    @endunless

    {{-- 1. KPI RINGKASAN KATALOG --}}
    <section aria-label="Ringkasan stok katalog" class="grid grid-cols-1 sm:grid-cols-3 gap-lg items-stretch">
        <article class="rounded-2xl bg-surface-container border border-outline-variant p-xl flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between gap-md">
                <div>
                    <span class="font-title text-label-md text-on-surface-variant">Unit Bank Sampah</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">
                        {{ number_format($totalUnitBank, 0, ',', '.') }}
                    </h2>
                </div>
                <div class="w-11 h-11 rounded-xl bg-primary-container border border-outline-variant text-primary flex items-center justify-center shrink-0">
                    <i data-lucide="building-2" aria-hidden="true" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Unit aktif dengan stok tersedia</p>
        </article>

        <article class="rounded-2xl bg-surface-container border border-outline-variant p-xl flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between gap-md">
                <div>
                    <span class="font-title text-label-md text-on-surface-variant">Item Stok Tersedia</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">
                        {{ number_format($totalJenisTersedia, 0, ',', '.') }}
                    </h2>
                </div>
                <div class="w-11 h-11 rounded-xl bg-primary-container border border-outline-variant text-primary flex items-center justify-center shrink-0">
                    <i data-lucide="layers" aria-hidden="true" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Pilihan jenis sampah terpilah</p>
        </article>

        <article class="rounded-2xl bg-surface-container border border-outline-variant p-xl flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between gap-md">
                <div>
                    <span class="font-title text-label-md text-on-surface-variant">Total Berat Siap Beli</span>
                    <h2 class="font-headline text-display-md text-primary tabular-nums mt-xs">
                        {{ rtrim(rtrim(number_format($totalBeratSiapBeli, 2, ',', '.'), '0'), ',') }} kg
                    </h2>
                </div>
                <div class="w-11 h-11 rounded-xl bg-primary-container border border-outline-variant text-primary flex items-center justify-center shrink-0">
                    <i data-lucide="package-check" aria-hidden="true" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-primary">Siap diajukan untuk pengangkutan</p>
        </article>
    </section>

    {{-- 2. PANEL FILTER & GRID KATALOG MATERIAL --}}
    <section aria-labelledby="katalog-grid-heading"
        class="rounded-2xl bg-surface-container border border-outline-variant overflow-hidden mt-lg">
        {{-- Header & Kontrol Filter --}}
        <div class="p-xl sm:p-2xl border-b border-outline-variant flex flex-col gap-lg">
            <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-md">
                <div>
                    <h2 id="katalog-grid-heading" class="font-headline text-headline-md text-on-surface">
                        Daftar Stok Material
                    </h2>
                    <p class="font-body text-body-sm text-on-surface-variant">
                        Harga standar ditetapkan oleh Admin Desa dan stok diperbarui secara langsung.
                    </p>
                </div>

                <a href="{{ route('mitra.checkout.index') }}"
                    class="min-h-[44px] inline-flex items-center justify-center gap-sm px-xl py-sm rounded-lg border border-primary bg-primary text-on-primary hover:bg-primary-hover active:scale-[0.99] font-title text-label-md transition-all duration-150 shrink-0">
                    <i data-lucide="shopping-cart" aria-hidden="true" class="w-4 h-4"></i>
                    <span>Checkout</span>
                </a>
            </div>

            <div class="grid grid-cols-1 md:grid-cols-12 gap-md">
                <div class="md:col-span-6 relative">
                    <label for="search-katalog" class="sr-only">Cari jenis sampah atau nama bank</label>
                    <i data-lucide="search" aria-hidden="true" class="w-4 h-4 text-on-surface-variant absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    <input type="search" id="search-katalog" oninput="filterKatalog()"
                        placeholder="Cari jenis sampah atau nama bank..."
                        class="w-full min-h-[44px] pl-10 pr-md py-sm rounded-lg border border-outline-variant bg-surface font-body text-body-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:border-primary">
                </div>

                <div class="md:col-span-3 relative">
                    <label for="filter-bank" class="sr-only">Filter Bank Sampah</label>
                    <select id="filter-bank" onchange="filterKatalog()"
                        class="w-full min-h-[44px] appearance-none rounded-lg border border-outline-variant bg-surface font-body text-body-sm text-on-surface py-sm pl-md pr-10 focus:outline-none focus:border-primary cursor-pointer">
                        <option value="">Semua Bank Sampah</option>
                        @foreach ($bankSampahs as $bank)
                            <option value="{{ $bank->id }}">{{ $bank->nama_bank }}</option>
                        @endforeach
                    </select>
                    <i data-lucide="chevron-down" aria-hidden="true" class="w-4 h-4 text-on-surface-variant absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>

                <div class="md:col-span-3 relative">
                    <label for="filter-kategori" class="sr-only">Filter Kategori</label>
                    <select id="filter-kategori" onchange="filterKatalog()"
                        class="w-full min-h-[44px] appearance-none rounded-lg border border-outline-variant bg-surface font-body text-body-sm text-on-surface py-sm pl-md pr-10 focus:outline-none focus:border-primary cursor-pointer">
                        <option value="">Semua Kategori</option>
                        @foreach ($kategoris as $kat)
                            <option value="{{ $kat->id }}">{{ $kat->nama_kategori }}</option>
                        @endforeach
                    </select>
                    <i data-lucide="chevron-down" aria-hidden="true" class="w-4 h-4 text-on-surface-variant absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
            </div>
        </div>

        {{-- Grid Kartu Material --}}
        <div id="grid-katalog" class="p-xl sm:p-2xl grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-lg">
            @forelse ($stokList as $item)
                <article class="katalog-card group min-w-0 rounded-2xl border border-outline-variant bg-surface hover:border-primary hover:-translate-y-0.5 transition-all duration-200 overflow-hidden flex flex-col justify-between"
                    data-bank="{{ $item->bank_sampah_id }}"
                    data-kategori="{{ $item->kategori_id }}">
                    <div>
                        {{-- Bingkai Gambar Asli dari Database --}}
                        <div class="w-full aspect-[4/3] p-lg pb-0">
                            <div class="relative w-full h-full rounded-xl bg-primary-container/40 border border-outline-variant flex items-center justify-center overflow-hidden">
                                @if (!empty($item->gambar_url))
                                    <img src="{{ $item->gambar_url }}"
                                        alt="{{ $item->nama_kategori }}"
                                        width="720"
                                        height="540"
                                        loading="lazy"
                                        onerror="this.classList.add('hidden'); this.nextElementSibling.classList.remove('hidden');"
                                        class="w-full h-full object-cover group-hover:scale-[1.03] transition-transform duration-200">
                                    <div class="hidden w-full h-full flex items-center justify-center text-primary">
                                        <i data-lucide="recycle" aria-hidden="true" class="w-12 h-12"></i>
                                    </div>
                                @else
                                    <i data-lucide="recycle" aria-hidden="true" class="w-12 h-12 text-primary"></i>
                                @endif

                                <span class="absolute top-3 left-3 px-sm py-xs rounded-lg bg-surface-container border border-outline-variant text-primary font-title text-label-sm tabular-nums">
                                    Stok {{ rtrim(rtrim(number_format($item->jumlah_tersedia, 2, ',', '.'), '0'), ',') }} {{ $item->satuan }}
                                </span>
                            </div>
                        </div>

                        {{-- Informasi Material --}}
                        <div class="p-lg pb-md flex flex-col gap-xs">
                            <div class="flex items-center justify-between gap-xs">
                                <span class="font-body text-label-sm text-on-surface-variant truncate flex items-center gap-xs">
                                    <i data-lucide="building-2" aria-hidden="true" class="w-3.5 h-3.5 shrink-0 text-primary"></i>
                                    <span class="truncate">{{ $item->nama_bank }}</span>
                                </span>

                                @if (!empty($item->kode_kategori))
                                    <span class="font-mono text-mono-sm text-on-surface-variant shrink-0">{{ $item->kode_kategori }}</span>
                                @endif
                            </div>

                            <h3 class="font-headline text-title-lg text-on-surface group-hover:text-primary transition-colors">
                                {{ $item->nama_kategori }}
                            </h3>

                            <p class="font-title text-title-md text-primary tabular-nums">
                                Rp{{ number_format($item->harga_per_kg, 0, ',', '.') }} / {{ $item->satuan }}
                            </p>

                            <p class="font-body text-body-sm text-on-surface-variant line-clamp-2 min-h-[2.5rem] mt-xs">
                                {{ $item->deskripsi ?: 'Sampah terpilah siap angkut dari unit bank sampah.' }}
                            </p>

                            @if ($item->alamat_bank !== '-')
                                <p class="pt-sm mt-xs border-t border-outline-variant font-body text-body-sm text-on-surface-variant flex items-center gap-xs">
                                    <i data-lucide="map-pin" aria-hidden="true" class="w-3.5 h-3.5 shrink-0 text-primary"></i>
                                    <span class="truncate">{{ $item->alamat_bank }}</span>
                                </p>
                            @endif
                        </div>
                    </div>

                    {{-- Footer Kartu dengan Border Atas --}}
                    <div class="px-lg py-md bg-surface-container border-t border-outline-variant">
                        <button type="button" onclick="tambahKeKeranjang(this)"
                            data-stock-id="{{ $item->stok_id }}"
                            data-stock-name="{{ $item->nama_kategori }}"
                            class="w-full min-h-[44px] inline-flex items-center justify-center gap-xs px-md py-sm rounded-lg border border-primary bg-primary text-on-primary font-title text-label-md hover:bg-primary-hover active:scale-[0.99] transition-all duration-150 disabled:cursor-not-allowed disabled:opacity-60">
                            <i data-lucide="shopping-cart" aria-hidden="true" class="w-4 h-4"></i>
                            <span>Tambah ke Keranjang</span>
                        </button>
                    </div>
                </article>
            @empty
                <div class="col-span-full rounded-2xl bg-surface border border-outline-variant p-2xl text-center">
                    <div class="w-12 h-12 rounded-xl bg-primary-container border border-outline-variant text-primary flex items-center justify-center mx-auto">
                        <i data-lucide="package-open" aria-hidden="true" class="w-6 h-6"></i>
                    </div>
                    <h3 class="mt-md font-title text-title-md text-on-surface">Belum ada stok sampah tersedia</h3>
                    <p class="mt-xs font-body text-body-sm text-on-surface-variant">Periksa kembali ketersediaan stok di katalog secara berkala.</p>
                </div>
            @endforelse
        </div>

        <div id="empty-filter-katalog" class="hidden mx-xl sm:mx-2xl mb-2xl rounded-2xl bg-surface border border-outline-variant p-2xl text-center" role="status" aria-live="polite">
            <p class="font-title text-title-md text-on-surface">Item katalog tidak ditemukan</p>
            <p class="mt-xs font-body text-body-sm text-on-surface-variant">Ubah kata kunci pencarian atau pilihan filter bank sampah dan kategori.</p>
        </div>

        <footer class="px-xl sm:px-2xl py-md border-t border-outline-variant bg-surface flex flex-wrap items-center justify-between gap-sm">
            <span class="font-body text-body-sm text-on-surface-variant">Pastikan kapasitas armada pengangkutan sesuai dengan total berat yang diajukan.</span>
            <span id="katalog-count-label" class="font-title text-label-md text-on-surface tabular-nums">Menampilkan {{ $stokList->count() }} item</span>
        </footer>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });

        async function tambahKeKeranjang(button) {
            const stockId = button.dataset.stockId;
            const stockName = button.dataset.stockName;

            button.disabled = true;

            try {
                await addCartItem(stockId, 1);
                showToast(`${stockName} ditambahkan ke keranjang.`);
                openCartDrawer();
            } catch (error) {
                showToast(error.message || 'Produk tidak dapat ditambahkan ke keranjang.');
            } finally {
                button.disabled = false;
            }
        }

        function filterKatalog() {
            const q    = document.getElementById('search-katalog').value.toLowerCase();
            const bank = document.getElementById('filter-bank').value;
            const kat  = document.getElementById('filter-kategori').value;

            let visibleCount = 0;
            const cards = document.querySelectorAll('.katalog-card');

            cards.forEach(card => {
                const matchQ    = !q || card.innerText.toLowerCase().includes(q);
                const matchBank = !bank || card.dataset.bank === bank;
                const matchKat  = !kat || card.dataset.kategori === kat;
                const show      = matchQ && matchBank && matchKat;

                card.classList.toggle('hidden', !show);
                if (show) visibleCount++;
            });

            document.getElementById('empty-filter-katalog').classList.toggle('hidden', visibleCount > 0 || cards.length === 0);
            document.getElementById('katalog-count-label').textContent = `Menampilkan ${visibleCount} item`;
        }
    </script>
@endsection