@extends('layouts.admin')

@section('title', 'Detail Pengembalian Dana — DESA-SIRKULAR')
@section('page-title', 'Detail Pengembalian Dana')
@section('page-description', 'Periksa rincian penolakan pesanan, proses refund manual, dan riwayat audit transaksi.')

@section('content')
  @php
    $pembelian = $refund->pembelian;
    $pembayaran = $refund->pembayaranPembelian;
  @endphp

  <div class="flex flex-col gap-6">
    <div>
      <a href="{{ route('admin.refund.index') }}"
        class="inline-flex items-center gap-2 px-4 py-2 rounded-full bg-surface-container ring-1 ring-outline-variant text-sm font-semibold text-on-surface hover:bg-surface transition">
        <i data-lucide="arrow-left" class="w-4 h-4"></i>
        <span>Kembali ke Monitoring Refund</span>
      </a>
    </div>

    @if ($errors->any())
      <div role="alert" class="rounded-2xl border border-error/30 bg-error-container px-5 py-4 text-on-error-container text-sm">
        <ul class="list-disc list-inside space-y-1">
          @foreach ($errors->all() as $error)
            <li>{{ $error }}</li>
          @endforeach
        </ul>
      </div>
    @endif

    <div class="grid grid-cols-1 lg:grid-cols-12 gap-6 items-start">
      <!-- Kolom Kiri: Rincian Transaksi & Penolakan -->
      <section class="lg:col-span-6 reveal-up card-edge rounded-3xl p-6 flex flex-col gap-5">
        <header class="border-b border-outline-variant/60 pb-4 flex items-center justify-between gap-3">
          <div>
            <span class="font-mono text-xs text-primary font-semibold">{{ $pembelian->kode_pembelian }}</span>
            <h2 class="font-display font-bold text-xl text-on-surface mt-0.5">Rincian Transaksi &amp; Penolakan</h2>
          </div>
          <span class="inline-flex items-center px-3 py-1 rounded-full bg-error-container text-on-error-container font-semibold text-xs">
            {{ $pembayaran->statusLabel() }}
          </span>
        </header>

        <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 p-4 rounded-2xl bg-surface border border-outline-variant/60 text-sm">
          <div>
            <dt class="text-xs text-on-surface-variant">Mitra</dt>
            <dd class="font-semibold text-on-surface mt-0.5">{{ $pembelian->mitra->name ?? '-' }}</dd>
          </div>
          <div>
            <dt class="text-xs text-on-surface-variant">Bank Sampah</dt>
            <dd class="font-semibold text-on-surface mt-0.5">{{ $pembelian->bankSampah->nama_bank ?? '-' }}</dd>
          </div>
          <div>
            <dt class="text-xs text-on-surface-variant">Order ID Gateway</dt>
            <dd class="font-mono text-xs text-on-surface mt-0.5">{{ $pembayaran->gateway_order_id ?? '-' }}</dd>
          </div>
          <div>
            <dt class="text-xs text-on-surface-variant">Nominal Pembayaran Awal</dt>
            <dd class="font-mono font-bold text-primary mt-0.5 tabular-nums">Rp {{ number_format((float) $pembayaran->nominal, 0, ',', '.') }}</dd>
          </div>
          <div>
            <dt class="text-xs text-on-surface-variant">Ditolak Oleh</dt>
            <dd class="text-on-surface mt-0.5">{{ $pembelian->ditolakOleh->name ?? '-' }} ({{ $pembelian->ditolak_at?->format('d M Y H:i') ?? '-' }})</dd>
          </div>
          <div>
            <dt class="text-xs text-on-surface-variant">Metode Refund</dt>
            <dd class="text-on-surface mt-0.5">{{ $refund->metode_refund === 'midtrans_auto' ? 'Otomatis Midtrans' : 'Manual Admin Desa' }}</dd>
          </div>
        </dl>

        <div class="p-4 rounded-2xl bg-surface border border-outline-variant/60 text-sm">
          <span class="font-semibold text-on-surface block mb-1">Alasan Penolakan Pengelola</span>
          <p class="text-on-surface-variant">{{ $pembelian->alasan_penolakan ?? '-' }}</p>
        </div>

        @if ($refund->catatan && $refund->status === 'failed')
          <div class="p-4 rounded-2xl border border-error/30 bg-error-container text-on-error-container text-sm">
            <span class="font-semibold block mb-1">Keterangan Kegagalan Gateway</span>
            <p>{{ $refund->catatan }}</p>
          </div>
        @endif
      </section>

      <!-- Kolom Kanan: Proses Refund Manual -->
      <section class="lg:col-span-6 reveal-up card-edge rounded-3xl p-6 flex flex-col gap-5">
        <header class="border-b border-outline-variant/60 pb-4">
          <h2 class="font-display font-bold text-xl text-on-surface">Proses Pengembalian Dana Manual</h2>
          <p class="text-xs text-on-surface-variant mt-1">
            Digunakan apabila pengembalian dana tidak diproses otomatis oleh payment gateway.
          </p>
        </header>

        @if ($refund->status === 'refunded')
          <div class="p-5 rounded-2xl bg-success-container text-on-success-container text-sm space-y-2">
            <p class="font-display font-bold text-base">Pengembalian dana telah selesai dikonfirmasi.</p>
            <p>Nominal: <strong class="font-mono">Rp {{ number_format((float) $refund->nominal, 0, ',', '.') }}</strong></p>
            <p>Tanggal: {{ $refund->refunded_at?->format('d M Y, H:i') ?? '-' }} WIB</p>
            <p>Referensi: <span class="font-mono font-semibold">{{ $refund->referensi_transaksi ?? $refund->gateway_refund_id ?? '-' }}</span></p>
            <p>Diproses oleh: <strong>{{ $refund->diprosesOleh->name ?? 'Gateway Midtrans' }}</strong></p>
            @if ($refund->bukti_pengembalian)
              <div class="pt-2">
                <a href="{{ asset('storage/' . $refund->bukti_pengembalian) }}" target="_blank" rel="noopener"
                  class="inline-flex items-center gap-1.5 px-4 py-2 rounded-full bg-primary text-on-primary font-semibold text-xs hover:bg-primary-hover">
                  <i data-lucide="external-link" class="w-3.5 h-3.5"></i>
                  <span>Lihat Bukti Pengembalian</span>
                </a>
              </div>
            @endif
          </div>
        @else
          <form method="POST" action="{{ route('admin.refund.manual', $refund) }}" enctype="multipart/form-data" class="flex flex-col gap-4">
            @csrf

            <div class="flex flex-col gap-1.5">
              <label for="nominal" class="text-xs font-semibold text-on-surface">Nominal Pengembalian (Rp) <span class="text-error">*</span></label>
              <input id="nominal" type="number" step="0.01" min="1" max="{{ (float) $pembayaran->nominal }}" name="nominal"
                value="{{ old('nominal', (int) round((float) $pembayaran->nominal)) }}" required
                class="w-full rounded-2xl border border-outline-variant bg-surface px-4 py-2.5 text-sm text-on-surface focus:border-primary focus:ring-primary">
            </div>

            <div class="flex flex-col gap-1.5">
              <label for="tanggal_pengembalian" class="text-xs font-semibold text-on-surface">Tanggal Pengembalian <span class="text-error">*</span></label>
              <input id="tanggal_pengembalian" type="datetime-local" name="tanggal_pengembalian"
                value="{{ old('tanggal_pengembalian', now()->format('Y-m-d\TH:i')) }}" required
                class="w-full rounded-2xl border border-outline-variant bg-surface px-4 py-2.5 text-sm text-on-surface focus:border-primary focus:ring-primary">
            </div>

            <div class="flex flex-col gap-1.5">
              <label for="referensi_transaksi" class="text-xs font-semibold text-on-surface">Referensi Transaksi / Nomor Bukti Transfer <span class="text-error">*</span></label>
              <input id="referensi_transaksi" type="text" name="referensi_transaksi" value="{{ old('referensi_transaksi') }}" required
                placeholder="Contoh: TRF-BCA-20261206-001"
                class="w-full rounded-2xl border border-outline-variant bg-surface px-4 py-2.5 text-sm text-on-surface focus:border-primary focus:ring-primary">
            </div>

            <div class="flex flex-col gap-1.5">
              <label for="bukti_pengembalian" class="text-xs font-semibold text-on-surface">Bukti Pengembalian (JPG/PNG/WEBP/PDF) <span class="text-error">*</span></label>
              <input id="bukti_pengembalian" type="file" name="bukti_pengembalian" accept=".jpg,.jpeg,.png,.webp,.pdf" required
                class="w-full rounded-2xl border border-outline-variant bg-surface px-4 py-2 text-sm text-on-surface">
            </div>

            <div class="flex flex-col gap-1.5">
              <label for="catatan" class="text-xs font-semibold text-on-surface">Catatan (Opsional)</label>
              <textarea id="catatan" name="catatan" rows="2"
                class="w-full rounded-2xl border border-outline-variant bg-surface px-4 py-2.5 text-sm text-on-surface focus:border-primary focus:ring-primary">{{ old('catatan') }}</textarea>
            </div>

            <button type="submit"
              class="mt-1 inline-flex items-center justify-center gap-2 px-6 py-3 rounded-full bg-primary text-on-primary hover:bg-primary-hover font-semibold text-sm transition">
              <i data-lucide="check-circle-2" class="w-4 h-4"></i>
              <span>Konfirmasi Pengembalian Dana Manual</span>
            </button>
          </form>
        @endif
      </section>
    </div>

    <!-- Riwayat Audit Pembelian -->
    <section class="reveal-up card-edge rounded-3xl overflow-hidden">
      <header class="p-6 pb-4 border-b border-outline-variant/60 flex flex-wrap items-center justify-between gap-4">
        <div>
          <h2 class="font-display font-bold text-xl text-on-surface">Riwayat Audit Pembelian (Immutable)</h2>
          <p class="text-xs text-on-surface-variant mt-1">Seluruh perubahan status untuk transaksi {{ $pembelian->kode_pembelian }}.</p>
        </div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface ring-1 ring-outline-variant text-[11px] font-semibold text-on-surface-variant">
          <i data-lucide="lock" class="w-3.5 h-3.5 text-primary"></i>
          <span>Tidak Dapat Diubah</span>
        </span>
      </header>
      <div class="overflow-x-auto">
        <table class="w-full min-w-[780px] text-left border-collapse">
          <thead class="bg-surface/70 border-b border-outline-variant/60">
            <tr>
              <th scope="col" class="px-6 py-3 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Waktu</th>
              <th scope="col" class="px-4 py-3 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Pengguna</th>
              <th scope="col" class="px-4 py-3 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Tindakan</th>
              <th scope="col" class="px-4 py-3 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Status Pembelian</th>
              <th scope="col" class="px-4 py-3 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Status Pembayaran</th>
              <th scope="col" class="px-6 py-3 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Alasan / Catatan</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-outline-variant/60 text-xs">
            @foreach ($pembelian->auditLogs as $log)
              <tr class="hover:bg-surface-container-low/80">
                <td class="px-6 py-3.5 whitespace-nowrap text-on-surface-variant tabular-nums">{{ $log->created_at?->format('d M Y, H:i:s') }}</td>
                <td class="px-4 py-3.5 text-on-surface">{{ $log->user->name ?? 'Sistem / Webhook' }}</td>
                <td class="px-4 py-3.5 font-semibold text-on-surface">{{ strtoupper(str_replace('_', ' ', $log->jenis_tindakan)) }}</td>
                <td class="px-4 py-3.5 text-on-surface-variant">{{ $log->status_pembelian_sebelum ?? '-' }} &rarr; <strong class="text-on-surface">{{ $log->status_pembelian_sesudah ?? '-' }}</strong></td>
                <td class="px-4 py-3.5 text-on-surface-variant">{{ $log->status_pembayaran_sebelum ?? '-' }} &rarr; <strong class="text-on-surface">{{ $log->status_pembayaran_sesudah ?? '-' }}</strong></td>
                <td class="px-6 py-3.5 text-on-surface-variant">{{ $log->alasan ?? '-' }}</td>
              </tr>
            @endforeach
          </tbody>
        </table>
      </div>
    </section>
  </div>
@endsection
