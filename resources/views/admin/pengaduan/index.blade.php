@extends('layouts.admin')

@section('title', 'Pengaduan - DESA-SIRKULAR')
@section('page-title', 'Pengaduan')
@section('page-description', 'Periksa laporan dan perkembangan pengaduan yang masuk dari pengguna desa.')

@section('content')
  @php
    $ringkasanUrut = [
        'menunggu' => 'Menunggu',
        'diajukan' => 'Diajukan',
        'diverifikasi' => 'Diverifikasi',
        'diproses' => 'Diproses',
        'menunggu-klarifikasi' => 'Menunggu Klarifikasi',
        'selesai' => 'Selesai',
        'ditolak' => 'Ditolak',
    ];
  @endphp

  <section aria-label="Ringkasan Status Pengaduan" class="reveal-up grid grid-cols-2 sm:grid-cols-3 xl:grid-cols-7 gap-3">
    @foreach ($ringkasanUrut as $statusKey => $statusLabel)
      <div class="card-edge rounded-2xl px-4 py-3">
        <p class="text-[11px] font-semibold text-on-surface-variant truncate">{{ $statusLabel }}</p>
        <p class="font-display font-bold text-2xl text-on-surface tabular-nums mt-1">{{ $ringkasanStatus[$statusKey] ?? 0 }}</p>
      </div>
    @endforeach
  </section>

  <section aria-label="Daftar Pengaduan" class="reveal-up card-edge rounded-3xl overflow-hidden">
    <header class="p-6 border-b border-outline-variant/60 flex flex-col gap-4 sm:flex-row sm:items-center sm:justify-between">
      <div>
        <h2 class="font-display font-bold text-xl text-on-surface">Daftar Pengaduan</h2>
        <p class="text-sm text-on-surface-variant mt-1">Laporan yang masuk di desa Anda beserta perkembangan penanganannya.</p>
      </div>
    </header>

    <div class="px-6 py-5 bg-surface/40 border-b border-outline-variant/60 grid grid-cols-1 sm:grid-cols-2 gap-4">
      <div class="flex flex-col gap-1.5">
        <label for="search-pengaduan" class="text-xs font-semibold text-on-surface-variant">Cari pengaduan</label>
        <div class="relative">
          <i data-lucide="search" aria-hidden="true" class="w-4 h-4 text-on-surface-variant absolute left-3 top-1/2 -translate-y-1/2"></i>
          <input type="search" id="search-pengaduan" oninput="filterPengaduan()"
            placeholder="Nomor, judul, pelapor, atau pihak dilaporkan"
            class="w-full pl-9 pr-4 py-2.5 rounded-2xl border border-outline-variant bg-surface-container text-sm text-on-surface focus:border-primary focus:ring-primary">
        </div>
      </div>
      <div class="flex flex-col gap-1.5">
        <label for="filter-pengaduan-status" class="text-xs font-semibold text-on-surface-variant">Filter status</label>
        <select id="filter-pengaduan-status" onchange="filterPengaduan()"
          class="w-full px-4 py-2.5 rounded-2xl border border-outline-variant bg-surface-container text-sm text-on-surface focus:border-primary focus:ring-primary">
          <option value="">Semua Status</option>
          <option value="menunggu">Menunggu</option>
          <option value="diajukan">Diajukan</option>
          <option value="diverifikasi">Diverifikasi</option>
          <option value="diproses">Diproses</option>
          <option value="menunggu-klarifikasi">Menunggu Klarifikasi</option>
          <option value="selesai">Selesai</option>
          <option value="ditolak">Ditolak</option>
        </select>
      </div>
    </div>

    <div class="overflow-x-auto">
      <table id="tabel-pengaduan" class="w-full min-w-[940px] text-left border-collapse">
        <thead class="bg-surface/70 border-b border-outline-variant/60">
          <tr>
            <th scope="col" class="px-6 py-4 text-xs font-bold text-on-surface-variant">Nomor Laporan</th>
            <th scope="col" class="px-6 py-4 text-xs font-bold text-on-surface-variant">Pelapor</th>
            <th scope="col" class="px-6 py-4 text-xs font-bold text-on-surface-variant">Kategori</th>
            <th scope="col" class="px-6 py-4 text-xs font-bold text-on-surface-variant">Pihak Dilaporkan</th>
            <th scope="col" class="px-6 py-4 text-xs font-bold text-on-surface-variant">Tanggal</th>
            <th scope="col" class="px-6 py-4 text-xs font-bold text-on-surface-variant">Status</th>
            <th scope="col" class="px-6 py-4 text-xs font-bold text-on-surface-variant text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant/60">
          @forelse ($laporans as $laporan)
            @php
              $statusClasses = [
                  'menunggu' => 'bg-warning-container text-on-warning-container',
                  'diajukan' => 'bg-primary-container text-on-primary-container',
                  'diverifikasi' => 'bg-success-container text-on-success-container',
                  'diproses' => 'bg-primary text-on-primary',
                  'menunggu-klarifikasi' => 'bg-warning-container text-on-warning-container',
                  'selesai' => 'bg-success text-on-primary',
                  'ditolak' => 'bg-error-container text-on-error-container',
              ];
            @endphp
            <tr class="baris-pengaduan hover:bg-surface-container-low" data-status="{{ $laporan->status }}">
              <td class="px-6 py-4">
                <span class="font-mono text-sm font-semibold text-primary whitespace-nowrap">{{ $laporan->kode_laporan }}</span>
                <span class="block text-sm text-on-surface mt-1 max-w-[260px] truncate">{{ $laporan->judul }}</span>
              </td>
              <td class="px-6 py-4">
                <span class="block text-sm font-medium text-on-surface">{{ $laporan->pelapor?->name ?? '-' }}</span>
                <span class="block text-xs text-on-surface-variant mt-1">{{ $laporan->pelapor?->role_label ?? '-' }}</span>
              </td>
              <td class="px-6 py-4 text-sm text-on-surface">{{ $laporan->kategori }}</td>
              <td class="px-6 py-4 text-sm text-on-surface">{{ $laporan->terlapor?->name ?? '-' }}</td>
              <td class="px-6 py-4 text-sm text-on-surface-variant whitespace-nowrap">{{ $laporan->created_at->locale('id')->translatedFormat('d M Y') }}</td>
              <td class="px-6 py-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full font-semibold text-xs {{ $statusClasses[$laporan->status] ?? 'bg-surface-container text-on-surface-variant' }}">
                  {{ \Illuminate\Support\Str::headline(str_replace('-', ' ', $laporan->status)) }}
                </span>
              </td>
              <td class="px-6 py-4 text-right whitespace-nowrap">
                <a href="{{ route('admin.pengaduan.show', $laporan->kode_laporan) }}"
                  class="inline-flex items-center gap-2 px-3.5 py-2 rounded-full ring-1 ring-outline-variant bg-surface-container text-on-surface hover:bg-surface font-semibold text-xs transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                  <i data-lucide="eye" aria-hidden="true" class="w-4 h-4"></i>
                  <span>Periksa</span>
                </a>
              </td>
            </tr>
          @empty
            <tr class="baris-kosong">
              <td colspan="7" class="px-6 py-14 text-center">
                <i data-lucide="file-text" aria-hidden="true" class="w-9 h-9 mx-auto text-on-surface-variant"></i>
                <p class="font-display font-bold text-base text-on-surface mt-3">Belum ada pengaduan.</p>
                <p class="mt-1 text-sm text-on-surface-variant">Pengaduan yang melibatkan pengguna desa akan tercatat di sini.</p>
              </td>
            </tr>
          @endforelse
          <tr id="pengaduan-tidak-ditemukan" class="hidden">
            <td colspan="7" class="px-6 py-14 text-center">
              <p class="font-display font-bold text-base text-on-surface">Pengaduan tidak ditemukan.</p>
              <p class="mt-1 text-sm text-on-surface-variant">Coba kata kunci lain atau ubah filter status.</p>
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <footer class="border-t border-outline-variant/60 bg-surface/40 px-6 py-4 flex flex-col gap-3 sm:flex-row sm:items-center sm:justify-between">
      <p class="text-xs text-on-surface-variant">{{ $laporans->firstItem() ?? 0 }}–{{ $laporans->lastItem() ?? 0 }} dari {{ $laporans->total() }} pengaduan</p>
      @if ($laporans->hasPages())
        {{ $laporans->links() }}
      @endif
    </footer>
  </section>

  <script>
    function filterPengaduan() {
      const query = document.getElementById('search-pengaduan').value.trim().toLowerCase();
      const status = document.getElementById('filter-pengaduan-status').value;
      const rows = document.querySelectorAll('#tabel-pengaduan tr.baris-pengaduan');
      const emptyRow = document.querySelector('#tabel-pengaduan tr.baris-kosong');
      const noResultsRow = document.getElementById('pengaduan-tidak-ditemukan');
      let visibleRows = 0;

      rows.forEach((row) => {
        const matchesText = !query || row.innerText.toLowerCase().includes(query);
        const matchesStatus = !status || row.dataset.status === status;
        const visible = matchesText && matchesStatus;

        row.classList.toggle('hidden', !visible);
        if (visible) visibleRows++;
      });

      emptyRow?.classList.toggle('hidden', rows.length > 0);
      noResultsRow.classList.toggle('hidden', rows.length === 0 || visibleRows > 0);
    }

    document.addEventListener('DOMContentLoaded', () => {
      if (window.lucide) lucide.createIcons();
    });
  </script>
@endsection
