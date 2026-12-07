@extends('layouts.admin')

@section('title', 'Monitoring Refund Pembelian — DESA-SIRKULAR')
@section('page-title', 'Monitoring Refund Pembelian')
@section('page-description', 'Kelola pengembalian dana untuk pesanan Mitra yang ditolak dan pantau riwayat audit transaksi.')

@section('content')
  <!-- KPI Cards (Gaya Bento Card-Edge) -->
  <section aria-label="Ringkasan Statistik Refund Pembelian" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-3 gap-5 items-stretch">
    <article class="reveal-up card-edge-primary rounded-3xl text-on-primary p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 40ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-white/12 ring-1 ring-white/20 text-on-primary">
          <i data-lucide="rotate-ccw" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-warning-container text-on-warning-container font-semibold text-xs">
          Antrean
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-primary-container/90">Menunggu Pengembalian</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl tracking-tight tabular-nums">
            {{ number_format($jumlahPending, 0, ',', '.') }}
          </span>
          <span class="font-display text-sm font-medium text-primary-container/80">Transaksi</span>
        </div>
      </div>
    </article>

    <article class="reveal-up card-edge rounded-3xl p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 90ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-success-container/80 ring-1 ring-success/20 text-success">
          <i data-lucide="check-circle-2" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-success-container text-on-success-container font-semibold text-xs">
          Tuntas
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-on-surface-variant">Pengembalian Selesai</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl text-on-surface tracking-tight tabular-nums">
            {{ number_format($jumlahSelesai, 0, ',', '.') }}
          </span>
          <span class="font-display text-sm font-bold text-success">Refunded</span>
        </div>
      </div>
    </article>

    <article class="reveal-up card-edge rounded-3xl p-6 flex flex-col justify-between min-h-[164px] sm:col-span-2 xl:col-span-1" style="transition-delay: 140ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-primary-container/80 ring-1 ring-primary/20 text-primary">
          <i data-lucide="shield-check" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-primary-container text-on-primary-container font-semibold text-xs">
          Audit
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-on-surface-variant">Catatan Audit Tercatat</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl text-on-surface tracking-tight tabular-nums">
            {{ number_format($auditLogs->count(), 0, ',', '.') }}
          </span>
          <span class="font-display text-sm font-bold text-primary">Terbaru</span>
        </div>
      </div>
    </article>
  </section>

  <!-- Tabel Daftar Refund -->
  <section aria-label="Daftar Pengembalian Dana" class="reveal-up card-edge rounded-3xl overflow-hidden">
    <header class="p-6 pb-4 border-b border-outline-variant/60 flex flex-wrap items-center justify-between gap-4">
      <div>
        <h2 class="font-display font-bold text-2xl text-on-surface leading-tight">Daftar Pengembalian Dana (Refund)</h2>
        <p class="text-xs text-on-surface-variant mt-1">Pesanan Mitra yang sudah dibayar tetapi ditolak oleh Pengelola unit bank sampah.</p>
      </div>
      <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-surface text-on-surface-variant ring-1 ring-outline-variant font-semibold text-xs shrink-0">
        <i data-lucide="shield-alert" class="w-3.5 h-3.5 text-primary"></i>
        <span>Perlindungan Dana Mitra</span>
      </span>
    </header>

    <div class="overflow-x-auto">
      <table class="w-full min-w-[920px] text-left border-collapse">
        <thead class="bg-surface/70 border-b border-outline-variant/60">
          <tr>
            <th scope="col" class="px-6 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Pembelian</th>
            <th scope="col" class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Mitra &amp; Bank Sampah</th>
            <th scope="col" class="px-4 py-3.5 text-right text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Nominal</th>
            <th scope="col" class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Metode &amp; Status</th>
            <th scope="col" class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Bukti &amp; Petugas</th>
            <th scope="col" class="px-6 py-3.5 text-right text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant/60 text-xs">
          @forelse ($refunds as $refund)
            @php
              $statusBadge = match ($refund->status) {
                  'refunded' => ['Refunded', 'bg-success-container text-on-success-container'],
                  'failed' => ['Gateway Gagal (Perlu Manual)', 'bg-error-container text-on-error-container'],
                  default => ['Menunggu Proses', 'bg-warning-container text-on-warning-container'],
              };
            @endphp
            <tr class="hover:bg-surface-container-low/80 transition-colors">
              <td class="px-6 py-4 align-top">
                <span class="block font-mono font-semibold text-primary text-sm">
                  {{ $refund->pembelian->kode_pembelian ?? '-' }}
                </span>
                <span class="mt-1 block text-xs text-on-surface-variant max-w-[240px]">
                  {{ $refund->pembelian->alasan_penolakan ? \Illuminate\Support\Str::limit($refund->pembelian->alasan_penolakan, 80) : '-' }}
                </span>
              </td>

              <td class="px-4 py-4 align-top">
                <span class="block font-semibold text-on-surface text-sm">{{ $refund->pembelian->mitra->name ?? '-' }}</span>
                <span class="mt-0.5 block text-xs text-on-surface-variant">{{ $refund->pembelian->bankSampah->nama_bank ?? '-' }}</span>
              </td>

              <td class="px-4 py-4 align-top text-right font-mono font-semibold text-sm text-on-surface tabular-nums whitespace-nowrap">
                Rp {{ number_format((float) $refund->nominal, 0, ',', '.') }}
              </td>

              <td class="px-4 py-4 align-top">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full font-semibold text-[11px] {{ $statusBadge[1] }}">
                  {{ $statusBadge[0] }}
                </span>
                <span class="mt-1 block text-[11px] text-on-surface-variant">
                  {{ $refund->metode_refund === 'midtrans_auto' ? 'Gateway QRIS' : 'Manual Admin Desa' }}
                </span>
              </td>

              <td class="px-4 py-4 align-top">
                <span class="block font-medium text-on-surface">
                  {{ $refund->diprosesOleh->name ?? ($refund->metode_refund === 'midtrans_auto' && $refund->status === 'refunded' ? 'Gateway Midtrans' : '-') }}
                </span>
                @if ($refund->bukti_pengembalian)
                  <a href="{{ asset('storage/' . $refund->bukti_pengembalian) }}" target="_blank" rel="noopener"
                    class="mt-1 inline-flex items-center gap-1 font-semibold text-[11px] text-primary hover:underline">
                    <i data-lucide="file-check" class="w-3.5 h-3.5"></i>
                    <span>Lihat Bukti</span>
                  </a>
                @else
                  <span class="mt-0.5 block text-[11px] text-on-surface-variant">Belum ada bukti</span>
                @endif
              </td>

              <td class="px-6 py-4 align-top text-right whitespace-nowrap">
                <a href="{{ route('admin.refund.show', $refund) }}"
                  class="inline-flex items-center gap-1.5 px-3.5 py-2 rounded-full {{ $refund->status === 'refunded' ? 'ring-1 ring-outline-variant bg-surface-container text-on-surface hover:bg-surface' : 'bg-primary text-on-primary hover:bg-primary-hover' }} font-semibold text-xs transition">
                  <i data-lucide="{{ $refund->status === 'refunded' ? 'eye' : 'arrow-right-circle' }}" class="w-3.5 h-3.5"></i>
                  <span>{{ $refund->status === 'refunded' ? 'Detail & Audit' : 'Proses Refund' }}</span>
                </a>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-6 py-14 text-center">
                <i data-lucide="rotate-ccw" class="w-9 h-9 mx-auto text-on-surface-variant opacity-60"></i>
                <p class="font-display font-bold text-base text-on-surface mt-3">Belum ada pengembalian dana.</p>
                <p class="mt-1 text-sm text-on-surface-variant">Permintaan refund dari pesanan Mitra yang ditolak akan muncul di sini.</p>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if ($refunds->hasPages())
      <footer class="border-t border-outline-variant/60 bg-surface/40 px-6 py-4">
        {{ $refunds->links() }}
      </footer>
    @endif
  </section>

  <!-- Tabel Riwayat Audit Pembelian (Read-Only) -->
  <section aria-label="Riwayat Audit Pembelian" class="reveal-up card-edge rounded-3xl overflow-hidden">
    <header class="p-6 pb-4 border-b border-outline-variant/60 flex flex-wrap items-center justify-between gap-4">
      <div>
        <h2 class="font-display font-bold text-xl text-on-surface leading-tight">Riwayat Audit Pembelian Terbaru</h2>
        <p class="text-xs text-on-surface-variant mt-1">Catatan perubahan status pembelian, pembayaran, dan pengembalian dana bersifat permanen (read-only).</p>
      </div>
      <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-surface ring-1 ring-outline-variant text-[11px] font-semibold text-on-surface-variant">
        <i data-lucide="lock" class="w-3.5 h-3.5 text-primary"></i>
        <span>Immutable Log</span>
      </span>
    </header>

    <div class="overflow-x-auto">
      <table class="w-full min-w-[900px] text-left border-collapse">
        <thead class="bg-surface/70 border-b border-outline-variant/60">
          <tr>
            <th scope="col" class="px-6 py-3 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Waktu</th>
            <th scope="col" class="px-4 py-3 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Kode Pembelian</th>
            <th scope="col" class="px-4 py-3 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Aktor</th>
            <th scope="col" class="px-4 py-3 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Tindakan</th>
            <th scope="col" class="px-4 py-3 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Perubahan Status</th>
            <th scope="col" class="px-6 py-3 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Alasan / Catatan</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant/60 text-xs">
          @forelse ($auditLogs as $log)
            <tr class="hover:bg-surface-container-low/80">
              <td class="px-6 py-3.5 whitespace-nowrap text-on-surface-variant tabular-nums">
                {{ $log->created_at?->format('d M Y, H:i:s') }}
              </td>
              <td class="px-4 py-3.5 font-mono font-semibold text-primary whitespace-nowrap">
                {{ $log->pembelian->kode_pembelian ?? '-' }}
              </td>
              <td class="px-4 py-3.5 text-on-surface">
                {{ $log->user->name ?? 'Sistem / Webhook' }}
              </td>
              <td class="px-4 py-3.5 font-semibold text-on-surface">
                {{ strtoupper(str_replace('_', ' ', $log->jenis_tindakan)) }}
              </td>
              <td class="px-4 py-3.5 text-on-surface-variant">
                <div>Pesanan: {{ $log->status_pembelian_sebelum ?? '-' }} &rarr; <strong class="text-on-surface">{{ $log->status_pembelian_sesudah ?? '-' }}</strong></div>
                <div>Bayar: {{ $log->status_pembayaran_sebelum ?? '-' }} &rarr; <strong class="text-on-surface">{{ $log->status_pembayaran_sesudah ?? '-' }}</strong></div>
              </td>
              <td class="px-6 py-3.5 text-on-surface-variant">
                {{ $log->alasan ?? '-' }}
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-6 py-10 text-center text-sm text-on-surface-variant">
                Belum ada catatan audit pembelian.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>
@endsection
