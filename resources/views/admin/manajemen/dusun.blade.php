@extends('layouts.admin')

@section('title', 'Manajemen Dusun — DESA-SIRKULAR')
@section('page-title', 'Manajemen Dusun')
@section('page-description', 'Kelola data wilayah dusun dan cakupan layanan bank sampah di desa.')

@section('content')
  @if ($errors->any())
    <div class="reveal-up card-edge rounded-2xl p-4 border border-error/30 bg-error-container text-on-error-container text-xs">
      <ul class="list-disc list-inside space-y-1">
        @foreach ($errors->all() as $error)
          <li>{{ $error }}</li>
        @endforeach
      </ul>
    </div>
  @endif

  <!-- KPI Cards (Gaya Bento Card-Edge) -->
  <section aria-label="Ringkasan Statistik Dusun" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 items-stretch">
    <!-- Card 1: Total Dusun (Featured Primary Card) -->
    <article class="reveal-up card-edge-primary rounded-3xl text-on-primary p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 40ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-white/12 ring-1 ring-white/20 text-on-primary">
          <i data-lucide="map-pin" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-success-container text-on-success-container font-semibold text-xs">
          Terdaftar
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-primary-container/90">Total Dusun</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl tracking-tight tabular-nums">{{ $totalDusun }}</span>
          <span class="font-display text-sm font-medium text-primary-container/80">Wilayah</span>
        </div>
      </div>
    </article>

    <!-- Card 2: Dusun Aktif -->
    <article class="reveal-up card-edge rounded-3xl p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 90ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-success-container/80 ring-1 ring-success/20 text-success">
          <i data-lucide="check-circle-2" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-success-container text-on-success-container font-semibold text-xs">
          Terjangkau
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-on-surface-variant">Dusun Aktif</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl text-on-surface tracking-tight tabular-nums">{{ $dusunAktif }}</span>
          <span class="font-display text-sm font-bold text-success">Aktif</span>
        </div>
      </div>
    </article>

    <!-- Card 3: Dusun Nonaktif -->
    <article class="reveal-up card-edge rounded-3xl p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 140ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-error-container/80 ring-1 ring-error/20 text-error">
          <i data-lucide="pause-circle" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-error-container text-on-error-container font-semibold text-xs">
          Nonaktif
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-on-surface-variant">Dusun Nonaktif</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl text-on-surface tracking-tight tabular-nums">{{ $dusunNonaktif }}</span>
          <span class="font-display text-sm font-bold text-on-surface-variant">Wilayah</span>
        </div>
      </div>
    </article>

    <!-- Card 4: Wilayah Desa -->
   <!-- Card 4: Wilayah Desa -->
    <article class="reveal-up card-edge rounded-3xl p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 190ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-accent-container/80 ring-1 ring-warning/25 text-on-accent-container">
          <i data-lucide="landmark" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-warning-container text-on-warning-container font-semibold text-xs">
          Desa
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-on-surface-variant">Wilayah Desa</h2>
        <div class="mt-1">
          <span class="block font-display font-bold text-lg sm:text-xl leading-snug text-on-surface break-words">
            {{ $desa->nama_desa ?? 'Karanganyar' }}
          </span>
        </div>
      </div>
    </article>
  </section>

  <!-- Table Section -->
  <section class="reveal-up card-edge rounded-3xl overflow-hidden">
    <div class="p-6 pb-4 border-b border-outline-variant/60 flex flex-wrap items-center justify-between gap-4">
      <div>
        <h2 class="font-display font-bold text-2xl text-on-surface leading-tight">Daftar Wilayah Dusun</h2>
        <p class="text-xs text-on-surface-variant mt-1">Kelola dusun yang terhubung dengan layanan bank sampah dan penjemputan.</p>
      </div>

      <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto">
        <div class="relative min-w-[220px] flex-1 sm:w-64">
          <i data-lucide="search" class="w-4 h-4 text-on-surface-variant absolute left-3.5 top-1/2 -translate-y-1/2"></i>
          <input type="search" id="search-dusun" oninput="filterDusun()"
            placeholder="Cari nama dusun atau kode..."
            class="w-full pl-10 pr-4 py-2 rounded-full border border-outline-variant bg-surface/80 text-xs text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:bg-surface-container focus:ring-primary">
        </div>

        <select id="filter-status" onchange="filterDusun()"
          class="rounded-full border border-outline-variant bg-surface/80 text-xs font-semibold text-on-surface py-2 pl-4 pr-9 focus:border-primary focus:bg-surface-container focus:ring-primary cursor-pointer">
          <option value="">Semua Status</option>
          <option value="Aktif">Aktif</option>
          <option value="Nonaktif">Nonaktif</option>
        </select>

        <button type="button" onclick="openAddDusunModal()"
          class="inline-flex items-center gap-2 px-5 py-2.5 rounded-full bg-primary text-on-primary hover:bg-primary-hover font-semibold text-xs shadow-xs transition shrink-0">
          <i data-lucide="plus" class="w-4 h-4 text-accent"></i>
          <span>Tambah Dusun</span>
        </button>
      </div>
    </div>

    <div class="overflow-x-auto no-scrollbar">
      <table class="w-full text-left border-collapse" id="dusun-table">
        <thead class="bg-surface/70 border-b border-outline-variant/60">
          <tr>
            <th class="px-6 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant w-16">No.</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Nama Dusun</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Kode Dusun</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Status</th>
            <th class="px-6 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant text-right">Aksi</th>
          </tr>
        </thead>
        <tbody id="dusun-tbody" class="divide-y divide-outline-variant/60 text-sm">
          @forelse($dusuns as $index => $dusun)
            <tr class="hover:bg-surface-container-low/80 transition-colors" data-status="{{ $dusun->status }}">
              <td class="px-6 py-4 font-mono text-xs text-on-surface-variant tabular-nums">{{ $index + 1 }}</td>
              <td class="px-4 py-4 font-semibold text-on-surface">{{ $dusun->nama_dusun }}</td>
              <td class="px-4 py-4 font-mono text-xs text-on-surface-variant whitespace-nowrap">{{ $dusun->kode_dusun }}</td>
              <td class="px-4 py-4 whitespace-nowrap">
                @if($dusun->status === 'Aktif')
                  <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-success-container text-on-success-container font-semibold text-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-success"></span>
                    Aktif
                  </span>
                @else
                  <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-error-container text-on-error-container font-semibold text-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-error"></span>
                    Nonaktif
                  </span>
                @endif
              </td>
              <td class="px-6 py-4 text-right whitespace-nowrap">
                <div class="inline-flex items-center justify-end gap-2">
                  <button type="button"
                    onclick="openEditDusunModal(this)"
                    data-url="{{ route('admin.manajemen.dusun.update', $dusun->id) }}"
                    data-nama="{{ $dusun->nama_dusun }}"
                    data-kode="{{ $dusun->kode_dusun }}"
                    data-status="{{ $dusun->status }}"
                    title="Edit Dusun"
                    aria-label="Edit Dusun {{ $dusun->nama_dusun }}"
                    class="w-9 h-9 rounded-full ring-1 ring-outline-variant bg-surface-container inline-flex items-center justify-center text-on-surface-variant hover:text-primary hover:bg-surface transition">
                    <i data-lucide="pencil" class="w-4 h-4"></i>
                  </button>
                  <button type="button"
                    onclick="openDeleteDusunModal(this)"
                    data-url="{{ route('admin.manajemen.dusun.destroy', $dusun->id) }}"
                    data-nama="{{ $dusun->nama_dusun }}"
                    data-kode="{{ $dusun->kode_dusun }}"
                    title="Hapus Dusun"
                    aria-label="Hapus Dusun {{ $dusun->nama_dusun }}"
                    class="w-9 h-9 rounded-full ring-1 ring-error/25 bg-error-container/50 inline-flex items-center justify-center text-on-error-container hover:bg-error-container transition">
                    <i data-lucide="trash-2" class="w-4 h-4"></i>
                  </button>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="5" class="px-6 py-12 text-center text-on-surface-variant text-sm">
                Belum ada data dusun terdaftar.
              </td>
            </tr>
          @endforelse

          <tr id="dusun-empty-filter" class="hidden">
            <td colspan="5" class="px-6 py-12 text-center text-on-surface-variant text-sm">
              Tidak ada dusun yang sesuai dengan kata kunci atau filter status.
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="px-6 py-4 border-t border-outline-variant/60 bg-surface/40 flex flex-wrap items-center justify-between gap-4">
      <span id="dusun-count-label" class="text-xs font-medium text-on-surface-variant">
        Menampilkan {{ $totalDusun }} dusun di Desa {{ $desa->nama_desa ?? 'Karanganyar' }}
      </span>
    </div>
  </section>
