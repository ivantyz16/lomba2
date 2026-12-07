@extends('layouts.mitra')

@section('title', 'Beranda Mitra')
@section('page-title', 'Beranda Mitra')
@section('page-subtitle', '')

@section('header-search')
    <div class="hidden md:block relative w-64">
        <i data-lucide="search" aria-hidden="true" class="w-4 h-4 absolute left-md top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none"></i>
        <input id="search-desktop" type="search"
            oninput="handleSearch(this.value)"
            aria-label="Cari material"
            placeholder="Cari material atau bank..."
            class="w-full min-h-[44px] rounded-full bg-surface border border-outline-variant pl-9 pr-md py-sm font-body text-body-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:border-primary">
    </div>
@endsection

@section('content')

{{-- PENCARIAN MOBILE --}}
<div class="md:hidden relative">
    <i data-lucide="search" aria-hidden="true" class="w-4 h-4 absolute left-lg top-1/2 -translate-y-1/2 text-on-surface-variant pointer-events-none"></i>
    <input id="search-mobile" type="search"
        oninput="handleSearch(this.value)"
        aria-label="Cari material"
        placeholder="Cari material atau bank..."
        class="w-full min-h-[44px] rounded-full bg-surface-container border border-outline-variant pl-10 pr-lg py-sm font-body text-body-md text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:border-primary">
</div>

<section aria-label="Bank sampah desa" class="overflow-hidden rounded-2xl border border-outline-variant">
    <img src="https://images.unsplash.com/photo-1581092160562-40aa08e78837?auto=format&amp;fit=crop&amp;w=960&amp;q=80"
        alt="Pengelola memeriksa persediaan bahan baku"
        width="960"
        height="480"
        class="h-48 w-full object-cover sm:h-64">
</section>

<section id="notifikasi" aria-labelledby="notifications-heading" class="flex flex-col gap-sm">
    <h2 id="notifications-heading" class="font-headline text-headline-md text-on-surface">Notifikasi</h2>
    @if (($notifikasiPenolakan ?? collect())->isNotEmpty())
    @foreach ($notifikasiPenolakan as $notif)
        <div role="alert" class="rounded-xl border border-error/30 bg-error-container px-lg py-md text-on-error-container flex flex-wrap items-center justify-between gap-sm">
            <div>
                <p class="font-title text-label-md">{{ $notif->data['pesan'] ?? 'Pesanan ditolak.' }}</p>
                @if (!empty($notif->data['alasan_penolakan']))
                    <p class="font-body text-body-sm">Alasan: {{ $notif->data['alasan_penolakan'] }}</p>
                @endif
            </div>
            @if (!empty($notif->data['pembelian_id']))
                <a href="{{ route('mitra.pembelian.pay', $notif->data['pembelian_id']) }}"
                    class="inline-flex items-center px-md py-xs rounded-lg bg-primary text-on-primary font-label text-label-sm">
                    Cek Status Refund
                </a>
            @endif
        </div>
    @endforeach
    @else
        <p class="rounded-xl border border-outline-variant bg-surface-container px-lg py-md font-body text-body-sm text-on-surface-variant">
            Tidak ada notifikasi baru.
        </p>
    @endif
</section>

