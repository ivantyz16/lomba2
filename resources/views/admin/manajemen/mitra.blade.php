@extends('layouts.admin')

@section('title', 'Manajemen Mitra — DESA-SIRKULAR')
@section('page-title', 'Manajemen Mitra')
@section('page-description', 'Kelola data mitra pengepul dan industri daur ulang DESA-SIRKULAR.')

@section('content')
  <!-- KPI Cards (Gaya Bento Card-Edge) -->
  <section aria-label="Ringkasan Statistik Mitra" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 items-stretch">
    <!-- Card 1: Total Mitra (Featured Primary Card) -->
    <article class="reveal-up card-edge-primary rounded-3xl text-on-primary p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 40ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-white/12 ring-1 ring-white/20 text-on-primary">
          <i data-lucide="handshake" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-success-container text-on-success-container font-semibold text-xs">
          Terdaftar
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-primary-container/90">Total Mitra</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl tracking-tight tabular-nums">{{ $totalMitra }}</span>
          <span class="font-display text-sm font-medium text-primary-container/80">Mitra</span>
        </div>
      </div>
    </article>

    <!-- Card 2: Mitra Aktif -->
    <article class="reveal-up card-edge rounded-3xl p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 90ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-success-container/80 ring-1 ring-success/20 text-success">
          <i data-lucide="check-circle" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-success-container text-on-success-container font-semibold text-xs">
          Aktif
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-on-surface-variant">Mitra Aktif</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl text-on-surface tracking-tight tabular-nums">{{ $mitraAktif }}</span>
          <span class="font-display text-sm font-bold text-success">Mitra</span>
        </div>
      </div>
    </article>

    <!-- Card 3: Mitra Nonaktif -->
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
        <h2 class="font-display font-medium text-base text-on-surface-variant">Mitra Nonaktif</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl text-on-surface tracking-tight tabular-nums">{{ $mitraNonaktif }}</span>
          <span class="font-display text-sm font-bold text-on-surface-variant">Mitra</span>
        </div>
      </div>
    </article>

    <!-- Card 4: Menunggu Verifikasi -->
    <article class="reveal-up card-edge rounded-3xl p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 190ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-accent-container/80 ring-1 ring-warning/25 text-on-accent-container">
          <i data-lucide="clock" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-warning-container text-on-warning-container font-semibold text-xs">
          Pending
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-on-surface-variant">Menunggu Verifikasi</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl text-on-surface tracking-tight tabular-nums">{{ $mitraPending }}</span>
          <span class="font-display text-sm font-bold text-on-surface-variant">Pengajuan</span>
        </div>
      </div>
    </article>
  </section>

  <!-- Table Section -->
  <section class="reveal-up card-edge rounded-3xl overflow-hidden">
    <div class="p-6 pb-4 border-b border-outline-variant/60 flex flex-wrap items-center justify-between gap-4">
      <div>
        <h2 class="font-display font-bold text-2xl text-on-surface leading-tight">Daftar Mitra Daur Ulang</h2>
        <p class="text-xs text-on-surface-variant mt-1">Verifikasi akun mitra baru dan kelola kemitraan pengepul maupun industri.</p>
      </div>

      <div class="flex flex-wrap items-center gap-3 w-full lg:w-auto">
        <!-- Search Bar -->
        <div class="relative min-w-[220px] flex-1 sm:w-64">
          <i data-lucide="search" class="w-4 h-4 text-on-surface-variant absolute left-3.5 top-1/2 -translate-y-1/2"></i>
          <input type="search" id="search-mitra" placeholder="Cari perusahaan, kontak, jenis..."
            class="w-full pl-10 pr-4 py-2 rounded-full border border-outline-variant bg-surface/80 text-xs text-on-surface placeholder:text-on-surface-variant/70 focus:border-primary focus:bg-surface-container focus:ring-primary">
        </div>

        <!-- Filter Jenis Mitra -->
        <select id="filter-jenis-mitra"
          class="rounded-full border border-outline-variant bg-surface/80 text-xs font-semibold text-on-surface py-2 pl-4 pr-9 focus:border-primary focus:bg-surface-container focus:ring-primary cursor-pointer">
          <option value="">Semua Jenis Mitra</option>
          <option value="pabrik daur ulang">Pabrik Daur Ulang</option>
          <option value="pengepul">Pengepul</option>
          <option value="umkm kompos">UMKM Kompos</option>
        </select>

        <!-- Filter Status -->
        <select id="filter-status-mitra"
          class="rounded-full border border-outline-variant bg-surface/80 text-xs font-semibold text-on-surface py-2 pl-4 pr-9 focus:border-primary focus:bg-surface-container focus:ring-primary cursor-pointer">
          <option value="">Semua Status</option>
          <option value="aktif">Aktif</option>
          <option value="pending">Pending</option>
          <option value="nonaktif">Nonaktif</option>
        </select>
      </div>
    </div>

    <div class="overflow-x-auto no-scrollbar">
      <table class="w-full text-left border-collapse" id="mitra-table">
        <thead class="bg-surface/70 border-b border-outline-variant/60">
          <tr>
            <th class="px-6 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Perusahaan</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Jenis Usaha</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Kontak &amp; Email</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">No. HP</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant hidden lg:table-cell">Alamat</th>
            <th class="px-4 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant">Status</th>
            <th class="px-6 py-3.5 text-[11px] font-bold tracking-wider uppercase text-on-surface-variant text-right">Aksi</th>
          </tr>
        </thead>
        <tbody class="divide-y divide-outline-variant/60 text-sm">
          @forelse($users as $u)
            @php($mitra = $u->mitra ?? $u->profilMitra)
            @php($statusLower = strtolower((string) $u->status))
            @php($normalizedStatus = in_array($statusLower, ['pending', 'menunggu verifikasi']) ? 'pending' : $statusLower)
            <tr class="mitra-row hover:bg-surface-container-low/80 transition-colors"
              data-jenis="{{ strtolower((string) ($mitra->jenis_usaha ?? '')) }}"
              data-status="{{ $normalizedStatus }}">
              <td class="px-6 py-4 font-semibold text-on-surface">
                {{ $mitra->nama_perusahaan ?? 'Belum Isi Profil' }}
              </td>
              <td class="px-4 py-4 whitespace-nowrap">
                <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-surface text-on-surface ring-1 ring-outline-variant font-semibold text-xs">
                  {{ $mitra->jenis_usaha ?? '-' }}
                </span>
              </td>
              <td class="px-4 py-4">
                <div class="font-medium text-on-surface text-xs">{{ $u->name }}</div>
                <div class="text-xs text-on-surface-variant">{{ $u->email }}</div>
              </td>
              <td class="px-4 py-4 font-mono text-xs tabular-nums whitespace-nowrap">
                {{ $mitra->nomor_telepon ?? $u->phone ?? '-' }}
              </td>
              <td class="px-4 py-4 text-xs text-on-surface-variant max-w-[220px] hidden lg:table-cell">
                <p class="line-clamp-2">{{ $mitra->alamat_perusahaan ?? '-' }}</p>
              </td>

              <!-- Badge Status -->
              <td class="px-4 py-4 whitespace-nowrap">
                @if($normalizedStatus === 'aktif')
                  <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-success-container text-on-success-container font-semibold text-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-success"></span>
                    Aktif
                  </span>
                @elseif($normalizedStatus === 'pending')
                  <span class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full bg-warning-container text-on-warning-container font-semibold text-xs">
                    <span class="w-1.5 h-1.5 rounded-full bg-warning"></span>
                    Pending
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
                  <!-- Tombol Detail Dinamis -->
                  <button type="button" title="Detail Mitra" aria-label="Detail {{ $mitra->nama_perusahaan ?? $u->name }}" data-mitra-detail
                    data-nama="{{ $mitra->nama_perusahaan ?? $u->name }}"
                    data-jenis="{{ $mitra->jenis_usaha ?? '-' }}"
                    data-kontak="{{ $u->name }}"
                    data-email="{{ $u->email }}"
                    data-hp="{{ $mitra->nomor_telepon ?? $u->phone ?? '-' }}"
                    data-alamat="{{ $mitra->alamat_perusahaan ?? '-' }}"
                    data-deskripsi="{{ $mitra->deskripsi ?? 'Tidak ada deskripsi.' }}"
                    data-status="{{ $u->status }}"
                    class="w-9 h-9 rounded-full ring-1 ring-outline-variant bg-surface-container inline-flex items-center justify-center text-on-surface-variant hover:text-primary hover:bg-surface transition">
                    <i data-lucide="eye" class="w-4 h-4"></i>
                  </button>

                  <!-- Form Aksi (Verifikasi / Toggle Status) -->
                  <form action="{{ route('admin.manajemen.mitra.toggle-status', $u->id) }}" method="POST" class="m-0 p-0 inline-block form-mitra-action">
                    @csrf
                    @method('PATCH')

                    @if($normalizedStatus === 'aktif')
                      <button type="button" data-action="nonaktifkan" data-name="{{ $mitra->nama_perusahaan ?? $u->name }}"
                        class="btn-confirm-toggle inline-flex items-center px-3.5 py-1.5 rounded-full ring-1 ring-error/25 bg-error-container/60 text-on-error-container hover:bg-error-container font-semibold text-xs transition">
                        Nonaktifkan
                      </button>
                    @elseif($normalizedStatus === 'pending')
                      <button type="button" data-action="verifikasi" data-name="{{ $mitra->nama_perusahaan ?? $u->name }}" data-url="{{ route('admin.pengguna.verify', $u->id) }}"
                        class="btn-confirm-toggle inline-flex items-center px-3.5 py-1.5 rounded-full ring-1 ring-primary/25 bg-primary-container text-on-primary-container hover:bg-primary hover:text-on-primary font-semibold text-xs transition">
                        Verifikasi
                      </button>
                    @else
                      <button type="button" data-action="aktifkan" data-name="{{ $mitra->nama_perusahaan ?? $u->name }}"
                        class="btn-confirm-toggle inline-flex items-center px-3.5 py-1.5 rounded-full ring-1 ring-success/25 bg-success-container/60 text-on-success-container hover:bg-success-container font-semibold text-xs transition">
                        Aktifkan
                      </button>
                    @endif
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="px-6 py-12 text-center text-on-surface-variant text-sm">
                Belum ada data mitra terdaftar.
              </td>
            </tr>
          @endforelse

          <tr id="mitra-empty-filter" class="hidden">
            <td colspan="7" class="px-6 py-12 text-center text-on-surface-variant text-sm">
              Tidak ada mitra yang sesuai dengan kata kunci atau filter yang dipilih.
            </td>
          </tr>
        </tbody>
      </table>
    </div>

    <div class="px-6 py-4 border-t border-outline-variant/60 bg-surface/40 flex items-center justify-between">
      <span id="mitra-count-label" class="text-xs font-medium text-on-surface-variant">Menampilkan {{ $totalMitra }} mitra</span>
    </div>
  </section>
