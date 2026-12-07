
@extends('layouts.app')

@section('title', 'Lokasi Bank Sampah - DESA-SIRKULAR')
@section('page-title', 'Lokasi Bank Sampah')

@section('content')

    @php
        $lokasiPeta = $bankSampah
            ->filter(function ($bank) {
                return is_numeric($bank->latitude)
                    && is_numeric($bank->longitude);
            })
            ->map(function ($bank) {
                return [
                    'id' => $bank->id,
                    'nama' => $bank->nama_bank,
                    'alamat' => $bank->alamat,
                    'latitude' => (float) $bank->latitude,
                    'longitude' => (float) $bank->longitude,
                    'telepon' => $bank->phone,
                    'pengelola' => $bank->pengelola?->name,
                ];
            })
            ->values();
    @endphp

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-lg items-start">

        {{-- 1. PETA INTERAKTIF UNIT BANK SAMPAH --}}
        <section id="panel-peta-bank"
            aria-labelledby="heading-peta-bank"
            class="xl:col-span-7 rounded-2xl bg-surface-container border border-outline-variant overflow-hidden">

            <header class="px-xl sm:px-2xl py-lg border-b border-outline-variant flex flex-wrap items-center justify-between gap-md">

                <div>
                    <h2 id="heading-peta-bank"
                        class="font-headline text-headline-md text-on-surface">
                        Peta Bank Sampah
                    </h2>

                    <p class="mt-xs font-body text-body-sm text-on-surface-variant">
                        Lokasi unit bank sampah aktif di desa Anda.
                    </p>
                </div>

                <span class="inline-flex items-center gap-1.5 px-sm py-0.5 rounded-md bg-success-container text-on-success-container font-title text-label-sm">
                    <span class="w-1.5 h-1.5 rounded-full bg-success"></span>

                    <span>
                        {{ number_format($bankSampah->count(), 0, ',', '.') }} Unit Aktif
                    </span>
                </span>

            </header>

            <div class="p-lg sm:p-xl">

                <div id="map"
                    class="w-full h-[340px] sm:h-[440px] rounded-xl border border-outline-variant bg-surface z-0">
                </div>

                @if ($lokasiPeta->isEmpty())
                    <p class="mt-3 text-xs text-on-surface-variant">
                        Belum ada bank sampah dengan koordinat lokasi yang tersedia.
                    </p>
                @endif

            </div>
        </section>


        {{-- 2. DAFTAR LOKASI UNIT BANK SAMPAH --}}
        <section aria-labelledby="heading-daftar-lokasi"
            class="xl:col-span-5 flex flex-col gap-md">

            <div class="flex items-center justify-between gap-sm">

                <h2 id="heading-daftar-lokasi"
                    class="font-headline text-headline-md text-on-surface">
                    Daftar Lokasi
                </h2>

                <span class="font-body text-label-sm text-on-surface-variant tabular-nums">
                    {{ $bankSampah->count() }} lokasi
                </span>

            </div>


            <div class="flex flex-col gap-md">

                @forelse ($bankSampah as $bank)

                    @php
                        $hasCoords = is_numeric($bank->latitude)
                            && is_numeric($bank->longitude);
                    @endphp

                    <article id="bank-card-{{ $bank->id }}"
                        class="bank-location-card rounded-2xl bg-surface-container border border-outline-variant p-xl flex flex-col gap-md transition-colors">

                        <div class="flex items-start justify-between gap-md">

                            <h3 class="font-headline text-title-md text-on-surface">
                                {{ $bank->nama_bank }}
                            </h3>

                            <span class="inline-flex items-center gap-1.5 px-sm py-0.5 rounded-md bg-success-container text-on-success-container font-title text-label-sm shrink-0">

                                <span class="w-1.5 h-1.5 rounded-full bg-success"></span>

                                <span>Aktif</span>

                            </span>

                        </div>


                        <p class="font-body text-body-sm text-on-surface-variant break-words leading-relaxed">
                            {{ $bank->alamat ?: 'Alamat belum tersedia' }}
                        </p>


                        <div class="pt-md border-t border-outline-variant flex flex-col gap-xs font-body text-body-sm text-on-surface">

                            <div class="flex items-center gap-sm">

                                <i data-lucide="user"
                                    aria-hidden="true"
                                    class="w-4 h-4 text-primary shrink-0">
                                </i>

                                <span class="truncate">
                                    Pengelola:
                                    <strong class="font-title">
                                        {{ $bank->pengelola?->name ?? 'Belum ditentukan' }}
                                    </strong>
                                </span>

                            </div>


                            <div class="flex items-center gap-sm">

                                <i data-lucide="phone"
                                    aria-hidden="true"
                                    class="w-4 h-4 text-primary shrink-0">
                                </i>

                                <span class="tabular-nums">
                                    {{ $bank->phone ?: 'Nomor telepon belum tersedia' }}
                                </span>

                            </div>

                        </div>


                        @if ($hasCoords)

                            <button type="button"
                                onclick="fokusLokasi({{ (float) $bank->latitude }}, {{ (float) $bank->longitude }}, {{ $bank->id }})"
                                class="mt-xs min-h-[42px] w-full inline-flex items-center justify-center gap-xs px-lg py-sm rounded-lg border border-primary bg-primary text-on-primary hover:bg-primary-hover active:scale-[0.99] font-title text-label-md transition-all cursor-pointer">

                                <i data-lucide="map-pin"
                                    aria-hidden="true"
                                    class="w-4 h-4">
                                </i>

                                <span>Lihat di Peta</span>

                            </button>

                        @else

                            <p class="pt-xs font-body text-label-sm text-on-surface-variant">
                                Koordinat lokasi belum tersedia.
                            </p>

                        @endif

                    </article>

                @empty

                    <div class="rounded-2xl bg-surface-container border border-outline-variant p-2xl text-center">

                        <div class="w-11 h-11 rounded-xl bg-surface border border-outline-variant text-on-surface-variant flex items-center justify-center mx-auto mb-md">

                            <i data-lucide="map-pin-off"
                                aria-hidden="true"
                                class="w-5 h-5">
                            </i>

                        </div>

                        <h3 class="font-headline text-title-md text-on-surface">
                            Belum Ada Bank Sampah
                        </h3>

                        <p class="font-body text-body-sm text-on-surface-variant mt-xs">
                            Belum ada unit bank sampah aktif yang terdaftar di desa Anda.
                        </p>

                    </div>

                @endforelse

            </div>

        </section>

    </div>


    {{-- 3. LEAFLET CSS --}}
    <link rel="stylesheet"
        href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css">


    {{-- 4. LEAFLET JAVASCRIPT --}}
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>


    {{-- 5. PETA DAN MARKER --}}
    <script>
        document.addEventListener('DOMContentLoaded', function () {

            // Data lokasi dari database
            const lokasi = @json($lokasiPeta);

            // Elemen peta
            const mapElement = document.getElementById('map');

            if (!mapElement || typeof L === 'undefined') {
                console.error('Leaflet atau elemen peta tidak ditemukan.');
                return;
            }

            // Inisialisasi peta
            const map = L.map('map', {
                scrollWheelZoom: true
            });

            // OpenStreetMap
            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                attribution: '&copy; OpenStreetMap contributors',
                maxZoom: 19
            }).addTo(map);


            // Marker bank sampah
            const markers = [];


            // Membuat marker dari database
            lokasi.forEach(function (bank) {

                const marker = L.marker([
                    bank.latitude,
                    bank.longitude
                ]).addTo(map);


                // Konten popup
                const popup = `
                    <div style="min-width:190px;line-height:1.45">

                        <strong style="font-size:13px">
                            ${escapeHtml(bank.nama)}
                        </strong>

                        <p style="margin:4px 0 0;font-size:12px">
                            ${escapeHtml(bank.alamat || 'Alamat belum tersedia')}
                        </p>

                        <p style="margin:4px 0 0;font-size:12px">
                            Pengelola:
                            ${escapeHtml(bank.pengelola || 'Belum ditentukan')}
                        </p>

                        <p style="margin:2px 0 0;font-size:12px">
                            Telepon:
                            ${escapeHtml(bank.telepon || '-')}
                        </p>

                    </div>
                `;


                marker.bindPopup(popup);


                // Klik marker akan menyorot kartu
                marker.on('click', function () {
                    highlightCard(bank.id);
                });


                markers.push({
                    id: Number(bank.id),
                    marker: marker
                });

            });


            // Mengatur posisi peta berdasarkan seluruh marker
            if (markers.length > 0) {

                const group = L.featureGroup(
                    markers.map(function (item) {
                        return item.marker;
                    })
                );

                map.fitBounds(group.getBounds().pad(0.2));

            } else {

                // Posisi awal jika belum ada koordinat
                map.setView([-7.5666, 110.8167], 12);

            }


            // Fungsi fokus lokasi dari tombol daftar
            window.fokusLokasi = function (lat, lng, bankId = null) {

                map.setView([
                    Number(lat),
                    Number(lng)
                ], 17);


                markers.forEach(function ({ id, marker }) {

                    const posisi = marker.getLatLng();

                    const isMatch =
                        (bankId !== null && id === Number(bankId)) ||
                        (
                            Math.abs(posisi.lat - Number(lat)) < 0.00001 &&
                            Math.abs(posisi.lng - Number(lng)) < 0.00001
                        );

                    if (isMatch) {
                        marker.openPopup();
                    }

                });


                if (bankId !== null) {
                    highlightCard(bankId);
                }


                // Scroll ke peta pada layar mobile
                if (window.innerWidth < 1280) {

                    document.getElementById('panel-peta-bank')
                        ?.scrollIntoView({
                            behavior: 'smooth',
                            block: 'nearest'
                        });

                }

            };


            // Fungsi highlight kartu
            function highlightCard(bankId) {

                document.querySelectorAll('.bank-location-card').forEach(function (card) {

                    card.classList.remove(
                        'border-primary',
                        'bg-primary-container/20'
                    );

                    card.classList.add('border-outline-variant');

                });


                const activeCard = document.getElementById(
                    `bank-card-${bankId}`
                );


                if (activeCard) {

                    activeCard.classList.remove('border-outline-variant');

                    activeCard.classList.add(
                        'border-primary',
                        'bg-primary-container/20'
                    );

                }

            }


            // Escape HTML untuk isi popup
            function escapeHtml(value) {

                return String(value).replace(/[&<>"']/g, function (char) {

                    const entities = {
                        '&': '&amp;',
                        '<': '&lt;',
                        '>': '&gt;',
                        '"': '&quot;',
                        "'": '&#039;'
                    };

                    return entities[char];

                });

            }


            // Inisialisasi icon Lucide
            if (window.lucide) {
                lucide.createIcons();
            }

            // Memperbaiki ukuran peta setelah layout selesai
            setTimeout(function () {
                map.invalidateSize();
            }, 200);

        });
    </script>

@endsection
