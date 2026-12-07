@extends('layouts.mitra')

@section('title', 'Profil Mitra - DESA-SIRKULAR')
@section('page-title', 'Profil Mitra')
@section('page-description', 'Kelola foto, data akun, informasi perusahaan, dan titik koordinat lokasi gudang.')

@section('content')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <style>
        #map-picker-gudang .leaflet-control-attribution {
            font-size: 10px;
            background: rgba(255, 255, 255, 0.9);
            padding: 2px 6px;
            border-top-left-radius: 6px;
        }
        #map-picker-gudang .leaflet-control-zoom {
            border: 1px solid var(--color-outline-variant, #d1ddd7) !important;
            border-radius: 10px !important;
            overflow: hidden;
            box-shadow: none !important;
        }
        #map-picker-gudang .leaflet-control-zoom a {
            color: #194B3A !important;
            background-color: #ffffff !important;
            width: 34px !important;
            height: 34px !important;
            line-height: 34px !important;
        }
        .custom-warehouse-pin {
            display: flex;
            align-items: center;
            justify-content: center;
        }
    </style>

    <div class="flex flex-col gap-lg">

        @if ($errors->any())
            <div role="alert" class="rounded-2xl border border-error/40 bg-error-container p-lg text-on-error-container text-body-sm">
                <ul class="list-disc pl-lg space-y-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
            </div>
        @endif

        {{-- 1. KARTU HEADER IDENTITAS MITRA --}}
        <section aria-labelledby="profil-identity-heading"
            class="rounded-2xl bg-surface-container border border-outline-variant p-xl sm:p-2xl flex flex-col sm:flex-row sm:items-center justify-between gap-lg">
            <div class="flex items-center gap-lg min-w-0">
                <div class="relative shrink-0">
                    @if ($user->avatar_url)
                        <img id="foto-preview" src="{{ $user->avatar_url }}" alt="Foto profil {{ $user->name }}"
                            width="80" height="80" class="w-20 h-20 rounded-2xl object-cover border-2 border-primary bg-surface">
                        <span id="foto-fallback"
                            class="hidden w-20 h-20 rounded-2xl bg-primary-container border border-outline-variant text-primary flex items-center justify-center font-headline text-headline-md"
                            aria-hidden="true">{{ $user->avatar_initials }}</span>
                    @else
                        <img id="foto-preview" alt="Pratinjau foto profil {{ $user->name }}" width="80"
                            height="80" class="hidden w-20 h-20 rounded-2xl object-cover border-2 border-primary bg-surface">
                        <span id="foto-fallback"
                            class="w-20 h-20 rounded-2xl bg-primary-container border border-outline-variant text-primary flex items-center justify-center font-headline text-headline-md"
                            aria-hidden="true">{{ $user->avatar_initials }}</span>
                    @endif
                </div>

                <div class="min-w-0">
                    <div class="flex flex-wrap items-center gap-xs">
                        <span class="px-sm py-0.5 rounded-md bg-primary-container border border-outline-variant text-primary font-title text-label-sm">
                            {{ $user->role_label }}
                        </span>
                        @if ($profil->hasCoordinates())
                            <span class="px-sm py-0.5 rounded-md bg-success-container text-on-success-container font-title text-label-sm inline-flex items-center gap-1">
                                <i data-lucide="check-circle-2" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                <span>Lokasi Gudang Aktif</span>
                            </span>
                        @else
                            <span class="px-sm py-0.5 rounded-md bg-warning-container text-on-warning-container font-title text-label-sm inline-flex items-center gap-1">
                                <i data-lucide="alert-circle" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                <span>Lokasi Belum Diatur</span>
                            </span>
                        @endif
                    </div>

                    <h2 id="profil-identity-heading" class="mt-xs font-headline text-headline-md text-on-surface truncate">
                        {{ $profil->nama_perusahaan ?: 'Nama Perusahaan Belum Diisi' }}
                    </h2>
                    <p class="font-body text-body-sm text-on-surface-variant truncate">
                        {{ $user->name }} &middot; {{ $profil->jenis_usaha ?: 'Mitra Pengolah Daur Ulang' }}
                    </p>
                </div>
            </div>

            <div class="flex flex-wrap items-center gap-sm shrink-0">
                <button type="button" onclick="document.getElementById('foto_profil').click()"
                    class="min-h-[44px] inline-flex items-center justify-center gap-xs px-lg py-sm rounded-lg border border-outline-variant bg-surface hover:border-primary hover:bg-primary-container/40 text-on-surface font-title text-label-md transition-colors duration-150">
                    <i data-lucide="camera" aria-hidden="true" class="w-4 h-4 text-primary"></i>
                    <span>Ubah Foto</span>
                </button>

                @if ($profil->latitude && $profil->longitude)
                    <a href="https://www.google.com/maps?q={{ $profil->latitude }},{{ $profil->longitude }}"
                        target="_blank"
                        rel="noopener noreferrer"
                        class="min-h-[44px] inline-flex items-center justify-center gap-xs px-lg py-sm rounded-lg border border-primary bg-primary text-on-primary hover:bg-primary-hover font-title text-label-md transition-colors duration-150">
                        <i data-lucide="external-link" aria-hidden="true" class="w-4 h-4"></i>
                        <span>Buka Maps</span>
                    </a>
                @endif
            </div>
        </section>

        {{-- 2. FORMULIR PENGATURAN PROFIL & PETA GUDANG --}}
        <form action="{{ route('mitra.profil.update') }}" method="POST" enctype="multipart/form-data"
            class="flex flex-col gap-lg">
            @csrf
            @method('PUT')

            <input id="foto_profil" type="file" name="foto_profil"
                accept="image/jpeg,image/png,image/webp" class="hidden">

            @if ($user->foto_profil)
                <div class="rounded-2xl bg-surface-container border border-outline-variant px-xl py-md flex flex-wrap items-center justify-between gap-md">
                    <span id="foto-filename-label" class="font-body text-body-sm text-on-surface-variant">
                        Format foto JPG, PNG, atau WebP (maksimal 2 MB).
                    </span>
                    <label class="inline-flex items-center gap-sm min-h-[44px] font-title text-label-md text-error cursor-pointer">
                        <input id="hapus_foto_profil" type="checkbox" name="hapus_foto_profil" value="1"
                            @checked(old('hapus_foto_profil'))
                            class="rounded border-outline-variant text-error focus:ring-error">
                        <span>Hapus foto profil saat menyimpan</span>
                    </label>
                </div>
            @endif

            <div class="grid grid-cols-1 lg:grid-cols-12 gap-lg items-start">
                {{-- Kolom Kiri: Data Akun & Perusahaan --}}
                <div class="lg:col-span-6 rounded-2xl bg-surface-container border border-outline-variant p-xl sm:p-2xl flex flex-col gap-xl">
                    {{-- Bagian Akun --}}
                    <div class="flex flex-col gap-md">
                        <div class="pb-sm border-b border-outline-variant">
                            <h3 class="font-headline text-title-lg text-on-surface">Akun Penanggung Jawab</h3>
                            <p class="font-body text-body-sm text-on-surface-variant">Identitas akun login dan kontak aktif.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
                            <div class="flex flex-col gap-xs">
                                <label for="input-name" class="font-title text-label-md text-on-surface">
                                    Nama Penanggung Jawab <span class="text-error">*</span>
                                </label>
                                <input id="input-name" type="text" name="name" value="{{ old('name', $user->name) }}"
                                    required maxlength="150"
                                    class="w-full min-h-[44px] px-md py-sm rounded-lg border border-outline-variant bg-surface font-body text-body-sm text-on-surface focus:outline-none focus:border-primary"
                                    placeholder="Nama penanggung jawab">
                                @error('name')
                                    <p class="font-body text-body-sm text-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex flex-col gap-xs">
                                <label for="input-phone" class="font-title text-label-md text-on-surface">Nomor Telepon Akun</label>
                                <input id="input-phone" type="tel" name="phone" value="{{ old('phone', $user->phone) }}"
                                    maxlength="20"
                                    class="w-full min-h-[44px] px-md py-sm rounded-lg border border-outline-variant bg-surface font-body text-body-sm text-on-surface focus:outline-none focus:border-primary"
                                    placeholder="08xxxxxxxxxx">
                                @error('phone')
                                    <p class="font-body text-body-sm text-error">{{ $message }}</p>
                                @enderror
                            </div>

                            <div class="flex flex-col gap-xs">
                                <label for="input-username" class="font-title text-label-md text-on-surface">Username</label>
                                <input id="input-username" type="text" value="{{ $user->username }}" readonly
                                    class="w-full min-h-[44px] px-md py-sm rounded-lg border border-outline-variant bg-surface-container-low font-mono text-body-sm text-on-surface-variant">
                            </div>

                            <div class="flex flex-col gap-xs">
                                <label for="input-email" class="font-title text-label-md text-on-surface">Email</label>
                                <input id="input-email" type="email" value="{{ $user->email }}" readonly
                                    class="w-full min-h-[44px] px-md py-sm rounded-lg border border-outline-variant bg-surface-container-low font-body text-body-sm text-on-surface-variant">
                            </div>
                        </div>
                    </div>

                    {{-- Bagian Perusahaan --}}
                    <div class="flex flex-col gap-md">
                        <div class="pb-sm border-b border-outline-variant">
                            <h3 class="font-headline text-title-lg text-on-surface">Informasi Perusahaan</h3>
                            <p class="font-body text-body-sm text-on-surface-variant">Detail badan usaha dan operasional daur ulang.</p>
                        </div>

                        <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
                            <div class="sm:col-span-2 flex flex-col gap-xs">
                                <label for="input-nama-perusahaan" class="font-title text-label-md text-on-surface">
                                    Nama Perusahaan <span class="text-error">*</span>
                                </label>
                                <input id="input-nama-perusahaan" type="text" name="nama_perusahaan"
                                    value="{{ old('nama_perusahaan', $profil->nama_perusahaan) }}"
                                    required maxlength="150"
                                    class="w-full min-h-[44px] px-md py-sm rounded-lg border border-outline-variant bg-surface font-body text-body-sm text-on-surface focus:outline-none focus:border-primary"
                                    placeholder="PT / CV / Usaha Daur Ulang">
                            </div>

                            <div class="flex flex-col gap-xs">
                                <label for="input-jenis-usaha" class="font-title text-label-md text-on-surface">Jenis Usaha</label>
                                <input id="input-jenis-usaha" type="text" name="jenis_usaha"
                                    value="{{ old('jenis_usaha', $profil->jenis_usaha) }}"
                                    maxlength="100"
                                    class="w-full min-h-[44px] px-md py-sm rounded-lg border border-outline-variant bg-surface font-body text-body-sm text-on-surface focus:outline-none focus:border-primary"
                                    placeholder="Pengolahan plastik &amp; kertas">
                            </div>

                            <div class="flex flex-col gap-xs">
                                <label for="input-nomor-telepon" class="font-title text-label-md text-on-surface">Telepon Kantor / Gudang</label>
                                <input id="input-nomor-telepon" type="tel" name="nomor_telepon"
                                    value="{{ old('nomor_telepon', $profil->nomor_telepon) }}"
                                    maxlength="20"
                                    class="w-full min-h-[44px] px-md py-sm rounded-lg border border-outline-variant bg-surface font-body text-body-sm text-on-surface focus:outline-none focus:border-primary"
                                    placeholder="08xxxxxxxxxx">
                            </div>

                            <div class="sm:col-span-2 flex flex-col gap-xs">
                                <label for="input-alamat-perusahaan" class="font-title text-label-md text-on-surface">Alamat Lengkap Gudang</label>
                                <textarea id="input-alamat-perusahaan" name="alamat_perusahaan" rows="2"
                                    class="w-full p-md rounded-lg border border-outline-variant bg-surface font-body text-body-sm text-on-surface focus:outline-none focus:border-primary"
                                    placeholder="Jalan, desa/kelurahan, kecamatan, kabupaten">{{ old('alamat_perusahaan', $profil->alamat_perusahaan) }}</textarea>
                            </div>

                            <div class="sm:col-span-2 flex flex-col gap-xs">
                                <label for="input-deskripsi" class="font-title text-label-md text-on-surface">Deskripsi Singkat Usaha</label>
                                <textarea id="input-deskripsi" name="deskripsi" rows="3"
                                    class="w-full p-md rounded-lg border border-outline-variant bg-surface font-body text-body-sm text-on-surface focus:outline-none focus:border-primary"
                                    placeholder="Jenis material yang diolah dan kapasitas penampungan">{{ old('deskripsi', $profil->deskripsi) }}</textarea>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Kolom Kanan: Peta OpenStreetMap Lengkap + Pin Hijau & Deteksi Alamat --}}
                <div class="lg:col-span-6 rounded-2xl bg-surface-container border border-outline-variant p-xl sm:p-2xl flex flex-col gap-md">
                    <div class="flex flex-wrap items-start justify-between gap-sm pb-sm border-b border-outline-variant">
                        <div>
                            <h3 class="font-headline text-title-lg text-on-surface">Titik Lokasi Gudang</h3>
                            <p class="font-body text-body-sm text-on-surface-variant">
                                Klik area peta atau geser pin hijau untuk menentukan titik bongkar muat.
                            </p>
                        </div>

                        <button type="button" onclick="gunakanLokasiGps()"
                            class="min-h-[44px] inline-flex items-center justify-center gap-xs px-md py-sm rounded-lg border border-primary/40 bg-primary-container text-primary hover:bg-primary hover:text-on-primary font-title text-label-sm transition-colors duration-150 shrink-0 cursor-pointer">
                            <i data-lucide="locate-fixed" aria-hidden="true" class="w-4 h-4"></i>
                            <span>Deteksi GPS</span>
                        </button>
                    </div>

                    @unless ($profil->hasCoordinates())
                        <div class="rounded-xl bg-warning-container border border-warning/40 p-md flex items-center gap-sm text-on-warning-container font-body text-body-sm">
                            <i data-lucide="map-pin-off" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                            <span>Wajib diatur sebelum mengajukan pembelian material.</span>
                        </div>
                    @endunless

                    {{-- Peta OpenStreetMap Standar (Bangunan rumah, gang, jalan, dan nama tempat lengkap) --}}
                    <div class="rounded-xl border border-outline-variant overflow-hidden bg-surface">
                        <div id="map-picker-gudang" class="w-full h-80 z-0"></div>
                    </div>

                    {{-- Kartu Deteksi Nama Jalan & Alamat Otomatis --}}
                    <div class="rounded-xl bg-surface border border-outline-variant p-md flex flex-col sm:flex-row sm:items-center justify-between gap-sm">
                        <div class="flex items-start gap-sm min-w-0">
                            <i data-lucide="navigation" aria-hidden="true" class="w-4 h-4 text-primary shrink-0 mt-0.5"></i>
                            <div class="min-w-0">
                                <span class="block font-title text-label-sm text-on-surface">Alamat Terdeteksi di Pin</span>
                                <p id="detected-address-text" class="font-body text-body-sm text-on-surface-variant">
                                    Klik atau geser pin pada peta untuk melihat nama jalan &amp; wilayah.
                                </p>
                            </div>
                        </div>

                        <button id="btn-apply-address" type="button" onclick="terapkanAlamatTerdeteksi()"
                            class="hidden min-h-[40px] px-md py-xs rounded-lg border border-outline-variant bg-primary-container/60 hover:bg-primary hover:text-on-primary text-primary font-title text-label-sm transition-colors shrink-0 cursor-pointer">
                            Salin ke Alamat
                        </button>
                    </div>

                    <div class="grid grid-cols-1 sm:grid-cols-2 gap-md pt-xs">
                        <div class="flex flex-col gap-xs">
                            <label for="input-latitude" class="font-title text-label-md text-on-surface">
                                Latitude <span class="text-error">*</span>
                            </label>
                            <input id="input-latitude" type="number" name="latitude"
                                step="any" min="-90" max="90"
                                value="{{ old('latitude', $profil->latitude) }}"
                                required aria-required="true"
                                oninput="syncMapFromInputs()"
                                class="w-full min-h-[44px] px-md py-sm rounded-lg border border-outline-variant bg-surface font-mono text-body-sm text-on-surface tabular-nums focus:outline-none focus:border-primary"
                                placeholder="-7.596500">
                            @error('latitude')
                                <p class="font-body text-body-sm text-error">{{ $message }}</p>
                            @enderror
                        </div>

                        <div class="flex flex-col gap-xs">
                            <label for="input-longitude" class="font-title text-label-md text-on-surface">
                                Longitude <span class="text-error">*</span>
                            </label>
                            <input id="input-longitude" type="number" name="longitude"
                                step="any" min="-180" max="180"
                                value="{{ old('longitude', $profil->longitude) }}"
                                required aria-required="true"
                                oninput="syncMapFromInputs()"
                                class="w-full min-h-[44px] px-md py-sm rounded-lg border border-outline-variant bg-surface font-mono text-body-sm text-on-surface tabular-nums focus:outline-none focus:border-primary"
                                placeholder="110.950800">
                            @error('longitude')
                                <p class="font-body text-body-sm text-error">{{ $message }}</p>
                            @enderror
                        </div>
                    </div>

                    <div class="pt-md mt-xs border-t border-outline-variant flex items-center justify-end">
                        <button type="submit"
                            class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-xs px-xl py-sm rounded-lg border border-primary bg-primary text-on-primary hover:bg-primary-hover active:scale-[0.99] font-title text-label-md transition-all duration-150 cursor-pointer">
                            <i data-lucide="save" aria-hidden="true" class="w-4 h-4"></i>
                            <span>Simpan Perubahan Profil</span>
                        </button>
                    </div>
                </div>
            </div>
        </form>

    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        let mapGudang;
        let markerGudang;
        let latestDetectedAddress = '';
        let geocodeTimer = null;

        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();

            const fotoInput = document.getElementById('foto_profil');
            const fotoPreview = document.getElementById('foto-preview');
            const fotoFallback = document.getElementById('foto-fallback');
            const hapusFoto = document.getElementById('hapus_foto_profil');
            const fotoLabel = document.getElementById('foto-filename-label');

            fotoInput?.addEventListener('change', () => {
                const file = fotoInput.files?.[0];
                if (!file) return;

                if (fotoLabel) {
                    fotoLabel.textContent = `File dipilih: ${file.name}`;
                }

                const reader = new FileReader();
                reader.addEventListener('load', (event) => {
                    fotoPreview.src = event.target.result;
                    fotoPreview.classList.remove('hidden');
                    fotoFallback?.classList.add('hidden');
                    if (hapusFoto) hapusFoto.checked = false;
                });
                reader.readAsDataURL(file);
            });

            hapusFoto?.addEventListener('change', () => {
                if (hapusFoto.checked) {
                    fotoInput.value = '';
                    fotoPreview.removeAttribute('src');
                    fotoPreview.classList.add('hidden');
                    fotoFallback?.classList.remove('hidden');
                    return;
                }
                if (fotoPreview.getAttribute('src')) {
                    fotoPreview.classList.remove('hidden');
                    fotoFallback?.classList.add('hidden');
                }
            });

            const latInput = document.getElementById('input-latitude');
            const lngInput = document.getElementById('input-longitude');

            const initialLat = parseFloat(latInput.value) || -7.5965;
            const initialLng = parseFloat(lngInput.value) || 110.9508;
            const initialZoom = (latInput.value && lngInput.value) ? 17 : 15;

            mapGudang = L.map('map-picker-gudang', {
                zoomControl: true,
                scrollWheelZoom: false
            }).setView([initialLat, initialLng], initialZoom);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(mapGudang);

            const greenPinIcon = L.divIcon({
                className: 'custom-warehouse-pin',
                html: `
                    <div style="width:36px;height:36px;border-radius:9999px;background:#194B3A;border:3px solid #ffffff;box-shadow:0 4px 10px rgba(0,0,0,0.22);display:flex;align-items:center;justify-content:center;">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#ffffff" stroke-width="2.5" stroke-linecap="round" stroke-linejoin="round">
                            <path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/>
                            <circle cx="12" cy="10" r="3"/>
                        </svg>
                    </div>
                `,
                iconSize: [36, 36],
                iconAnchor: [18, 36],
                popupAnchor: [0, -34]
            });

            markerGudang = L.marker([initialLat, initialLng], {
                draggable: true,
                icon: greenPinIcon
            }).addTo(mapGudang);

            markerGudang.bindPopup('<span style="font-weight:600;color:#194B3A;">Titik Gudang Mitra</span>').openPopup();

            if (latInput.value && lngInput.value) {
                fetchAddressFromCoords(initialLat, initialLng);
            }

            markerGudang.on('dragend', function (e) {
                const pos = e.target.getLatLng();
                setKoordinat(pos.lat, pos.lng, false);
            });

            mapGudang.on('click', function (e) {
                setKoordinat(e.latlng.lat, e.latlng.lng, false);
            });
        });

        function setKoordinat(lat, lng, panMap = true) {
            const latFixed = Number(lat).toFixed(6);
            const lngFixed = Number(lng).toFixed(6);

            document.getElementById('input-latitude').value = latFixed;
            document.getElementById('input-longitude').value = lngFixed;

            if (markerGudang) {
                markerGudang.setLatLng([lat, lng]);
            }
            if (mapGudang && panMap) {
                mapGudang.setView([lat, lng], 17);
            }

            clearTimeout(geocodeTimer);
            geocodeTimer = setTimeout(() => {
                fetchAddressFromCoords(lat, lng);
            }, 350);
        }

        async function fetchAddressFromCoords(lat, lng) {
            const addressText = document.getElementById('detected-address-text');
            const applyBtn = document.getElementById('btn-apply-address');
            if (!addressText) return;

            addressText.textContent = 'Mencari nama jalan & wilayah...';
            applyBtn?.classList.add('hidden');

            try {
                const response = await fetch(
                    `https://nominatim.openstreetmap.org/reverse?format=jsonv2&lat=${encodeURIComponent(lat)}&lon=${encodeURIComponent(lng)}&accept-language=id`
                );
                if (!response.ok) throw new Error('Gagal memuat alamat');

                const data = await response.json();
                const addr = data.address || {};
                const parts = [
                    addr.road || addr.pedestrian || addr.hamlet,
                    addr.village || addr.suburb || addr.neighbourhood,
                    addr.city_district || addr.district,
                    addr.county || addr.city,
                    addr.state
                ].filter(Boolean);

                latestDetectedAddress = parts.length > 0 ? parts.join(', ') : (data.display_name || '');

                if (latestDetectedAddress) {
                    addressText.textContent = latestDetectedAddress;
                    applyBtn?.classList.remove('hidden');

                    if (markerGudang) {
                        markerGudang.setPopupContent(
                            `<div style="max-width:220px;"><strong style="color:#194B3A;display:block;margin-bottom:2px;">Titik Gudang Mitra</strong><span style="font-size:12px;color:#334155;">${latestDetectedAddress}</span></div>`
                        ).openPopup();
                    }
                } else {
                    addressText.textContent = `Koordinat ${Number(lat).toFixed(5)}, ${Number(lng).toFixed(5)}`;
                }
            } catch {
                addressText.textContent = `Koordinat ${Number(lat).toFixed(5)}, ${Number(lng).toFixed(5)}`;
            }
        }

        function terapkanAlamatTerdeteksi() {
            const alamatInput = document.getElementById('input-alamat-perusahaan');
            if (alamatInput && latestDetectedAddress) {
                alamatInput.value = latestDetectedAddress;
                alamatInput.focus();
            }
        }

        function syncMapFromInputs() {
            const lat = parseFloat(document.getElementById('input-latitude').value);
            const lng = parseFloat(document.getElementById('input-longitude').value);

            if (!isNaN(lat) && !isNaN(lng) && lat >= -90 && lat <= 90 && lng >= -180 && lng <= 180) {
                if (markerGudang) markerGudang.setLatLng([lat, lng]);
                if (mapGudang) mapGudang.setView([lat, lng], 17);

                clearTimeout(geocodeTimer);
                geocodeTimer = setTimeout(() => {
                    fetchAddressFromCoords(lat, lng);
                }, 400);
            }
        }

        function gunakanLokasiGps() {
            if (!navigator.geolocation) {
                alert('Browser Anda tidak mendukung fitur geolokasi.');
                return;
            }

            navigator.geolocation.getCurrentPosition(
                (position) => {
                    setKoordinat(position.coords.latitude, position.coords.longitude, true);
                },
                () => {
                    alert('Gagal mengambil lokasi GPS. Pastikan izin lokasi di browser diaktifkan.');
                },
                { enableHighAccuracy: true, timeout: 10000 }
            );
        }
    </script>
@endsection