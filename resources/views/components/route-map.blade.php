@props([
    'id',
    'title',
    'description',
    'originLabel',
    'originLatitude' => null,
    'originLongitude' => null,
    'destinationLabel',
    'destinationLatitude' => null,
    'destinationLongitude' => null,
    'useDeviceLocation' => false,
])

@php
    $hasOrigin = ! is_null($originLatitude) && ! is_null($originLongitude);
    $hasDestination = ! is_null($destinationLatitude) && ! is_null($destinationLongitude);
@endphp

@once
    <link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css"
        integrity="sha256-p4NxAoJBhIIN+hmNHrzRCf9tD/miZyoHS5obTRR9BMY=" crossorigin="">
@endonce

<section class="bg-surface-container border border-outline-variant rounded-md p-lg flex flex-col gap-md"
    aria-labelledby="{{ $id }}-title">
    <header>
        <h3 id="{{ $id }}-title" class="font-headline text-title-md text-on-surface">{{ $title }}</h3>
        <p class="font-body text-body-sm text-on-surface-variant mt-xs">{{ $description }}</p>
    </header>

    <p class="font-body text-body-sm text-on-surface">
        Asal: <strong>{{ $originLabel }}</strong>
        <span aria-hidden="true">·</span>
        Tujuan: <strong>{{ $destinationLabel }}</strong>
    </p>

    @if ($hasDestination)
        <div
            id="{{ $id }}"
            data-route-map
            data-origin-latitude="{{ $useDeviceLocation ? '' : ($originLatitude ?? '') }}"
            data-origin-longitude="{{ $useDeviceLocation ? '' : ($originLongitude ?? '') }}"
            data-origin-label="{{ $originLabel }}"
            data-destination-latitude="{{ $destinationLatitude }}"
            data-destination-longitude="{{ $destinationLongitude }}"
            data-destination-label="{{ $destinationLabel }}"
            data-use-device-location="{{ $useDeviceLocation ? 'true' : 'false' }}">
            <div id="{{ $id }}-canvas" role="region" aria-label="Peta {{ $originLabel }} dan {{ $destinationLabel }}"
                class="w-full h-72 rounded border border-outline-variant z-0"></div>

            <div class="mt-md flex flex-wrap items-center justify-between gap-md">
                <p data-route-map-status role="status" aria-live="polite"
                    class="font-body text-body-sm text-on-surface-variant min-w-0 flex-1">
                    @if ($useDeviceLocation)
                        Peta siap. Izinkan lokasi perangkat untuk melihat jarak dari petugas.
                    @elseif ($hasOrigin)
                        Memuat peta dan menghitung jarak.
                    @else
                        Koordinat {{ $originLabel }} belum tersedia. Minta pengelola mengatur titik asal untuk menghitung jarak.
                    @endif
                </p>

                @if ($useDeviceLocation)
                    <button type="button" data-route-map-locate
                        class="inline-flex min-h-[44px] items-center justify-center gap-xs px-md py-sm rounded border border-primary/30 bg-primary-container text-primary hover:bg-primary hover:text-on-primary active:opacity-80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary disabled:opacity-60 disabled:cursor-not-allowed font-label text-label-md">
                        Gunakan Lokasi Petugas
                    </button>
                @endif
            </div>

            <div class="mt-sm flex flex-wrap items-center justify-between gap-md border-t border-outline-variant pt-sm">
                <p class="font-body text-body-sm text-on-surface">
                    Jarak garis lurus:
                    <strong data-route-map-distance class="font-mono text-primary tabular-nums">
                        {{ $useDeviceLocation || ! $hasOrigin ? 'Belum dihitung' : 'Menghitung...' }}
                    </strong>
                </p>
                <a data-route-map-navigation
                    href="https://www.google.com/maps/dir/?api=1&destination={{ $destinationLatitude }},{{ $destinationLongitude }}"
                    target="_blank" rel="noopener noreferrer"
                    class="inline-flex min-h-[44px] items-center justify-center px-md py-sm rounded bg-primary text-on-primary hover:bg-primary-hover active:opacity-80 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary font-label text-label-md">
                    Buka Navigasi Jalan
                </a>
            </div>

            <p class="font-body text-body-sm text-on-surface-variant">
                Jarak ini dihitung dari garis lurus antara dua titik, bukan jarak tempuh jalan.
            </p>
        </div>
    @else
        <p role="status" class="p-md rounded border border-warning/30 bg-warning-container text-on-warning-container font-body text-body-sm">
            Koordinat {{ $destinationLabel }} belum tersedia. Atur titik lokasi tujuan untuk menampilkan peta dan menghitung jarak.
        </p>
    @endif
</section>