@endsection

@push('modals')
  <!-- Modal Detail Mitra -->
  <dialog id="modal-mitra-detail" aria-labelledby="modal-mitra-detail-title"
    class="rounded-3xl card-edge text-on-surface p-0 w-[calc(100%-2rem)] max-w-lg shadow-xl backdrop:bg-primary-deep/40">
    <header class="flex items-center justify-between px-6 py-5 border-b border-outline-variant/60">
      <h2 id="modal-mitra-detail-title" class="font-display font-bold text-xl text-on-surface">Detail Mitra</h2>
      <button type="button" data-mitra-close aria-label="Tutup dialog"
        class="w-9 h-9 rounded-full inline-flex items-center justify-center text-on-surface-variant hover:bg-surface">
        <i data-lucide="x" class="w-4 h-4"></i>
      </button>
    </header>
    <div class="p-6 flex flex-col gap-3 text-sm">
      <div class="flex justify-between py-2 border-b border-outline-variant/60">
        <span class="text-on-surface-variant">Nama Perusahaan</span>
        <span id="m-detail-nama" class="font-semibold text-on-surface text-right">-</span>
      </div>
      <div class="flex justify-between py-2 border-b border-outline-variant/60">
        <span class="text-on-surface-variant">Jenis Usaha</span>
        <span id="m-detail-jenis" class="font-medium text-on-surface">-</span>
      </div>
      <div class="flex justify-between py-2 border-b border-outline-variant/60">
        <span class="text-on-surface-variant">Nama Kontak</span>
        <span id="m-detail-kontak" class="text-on-surface">-</span>
      </div>
      <div class="flex justify-between py-2 border-b border-outline-variant/60">
        <span class="text-on-surface-variant">Email</span>
        <span id="m-detail-email" class="text-on-surface">-</span>
      </div>
      <div class="flex justify-between py-2 border-b border-outline-variant/60">
        <span class="text-on-surface-variant">Nomor HP</span>
        <span id="m-detail-hp" class="font-mono text-xs text-on-surface">-</span>
      </div>
      <div class="flex flex-col gap-1 py-2 border-b border-outline-variant/60">
        <span class="text-xs text-on-surface-variant">Alamat Perusahaan</span>
        <span id="m-detail-alamat" class="font-medium text-on-surface leading-relaxed">-</span>
      </div>
      <div class="flex flex-col gap-1 py-2 border-b border-outline-variant/60">
        <span class="text-xs text-on-surface-variant">Deskripsi Kerja Sama</span>
        <span id="m-detail-deskripsi" class="text-xs text-on-surface-variant leading-relaxed">-</span>
      </div>
      <div class="flex justify-between items-center pt-1">
        <span class="text-on-surface-variant">Status Akun</span>
        <span id="m-detail-status" class="px-3 py-1 rounded-full font-semibold text-xs">-</span>
      </div>
    </div>
    <footer class="flex items-center justify-end px-6 py-4 border-t border-outline-variant/60 bg-surface">
      <button type="button" data-mitra-close
        class="px-5 py-2.5 rounded-full bg-primary text-on-primary hover:bg-primary-hover font-semibold text-xs transition">
        Tutup
      </button>
    </footer>
  </dialog>

  <!-- Modal Konfirmasi Aksi -->
  <dialog id="modal-confirm-toggle" role="alertdialog" aria-labelledby="modal-confirm-title"
    class="rounded-3xl card-edge text-on-surface p-0 w-[calc(100%-2rem)] max-w-md shadow-xl backdrop:bg-primary-deep/40">
    <header class="px-6 py-5 border-b border-outline-variant/60">
      <h2 id="modal-confirm-title" class="font-display font-bold text-xl text-on-surface">Konfirmasi Aksi</h2>
    </header>
    <div class="p-6">
      <p class="text-sm text-on-surface-variant leading-relaxed" id="confirm-text-message">
        Apakah Anda yakin ingin melanjutkan tindakan ini?
      </p>
    </div>
    <footer class="flex items-center justify-end gap-3 px-6 py-4 border-t border-outline-variant/60 bg-surface">
      <button type="button" id="btn-cancel-toggle"
        class="px-5 py-2.5 rounded-full ring-1 ring-outline-variant bg-surface-container text-on-surface font-semibold text-xs hover:bg-surface-container-low transition">
        Batal
      </button>
      <button type="button" id="btn-confirm-toggle-yes"
        class="px-5 py-2.5 rounded-full bg-primary text-on-primary font-semibold text-xs transition">
        Ya, Lanjutkan
      </button>
    </footer>
  </dialog>
