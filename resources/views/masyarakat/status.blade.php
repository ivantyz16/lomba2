
@extends('layouts.app')

@section('content')
@php
    $statusClass = function ($status) {
        $status = strtolower(str_replace([' ', '-'], '_', $status ?? ''));

        return match ($status) {
            'menunggu', 'pending', 'diajukan', 'menunggu_verifikasi',
            'menunggu_persetujuan' => 'bg-warning-container text-on-warning-container',

            'diproses', 'diproses_pengelola', 'dalam_perjalanan',
            'dijadwalkan', 'dalam_proses' => 'bg-accent-container text-on-accent-container',

            'selesai', 'diterima', 'disetujui', 'berhasil' =>
                'bg-success-container text-on-success-container',

            'ditolak', 'dibatalkan', 'gagal' =>
                'bg-error-container text-on-error-container',

            default => 'bg-surface-container-high text-on-surface-variant',
        };
    };

    $statusFilter = function ($status) {
        $status = strtolower(str_replace([' ', '-'], '_', $status ?? ''));

        return match ($status) {
            'menunggu', 'pending', 'diajukan', 'menunggu_verifikasi',
            'menunggu_persetujuan' => 'Menunggu',

            'diproses', 'diproses_pengelola', 'dalam_perjalanan',
            'dijadwalkan', 'dalam_proses' => 'Diproses',

            'selesai', 'diterima', 'disetujui', 'berhasil' => 'Selesai',

            'ditolak', 'dibatalkan', 'gagal' => 'Ditolak',

            default => 'Lainnya',
        };
    };
@endphp