@once
    <script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"
        integrity="sha256-20nQCchB9co0qIjJZRGuk2/Z9VM+kNiyxNV1lvTlZBo=" crossorigin=""></script>
    <script>
        document.addEventListener('DOMContentLoaded', () => {
            document.querySelectorAll('[data-route-map]').forEach((container) => {
                const status = container.querySelector('[data-route-map-status]');
                const distanceOutput = container.querySelector('[data-route-map-distance]');
                const destinationLatitude = Number(container.dataset.destinationLatitude);
                const destinationLongitude = Number(container.dataset.destinationLongitude);
                const destination = [destinationLatitude, destinationLongitude];
                const destinationLabel = container.dataset.destinationLabel;
                const originLabel = container.dataset.originLabel;
                const useDeviceLocation = container.dataset.useDeviceLocation === 'true';
                const hasOrigin = container.dataset.originLatitude !== ''
                    && container.dataset.originLongitude !== '';
                const navigationLink = container.querySelector('[data-route-map-navigation]');

                if (!window.L) {
                    status.textContent = 'Peta gagal dimuat. Periksa koneksi internet lalu muat ulang halaman.';
                    status.setAttribute('role', 'alert');
                    return;
                }

                const origin = hasOrigin
                    ? [Number(container.dataset.originLatitude), Number(container.dataset.originLongitude)]
                    : null;
                const map = L.map(container.querySelector('[id$="-canvas"]')).setView(origin || destination, 14);
                const tileLayer = L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', {
                    maxZoom: 19,
                    attribution: '&copy; OpenStreetMap contributors'
                }).addTo(map);
                const destinationMarker = L.marker(destination).addTo(map);
                const destinationPopup = document.createElement('span');
                destinationPopup.textContent = destinationLabel;
                destinationMarker.bindPopup(destinationPopup);

                let originMarker = null;
                let routeLine = null;

                const updateNavigationLink = (start) => {
                    const destinationQuery = `${destinationLatitude},${destinationLongitude}`;
                    const originQuery = start ? `&origin=${start[0]},${start[1]}` : '';

                    navigationLink.href = `https://www.google.com/maps/dir/?api=1${originQuery}&destination=${destinationQuery}`;
                };

                const updateRoute = (start) => {
                    if (originMarker) {
                        originMarker.setLatLng(start);
                    } else {
                        originMarker = L.marker(start).addTo(map);
                    }

                    const originPopup = document.createElement('span');
                    originPopup.textContent = originLabel;
                    originMarker.bindPopup(originPopup);

                    if (routeLine) {
                        routeLine.setLatLngs([start, destination]);
                    } else {
                        routeLine = L.polyline([start, destination], {
                            color: '#194B3A',
                            weight: 4
                        }).addTo(map);
                    }

                    map.fitBounds(L.latLngBounds([start, destination]), { padding: [24, 24], maxZoom: 16 });
                    distanceOutput.textContent = `${new Intl.NumberFormat('id-ID', {
                        maximumFractionDigits: 2,
                        minimumFractionDigits: 2
                    }).format(calculateStraightLineDistance(start, destination))} km`;
                    updateNavigationLink(start);
                };

                const locateButton = container.querySelector('[data-route-map-locate]');

                if (origin) {
                    updateRoute(origin);
                    status.textContent = 'Peta rute siap. Garis menunjukkan jarak lurus antara asal dan tujuan.';
                } else {
                    map.setView(destination, 15);
                    updateNavigationLink(null);
                }

                tileLayer.on('tileerror', () => {
                    status.textContent = 'Peta dasar tidak dapat dimuat. Periksa koneksi internet Anda.';
                    status.setAttribute('role', 'alert');
                });

                tileLayer.on('load', () => {
                    if (!origin && !useDeviceLocation) {
                        status.textContent = 'Peta tujuan siap. Koordinat asal belum tersedia untuk menghitung jarak.';
                    }
                });

                if (locateButton) {
                    locateButton.addEventListener('click', () => {
                        if (!navigator.geolocation) {
                            status.textContent = 'Perangkat ini tidak mendukung akses lokasi.';
                            status.setAttribute('role', 'alert');
                            return;
                        }

                        locateButton.disabled = true;
                        status.textContent = 'Meminta izin lokasi perangkat petugas...';
                        status.setAttribute('role', 'status');

                        navigator.geolocation.getCurrentPosition(
                            (position) => {
                                const currentLocation = [
                                    position.coords.latitude,
                                    position.coords.longitude
                                ];

                                updateRoute(currentLocation);
                                status.textContent = 'Lokasi petugas ditemukan. Jarak dihitung di perangkat ini.';
                                locateButton.disabled = false;
                            },
                            (error) => {
                                const messages = {
                                    1: 'Izin lokasi ditolak. Aktifkan izin lokasi untuk menghitung jarak.',
                                    2: 'Lokasi perangkat tidak tersedia. Coba lagi di area dengan sinyal GPS.',
                                    3: 'Permintaan lokasi habis waktu. Coba lagi.'
                                };

                                status.textContent = messages[error.code] || 'Lokasi tidak dapat diambil. Coba lagi.';
                                status.setAttribute('role', 'alert');
                                locateButton.disabled = false;
                            },
                            { enableHighAccuracy: true, timeout: 10000 }
                        );
                    });
                }
            });
        });

        function calculateStraightLineDistance(start, end) {
            const earthRadiusKm = 6371;
            const toRadians = (degrees) => degrees * Math.PI / 180;
            const latitudeDifference = toRadians(end[0] - start[0]);
            const longitudeDifference = toRadians(end[1] - start[1]);
            const haversine = Math.sin(latitudeDifference / 2) ** 2
                + Math.cos(toRadians(start[0])) * Math.cos(toRadians(end[0]))
                * Math.sin(longitudeDifference / 2) ** 2;

            return earthRadiusKm * 2 * Math.asin(Math.sqrt(Math.min(1, haversine)));
        }
    </script>
@endonce
