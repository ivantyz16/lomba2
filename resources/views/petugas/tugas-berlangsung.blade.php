@extends('layouts.petugas')

@section('title', 'Tugas Berlangsung - DESA-SIRKULAR')
@section('page-title', 'Tugas Berlangsung')

@section('content')
    @if ($errors->any())
        <div role="alert" class="rounded-2xl border border-error/40 bg-error-container p-lg text-body-sm text-on-error-container">
            <ul class="list-disc pl-lg space-y-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    {{-- PILIHAN CEPAT JIKA PETUGAS MEMILIKI BEBERAPA TUGAS AKTIF --}}
    @if ($daftarAktif->count() > 1)
        <section aria-label="Pilihan tugas aktif"
            class="rounded-2xl bg-surface-container border border-outline-variant p-lg flex flex-wrap items-center justify-between gap-md">
            <div class="flex items-center gap-sm">
                <div class="w-9 h-9 rounded-lg bg-primary-container border border-outline-variant text-primary flex items-center justify-center shrink-0">
                    <i data-lucide="layers" aria-hidden="true" class="w-4 h-4"></i>
                </div>
                <span class="font-title text-label-md text-on-surface">Tugas Aktif Anda ({{ $daftarAktif->count() }})</span>
            </div>
            <div class="flex flex-wrap items-center gap-xs">
                @foreach ($daftarAktif as $item)
                    @php $isCurrent = $tugasAktif && $tugasAktif->id === $item->id; @endphp
                    <a href="{{ route('petugas.berlangsung.index', $item->id) }}"
                        class="min-h-[38px] inline-flex items-center px-md py-xs rounded-lg font-mono text-mono-sm transition-colors {{ $isCurrent ? 'border border-primary bg-primary text-on-primary font-semibold' : 'border border-outline-variant bg-surface text-on-surface hover:border-primary' }}">
                        {{ $item->kode_penjemputan }} &bull; {{ \Illuminate\Support\Str::limit($item->masyarakat->name ?? '-', 14) }}
                    </a>
                @endforeach
            </div>
        </section>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-lg items-start">
        {{-- KOLOM KIRI: DETAIL TUGAS AKTIF --}}
        <div class="lg:col-span-7 flex flex-col gap-lg">
            @if ($tugasAktif)
                @php
                    $statusKey = strtolower($tugasAktif->status);
                    $isHeadingToBank = $tugasAktif->tahap_penjemputan === 'ke_bank_sampah';
                    $destinationLabel = $isHeadingToBank
                        ? ($tugasAktif->bankSampah?->nama_bank ?: 'Bank Sampah')
                        : 'Lokasi Masyarakat';
                    $destinationLatitude = $isHeadingToBank
                        ? $tugasAktif->bankSampah?->latitude
                        : $tugasAktif->latitude;
                    $destinationLongitude = $isHeadingToBank
                        ? $tugasAktif->bankSampah?->longitude
                        : $tugasAktif->longitude;
                    $hasDestinationCoords = !is_null($destinationLatitude) && !is_null($destinationLongitude);
                @endphp

                <section aria-labelledby="heading-tugas-aktif"
                    class="rounded-2xl bg-surface-container border border-outline-variant p-xl sm:p-2xl flex flex-col gap-lg">
                    <header class="flex flex-wrap items-center justify-between gap-md pb-lg border-b border-outline-variant">
                        <div class="min-w-0">
                            <span class="font-mono text-mono-sm font-semibold text-primary block truncate">
                                {{ $tugasAktif->kode_penjemputan }}
                            </span>
                            <h2 id="heading-tugas-aktif" class="font-headline text-headline-md text-on-surface mt-xs truncate">
                                {{ $tugasAktif->masyarakat->name ?? '-' }}
                            </h2>
                        </div>

                        @if ($statusKey === 'dijadwalkan')
                            <span class="px-md py-1 rounded-md bg-warning-container text-on-warning-container font-title text-label-sm shrink-0">
                                Dijadwalkan
                            </span>
                        @elseif ($statusKey === 'dalam_perjalanan')
                            <span class="px-md py-1 rounded-md bg-accent-container text-on-accent-container font-title text-label-sm shrink-0">
                                {{ $isHeadingToBank ? 'Menuju Bank Sampah' : 'Menuju Masyarakat' }}
                            </span>
                        @elseif ($statusKey === 'selesai')
                            <span class="px-md py-1 rounded-md bg-success-container text-on-success-container font-title text-label-sm shrink-0">
                                Selesai
                            </span>
                        @else
                            <span class="px-md py-1 rounded-md bg-error-container text-on-error-container font-title text-label-sm shrink-0">
                                Dibatalkan / Gagal
                            </span>
                        @endif
                    </header>

                    <dl class="grid grid-cols-1 sm:grid-cols-2 gap-md text-body-sm">
                        <div class="p-md rounded-xl border border-outline-variant bg-surface">
                            <dt class="font-title text-label-sm text-on-surface-variant">Alamat Penjemputan</dt>
                            <dd class="font-title text-on-surface mt-xs break-words">{{ $tugasAktif->alamat_penjemputan }}</dd>
                        </div>

                        <div class="p-md rounded-xl border border-outline-variant bg-surface">
                            <dt class="font-title text-label-sm text-on-surface-variant">Jadwal Penjemputan</dt>
                            <dd class="font-title tabular-nums text-on-surface mt-xs">
                                {{ $tugasAktif->jadwal_penjemputan->translatedFormat('d M Y') }} &bull; {{ $tugasAktif->jadwal_penjemputan->format('H:i') }} WIB
                            </dd>
                        </div>

                        <div class="p-md rounded-xl border border-outline-variant bg-surface">
                            <dt class="font-title text-label-sm text-on-surface-variant">Bank Sampah Tujuan</dt>
                            <dd class="font-title text-on-surface mt-xs">{{ $tugasAktif->bankSampah->nama_bank ?? '-' }}</dd>
                        </div>

                        <div class="p-md rounded-xl border border-outline-variant bg-surface">
                            <dt class="font-title text-label-sm text-on-surface-variant">Kontak Masyarakat</dt>
                            <dd class="font-mono text-mono-sm font-semibold text-on-surface tabular-nums mt-xs">
                                {{ $tugasAktif->masyarakat->phone ?? '-' }}
                            </dd>
                        </div>
                    </dl>

                    {{-- Rincian Kategori Sampah --}}
                    <div class="flex flex-col gap-xs">
                        <span class="font-title text-label-md text-on-surface">Rincian Sampah yang Dijemput</span>
                        <ul class="divide-y divide-outline-variant rounded-xl border border-outline-variant bg-surface overflow-hidden">
                            @forelse ($tugasAktif->details as $det)
                                <li class="px-md py-sm flex items-center justify-between gap-md text-body-sm">
                                    <span class="font-title text-on-surface">{{ $det->kategoriSampah->nama_kategori ?? '-' }}</span>
                                    <span class="font-mono text-mono-sm font-semibold text-primary tabular-nums shrink-0">
                                        ~{{ rtrim(rtrim(number_format($det->perkiraan_berat, 2, '.', ''), '0'), '.') }} {{ $det->kategoriSampah->satuan ?? 'kg' }}
                                    </span>
                                </li>
                            @empty
                                <li class="px-md py-sm text-body-sm text-on-surface-variant">Tidak ada rincian kategori sampah.</li>
                            @endforelse
                        </ul>
                    </div>

                    {{-- Peta Titik Lokasi Penjemputan --}}
                    @if ($hasDestinationCoords)
                        <x-route-map
                            id="pickup-route-map"
                            :title="$isHeadingToBank ? 'Jarak Petugas ke Bank Sampah' : 'Jarak Petugas ke Lokasi Masyarakat'"
                            :description="$isHeadingToBank ? 'Sampah sudah dijemput. Ikuti rute menuju Bank Sampah tujuan.' : 'Lokasi perangkat hanya dipakai untuk menghitung jarak di layar ini dan tidak disimpan.'"
                            origin-label="Lokasi Petugas"
                            :destination-label="$destinationLabel"
                            :destination-latitude="$destinationLatitude"
                            :destination-longitude="$destinationLongitude"
                            use-device-location
                        />
                    @else
                        <p role="status" class="p-md rounded-xl border border-warning/40 bg-warning-container text-on-warning-container font-body text-body-sm">
                            Koordinat {{ $destinationLabel }} belum tersedia. Minta pengelola memperbarui titik lokasi tujuan agar peta dan jarak dapat ditampilkan.
                        </p>
                    @endif

                    @if ($statusKey === 'dalam_perjalanan' && !$isHeadingToBank)
                        <section class="p-lg rounded-xl border border-primary/30 bg-primary-container/40 flex flex-col gap-sm">
                            <p class="font-body text-body-sm text-on-surface">
                                Setelah sampah dijemput dari masyarakat, lanjutkan peta ke tujuan Bank Sampah.
                            </p>
                            <form action="{{ route('petugas.berlangsung.ke-bank', $tugasAktif->id) }}" method="POST">
                                @csrf
                                @method('PATCH')
                                <button type="submit"
                                    class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-xs rounded-lg border border-primary bg-primary text-on-primary hover:bg-primary-hover active:scale-[0.99] px-lg py-sm text-center font-title text-label-md transition-all cursor-pointer">
                                    <i data-lucide="arrow-right-circle" aria-hidden="true" class="w-4 h-4"></i>
                                    <span>Sampah Sudah Dijemput, Lanjut ke Bank Sampah</span>
                                </button>
                            </form>
                        </section>
                    @endif

                    {{-- Foto Bukti Kedatangan --}}
                    @if ($tugasAktif->foto_bukti)
                        <div class="flex flex-col gap-xs p-md rounded-xl border border-outline-variant bg-surface">
                            <span class="font-title text-label-md text-on-surface">Foto Bukti Tiba di Bank Sampah</span>
                            <a href="{{ asset('storage/' . $tugasAktif->foto_bukti) }}" target="_blank" rel="noopener noreferrer">
                                <img src="{{ asset('storage/' . $tugasAktif->foto_bukti) }}" alt="Foto bukti sampah tiba di Bank Sampah"
                                    class="w-full h-44 object-cover rounded-lg border border-outline-variant hover:opacity-90 transition-opacity">
                            </a>
                        </div>
                    @endif

                    <div class="p-md rounded-xl border border-outline-variant bg-surface text-body-sm text-on-surface-variant">
                        <strong class="font-title text-on-surface">Catatan:</strong>
                        {{ $tugasAktif->catatan ?: 'Penimbangan berat aktual, penetapan harga, dan pembaruan saldo nasabah dilakukan oleh Pengelola setelah sampah tiba di Bank Sampah.' }}
                    </div>

                    {{-- Tombol Aksi Status Tugas --}}
                    @if (in_array($statusKey, ['dijadwalkan', 'dalam_perjalanan']))
                        <div class="flex flex-col sm:flex-row flex-wrap items-stretch sm:items-center gap-sm pt-md border-t border-outline-variant">
                            @if ($statusKey === 'dijadwalkan')
                                <form action="{{ route('petugas.berlangsung.update-status', $tugasAktif->id) }}" method="POST">
                                    @csrf
                                    @method('PATCH')
                                    <input type="hidden" name="status" value="dalam_perjalanan">
                                    <button type="submit"
                                        class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-xs px-lg py-sm rounded-lg border border-primary bg-primary text-on-primary hover:bg-primary-hover active:scale-[0.99] font-title text-label-md transition-all cursor-pointer">
                                        <i data-lucide="navigation" aria-hidden="true" class="w-4 h-4"></i>
                                        <span>Mulai Penjemputan</span>
                                    </button>
                                </form>
                            @endif

                            @if ($statusKey === 'dalam_perjalanan' && $isHeadingToBank)
                                <button type="button" onclick="document.getElementById('modal-bukti-tiba').showModal()"
                                    class="min-h-[44px] inline-flex items-center justify-center gap-xs px-lg py-sm rounded-lg bg-accent text-on-accent hover:opacity-90 font-title text-label-md transition-opacity cursor-pointer">
                                    <i data-lucide="camera" aria-hidden="true" class="w-4 h-4"></i>
                                    <span>{{ $tugasAktif->foto_bukti ? 'Perbarui Foto Bukti' : 'Simpan Foto Tiba di Bank Sampah' }}</span>
                                </button>

                                @if ($tugasAktif->foto_bukti)
                                    <form action="{{ route('petugas.berlangsung.update-status', $tugasAktif->id) }}" method="POST">
                                        @csrf
                                        @method('PATCH')
                                        <input type="hidden" name="status" value="selesai">
                                        <button type="submit"
                                            class="w-full sm:w-auto min-h-[44px] inline-flex items-center justify-center gap-xs px-lg py-sm rounded-lg bg-success text-on-success hover:opacity-90 font-title text-label-md transition-opacity cursor-pointer">
                                            <i data-lucide="check" aria-hidden="true" class="w-4 h-4"></i>
                                            <span>Konfirmasi Tugas Selesai</span>
                                        </button>
                                    </form>
                                @endif
                            @endif

                            <button type="button" onclick="document.getElementById('modal-gagal').showModal()"
                                class="min-h-[44px] inline-flex items-center justify-center gap-xs px-lg py-sm rounded-lg border border-error/30 bg-error-container text-on-error-container hover:opacity-90 font-title text-label-md transition-opacity cursor-pointer">
                                <i data-lucide="x-circle" aria-hidden="true" class="w-4 h-4"></i>
                                <span>Tandai Gagal</span>
                            </button>
                        </div>
                    @endif
                </section>
            @else
                <section class="rounded-2xl bg-surface-container border border-outline-variant p-2xl text-center flex flex-col items-center gap-md">
                    <div class="w-12 h-12 rounded-2xl bg-primary-container border border-outline-variant text-primary flex items-center justify-center">
                        <i data-lucide="truck" aria-hidden="true" class="w-6 h-6"></i>
                    </div>
                    <div class="flex flex-col gap-xs max-w-md">
                        <h2 class="font-headline text-title-lg text-on-surface">Tidak Ada Tugas Berlangsung</h2>
                        <p class="font-body text-body-sm text-on-surface-variant">
                            Saat ini belum ada tugas penjemputan aktif yang ditugaskan kepada Anda. Periksa halaman Daftar Tugas untuk melihat jadwal penjemputan.
                        </p>
                    </div>
                    <a href="{{ route('petugas.daftar-tugas') }}"
                        class="min-h-[44px] inline-flex items-center justify-center gap-xs px-lg py-sm rounded-lg border border-primary bg-primary text-on-primary hover:bg-primary-hover font-title text-label-md transition-colors">
                        <i data-lucide="clipboard-list" aria-hidden="true" class="w-4 h-4"></i>
                        <span>Lihat Daftar Tugas</span>
                    </a>
                </section>
            @endif
        </div>

        {{-- KOLOM KANAN: ALUR TUGAS PENGANGKUTAN --}}
        <aside aria-labelledby="heading-alur-tugas"
            class="lg:col-span-5 rounded-2xl bg-surface-container border border-outline-variant p-xl sm:p-2xl flex flex-col gap-md">
            <h2 id="heading-alur-tugas" class="font-headline text-title-lg text-on-surface">
                Alur Tugas Pengangkutan
            </h2>
            @php
                $currentStep = 1;
                if ($tugasAktif) {
                    $st = strtolower($tugasAktif->status);
                    $currentStep = match ($st) {
                        'dijadwalkan'      => 2,
                        'dalam_perjalanan' => $tugasAktif->tahap_penjemputan === 'ke_bank_sampah' ? 5 : 4,
                        'selesai'          => 6,
                        default            => 2,
                    };
                }
            @endphp
            <ol class="flex flex-col gap-md font-body text-body-sm text-on-surface-variant">
                <li class="flex items-start gap-sm">
                    <span class="w-7 h-7 rounded-lg bg-primary text-on-primary font-title text-label-sm flex items-center justify-center shrink-0">1</span>
                    <span><strong class="font-title text-on-surface">Petugas mengambil tugas:</strong> Pengajuan dari Bank Sampah Anda masuk ke daftar tugas.</span>
                </li>
                <li class="flex items-start gap-sm">
                    <span class="w-7 h-7 rounded-lg {{ $currentStep >= 2 ? 'bg-primary text-on-primary' : 'bg-surface border border-outline-variant text-on-surface-variant' }} font-title text-label-sm flex items-center justify-center shrink-0">2</span>
                    <span><strong class="font-title text-on-surface">Petugas memeriksa tugas:</strong> Periksa nama masyarakat, alamat, titik peta, dan jadwal.</span>
                </li>
                <li class="flex items-start gap-sm">
                    <span class="w-7 h-7 rounded-lg {{ $currentStep >= 3 ? 'bg-accent text-on-accent font-bold' : 'bg-surface border border-outline-variant text-on-surface-variant' }} font-title text-label-sm flex items-center justify-center shrink-0">3</span>
                    <span><strong class="font-title text-on-surface">Memulai penjemputan:</strong> Tekan Mulai Penjemputan sehingga status berubah menjadi Dalam Perjalanan.</span>
                </li>
                <li class="flex items-start gap-sm">
                    <span class="w-7 h-7 rounded-lg {{ $currentStep >= 4 ? 'bg-primary text-on-primary' : 'bg-surface border border-outline-variant text-on-surface-variant' }} font-title text-label-sm flex items-center justify-center shrink-0">4</span>
                    <span><strong class="font-title text-on-surface">Mengambil sampah:</strong> Datang ke lokasi warga, ambil sampah terpilah, lalu lanjutkan peta ke Bank Sampah.</span>
                </li>
                <li class="flex items-start gap-sm">
                    <span class="w-7 h-7 rounded-lg {{ $currentStep >= 5 ? 'bg-primary text-on-primary' : 'bg-surface border border-outline-variant text-on-surface-variant' }} font-title text-label-sm flex items-center justify-center shrink-0">5</span>
                    <span><strong class="font-title text-on-surface">Menuju Bank Sampah:</strong> Setelah menjemput sampah, ikuti peta ke Bank Sampah tujuan. Serahkan sampah kepada Pengelola dan simpan foto bukti kedatangan.</span>
                </li>
                <li class="flex items-start gap-sm">
                    <span class="w-7 h-7 rounded-lg {{ $currentStep >= 6 ? 'bg-success text-on-success' : 'bg-surface border border-outline-variant text-on-surface-variant' }} font-title text-label-sm flex items-center justify-center shrink-0">6</span>
                    <span><strong class="font-title text-on-surface">Konfirmasi selesai:</strong> Setelah Pengelola menerima sampah, konfirmasi tugas selesai. Pengelola melanjutkan penimbangan dan pencatatan setoran.</span>
                </li>
            </ol>
        </aside>
    </div>

    @if ($tugasAktif)
        {{-- MODAL FOTO BUKTI KEDATANGAN --}}
        <dialog id="modal-bukti-tiba" aria-labelledby="modal-bukti-tiba-title"
            class="rounded-2xl border border-outline-variant bg-surface-container text-on-surface p-0 w-[95vw] max-w-md overflow-hidden backdrop:bg-on-surface/40">
            <header class="flex items-center justify-between px-xl py-lg border-b border-outline-variant">
                <div class="flex items-center gap-sm">
                    <span class="px-sm py-0.5 rounded-md bg-primary-container font-mono text-mono-sm font-semibold text-primary">{{ $tugasAktif->kode_penjemputan }}</span>
                    <h2 id="modal-bukti-tiba-title" class="font-headline text-title-lg text-on-surface">Simpan Foto Kedatangan</h2>
                </div>
                <button type="button" onclick="document.getElementById('modal-bukti-tiba').close()" aria-label="Tutup"
                    class="w-10 h-10 rounded-lg inline-flex items-center justify-center text-on-surface-variant hover:bg-surface cursor-pointer">
                    <i data-lucide="x" aria-hidden="true" class="w-4 h-4"></i>
                </button>
            </header>

            <form action="{{ route('petugas.berlangsung.update-status', $tugasAktif->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PATCH')
                <input type="hidden" name="status" value="dalam_perjalanan">

                <div class="p-xl flex flex-col gap-md">
                    <p class="font-body text-body-sm text-on-surface-variant">
                        Simpan foto setelah sampah tiba dan diserahkan kepada Pengelola. Status tugas tetap Dalam Perjalanan sampai Anda mengonfirmasi penyelesaian.
                    </p>

                    <div class="flex flex-col gap-xs">
                        <label for="input-foto-berlangsung" class="font-title text-label-md text-on-surface">
                            Foto Bukti Kedatangan <span class="text-error">*</span>
                        </label>
                        <input id="input-foto-berlangsung" name="foto_bukti" type="file" accept="image/*" capture="environment" required
                            onchange="previewFotoBerlangsung(this)"
                            class="block w-full text-body-sm text-on-surface file:mr-md file:py-sm file:px-md file:rounded-lg file:border-0 file:bg-primary-container file:text-primary file:font-title file:text-label-sm border border-outline-variant rounded-lg bg-surface p-xs">
                    </div>

                    <div id="preview-berlangsung-wrap" class="hidden flex-col gap-xs">
                        <span class="font-title text-label-sm text-on-surface-variant">Pratinjau Foto</span>
                        <img id="preview-berlangsung-img" src="" alt="Pratinjau foto"
                            class="w-full h-44 object-cover rounded-xl border border-outline-variant">
                    </div>
                </div>

                <footer class="flex items-center justify-end gap-sm px-xl py-lg border-t border-outline-variant bg-surface">
                    <button type="button" onclick="document.getElementById('modal-bukti-tiba').close()"
                        class="min-h-[44px] px-lg py-sm rounded-lg border border-outline-variant bg-surface-container font-title text-label-md cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="min-h-[44px] px-lg py-sm rounded-lg bg-success text-on-success hover:opacity-90 font-title text-label-md cursor-pointer">
                        Simpan Foto
                    </button>
                </footer>
            </form>
        </dialog>

        {{-- MODAL ALASAN PENJEMPUTAN GAGAL --}}
        <dialog id="modal-gagal" aria-labelledby="modal-gagal-title"
            class="rounded-2xl border border-outline-variant bg-surface-container text-on-surface p-0 w-[95vw] max-w-md overflow-hidden backdrop:bg-on-surface/40">
            <header class="flex items-center justify-between px-xl py-lg border-b border-outline-variant">
                <h2 id="modal-gagal-title" class="font-headline text-title-lg text-on-surface">Konfirmasi Penjemputan Gagal</h2>
                <button type="button" onclick="document.getElementById('modal-gagal').close()" aria-label="Tutup"
                    class="w-10 h-10 rounded-lg inline-flex items-center justify-center text-on-surface-variant hover:bg-surface cursor-pointer">
                    <i data-lucide="x" aria-hidden="true" class="w-4 h-4"></i>
                </button>
            </header>

            <form action="{{ route('petugas.berlangsung.gagal', $tugasAktif->id) }}" method="POST">
                @csrf
                @method('PATCH')

                <div class="p-xl flex flex-col gap-md">
                    <div class="flex flex-col gap-xs">
                        <label for="select-alasan-gagal" class="font-title text-label-md text-on-surface">Alasan Penjemputan Gagal</label>
                        <select id="select-alasan-gagal" name="alasan_gagal" required
                            class="min-h-[44px] rounded-lg border border-outline-variant bg-surface px-md py-sm font-body text-body-sm text-on-surface focus:outline-none focus:border-primary">
                            <option value="Rumah warga tutup / tidak ada di tempat">Rumah warga tutup / tidak ada di tempat</option>
                            <option value="Alamat tidak ditemukan">Alamat tidak ditemukan</option>
                            <option value="Sampah belum siap diangkut">Sampah belum siap diangkut</option>
                            <option value="Akses jalan tidak dapat dilalui armada">Akses jalan tidak dapat dilalui armada</option>
                        </select>
                    </div>

                    <div class="flex flex-col gap-xs">
                        <label for="catatan-gagal" class="font-title text-label-md text-on-surface">Keterangan Tambahan (Opsional)</label>
                        <textarea id="catatan-gagal" name="catatan_tambahan" rows="2"
                            placeholder="Tuliskan keterangan singkat di lapangan..."
                            class="rounded-lg border border-outline-variant bg-surface p-md font-body text-body-sm text-on-surface focus:outline-none focus:border-primary"></textarea>
                    </div>
                </div>

                <footer class="flex items-center justify-end gap-sm px-xl py-lg border-t border-outline-variant bg-surface">
                    <button type="button" onclick="document.getElementById('modal-gagal').close()"
                        class="min-h-[44px] px-lg py-sm rounded-lg border border-outline-variant bg-surface-container font-title text-label-md cursor-pointer">
                        Batal
                    </button>
                    <button type="submit"
                        class="min-h-[44px] px-lg py-sm rounded-lg bg-error text-on-error hover:opacity-90 font-title text-label-md cursor-pointer">
                        Simpan Status Gagal
                    </button>
                </footer>
            </form>
        </dialog>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });

        function previewFotoBerlangsung(input) {
            const wrap = document.getElementById('preview-berlangsung-wrap');
            const img  = document.getElementById('preview-berlangsung-img');

            if (input.files && input.files[0]) {
                const reader = new FileReader();
                reader.onload = function (e) {
                    img.src = e.target.result;
                    wrap.classList.remove('hidden');
                    wrap.classList.add('flex');
                };
                reader.readAsDataURL(input.files[0]);
            } else {
                wrap.classList.add('hidden');
                wrap.classList.remove('flex');
            }
        }
    </script>
@endsection