{{-- 2. MATERIAL TERSEDIA (GAMBAR DIAMBIL DARI DATABASE) --}}
<section id="rekomendasi" aria-labelledby="featured-heading"
    class="rounded-2xl bg-surface-container border border-outline-variant p-xl sm:p-2xl flex flex-col gap-lg">
    <div class="flex flex-col sm:flex-row sm:items-center justify-between gap-md">
        <div>
            <h2 id="featured-heading" class="font-headline text-headline-md text-on-surface">
                Material Tersedia
            </h2>
            <p class="font-body text-body-sm text-on-surface-variant">
                Pilih material daur ulang terpilah dari bank sampah desa.
            </p>
        </div>

        <div class="flex flex-wrap items-center gap-sm">
            <div class="w-full sm:w-52">
                <label for="filter-bank-home" class="sr-only">Filter Bank Sampah</label>
                <select id="filter-bank-home" onchange="applyFilters()"
                    class="w-full min-h-[44px] rounded-lg border border-outline-variant bg-surface px-md py-sm font-body text-body-sm text-on-surface cursor-pointer focus:outline-none focus:border-primary">
                    <option value="">Semua Bank Sampah</option>
                    @foreach ($bankSampah as $bank)
                        <option value="{{ $bank->id }}">{{ $bank->nama_bank }}</option>
                    @endforeach
                </select>
            </div>

            <a href="{{ route('mitra.katalog.index') }}"
                class="min-h-[44px] px-lg rounded-lg border border-primary bg-primary text-on-primary hover:bg-primary-hover active:scale-[0.99] font-title text-label-md inline-flex items-center justify-center transition-all duration-150 shrink-0">
                Lihat Semua Produk
            </a>
        </div>
    </div>

    {{-- Filter Kategori Cepat --}}
    @if ($kategoriSampah->isNotEmpty())
        <div class="flex flex-wrap items-center gap-sm">
            <button type="button" onclick="filterCategory('all', this)"
                data-filter-slug="all"
                aria-pressed="true"
                class="category-pill min-h-[44px] inline-flex items-center justify-center px-lg py-xs rounded-lg bg-primary text-on-primary border border-primary font-title text-label-md transition-colors duration-150">
                Semua
            </button>

            @foreach ($kategoriSampah as $kategori)
                @php $slug = \Illuminate\Support\Str::slug($kategori->nama_kategori); @endphp
                <button type="button"
                    onclick="filterCategory('{{ $slug }}', this)"
                    data-filter-slug="{{ $slug }}"
                    aria-pressed="false"
                    class="category-pill min-h-[44px] inline-flex items-center justify-center px-lg py-xs rounded-lg bg-surface border border-outline-variant text-on-surface hover:bg-primary-container/50 hover:border-outline font-title text-label-md transition-colors duration-150">
                    {{ $kategori->nama_kategori }}
                </button>
            @endforeach
        </div>
    @endif

    @if ($rekomendasiSampah->isNotEmpty())
        <div id="product-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-lg">
            @foreach ($rekomendasiSampah as $stok)
                @php
                    $kategori = $stok->kategoriSampah;
                    $harga = $kategori->hargaSampah->harga_per_kg
                        ?? $kategori->harga_per_kg
                        ?? 0;
                    $nama = $kategori->nama_kategori;
                    $gambarUrl = $kategori->gambar
                        ? ($kategori->gambar_url ?? asset('storage/' . $kategori->gambar))
                        : '';
                @endphp

                <article
                    class="product-card group min-w-0 rounded-2xl bg-surface border border-outline-variant hover:border-primary hover:-translate-y-0.5 transition-all duration-200 flex flex-col justify-between overflow-hidden"
                    data-category="{{ \Illuminate\Support\Str::slug($nama) }}"
                    data-bank="{{ $stok->bank_sampah_id }}"
                    data-name="{{ strtolower($nama . ' ' . ($stok->bankSampah->nama_bank ?? '')) }}">

                    <div>
                        {{-- Gambar Material Asli dari Database --}}
                        <div class="w-full aspect-[4/3] p-lg pb-0 flex items-center justify-center overflow-hidden">
                            <div class="w-full h-full rounded-xl bg-primary-container/40 border border-outline-variant flex items-center justify-center overflow-hidden">
                                @if ($gambarUrl)
                                    <img src="{{ $gambarUrl }}"
                                        alt="{{ $nama }}"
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
                            </div>
                        </div>

                        {{-- Informasi Material --}}
                        <div class="p-lg pb-md flex flex-col gap-xs">
                            <span class="font-body text-label-sm text-on-surface-variant truncate">
                                {{ $stok->bankSampah->nama_bank ?? 'Bank Sampah' }} &middot; Stok {{ number_format($stok->jumlah_dapat_diajukan, 1, ',', '.') }} {{ $kategori->satuan ?? 'kg' }}
                            </span>

                            <h3 class="font-headline text-title-lg text-on-surface group-hover:text-primary transition-colors">
                                {{ $nama }}
                            </h3>

                            <p class="font-title text-title-md text-primary tabular-nums">
                                Rp{{ number_format($harga, 0, ',', '.') }} / {{ $kategori->satuan ?? 'kg' }}
                            </p>
                        </div>
                    </div>

                    {{-- Footer Kartu dengan Border Atas --}}
                    <div class="px-lg py-md bg-surface-container border-t border-outline-variant flex items-center justify-between gap-sm">
                        <button type="button" onclick="openProductDetail(this)"
                            data-stock-id="{{ $stok->id }}"
                            data-name="{{ $nama }}"
                            data-image="{{ $gambarUrl }}"
                            data-price="{{ $harga }}"
                            data-stock="{{ $stok->jumlah_dapat_diajukan }}"
                            data-bank="{{ $stok->bankSampah->nama_bank ?? 'Bank Sampah' }}"
                            data-bank-id="{{ $stok->bank_sampah_id }}"
                            data-unit="{{ $kategori->satuan ?? 'kg' }}"
                            data-description="{{ $kategori->deskripsi ?? '' }}"
                            class="min-h-[44px] inline-flex items-center gap-xs font-title text-label-md text-primary hover:underline">
                            <span>Lihat Detail</span>
                            <i data-lucide="chevron-right" aria-hidden="true" class="w-4 h-4"></i>
                        </button>

                        <button type="button" onclick="openProductDetail(this)"
                            data-stock-id="{{ $stok->id }}"
                            data-name="{{ $nama }}"
                            data-image="{{ $gambarUrl }}"
                            data-price="{{ $harga }}"
                            data-stock="{{ $stok->jumlah_dapat_diajukan }}"
                            data-bank="{{ $stok->bankSampah->nama_bank ?? 'Bank Sampah' }}"
                            data-bank-id="{{ $stok->bank_sampah_id }}"
                            data-unit="{{ $kategori->satuan ?? 'kg' }}"
                            data-description="{{ $kategori->deskripsi ?? '' }}"
                            aria-label="Tambah {{ $nama }} ke keranjang"
                            class="min-h-[44px] px-md rounded-lg border border-primary bg-primary text-on-primary hover:bg-primary-hover inline-flex items-center justify-center gap-xs font-title text-label-sm transition-colors duration-150 shrink-0">
                            <i data-lucide="shopping-cart" aria-hidden="true" class="w-4 h-4"></i>
                            <span>Beli</span>
                        </button>
                    </div>
                </article>
            @endforeach
        </div>

        <div id="empty-state" class="hidden rounded-2xl bg-surface border border-outline-variant p-2xl text-center" role="status" aria-live="polite">
            <p class="font-title text-title-md text-on-surface">Material tidak ditemukan</p>
            <p class="mt-xs font-body text-body-sm text-on-surface-variant">Ubah kata kunci pencarian atau pilih bank sampah lain.</p>
        </div>
    @else
        <div class="rounded-2xl bg-surface border border-outline-variant p-2xl text-center">
            <h3 class="font-title text-title-md text-on-surface">Belum ada stok tersedia</h3>
            <p class="mt-xs font-body text-body-sm text-on-surface-variant">Periksa kembali ketersediaan stok bank sampah desa secara berkala.</p>
        </div>
    @endif
