@extends('layouts.pengelola')

@section('title', 'Setoran Sampah - DESA-SIRKULAR')
@section('page-title', 'Transaksi Setoran Sampah')
@section('page-description', 'Catat penimbangan setoran langsung maupun hasil penjemputan, serta perbarui saldo nasabah dan stok.')

@section('content')
    @if (session('success'))
        <div role="alert" class="mb-lg p-md rounded-md border border-success/30 bg-success-container text-on-success-container text-body-sm flex items-center gap-sm">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-success shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    @if ($errors->any())
        <div role="alert" class="mb-lg p-md rounded-md border border-error/30 bg-error-container text-on-error-container text-body-sm">
            <ul class="list-disc list-inside space-y-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <!-- KPI Cards -->
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-lg items-stretch">
        <article class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between">
                <div>
                    <span class="font-label text-label-md text-on-surface-variant">Total Setoran</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">{{ $totalTransaksi }}</h2>
                </div>
                <div class="w-10 h-10 rounded bg-primary-container text-primary flex items-center justify-center">
                    <i data-lucide="receipt" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Transaksi setoran terverifikasi</p>
        </article>

        <article class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between">
                <div>
                    <span class="font-label text-label-md text-on-surface-variant">Total Berat Masuk</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">
                        {{ rtrim(rtrim(number_format($totalBerat, 2, ',', '.'), '0'), ',') }} <span class="text-title-md font-normal text-on-surface-variant">kg</span>
                    </h2>
                </div>
                <div class="w-10 h-10 rounded bg-accent-container text-on-accent-container flex items-center justify-center">
                    <i data-lucide="scale" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Otomatis menambah stok bank sampah</p>
        </article>

        <article class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between">
                <div>
                    <span class="font-label text-label-md text-on-surface-variant">Total Nilai Setoran</span>
                    <h2 class="font-headline text-headline-lg text-primary tabular-nums mt-xs">
                        Rp {{ number_format($totalNilai, 0, ',', '.') }}
                    </h2>
                </div>
                <div class="w-10 h-10 rounded bg-success-container text-success flex items-center justify-center">
                    <i data-lucide="wallet" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-success">Dikreditkan ke saldo nasabah</p>
        </article>

        <article class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between">
                <div>
                    <span class="font-label text-label-md text-on-surface-variant">Penjemputan Siap Timbang</span>
                    <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">{{ $penjemputanSiapSetor->count() }}</h2>
                </div>
                <div class="w-10 h-10 rounded bg-warning-container text-on-warning-container flex items-center justify-center">
                    <i data-lucide="truck" class="w-5 h-5"></i>
                </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Dari {{ $setoranPenjemputan }} setoran via jemput</p>
        </article>
    </section>

    <!-- Tabel Riwayat Setoran -->
    <section class="bg-surface-container border border-outline-variant rounded-md shadow-sm overflow-hidden mt-lg">
        <div class="p-xl border-b border-outline-variant flex flex-wrap items-center justify-between gap-md">
            <div class="flex flex-wrap items-center gap-md flex-1">
                <div class="relative min-w-[240px] flex-1 max-w-sm">
                    <i data-lucide="search" class="w-4 h-4 text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2"></i>
                    <input type="search" id="search-setoran" oninput="filterSetoran()"
                        placeholder="Cari kode setoran atau nama nasabah..."
                        class="w-full pl-9 pr-md py-sm rounded border border-outline-variant bg-surface text-body-md text-on-surface focus:border-primary focus:ring-primary">
                </div>

                <div class="relative">
                    <select id="filter-jenis-setoran" onchange="filterSetoran()"
                        class="appearance-none rounded border border-outline-variant bg-surface text-body-md text-on-surface py-sm pl-md pr-10 focus:border-primary focus:ring-primary cursor-pointer">
                        <option value="">Semua Sumber Setoran</option>
                        <option value="langsung">Setoran Langsung</option>
                        <option value="penjemputan">Dari Penjemputan</option>
                    </select>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
            </div>

            <button type="button" onclick="openCreateSetoranModal()"
                class="inline-flex items-center gap-sm px-lg py-sm rounded bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg">
                <i data-lucide="plus" class="w-4 h-4"></i>
                <span>Catat Setoran Baru</span>
            </button>
        </div>

        <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse" id="setoran-table">
                <thead class="bg-surface border-b border-outline-variant">
                    <tr>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Kode Setoran</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Tanggal</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Nasabah</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Sumber</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Rincian Sampah</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant text-right">Total Berat</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant text-right">Total Nilai</th>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant text-right">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-outline-variant">
                    @forelse ($setorans as $str)
                        @php
                            $sumberKey = $str->penjemputan_id ? 'penjemputan' : 'langsung';
                            $detailItems = $str->detailSetoran->map(fn($d) => [
                                'kategori' => $d->kategoriSampah->nama_kategori ?? '-',
                                'satuan'   => $d->kategoriSampah->satuan ?? 'kg',
                                'berat'    => rtrim(rtrim(number_format($d->berat, 2, '.', ''), '0'), '.'),
                                'harga'    => number_format($d->harga_per_kg, 0, ',', '.'),
                                'subtotal' => number_format($d->subtotal, 0, ',', '.'),
                            ])->values();
                        @endphp
                        <tr class="hover:bg-surface-container-low" data-sumber="{{ $sumberKey }}">
                            <td class="px-lg py-md font-mono text-mono-sm font-semibold text-primary whitespace-nowrap">
                                {{ $str->kode_setoran }}
                            </td>
                            <td class="px-lg py-md whitespace-nowrap tabular-nums text-body-sm">
                                <div class="flex flex-col">
                                    <span class="font-medium text-on-surface">{{ $str->tanggal_setoran->translatedFormat('d M Y') }}</span>
                                    <span class="font-mono text-mono-sm text-on-surface-variant">{{ $str->tanggal_setoran->format('H:i') }} WIB</span>
                                </div>
                            </td>
                            <td class="px-lg py-md">
                                <div class="flex flex-col">
                                    <span class="font-semibold text-on-surface">{{ $str->masyarakat->name ?? '-' }}</span>
                                    <span class="text-body-sm text-on-surface-variant">Pengelola: {{ $str->pengelola->name ?? '-' }}</span>
                                </div>
                            </td>
                            <td class="px-lg py-md whitespace-nowrap">
                                @if ($str->penjemputan_id)
                                    <span class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-accent-container text-on-accent-container font-label text-label-sm">
                                        <i data-lucide="truck" class="w-3 h-3"></i>
                                        <span>{{ $str->permintaanPenjemputan->kode_penjemputan ?? 'Penjemputan' }}</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-primary-container text-primary font-label text-label-sm">
                                        <i data-lucide="store" class="w-3 h-3"></i>
                                        <span>Setoran Langsung</span>
                                    </span>
                                @endif
                            </td>
                            <td class="px-lg py-md">
                                <div class="flex flex-wrap gap-xs max-w-[250px]">
                                    @foreach ($str->detailSetoran as $det)
                                        <span class="inline-flex items-center gap-xs px-sm py-xs rounded bg-surface border border-outline-variant text-body-sm tabular-nums">
                                            <span>{{ $det->kategoriSampah->nama_kategori ?? '-' }}</span>
                                            <strong class="font-mono text-mono-sm text-primary">
                                                {{ rtrim(rtrim(number_format($det->berat, 2, '.', ''), '0'), '.') }} {{ $det->kategoriSampah->satuan ?? 'kg' }}
                                            </strong>
                                        </span>
                                    @endforeach
                                </div>
                            </td>
                            <td class="px-lg py-md text-right font-mono text-mono-sm font-semibold tabular-nums whitespace-nowrap">
                                {{ rtrim(rtrim(number_format($str->total_berat, 2, ',', '.'), '0'), ',') }} kg
                            </td>
                            <td class="px-lg py-md text-right font-mono text-mono-sm font-semibold text-success tabular-nums whitespace-nowrap">
                                Rp {{ number_format($str->total_nilai, 0, ',', '.') }}
                            </td>
                            <td class="px-lg py-md text-right whitespace-nowrap">
                                <button type="button"
                                    onclick="openDetailSetoranModal(this)"
                                    data-kode="{{ $str->kode_setoran }}"
                                    data-tanggal="{{ $str->tanggal_setoran->translatedFormat('l, d M Y • H:i') }} WIB"
                                    data-nasabah="{{ $str->masyarakat->name ?? '-' }}"
                                    data-pengelola="{{ $str->pengelola->name ?? '-' }}"
                                    data-bank="{{ $str->bankSampah->nama_bank ?? '-' }}"
                                    data-sumber="{{ $str->penjemputan_id ? 'Penjemputan (' . ($str->permintaanPenjemputan->kode_penjemputan ?? '-') . ')' : 'Setoran Langsung di Bank Sampah' }}"
                                    data-berat="{{ rtrim(rtrim(number_format($str->total_berat, 2, ',', '.'), '0'), ',') }} kg"
                                    data-nilai="Rp {{ number_format($str->total_nilai, 0, ',', '.') }}"
                                    data-catatan="{{ $str->catatan ?: '-' }}"
                                    data-items='@json($detailItems)'
                                    class="inline-flex items-center gap-xs px-sm py-xs rounded border border-outline-variant bg-surface hover:bg-surface-container-low text-on-surface font-label text-label-sm">
                                    <i data-lucide="eye" class="w-3.5 h-3.5 text-primary"></i>
                                    <span>Rincian</span>
                                </button>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="8" class="px-lg py-2xl text-center text-on-surface-variant font-body text-body-md">
                                Belum ada transaksi setoran sampah yang tercatat.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <div class="px-xl py-md border-t border-outline-variant flex items-center justify-between">
            <span class="font-body text-body-sm text-on-surface-variant">Menampilkan {{ $totalTransaksi }} transaksi setoran</span>
        </div>
    </section>

    <!-- Modal Catat Setoran Baru (2 Kolom Kompak Tanpa Scroll) -->
    <dialog id="modal-create-setoran" aria-labelledby="modal-create-setoran-title"
        class="rounded-md border border-outline-variant bg-surface-container text-on-surface p-0 w-[96vw] max-w-5xl overflow-hidden shadow-lg backdrop:bg-primary-deep/40">
        <header class="flex items-center justify-between px-lg py-md border-b border-outline-variant">
            <div>
                <h2 id="modal-create-setoran-title" class="font-headline text-title-lg text-on-surface">Catat Setoran Sampah Baru</h2>
                <p class="font-body text-body-sm text-on-surface-variant">Saldo nasabah dan stok bank sampah akan otomatis bertambah setelah disimpan.</p>
            </div>
            <button type="button" onclick="document.getElementById('modal-create-setoran').close()" aria-label="Tutup"
                class="w-8 h-8 rounded inline-flex items-center justify-center text-on-surface-variant hover:bg-surface">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </header>

        <form action="{{ route('pengelola.setoran.store') }}" method="POST">
            @csrf

            <div class="p-lg grid grid-cols-1 lg:grid-cols-12 gap-lg items-start">
                <!-- Kolom Kiri (4 Kolom): Info Transaksi -->
                <div class="lg:col-span-4 flex flex-col gap-md p-md rounded bg-surface border border-outline-variant">
                    <div class="flex flex-col gap-xs">
                        <label class="font-label text-label-md text-on-surface">Sumber Setoran</label>
                        <div class="grid grid-cols-2 gap-xs">
                            <label class="cursor-pointer">
                                <input type="radio" name="jenis_transaksi" value="langsung" checked onchange="toggleSumberSetoran('langsung')" class="sr-only peer">
                                <div class="text-center py-sm px-sm rounded border border-outline-variant bg-surface-container peer-checked:bg-primary peer-checked:text-on-primary peer-checked:border-primary font-label text-label-sm">
                                    Langsung
                                </div>
                            </label>
                            <label class="cursor-pointer">
                                <input type="radio" name="jenis_transaksi" value="penjemputan" onchange="toggleSumberSetoran('penjemputan')" class="sr-only peer">
                                <div class="text-center py-sm px-sm rounded border border-outline-variant bg-surface-container peer-checked:bg-primary peer-checked:text-on-primary peer-checked:border-primary font-label text-label-sm">
                                    Penjemputan ({{ $penjemputanSiapSetor->count() }})
                                </div>
                            </label>
                        </div>
                    </div>

                    {{-- Pilihan Kode Penjemputan (muncul jika sumber = penjemputan) --}}
                    <div id="wrap-select-penjemputan" class="hidden flex-col gap-xs">
                        <label for="select-penjemputan" class="font-label text-label-md text-on-surface">Pilih Kode Penjemputan</label>
                        <select id="select-penjemputan" name="penjemputan_id" onchange="applyPenjemputanData(this)"
                            class="rounded border border-outline-variant bg-surface-container px-md py-sm text-body-sm text-on-surface">
                            <option value="">-- Pilih Penjemputan Selesai --</option>
                            @foreach ($penjemputanSiapSetor as $p)
                                <option value="{{ $p['id'] }}">{{ $p['kode'] }} — {{ $p['masyarakat'] }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-col gap-xs">
                        <label for="select-masyarakat" class="font-label text-label-md text-on-surface">Nasabah / Masyarakat</label>
                        <select id="select-masyarakat" name="masyarakat_id" required
                            class="rounded border border-outline-variant bg-surface-container px-md py-sm text-body-sm text-on-surface">
                            <option value="">Pilih nasabah penyetor</option>
                            @foreach ($masyarakats as $m)
                                <option value="{{ $m->id }}">{{ $m->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="flex flex-col gap-xs">
                        <label for="input-tanggal-setoran" class="font-label text-label-md text-on-surface">Tanggal &amp; Waktu Setor</label>
                        <input id="input-tanggal-setoran" type="datetime-local" name="tanggal_setoran"
                            value="{{ now()->format('Y-m-d\TH:i') }}" required
                            class="rounded border border-outline-variant bg-surface-container px-md py-sm text-body-sm text-on-surface">
                    </div>

                    <div class="flex flex-col gap-xs">
                        <label for="input-catatan-setoran" class="font-label text-label-md text-on-surface">Catatan (Opsional)</label>
                        <textarea id="input-catatan-setoran" name="catatan" rows="2" placeholder="Keterangan kondisi sampah..."
                            class="rounded border border-outline-variant bg-surface-container px-md py-sm text-body-sm text-on-surface"></textarea>
                    </div>
                </div>

                <!-- Kolom Kanan (8 Kolom): Rincian Penimbangan Sampah -->
                <div class="lg:col-span-8 flex flex-col gap-md">
                    <div class="flex items-center justify-between">
                        <div class="flex items-center gap-xs">
                            <span class="font-label text-label-md text-on-surface">Rincian Penimbangan Sampah Aktual</span>
                            <span class="inline-flex items-center gap-xs px-sm py-0.5 rounded-full bg-surface border border-outline-variant font-label text-label-sm text-on-surface-variant">
                                <i data-lucide="lock" class="w-3 h-3"></i>
                                <span>Harga Tetap Admin</span>
                            </span>
                        </div>
                        <button type="button" onclick="addSetoranRow()"
                            class="inline-flex items-center gap-xs px-sm py-xs rounded border border-primary/30 bg-primary-container/60 text-primary hover:bg-primary-container font-label text-label-sm">
                            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                            <span>Tambah Baris</span>
                        </button>
                    </div>

                    <div class="rounded border border-outline-variant overflow-hidden">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-surface border-b border-outline-variant">
                                <tr>
                                    <th class="px-sm py-sm font-label text-label-sm text-on-surface-variant">Jenis Sampah</th>
                                    <th class="px-sm py-sm font-label text-label-sm text-on-surface-variant w-28">Berat (kg)</th>
                                    <th class="px-sm py-sm font-label text-label-sm text-on-surface-variant w-36">Harga/kg (Rp)</th>
                                    <th class="px-sm py-sm font-label text-label-sm text-on-surface-variant text-right w-32">Subtotal</th>
                                    <th class="px-sm py-sm w-10"></th>
                                </tr>
                            </thead>
                            <tbody id="setoran-items-tbody" class="divide-y divide-outline-variant bg-surface-container"></tbody>
                        </table>
                    </div>

                    {{-- Ringkasan Total Otomatis --}}
                    <div class="grid grid-cols-2 gap-md p-md rounded bg-primary-container/50 border border-primary/20">
                        <div>
                            <span class="font-label text-label-sm text-on-surface-variant block">Total Berat Aktual</span>
                            <span id="summary-total-berat" class="font-headline text-title-lg text-on-surface tabular-nums">0,00 kg</span>
                        </div>
                        <div class="text-right">
                            <span class="font-label text-label-sm text-on-surface-variant block">Total Saldo Diterima Nasabah</span>
                            <span id="summary-total-nilai" class="font-headline text-title-lg text-primary tabular-nums">Rp 0</span>
                        </div>
                    </div>
                </div>
            </div>

            <footer class="flex items-center justify-end gap-sm px-lg py-md border-t border-outline-variant bg-surface">
                <button type="button" onclick="document.getElementById('modal-create-setoran').close()"
                    class="px-lg py-sm rounded border border-outline-variant bg-surface-container text-on-surface font-label text-label-lg">
                    Batal
                </button>
                <button type="submit"
                    class="inline-flex items-center gap-xs px-lg py-sm rounded bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg">
                    <i data-lucide="check" class="w-4 h-4"></i>
                    <span>Simpan Setoran &amp; Tambah Saldo</span>
                </button>
            </footer>
        </form>
    </dialog>

    <!-- Modal Rincian Setoran -->
    <dialog id="modal-detail-setoran" aria-labelledby="modal-detail-setoran-title"
        class="rounded-md border border-outline-variant bg-surface-container text-on-surface p-0 w-[95vw] max-w-2xl overflow-hidden shadow-lg backdrop:bg-primary-deep/40">
        <header class="flex items-center justify-between px-lg py-md border-b border-outline-variant">
            <div class="flex items-center gap-sm">
                <span id="str-det-kode" class="px-sm py-xs rounded bg-primary-container font-mono text-mono-sm font-semibold text-primary">-</span>
                <h2 id="modal-detail-setoran-title" class="font-headline text-title-lg text-on-surface">Rincian Transaksi Setoran</h2>
            </div>
            <button type="button" onclick="document.getElementById('modal-detail-setoran').close()" aria-label="Tutup"
                class="w-8 h-8 rounded inline-flex items-center justify-center text-on-surface-variant hover:bg-surface">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </header>

        <div class="p-lg flex flex-col gap-md">
            <div class="grid grid-cols-2 sm:grid-cols-3 gap-md p-md rounded bg-surface border border-outline-variant">
                <div>
                    <span class="font-label text-label-sm text-on-surface-variant block">Nasabah</span>
                    <span id="str-det-nasabah" class="font-body text-title-sm text-on-surface">-</span>
                </div>
                <div>
                    <span class="font-label text-label-sm text-on-surface-variant block">Sumber Setoran</span>
                    <span id="str-det-sumber" class="font-body text-body-sm text-on-surface">-</span>
                </div>
                <div>
                    <span class="font-label text-label-sm text-on-surface-variant block">Waktu Setor</span>
                    <span id="str-det-tanggal" class="font-body text-body-sm text-on-surface tabular-nums">-</span>
                </div>
                <div>
                    <span class="font-label text-label-sm text-on-surface-variant block">Bank Sampah</span>
                    <span id="str-det-bank" class="font-body text-body-sm text-on-surface">-</span>
                </div>
                <div>
                    <span class="font-label text-label-sm text-on-surface-variant block">Pengelola</span>
                    <span id="str-det-pengelola" class="font-body text-body-sm text-on-surface">-</span>
                </div>
                <div>
                    <span class="font-label text-label-sm text-on-surface-variant block">Catatan</span>
                    <span id="str-det-catatan" class="font-body text-body-sm text-on-surface">-</span>
                </div>
            </div>

            <div class="rounded border border-outline-variant overflow-hidden">
                <table class="w-full text-left border-collapse">
                    <thead class="bg-surface border-b border-outline-variant">
                        <tr>
                            <th class="px-md py-sm font-label text-label-sm text-on-surface-variant">Jenis Sampah</th>
                            <th class="px-md py-sm font-label text-label-sm text-on-surface-variant text-right">Berat</th>
                            <th class="px-md py-sm font-label text-label-sm text-on-surface-variant text-right">Harga/kg</th>
                            <th class="px-md py-sm font-label text-label-sm text-on-surface-variant text-right">Subtotal</th>
                        </tr>
                    </thead>
                    <tbody id="str-det-tbody" class="divide-y divide-outline-variant bg-surface-container"></tbody>
                    <tfoot class="bg-surface border-t border-outline-variant">
                        <tr>
                            <td class="px-md py-sm font-label text-label-md text-on-surface">Total</td>
                            <td id="str-det-berat" class="px-md py-sm text-right font-mono text-mono-sm font-semibold tabular-nums">-</td>
                            <td></td>
                            <td id="str-det-nilai" class="px-md py-sm text-right font-mono text-mono-sm font-semibold text-success tabular-nums">-</td>
                        </tr>
                    </tfoot>
                </table>
            </div>
        </div>

        <footer class="flex items-center justify-end px-lg py-md border-t border-outline-variant bg-surface">
            <button type="button" onclick="document.getElementById('modal-detail-setoran').close()"
                class="px-lg py-sm rounded bg-primary text-on-primary font-label text-label-lg">
                Tutup
            </button>
        </footer>
    </dialog>

    <script>
        const kategoriData = @json($kategoris);
        const penjemputanData = @json($penjemputanSiapSetor);
        let rowCounter = 0;

        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });

        function formatRupiah(angka) {
            return 'Rp ' + Math.round(angka).toLocaleString('id-ID');
        }

        function openCreateSetoranModal() {
            const tbody = document.getElementById('setoran-items-tbody');
            tbody.innerHTML = '';
            rowCounter = 0;

            document.querySelector('input[name="jenis_transaksi"][value="langsung"]').checked = true;
            toggleSumberSetoran('langsung');
            addSetoranRow();

            document.getElementById('modal-create-setoran').showModal();
        }

        function toggleSumberSetoran(jenis) {
            const wrapPenjemputan = document.getElementById('wrap-select-penjemputan');
            const selectPenjemputan = document.getElementById('select-penjemputan');

            if (jenis === 'penjemputan') {
                wrapPenjemputan.classList.remove('hidden');
                wrapPenjemputan.classList.add('flex');
                selectPenjemputan.required = true;
            } else {
                wrapPenjemputan.classList.add('hidden');
                wrapPenjemputan.classList.remove('flex');
                selectPenjemputan.required = false;
                selectPenjemputan.value = '';
            }
        }

        function applyPenjemputanData(selectEl) {
            const selectedId = parseInt(selectEl.value);
            const found = penjemputanData.find(p => p.id === selectedId);
            if (!found) return;

            document.getElementById('select-masyarakat').value = found.masyarakat_id;

            const tbody = document.getElementById('setoran-items-tbody');
            tbody.innerHTML = '';
            rowCounter = 0;

            if (found.items && found.items.length > 0) {
                found.items.forEach(item => {
                    addSetoranRow(item.kategori_sampah_id, item.estimasi_berat);
                });
            } else {
                addSetoranRow();
            }
        }

        function addSetoranRow(selectedKategoriId = '', defaultBerat = '') {
            const tbody = document.getElementById('setoran-items-tbody');
            const idx = rowCounter++;

            const optionsHtml = kategoriData.map(k => {
                const selected = (parseInt(selectedKategoriId) === k.id) ? 'selected' : '';
                return `<option value="${k.id}" data-harga="${k.harga_per_kg}" ${selected}>${k.nama} (${k.satuan})</option>`;
            }).join('');

            let initialHarga = 0;
            if (selectedKategoriId) {
                const kat = kategoriData.find(k => k.id === parseInt(selectedKategoriId));
                if (kat) initialHarga = kat.harga_per_kg;
            }

            const tr = document.createElement('tr');
            tr.innerHTML = `
                <td class="px-sm py-xs">
                    <select name="items[${idx}][kategori_sampah_id]" required onchange="onKategoriChange(this)"
                        class="w-full rounded border border-outline-variant bg-surface px-sm py-xs text-body-sm text-on-surface">
                        <option value="" data-harga="0">Pilih jenis sampah</option>
                        ${optionsHtml}
                    </select>
                </td>
                <td class="px-sm py-xs">
                    <input type="number" step="0.01" min="0.01" name="items[${idx}][berat]" required
                        value="${defaultBerat}" placeholder="0.00" oninput="recalculateSetoran()"
                        class="item-berat w-full rounded border border-outline-variant bg-surface px-sm py-xs text-body-sm font-mono tabular-nums text-on-surface">
                </td>
                <td class="px-sm py-xs">
                    <div class="relative">
                        <input type="number" step="1" min="0" name="items[${idx}][harga_per_kg]" readonly tabindex="-1"
                            value="${initialHarga}" title="Harga ditetapkan oleh Admin"
                            class="item-harga w-full rounded border border-outline-variant bg-surface-container-low px-sm py-xs pr-7 text-body-sm font-mono tabular-nums text-on-surface-variant cursor-not-allowed select-none">
                        <i data-lucide="lock" class="w-3.5 h-3.5 text-on-surface-variant/70 absolute right-2 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                </td>
                <td class="px-sm py-xs text-right font-mono text-mono-sm font-semibold text-on-surface tabular-nums item-subtotal">
                    Rp 0
                </td>
                <td class="px-sm py-xs text-center">
                    <button type="button" onclick="removeSetoranRow(this)" aria-label="Hapus baris"
                        class="p-xs rounded text-on-surface-variant hover:text-error hover:bg-error-container/50">
                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                    </button>
                </td>
            `;

            tbody.appendChild(tr);
            if (window.lucide) lucide.createIcons();
            recalculateSetoran();
        }

        function onKategoriChange(selectEl) {
            const opt = selectEl.options[selectEl.selectedIndex];
            const harga = opt ? (opt.dataset.harga || 0) : 0;
            const tr = selectEl.closest('tr');
            tr.querySelector('.item-harga').value = harga;
            recalculateSetoran();
        }

        function removeSetoranRow(btn) {
            const tbody = document.getElementById('setoran-items-tbody');
            if (tbody.children.length <= 1) return;
            btn.closest('tr').remove();
            recalculateSetoran();
        }

        function recalculateSetoran() {
            let totalBerat = 0;
            let totalNilai = 0;

            document.querySelectorAll('#setoran-items-tbody tr').forEach(tr => {
                const berat = parseFloat(tr.querySelector('.item-berat').value) || 0;
                const harga = parseFloat(tr.querySelector('.item-harga').value) || 0;
                const sub   = berat * harga;

                totalBerat += berat;
                totalNilai += sub;

                tr.querySelector('.item-subtotal').textContent = formatRupiah(sub);
            });

            document.getElementById('summary-total-berat').textContent = totalBerat.toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 }) + ' kg';
            document.getElementById('summary-total-nilai').textContent = formatRupiah(totalNilai);
        }

        function openDetailSetoranModal(btn) {
            const d = btn.dataset;
            document.getElementById('str-det-kode').textContent      = d.kode;
            document.getElementById('str-det-nasabah').textContent   = d.nasabah;
            document.getElementById('str-det-sumber').textContent    = d.sumber;
            document.getElementById('str-det-tanggal').textContent   = d.tanggal;
            document.getElementById('str-det-bank').textContent      = d.bank;
            document.getElementById('str-det-pengelola').textContent = d.pengelola;
            document.getElementById('str-det-catatan').textContent   = d.catatan;
            document.getElementById('str-det-berat').textContent     = d.berat;
            document.getElementById('str-det-nilai').textContent     = d.nilai;

            const items = JSON.parse(d.items || '[]');
            document.getElementById('str-det-tbody').innerHTML = items.map(item => `
                <tr>
                    <td class="px-md py-sm text-body-sm font-medium text-on-surface">${item.kategori}</td>
                    <td class="px-md py-sm text-right font-mono text-mono-sm tabular-nums">${item.berat} ${item.satuan}</td>
                    <td class="px-md py-sm text-right font-mono text-mono-sm tabular-nums">Rp ${item.harga}</td>
                    <td class="px-md py-sm text-right font-mono text-mono-sm font-semibold tabular-nums">Rp ${item.subtotal}</td>
                </tr>
            `).join('');

            document.getElementById('modal-detail-setoran').showModal();
        }

        function filterSetoran() {
            const q      = document.getElementById('search-setoran').value.toLowerCase();
            const sumber = document.getElementById('filter-jenis-setoran').value;

            document.querySelectorAll('#setoran-table tbody tr[data-sumber]').forEach(row => {
                const matchQ = !q || row.innerText.toLowerCase().includes(q);
                const matchS = !sumber || row.dataset.sumber === sumber;
                row.style.display = (matchQ && matchS) ? '' : 'none';
            });
        }
    </script>
@endsection