@endpush

@push('js')
  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if (window.lucide) lucide.createIcons();

      /* 1. LOGIKA MODAL DETAIL MITRA */
      const modalDetail = document.getElementById('modal-mitra-detail');

      document.querySelectorAll('[data-mitra-detail]').forEach(btn => {
        btn.addEventListener('click', () => {
          const d = btn.dataset;
          document.getElementById('modal-mitra-detail-title').textContent = 'Detail Mitra: ' + (d.nama || '-');

          document.getElementById('m-detail-nama').textContent      = d.nama      || '-';
          document.getElementById('m-detail-jenis').textContent     = d.jenis     || '-';
          document.getElementById('m-detail-kontak').textContent    = d.kontak    || '-';
          document.getElementById('m-detail-email').textContent     = d.email     || '-';
          document.getElementById('m-detail-hp').textContent        = d.hp        || '-';
          document.getElementById('m-detail-alamat').textContent    = d.alamat    || '-';
          document.getElementById('m-detail-deskripsi').textContent = d.deskripsi || '-';

          const statusEl = document.getElementById('m-detail-status');
          statusEl.textContent = d.status || '-';
          const s = (d.status || '').toLowerCase();

          if (s === 'aktif') {
            statusEl.className = 'px-3 py-1 rounded-full font-semibold text-xs bg-success-container text-on-success-container';
          } else if (s === 'pending' || s === 'menunggu verifikasi') {
            statusEl.className = 'px-3 py-1 rounded-full font-semibold text-xs bg-warning-container text-on-warning-container';
          } else {
            statusEl.className = 'px-3 py-1 rounded-full font-semibold text-xs bg-error-container text-on-error-container';
          }

          modalDetail.showModal();
        });
      });

      modalDetail.querySelectorAll('[data-mitra-close]').forEach(el => {
        el.addEventListener('click', () => modalDetail.close());
      });
      modalDetail.addEventListener('click', e => {
        if (e.target === modalDetail) modalDetail.close();
      });

      /* 2. LOGIKA MODAL KONFIRMASI (VERIFIKASI / TOGGLE) */
      const modalConfirm  = document.getElementById('modal-confirm-toggle');
      const confirmText   = document.getElementById('confirm-text-message');
      const btnConfirmYes = document.getElementById('btn-confirm-toggle-yes');
      const btnCancel     = document.getElementById('btn-cancel-toggle');

      let formToSubmit = null;

      document.querySelectorAll('.btn-confirm-toggle').forEach(btn => {
        btn.addEventListener('click', function () {
          const form = this.closest('.form-mitra-action');
          formToSubmit = form;

          const action    = this.dataset.action;
          const name      = this.dataset.name;
          const customUrl = this.dataset.url;

          if (!form.hasAttribute('data-original-action')) {
            form.setAttribute('data-original-action', form.action);
          }

          form.action = customUrl || form.getAttribute('data-original-action');

          confirmText.innerHTML = `Apakah Anda yakin ingin <strong>${action}</strong> mitra <strong>${name}</strong>?`;

          if (action === 'nonaktifkan') {
            btnConfirmYes.className = 'px-5 py-2.5 rounded-full bg-error text-on-primary font-semibold text-xs transition';
          } else if (action === 'verifikasi') {
            btnConfirmYes.className = 'px-5 py-2.5 rounded-full bg-primary text-on-primary hover:bg-primary-hover font-semibold text-xs transition';
          } else {
            btnConfirmYes.className = 'px-5 py-2.5 rounded-full bg-success text-on-primary font-semibold text-xs transition';
          }

          modalConfirm.showModal();
        });
      });

      btnCancel.addEventListener('click', () => {
        modalConfirm.close();
        formToSubmit = null;
      });

      btnConfirmYes.addEventListener('click', () => {
        if (formToSubmit) formToSubmit.submit();
      });

      modalConfirm.addEventListener('click', e => {
        if (e.target === modalConfirm) {
          modalConfirm.close();
          formToSubmit = null;
        }
      });

      /* 3. LOGIKA SEARCH & FILTER */
      const searchInput  = document.getElementById('search-mitra');
      const filterJenis  = document.getElementById('filter-jenis-mitra');
      const filterStatus = document.getElementById('filter-status-mitra');
      const rows         = document.querySelectorAll('#mitra-table tbody tr.mitra-row');
      const emptyRow     = document.getElementById('mitra-empty-filter');
      const countLabel   = document.getElementById('mitra-count-label');

      function applyFilters() {
        const q      = (searchInput.value || '').toLowerCase().trim();
        const jenis  = (filterJenis.value || '').toLowerCase();
        const status = (filterStatus.value || '').toLowerCase();
        let visibleCount = 0;

        rows.forEach(tr => {
          const text      = tr.textContent.toLowerCase();
          const rowJenis  = (tr.dataset.jenis || '').toLowerCase();
          const rowStatus = (tr.dataset.status || '').toLowerCase();

          const matchQ      = !q      || text.includes(q);
          const matchJenis  = !jenis  || rowJenis === jenis;
          const matchStatus = !status || rowStatus === status;
          const isVisible   = matchQ && matchJenis && matchStatus;

          tr.style.display = isVisible ? '' : 'none';
          if (isVisible) visibleCount++;
        });

        if (emptyRow && rows.length > 0) {
          emptyRow.classList.toggle('hidden', visibleCount > 0);
        }
        if (countLabel) {
          countLabel.textContent = `Menampilkan ${visibleCount} mitra`;
        }
      }

      [searchInput, filterJenis, filterStatus].forEach(el => {
        el?.addEventListener('input', applyFilters);
        el?.addEventListener('change', applyFilters);
      });
    });
  </script>
@endpush