@extends('layouts.petugas')

@section('title', 'Detail Tugas Pengiriman - DESA-SIRKULAR')
@section('page-title', 'Detail Tugas Pengiriman')
@section('page-description', 'Informasi lengkap pesanan mitra daur ulang, pembaruan status, dan unggah foto bukti pengiriman.')

@section('content')
    @php
        $status = $pembelian->status_pengiriman ?? 'menunggu';
        $namaBank = $pembelian->bankSampah->nama_bank_sampah ?? $pembelian->bankSampah->nama_bank ?? '-';
        $totalBerat = $pembelian->total_berat ?? $pembelian->detailPembelian?->sum('jumlah') ?? 0;
    @endphp

    {{-- NAVIGASI KEMBALI --}}
    <div>
        <a href="{{ route('petugas.pengiriman') }}"
            class="min-h-[44px] inline-flex items-center gap-xs px-md py-sm rounded-lg border border-outline-variant bg-surface-container hover:border-primary hover:bg-primary-container/40 font-title text-label-md text-on-surface transition-colors">
            <i data-lucide="arrow-left" aria-hidden="true" class="w-4 h-4 text-primary"></i>
            <span>Kembali ke Tugas Pengiriman</span>
        </a>
    </div>

    {{-- ALERT ERROR --}}
    @if ($errors->any())
        <div role="alert" class="rounded-2xl border border-error/40 bg-error-container p-lg text-body-sm text-on-error-container">
            <ul class="list-disc pl-lg space-y-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-lg items-start">
        {{-- KOLOM KIRI (5 KOLOM): INFORMASI PESANAN --}}
        <section aria-labelledby="heading-info-pesanan"
            class="lg:col-span-5 rounded-2xl bg-surface-container border border-outline-variant overflow-hidden">
            <header class="px-xl sm:px-2xl py-lg border-b border-outline-variant flex items-center justify-between gap-md">
                <div class="min-w-0">
                    <span class="font-mono text-mono-sm font-semibold text-primary block truncate">
                        {{ $pembelian->kode_pembelian }}
                    </span>
                    <h2 id="heading-info-pesanan" class="font-headline text-title-lg text-on-surface mt-xs">
                        Informasi Pesanan
                    </h2>
                </div>
                <div class="w-11 h-11 rounded-xl bg-primary-container border border-outline-variant text-primary flex items-center justify-center shrink-0">
                    <i data-lucide="package" aria-hidden="true" class="w-5 h-5"></i>
                </div>
            </header>

            <div class="p-xl sm:p-2xl flex flex-col gap-md">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-md p-md rounded-xl bg-surface border border-outline-variant text-body-sm">
                    <div>
                        <span class="font-title text-label-sm text-on-surface-variant block">Nama Mitra</span>
                        <strong class="font-title text-on-surface">{{ $pembelian->mitra->name ?? '-' }}</strong>
                    </div>
                    <div>
                        <span class="font-title text-label-sm text-on-surface-variant block">Telepon Mitra</span>
                        <span class="font-mono text-mono-sm text-on-surface tabular-nums">{{ $pembelian->mitra->phone ?? '-' }}</span>
                    </div>
                    <div>
                        <span class="font-title text-label-sm text-on-surface-variant block">Unit Bank Sampah</span>
                        <strong class="font-title text-on-surface">{{ $namaBank }}</strong>
                    </div>
                    <div>
                        <span class="font-title text-label-sm text-on-surface-variant block">Jadwal Pengiriman</span>
                        <span class="font-medium text-on-surface tabular-nums">
                            {{ $pembelian->jadwal_pengiriman
                                ? \Carbon\Carbon::parse($pembelian->jadwal_pengiriman)->translatedFormat('d M Y, H:i') . ' WIB'
                                : '-' }}
                        </span>
                    </div>
                </div>

                <x-route-map
                    id="delivery-route-map"
                    title="Rute Bank Sampah ke Mitra"
                    description="Lihat jarak dari lokasi asal barang ke alamat usaha mitra."
                    origin-label="Bank Sampah"
                    destination-label="Lokasi Mitra"
                    :origin-latitude="$pembelian->bankSampah?->latitude"
                    :origin-longitude="$pembelian->bankSampah?->longitude"
                    :destination-latitude="$pembelian->mitra?->Mitra?->latitude"
                    :destination-longitude="$pembelian->mitra?->Mitra?->longitude"
                />

                <div class="grid grid-cols-2 gap-md p-lg rounded-xl bg-primary-container border border-outline-variant">
                    <div>
                        <span class="font-title text-label-sm text-on-surface-variant block">Total Berat</span>
                        <span class="font-headline text-title-lg text-on-surface tabular-nums">
                            {{ rtrim(rtrim(number_format((float) $totalBerat, 2, ',', '.'), '0'), ',') }} kg
                        </span>
                    </div>
                    <div class="text-right">
                        <span class="font-title text-label-sm text-on-surface-variant block">Total Harga</span>
                        <span class="font-headline text-title-lg text-primary tabular-nums">
                            Rp {{ number_format((float) $pembelian->total_harga, 0, ',', '.') }}
                        </span>
                    </div>
                </div>

                @if ($pembelian->detailPembelian && $pembelian->detailPembelian->isNotEmpty())
                    <div class="rounded-xl border border-outline-variant overflow-hidden">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-surface border-b border-outline-variant">
                                <tr>
                                    <th scope="col" class="px-md py-sm font-title text-label-sm text-on-surface-variant uppercase tracking-wider">Jenis Sampah</th>
                                    <th scope="col" class="px-md py-sm font-title text-label-sm text-on-surface-variant uppercase tracking-wider text-right">Berat</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant bg-surface-container text-body-sm">
                                @foreach ($pembelian->detailPembelian as $det)
                                    <tr>
                                        <td class="px-md py-sm font-title text-on-surface">{{ $det->kategoriSampah->nama_kategori ?? '-' }}</td>
                                        <td class="px-md py-sm text-right font-mono text-mono-sm text-primary font-semibold tabular-nums">
                                            {{ rtrim(rtrim(number_format((float) $det->jumlah, 2, ',', '.'), '0'), ',') }} {{ $det->kategoriSampah->satuan ?? 'kg' }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                <div class="p-md rounded-xl bg-surface border border-outline-variant">
                    <span class="font-title text-label-sm text-on-surface-variant block mb-xs">Catatan Pengiriman dari Pengelola</span>
                    <p class="font-body text-body-sm text-on-surface">
                        {{ $pembelian->catatan_pengiriman ?: 'Tidak ada catatan khusus.' }}
                    </p>
                </div>

                @if (!empty($pembelian->foto_bukti_pengiriman))
                    <div class="p-md rounded-xl bg-surface border border-outline-variant flex flex-col gap-xs">
                        <span class="font-title text-label-sm text-on-surface-variant">Foto Bukti Pengiriman Tersimpan</span>
                        <a href="{{ asset('storage/' . $pembelian->foto_bukti_pengiriman) }}" target="_blank" rel="noopener noreferrer">
                            <img src="{{ asset('storage/' . $pembelian->foto_bukti_pengiriman) }}"
                                alt="Bukti Pengiriman {{ $pembelian->kode_pembelian }}"
                                class="w-full max-h-52 object-cover rounded-lg border border-outline-variant hover:opacity-90 transition-opacity">
                        </a>
                    </div>
                @endif
            </div>
        </section>

        {{-- KOLOM KANAN (7 KOLOM): FORM PEMBARUAN STATUS PENGIRIMAN --}}
        <section aria-labelledby="heading-pembaruan-pengiriman"
            class="lg:col-span-7 rounded-2xl bg-surface-container border border-outline-variant overflow-hidden">
            <header class="px-xl sm:px-2xl py-lg border-b border-outline-variant flex flex-wrap items-center justify-between gap-md">
                <div>
                    <h2 id="heading-pembaruan-pengiriman" class="font-headline text-title-lg text-on-surface">
                        Pembaruan Pengiriman
                    </h2>
                    <p class="font-body text-body-sm text-on-surface-variant">
                        Perbarui progres pengantaran barang dan unggah foto bukti pengiriman.
                    </p>
                </div>

                @if ($status === 'terkirim')
                    <span class="inline-flex items-center gap-xs px-md py-1 rounded-md bg-success-container text-on-success-container font-title text-label-sm shrink-0">
                        <i data-lucide="check-circle-2" aria-hidden="true" class="w-4 h-4"></i>
                        <span>Terkirim</span>
                    </span>
                @elseif ($status === 'dalam_pengiriman')
                    <span class="inline-flex items-center gap-xs px-md py-1 rounded-md bg-primary-container border border-outline-variant text-primary font-title text-label-sm shrink-0">
                        <i data-lucide="truck" aria-hidden="true" class="w-4 h-4"></i>
                        <span>Dalam Pengiriman</span>
                    </span>
                @else
                    <span class="inline-flex items-center gap-xs px-md py-1 rounded-md bg-warning-container text-on-warning-container font-title text-label-sm shrink-0">
                        <i data-lucide="clock" aria-hidden="true" class="w-4 h-4"></i>
                        <span>Menunggu</span>
                    </span>
                @endif
            </header>

            <div class="p-xl sm:p-2xl">
                @if ($status !== 'terkirim')
                    <form method="POST"
                        action="{{ route('petugas.pengiriman.update', $pembelian->id) }}"
                        enctype="multipart/form-data"
                        class="flex flex-col gap-lg">
                        @csrf
                        @method('PUT')

                        {{-- Status Pengiriman --}}
                        <div class="flex flex-col gap-xs">
                            <label for="select-status-pengiriman" class="font-title text-label-md text-on-surface">
                                Status Pengiriman <span class="text-error">*</span>
                            </label>
                            <div class="relative">
                                <select id="select-status-pengiriman" name="status_pengiriman" required
                                    onchange="toggleRequiredBuktiKirim()"
                                    class="appearance-none w-full min-h-[44px] rounded-lg border {{ $errors->has('status_pengiriman') ? 'border-error' : 'border-outline-variant' }} bg-surface px-md py-sm pr-10 font-body text-body-sm text-on-surface focus:outline-none focus:border-primary cursor-pointer">
                                    <option value="menunggu" @selected(old('status_pengiriman', $pembelian->status_pengiriman) == 'menunggu')>
                                        Menunggu
                                    </option>
                                    <option value="dalam_pengiriman" @selected(old('status_pengiriman', $pembelian->status_pengiriman) == 'dalam_pengiriman')>
                                        Dalam Pengiriman
                                    </option>
                                    <option value="terkirim" @selected(old('status_pengiriman', $pembelian->status_pengiriman) == 'terkirim')>
                                        Terkirim
                                    </option>
                                </select>
                                <i data-lucide="chevron-down" aria-hidden="true" class="w-4 h-4 text-on-surface-variant absolute right-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                            </div>
                            @error('status_pengiriman')
                                <span class="font-body text-body-sm text-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Foto Bukti Pengiriman --}}
                        <div class="flex flex-col gap-xs">
                            <label for="input-foto-bukti-pengiriman" class="font-title text-label-md text-on-surface">
                                Foto Bukti Pengiriman <span id="badge-wajib-bukti" class="text-error">*</span>
                            </label>

                            <label for="input-foto-bukti-pengiriman"
                                class="flex flex-col items-center justify-center p-xl rounded-xl border border-dashed {{ $errors->has('foto_bukti_pengiriman') ? 'border-error' : 'border-outline-variant' }} bg-surface hover:border-primary hover:bg-primary-container/20 cursor-pointer text-center gap-xs transition-colors">
                                <div class="w-11 h-11 rounded-xl bg-primary-container border border-outline-variant text-primary flex items-center justify-center">
                                    <i data-lucide="camera" aria-hidden="true" class="w-5 h-5"></i>
                                </div>
                                <span id="bukti-kirim-label" class="font-title text-label-sm text-on-surface mt-xs">
                                    Pilih atau ambil foto bukti pengiriman (JPG, JPEG, PNG)
                                </span>
                                <input id="input-foto-bukti-pengiriman"
                                    type="file"
                                    name="foto_bukti_pengiriman"
                                    accept="image/jpeg,image/png,image/jpg"
                                    required
                                    class="sr-only"
                                    onchange="previewBuktiPengiriman(this)">
                            </label>

                            <p class="font-body text-body-sm text-on-surface-variant">
                                Wajib diisi ketika status menjadi <strong>Terkirim</strong>. Maksimal 2 MB.
                            </p>

                            <div id="bukti-kirim-preview-wrap" class="hidden mt-xs rounded-xl border border-outline-variant overflow-hidden bg-surface">
                                <img id="bukti-kirim-preview-img" src="#" alt="Pratinjau Foto Bukti Pengiriman" class="w-full max-h-56 object-cover">
                            </div>

                            @error('foto_bukti_pengiriman')
                                <span class="font-body text-body-sm text-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Catatan Petugas --}}
                        <div class="flex flex-col gap-xs">
                            <label for="input-catatan-petugas" class="font-title text-label-md text-on-surface">
                                Catatan Petugas <span class="text-on-surface-variant font-normal">(Opsional)</span>
                            </label>
                            <textarea id="input-catatan-petugas" name="catatan_petugas" rows="3"
                                placeholder="Tambahkan catatan pengiriman atau nama penerima di lokasi mitra..."
                                class="w-full rounded-lg border {{ $errors->has('catatan_petugas') ? 'border-error' : 'border-outline-variant' }} bg-surface p-md font-body text-body-sm text-on-surface focus:outline-none focus:border-primary">{{ old('catatan_petugas', $pembelian->catatan_petugas ?? '') }}</textarea>
                            @error('catatan_petugas')
                                <span class="font-body text-body-sm text-error">{{ $message }}</span>
                            @enderror
                        </div>

                        {{-- Footer Tombol --}}
                        <div class="pt-lg border-t border-outline-variant flex flex-col sm:flex-row sm:items-center justify-end gap-sm">
                            <a href="{{ route('petugas.pengiriman') }}"
                                class="min-h-[44px] inline-flex items-center justify-center px-lg py-sm rounded-lg border border-outline-variant bg-surface text-on-surface hover:border-primary font-title text-label-md transition-colors">
                                Kembali
                            </a>
                            <button type="submit"
                                class="min-h-[44px] inline-flex items-center justify-center gap-xs px-xl py-sm rounded-lg border border-primary bg-primary text-on-primary hover:bg-primary-hover active:scale-[0.99] font-title text-label-md transition-all cursor-pointer">
                                <i data-lucide="check" aria-hidden="true" class="w-4 h-4"></i>
                                <span>Simpan Pengiriman</span>
                            </button>
                        </div>
                    </form>
                @else
                    <div class="p-lg rounded-xl border border-success/40 bg-success-container text-on-success-container flex items-start gap-md">
                        <i data-lucide="package-check" aria-hidden="true" class="w-6 h-6 text-success shrink-0 mt-0.5"></i>
                        <div class="flex flex-col gap-xs">
                            <h3 class="font-headline text-title-md">Pengiriman Telah Selesai</h3>
                            <p class="font-body text-body-sm">
                                Pengiriman pesanan ini telah diselesaikan oleh petugas beserta bukti pengiriman dan saat ini menunggu konfirmasi penerimaan barang dari pihak mitra.
                            </p>
                        </div>
                    </div>
                @endif
            </div>
        </section>
    </div>

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
            toggleRequiredBuktiKirim();
        });

        function toggleRequiredBuktiKirim() {
            const selectEl = document.getElementById('select-status-pengiriman');
            const fileInput = document.getElementById('input-foto-bukti-pengiriman');
            const badgeWajib = document.getElementById('badge-wajib-bukti');
            if (!selectEl || !fileInput) return;

            const isTerkirim = selectEl.value === 'terkirim';
            fileInput.required = isTerkirim;
            if (badgeWajib) {
                badgeWajib.style.display = isTerkirim ? 'inline' : 'none';
            }
        }

        function previewBuktiPengiriman(input) {
            const wrap = document.getElementById('bukti-kirim-preview-wrap');
            const img = document.getElementById('bukti-kirim-preview-img');
            const label = document.getElementById('bukti-kirim-label');

            if (input.files && input.files[0]) {
                label.textContent = input.files[0].name;
                const reader = new FileReader();
                reader.onload = function (e) {
                    img.src = e.target.result;
                    wrap.classList.remove('hidden');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
@endsection