</section>

{{-- 3. BELANJA BERDASARKAN BANK SAMPAH TERDEKAT (PANEL BER-BORDER) --}}
@if ($bankSampah->isNotEmpty())
<section aria-labelledby="nearby-bank-heading"
    class="rounded-2xl bg-surface-container border border-outline-variant p-xl sm:p-2xl flex flex-col gap-lg">
    <div class="flex flex-col sm:flex-row sm:items-end justify-between gap-sm">
        <div>
            <h2 id="nearby-bank-heading" class="font-headline text-headline-md text-on-surface">
                Belanja Berdasarkan Bank Sampah Terdekat
            </h2>
            <p class="font-body text-body-sm text-on-surface-variant">
                Pilih titik bank sampah terdekat untuk melihat stok yang siap dijemput.
            </p>
        </div>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-md">
        @foreach ($bankSampah as $bank)
            <button type="button"
                onclick="selectBankCard('{{ $bank->id }}')"
                class="text-left rounded-2xl bg-surface border border-outline-variant hover:border-primary hover:-translate-y-0.5 p-lg flex items-center justify-between gap-md transition-all duration-150 group">
                <div class="flex items-start gap-md min-w-0">
                    <div class="w-11 h-11 rounded-xl bg-primary-container border border-outline-variant text-primary flex items-center justify-center shrink-0 group-hover:bg-primary group-hover:text-on-primary group-hover:border-primary transition-colors">
                        <i data-lucide="map-pin" aria-hidden="true" class="w-5 h-5"></i>
                    </div>

                    <div class="min-w-0 flex flex-col gap-0.5">
                        <h3 class="font-headline text-title-md text-on-surface group-hover:text-primary transition-colors truncate">
                            {{ $bank->nama_bank }}
                        </h3>
                        <p class="font-body text-body-sm text-on-surface-variant line-clamp-1">
                            {{ $bank->alamat ?? 'Lokasi bank sampah desa' }}
                        </p>
                        <span class="mt-1 inline-flex items-center gap-1 font-title text-label-sm text-primary">
                            <span>Lihat Stok Tersedia</span>
                            <i data-lucide="chevron-right" aria-hidden="true" class="w-3.5 h-3.5"></i>
                        </span>
                    </div>
                </div>
            </button>
        @endforeach
    </div>
