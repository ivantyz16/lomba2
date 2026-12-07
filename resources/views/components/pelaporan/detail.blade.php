@php($routePrefix = $routePrefix ?? $role.'.pelaporan')

<div class="flex flex-wrap items-center justify-between gap-md">
    <a href="{{ route($routePrefix.'.index') }}"
        class="inline-flex min-h-11 items-center gap-sm px-md py-sm rounded border border-outline-variant bg-surface-container text-on-surface hover:bg-surface font-label text-label-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
        <i data-lucide="arrow-left" aria-hidden="true" class="w-4 h-4"></i>
        <span>Kembali ke Daftar</span>
    </a>
    <div class="flex items-center gap-sm">
        <span class="font-label text-label-md text-on-surface-variant">Status saat ini</span>
        @include('components.pelaporan.status-badge', [
            'status' => $laporan->status,
            'label' => \Illuminate\Support\Str::headline(str_replace('-', ' ', $laporan->status)),
        ])
    </div>
</div>

<div class="grid grid-cols-1 lg:grid-cols-12 gap-xl items-start">
    <div class="lg:col-span-8 flex flex-col gap-xl">
        <section class="bg-surface-container border border-outline-variant rounded-md shadow-sm overflow-hidden">
            <header class="p-xl border-b border-outline-variant flex flex-col gap-sm sm:flex-row sm:items-start sm:justify-between">
                <div>
                    <span class="font-mono text-mono-sm font-semibold text-primary">{{ $laporan->kode_laporan }}</span>
                    <h2 class="font-headline text-title-lg text-on-surface mt-xs">{{ $laporan->judul }}</h2>
                    <p class="font-body text-body-sm text-on-surface-variant mt-xs">
                        Diajukan pada {{ $laporan->created_at->translatedFormat('d F Y, H:i') }}
                    </p>
                </div>
                <span class="inline-flex items-center gap-xs px-sm py-xs rounded bg-surface border border-outline-variant font-label text-label-sm text-on-surface-variant self-start">
                    <i data-lucide="tag" aria-hidden="true" class="w-3.5 h-3.5"></i>
                    {{ $laporan->kategori }}
                </span>
            </header>

            <div class="p-xl grid grid-cols-1 sm:grid-cols-2 gap-lg">
                @if (! empty($adminView))
                    <div class="flex flex-col gap-xs">
                        <span class="font-label text-label-sm text-on-surface-variant">Pelapor</span>
                        <span class="font-body text-body-md text-on-surface">{{ $laporan->pelapor?->name ?? '-' }}</span>
                    </div>
                @endif
                <div class="flex flex-col gap-xs">
                    <span class="font-label text-label-sm text-on-surface-variant">Pihak yang Dilaporkan</span>
                    <span class="font-body text-body-md text-on-surface">{{ $laporan->terlapor?->name ?? '-' }}</span>
                </div>
            </div>
        </section>

        <section class="bg-surface-container border border-outline-variant rounded-md shadow-sm p-xl flex flex-col gap-md">
            <h3 class="font-headline text-title-md text-on-surface">Kronologi Kejadian</h3>
            <p class="font-body text-body-md text-on-surface-variant leading-relaxed whitespace-pre-line">{{ $laporan->kronologi }}</p>
        </section>

        <section class="bg-surface-container border border-outline-variant rounded-md shadow-sm p-xl flex flex-col gap-md">
            <div class="flex items-center justify-between gap-md">
                <h3 class="font-headline text-title-md text-on-surface">Bukti Pendukung</h3>
                <span class="font-label text-label-sm text-on-surface-variant">{{ $laporan->bukti->count() }} berkas</span>
            </div>
            <ul class="grid grid-cols-1 sm:grid-cols-2 gap-md">
                @forelse ($laporan->bukti as $bukti)
                    @php($gambar = $bukti->isGambar())
                    @php($pratinjau = route($routePrefix.'.bukti-pratinjau', [$laporan->kode_laporan, $bukti->id]))
                    <li class="flex flex-col rounded border border-outline-variant bg-surface overflow-hidden">
                        @if ($gambar)
                            <a href="{{ $pratinjau }}" target="_blank" rel="noopener"
                                class="block bg-surface-container-low focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                                <img src="{{ $pratinjau }}" alt="Pratinjau bukti {{ $bukti->keterangan ?: basename($bukti->file) }}"
                                    width="640" height="360" loading="lazy" class="w-full h-40 object-cover">
                            </a>
                        @endif
                        <div class="flex items-center gap-sm px-md py-sm">
                            <i data-lucide="{{ $gambar ? 'image' : 'file-text' }}" aria-hidden="true" class="w-4 h-4 text-primary shrink-0"></i>
                            <span class="font-body text-body-sm text-on-surface truncate min-w-0">{{ $bukti->keterangan ?: basename($bukti->file) }}</span>
                            <a href="{{ route($routePrefix.'.bukti', [$laporan->kode_laporan, $bukti->id]) }}"
                                class="ml-auto shrink-0 font-label text-label-sm text-primary hover:underline">Unduh</a>
                        </div>
                    </li>
                @empty
                    <li class="font-body text-body-sm text-on-surface-variant sm:col-span-2">Tidak ada bukti yang dilampirkan.</li>
                @endforelse
            </ul>
        </section>

        @if ($laporan->keputusan || $laporan->hasil_pemeriksaan)
            <section class="bg-surface-container border border-outline-variant rounded-md shadow-sm p-xl flex flex-col gap-md">
                <h3 class="font-headline text-title-md text-on-surface">Hasil Penanganan</h3>
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-md">
                    <div class="flex flex-col gap-xs">
                        <dt class="font-label text-label-sm text-on-surface-variant">Keputusan</dt>
                        <dd class="font-body text-body-md text-on-surface">
                            {{ $laporan->keputusan ? \Illuminate\Support\Str::headline(str_replace('_', ' ', $laporan->keputusan)) : '-' }}
                        </dd>
                    </div>
                    <div class="flex flex-col gap-xs">
                        <dt class="font-label text-label-sm text-on-surface-variant">Ditangani oleh</dt>
                        <dd class="font-body text-body-md text-on-surface">{{ $laporan->ditanganiOleh?->name ?? '-' }}</dd>
                    </div>
                    <div class="flex flex-col gap-xs">
                        <dt class="font-label text-label-sm text-on-surface-variant">Tanggal selesai</dt>
                        <dd class="font-body text-body-md text-on-surface">
                            {{ $laporan->tanggal_selesai?->translatedFormat('d F Y, H:i') ?? '-' }}
                        </dd>
                    </div>
                </dl>
                @if ($laporan->hasil_pemeriksaan)
                    <p class="font-body text-body-md text-on-surface-variant leading-relaxed whitespace-pre-line">{{ $laporan->hasil_pemeriksaan }}</p>
                @endif
            </section>
        @endif
    </div>

    <div class="lg:col-span-4 flex flex-col gap-xl">
        <section class="bg-surface-container border border-outline-variant rounded-md shadow-sm p-xl flex flex-col gap-md">
            <h3 class="font-headline text-title-md text-on-surface">Informasi Pihak Dilaporkan</h3>
            <dl class="flex flex-col gap-md">
                @if (! empty($adminView))
                    <div class="flex flex-col gap-xs">
                        <dt class="font-label text-label-sm text-on-surface-variant">Pihak yang Melapor</dt>
                        <dd class="font-body text-body-sm text-on-surface">{{ $laporan->pelapor?->name ?? '-' }} ({{ $laporan->pelapor?->role_label ?? '-' }})</dd>
                    </div>
                @endif
                <div class="flex flex-col gap-xs">
                    <dt class="font-label text-label-sm text-on-surface-variant">Nama</dt>
                    <dd class="font-body text-body-sm text-on-surface">{{ $laporan->terlapor?->name ?? '-' }}</dd>
                </div>
                <div class="flex flex-col gap-xs">
                    <dt class="font-label text-label-sm text-on-surface-variant">Jenis</dt>
                    <dd class="font-body text-body-sm text-on-surface">{{ $laporan->terlapor?->role_label ?? '-' }}</dd>
                </div>
                <div class="flex flex-col gap-xs">
                    <dt class="font-label text-label-sm text-on-surface-variant">Lokasi</dt>
                    <dd class="font-body text-body-sm text-on-surface">{{ $laporan->terlapor?->address ?? '-' }}</dd>
                </div>
                <div class="flex flex-col gap-xs">
                    <dt class="font-label text-label-sm text-on-surface-variant">Kontak</dt>
                    <dd class="font-body text-body-sm text-on-surface">{{ $laporan->terlapor?->phone ?? '-' }}</dd>
                </div>
            </dl>
        </section>

        <section class="bg-surface-container border border-outline-variant rounded-md shadow-sm p-xl flex flex-col gap-md">
            <h3 class="font-headline text-title-md text-on-surface">Riwayat Perkembangan Laporan</h3>
            <ol class="flex flex-col">
                @forelse ($laporan->riwayat as $riwayat)
                    <li class="flex gap-md pb-lg last:pb-0">
                        <div class="flex flex-col items-center">
                            <span class="w-3 h-3 rounded-full {{ $loop->last ? 'bg-primary' : 'bg-outline' }} shrink-0 mt-1"></span>
                            @if (! $loop->last)
                                <span class="w-px flex-1 bg-outline-variant mt-xs"></span>
                            @endif
                        </div>
                        <div class="flex flex-col gap-xs min-w-0">
                            <div class="flex flex-wrap items-center gap-sm">
                                <span class="font-label text-label-md text-on-surface">{{ \Illuminate\Support\Str::headline(str_replace('-', ' ', $riwayat->status_baru)) }}</span>
                                <span class="font-mono text-mono-sm text-on-surface-variant">{{ $riwayat->created_at->translatedFormat('d M Y, H:i') }}</span>
                            </div>
                            @if ($riwayat->user)
                                <span class="font-body text-body-sm text-on-surface-variant">Dicatat oleh {{ $riwayat->user->name }}</span>
                            @endif
                            @if ($riwayat->catatan)
                                <p class="font-body text-body-sm text-on-surface-variant leading-relaxed">{{ $riwayat->catatan }}</p>
                            @endif
                        </div>
                    </li>
                @empty
                    <li class="font-body text-body-sm text-on-surface-variant">Belum ada riwayat perkembangan.</li>
                @endforelse
            </ol>
        </section>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) lucide.createIcons();
    });
</script>
