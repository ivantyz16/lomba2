@extends('layouts.app')

@section('title', 'Monitoring Stok Sampah - DESA-SIRKULAR')
@section('page-title', 'Monitoring Stok Sampah')
@section('page-description', 'Pantau ketersediaan stok sampah per kategori dan riwayat mutasi otomatis dari transaksi.')

@section('content')
    <section class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-lg items-stretch">
          <article class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between">
              <div>
                <span class="font-label text-label-md text-on-surface-variant">Total kategori</span>
                <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">{{ number_format($totalKategori, 0, ',', '.') }}</h2>
              </div>
              <div class="w-10 h-10 rounded bg-primary-container text-primary flex items-center justify-center">
                <i data-lucide="tags" class="w-5 h-5"></i>
              </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Jenis sampah aktif</p>
          </article>

          <article class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between">
              <div>
                <span class="font-label text-label-md text-on-surface-variant">Total stok</span>
                <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">{{ rtrim(rtrim(number_format($totalStok, 2, ',', '.'), '0'), ',') }} kg</h2>
              </div>
              <div class="w-10 h-10 rounded bg-primary-container text-primary flex items-center justify-center">
                <i data-lucide="package" class="w-5 h-5"></i>
              </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Seluruh kategori (tersedia + dipesan)</p>
          </article>

          <article class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between">
              <div>
                <span class="font-label text-label-md text-on-surface-variant">Stok tersedia</span>
                <h2 class="font-headline text-display-md text-primary tabular-nums mt-xs">{{ rtrim(rtrim(number_format($stokTersedia, 2, ',', '.'), '0'), ',') }} kg</h2>
              </div>
              <div class="w-10 h-10 rounded bg-success-container text-success flex items-center justify-center">
                <i data-lucide="check-circle-2" class="w-5 h-5"></i>
              </div>
            </div>
            <p class="font-body text-body-sm text-success">Siap dijual</p>
          </article>

          <article class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-col justify-between gap-md">
            <div class="flex items-start justify-between">
              <div>
                <span class="font-label text-label-md text-on-surface-variant">Stok menipis</span>
                <h2 class="font-headline text-display-md text-on-surface tabular-nums mt-xs">{{ number_format($stokMenipis, 0, ',', '.') }}</h2>
              </div>
              <div class="w-10 h-10 rounded bg-warning-container text-on-warning-container flex items-center justify-center">
                <i data-lucide="alert-triangle" class="w-5 h-5"></i>
              </div>
            </div>
            <p class="font-body text-body-sm text-on-surface-variant">Stok &le; {{ $batasMenipis }} kg atau habis</p>
          </article>
        </section>

        <!-- 2. Tabel Stok Sampah -->
        <section class="bg-surface-container border border-outline-variant rounded-md shadow-sm overflow-hidden">
          <div class="p-xl border-b border-outline-variant flex flex-wrap items-center justify-between gap-md">
            <div class="flex flex-col gap-xs">
              <div class="flex items-center gap-sm">
                <h2 class="font-headline text-title-lg text-on-surface">Data Stok Sampah</h2>
                <span class="px-sm py-xs rounded-full bg-primary-container text-primary font-label text-label-sm">
                  {{ $bankSampah->nama_bank ?? 'Bank Sampah Aktif' }}
                </span>
              </div>
              <p class="font-body text-body-sm text-on-surface-variant">Stok diperbarui otomatis dari transaksi setoran dan pembelian mitra terkonfirmasi.</p>
            </div>
            <div class="flex flex-wrap items-center gap-sm">
              <select id="filter-stok-status" onchange="filterStok()" class="rounded border border-outline-variant bg-surface px-md py-sm text-body-sm">
                <option value="">Semua Status</option>
                <option value="tersedia">Tersedia</option>
                <option value="menipis">Menipis</option>
                <option value="habis">Habis</option>
              </select>
            </div>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead class="bg-surface border-b border-outline-variant">
                <tr>
                  <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Kategori</th>
                  <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Stok Tersedia</th>
                  <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Dipesan Mitra</th>
                  <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Status</th>
                </tr>
              </thead>
              <tbody id="tbody-stok" class="divide-y divide-outline-variant">
                @forelse ($daftarStok as $item)
                  @php
                    $badgeClass = match ($item['status_key']) {
                        'tersedia' => 'bg-success-container text-on-success-container',
                        'menipis'  => 'bg-warning-container text-on-warning-container',
                        default    => 'bg-error-container text-on-error-container',
                    };
                  @endphp
                  <tr data-status="{{ $item['status_key'] }}" class="hover:bg-surface-container-low">
                    <td class="px-lg py-md font-semibold">
                      {{ $item['nama_kategori'] }}
                      @if(!empty($item['kode']))
                        <span class="ml-xs font-mono text-mono-sm text-on-surface-variant">({{ $item['kode'] }})</span>
                      @endif
                    </td>
                    <td class="px-lg py-md font-mono text-mono-sm tabular-nums">
                      {{ rtrim(rtrim(number_format($item['jumlah_tersedia'], 2, ',', '.'), '0'), ',') }} {{ $item['satuan'] }}
                    </td>
                    <td class="px-lg py-md font-mono text-mono-sm text-on-surface-variant tabular-nums">
                      {{ rtrim(rtrim(number_format($item['jumlah_dipesan'], 2, ',', '.'), '0'), ',') }} {{ $item['satuan'] }}
                    </td>
                    <td class="px-lg py-md">
                      <span class="px-sm py-xs rounded-full {{ $badgeClass }} font-label text-label-sm">
                        {{ $item['status_label'] }}
                      </span>
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="4" class="px-lg py-xl text-center font-body text-body-sm text-on-surface-variant">
                      Belum ada kategori sampah aktif untuk ditampilkan.
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>

        <!-- 3. Riwayat Mutasi Stok -->
        <section class="bg-surface-container border border-outline-variant rounded-md shadow-sm overflow-hidden">
          <div class="p-xl border-b border-outline-variant flex flex-wrap items-center justify-between gap-md">
            <div class="flex flex-col gap-xs">
              <h2 class="font-headline text-title-lg text-on-surface">Riwayat mutasi stok</h2>
              <p class="font-body text-body-sm text-on-surface-variant">Perubahan stok otomatis dari transaksi setoran masuk dan pembelian mitra.</p>
            </div>
            <span class="px-sm py-xs rounded-full bg-surface border border-outline-variant font-label text-label-sm text-on-surface-variant">Hanya Baca</span>
          </div>

          <div class="overflow-x-auto">
            <table class="w-full text-left border-collapse">
              <thead class="bg-surface border-b border-outline-variant">
                <tr>
                  <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Tanggal</th>
                  <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Aktivitas</th>
                  <th class="px-lg py-md font-label text-label-md text-on-surface-variant">Kategori</th>
                  <th class="px-lg py-md font-label text-label-md text-on-surface-variant text-right">Perubahan</th>
                </tr>
              </thead>
              <tbody class="divide-y divide-outline-variant">
                @forelse ($riwayatMutasi as $mutasi)
                  @php
                    $isMasuk = ($mutasi->jenis_mutasi ?? $mutasi->tipe ?? '') === 'masuk' || (float) ($mutasi->jumlah ?? 0) > 0;
                    $nilai   = abs((float) ($mutasi->jumlah ?? $mutasi->perubahan ?? 0));
                    $satuan  = $mutasi->kategoriSampah->satuan ?? 'kg';
                    $aktivitas = $mutasi->keterangan
                        ?? ($isMasuk ? 'Setoran masuk' : 'Pembelian mitra');
                  @endphp
                  <tr class="hover:bg-surface-container-low">
                    <td class="px-lg py-md font-mono text-mono-sm tabular-nums">
                      {{ $mutasi->created_at?->format('d/m/y') }}
                    </td>
                    <td class="px-lg py-md">{{ $aktivitas }}</td>
                    <td class="px-lg py-md font-semibold">{{ $mutasi->kategoriSampah->nama_kategori ?? '-' }}</td>
                    <td class="px-lg py-md font-mono text-mono-sm font-semibold {{ $isMasuk ? 'text-success' : 'text-on-error-container' }} text-right tabular-nums">
                      {{ $isMasuk ? '+' : '-' }}{{ rtrim(rtrim(number_format($nilai, 2, ',', '.'), '0'), ',') }} {{ $satuan }}
                    </td>
                  </tr>
                @empty
                  <tr>
                    <td colspan="4" class="px-lg py-xl text-center font-body text-body-sm text-on-surface-variant">
                      Belum ada riwayat mutasi stok tercatat.
                    </td>
                  </tr>
                @endforelse
              </tbody>
            </table>
          </div>
        </section>
      </main>
    </div>
  </div>

  <dialog id="modal-keluar" role="alertdialog" aria-labelledby="modal-keluar-title" class="rounded-md border border-outline-variant bg-surface-container text-on-surface p-0 w-full max-w-md shadow-lg backdrop:bg-primary-deep/40">
    <header class="px-xl py-lg border-b border-outline-variant"><h2 id="modal-keluar-title" class="font-headline text-title-lg">Keluar dari Aplikasi?</h2></header>
    <div class="p-xl"><p class="font-body text-body-md text-on-surface-variant">Apakah Anda yakin ingin mengakhiri sesi dan keluar dari DESA-SIRKULAR?</p></div>
    <footer class="flex items-center justify-end gap-sm px-xl py-lg border-t border-outline-variant bg-surface">
      <button type="button" onclick="document.getElementById('modal-keluar').close()" class="px-lg py-sm rounded border border-outline-variant bg-surface-container font-label text-label-lg">Batal</button>
      <form method="POST" action="{{ route('logout') }}" class="inline">
        @csrf
        <button type="submit" class="px-lg py-sm rounded bg-error text-on-error font-label text-label-lg">Ya, Keluar</button>
      </form>
    </footer>
  </dialog>

  <script>
    document.addEventListener('DOMContentLoaded', () => { if (window.lucide) lucide.createIcons(); });
    function toggleMobileSidebar() { document.getElementById('sidebar').classList.toggle('-translate-x-full'); document.getElementById('sidebar-backdrop').classList.toggle('hidden'); }
    function toggleSidebarCollapse() { document.getElementById('sidebar').classList.toggle('w-64'); document.getElementById('sidebar').classList.toggle('w-20'); document.querySelectorAll('.sidebar-label').forEach(el => el.classList.toggle('hidden')); }
    function filterStok() {
      const s = document.getElementById('filter-stok-status').value;
      document.querySelectorAll('#tbody-stok tr[data-status]').forEach(row => {
        row.classList.toggle('hidden', Boolean(s && row.dataset.status !== s));
      });
    }
  </script>
@endsection