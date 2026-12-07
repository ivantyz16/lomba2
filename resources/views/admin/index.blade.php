@extends('layouts.admin')

@section('title', 'Dashboard Admin — DESA-SIRKULAR')
@section('page-title', 'Dashboard Admin')
@section('page-description', 'Ringkasan aktivitas pengelolaan sampah desa · ' . now()->translatedFormat('l, d F Y'))

@section('content')
  <!-- KPI UTAMA (Bento Card-Edge) -->
  <section aria-label="Statistik Utama Desa" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 items-stretch">
    <!-- Card 1: Total Nasabah (Featured Primary Card) -->
    <article class="reveal-up card-edge-primary rounded-3xl text-on-primary p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 40ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-white/12 ring-1 ring-white/20 text-on-primary">
          <i data-lucide="users" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-success-container text-on-success-container font-semibold text-xs">
          Terdaftar
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-primary-container/90">Total Nasabah</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl tracking-tight tabular-nums">
            {{ number_format($totalNasabah, 0, ',', '.') }}
          </span>
          <span class="font-display text-sm font-medium text-primary-container/80">Warga</span>
        </div>
      </div>
    </article>

    <!-- Card 2: Bank Sampah -->
    <article class="reveal-up card-edge rounded-3xl p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 90ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-success-container/80 ring-1 ring-success/20 text-success">
          <i data-lucide="warehouse" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-success-container text-on-success-container font-semibold text-xs">
          Aktif
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-on-surface-variant">Bank Sampah</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl text-on-surface tracking-tight tabular-nums">
            {{ number_format($totalBankSampah, 0, ',', '.') }}
          </span>
          <span class="font-display text-sm font-bold text-success">Unit</span>
        </div>
      </div>
    </article>

    <!-- Card 3: Total Setoran -->
    <article class="reveal-up card-edge rounded-3xl p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 140ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-primary-container/80 ring-1 ring-primary/20 text-primary">
          <i data-lucide="recycle" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-primary-container text-on-primary-container font-semibold text-xs">
          Transaksi
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-on-surface-variant">Total Setoran</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl text-on-surface tracking-tight tabular-nums">
            {{ number_format($totalSetoran, 0, ',', '.') }}
          </span>
          <span class="font-display text-sm font-bold text-on-surface-variant">Setoran</span>
        </div>
      </div>
    </article>

    <!-- Card 4: Sampah Terkumpul -->
    <article class="reveal-up card-edge rounded-3xl p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 190ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-accent-container/80 ring-1 ring-warning/25 text-on-accent-container">
          <i data-lucide="package" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-accent-container text-on-accent-container font-semibold text-xs">
          Terkumpul
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-on-surface-variant">Sampah Terkumpul</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl text-on-surface tracking-tight tabular-nums">
            {{ number_format($totalBeratSampah, 2, ',', '.') }}
          </span>
          <span class="font-display text-sm font-bold text-on-surface-variant">kg</span>
        </div>
      </div>
    </article>
  </section>

  <!-- KPI SEKUNDER (Ringkasan Finansial & Operasional) -->
  <section aria-label="Ringkasan Nilai dan Stok" class="reveal-up grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 items-stretch">
    <article class="card-edge rounded-3xl p-5 flex items-center justify-between gap-4">
      <div>
        <span class="text-xs font-medium text-on-surface-variant">Nilai Setoran</span>
        <p class="font-display font-bold text-xl text-on-surface tabular-nums mt-1">
          Rp{{ number_format($totalNilaiSetoran, 0, ',', '.') }}
        </p>
      </div>
      <span class="w-10 h-10 rounded-2xl bg-success-container/80 text-success inline-flex items-center justify-center shrink-0">
        <i data-lucide="wallet" class="w-5 h-5"></i>
      </span>
    </article>

    <article class="card-edge rounded-3xl p-5 flex items-center justify-between gap-4">
      <div>
        <span class="text-xs font-medium text-on-surface-variant">Permintaan Penjemputan</span>
        <p class="font-display font-bold text-xl text-on-surface tabular-nums mt-1">
          {{ number_format($totalPenjemputan, 0, ',', '.') }}
        </p>
      </div>
      <span class="w-10 h-10 rounded-2xl bg-warning-container/80 text-on-warning-container inline-flex items-center justify-center shrink-0">
        <i data-lucide="truck" class="w-5 h-5"></i>
      </span>
    </article>

    <article class="card-edge rounded-3xl p-5 flex items-center justify-between gap-4">
      <div>
        <span class="text-xs font-medium text-on-surface-variant">Transaksi Pembelian Mitra</span>
        <p class="font-display font-bold text-xl text-on-surface tabular-nums mt-1">
          {{ number_format($totalPembelian, 0, ',', '.') }}
        </p>
      </div>
      <span class="w-10 h-10 rounded-2xl bg-primary-container/80 text-primary inline-flex items-center justify-center shrink-0">
        <i data-lucide="shopping-bag" class="w-5 h-5"></i>
      </span>
    </article>

    <article class="card-edge rounded-3xl p-5 flex items-center justify-between gap-4">
      <div>
        <span class="text-xs font-medium text-on-surface-variant">Stok Tersedia</span>
        <p class="font-display font-bold text-xl text-on-surface tabular-nums mt-1">
          {{ number_format($totalStokTersedia, 2, ',', '.') }} kg
        </p>
        <p class="text-[11px] text-on-surface-variant tabular-nums mt-0.5">
          {{ number_format($totalStokDipesan, 2, ',', '.') }} kg dipesan mitra
        </p>
      </div>
      <span class="w-10 h-10 rounded-2xl bg-accent-container/80 text-on-accent-container inline-flex items-center justify-center shrink-0">
        <i data-lucide="layers" class="w-5 h-5"></i>
      </span>
    </article>
  </section>

  <!-- RINGKASAN PENGADUAN DESA -->
  <section class="reveal-up card-edge rounded-3xl p-6 flex flex-col gap-5 lg:flex-row lg:items-center lg:justify-between">
    <div class="flex items-start gap-4">
      <span class="w-11 h-11 rounded-2xl bg-warning-container/80 text-on-warning-container inline-flex items-center justify-center shrink-0">
        <i data-lucide="message-square-warning" class="w-5 h-5" aria-hidden="true"></i>
      </span>
      <div>
        <h2 class="font-display font-bold text-xl text-on-surface leading-tight">Pengaduan Desa</h2>
        <p class="text-xs text-on-surface-variant mt-0.5">Ringkasan laporan pengaduan yang melibatkan warga desa Anda.</p>
      </div>
    </div>

    <div class="grid grid-cols-3 gap-6 text-center">
      <div>
        <p class="font-display font-bold text-2xl text-on-surface tabular-nums">{{ number_format($totalPengaduan, 0, ',', '.') }}</p>
        <p class="text-[11px] font-semibold text-on-surface-variant mt-0.5">Total</p>
      </div>
      <div>
        <p class="font-display font-bold text-2xl text-warning tabular-nums">{{ number_format($pengaduanPerluTindakan, 0, ',', '.') }}</p>
        <p class="text-[11px] font-semibold text-on-surface-variant mt-0.5">Perlu Tindakan</p>
      </div>
      <div>
        <p class="font-display font-bold text-2xl text-success tabular-nums">{{ number_format($pengaduanSelesai, 0, ',', '.') }}</p>
        <p class="text-[11px] font-semibold text-on-surface-variant mt-0.5">Selesai</p>
      </div>
    </div>

    <a href="{{ route('admin.pengaduan.index') }}"
      class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full ring-1 ring-outline-variant bg-surface-container text-on-surface hover:bg-surface font-semibold text-xs transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary self-start lg:self-center">
      <span>Kelola Pengaduan</span>
      <i data-lucide="arrow-right" class="w-4 h-4" aria-hidden="true"></i>
    </a>
  </section>

  <!-- GRAFIK SETORAN & STATUS PENJEMPUTAN -->
  <section class="reveal-up grid grid-cols-1 xl:grid-cols-12 gap-5 items-stretch">
    <!-- Grafik Setoran (8 kolom) -->
    <article class="xl:col-span-8 card-edge rounded-3xl p-6 flex flex-col justify-between">
      <header class="flex flex-wrap items-start justify-between gap-3 mb-5">
        <div>
          <h2 class="font-display font-bold text-xl text-on-surface leading-tight">Statistik Setoran Sampah</h2>
          <p class="text-xs text-on-surface-variant mt-0.5">Total berat sampah terkumpul per bulan tahun {{ now()->year }}.</p>
        </div>
        <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-primary-container/70 text-primary font-semibold text-xs">
          <span class="w-2 h-2 rounded-full bg-primary"></span>
          Berat (kg)
        </span>
      </header>

      <div class="relative w-full min-h-[260px]">
        <canvas id="grafikSetoran"></canvas>
      </div>
    </article>

    <!-- Status Penjemputan (4 kolom) -->
    <article class="xl:col-span-4 card-edge rounded-3xl p-6 flex flex-col justify-between">
      <div>
        <header class="mb-5">
          <h2 class="font-display font-bold text-xl text-on-surface leading-tight">Status Penjemputan</h2>
          <p class="text-xs text-on-surface-variant mt-0.5">Rekapitulasi seluruh permintaan jemput warga.</p>
        </header>

        <div class="flex flex-col gap-4">
          @forelse ($rekapPenjemputan as $item)
            @php
              $statusKey = strtolower((string) $item->status);
              $persen = $totalPenjemputan > 0 ? round(($item->total / $totalPenjemputan) * 100) : 0;
              $barColor = match ($statusKey) {
                'selesai'          => 'bg-success',
                'dalam_perjalanan' => 'bg-warning',
                'dijadwalkan'      => 'bg-primary',
                'dibatalkan'       => 'bg-error',
                default            => 'bg-primary',
              };
            @endphp
            <div>
              <div class="flex items-center justify-between text-xs mb-1.5">
                <span class="font-medium text-on-surface">
                  {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                </span>
                <span class="font-mono font-semibold text-on-surface tabular-nums">
                  {{ number_format($item->total, 0, ',', '.') }}
                  <span class="text-on-surface-variant font-normal">({{ $persen }}%)</span>
                </span>
              </div>
              <div class="w-full h-2 rounded-full bg-surface overflow-hidden">
                <div class="h-full rounded-full {{ $barColor }} transition-all duration-500"
                     style="width: {{ $persen }}%"></div>
              </div>
            </div>
          @empty
            <div class="py-10 text-center text-xs text-on-surface-variant">
              Belum ada data penjemputan.
            </div>
          @endforelse
        </div>
      </div>

      <div class="pt-4 mt-6 border-t border-outline-variant/60 flex items-center justify-between text-xs text-on-surface-variant">
        <span>Total pengajuan tercatat</span>
        <span class="font-mono font-bold text-on-surface tabular-nums">{{ number_format($totalPenjemputan, 0, ',', '.') }}</span>
      </div>
    </article>
  </section>

  <!-- RINGKASAN BANK SAMPAH -->
  <section class="reveal-up card-edge rounded-3xl overflow-hidden">
    <header class="p-6 pb-4 border-b border-outline-variant/60 flex flex-wrap items-center justify-between gap-3">
      <div>
        <h2 class="font-display font-bold text-xl text-on-surface leading-tight">Ringkasan Unit Bank Sampah</h2>
        <p class="text-xs text-on-surface-variant mt-0.5">Statistik jumlah setoran dan ketersediaan stok pada setiap unit.</p>
      </div>
    </header>

    <div class="overflow-x-auto no-scrollbar">
      <table class="w-full text-left border-collapse">
        <thead class="bg-surface/70 border-b border-outline-variant/60">
          <tr>
            <th class="px-6 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Bank Sampah</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Kode</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant text-right">Total Setoran</th>
            <th class="px-6 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant text-right">Stok Tersedia</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant/60 text-xs">
          @forelse ($ringkasanBank as $bank)
            <tr class="hover:bg-surface-container-low/80 transition-colors">
              <td class="px-6 py-4 font-semibold text-on-surface text-sm">{{ $bank->nama_bank }}</td>
              <td class="px-4 py-4 font-mono text-on-surface-variant whitespace-nowrap">{{ $bank->kode_bank }}</td>
              <td class="px-4 py-4 font-mono font-semibold text-on-surface text-right tabular-nums whitespace-nowrap">
                {{ number_format($bank->setoran_sampah_count, 0, ',', '.') }} transaksi
              </td>
              <td class="px-6 py-4 font-mono font-semibold text-primary text-right tabular-nums whitespace-nowrap">
                {{ number_format($bank->total_stok ?? 0, 2, ',', '.') }} kg
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="4" class="px-6 py-12 text-center text-sm text-on-surface-variant">
                Belum ada data Bank Sampah.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  <!-- AKTIVITAS TERBARU (2 KOLOM) -->
  <section class="reveal-up grid grid-cols-1 xl:grid-cols-2 gap-5 items-stretch">
    <!-- Setoran Terbaru -->
    <article class="card-edge rounded-3xl overflow-hidden flex flex-col">
      <header class="p-6 pb-4 border-b border-outline-variant/60 flex items-center justify-between gap-3">
        <div>
          <h2 class="font-display font-bold text-xl text-on-surface leading-tight">Setoran Terbaru</h2>
          <p class="text-xs text-on-surface-variant mt-0.5">Aktivitas setoran sampah masyarakat terkini.</p>
        </div>
        <span class="w-9 h-9 rounded-2xl bg-primary-container/70 text-primary inline-flex items-center justify-center shrink-0">
          <i data-lucide="recycle" class="w-4 h-4"></i>
        </span>
      </header>

      <div class="overflow-x-auto no-scrollbar flex-1">
        <table class="w-full text-left border-collapse">
          <thead class="bg-surface/70 border-b border-outline-variant/60">
            <tr>
              <th class="px-5 py-3 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Kode</th>
              <th class="px-3 py-3 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Masyarakat</th>
              <th class="px-3 py-3 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant text-right">Berat</th>
              <th class="px-5 py-3 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant text-right">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-outline-variant/60 text-xs">
            @forelse ($setoranTerbaru as $item)
              <tr class="hover:bg-surface-container-low/80 transition-colors">
                <td class="px-5 py-3.5 font-mono font-semibold text-primary whitespace-nowrap">{{ $item->kode_setoran }}</td>
                <td class="px-3 py-3.5 font-semibold text-on-surface">{{ $item->masyarakat->name ?? '-' }}</td>
                <td class="px-3 py-3.5 font-mono text-right tabular-nums whitespace-nowrap">{{ number_format($item->total_berat, 2, ',', '.') }} kg</td>
                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-semibold text-[11px]">
                    {{ ucfirst($item->status) }}
                  </span>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="px-5 py-12 text-center text-sm text-on-surface-variant">
                  Belum ada setoran terbaru.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </article>

    <!-- Penjemputan Terbaru -->
    <article class="card-edge rounded-3xl overflow-hidden flex flex-col">
      <header class="p-6 pb-4 border-b border-outline-variant/60 flex items-center justify-between gap-3">
        <div>
          <h2 class="font-display font-bold text-xl text-on-surface leading-tight">Penjemputan Terbaru</h2>
          <p class="text-xs text-on-surface-variant mt-0.5">Pengajuan penjemputan sampah warga terkini.</p>
        </div>
        <span class="w-9 h-9 rounded-2xl bg-warning-container/80 text-on-warning-container inline-flex items-center justify-center shrink-0">
          <i data-lucide="truck" class="w-4 h-4"></i>
        </span>
      </header>

      <div class="overflow-x-auto no-scrollbar flex-1">
        <table class="w-full text-left border-collapse">
          <thead class="bg-surface/70 border-b border-outline-variant/60">
            <tr>
              <th class="px-5 py-3 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Kode</th>
              <th class="px-3 py-3 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Masyarakat</th>
              <th class="px-3 py-3 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Petugas</th>
              <th class="px-5 py-3 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant text-right">Status</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-outline-variant/60 text-xs">
            @forelse ($penjemputanTerbaru as $item)
              @php
                $st = strtolower((string) $item->status);
                $badgeSt = match ($st) {
                  'selesai'          => 'bg-success-container text-on-success-container',
                  'dalam_perjalanan' => 'bg-accent-container text-on-accent-container',
                  'dijadwalkan'      => 'bg-primary-container text-on-primary-container',
                  'dibatalkan'       => 'bg-error-container text-on-error-container',
                  default            => 'bg-warning-container text-on-warning-container',
                };
              @endphp
              <tr class="hover:bg-surface-container-low/80 transition-colors">
                <td class="px-5 py-3.5 font-mono font-semibold text-primary whitespace-nowrap">{{ $item->kode_penjemputan }}</td>
                <td class="px-3 py-3.5 font-semibold text-on-surface">{{ $item->masyarakat->name ?? '-' }}</td>
                <td class="px-3 py-3.5 text-on-surface-variant">{{ $item->petugas->name ?? 'Menunggu klaim' }}</td>
                <td class="px-5 py-3.5 text-right whitespace-nowrap">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-semibold text-[11px] {{ $badgeSt }}">
                    {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                  </span>
                </td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="px-5 py-12 text-center text-sm text-on-surface-variant">
                  Belum ada penjemputan terbaru.
                </td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </article>
  </section>
@endsection

@push('js')
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if (window.lucide) lucide.createIcons();

      const ctx = document.getElementById('grafikSetoran');
      if (ctx && typeof Chart !== 'undefined') {
        const primaryColor = getComputedStyle(document.documentElement)
          .getPropertyValue('--color-primary').trim() || '#1b5e20';

        new Chart(ctx, {
          type: 'bar',
          data: {
            labels: @json($labelBulan),
            datasets: [{
              label: 'Berat Sampah (kg)',
              data: @json($grafikBerat),
              backgroundColor: primaryColor,
              borderRadius: 10,
              borderSkipped: false,
              maxBarThickness: 32
            }]
          },
          options: {
            responsive: true,
            maintainAspectRatio: false,
            plugins: {
              legend: {
                display: false
              },
              tooltip: {
                padding: 10,
                cornerRadius: 12,
                callbacks: {
                  label: (context) => ` ${Number(context.raw || 0).toLocaleString('id-ID', { minimumFractionDigits: 2, maximumFractionDigits: 2 })} kg`
                }
              }
            },
            scales: {
              x: {
                grid: {
                  display: false
                },
                border: {
                  display: false
                }
              },
              y: {
                beginAtZero: true,
                border: {
                  display: false
                },
                grid: {
                  color: 'rgba(148, 163, 184, 0.16)'
                },
                ticks: {
                  precision: 0
                }
              }
            }
          }
        });
      }
    });
  </script>
@endpush