</section>
@endif

{{-- DIALOG DETAIL PRODUK & TAMBAH KE KERANJANG --}}
<dialog id="product-detail-dialog" aria-labelledby="product-detail-title"
    class="max-h-[90vh] w-[calc(100%-2rem)] max-w-2xl overflow-y-auto no-scrollbar rounded-2xl border border-outline-variant bg-surface-container p-0 text-on-surface backdrop:bg-primary-deep/40">
    <div class="flex items-center justify-between border-b border-outline-variant px-xl py-lg">
        <h2 class="font-headline text-title-lg text-on-surface">Detail Material</h2>
        <button type="button" onclick="closeProductDetail()" aria-label="Tutup detail produk"
            class="inline-flex h-11 w-11 items-center justify-center rounded-full border border-outline-variant text-on-surface-variant hover:bg-surface">
            <i data-lucide="x" aria-hidden="true" class="h-4 w-4"></i>
        </button>
    </div>
    <div class="grid grid-cols-1 gap-lg p-xl sm:grid-cols-2">
        <img id="product-detail-image" alt="" width="640" height="480"
            class="hidden aspect-[4/3] w-full rounded-xl border border-outline-variant object-cover">
        <div id="product-detail-image-fallback" aria-hidden="true"
            class="flex aspect-[4/3] w-full items-center justify-center rounded-xl border border-outline-variant bg-surface">
            <i data-lucide="recycle" class="h-10 w-10 text-primary"></i>
        </div>
        <div class="flex min-w-0 flex-col gap-sm">
            <h3 id="product-detail-title" class="font-headline text-title-lg text-on-surface"></h3>
            <p id="product-detail-price" class="font-headline text-headline-md text-primary tabular-nums"></p>
            <p id="product-detail-stock" class="font-body text-body-sm text-on-surface-variant tabular-nums"></p>
            <p id="product-detail-bank" class="font-body text-body-sm text-on-surface"></p>
            <p id="product-detail-description" class="font-body text-body-sm text-on-surface-variant"></p>
            <div class="mt-sm">
                <label for="product-detail-quantity" class="mb-xs block font-title text-label-md text-on-surface">
                    Jumlah (<span id="product-detail-unit">kg</span>)
                </label>
                <div class="flex items-center gap-sm">
                    <button id="product-detail-decrease" type="button" onclick="adjustProductQuantity(-1)"
                        aria-label="Kurangi jumlah produk"
                        class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-outline-variant bg-surface text-on-surface hover:bg-surface-container">
                        <i data-lucide="minus" aria-hidden="true" class="h-4 w-4"></i>
                    </button>
                    <input id="product-detail-quantity" type="number" min="0.01" step="0.01" value="1"
                        inputmode="decimal" required
                        aria-describedby="product-detail-quantity-error product-detail-subtotal"
                        class="min-h-[44px] min-w-0 flex-1 rounded-lg border border-outline-variant bg-surface px-md text-center font-mono text-title-md text-on-surface focus:outline-none focus:border-primary">
                    <button id="product-detail-increase" type="button" onclick="adjustProductQuantity(1)"
                        aria-label="Tambah jumlah produk"
                        class="inline-flex h-11 w-11 shrink-0 items-center justify-center rounded-lg border border-outline-variant bg-surface text-on-surface hover:bg-surface-container">
                        <i data-lucide="plus" aria-hidden="true" class="h-4 w-4"></i>
                    </button>
                </div>
                <p id="product-detail-quantity-error" role="alert" class="hidden mt-xs font-body text-body-sm text-error"></p>
                <div class="mt-md rounded-xl bg-surface border border-outline-variant p-md flex items-center justify-between">
                    <span class="font-body text-body-sm text-on-surface-variant">Subtotal</span>
                    <span id="product-detail-subtotal-value" aria-live="polite" class="font-headline text-title-md text-primary tabular-nums">Rp0</span>
                </div>
            </div>
            <div class="mt-auto pt-sm grid grid-cols-2 gap-sm">
                <button type="button" onclick="closeProductDetail()"
                    class="inline-flex min-h-[44px] items-center justify-center rounded-lg border border-outline-variant bg-surface-container px-lg py-sm font-title text-label-md text-on-surface transition-colors duration-150 hover:bg-surface">
                    Batal
                </button>
                <button id="detail-add-to-cart" type="button" onclick="addProductToCart()"
                    class="inline-flex min-h-[44px] items-center justify-center gap-xs rounded-lg border border-primary bg-primary px-md py-sm font-title text-label-sm text-on-primary transition-colors duration-150 hover:bg-primary-hover disabled:cursor-not-allowed disabled:opacity-60">
                    <i data-lucide="shopping-cart" aria-hidden="true" class="h-4 w-4 text-on-primary"></i>
                    <span>Tambah ke Keranjang</span>
                </button>
            </div>
        </div>
    </div>
