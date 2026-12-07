@extends('layouts.petugas')

@section('title', 'Riwayat Penjemputan - DESA-SIRKULAR')
@section('page-title', 'Riwayat Penjemputan')

@section('content')
    <section aria-labelledby="heading-riwayat-penjemputan"
        class="rounded-2xl bg-surface-container border border-outline-variant overflow-hidden">
        <header class="px-xl sm:px-2xl py-lg border-b border-outline-variant flex flex-col lg:flex-row lg:items-center justify-between gap-md">
            <div class="flex flex-wrap items-center gap-xs">
                <button type="button" onclick="filterRiwayat('all', this)"
                    class="rwy-btn min-h-[40px] px-md py-xs rounded-lg border border-primary bg-primary text-on-primary font-title text-label-sm transition-colors cursor-pointer">
                    Semua ({{ $riwayatPenjemputan->count() }})
                </button>
                <button type="button" onclick="filterRiwayat('selesai', this)"
                    class="rwy-btn min-h-[40px] px-md py-xs rounded-lg border border-outline-variant bg-surface text-on-surface hover:border-primary font-title text-label-sm transition-colors cursor-pointer">
                    Selesai ({{ $totalSelesai }})
                </button>
                <button type="button" onclick="filterRiwayat('dibatalkan', this)"
                    class="rwy-btn min-h-[40px] px-md py-xs rounded-lg border border-outline-variant bg-surface text-on-surface hover:border-primary font-title text-label-sm transition-colors cursor-pointer">
                    Gagal / Dibatalkan ({{ $totalGagal }})
                </button>
            </div>

            <div class="relative w-full lg:max-w-xs">
                <label for="search-riwayat" class="sr-only">Cari kode atau jenis sampah</label>
                <i data-lucide="search" aria-hidden="true" class="w-4 h-4 text-on-surface-variant absolute left-3.5 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                <input type="search" id="search-riwayat" oninput="searchRiwayat()"
                    placeholder="Cari kode atau jenis sampah..."
                    class="w-full min-h-[44px] pl-10 pr-md py-sm rounded-lg border border-outline-variant bg-surface font-body text-body-sm text-on-surface placeholder:text-on-surface-variant focus:outline-none focus:border-primary">
            </div>
        </header>

        {{-- Tabel Desktop (Tanpa Scrollbar Horizontal) --}}
        <div class="hidden lg:block">
            <table class="w-full text-left border-collapse">
                <thead class="bg-surface border-b border-outline-variant">
                    <tr class="text-on-surface-variant font-title text-label-sm uppercase tracking-wider">
                        <th scope="col" class="py-md px-xl w-36">Kode</th>
                        <th scope="col" class="py-md px-md w-36">Tanggal</th>
                        <th scope="col" class="py-md px-md">Bank Sampah &amp; Petugas</th>
                        <th scope="col" class="py-md px-md">Jenis Sampah</th>
                        <th scope="col" class="py-md px-md w-40">Status</th>
                        <th scope="col" class="py-md px-xl">Catatan &amp; Bukti</th>
                    </tr>
                </thead>
                <tbody id="riwayat-tbody" class="divide-y divide-outline-variant font-body text-body-sm">
                    @forelse ($riwayatPenjemputan as $item)
                        @php
                            $statusKey = strtolower($item->status);
                            $tanggalTampil = $item->waktu_diambil ?? $item->updated_at;
                        @endphp
                        <tr data-status="{{ $statusKey }}" class="riwayat-item hover:bg-surface/70 transition-colors">
                            <td class="py-md px-xl font-mono text-mono-sm font-semibold text-primary align-top">
                                {{ $item->kode_penjemputan }}
                            </td>
                            <td class="py-md px-md tabular-nums align-top">
                                <div class="flex flex-col">
                                    <span class="font-medium text-on-surface">{{ $tanggalTampil->translatedFormat('d M Y') }}</span>
                                    <span class="font-mono text-mono-sm text-on-surface-variant">{{ $tanggalTampil->format('H:i') }} WIB</span>
                                </div>
                            </td>
                            <td class="py-md px-md align-top">
                                <div class="flex flex-col">
                                    <span class="font-title text-on-surface">{{ $item->bankSampah->nama_bank ?? '-' }}</span>
                                    <span class="text-label-sm text-on-surface-variant">
                                        Petugas: {{ $item->petugas->name ?? '-' }}
                                    </span>
                                </div>
                            </td>
                            <td class="py-md px-md align-top">
                                <div class="flex flex-wrap gap-xs">
                                    @forelse ($item->details as $det)
                                        <span class="inline-flex items-center gap-xs px-sm py-0.5 rounded-md bg-surface border border-outline-variant text-label-sm tabular-nums">
                                            <span>{{ $det->kategoriSampah->nama_kategori ?? '-' }}</span>
                                            <strong class="font-mono text-primary">
                                                ~{{ rtrim(rtrim(number_format($det->perkiraan_berat, 2, '.', ''), '0'), '.') }} {{ $det->kategoriSampah->satuan ?? 'kg' }}
                                            </strong>
                                        </span>
                                    @empty
                                        <span class="text-label-sm text-on-surface-variant">-</span>
                                    @endforelse
                                </div>
                            </td>
                            <td class="py-md px-md align-top">
                                @if ($statusKey === 'selesai')
                                    <span class="inline-flex items-center gap-xs px-sm py-0.5 rounded-md bg-success-container text-on-success-container font-title text-label-sm">
                                        <i data-lucide="check-circle-2" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                        <span>Selesai</span>
                                    </span>
                                @else
                                    <span class="inline-flex items-center gap-xs px-sm py-0.5 rounded-md bg-error-container text-on-error-container font-title text-label-sm">
                                        <i data-lucide="x-circle" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                        <span>Dibatalkan</span>
                                    </span>
                                @endif
                            </td>
                            <td class="py-md px-xl text-on-surface-variant align-top">
                                <div class="flex flex-col xl:flex-row xl:items-center justify-between gap-sm">
                                    <span class="break-words">
                                        {{ $item->catatan ?: ($statusKey === 'selesai' ? 'Diserahkan ke ' . ($item->bankSampah->nama_bank ?? 'Bank Sampah') : 'Pengajuan dibatalkan') }}
                                    </span>

                                    @if ($item->foto_bukti)
                                        <a href="{{ asset('storage/' . $item->foto_bukti) }}" target="_blank" rel="noopener noreferrer"
                                            class="min-h-[36px] inline-flex items-center gap-xs px-sm py-xs rounded-lg border border-outline-variant bg-surface hover:border-primary hover:bg-primary-container/40 font-title text-label-sm text-primary transition-colors shrink-0">
                                            <i data-lucide="image" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                            <span>Foto Bukti</span>
                                        </a>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="py-2xl px-xl text-center text-on-surface-variant font-body text-body-md">
                                Belum ada riwayat penjemputan sampah yang selesai atau dibatalkan.
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        {{-- Daftar Kartu Mobile & Tablet --}}
        <ul class="lg:hidden divide-y divide-outline-variant">
            @forelse ($riwayatPenjemputan as $item)
                @php
                    $statusKey = strtolower($item->status);
                    $tanggalTampil = $item->waktu_diambil ?? $item->updated_at;
                @endphp
                <li data-status="{{ $statusKey }}" class="riwayat-item p-lg flex flex-col gap-sm">
                    <div class="flex items-center justify-between gap-sm">
                        <span class="font-mono text-mono-sm font-semibold text-primary">{{ $item->kode_penjemputan }}</span>
                        @if ($statusKey === 'selesai')
                            <span class="inline-flex items-center gap-xs px-sm py-0.5 rounded-md bg-success-container text-on-success-container font-title text-label-sm">
                                <i data-lucide="check-circle-2" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                <span>Selesai</span>
                            </span>
                        @else
                            <span class="inline-flex items-center gap-xs px-sm py-0.5 rounded-md bg-error-container text-on-error-container font-title text-label-sm">
                                <i data-lucide="x-circle" aria-hidden="true" class="w-3.5 h-3.5"></i>
                                <span>Dibatalkan</span>
                            </span>
                        @endif
                    </div>

                    <div>
                        <p class="font-title text-title-sm text-on-surface">{{ $item->bankSampah->nama_bank ?? '-' }}</p>
                        <p class="font-body text-label-sm text-on-surface-variant">
                            Petugas: {{ $item->petugas->name ?? '-' }} &bull; {{ $tanggalTampil->translatedFormat('d M Y, H:i') }} WIB
                        </p>
                    </div>

                    <div class="flex flex-wrap gap-xs">
                        @forelse ($item->details as $det)
                            <span class="inline-flex items-center gap-xs px-sm py-0.5 rounded-md bg-surface border border-outline-variant text-label-sm tabular-nums">
                                <span>{{ $det->kategoriSampah->nama_kategori ?? '-' }}</span>
                                <strong class="font-mono text-primary">
                                    ~{{ rtrim(rtrim(number_format($det->perkiraan_berat, 2, '.', ''), '0'), '.') }} {{ $det->kategoriSampah->satuan ?? 'kg' }}
                                </strong>
                            </span>
                        @empty
                            <span class="text-label-sm text-on-surface-variant">-</span>
                        @endforelse
                    </div>

                    <p class="font-body text-body-sm text-on-surface-variant break-words">
                        {{ $item->catatan ?: ($statusKey === 'selesai' ? 'Diserahkan ke ' . ($item->bankSampah->nama_bank ?? 'Bank Sampah') : 'Pengajuan dibatalkan') }}
                    </p>

                    @if ($item->foto_bukti)
                        <div class="pt-xs">
                            <a href="{{ asset('storage/' . $item->foto_bukti) }}" target="_blank" rel="noopener noreferrer"
                                class="w-full min-h-[44px] inline-flex items-center justify-center gap-xs px-md py-sm rounded-lg border border-outline-variant bg-surface hover:border-primary font-title text-label-sm text-primary transition-colors">
                                <i data-lucide="image" aria-hidden="true" class="w-4 h-4"></i>
                                <span>Lihat Foto Bukti</span>
                            </a>
                        </div>
                    @endif
                </li>
            @empty
                <li class="p-2xl text-center font-body text-body-sm text-on-surface-variant">
                    Belum ada riwayat penjemputan sampah yang selesai atau dibatalkan.
                </li>
            @endforelse
        </ul>
    </section>

    <script>
        let activeRiwayatFilter = 'all';

        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });

        function filterRiwayat(status, btn) {
            activeRiwayatFilter = status;

            document.querySelectorAll('.rwy-btn').forEach(b => {
                b.classList.remove('border-primary', 'bg-primary', 'text-on-primary');
                b.classList.add('border-outline-variant', 'bg-surface', 'text-on-surface');
            });
            btn.classList.add('border-primary', 'bg-primary', 'text-on-primary');
            btn.classList.remove('border-outline-variant', 'bg-surface', 'text-on-surface');

            applyRiwayatFilter();
        }

        function searchRiwayat() {
            applyRiwayatFilter();
        }

        function applyRiwayatFilter() {
            const q = document.getElementById('search-riwayat').value.toLowerCase();

            document.querySelectorAll('.riwayat-item[data-status]').forEach(el => {
                const matchStatus = (activeRiwayatFilter === 'all' || el.dataset.status === activeRiwayatFilter);
                const matchText   = (!q || el.innerText.toLowerCase().includes(q));
                el.classList.toggle('hidden', !(matchStatus && matchText));
            });
        }
    </script>
@endsection