@extends('layouts.admin')

@section('title', 'Monitoring Stok — DESA-SIRKULAR')
@section('page-title', 'Monitoring Stok')
@section('page-description', 'Pantau ketersediaan stok sampah dan alokasi pesanan di seluruh unit Bank Sampah.')

@section('content')
  {{-- NOTIFIKASI --}}
  @if(session('success'))
    <div role="alert" class="reveal-up card-edge rounded-2xl p-4 border border-success/30 bg-success-container text-on-success-container text-xs flex items-center gap-2.5">
      <i data-lucide="check-circle-2" class="w-4 h-4 text-success shrink-0"></i>
      <span class="font-medium">{{ session('success') }}</span>
    </div>
  @endif

  {{-- KPI CARDS (Gaya Bento Card-Edge) --}}
  <section aria-label="Ringkasan Statistik Stok" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 items-stretch">
    <!-- Card 1: Total Stok Tersedia (Featured Primary Card) -->
    <article class="reveal-up card-edge-primary rounded-3xl text-on-primary p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 40ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-white/12 ring-1 ring-white/20 text-on-primary">
          <i data-lucide="package" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-success-container text-on-success-container font-semibold text-xs">
          Tersedia
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-primary-container/90">Total Stok Tersedia</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl tracking-tight tabular-nums">
            {{ number_format($totalStok, 2, ',', '.') }}
          </span>
          <span class="font-display text-sm font-medium text-primary-container/80">kg</span>
        </div>
      </div>
    </article>

    <!-- Card 2: Kategori Tersedia -->
    <article class="reveal-up card-edge rounded-3xl p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 90ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-success-container/80 ring-1 ring-success/20 text-success">
          <i data-lucide="layers" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-success-container text-on-success-container font-semibold text-xs">
          Aktif
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-on-surface-variant">Kategori Tersedia</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl text-on-surface tracking-tight tabular-nums">
            {{ $totalKategori }}
          </span>
          <span class="font-display text-sm font-bold text-success">Jenis</span>
        </div>
      </div>
    </article>

    <!-- Card 3: Stok Menipis -->
    <article class="reveal-up card-edge rounded-3xl p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 140ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-warning-container/80 ring-1 ring-warning/25 text-on-warning-container">
          <i data-lucide="alert-circle" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-warning-container text-on-warning-container font-semibold text-xs">
          &lt; 20 kg
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-on-surface-variant">Stok Menipis</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl text-on-surface tracking-tight tabular-nums">
            {{ $stokMenipis }}
          </span>
          <span class="font-display text-sm font-bold text-on-surface-variant">Item</span>
        </div>
      </div>
    </article>

    <!-- Card 4: Stok Dipesan -->
    <article class="reveal-up card-edge rounded-3xl p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 190ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-accent-container/80 ring-1 ring-warning/25 text-on-accent-container">
          <i data-lucide="shopping-bag" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-accent-container text-on-accent-container font-semibold text-xs">
          Dipesan Mitra
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-on-surface-variant">Stok Dipesan</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl text-on-surface tracking-tight tabular-nums">
            {{ number_format($ringkasanBank->sum('total_dipesan'), 2, ',', '.') }}
          </span>
          <span class="font-display text-sm font-bold text-on-surface-variant">kg</span>
        </div>
      </div>
    </article>
  </section>

  {{-- RINGKASAN SETIAP BANK SAMPAH --}}
  <section aria-label="Ringkasan Stok per Bank Sampah" class="reveal-up flex flex-col gap-4">
    <div class="flex flex-wrap items-end justify-between gap-2 px-1">
      <div>
        <h2 class="font-display font-bold text-xl text-on-surface leading-tight">Ringkasan per Unit Bank Sampah</h2>
        <p class="text-xs text-on-surface-variant mt-0.5">Perbandingan stok tersedia dan stok yang sedang dipesan mitra pada masing-masing unit.</p>
      </div>
    </div>

    <div class="grid grid-cols-1 md:grid-cols-2 xl:grid-cols-3 gap-5">
      @forelse($ringkasanBank as $bank)
        <article class="card-edge rounded-3xl p-6 flex flex-col justify-between gap-5">
          <div class="flex items-start justify-between gap-3">
            <div>
              <span class="font-mono text-[11px] font-semibold text-on-surface-variant uppercase tracking-wider">
                {{ $bank->kode_bank }}
              </span>
              <h3 class="font-display font-bold text-lg text-on-surface mt-0.5 leading-snug">
                {{ $bank->nama_bank }}
              </h3>
            </div>
            <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-primary-container/70 text-primary shrink-0">
              <i data-lucide="warehouse" class="w-5 h-5"></i>
            </span>
          </div>

          <div class="grid grid-cols-2 gap-3">
            <div class="p-3.5 rounded-2xl bg-surface/80 ring-1 ring-outline-variant/60">
              <p class="text-[11px] font-medium text-on-surface-variant">Stok Tersedia</p>
              <p class="font-display font-bold text-lg text-primary tabular-nums mt-1">
                {{ number_format($bank->total_stok ?? 0, 2, ',', '.') }}
                <span class="text-xs font-normal text-on-surface-variant">kg</span>
              </p>
            </div>
            <div class="p-3.5 rounded-2xl bg-surface/80 ring-1 ring-outline-variant/60">
              <p class="text-[11px] font-medium text-on-surface-variant">Stok Dipesan</p>
              <p class="font-display font-bold text-lg text-on-surface tabular-nums mt-1">
                {{ number_format($bank->total_dipesan ?? 0, 2, ',', '.') }}
                <span class="text-xs font-normal text-on-surface-variant">kg</span>
              </p>
            </div>
          </div>
        </article>
      @empty
        <div class="md:col-span-2 xl:col-span-3 card-edge rounded-3xl p-10 text-center text-sm text-on-surface-variant">
          Belum ada data Bank Sampah.
        </div>
      @endforelse
    </div>
  </section>

  {{-- TABEL DETAIL STOK --}}
  <section class="reveal-up card-edge rounded-3xl overflow-hidden">
    <div class="p-6 pb-4 border-b border-outline-variant/60 flex flex-wrap items-center justify-between gap-4">
      <div>
        <h2 class="font-display font-bold text-2xl text-on-surface leading-tight">Detail Stok Sampah</h2>
        <p class="text-xs text-on-surface-variant mt-1">Rincian stok berdasarkan unit Bank Sampah dan kategori sampah.</p>
      </div>

      <form action="{{ url()->current() }}" method="GET" class="flex flex-wrap items-center gap-2.5 w-full lg:w-auto">
        <div class="relative min-w-[210px] flex-1 sm:w-60">
          <i data-lucide="search" class="w-4 h-4 text-on-surface-variant absolute left-3.5 top-1/2 -translate-y-1/2"></i>
          <input
            type="search"
            name="search"
            value="{{ request('search') }}"
            placeholder="Cari bank atau kategori..."
            class="w-full pl-10 pr-4 py-2 rounded-full border border-outline-variant bg-surface/80 text-xs text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:bg-surface-container focus:ring-primary">
        </div>

        <select name="bank_sampah_id"
          class="rounded-full border border-outline-variant bg-surface/80 text-xs font-semibold text-on-surface py-2 pl-4 pr-9 focus:border-primary focus:bg-surface-container focus:ring-primary cursor-pointer">
          <option value="">Semua Bank Sampah</option>
          @foreach($bankSampah as $bank)
            <option value="{{ $bank->id }}" @selected(request('bank_sampah_id') == $bank->id)>
              {{ $bank->nama_bank }}
            </option>
          @endforeach
        </select>

        <button type="submit"
          class="inline-flex items-center gap-1.5 px-5 py-2 rounded-full bg-primary text-on-primary hover:bg-primary-hover font-semibold text-xs shadow-xs transition">
          <i data-lucide="filter" class="w-3.5 h-3.5 text-accent"></i>
          <span>Filter</span>
        </button>

        @if(request()->filled('search') || request()->filled('bank_sampah_id'))
          <a href="{{ url()->current() }}"
            class="inline-flex items-center px-4 py-2 rounded-full ring-1 ring-outline-variant bg-surface-container text-on-surface hover:bg-surface font-semibold text-xs transition">
            Reset
          </a>
        @endif
      </form>
    </div>

    <div class="overflow-x-auto no-scrollbar">
      <table class="w-full text-left border-collapse">
        <thead class="bg-surface/70 border-b border-outline-variant/60">
          <tr>
            <th class="px-6 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant w-14">No.</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Bank Sampah</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Kategori</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Stok Tersedia</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Stok Dipesan</th>
            <th class="px-6 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Status</th>
          </tr>
        </thead>

        <tbody class="divide-y divide-outline-variant/60 text-sm">
          @forelse($stok as $item)
            @php
              $jumlah = (float) $item->jumlah_tersedia;

              if ($jumlah <= 0) {
                  $status = 'Kosong';
                  $warna = 'bg-error-container text-on-error-container';
                  $dot = 'bg-error';
              } elseif ($jumlah < 20) {
                  $status = 'Menipis';
                  $warna = 'bg-warning-container text-on-warning-container';
                  $dot = 'bg-warning';
              } else {
                  $status = 'Tersedia';
                  $warna = 'bg-success-container text-on-success-container';
                  $dot = 'bg-success';
              }
            @endphp

            <tr class="hover:bg-surface-container-low/80 transition-colors">
              <td class="px-6 py-4 font-mono text-xs text-on-surface-variant tabular-nums">
                {{ ($stok->firstItem() ?? 1) + $loop->index }}
              </td>
              <td class="px-4 py-4">
                <div class="font-semibold text-on-surface">
                  {{ $item->bankSampah->nama_bank ?? '-' }}
                </div>
                <div class="font-mono text-xs text-on-surface-variant">
                  {{ $item->bankSampah->kode_bank ?? '-' }}
                </div>
              </td>
              <td class="px-4 py-4 font-medium text-on-surface">
                {{ $item->kategoriSampah->nama_kategori ?? '-' }}
              </td>
              <td class="px-4 py-4 font-mono text-xs font-semibold text-primary tabular-nums whitespace-nowrap">
                {{ number_format($jumlah, 2, ',', '.') }} kg
              </td>
              <td class="px-4 py-4 font-mono text-xs text-on-surface-variant tabular-nums whitespace-nowrap">
                {{ number_format($item->jumlah_dipesan, 2, ',', '.') }} kg
              </td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full font-semibold text-xs {{ $warna }}">
                  <span class="w-1.5 h-1.5 rounded-full {{ $dot }}"></span>
                  {{ $status }}
                </span>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="6" class="px-6 py-12 text-center text-on-surface-variant text-sm">
                Data stok belum tersedia.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    @if($stok->hasPages())
      <div class="px-6 py-4 border-t border-outline-variant/60 bg-surface/40">
        {{ $stok->links() }}
      </div>
    @endif
  </section>
@endsection