</dialog>

@endsection

@push('scripts')
<script>
    let activeCategory = 'all';
    let activeSearch = '';
    let productDetailServerError = '';

    function applyFilters() {
        const cards = document.querySelectorAll('.product-card');
        const selectedBank = document.getElementById('filter-bank-home')?.value || '';
        let visible = 0;

        cards.forEach(card => {
            const category = card.dataset.category;
            const name = card.dataset.name || '';
            const bank = card.dataset.bank || '';

            const matchCategory =
                activeCategory === 'all' || category === activeCategory;

            const matchSearch = name.includes(activeSearch);
            const matchBank = !selectedBank || bank === selectedBank;
            const isVisible = matchCategory && matchSearch && matchBank;

            card.classList.toggle('hidden', !isVisible);

            if (isVisible) visible++;
        });

        const empty = document.getElementById('empty-state');

        if (empty) {
            empty.classList.toggle('hidden', visible > 0);
        }
    }

    function filterCategory(category, button) {
        activeCategory = category;

        document.querySelectorAll('.category-pill').forEach(item => {
            item.setAttribute('aria-pressed', 'false');
            item.className =
                'category-pill min-h-[44px] inline-flex items-center justify-center px-lg py-xs rounded-lg bg-surface border border-outline-variant text-on-surface hover:bg-primary-container/50 hover:border-outline font-title text-label-md transition-colors duration-150';
        });

        if (button) {
            button.setAttribute('aria-pressed', 'true');
            button.className =
                'category-pill min-h-[44px] inline-flex items-center justify-center px-lg py-xs rounded-lg bg-primary text-on-primary border border-primary font-title text-label-md transition-colors duration-150';
        }

        applyFilters();
    }

    function selectBankCard(bankId) {
        const bankSelect = document.getElementById('filter-bank-home');
        if (bankSelect) {
            bankSelect.value = bankId;
        }

        applyFilters();
        document.getElementById('rekomendasi')?.scrollIntoView({ behavior: 'smooth' });
    }

    function handleSearch(value) {
        activeSearch = (value || '').trim().toLowerCase();

        const desktop = document.getElementById('search-desktop');
        const mobile = document.getElementById('search-mobile');

        if (desktop && desktop.value !== value) desktop.value = value;
        if (mobile && mobile.value !== value) mobile.value = value;

        applyFilters();
    }

    function openProductDetail(button) {
        const dialog = document.getElementById('product-detail-dialog');
        const image = document.getElementById('product-detail-image');
        const imageFallback = document.getElementById('product-detail-image-fallback');
        const addButton = document.getElementById('detail-add-to-cart');
        const quantityInput = document.getElementById('product-detail-quantity');
        const stock = Number(button.dataset.stock);
        const price = Number(button.dataset.price);
        productDetailServerError = '';

        if (button.dataset.image) {
            image.src = button.dataset.image;
            image.alt = button.dataset.name;
            image.classList.remove('hidden');
            imageFallback.classList.add('hidden');
            image.onerror = () => {
                image.classList.add('hidden');
                imageFallback.classList.remove('hidden');
            };
        } else {
            image.removeAttribute('src');
            image.alt = '';
            image.classList.add('hidden');
            imageFallback.classList.remove('hidden');
        }

        document.getElementById('product-detail-title').textContent = button.dataset.name;
        document.getElementById('product-detail-price').textContent =
            `${formatRupiah(price)} / ${button.dataset.unit}`;
        document.getElementById('product-detail-stock').textContent =
            `Stok tersedia: ${formatQuantity(stock)} ${button.dataset.unit}`;
        document.getElementById('product-detail-bank').textContent =
            `Asal Bank Sampah: ${button.dataset.bank}`;
        document.getElementById('product-detail-description').textContent =
            button.dataset.description || 'Deskripsi belum tersedia.';
        document.getElementById('product-detail-unit').textContent = button.dataset.unit;

        quantityInput.min = '0.01';
        quantityInput.step = '0.01';
        quantityInput.max = Math.max(0, stock).toFixed(2);
        quantityInput.dataset.price = price;
        quantityInput.value = stock >= 1 ? '1.00' : stock.toFixed(2);
        addButton.dataset.stockId = button.dataset.stockId;
        addButton.dataset.name = button.dataset.name;
        addButton.disabled = stock < 0.01 || price <= 0;
        document.getElementById('product-detail-quantity-error').textContent =
            addButton.disabled ? 'Stok atau harga produk belum tersedia.' : '';
        document.getElementById('product-detail-quantity-error').classList.toggle('hidden', !addButton.disabled);
        updateProductSubtotal();
        dialog.showModal();
    }

    function closeProductDetail() {
        const dialog = document.getElementById('product-detail-dialog');

        if (dialog.open) {
            dialog.close();
        }
    }

    function updateProductSubtotal() {
        const quantityInput = document.getElementById('product-detail-quantity');
        const quantity = Number(quantityInput.value);
        const maximum = Number(quantityInput.max);
        const price = Number(quantityInput.dataset.price);
        const isValid = Number.isFinite(quantity) && quantity >= 0.01 && quantity <= maximum;
        const error = document.getElementById('product-detail-quantity-error');
        const addButton = document.getElementById('detail-add-to-cart');

        if (!isValid && maximum >= 0.01) {
            error.textContent = quantity > maximum
                ? `Jumlah melebihi stok tersedia (${formatQuantity(maximum)} ${document.getElementById('product-detail-unit').textContent}).`
                : 'Masukkan jumlah minimal 0,01.';
        } else if (maximum < 0.01) {
            error.textContent = 'Stok produk belum mencukupi jumlah minimum 0,01.';
        } else if (price <= 0) {
            error.textContent = 'Harga produk belum tersedia.';
        } else {
            error.textContent = '';
        }

        if (productDetailServerError) {
            error.textContent = productDetailServerError;
        }

        const hasError = error.textContent !== '';
        error.classList.toggle('hidden', !hasError);
        document.getElementById('product-detail-subtotal-value').textContent =
            formatRupiah(isValid && price > 0 ? Math.round(quantity * price) : 0);
        document.getElementById('product-detail-decrease').disabled =
            maximum < 0.01 || (Number.isFinite(quantity) && quantity <= 0.01);
        document.getElementById('product-detail-increase').disabled =
            maximum < 0.01 || (Number.isFinite(quantity) && quantity >= maximum);
        addButton.disabled = hasError;

        return !hasError;
    }

    function adjustProductQuantity(direction) {
        const quantityInput = document.getElementById('product-detail-quantity');
        const current = Number(quantityInput.value) || 0;
        const maximum = Number(quantityInput.max);

        quantityInput.value = Math.min(maximum, Math.max(0.01, current + direction)).toFixed(2);
        updateProductSubtotal();
    }

    async function addProductToCart() {
        const addButton = document.getElementById('detail-add-to-cart');
        const quantityInput = document.getElementById('product-detail-quantity');

        if (!updateProductSubtotal()) {
            return;
        }

        addButton.disabled = true;

        try {
            await addCartItem(addButton.dataset.stockId, quantityInput.value);
            closeProductDetail();
            showToast('Produk ditambahkan ke keranjang.');
        } catch (error) {
            const message = error.message || 'Produk tidak dapat ditambahkan ke keranjang.';
            productDetailServerError = message;
            updateProductSubtotal();
            showToast(message);
        } finally {
            updateProductSubtotal();
        }
    }

    document.getElementById('product-detail-quantity')?.addEventListener('input', () => {
        productDetailServerError = '';
        updateProductSubtotal();
    });
    document.getElementById('product-detail-dialog')?.addEventListener('click', event => {
        if (event.target === event.currentTarget) {
            closeProductDetail();
        }
    });
</script>
@endpush
