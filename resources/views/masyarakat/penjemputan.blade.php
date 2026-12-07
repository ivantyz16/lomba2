@extends('layouts.app')

@section('title', 'Ajukan Penjemputan - DESA-SIRKULAR')
@section('page-title', 'Ajukan Penjemputan')
@section('page-description', 'Buat permintaan penjemputan sampah terpilah langsung dari rumah Anda.')

@section('content')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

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

    <section class="bg-surface-container border border-outline-variant rounded-md shadow-sm overflow-hidden">
        <div class="p-xl border-b border-outline-variant flex flex-wrap items-center justify-between gap-md">
            <div class="flex flex-col gap-xs">
                <h2 class="font-headline text-title-lg text-on-surface">Form Ajukan Penjemputan</h2>
                <p class="font-body text-body-sm text-on-surface-variant">
                    Lengkapi rincian sampah serta jadwal, lalu tentukan titik lokasi penjemputan pada peta.
                </p>
            </div>
            <span class="px-sm py-xs rounded-full bg-primary-container text-primary font-label text-label-sm">
                Layanan Jemput Desa
            </span>
        </div>

        <form action="{{ route('masyarakat.penjemputan.store') }}" method="POST"
            class="p-xl grid grid-cols-1 xl:grid-cols-12 gap-xl items-start">
            @csrf

            {{-- Kolom Kiri: Form Pengajuan & Rincian Sampah --}}
            <div class="xl:col-span-7 flex flex-col gap-md">
                {{-- Bank Sampah Tujuan --}}
                <div class="flex flex-col gap-xs">
                    <label for="f-bank" class="font-label text-label-md text-on-surface">Bank Sampah Tujuan</label>
                    <div class="relative">
                        <select id="f-bank" name="bank_sampah_id" required
                            class="w-full appearance-none rounded border border-outline-variant bg-surface py-sm pl-md pr-10 text-body-md text-on-surface focus:border-primary focus:ring-primary cursor-pointer">
                            <option value="">Pilih bank sampah tujuan</option>
                            @foreach ($bankSampahs as $bank)
                                <option value="{{ $bank->id }}"
                                    data-lat="{{ $bank->latitude ?? '' }}"
                                    data-lng="{{ $bank->longitude ?? '' }}"
                                    @selected(old('bank_sampah_id') == $bank->id)>
                                    {{ $bank->nama_bank }} @if(!empty($bank->alamat)) — {{ $bank->alamat }} @endif
                                </option>
                            @endforeach
                        </select>
                        <i data-lucide="chevron-down" class="w-4 h-4 text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>
                    @if ($bankSampahs->isEmpty())
                        <p class="font-body text-body-sm text-error">
                            Belum ada bank sampah dengan petugas aktif. Pengajuan penjemputan belum dapat dibuat.
                        </p>
                    @endif
                </div>

                {{-- Rincian Detail Sampah (Tabel detail_penjemputan) --}}
                <div class="flex flex-col gap-sm p-md rounded-md border border-outline-variant bg-surface">
                    <div class="flex flex-wrap items-center justify-between gap-sm">
                        <div class="flex flex-col">
                            <span class="font-label text-label-md text-on-surface">Rincian Kategori Sampah</span>
                            <span class="font-body text-body-sm text-on-surface-variant">Tambahkan jenis sampah terpilah dan perkiraan beratnya.</span>
                        </div>
                        <button type="button" onclick="addSampahRow()"
                            class="inline-flex items-center gap-xs px-md py-xs rounded border border-primary bg-primary-container/60 text-primary hover:bg-primary-container font-label text-label-sm">
                            <i data-lucide="plus" class="w-3.5 h-3.5"></i>
                            <span>Tambah Kategori</span>
                        </button>
                    </div>

                    <div id="sampah-items-container" class="flex flex-col gap-sm">
                        @php
                            $oldItems = old('items', [['kategori_sampah_id' => '', 'perkiraan_berat' => '']]);
                        @endphp

                        @foreach ($oldItems as $idx => $item)
                            <div class="sampah-row grid grid-cols-1 sm:grid-cols-12 gap-sm items-end p-sm rounded border border-outline-variant bg-surface-container">
                                <div class="sm:col-span-7 flex flex-col gap-xs">
                                    <label class="font-label text-label-sm text-on-surface-variant">Kategori Sampah</label>
                                    <div class="relative">
                                        <select name="items[{{ $idx }}][kategori_sampah_id]" required onchange="syncRowSatuan(this)"
                                            class="select-kategori w-full appearance-none rounded border border-outline-variant bg-surface py-sm pl-md pr-10 text-body-md text-on-surface focus:border-primary focus:ring-primary cursor-pointer">
                                            <option value="" data-satuan="kg">Pilih kategori sampah</option>
                                            @foreach ($kategoris as $kat)
                                                <option value="{{ $kat->id }}"
                                                    data-satuan="{{ $kat->satuan }}"
                                                    @selected(($item['kategori_sampah_id'] ?? '') == $kat->id)>
                                                    {{ $kat->nama_kategori }} ({{ $kat->satuan }})
                                                </option>
                                            @endforeach
                                        </select>
                                        <i data-lucide="chevron-down" class="w-4 h-4 text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                                    </div>
                                </div>

                                <div class="sm:col-span-4 flex flex-col gap-xs">
                                    <label class="font-label text-label-sm text-on-surface-variant">
                                        Perkiraan (<span class="row-satuan">kg</span>)
                                    </label>
                                    <input type="number" step="0.1" min="0.1" required
                                        name="items[{{ $idx }}][perkiraan_berat]"
                                        value="{{ $item['perkiraan_berat'] ?? '' }}"
                                        placeholder="Masukkan estimasi"
                                        class="w-full rounded border border-outline-variant bg-surface px-md py-sm text-body-md font-mono text-on-surface tabular-nums focus:border-primary focus:ring-primary">
                                </div>

                                <div class="sm:col-span-1 flex justify-end">
                                    <button type="button" onclick="removeSampahRow(this)" aria-label="Hapus baris sampah"
                                        title="Hapus baris"
                                        class="w-10 h-10 rounded border border-outline-variant bg-surface hover:bg-error-container/50 text-on-surface-variant hover:text-error inline-flex items-center justify-center">
                                        <i data-lucide="trash-2" class="w-4 h-4"></i>
                                    </button>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>

                {{-- Alamat Penjemputan --}}
                <div class="flex flex-col gap-xs">
                    <label for="f-alamat" class="font-label text-label-md text-on-surface">Alamat Penjemputan</label>
                    <textarea id="f-alamat" name="alamat_penjemputan" rows="2" required
                        placeholder="Masukkan alamat lengkap penjemputan (dusun, RT/RW, patokan rumah)"
                        class="rounded border border-outline-variant bg-surface px-md py-sm text-body-md text-on-surface focus:border-primary focus:ring-primary">{{ old('alamat_penjemputan', Auth::user()->alamat ?? '') }}</textarea>
                </div>

                {{-- Tanggal & Sesi Waktu --}}
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
                    <div class="flex flex-col gap-xs">
                        <label for="f-tanggal" class="font-label text-label-md text-on-surface">Tanggal Penjemputan</label>
                        <input id="f-tanggal" name="tanggal" type="date" required
                            min="{{ date('Y-m-d') }}"
                            value="{{ old('tanggal', date('Y-m-d')) }}"
                            class="rounded border border-outline-variant bg-surface px-md py-sm text-body-md text-on-surface focus:border-primary focus:ring-primary">
                        <span class="font-body text-body-sm text-on-surface-variant">Rencana tanggal penjemputan</span>
                    </div>

                    <div class="flex flex-col gap-xs">
                        <label for="f-waktu" class="font-label text-label-md text-on-surface">Sesi Waktu</label>
                        <div class="relative">
                            <select id="f-waktu" name="waktu" required
                                class="w-full appearance-none rounded border border-outline-variant bg-surface py-sm pl-md pr-10 text-body-md text-on-surface focus:border-primary focus:ring-primary cursor-pointer">
                                <option value="">Pilih sesi waktu penjemputan</option>
                                <option value="pagi" @selected(old('waktu') == 'pagi')>Pagi (08.00 - 11.00 WIB)</option>
                                <option value="siang" @selected(old('waktu') == 'siang')>Siang (13.00 - 16.00 WIB)</option>
                            </select>
                            <i data-lucide="chevron-down" class="w-4 h-4 text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                        </div>
                        <span class="font-body text-body-sm text-on-surface-variant">Rentang jam kedatangan petugas</span>
                    </div>
                </div>

                {{-- Catatan --}}
                <div class="flex flex-col gap-xs">
                    <label for="f-catatan" class="font-label text-label-md text-on-surface">Catatan untuk Petugas</label>
                    <textarea id="f-catatan" name="catatan" rows="2"
                        placeholder="Masukkan catatan tambahan untuk petugas (opsional)"
                        class="rounded border border-outline-variant bg-surface px-md py-sm text-body-md text-on-surface focus:border-primary focus:ring-primary">{{ old('catatan') }}</textarea>
                </div>

                {{-- Hidden Input Koordinat --}}
                <input type="hidden" name="latitude" id="input-latitude" value="{{ old('latitude', '-7.5965000') }}">
                <input type="hidden" name="longitude" id="input-longitude" value="{{ old('longitude', '110.9508000') }}">

                <div class="flex items-center justify-end gap-sm pt-md border-t border-outline-variant">
                    <a href="{{ route('masyarakat.setoran') }}"
                        class="px-lg py-sm rounded border border-outline-variant bg-surface font-label text-label-lg text-on-surface hover:bg-surface-container-low">
                        Batal
                    </a>
                    <button type="submit" @disabled($bankSampahs->isEmpty())
                        class="inline-flex items-center gap-sm px-lg py-sm rounded bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg disabled:opacity-50 disabled:cursor-not-allowed">
                        <i data-lucide="send" class="w-4 h-4"></i>
                        <span>Kirim Pengajuan</span>
                    </button>
                </div>
            </div>

            {{-- Kolom Kanan: Peta Lokasi Penjemputan --}}
            <div class="xl:col-span-5 flex flex-col gap-sm bg-surface border border-outline-variant rounded-md p-md">
                <div class="flex flex-wrap items-center justify-between gap-sm">
                    <div class="flex items-center gap-xs">
                        <i data-lucide="map-pin" class="w-4 h-4 text-primary"></i>
                        <span class="font-headline text-title-sm text-on-surface">Peta Lokasi Penjemputan</span>
                    </div>
                    <button type="button" onclick="useCurrentLocation()"
                        class="inline-flex items-center gap-xs px-sm py-xs rounded border border-outline-variant bg-surface-container hover:bg-surface-container-low font-label text-label-sm text-primary">
                        <i data-lucide="crosshair" class="w-3.5 h-3.5"></i>
                        <span id="gps-label">Gunakan Lokasi Saya</span>
                    </button>
                </div>

                <div id="pickup-map" class="w-full h-[360px] rounded border border-outline-variant z-0"></div>

                <div class="flex flex-wrap items-center justify-between gap-xs pt-xs text-body-sm">
                    <span class="text-on-surface-variant">Klik peta atau geser pin untuk memindahkan titik.</span>
                    <span id="map-coords" class="font-mono text-mono-sm font-semibold text-primary tabular-nums">
                        {{ old('latitude', '-7.5965000') }}, {{ old('longitude', '110.9508000') }}
                    </span>
                </div>
            </div>
        </form>
    </section>

    {{-- Template Baris Kategori Sampah Baru --}}
    <template id="template-sampah-row">
        <div class="sampah-row grid grid-cols-1 sm:grid-cols-12 gap-sm items-end p-sm rounded border border-outline-variant bg-surface-container">
            <div class="sm:col-span-7 flex flex-col gap-xs">
                <label class="font-label text-label-sm text-on-surface-variant">Kategori Sampah</label>
                <div class="relative">
                    <select name="items[__INDEX__][kategori_sampah_id]" required onchange="syncRowSatuan(this)"
                        class="select-kategori w-full appearance-none rounded border border-outline-variant bg-surface py-sm pl-md pr-10 text-body-md text-on-surface focus:border-primary focus:ring-primary cursor-pointer">
                        <option value="" data-satuan="kg">Pilih kategori sampah</option>
                        @foreach ($kategoris as $kat)
                            <option value="{{ $kat->id }}" data-satuan="{{ $kat->satuan }}">
                                {{ $kat->nama_kategori }} ({{ $kat->satuan }})
                            </option>
                        @endforeach
                    </select>
                    <i data-lucide="chevron-down" class="w-4 h-4 text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                </div>
            </div>

            <div class="sm:col-span-4 flex flex-col gap-xs">
                <label class="font-label text-label-sm text-on-surface-variant">
                    Perkiraan (<span class="row-satuan">kg</span>)
                </label>
                <input type="number" step="0.1" min="0.1" required
                    name="items[__INDEX__][perkiraan_berat]"
                    placeholder="Masukkan estimasi"
                    class="w-full rounded border border-outline-variant bg-surface px-md py-sm text-body-md font-mono text-on-surface tabular-nums focus:border-primary focus:ring-primary">
            </div>

            <div class="sm:col-span-1 flex justify-end">
                <button type="button" onclick="removeSampahRow(this)" aria-label="Hapus baris sampah"
                    title="Hapus baris"
                    class="w-10 h-10 rounded border border-outline-variant bg-surface hover:bg-error-container/50 text-on-surface-variant hover:text-error inline-flex items-center justify-center">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                </button>
            </div>
        </div>
    </template>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        let map, pickupMarker;
        let rowIndex = {{ count($oldItems) }};

        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();

            // Sinkronkan label satuan awal jika ada old() input
            document.querySelectorAll('.select-kategori').forEach(select => syncRowSatuan(select));

            const initialLat = parseFloat(document.getElementById('input-latitude').value) || -7.5965000;
            const initialLng = parseFloat(document.getElementById('input-longitude').value) || 110.9508000;

            map = L.map('pickup-map').setView([initialLat, initialLng], 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap'
            }).addTo(map);

            const customPin = L.divIcon({
                className: 'custom-pickup-pin',
                html: `<div style="width:28px;height:28px;background:#194B3A;border:3px solid #F4C735;border-radius:50%;box-shadow:0 2px 6px rgba(0,0,0,0.35);"></div>`,
                iconSize: [28, 28],
                iconAnchor: [14, 14]
            });

            pickupMarker = L.marker([initialLat, initialLng], {
                draggable: true,
                icon: customPin
            }).addTo(map);

            pickupMarker.bindPopup('<strong>Titik Jemput</strong><br>Geser atau klik peta untuk menyesuaikan.').openPopup();

            pickupMarker.on('dragend', function (e) {
                const pos = e.target.getLatLng();
                updateCoordinates(pos.lat, pos.lng);
            });

            map.on('click', function (e) {
                pickupMarker.setLatLng(e.latlng);
                updateCoordinates(e.latlng.lat, e.latlng.lng);
            });

            document.getElementById('f-bank')?.addEventListener('change', function () {
                const opt = this.options[this.selectedIndex];
                const lat = parseFloat(opt.dataset.lat);
                const lng = parseFloat(opt.dataset.lng);
                if (!isNaN(lat) && !isNaN(lng)) {
                    map.setView([lat, lng], 15);
                }
            });
        });

        function addSampahRow() {
            const container = document.getElementById('sampah-items-container');
            const template = document.getElementById('template-sampah-row').innerHTML;
            const html = template.replace(/__INDEX__/g, rowIndex++);
            container.insertAdjacentHTML('beforeend', html);
            if (window.lucide) lucide.createIcons();
            refreshDisabledKategoriOptions();
        }

        function removeSampahRow(btn) {
            const container = document.getElementById('sampah-items-container');
            const rows = container.querySelectorAll('.sampah-row');
            if (rows.length <= 1) {
                alert('Minimal harus terdapat 1 kategori sampah pada pengajuan.');
                return;
            }
            btn.closest('.sampah-row').remove();
            refreshDisabledKategoriOptions();
        }

        function syncRowSatuan(selectEl) {
            const row = selectEl.closest('.sampah-row');
            const opt = selectEl.options[selectEl.selectedIndex];
            const satuan = opt ? (opt.dataset.satuan || 'kg') : 'kg';
            row.querySelector('.row-satuan').textContent = satuan;
            refreshDisabledKategoriOptions();
        }

        // Cegah pemilihan kategori ganda (sesuai unique constraint detail_penjemputan)
        function refreshDisabledKategoriOptions() {
            const selects = Array.from(document.querySelectorAll('.select-kategori'));
            const selectedValues = selects.map(s => s.value).filter(v => v !== '');

            selects.forEach(select => {
                const currentVal = select.value;
                Array.from(select.options).forEach(opt => {
                    if (!opt.value) return;
                    opt.disabled = (opt.value !== currentVal && selectedValues.includes(opt.value));
                });
            });
        }

        function updateCoordinates(lat, lng) {
            const fixedLat = Number(lat).toFixed(7);
            const fixedLng = Number(lng).toFixed(7);

            document.getElementById('input-latitude').value = fixedLat;
            document.getElementById('input-longitude').value = fixedLng;
            document.getElementById('map-coords').textContent = `${fixedLat}, ${fixedLng}`;
        }

        function useCurrentLocation() {
            const label = document.getElementById('gps-label');
            if (!navigator.geolocation) {
                alert('Browser Anda tidak mendukung fitur lokasi GPS.');
                return;
            }

            label.textContent = 'Mencari lokasi...';

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    const lat = position.coords.latitude;
                    const lng = position.coords.longitude;

                    map.setView([lat, lng], 17);
                    pickupMarker.setLatLng([lat, lng]);
                    updateCoordinates(lat, lng);
                    label.textContent = 'Lokasi Ditemukan';

                    const alamatField = document.getElementById('f-alamat');
                    if (!alamatField.value.trim()) {
                        fetch(`https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${lat}&lon=${lng}`)
                            .then(res => res.json())
                            .then(data => {
                                if (data && data.display_name) {
                                    alamatField.value = data.display_name;
                                }
                            })
                            .catch(() => {});
                    }
                },
                () => {
                    label.textContent = 'Gunakan Lokasi Saya';
                    alert('Gagal mengakses lokasi. Pastikan izin lokasi (GPS) pada browser aktif.');
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        }
    </script>
@endsection