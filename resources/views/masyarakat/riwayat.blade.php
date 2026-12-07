
@extends('layouts.app')

@section('content')
@php
    $formatRupiah = fn ($nilai) => 'Rp ' . number_format((float) $nilai, 0, ',', '.');

    // Saldo saat ini, lalu hitung saldo historis secara mundur.
    $saldoBerjalan = (float) ($saldoAkhir ?? 0);

    $riwayat = collect($mutasiSaldo ?? [])->map(function ($mutasi) use (&$saldoBerjalan) {
        $nominal = (float) $mutasi->nominal;
        $arah = strtolower($mutasi->arah ?? '');

        $masuk = in_array($arah, ['masuk', 'kredit']);
        $saldoSesudah = $saldoBerjalan;

        // Saldo sebelumnya diperoleh dengan membalik transaksi.
        $saldoSebelum = $masuk
            ? $saldoSesudah - $nominal
            : $saldoSesudah + $nominal;

        $saldoBerjalan = $saldoSebelum;

        return [
            'data' => $mutasi,
            'masuk' => $masuk,
            'saldo_sesudah' => $saldoSesudah,
        ];
    });
@endphp

<div class="space-y-6">

    {{-- HEADER --}}
    <div>
        <p class="text-sm text-on-surface-variant">Masyarakat / Riwayat Transaksi</p>
        <h1 class="mt-1 text-2xl font-bold text-on-surface">
            Riwayat Transaksi
        </h1>
        <p class="mt-1 text-sm text-on-surface-variant">
            Pantau seluruh perubahan saldo dari aktivitas bank sampah.
        </p>
    </div>

    {{-- SALDO --}}
    <div class="rounded-md border border-outline-variant bg-surface-container p-lg shadow-sm">
        <div class="flex flex-wrap items-center justify-between gap-4">
            <div>
                <p class="text-sm text-on-surface-variant">Saldo Saat Ini</p>
                <h2 class="mt-2 font-mono text-3xl font-bold text-primary">
                    {{ $formatRupiah($saldoAkhir ?? 0) }}
                </h2>
                <p class="mt-2 text-xs text-on-surface-variant">
                    Saldo rekening bank sampah Anda
                </p>
            </div>
            <div class="rounded-md bg-primary-container p-4 text-on-primary-container">
                <i data-lucide="wallet" class="h-7 w-7"></i>
            </div>
        </div>
    </div>

    {{-- TABEL RIWAYAT --}}
    <section class="overflow-hidden rounded-md border border-outline-variant bg-surface-container shadow-sm">

        <header class="flex flex-wrap items-center justify-between gap-md border-b border-outline-variant px-xl py-lg">
            <div>
                <h2 class="font-semibold text-on-surface">Semua Mutasi</h2>
                <p class="mt-1 text-xs text-on-surface-variant">
                    {{ $riwayat->count() }} transaksi tercatat
                </p>
            </div>

            <select id="filter-mutasi"
                aria-label="Filter jenis mutasi"
                class="rounded border border-outline-variant bg-surface px-md py-sm text-body-md">
                <option value="all">Semua Mutasi</option>
                <option value="masuk">Setoran Masuk</option>
                <option value="keluar">Penarikan Saldo</option>
            </select>
        </header>

        <div class="overflow-x-auto">
            <table class="w-full border-collapse text-left">
                <thead class="border-b border-outline-variant bg-surface">
                    <tr>
                        <th class="px-lg py-md text-label-md text-on-surface-variant">Tanggal</th>
                        <th class="px-lg py-md text-label-md text-on-surface-variant">Keterangan</th>
                        <th class="px-lg py-md text-label-md text-on-surface-variant">Berat</th>
                        <th class="px-lg py-md text-label-md text-on-surface-variant">Perubahan Saldo</th>
                        <th class="px-lg py-md text-label-md text-on-surface-variant">Saldo Akhir</th>
                    </tr>
                </thead>

                <tbody id="mutasi-tbody" class="divide-y divide-outline-variant">
                    @forelse($riwayat as $item)
                        @php
                            $mutasi = $item['data'];
                            $masuk = $item['masuk'];
                        @endphp

                        <tr data-mutasi="{{ $masuk ? 'masuk' : 'keluar' }}"
                            class="transition hover:bg-surface-container-low">

                            <td class="whitespace-nowrap px-lg py-md text-body-sm tabular-nums">
                                {{ $mutasi->created_at
                                    ? $mutasi->created_at->translatedFormat('d M Y')
                                    : '-' }}
                                <p class="mt-1 text-xs text-on-surface-variant">
                                    {{ $mutasi->created_at?->format('H:i') }}
                                </p>
                            </td>

                            <td class="min-w-48 px-lg py-md">
                                <p class="font-semibold text-on-surface">
                                    {{ $mutasi->keterangan ?: ucfirst($mutasi->jenis ?? 'Transaksi') }}
                                </p>
                                <p class="mt-1 text-xs text-on-surface-variant">
                                    {{ $mutasi->referensi_tipe
                                        ? ucfirst(str_replace('_', ' ', $mutasi->referensi_tipe))
                                        : 'Mutasi saldo' }}
                                    @if($mutasi->referensi_id)
                                        · #{{ $mutasi->referensi_id }}
                                    @endif
                                </p>
                            </td>

                            <td class="whitespace-nowrap px-lg py-md font-mono text-body-sm">
                                {{ $mutasi->berat !== null
                                    ? number_format((float) $mutasi->berat, 2, ',', '.') . ' kg'
                                    : '—' }}
                            </td>

                            <td class="whitespace-nowrap px-lg py-md font-mono font-semibold
                                {{ $masuk ? 'text-on-success-container' : 'text-on-error-container' }}">
                                {{ $masuk ? '+' : '-' }}{{ $formatRupiah($mutasi->nominal) }}
                            </td>

                            <td class="whitespace-nowrap px-lg py-md font-mono text-body-sm">
                                {{ $formatRupiah($item['saldo_sesudah']) }}
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-lg py-16 text-center">
                                <div class="mx-auto flex h-12 w-12 items-center justify-center rounded-full bg-surface">
                                    <i data-lucide="receipt-text"
                                        class="h-6 w-6 text-on-surface-variant"></i>
                                </div>
                                <p class="mt-4 font-semibold text-on-surface">
                                    Belum Ada Transaksi
                                </p>
                                <p class="mt-1 text-sm text-on-surface-variant">
                                    Riwayat perubahan saldo akan muncul di sini.
                                </p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>

        <footer class="border-t border-outline-variant px-lg py-md">
            <p class="text-xs text-on-surface-variant">
                Menampilkan {{ $riwayat->count() }} transaksi terbaru.
            </p>
        </footer>
    </section>
</div>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) lucide.createIcons();

        const filter = document.getElementById('filter-mutasi');

        filter?.addEventListener('change', function () {
            const pilihan = this.value;

            document.querySelectorAll('#mutasi-tbody tr[data-mutasi]').forEach(row => {
                row.classList.toggle(
                    'hidden',
                    pilihan !== 'all' && row.dataset.mutasi !== pilihan
                );
            });
        });
    });
</script>
@endsection
