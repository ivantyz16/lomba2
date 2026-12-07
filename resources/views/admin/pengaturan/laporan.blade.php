@extends('layouts.admin')

@section('title', 'Laporan — DESA-SIRKULAR')
@section('page-title', 'Laporan Aktivitas')
@section('page-description', 'Ringkasan dan laporan komprehensif aktivitas pengelolaan sampah desa.')

@section('content')
  <!-- Filter Laporan -->
  <section aria-label="Filter Periode Laporan" class="reveal-up card-edge rounded-3xl p-6">
    <form action="{{ route('admin.laporan.index') }}" method="GET" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-12 gap-4 items-end">
      <div class="lg:col-span-3 flex flex-col gap-1.5">
        <label for="tanggal_mulai" class="text-xs font-semibold text-on-surface">Tanggal Mulai</label>
        <input type="date" id="tanggal_mulai" name="tanggal_mulai" value="{{ $tanggalMulai }}"
          class="rounded-2xl border border-outline-variant bg-surface/80 px-4 py-2 text-xs text-on-surface focus:border-primary focus:bg-surface-container focus:ring-primary">
      </div>

      <div class="lg:col-span-3 flex flex-col gap-1.5">
        <label for="tanggal_selesai" class="text-xs font-semibold text-on-surface">Tanggal Selesai</label>
        <input type="date" id="tanggal_selesai" name="tanggal_selesai" value="{{ $tanggalSelesai }}"
          class="rounded-2xl border border-outline-variant bg-surface/80 px-4 py-2 text-xs text-on-surface focus:border-primary focus:bg-surface-container focus:ring-primary">
      </div>

      <div class="lg:col-span-3 flex flex-col gap-1.5">
        <label for="bank_sampah_id" class="text-xs font-semibold text-on-surface">Unit Bank Sampah</label>
        <select id="bank_sampah_id" name="bank_sampah_id"
          class="rounded-2xl border border-outline-variant bg-surface/80 px-4 py-2 text-xs font-medium text-on-surface focus:border-primary focus:bg-surface-container focus:ring-primary cursor-pointer">
          <option value="">Semua Bank Sampah</option>
          @foreach ($bankSampah as $bank)
            <option value="{{ $bank->id }}" @selected($bankId == $bank->id)>
              {{ $bank->nama_bank }}
            </option>
          @endforeach
        </select>
      </div>

      <div class="lg:col-span-3 flex items-center gap-2.5">
        <button type="submit"
          class="flex-1 inline-flex items-center justify-center gap-2 px-5 py-2.5 rounded-full bg-primary text-on-primary hover:bg-primary-hover font-semibold text-xs shadow-xs transition">
          <i data-lucide="filter" class="w-3.5 h-3.5 text-accent"></i>
          <span>Filter</span>
        </button>

        <a href="{{ route('admin.laporan.index') }}"
          class="inline-flex items-center justify-center px-4 py-2.5 rounded-full ring-1 ring-outline-variant bg-surface-container text-on-surface hover:bg-surface font-semibold text-xs transition">
          Reset
        </a>
      </div>
    </form>
  </section>

  <!-- KPI Cards (Gaya Bento Card-Edge) -->
  <section aria-label="Ringkasan Statistik Laporan" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 items-stretch">
    <!-- Card 1: Total Setoran (Featured Primary Card) -->
    <article class="reveal-up card-edge-primary rounded-3xl text-on-primary p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 40ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-white/12 ring-1 ring-white/20 text-on-primary">
          <i data-lucide="recycle" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-success-container text-on-success-container font-semibold text-xs tabular-nums">
          {{ number_format($totalBeratSetoran, 2, ',', '.') }} kg
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-primary-container/90">Total Setoran</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl tracking-tight tabular-nums">
            {{ number_format($totalSetoran, 0, ',', '.') }}
          </span>
          <span class="font-display text-sm font-medium text-primary-container/80">Transaksi</span>
        </div>
      </div>
    </article>

    <!-- Card 2: Nilai Setoran -->
    <article class="reveal-up card-edge rounded-3xl p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 90ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-success-container/80 ring-1 ring-success/20 text-success">
          <i data-lucide="wallet" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-success-container text-on-success-container font-semibold text-xs">
          Setoran Warga
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-on-surface-variant">Nilai Setoran</h2>
        <div class="mt-1">
          <span class="font-display font-bold text-2xl sm:text-3xl text-on-surface tracking-tight tabular-nums">
            Rp{{ number_format($totalNilaiSetoran, 0, ',', '.') }}
          </span>
        </div>
      </div>
    </article>

    <!-- Card 3: Penjemputan -->
    <article class="reveal-up card-edge rounded-3xl p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 140ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-warning-container/80 ring-1 ring-warning/25 text-on-warning-container">
          <i data-lucide="truck" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-warning-container text-on-warning-container font-semibold text-xs">
          Penjemputan
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-on-surface-variant">Total Penjemputan</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl text-on-surface tracking-tight tabular-nums">
            {{ number_format($totalPenjemputan, 0, ',', '.') }}
          </span>
          <span class="font-display text-sm font-bold text-on-surface-variant">Permintaan</span>
        </div>
      </div>
    </article>

    <!-- Card 4: Pembelian Mitra -->
    <article class="reveal-up card-edge rounded-3xl p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 190ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-accent-container/80 ring-1 ring-warning/25 text-on-accent-container">
          <i data-lucide="shopping-bag" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-accent-container text-on-accent-container font-semibold text-xs tabular-nums">
          Rp{{ number_format($totalNilaiPembelian, 0, ',', '.') }}
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-on-surface-variant">Pembelian Mitra</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl text-on-surface tracking-tight tabular-nums">
            {{ number_format($totalPembelian, 0, ',', '.') }}
          </span>
          <span class="font-display text-sm font-bold text-on-surface-variant">Transaksi</span>
        </div>
      </div>
    </article>
  </section>

  <!-- Navigasi Tab Pill -->
  <div role="tablist" aria-label="Kategori Laporan" class="reveal-up flex flex-wrap items-center gap-2">
    <button type="button" role="tab" aria-selected="true" data-tab-target="panel-setoran"
      class="laporan-tab-btn inline-flex items-center gap-2 px-4 py-2 rounded-full bg-primary text-on-primary font-semibold text-xs shadow-xs transition">
      <i data-lucide="recycle" class="w-3.5 h-3.5"></i>
      <span>Setoran</span>
    </button>

    <button type="button" role="tab" aria-selected="false" data-tab-target="panel-penjemputan"
      class="laporan-tab-btn inline-flex items-center gap-2 px-4 py-2 rounded-full ring-1 ring-outline-variant bg-surface-container text-on-surface-variant hover:text-on-surface hover:bg-surface font-semibold text-xs transition">
      <i data-lucide="truck" class="w-3.5 h-3.5"></i>
      <span>Penjemputan</span>
    </button>

    <button type="button" role="tab" aria-selected="false" data-tab-target="panel-pembelian"
      class="laporan-tab-btn inline-flex items-center gap-2 px-4 py-2 rounded-full ring-1 ring-outline-variant bg-surface-container text-on-surface-variant hover:text-on-surface hover:bg-surface font-semibold text-xs transition">
      <i data-lucide="shopping-bag" class="w-3.5 h-3.5"></i>
      <span>Pembelian Mitra</span>
    </button>

    <button type="button" role="tab" aria-selected="false" data-tab-target="panel-stok"
      class="laporan-tab-btn inline-flex items-center gap-2 px-4 py-2 rounded-full ring-1 ring-outline-variant bg-surface-container text-on-surface-variant hover:text-on-surface hover:bg-surface font-semibold text-xs transition">
      <i data-lucide="package" class="w-3.5 h-3.5"></i>
      <span>Stok</span>
    </button>

    <button type="button" role="tab" aria-selected="false" data-tab-target="panel-saldo"
      class="laporan-tab-btn inline-flex items-center gap-2 px-4 py-2 rounded-full ring-1 ring-outline-variant bg-surface-container text-on-surface-variant hover:text-on-surface hover:bg-surface font-semibold text-xs transition">
      <i data-lucide="arrow-left-right" class="w-3.5 h-3.5"></i>
      <span>Mutasi Saldo</span>
    </button>
  </div>

  <!-- TAB 1: SETORAN -->
  <section id="panel-setoran" role="tabpanel" class="laporan-tab-panel card-edge rounded-3xl overflow-hidden">
    <header class="p-6 pb-4 border-b border-outline-variant/60">
      <h2 class="font-display font-bold text-xl text-on-surface">Laporan Setoran Sampah</h2>
      <p class="text-xs text-on-surface-variant mt-0.5">Catatan setoran sampah warga pada periode terpilih.</p>
    </header>
    <div class="overflow-x-auto no-scrollbar">
      <table class="w-full text-left border-collapse">
        <thead class="bg-surface/70 border-b border-outline-variant/60">
          <tr>
            <th class="px-6 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Kode Setoran</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Masyarakat</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Bank Sampah</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Tanggal</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant text-right">Berat</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant text-right">Nilai</th>
            <th class="px-6 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant/60 text-xs">
          @forelse ($dataSetoran as $item)
            <tr class="hover:bg-surface-container-low/80 transition-colors">
              <td class="px-6 py-3.5 font-mono font-semibold text-primary whitespace-nowrap">{{ $item->kode_setoran }}</td>
              <td class="px-4 py-3.5 font-semibold text-on-surface">{{ $item->masyarakat->name ?? '-' }}</td>
              <td class="px-4 py-3.5 text-on-surface-variant">{{ $item->bankSampah->nama_bank ?? '-' }}</td>
              <td class="px-4 py-3.5 tabular-nums whitespace-nowrap">{{ $item->tanggal_setoran?->format('d M Y') ?? '-' }}</td>
              <td class="px-4 py-3.5 font-mono text-right tabular-nums whitespace-nowrap">{{ number_format($item->total_berat, 2, ',', '.') }} kg</td>
              <td class="px-4 py-3.5 font-mono font-semibold text-right tabular-nums whitespace-nowrap">Rp{{ number_format($item->total_nilai, 0, ',', '.') }}</td>
              <td class="px-6 py-3.5 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-success-container text-on-success-container font-semibold text-[11px]">
                  {{ ucfirst($item->status) }}
                </span>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="px-6 py-12 text-center text-sm text-on-surface-variant">Belum ada data setoran pada periode ini.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  <!-- TAB 2: PENJEMPUTAN -->
  <section id="panel-penjemputan" role="tabpanel" class="laporan-tab-panel hidden card-edge rounded-3xl overflow-hidden">
    <header class="p-6 pb-4 border-b border-outline-variant/60">
      <h2 class="font-display font-bold text-xl text-on-surface">Laporan Penjemputan</h2>
      <p class="text-xs text-on-surface-variant mt-0.5">Riwayat permintaan dan penugasan penjemputan sampah warga.</p>
    </header>
    <div class="overflow-x-auto no-scrollbar">
      <table class="w-full text-left border-collapse">
        <thead class="bg-surface/70 border-b border-outline-variant/60">
          <tr>
            <th class="px-6 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Kode</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Masyarakat</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Bank Sampah</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Petugas</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Jadwal</th>
            <th class="px-6 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant/60 text-xs">
          @forelse ($dataPenjemputan as $item)
            <tr class="hover:bg-surface-container-low/80 transition-colors">
              <td class="px-6 py-3.5 font-mono font-semibold text-primary whitespace-nowrap">{{ $item->kode_penjemputan }}</td>
              <td class="px-4 py-3.5 font-semibold text-on-surface">{{ $item->masyarakat->name ?? '-' }}</td>
              <td class="px-4 py-3.5 text-on-surface-variant">{{ $item->bankSampah->nama_bank ?? '-' }}</td>
              <td class="px-4 py-3.5 text-on-surface">{{ $item->petugas->name ?? '-' }}</td>
              <td class="px-4 py-3.5 font-mono tabular-nums whitespace-nowrap">{{ $item->jadwal_penjemputan?->format('d M Y, H:i') ?? '-' }}</td>
              <td class="px-6 py-3.5 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-primary-container text-on-primary-container font-semibold text-[11px]">
                  {{ ucfirst(str_replace('_', ' ', $item->status)) }}
                </span>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-6 py-12 text-center text-sm text-on-surface-variant">Belum ada data penjemputan pada periode ini.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  <!-- TAB 3: PEMBELIAN MITRA -->
  <section id="panel-pembelian" role="tabpanel" class="laporan-tab-panel hidden card-edge rounded-3xl overflow-hidden">
    <header class="p-6 pb-4 border-b border-outline-variant/60">
      <h2 class="font-display font-bold text-xl text-on-surface">Laporan Pembelian Mitra</h2>
      <p class="text-xs text-on-surface-variant mt-0.5">Rekap transaksi penjualan stok sampah terpilah ke mitra daur ulang.</p>
    </header>
    <div class="overflow-x-auto no-scrollbar">
      <table class="w-full text-left border-collapse">
        <thead class="bg-surface/70 border-b border-outline-variant/60">
          <tr>
            <th class="px-6 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Kode Pembelian</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Mitra</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Bank Sampah</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Tanggal</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant text-right">Berat</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant text-right">Total Harga</th>
            <th class="px-6 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Status</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant/60 text-xs">
          @forelse ($dataPembelian as $item)
            <tr class="hover:bg-surface-container-low/80 transition-colors">
              <td class="px-6 py-3.5 font-mono font-semibold text-primary whitespace-nowrap">{{ $item->kode_pembelian }}</td>
              <td class="px-4 py-3.5 font-semibold text-on-surface">{{ $item->mitra->name ?? '-' }}</td>
              <td class="px-4 py-3.5 text-on-surface-variant">{{ $item->bankSampah->nama_bank ?? '-' }}</td>
              <td class="px-4 py-3.5 tabular-nums whitespace-nowrap">{{ $item->tanggal_pengajuan?->format('d M Y') ?? '-' }}</td>
              <td class="px-4 py-3.5 font-mono text-right tabular-nums whitespace-nowrap">{{ number_format($item->total_berat, 2, ',', '.') }} kg</td>
              <td class="px-4 py-3.5 font-mono font-semibold text-right tabular-nums whitespace-nowrap">Rp{{ number_format($item->total_harga, 0, ',', '.') }}</td>
              <td class="px-6 py-3.5 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-0.5 rounded-full bg-accent-container text-on-accent-container font-semibold text-[11px]">
                  {{ ucfirst($item->status) }}
                </span>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="px-6 py-12 text-center text-sm text-on-surface-variant">Belum ada data pembelian mitra pada periode ini.</td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>
  </section>

  <!-- TAB 4: STOK -->
  <div id="panel-stok" role="tabpanel" class="laporan-tab-panel hidden flex flex-col gap-5">
    <div class="grid grid-cols-1 sm:grid-cols-2 gap-5">
      <article class="card-edge rounded-3xl p-6 flex items-center justify-between">
        <div>
          <span class="text-xs font-medium text-on-surface-variant">Total Stok Tersedia</span>
          <p class="font-display font-bold text-2xl sm:text-3xl text-primary tabular-nums mt-1">
            {{ number_format($totalStokTersedia, 2, ',', '.') }} <span class="text-sm font-normal text-on-surface-variant">kg</span>
          </p>
        </div>
        <span class="w-11 h-11 rounded-2xl bg-primary-container/70 text-primary inline-flex items-center justify-center">
          <i data-lucide="package" class="w-5 h-5"></i>
        </span>
      </article>

      <article class="card-edge rounded-3xl p-6 flex items-center justify-between">
        <div>
          <span class="text-xs font-medium text-on-surface-variant">Total Stok Dipesan</span>
          <p class="font-display font-bold text-2xl sm:text-3xl text-on-surface tabular-nums mt-1">
            {{ number_format($totalStokDipesan, 2, ',', '.') }} <span class="text-sm font-normal text-on-surface-variant">kg</span>
          </p>
        </div>
        <span class="w-11 h-11 rounded-2xl bg-accent-container/80 text-on-accent-container inline-flex items-center justify-center">
          <i data-lucide="shopping-bag" class="w-5 h-5"></i>
        </span>
      </article>
    </div>

    <section class="card-edge rounded-3xl overflow-hidden">
      <header class="p-6 pb-4 border-b border-outline-variant/60">
        <h2 class="font-display font-bold text-xl text-on-surface">Rincian Stok Sampah</h2>
      </header>
      <div class="overflow-x-auto no-scrollbar">
        <table class="w-full text-left border-collapse">
          <thead class="bg-surface/70 border-b border-outline-variant/60">
            <tr>
              <th class="px-6 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Bank Sampah</th>
              <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Kategori</th>
              <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant text-right">Stok Tersedia</th>
              <th class="px-6 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant text-right">Stok Dipesan</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-outline-variant/60 text-xs">
            @forelse ($dataStok as $item)
              <tr class="hover:bg-surface-container-low/80 transition-colors">
                <td class="px-6 py-3.5 font-semibold text-on-surface">{{ $item->bankSampah->nama_bank ?? '-' }}</td>
                <td class="px-4 py-3.5 text-on-surface">{{ $item->kategoriSampah->nama_kategori ?? '-' }}</td>
                <td class="px-4 py-3.5 font-mono font-semibold text-primary text-right tabular-nums">{{ number_format($item->jumlah_tersedia, 2, ',', '.') }} kg</td>
                <td class="px-6 py-3.5 font-mono text-on-surface-variant text-right tabular-nums">{{ number_format($item->jumlah_dipesan, 2, ',', '.') }} kg</td>
              </tr>
            @empty
              <tr>
                <td colspan="4" class="px-6 py-12 text-center text-sm text-on-surface-variant">Belum ada data stok.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>

    <section class="card-edge rounded-3xl overflow-hidden">
      <header class="p-6 pb-4 border-b border-outline-variant/60">
        <h2 class="font-display font-bold text-xl text-on-surface">Rekap Stok per Bank Sampah</h2>
      </header>
      <div class="overflow-x-auto no-scrollbar">
        <table class="w-full text-left border-collapse">
          <thead class="bg-surface/70 border-b border-outline-variant/60">
            <tr>
              <th class="px-6 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Bank Sampah</th>
              <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant text-right">Stok Tersedia</th>
              <th class="px-6 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant text-right">Stok Dipesan</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-outline-variant/60 text-xs">
            @forelse ($ringkasanStokBank as $item)
              <tr class="hover:bg-surface-container-low/80 transition-colors">
                <td class="px-6 py-3.5 font-semibold text-on-surface">{{ $item->nama_bank }}</td>
                <td class="px-4 py-3.5 font-mono font-semibold text-primary text-right tabular-nums">{{ number_format($item->total_stok ?? 0, 2, ',', '.') }} kg</td>
                <td class="px-6 py-3.5 font-mono text-on-surface-variant text-right tabular-nums">{{ number_format($item->total_dipesan ?? 0, 2, ',', '.') }} kg</td>
              </tr>
            @empty
              <tr>
                <td colspan="3" class="px-6 py-12 text-center text-sm text-on-surface-variant">Belum ada rekap stok bank sampah.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </div>

  <!-- TAB 5: MUTASI SALDO -->
  <div id="panel-saldo" role="tabpanel" class="laporan-tab-panel hidden flex flex-col gap-5">
    <article class="card-edge rounded-3xl p-6 flex items-center justify-between">
      <div>
        <span class="text-xs font-medium text-on-surface-variant">Total Nominal Mutasi ({{ number_format($totalMutasiSaldo, 0, ',', '.') }} transaksi)</span>
        <p class="font-display font-bold text-2xl sm:text-3xl text-on-surface tabular-nums mt-1">
          Rp{{ number_format($totalNominalMutasi, 0, ',', '.') }}
        </p>
      </div>
      <span class="w-11 h-11 rounded-2xl bg-success-container/80 text-success inline-flex items-center justify-center">
        <i data-lucide="arrow-left-right" class="w-5 h-5"></i>
      </span>
    </article>

    <section class="card-edge rounded-3xl overflow-hidden">
      <header class="p-6 pb-4 border-b border-outline-variant/60">
        <h2 class="font-display font-bold text-xl text-on-surface">Riwayat Mutasi Saldo</h2>
      </header>
      <div class="overflow-x-auto no-scrollbar">
        <table class="w-full text-left border-collapse">
          <thead class="bg-surface/70 border-b border-outline-variant/60">
            <tr>
              <th class="px-6 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Tanggal</th>
              <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Jenis</th>
              <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Arah</th>
              <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant text-right">Nominal</th>
              <th class="px-6 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Keterangan</th>
            </tr>
          </thead>
          <tbody class="divide-y divide-outline-variant/60 text-xs">
            @forelse ($dataMutasiSaldo as $item)
              @php($isMasuk = in_array(strtolower((string) $item->arah), ['masuk', 'kredit', 'in']))
              <tr class="hover:bg-surface-container-low/80 transition-colors">
                <td class="px-6 py-3.5 font-mono tabular-nums whitespace-nowrap">{{ $item->created_at?->format('d M Y, H:i') ?? '-' }}</td>
                <td class="px-4 py-3.5 font-semibold text-on-surface">{{ ucfirst($item->jenis) }}</td>
                <td class="px-4 py-3.5 whitespace-nowrap">
                  <span class="inline-flex items-center px-2.5 py-0.5 rounded-full font-semibold text-[11px] {{ $isMasuk ? 'bg-success-container text-on-success-container' : 'bg-warning-container text-on-warning-container' }}">
                    {{ ucfirst($item->arah) }}
                  </span>
                </td>
                <td class="px-4 py-3.5 font-mono font-semibold text-right tabular-nums whitespace-nowrap">
                  Rp{{ number_format($item->nominal, 0, ',', '.') }}
                </td>
                <td class="px-6 py-3.5 text-on-surface-variant">{{ $item->keterangan ?? '-' }}</td>
              </tr>
            @empty
              <tr>
                <td colspan="5" class="px-6 py-12 text-center text-sm text-on-surface-variant">Belum ada mutasi saldo pada periode ini.</td>
              </tr>
            @endforelse
          </tbody>
        </table>
      </div>
    </section>
  </div>
@endsection

@push('js')
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if (window.lucide) lucide.createIcons();

      const tabButtons = document.querySelectorAll('.laporan-tab-btn');
      const tabPanels  = document.querySelectorAll('.laporan-tab-panel');

      const activeClasses   = ['bg-primary', 'text-on-primary', 'shadow-xs'];
      const inactiveClasses = ['ring-1', 'ring-outline-variant', 'bg-surface-container', 'text-on-surface-variant', 'hover:text-on-surface', 'hover:bg-surface'];

      tabButtons.forEach(btn => {
        btn.addEventListener('click', () => {
          const targetId = btn.dataset.tabTarget;

          tabButtons.forEach(b => {
            b.setAttribute('aria-selected', 'false');
            b.classList.remove(...activeClasses);
            b.classList.add(...inactiveClasses);
          });

          btn.setAttribute('aria-selected', 'true');
          btn.classList.remove(...inactiveClasses);
          btn.classList.add(...activeClasses);

          tabPanels.forEach(panel => {
            panel.classList.toggle('hidden', panel.id !== targetId);
          });
        });
      });
    });
  </script>
@endpush