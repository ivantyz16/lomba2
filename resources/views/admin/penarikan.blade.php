@extends('layouts.admin')

@section('title', 'Monitoring Penarikan Saldo — DESA-SIRKULAR')
@section('page-title', 'Monitoring Penarikan Saldo')
@section('page-description', 'Pantau seluruh pengajuan dan penyelesaian penarikan saldo warga desa.')

@section('content')
  <!-- KPI Cards (Gaya Bento Card-Edge) -->
  <section aria-label="Ringkasan Statistik Penarikan Saldo" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 items-stretch">
    <!-- Card 1: Menunggu Pemeriksaan (Featured Primary Card) -->
    <article class="reveal-up card-edge-primary rounded-3xl text-on-primary p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 40ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-white/12 ring-1 ring-white/20 text-on-primary">
          <i data-lucide="clock" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-warning-container text-on-warning-container font-semibold text-xs">
          Antrean
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-primary-container/90">Menunggu Pemeriksaan</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl tracking-tight tabular-nums">
            {{ number_format($jumlahMenunggu, 0, ',', '.') }}
          </span>
          <span class="font-display text-sm font-medium text-primary-container/80">Pengajuan</span>
        </div>
      </div>
    </article>

    <!-- Card 2: Disetujui, Menunggu Pembayaran -->
    <article class="reveal-up card-edge rounded-3xl p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 90ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-primary-container/80 ring-1 ring-primary/20 text-primary">
          <i data-lucide="badge-check" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-primary-container text-on-primary-container font-semibold text-xs">
          Disetujui
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-on-surface-variant">Menunggu Pembayaran</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl text-on-surface tracking-tight tabular-nums">
            {{ number_format($jumlahDisetujui, 0, ',', '.') }}
          </span>
          <span class="font-display text-sm font-bold text-primary">Proses</span>
        </div>
      </div>
    </article>

    <!-- Card 3: Selesai Dibayar -->
    <article class="reveal-up card-edge rounded-3xl p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 140ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-success-container/80 ring-1 ring-success/20 text-success">
          <i data-lucide="check-circle-2" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-success-container text-on-success-container font-semibold text-xs">
          Tuntas
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-on-surface-variant">Selesai Dibayar</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl text-on-surface tracking-tight tabular-nums">
            {{ number_format($jumlahSelesai, 0, ',', '.') }}
          </span>
          <span class="font-display text-sm font-bold text-success">Selesai</span>
        </div>
      </div>
    </article>

    <!-- Card 4: Ditolak -->
    <article class="reveal-up card-edge rounded-3xl p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 190ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-error-container/80 ring-1 ring-error/20 text-error">
          <i data-lucide="x-circle" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-error-container text-on-error-container font-semibold text-xs">
          Ditolak
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-on-surface-variant">Pengajuan Ditolak</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl text-on-surface tracking-tight tabular-nums">
            {{ number_format($jumlahDitolak, 0, ',', '.') }}
          </span>
          <span class="font-display text-sm font-bold text-on-surface-variant">Pengajuan</span>
        </div>
      </div>
    </article>
  </section>

  <!-- Tabel Pengajuan Penarikan Saldo -->
  <section class="reveal-up card-edge rounded-3xl overflow-hidden">
    <header class="p-6 pb-4 border-b border-outline-variant/60 flex flex-wrap items-center justify-between gap-4">
      <div>
        <h2 class="font-display font-bold text-2xl text-on-surface leading-tight">Pengajuan Penarikan Warga Desa</h2>
        <p class="text-xs text-on-surface-variant mt-1">Mode pemantauan Admin Desa — persetujuan dan pencairan dana diproses oleh Pengelola unit.</p>
      </div>
      <span class="inline-flex items-center gap-2 px-3.5 py-1.5 rounded-full bg-surface text-on-surface-variant ring-1 ring-outline-variant font-semibold text-xs shrink-0">
        <i data-lucide="eye" class="w-3.5 h-3.5 text-primary"></i>
        <span>Mode Pemantauan</span>
      </span>
    </header>

    <div class="w-full overflow-hidden">
      <table class="w-full table-fixed border-collapse text-left">
        <thead class="bg-surface/70 border-b border-outline-variant/60">
          <tr>
            <th class="w-[18%] pl-6 pr-2 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Pengajuan</th>
            <th class="w-[18%] px-2 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Masyarakat</th>
            <th class="w-[20%] px-2 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Metode &amp; Tujuan</th>
            <th class="w-[16%] px-2 py-3.5 text-right text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Nominal</th>
            <th class="w-[28%] pl-3 pr-6 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Status &amp; Pemeriksa</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant/60 text-xs">
          @forelse ($penarikan as $item)
            @php
              $statusTampilan = [
                'menunggu'  => ['Menunggu',  'bg-warning-container text-on-warning-container', 'bg-warning'],
                'disetujui' => ['Disetujui', 'bg-primary-container text-on-primary-container', 'bg-primary'],
                'ditolak'   => ['Ditolak',   'bg-error-container text-on-error-container',     'bg-error'],
                'selesai'   => ['Selesai',   'bg-success-container text-on-success-container', 'bg-success'],
              ];
              [$labelStatus, $kelasStatus, $dotStatus] = $statusTampilan[$item->status] ?? ['Tidak diketahui', 'bg-surface text-on-surface', 'bg-on-surface-variant'];
            @endphp
            <tr class="hover:bg-surface-container-low/80 transition-colors">
              <td class="pl-6 pr-2 py-4 align-top break-words">
                <span class="block font-mono font-semibold text-primary">{{ $item->kode_penarikan }}</span>
                <span class="mt-0.5 block text-[11px] text-on-surface-variant tabular-nums">
                  {{ $item->created_at->format('d M Y, H:i') }} WIB
                </span>
              </td>

              <td class="px-2 py-4 align-top break-words">
                <span class="block font-semibold text-on-surface text-sm">{{ $item->masyarakat->name }}</span>
                <span class="mt-0.5 block text-[11px] text-on-surface-variant">
                  {{ $item->masyarakat->dusun?->nama_dusun ? 'Dusun ' . $item->masyarakat->dusun->nama_dusun : 'Dusun tidak tersedia' }}
                </span>
              </td>

              <td class="px-2 py-4 align-top text-on-surface break-words">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-surface ring-1 ring-outline-variant font-semibold text-[11px]">
                  @if ($item->metode_penerimaan === 'qris')
                    QRIS
                  @elseif ($item->metode_penerimaan === 'transfer')
                    Transfer Bank
                  @else
                    Tunai
                  @endif
                </span>
                <span class="mt-1 block text-xs text-on-surface-variant break-words">{{ $item->tujuan_snapshot }}</span>
              </td>

              <td class="px-2 py-4 align-top text-right font-mono text-sm font-bold tabular-nums text-on-surface">
                Rp {{ number_format((float) $item->nominal, 0, ',', '.') }}
              </td>

              <td class="pl-3 pr-6 py-4 align-top break-words">
                <span class="inline-flex items-center gap-1.5 rounded-full px-3 py-1 font-semibold text-xs {{ $kelasStatus }}">
                  <span class="w-1.5 h-1.5 rounded-full {{ $dotStatus }}"></span>
                  {{ $labelStatus }}
                </span>

                @if ($item->diprosesOleh)
                  <span class="mt-1.5 block text-[11px] text-on-surface-variant leading-snug">
                    Diproses <strong class="font-medium text-on-surface">{{ $item->diprosesOleh->name }}</strong> · {{ $item->diproses_at?->format('d/m/Y H:i') }}
                  </span>
                @endif

                @if ($item->diselesaikanOleh)
                  <span class="mt-1 block text-[11px] text-on-surface-variant leading-snug">
                    Dikonfirmasi <strong class="font-medium text-on-surface">{{ $item->diselesaikanOleh->name }}</strong> · {{ $item->selesai_at?->format('d/m/Y H:i') }}
                  </span>
                @endif

                @if ($item->alasan_gagal)
                  <span class="mt-1 block text-[11px] font-medium text-error leading-snug">
                    Alasan: {{ $item->alasan_gagal }}
                  </span>
                @endif
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="px-6 py-14 text-center">
                <p class="font-display font-bold text-base text-on-surface">Belum ada pengajuan penarikan.</p>
                <p class="mt-1 text-xs text-on-surface-variant">Pengajuan penarikan saldo warga desa akan tercatat otomatis di sini.</p>
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if ($penarikan->hasPages())
      <div class="border-t border-outline-variant/60 bg-surface/40 px-6 py-4">
        {{ $penarikan->links() }}
      </div>
    @endif
  </section>
@endsection