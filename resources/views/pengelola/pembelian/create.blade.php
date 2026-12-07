@extends('layouts.pengelola')

@section('title', 'Penugasan Pengiriman - DESA-SIRKULAR')
@section('page-title', 'Penugasan Pengiriman')
@section('page-description', 'Pilih petugas pengantar dan tentukan jadwal pengiriman pesanan kepada mitra daur ulang.')

@section('content')
    @php
        $bayar = $pembelian->pembayaranPembelian ?? $pembelian->pembayaran ?? null;
        $lunas = $bayar && $bayar->status === 'paid';
        $metode = strtoupper($bayar->metode_pembayaran ?? $pembelian->metode_pembayaran ?? 'QRIS');
        $namaBank = $pembelian->bankSampah->nama_bank_sampah ?? $pembelian->bankSampah->nama_bank ?? '-';
        $totalBerat = $pembelian->total_berat ?? $pembelian->detailPembelian?->sum('jumlah') ?? 0;
    @endphp

    <!-- Navigasi Kembali -->
    <div class="mb-lg">
        <a href="{{ route('pengelola.pembelian.index') }}"
            class="inline-flex items-center gap-xs font-label text-label-md text-on-surface-variant hover:text-primary">
            <i data-lucide="arrow-left" class="w-4 h-4"></i>
            <span>Kembali ke Daftar Pembelian</span>
        </a>
    </div>

    <!-- Alert Success -->
    @if (session('success'))
        <div role="alert" class="mb-lg p-md rounded-md border border-success/30 bg-success-container text-on-success-container text-body-sm flex items-center gap-sm">
            <i data-lucide="check-circle-2" class="w-4 h-4 text-success shrink-0"></i>
            <span>{{ session('success') }}</span>
        </div>
    @endif

    <!-- Alert Error -->
    @if ($errors->any())
        <div role="alert" class="mb-lg p-md rounded-md border border-error/30 bg-error-container text-on-error-container text-body-sm">
            <strong class="font-label text-label-md block mb-xs">Periksa kembali data berikut:</strong>
            <ul class="list-disc list-inside space-y-xs">
                @foreach ($errors->all() as $error)
                    <li>{{ $error }}</li>
                @endforeach
            </ul>
        </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-lg items-start">
        <!-- Kolom Kiri (5 Kolom): Informasi Pembelian -->
        <section class="lg:col-span-5 bg-surface-container border border-outline-variant rounded-md shadow-sm overflow-hidden">
            <header class="px-xl py-lg border-b border-outline-variant flex items-center justify-between gap-md">
                <div>
                    <span class="font-mono text-mono-sm font-semibold text-primary block">{{ $pembelian->kode_pembelian }}</span>
                    <h2 class="font-headline text-title-lg text-on-surface mt-xs">Informasi Pembelian</h2>
                </div>
                @if ($lunas)
                    <span class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-success-container text-on-success-container font-label text-label-sm">
                        <i data-lucide="check-circle-2" class="w-3.5 h-3.5"></i>
                        <span>Lunas ({{ $metode }})</span>
                    </span>
                @else
                    <span class="inline-flex items-center gap-xs px-sm py-xs rounded-full bg-warning-container text-on-warning-container font-label text-label-sm">
                        <i data-lucide="clock" class="w-3.5 h-3.5"></i>
                        <span>Belum Dibayar</span>
                    </span>
                @endif
            </header>

            <div class="p-xl flex flex-col gap-md">
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-md p-md rounded bg-surface border border-outline-variant text-body-sm">
                    <div>
                        <span class="font-label text-label-sm text-on-surface-variant block">Nama Mitra</span>
                        <strong class="text-on-surface">{{ $pembelian->mitra->name ?? '-' }}</strong>
                        @if ($pembelian->mitra?->email)
                            <span class="block text-on-surface-variant">{{ $pembelian->mitra->email }}</span>
                        @endif
                    </div>
                    <div>
                        <span class="font-label text-label-sm text-on-surface-variant block">Unit Bank Sampah</span>
                        <strong class="text-on-surface">{{ $namaBank }}</strong>
                    </div>
                    <div>
                        <span class="font-label text-label-sm text-on-surface-variant block">Total Berat</span>
                        <span class="font-mono text-mono-sm font-semibold text-on-surface tabular-nums">
                            {{ rtrim(rtrim(number_format((float) $totalBerat, 2, ',', '.'), '0'), ',') }} kg
                        </span>
                    </div>
                    <div>
                        <span class="font-label text-label-sm text-on-surface-variant block">Petugas Saat Ini</span>
                        <span class="font-medium text-on-surface">{{ $pembelian->petugas->name ?? 'Belum ditugaskan' }}</span>
                    </div>
                    <div>
                        <span class="font-label text-label-sm text-on-surface-variant block">Referensi Gateway</span>
                        <span class="font-mono text-mono-sm text-on-surface block">{{ $bayar->gateway_order_id ?? '-' }}</span>
                        @if ($bayar?->gateway_transaction_id)
                            <span class="font-mono text-mono-sm text-on-surface-variant block truncate" title="{{ $bayar->gateway_transaction_id }}">{{ $bayar->gateway_transaction_id }}</span>
                        @endif
                    </div>
                    <div>
                        <span class="font-label text-label-sm text-on-surface-variant block">Waktu Pembayaran</span>
                        <span class="font-medium text-on-surface tabular-nums">
                            {{ $bayar?->paid_at ? \Carbon\Carbon::parse($bayar->paid_at)->translatedFormat('d M Y, H:i') . ' WIB' : '-' }}
                        </span>
                    </div>
                </div>

                <div class="p-lg rounded bg-primary-container/50 border border-primary/20 flex items-center justify-between">
                    <span class="font-label text-label-md text-on-surface-variant">Total Pembelian</span>
                    <span class="font-headline text-headline-md text-primary tabular-nums">
                        Rp {{ number_format((float) $pembelian->total_harga, 0, ',', '.') }}
                    </span>
                </div>

                @if ($pembelian->detailPembelian && $pembelian->detailPembelian->isNotEmpty())
                    <div class="rounded border border-outline-variant overflow-hidden">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-surface border-b border-outline-variant">
                                <tr>
                                    <th class="px-md py-xs font-label text-label-sm text-on-surface-variant">Jenis Sampah</th>
                                    <th class="px-md py-xs font-label text-label-sm text-on-surface-variant text-right">Berat</th>
                                    <th class="px-md py-xs font-label text-label-sm text-on-surface-variant text-right">Subtotal</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-outline-variant bg-surface-container text-body-sm">
                                @foreach ($pembelian->detailPembelian as $det)
                                    <tr>
                                        <td class="px-md py-xs font-medium text-on-surface">{{ $det->kategoriSampah->nama_kategori ?? '-' }}</td>
                                        <td class="px-md py-xs text-right font-mono text-mono-sm tabular-nums">
                                            {{ rtrim(rtrim(number_format((float) $det->jumlah, 2, ',', '.'), '0'), ',') }} {{ $det->kategoriSampah->satuan ?? 'kg' }}
                                        </td>
                                        <td class="px-md py-xs text-right font-mono text-mono-sm font-semibold tabular-nums">
                                            Rp {{ number_format((float) $det->subtotal, 0, ',', '.') }}
                                        </td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                @endif

                @if (!empty($pembelian->bukti_gambar))
                    <div class="p-md rounded bg-surface border border-outline-variant flex flex-col gap-xs">
                        <span class="font-label text-label-sm text-on-surface-variant">Bukti Pembayaran Mitra</span>
                        <a href="{{ asset('storage/' . $pembelian->bukti_gambar) }}" target="_blank" rel="noopener">
                            <img src="{{ asset('storage/' . $pembelian->bukti_gambar) }}" alt="Bukti Pembayaran {{ $pembelian->kode_pembelian }}"
                                class="w-full max-h-48 object-cover rounded border border-outline-variant">
                        </a>
                    </div>
                @endif
            </div>
        </section>

        <!-- Kolom Kanan (7 Kolom): Form Penugasan Pengiriman -->
        <section class="lg:col-span-7 bg-surface-container border border-outline-variant rounded-md shadow-sm overflow-hidden">
            <header class="px-xl py-lg border-b border-outline-variant">
                <h2 class="font-headline text-title-lg text-on-surface">Data Penugasan Pengiriman</h2>
                <p class="font-body text-body-sm text-on-surface-variant">Tentukan petugas dan jadwal pengantaran barang ke lokasi mitra.</p>
            </header>

            <form action="{{ route('pengelola.pembelian.pengiriman.update', ['id' => $pembelian->id]) }}" method="POST" class="p-xl flex flex-col gap-lg">
                @csrf
                @method('PUT')

                <!-- Pilih Petugas -->
                <div class="flex flex-col gap-xs">
                    <label for="select-petugas" class="font-label text-label-md text-on-surface">
                        Petugas Pengiriman <span class="text-error">*</span>
                    </label>
                    <div class="relative">
                        <select id="select-petugas" name="petugas_id" required
                            class="appearance-none w-full rounded border {{ $errors->has('petugas_id') ? 'border-error' : 'border-outline-variant' }} bg-surface px-md py-sm pr-10 text-body-md text-on-surface focus:border-primary focus:ring-primary cursor-pointer">
                            <option value="">-- Pilih Petugas Pengantar --</option>
                            @foreach ($petugas as $orang)
                                <option value="{{ $orang->id }}" {{ (string) old('petugas_id', $pembelian->petugas_id) === (string) $orang->id ? 'selected' : '' }}>
                                    {{ $orang->name }}
                                </option>
                            @endforeach
                        </select>
                        <i data-lucide="chevron-down" class="w-4 h-4 text-on-surface-variant absolute right-3 top-1/2 -translate-y-1/2 pointer-events-none"></i>
                    </div>

                    @error('petugas_id')
                        <span class="font-body text-body-sm text-error">{{ $message }}</span>
                    @enderror

                    @if ($petugas->isEmpty())
                        <div class="mt-xs p-sm rounded bg-error-container text-on-error-container text-body-sm flex items-center gap-xs">
                            <i data-lucide="alert-triangle" class="w-4 h-4 shrink-0"></i>
                            <span>Belum ada Petugas tersedia pada Bank Sampah ini.</span>
                        </div>
                    @endif
                </div>

                <!-- Jadwal Pengiriman -->
                <div class="flex flex-col gap-xs">
                    <label for="input-jadwal-pengiriman" class="font-label text-label-md text-on-surface">
                        Jadwal Pengiriman <span class="text-error">*</span>
                    </label>
                    <input id="input-jadwal-pengiriman" type="datetime-local" name="jadwal_pengiriman" required
                        value="{{ old('jadwal_pengiriman', $pembelian->jadwal_pengiriman ? \Carbon\Carbon::parse($pembelian->jadwal_pengiriman)->format('Y-m-d\TH:i') : '') }}"
                        class="w-full rounded border {{ $errors->has('jadwal_pengiriman') ? 'border-error' : 'border-outline-variant' }} bg-surface px-md py-sm text-body-md text-on-surface focus:border-primary focus:ring-primary">

                    @error('jadwal_pengiriman')
                        <span class="font-body text-body-sm text-error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Catatan Pengiriman -->
                <div class="flex flex-col gap-xs">
                    <label for="input-catatan-pengiriman" class="font-label text-label-md text-on-surface">
                        Catatan Pengiriman <span class="text-on-surface-variant font-normal">(Opsional)</span>
                    </label>
                    <textarea id="input-catatan-pengiriman" name="catatan_pengiriman" rows="4"
                        placeholder="Contoh: Hubungi mitra sebelum pengiriman, bawa timbangan portabel..."
                        class="w-full rounded border {{ $errors->has('catatan_pengiriman') ? 'border-error' : 'border-outline-variant' }} bg-surface px-md py-sm text-body-md text-on-surface focus:border-primary focus:ring-primary">{{ old('catatan_pengiriman', $pembelian->catatan_pengiriman) }}</textarea>

                    @error('catatan_pengiriman')
                        <span class="font-body text-body-sm text-error">{{ $message }}</span>
                    @enderror
                </div>

                <!-- Footer Tombol -->
                <div class="pt-lg border-t border-outline-variant flex flex-wrap items-center justify-between gap-sm">
                    @if ($lunas && in_array($pembelian->status, ['menunggu_persetujuan', 'dibayar'], true))
                        <button type="button" onclick="document.getElementById('modal-tolak-detail').showModal()"
                            class="px-lg py-sm rounded border border-error/30 bg-error-container text-on-error-container hover:border-error font-label text-label-lg">
                            Tolak Pesanan
                        </button>
                    @else
                        <span></span>
                    @endif
                    <div class="flex flex-wrap items-center gap-sm">
                        <a href="{{ route('pengelola.pembelian.index') }}"
                            class="px-lg py-sm rounded border border-outline-variant bg-surface text-on-surface hover:bg-surface-container-low font-label text-label-lg">
                            Batal
                        </a>
                        <button type="submit" {{ $petugas->isEmpty() ? 'disabled' : '' }}
                            class="inline-flex items-center gap-xs px-xl py-sm rounded bg-primary text-on-primary hover:bg-primary-hover disabled:opacity-50 disabled:cursor-not-allowed font-label text-label-lg">
                            <i data-lucide="truck" class="w-4 h-4"></i>
                            <span>Simpan Penugasan</span>
                        </button>
                    </div>
                </div>
            </form>
        </section>
    </div>

    @if ($lunas && in_array($pembelian->status, ['menunggu_persetujuan', 'dibayar'], true))
        <dialog id="modal-tolak-detail" aria-labelledby="modal-tolak-detail-title"
            class="rounded-md border border-outline-variant bg-surface-container text-on-surface p-0 w-[95vw] max-w-lg overflow-hidden shadow-lg backdrop:bg-primary-deep/40">
            <header class="flex items-center justify-between px-lg py-md border-b border-outline-variant">
                <h2 id="modal-tolak-detail-title" class="font-headline text-title-lg text-on-surface">Tolak Pesanan {{ $pembelian->kode_pembelian }}</h2>
                <button type="button" onclick="document.getElementById('modal-tolak-detail').close()" aria-label="Tutup"
                    class="w-8 h-8 rounded inline-flex items-center justify-center text-on-surface-variant hover:bg-surface">
                    <i data-lucide="x" class="w-4 h-4"></i>
                </button>
            </header>
            <form method="POST" action="{{ route('pengelola.pembelian.tolak', $pembelian) }}" class="p-lg flex flex-col gap-md">
                @csrf
                @method('PATCH')
                <p class="font-body text-body-sm text-on-surface-variant">
                    Pembayaran yang sudah lunas tidak akan dihapus dan akan masuk ke proses pengembalian dana (<span class="font-semibold">refund_pending</span>).
                </p>
                <div class="flex flex-col gap-xs">
                    <label for="alasan-penolakan-detail" class="font-label text-label-md text-on-surface">
                        Alasan Penolakan <span class="text-error">*</span>
                    </label>
                    <textarea id="alasan-penolakan-detail" name="alasan_penolakan" rows="3" required minlength="5" maxlength="1000"
                        placeholder="Tuliskan alasan penolakan pesanan..."
                        class="w-full rounded border border-outline-variant bg-surface px-md py-sm text-body-md text-on-surface focus:border-primary focus:ring-primary"></textarea>
                </div>
                <footer class="flex items-center justify-end gap-sm pt-sm border-t border-outline-variant">
                    <button type="button" onclick="document.getElementById('modal-tolak-detail').close()"
                        class="px-md py-sm rounded border border-outline-variant bg-surface text-on-surface font-label text-label-md">
                        Batal
                    </button>
                    <button type="submit" class="px-lg py-sm rounded bg-error text-on-error font-label text-label-md hover:opacity-90">
                        Tolak &amp; Proses Refund
                    </button>
                </footer>
            </form>
        </dialog>
    @endif

    <script>
        document.addEventListener('DOMContentLoaded', () => {
            if (window.lucide) lucide.createIcons();
        });
    </script>
@endsection