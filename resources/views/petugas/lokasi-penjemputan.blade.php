@extends('layouts.petugas')

@section('title', 'Lokasi Penjemputan - DESA-SIRKULAR')
@section('page-title', 'Lokasi Penjemputan')
@section('page-description', 'Peta titik lokasi dan urutan rute penjemputan sampah warga.')

@section('content')
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="" />

    <style>
        #route-map .leaflet-control-attribution {
            font-size: 10px;
            background: rgba(255, 255, 255, 0.9);
            padding: 2px 6px;
            border-top-left-radius: 6px;
        }
        #route-map .leaflet-control-zoom {
            border: 1px solid var(--color-outline-variant, #d1ddd7) !important;
            border-radius: 10px !important;
            overflow: hidden;
            box-shadow: none !important;
        }
        #route-map .leaflet-control-zoom a {
            color: #194B3A !important;
            background-color: #ffffff !important;
            width: 34px !important;
            height: 34px !important;
            line-height: 34px !important;
        }
    </style>

    <div class="grid grid-cols-1 xl:grid-cols-12 gap-lg items-start">
        {{-- Kolom Kiri: Peta Titik Penjemputan --}}
        <section aria-labelledby="heading-peta-rute"
            class="xl:col-span-7 rounded-2xl bg-surface-container border border-outline-variant overflow-hidden xl:sticky xl:top-lg">
            <header class="px-xl sm:px-2xl py-lg border-b border-outline-variant flex flex-wrap items-center justify-between gap-md">
                <div>
                    <h2 id="heading-peta-rute" class="font-headline text-headline-md text-on-surface">
                        Peta Titik Penjemputan Aktif
                    </h2>
                    <p class="font-body text-body-sm text-on-surface-variant">
                        Klik pin pada peta atau kartu lokasi untuk fokus ke titik penjemputan.
                    </p>
                </div>
                <span class="px-sm py-0.5 rounded-md bg-primary-container border border-outline-variant text-primary font-title text-label-sm tabular-nums shrink-0">
                    {{ $lokasis->count() }} Titik Rute
                </span>
            </header>

            <div class="p-lg sm:p-xl bg-surface flex flex-col gap-md">
                <div class="rounded-xl border border-outline-variant overflow-hidden bg-surface">
                    <div id="route-map" class="w-full h-80 sm:h-[420px] z-0"></div>
                </div>

                <div class="flex flex-wrap items-center justify-between gap-sm text-body-sm text-on-surface-variant">
                    <div class="flex flex-wrap items-center gap-md">
                        <span class="inline-flex items-center gap-xs font-title text-label-sm text-on-surface">
                            <span class="w-3 h-3 rounded-full bg-warning inline-block border border-primary"></span>
                            <span>Dijadwalkan</span>
                        </span>
                        <span class="inline-flex items-center gap-xs font-title text-label-sm text-on-surface">
                            <span class="w-3 h-3 rounded-full bg-primary inline-block border border-warning"></span>
                            <span>Dalam Perjalanan</span>
                        </span>
                    </div>

                    <button type="button" onclick="fitAllMarkers()"
                        class="min-h-[40px] inline-flex items-center justify-center gap-xs px-md py-xs rounded-lg border border-outline-variant bg-surface-container hover:border-primary hover:bg-primary-container/40 font-title text-label-sm text-primary transition-colors cursor-pointer">
                        <i data-lucide="maximize-2" aria-hidden="true" class="w-3.5 h-3.5"></i>
                        <span>Tampilkan Semua Titik</span>
                    </button>
                </div>
            </div>
        </section>

        {{-- Kolom Kanan: Daftar Kartu Lokasi --}}
        <section aria-label="Daftar urutan titik penjemputan" class="xl:col-span-5 flex flex-col gap-md">
            @forelse ($lokasis as $index => $item)
                @php
                    $statusKey = strtolower($item->status);
                    $hasCoords = !is_null($item->latitude) && !is_null($item->longitude);
                @endphp
                <article id="lokasi-card-{{ $item->id }}"
                    onclick="{{ $hasCoords ? 'focusLocation(' . $item->id . ')' : '' }}"
                    class="lokasi-card rounded-2xl bg-surface-container border border-outline-variant p-xl flex flex-col gap-md transition-colors {{ $hasCoords ? 'cursor-pointer hover:border-primary' : '' }}">
                    <div class="flex items-center justify-between gap-sm">
                        <div class="flex items-center gap-sm min-w-0">
                            <span class="w-7 h-7 rounded-lg bg-primary text-on-primary font-mono text-mono-sm font-semibold inline-flex items-center justify-center tabular-nums shrink-0">
                                {{ $index + 1 }}
                            </span>
                            <span class="font-mono text-mono-sm font-semibold text-primary truncate">
                                {{ $item->kode_penjemputan }}
                            </span>
                        </div>

                        @if ($statusKey === 'dalam_perjalanan')
                            <span class="px-sm py-0.5 rounded-md bg-accent-container text-on-accent-container font-title text-label-sm shrink-0">
                                Dalam Perjalanan
                            </span>
                        @else
                            <span class="px-sm py-0.5 rounded-md bg-warning-container text-on-warning-container font-title text-label-sm shrink-0">
                                Dijadwalkan
                            </span>
                        @endif
                    </div>

                    <div>
                        <h3 class="font-headline text-title-md text-on-surface">
                            {{ $item->masyarakat->name ?? '-' }}
                        </h3>
                        <p class="font-body text-body-sm text-on-surface-variant break-words mt-xs">
                            {{ $item->alamat_penjemputan }}
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-xs">
                        @foreach ($item->details as $det)
                            <span class="inline-flex items-center gap-xs px-sm py-0.5 rounded-md bg-surface border border-outline-variant text-label-sm tabular-nums">
                                <span>{{ $det->kategoriSampah->nama_kategori ?? '-' }}</span>
                                <strong class="font-mono text-primary">
                                    ~{{ rtrim(rtrim(number_format($det->perkiraan_berat, 2, '.', ''), '0'), '.') }} {{ $det->kategoriSampah->satuan ?? 'kg' }}
                                </strong>
                            </span>
                        @endforeach
                    </div>

                    <div class="flex flex-wrap items-center justify-between gap-sm pt-md border-t border-outline-variant text-body-sm">
                        <div class="flex flex-col gap-0.5">
                            <span class="font-mono text-mono-sm text-on-surface-variant tabular-nums">
                                Telp: {{ $item->masyarakat->phone ?? '-' }}
                            </span>
                            <span class="text-body-sm text-on-surface tabular-nums">
                                Jadwal: {{ $item->jadwal_penjemputan->translatedFormat('d M Y') }} &bull; {{ $item->jadwal_penjemputan->format('H:i') }} WIB
                            </span>
                        </div>

                        @if ($hasCoords)
                            <a href="https://www.google.com/maps/dir/?api=1&destination={{ $item->latitude }},{{ $item->longitude }}"
                                target="_blank" rel="noopener noreferrer" onclick="event.stopPropagation()"
                                class="min-h-[40px] inline-flex items-center justify-center gap-xs px-md py-xs rounded-lg border border-primary bg-primary text-on-primary hover:bg-primary-hover font-title text-label-sm transition-colors shrink-0">
                                <i data-lucide="navigation" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                <span>Navigasi</span>
                            </a>
                        @else
                            <span class="px-sm py-1 rounded-md bg-surface border border-outline-variant font-title text-label-sm text-on-surface-variant">
                                Tanpa Titik GPS
                            </span>
                        @endif
                    </div>
                </article>
            @empty
                <article class="rounded-2xl bg-surface-container border border-outline-variant p-2xl text-center flex flex-col items-center gap-sm">
                    <div class="w-11 h-11 rounded-xl bg-surface border border-outline-variant flex items-center justify-center text-on-surface-variant">
                        <i data-lucide="map-pin-off" aria-hidden="true" class="w-5 h-5"></i>
                    </div>
                    <h3 class="font-headline text-title-md text-on-surface">Tidak ada titik penjemputan aktif</h3>
                    <p class="font-body text-body-sm text-on-surface-variant">
                        Semua tugas penjemputan Anda sudah selesai atau belum ada penugasan baru.
                    </p>
                </article>
            @endforelse
        </section>
    </div>

    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>

    <script>
        const mapPoints = @json($mapPoints);
        let routeMap = null;
        const markersById = {};
        let boundsGroup = null;

        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();

            const defaultCenter = mapPoints.length
                ? [mapPoints[0].lat, mapPoints[0].lng]
                : [-7.5965000, 110.9508000];

            routeMap = L.map('route-map').setView(defaultCenter, 15);

            L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                maxZoom: 19,
                attribution: '&copy; OpenStreetMap contributors'
            }).addTo(routeMap);

            if (mapPoints.length > 0) {
                const latLngs = [];
                boundsGroup = L.featureGroup();

                mapPoints.forEach((pt) => {
                    const isOtw = pt.status === 'dalam_perjalanan';
                    const bg    = isOtw ? '#194B3A' : '#F4C735';
                    const fg    = isOtw ? '#FFFFFF' : '#194B3A';
                    const bdr   = isOtw ? '#F4C735' : '#194B3A';

                    const pinIcon = L.divIcon({
                        className: 'custom-route-pin',
                        html: `<div style="width:32px;height:32px;background:${bg};color:${fg};border:3px solid ${bdr};border-radius:50%;display:flex;align-items:center;justify-content:center;font-weight:700;font-size:12px;box-shadow:0 2px 6px rgba(0,0,0,0.3);">${pt.urutan}</div>`,
                        iconSize: [32, 32],
                        iconAnchor: [16, 16]
                    });

                    const marker = L.marker([pt.lat, pt.lng], { icon: pinIcon }).addTo(routeMap);
                    marker.bindPopup(`
                        <div style="min-width:190px;">
                            <strong style="color:#194B3A;">${pt.kode} &bull; ${pt.warga}</strong><br>
                            <span style="font-size:12px;color:#53625A;">${pt.alamat}</span><br>
                            <span style="font-size:12px;">${pt.sampah}</span><br>
                            <span style="font-size:11px;font-weight:600;">Jadwal: ${pt.jadwal}</span>
                        </div>
                    `);

                    marker.on('click', () => highlightCard(pt.id));

                    markersById[pt.id] = marker;
                    boundsGroup.addLayer(marker);
                    latLngs.push([pt.lat, pt.lng]);
                });

                if (latLngs.length > 1) {
                    L.polyline(latLngs, {
                        color: '#194B3A',
                        weight: 3,
                        dashArray: '6, 6'
                    }).addTo(routeMap);
                }

                fitAllMarkers();
            }
        });

        function highlightCard(id) {
            document.querySelectorAll('.lokasi-card').forEach((card) => {
                card.classList.remove('border-primary', 'bg-primary-container/20');
                card.classList.add('border-outline-variant', 'bg-surface-container');
            });

            const activeCard = document.getElementById(`lokasi-card-${id}`);
            if (activeCard) {
                activeCard.classList.remove('border-outline-variant', 'bg-surface-container');
                activeCard.classList.add('border-primary', 'bg-primary-container/20');
            }
        }

        function focusLocation(id) {
            const marker = markersById[id];
            if (!marker || !routeMap) return;

            highlightCard(id);
            routeMap.setView(marker.getLatLng(), 17);
            marker.openPopup();

            if (window.innerWidth < 1280) {
                document.getElementById('route-map')?.scrollIntoView({ behavior: 'smooth', block: 'center' });
            }
        }

        function fitAllMarkers() {
            if (boundsGroup && routeMap && Object.keys(markersById).length > 0) {
                routeMap.fitBounds(boundsGroup.getBounds(), { padding: [40, 40], maxZoom: 16 });
            }
        }
    </script>
@endsection