@endsection

@push('modals')
  <!-- Modal Tambah / Edit Dusun -->
  <dialog id="modal-dusun-form" aria-labelledby="modal-dusun-form-title"
    class="rounded-3xl card-edge text-on-surface p-0 w-[calc(100%-2rem)] max-w-md shadow-xl backdrop:bg-primary-deep/40">
    <header class="flex items-center justify-between px-6 py-5 border-b border-outline-variant/60">
      <h2 id="modal-dusun-form-title" class="font-display font-bold text-xl text-on-surface">Tambah Dusun</h2>
      <button type="button" onclick="document.getElementById('modal-dusun-form').close()" aria-label="Tutup dialog"
        class="w-9 h-9 rounded-full inline-flex items-center justify-center text-on-surface-variant hover:bg-surface">
        <i data-lucide="x" class="w-4 h-4"></i>
      </button>
    </header>
    <form id="form-dusun" action="{{ route('admin.manajemen.dusun.store') }}" method="POST" class="p-6 flex flex-col gap-4">
      @csrf
      <input type="hidden" name="_method" id="form-dusun-method" value="POST">

      <div class="flex flex-col gap-1.5">
        <label for="input-nama-dusun" class="text-xs font-semibold text-on-surface">Nama Dusun</label>
        <input id="input-nama-dusun" name="nama_dusun" type="text" required placeholder="Contoh: Tegalasri"
          class="rounded-2xl border border-outline-variant bg-surface/70 px-4 py-2.5 text-sm focus:border-primary focus:bg-surface-container focus:ring-primary">
      </div>
      <div class="flex flex-col gap-1.5">
        <label for="input-kode-dusun" class="text-xs font-semibold text-on-surface">Kode Dusun</label>
        <input id="input-kode-dusun" name="kode_dusun" type="text" required placeholder="Contoh: DS001"
          class="rounded-2xl border border-outline-variant bg-surface/70 px-4 py-2.5 text-sm font-mono focus:border-primary focus:bg-surface-container focus:ring-primary">
      </div>
      <div class="flex flex-col gap-1.5">
        <label for="input-status-dusun" class="text-xs font-semibold text-on-surface">Status</label>
        <select id="input-status-dusun" name="status"
          class="rounded-2xl border border-outline-variant bg-surface/70 px-4 py-2.5 text-sm focus:border-primary focus:bg-surface-container focus:ring-primary">
          <option value="Aktif">Aktif</option>
          <option value="Nonaktif">Nonaktif</option>
        </select>
      </div>
      <div class="pt-4 border-t border-outline-variant/60 flex items-center justify-end gap-3">
        <button type="button" onclick="document.getElementById('modal-dusun-form').close()"
          class="px-5 py-2.5 rounded-full ring-1 ring-outline-variant bg-surface-container text-on-surface font-semibold text-xs hover:bg-surface transition">
          Batal
        </button>
        <button type="submit"
          class="px-5 py-2.5 rounded-full bg-primary text-on-primary hover:bg-primary-hover font-semibold text-xs transition">
          Simpan Dusun
        </button>
      </div>
    </form>
  </dialog>

  <!-- Modal Hapus Dusun -->
  <dialog id="modal-dusun-hapus" role="alertdialog" aria-labelledby="modal-dusun-hapus-title"
    class="rounded-3xl card-edge text-on-surface p-0 w-[calc(100%-2rem)] max-w-md shadow-xl backdrop:bg-primary-deep/40">
    <header class="px-6 py-5 border-b border-outline-variant/60">
      <h2 id="modal-dusun-hapus-title" class="font-display font-bold text-xl text-on-surface">Hapus Dusun?</h2>
    </header>
    <form id="form-dusun-hapus" method="POST">
      @csrf
      @method('DELETE')
      <div class="p-6">
        <p class="text-sm text-on-surface-variant leading-relaxed">
          Apakah Anda yakin ingin menghapus data dusun <strong id="hapus-dusun-nama" class="text-on-surface">-</strong> (<span id="hapus-dusun-kode" class="font-mono">-</span>)?
        </p>
      </div>
      <footer class="flex items-center justify-end gap-3 px-6 py-4 border-t border-outline-variant/60 bg-surface">
        <button type="button" onclick="document.getElementById('modal-dusun-hapus').close()"
          class="px-5 py-2.5 rounded-full ring-1 ring-outline-variant bg-surface-container text-on-surface font-semibold text-xs hover:bg-surface-container-low transition">
          Batal
        </button>
        <button type="submit"
          class="px-5 py-2.5 rounded-full bg-error text-on-primary font-semibold text-xs transition">
          Ya, Hapus
        </button>
      </footer>
    </form>
  </dialog>