<div class="space-y-6">

    {{-- HEADER --}}
    <div>
        <p class="text-sm text-on-surface-variant">
            Masyarakat / Status Pengajuan
        </p>

        <h1 class="mt-1 text-2xl font-bold text-on-surface">
            Status Pengajuan
        </h1>

        <p class="mt-1 text-sm text-on-surface-variant">
            Pantau perkembangan pengajuan setoran dan penjemputan sampah Anda.
        </p>
    </div>

    {{-- RINGKASAN --}}
    <div class="grid grid-cols-2 gap-3 lg:grid-cols-4">

        @foreach([
            ['label' => 'Total Pengajuan', 'status' => 'all', 'icon' => 'clipboard-list'],
            ['label' => 'Menunggu', 'status' => 'Menunggu', 'icon' => 'clock'],
            ['label' => 'Diproses', 'status' => 'Diproses', 'icon' => 'refresh-cw'],
            ['label' => 'Selesai', 'status' => 'Selesai', 'icon' => 'check-circle'],
        ] as $card)
            <button type="button"
                onclick="filterStatus('{{ $card['status'] }}', this)"
                class="rounded-md border border-outline-variant bg-surface-container p-md text-left shadow-sm transition hover:bg-surface-container-low">

                <div class="flex items-center justify-between gap-2">
                    <span class="text-xs text-on-surface-variant">
                        {{ $card['label'] }}
                    </span>

                    <i data-lucide="{{ $card['icon'] }}"
                        class="h-5 w-5 text-primary"></i>
                </div>

                <p class="mt-3 text-2xl font-bold text-on-surface">
                    @if($card['status'] === 'all')
                        {{ $pengajuan->count() }}
                    @else
                        {{ $pengajuan->filter(fn($item) => $statusFilter($item['status']) === $card['status'])->count() }}
                    @endif
                </p>
            </button>
        @endforeach

    </div>

    {{-- TABEL PENGAJUAN --}}
    <section class="overflow-hidden rounded-md border border-outline-variant bg-surface-container shadow-sm">

        <header class="flex flex-wrap items-center justify-between gap-md border-b border-outline-variant px-xl py-lg">

            <div class="flex flex-wrap items-center gap-xs">
                <button type="button"
                    onclick="filterStatus('all', this)"
                    class="status-btn rounded-full bg-primary px-md py-xs font-label text-label-md text-on-primary">
                    Semua
                </button>

                <button type="button"
                    onclick="filterStatus('Menunggu', this)"
                    class="status-btn rounded-full border border-outline-variant bg-surface px-md py-xs font-label text-label-md text-on-surface">
                    Menunggu
                </button>

                <button type="button"
                    onclick="filterStatus('Diproses', this)"
                    class="status-btn rounded-full border border-outline-variant bg-surface px-md py-xs font-label text-label-md text-on-surface">
                    Diproses
                </button>

                <button type="button"
                    onclick="filterStatus('Selesai', this)"
                    class="status-btn rounded-full border border-outline-variant bg-surface px-md py-xs font-label text-label-md text-on-surface">
                    Selesai
                </button>

                <button type="button"
                    onclick="filterStatus('Ditolak', this)"
                    class="status-btn rounded-full border border-outline-variant bg-surface px-md py-xs font-label text-label-md text-on-surface">
                    Ditolak
                </button>
            </div>

            <span class="text-xs text-on-surface-variant">
                {{ $pengajuan->count() }} pengajuan
            </span>

        </header>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">

                <thead class="border-b border-outline-variant bg-surface">
                    <tr>
                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">
                            Kode
                        </th>

                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">
                            Layanan
                        </th>

                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">
                            Jenis Sampah
                        </th>

                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">
                            Tanggal
                        </th>

                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">
                            Status
                        </th>

                        <th class="px-lg py-md font-label text-label-md text-on-surface-variant">
                            Keterangan
                        </th>
                    </tr>
                </thead>

                <tbody id="status-tbody" class="divide-y divide-outline-variant">

                    @forelse($pengajuan as $item)
                        @php
                            $status = $statusFilter($item['status']);
                        @endphp

                        <tr data-status="{{ $status }}"
                            class="transition hover:bg-surface-container-low">

                            <td class="whitespace-nowrap px-lg py-md font-mono text-body-sm text-on-surface-variant">
                                {{ $item['kode'] }}
                            </td>

                            <td class="whitespace-nowrap px-lg py-md font-semibold text-on-surface">
                                {{ $item['layanan'] }}
                            </td>

                            <td class="min-w-48 px-lg py-md text-body-sm text-on-surface">
                                {{ $item['jenis_sampah'] }}
                            </td>

                            <td class="whitespace-nowrap px-lg py-md text-body-sm tabular-nums">
                                {{ $item['tanggal']
                                    ? \Carbon\Carbon::parse($item['tanggal'])->translatedFormat('d M Y')
                                    : '-' }}
                            </td>

                            <td class="whitespace-nowrap px-lg py-md">
                                <span class="inline-flex rounded-full px-sm py-xs font-label text-label-sm {{ $statusClass($item['status']) }}">
                                    {{ ucfirst(str_replace('_', ' ', $item['status'] ?? 'Tidak diketahui')) }}
                                </span>
                            </td>

                            <td class="min-w-48 px-lg py-md text-body-sm text-on-surface-variant">
                                {{ $item['keterangan'] }}
                            </td>

                        </tr>

                    @empty
                        <tr>
                            <td colspan="6" class="px-lg py-16 text-center">

                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-surface">
                                    <i data-lucide="clipboard-list"
                                        class="h-6 w-6 text-on-surface-variant"></i>
                                </div>

                                <p class="mt-4 font-semibold text-on-surface">
                                    Belum Ada Pengajuan
                                </p>

                                <p class="mt-1 text-sm text-on-surface-variant">
                                    Pengajuan setoran dan penjemputan Anda akan muncul di sini.
                                </p>

                            </td>
                        </tr>
                    @endforelse

                </tbody>
            </table>
        </div>

    </section>

</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) lucide.createIcons();
    });

    function filterStatus(status, btn) {
        document.querySelectorAll('.status-btn').forEach(button => {
            button.classList.remove('bg-primary', 'text-on-primary');
            button.classList.add(
                'border',
                'border-outline-variant',
                'bg-surface',
                'text-on-surface'
            );
        });

        if (btn) {
            btn.classList.add('bg-primary', 'text-on-primary');
            btn.classList.remove(
                'border',
                'border-outline-variant',
                'bg-surface',
                'text-on-surface'
            );
        }

        document.querySelectorAll('#status-tbody tr[data-status]').forEach(row => {
            row.classList.toggle(
                'hidden',
                status !== 'all' && row.dataset.status !== status
            );
        });
    }
</script>
@endsection