@endpush

@push('js')
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if (window.lucide) lucide.createIcons();
    });

    function filterDusun() {
      const q = (document.getElementById('search-dusun').value || '').toLowerCase().trim();
      const status = document.getElementById('filter-status').value;
      const rows = document.querySelectorAll('#dusun-tbody tr[data-status]');
      let visibleCount = 0;

      rows.forEach(row => {
        const text = row.innerText.toLowerCase();
        const matchQ = !q || text.includes(q);
        const matchS = !status || row.dataset.status === status;
        const isVisible = matchQ && matchS;

        row.style.display = isVisible ? '' : 'none';
        if (isVisible) visibleCount++;
      });

      const emptyRow = document.getElementById('dusun-empty-filter');
      if (emptyRow && rows.length > 0) {
        emptyRow.classList.toggle('hidden', visibleCount > 0);
      }

      const countLabel = document.getElementById('dusun-count-label');
      if (countLabel) {
        countLabel.textContent = `Menampilkan ${visibleCount} dusun di Desa {{ $desa->nama_desa ?? 'Karanganyar' }}`;
      }
    }

    function openAddDusunModal() {
      const form = document.getElementById('form-dusun');
      form.action = "{{ route('admin.manajemen.dusun.store') }}";
      document.getElementById('form-dusun-method').value = 'POST';
      document.getElementById('modal-dusun-form-title').textContent = 'Tambah Dusun';
      document.getElementById('input-nama-dusun').value = '';
      document.getElementById('input-kode-dusun').value = '';
      document.getElementById('input-status-dusun').value = 'Aktif';
      document.getElementById('modal-dusun-form').showModal();
    }

    function openEditDusunModal(btn) {
      const form = document.getElementById('form-dusun');
      form.action = btn.dataset.url;
      document.getElementById('form-dusun-method').value = 'PUT';
      document.getElementById('modal-dusun-form-title').textContent = 'Edit Dusun';
      document.getElementById('input-nama-dusun').value = btn.dataset.nama;
      document.getElementById('input-kode-dusun').value = btn.dataset.kode;
      document.getElementById('input-status-dusun').value = btn.dataset.status;
      document.getElementById('modal-dusun-form').showModal();
    }

    function openDeleteDusunModal(btn) {
      document.getElementById('form-dusun-hapus').action = btn.dataset.url;
      document.getElementById('hapus-dusun-nama').textContent = btn.dataset.nama;
      document.getElementById('hapus-dusun-kode').textContent = btn.dataset.kode;
      document.getElementById('modal-dusun-hapus').showModal();
    }
  </script>
@endpush