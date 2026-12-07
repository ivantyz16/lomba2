@extends('layouts.admin')

@section('title', 'Manajemen Pengguna — DESA-SIRKULAR')
@section('page-title', 'Manajemen Pengguna')
@section('page-description', 'Kelola seluruh akun pengguna yang terdaftar di ekosistem DESA-SIRKULAR.')

@section('content')
  <!-- KPI Cards (Gaya Bento Card-Edge) -->
  <section aria-label="Ringkasan Statistik Pengguna" class="grid grid-cols-1 sm:grid-cols-2 xl:grid-cols-4 gap-5 items-stretch">
    <!-- Card 1: Total Pengguna (Featured Primary Card) -->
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
        <h2 class="font-display font-medium text-base text-primary-container/90">Total Pengguna</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl tracking-tight tabular-nums">{{ number_format($totalUsers, 0, ',', '.') }}</span>
          <span class="font-display text-sm font-medium text-primary-container/80">Akun</span>
        </div>
      </div>
    </article>

    <!-- Card 2: Pengguna Aktif -->
    <article class="reveal-up card-edge rounded-3xl p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 90ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-success-container/80 ring-1 ring-success/20 text-success">
          <i data-lucide="user-check" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-success-container text-on-success-container font-semibold text-xs tabular-nums">
          {{ $totalUsers > 0 ? number_format(($activeUsers / $totalUsers) * 100, 1, ',', '.') : 0 }}%
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-on-surface-variant">Pengguna Aktif</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl text-on-surface tracking-tight tabular-nums">{{ number_format($activeUsers, 0, ',', '.') }}</span>
          <span class="font-display text-sm font-bold text-success">Aktif</span>
        </div>
      </div>
    </article>

    <!-- Card 3: Pengguna Nonaktif -->
    <article class="reveal-up card-edge rounded-3xl p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 140ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-error-container/80 ring-1 ring-error/20 text-error">
          <i data-lucide="user-x" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-error-container text-on-error-container font-semibold text-xs">
          Nonaktif
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-on-surface-variant">Pengguna Nonaktif</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl text-on-surface tracking-tight tabular-nums">{{ number_format($inactiveUsers, 0, ',', '.') }}</span>
          <span class="font-display text-sm font-bold text-on-surface-variant">Akun</span>
        </div>
      </div>
    </article>

    <!-- Card 4: Jenis Role -->
    <article class="reveal-up card-edge rounded-3xl p-6 flex flex-col justify-between min-h-[164px]" style="transition-delay: 190ms;">
      <div class="flex items-center justify-between gap-3">
        <span class="inline-flex items-center justify-center w-10 h-10 rounded-2xl bg-accent-container/80 ring-1 ring-warning/25 text-on-accent-container">
          <i data-lucide="shield" class="w-5 h-5"></i>
        </span>
        <span class="inline-flex items-center px-2.5 py-1 rounded-full bg-warning-container text-on-warning-container font-semibold text-xs">
          Hak Akses
        </span>
      </div>
      <div class="mt-5">
        <h2 class="font-display font-medium text-base text-on-surface-variant">Jenis Role Sistem</h2>
        <div class="flex items-baseline gap-2 mt-1">
          <span class="font-display font-bold text-3xl sm:text-4xl text-on-surface tracking-tight tabular-nums">{{ $totalRoles }}</span>
          <span class="font-display text-sm font-bold text-on-surface-variant">Role</span>
        </div>
      </div>
    </article>
  </section>

  <!-- Table Section -->
    <!-- Table Section (Minimalist Style) -->
  <section class="reveal-up bg-white rounded-2xl shadow-sm border border-gray-100 overflow-hidden mt-6">
    
    <!-- Header & Filters -->
    <div class="p-6 border-b border-gray-100 flex flex-col sm:flex-row sm:items-center justify-between gap-4">
      <div>
        <h2 class="font-display font-bold text-xl text-gray-800">Daftar Pengguna</h2>
        <p class="text-sm text-gray-500 mt-1">Kelola akses Admin, Pengelola, Masyarakat, Mitra, dan Petugas.</p>
      </div>

      <div class="flex flex-wrap items-center gap-3 w-full sm:w-auto">
        <!-- Search Bar -->
        <div class="relative min-w-[200px] flex-1 sm:w-64">
          <i data-lucide="search" class="w-4 h-4 text-gray-400 absolute left-3.5 top-1/2 -translate-y-1/2"></i>
          <input type="search" id="search-user" placeholder="Cari nama, email..."
            class="w-full pl-10 pr-4 py-2 rounded-lg border border-gray-200 bg-gray-50 text-sm text-gray-700 placeholder:text-gray-400 focus:border-primary focus:bg-white focus:ring-1 focus:ring-primary outline-none transition-all">
        </div>

        <!-- Filter Role -->
        

        <!-- Filter Status -->
        <select id="filter-status"
          class="rounded-lg border border-gray-200 bg-gray-50 text-sm font-medium text-gray-600 py-2 pl-3 pr-8 focus:border-primary focus:bg-white outline-none cursor-pointer transition-all">
          <option value="">Semua Status</option>
          <option value="aktif">Aktif</option>
          <option value="nonaktif">Nonaktif</option>
        </select>
      </div>
    </div>

    <!-- Tabel Minimalis -->
    <div class="overflow-x-auto no-scrollbar">
      <table class="w-full text-left border-collapse" id="user-table">
        <!-- Header Tabel -->
        <thead class="border-b border-gray-100 bg-white">
          <tr>
            <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider w-12">No</th>
            <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Pengguna</th>
            <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Kontak</th>
            <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Role</th>
            <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Status</th>
            <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider">Bergabung</th>
            <th class="px-6 py-4 text-xs font-semibold text-gray-400 uppercase tracking-wider text-right">Aksi</th>
          </tr>
        </thead>
        
        <!-- Body Tabel -->
        <tbody class="bg-white text-sm">
          @forelse($user as $u)
            <tr class="hover:bg-gray-50/50 transition-colors group"
              data-role="{{ strtolower($u->role) }}"
              data-status="{{ strtolower($u->status) }}">
              
              <td class="px-6 py-4 text-gray-400 tabular-nums">{{ $loop->iteration }}</td>
              
              <!-- Kolom Pengguna (Nama & Username) -->
              <td class="px-6 py-4">
                <div class="font-medium text-gray-800">{{ $u->name }}</div>
                <div class="text-xs text-gray-500 mt-0.5">@ {{ $u->username }}</div>
              </td>
              
              <!-- Kolom Kontak (Email & HP) -->
              <td class="px-6 py-4">
                <div class="text-gray-700">{{ $u->email }}</div>
                <div class="text-xs text-gray-500 mt-0.5">{{ $u->phone ?? '-' }}</div>
              </td>
              
              <!-- Kolom Role (Minimalis) -->
              <td class="px-6 py-4">
                <span class="inline-flex items-center px-2.5 py-1 rounded-md bg-gray-100 text-gray-600 font-medium text-xs capitalize">
                  {{ $u->role }}
                </span>
              </td>
              
              <!-- Kolom Status (Titik Warna + Teks) -->
              <td class="px-6 py-4">
                @if(strtolower($u->status) === 'aktif')
                  <div class="inline-flex items-center gap-1.5 text-xs font-medium text-green-600">
                    <span class="w-1.5 h-1.5 rounded-full bg-green-500"></span> Aktif
                  </div>
                @else
                  <div class="inline-flex items-center gap-1.5 text-xs font-medium text-red-500">
                    <span class="w-1.5 h-1.5 rounded-full bg-red-500"></span> Nonaktif
                  </div>
                @endif
              </td>
              
              <!-- Kolom Bergabung -->
              <td class="px-6 py-4 text-xs text-gray-500 tabular-nums">
                {{ \Carbon\Carbon::parse($u->created_at)->format('d M Y') }}
              </td>
              
              <!-- Kolom Aksi (Ikon Saja) -->
              <td class="px-6 py-4 text-right">
                <div class="flex items-center justify-end gap-2">
                  <!-- Tombol Detail -->
                  <button type="button" title="Detail Pengguna" data-user-detail
                    data-nama="{{ $u->name }}"
                    data-username="{{ $u->username }}"
                    data-email="{{ $u->email }}"
                    data-hp="{{ $u->phone ?? '-' }}"
                    data-role="{{ $u->role }}"
                    data-status="{{ $u->status }}"
                    data-joined="{{ \Carbon\Carbon::parse($u->created_at)->format('d M Y') }}"
                    class="p-1.5 text-gray-400 hover:text-primary transition-colors">
                    <i data-lucide="eye" class="w-4 h-4"></i>
                  </button>

                  <!-- Tombol Toggle Status (Teks Minimalis) -->
                  <form action="{{ route('admin.pengguna.toggle-status', $u->id) }}" method="POST" class="m-0 p-0 inline-block form-toggle-status">
                    @csrf
                    @method('PATCH')
                    @if(strtolower($u->status) === 'aktif')
                      <button type="button" data-action="nonaktifkan" data-name="{{ $u->name }}"
                        class="btn-confirm-toggle text-xs font-medium text-gray-400 hover:text-red-500 transition-colors">
                        Nonaktifkan
                      </button>
                    @else
                      <button type="button" data-action="aktifkan" data-name="{{ $u->name }}"
                        class="btn-confirm-toggle text-xs font-medium text-gray-400 hover:text-green-600 transition-colors">
                        Aktifkan
                      </button>
                    @endif
                  </form>
                </div>
              </td>
            </tr>
          @empty
            <tr>
              <td colspan="7" class="px-6 py-12 text-center text-gray-400 text-sm">
                Belum ada data pengguna.
              </td>
            </tr>
          @endforelse
        </tbody>
      </table>
    </div>

    <!-- Footer Table -->
    <div class="px-6 py-4 border-t border-gray-100 bg-gray-50/50 flex items-center justify-between">
      <span id="user-count-label" class="text-xs font-medium text-gray-500">Menampilkan {{ $totalUsers }} pengguna</span>
    </div>
  </section>
@endsection

@push('modals')
  <!-- Modal Detail Pengguna -->
  <dialog id="modal-user-detail" aria-labelledby="modal-user-detail-title"
    class="rounded-3xl card-edge text-on-surface p-0 w-[calc(100%-2rem)] max-w-md shadow-xl backdrop:bg-primary-deep/40">
    <header class="flex items-center justify-between px-6 py-5 border-b border-outline-variant/60">
      <h2 id="modal-user-detail-title" class="font-display font-bold text-xl text-on-surface">Detail Pengguna</h2>
      <button type="button" aria-label="Tutup" data-modal-close
        class="w-9 h-9 rounded-full inline-flex items-center justify-center text-on-surface-variant hover:bg-surface">
        <i data-lucide="x" class="w-4 h-4"></i>
      </button>
    </header>
    <div class="p-6 flex flex-col gap-3 text-sm">
      <div class="flex justify-between py-2 border-b border-outline-variant/60">
        <span class="text-on-surface-variant">Nama</span>
        <span id="detail-nama" class="font-semibold text-on-surface">-</span>
      </div>
      <div class="flex justify-between py-2 border-b border-outline-variant/60">
        <span class="text-on-surface-variant">Username</span>
        <span id="detail-username" class="font-mono text-xs text-on-surface">-</span>
      </div>
      <div class="flex justify-between py-2 border-b border-outline-variant/60">
        <span class="text-on-surface-variant">Email</span>
        <span id="detail-email" class="text-on-surface">-</span>
      </div>
      <div class="flex justify-between py-2 border-b border-outline-variant/60">
        <span class="text-on-surface-variant">Nomor HP</span>
        <span id="detail-hp" class="font-mono text-xs text-on-surface">-</span>
      </div>
      <div class="flex justify-between py-2 border-b border-outline-variant/60">
        <span class="text-on-surface-variant">Role</span>
        <span id="detail-role" class="capitalize font-medium text-on-surface">-</span>
      </div>
      <div class="flex justify-between py-2 border-b border-outline-variant/60">
        <span class="text-on-surface-variant">Bergabung</span>
        <span id="detail-joined" class="tabular-nums text-on-surface">-</span>
      </div>
      <div class="flex justify-between items-center pt-1">
        <span class="text-on-surface-variant">Status</span>
        <span id="detail-status"
          class="px-3 py-1 rounded-full bg-success-container text-on-success-container font-semibold text-xs">-</span>
      </div>
    </div>
    <footer class="flex items-center justify-end px-6 py-4 border-t border-outline-variant/60 bg-surface">
      <button type="button" data-modal-close
        class="px-5 py-2.5 rounded-full bg-primary text-on-primary hover:bg-primary-hover font-semibold text-xs transition">
        Tutup
      </button>
    </footer>
  </dialog>

  <!-- Modal Konfirmasi Ubah Status -->
  <dialog id="modal-confirm-toggle" role="alertdialog" aria-labelledby="modal-confirm-title"
    class="rounded-3xl card-edge text-on-surface p-0 w-[calc(100%-2rem)] max-w-md shadow-xl backdrop:bg-primary-deep/40">
    <header class="px-6 py-5 border-b border-outline-variant/60">
      <h2 id="modal-confirm-title" class="font-display font-bold text-xl text-on-surface">Konfirmasi Ubah Status</h2>
    </header>
    <div class="p-6">
      <p class="text-sm text-on-surface-variant leading-relaxed" id="confirm-text-message">
        Apakah Anda yakin ingin mengubah status pengguna ini?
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

      /* 1. LOGIKA MODAL DETAIL */
      const modalDetail = document.getElementById('modal-user-detail');

      document.querySelectorAll('[data-user-detail]').forEach(btn => {
        btn.addEventListener('click', () => {
          const d = btn.dataset;

          document.getElementById('detail-nama').textContent     = d.nama     || '-';
          document.getElementById('detail-username').textContent = d.username || '-';
          document.getElementById('detail-email').textContent    = d.email    || '-';
          document.getElementById('detail-hp').textContent       = d.hp       || '-';
          document.getElementById('detail-role').textContent     = d.role     || '-';
          document.getElementById('detail-joined').textContent   = d.joined   || '-';

          const statusEl = document.getElementById('detail-status');
          statusEl.textContent = d.status || '-';
          const isAktif = d.status && d.status.toLowerCase() === 'aktif';

          statusEl.className =
            'px-3 py-1 rounded-full font-semibold text-xs ' +
            (isAktif
              ? 'bg-success-container text-on-success-container'
              : 'bg-error-container text-on-error-container');

          modalDetail.showModal();
        });
      });

      modalDetail.querySelectorAll('[data-modal-close]').forEach(el => {
        el.addEventListener('click', () => modalDetail.close());
      });
      modalDetail.addEventListener('click', e => {
        if (e.target === modalDetail) modalDetail.close();
      });

      /* 2. LOGIKA MODAL KONFIRMASI UBAH STATUS */
      const modalConfirm  = document.getElementById('modal-confirm-toggle');
      const confirmText   = document.getElementById('confirm-text-message');
      const btnConfirmYes = document.getElementById('btn-confirm-toggle-yes');
      const btnCancel     = document.getElementById('btn-cancel-toggle');

      let formToSubmit = null;

      document.querySelectorAll('.btn-confirm-toggle').forEach(btn => {
        btn.addEventListener('click', function () {
          formToSubmit = this.closest('.form-toggle-status');
          const action = this.dataset.action;
          const name   = this.dataset.name;

          confirmText.innerHTML = `Apakah Anda yakin ingin <strong>${action}</strong> pengguna <strong>${name}</strong>?`;

          if (action === 'nonaktifkan') {
            btnConfirmYes.className = 'px-5 py-2.5 rounded-full bg-error text-on-primary font-semibold text-xs transition';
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

      /* 3. LOGIKA SEARCH, FILTER ROLE & STATUS */
      const searchInput  = document.getElementById('search-user');
      const filterRole   = document.getElementById('filter-role');
      const filterStatus = document.getElementById('filter-status');
      const rows         = document.querySelectorAll('#user-table tbody tr[data-status]');
      const emptyRow     = document.getElementById('user-empty-filter');
      const countLabel   = document.getElementById('user-count-label');

      function applyFilters() {
        const q      = (searchInput.value || '').toLowerCase().trim();
        const role   = (filterRole.value || '').toLowerCase();
        const status = (filterStatus.value || '').toLowerCase();
        let visibleCount = 0;

        rows.forEach(tr => {
          const text      = tr.textContent.toLowerCase();
          const rowRole   = (tr.dataset.role || '').toLowerCase();
          const rowStatus = (tr.dataset.status || '').toLowerCase();

          const matchQ      = !q      || text.includes(q);
          const matchRole   = !role   || rowRole === role;
          const matchStatus = !status || rowStatus === status;
          const isVisible   = matchQ && matchRole && matchStatus;

          tr.style.display = isVisible ? '' : 'none';
          if (isVisible) visibleCount++;
        });

        if (emptyRow && rows.length > 0) {
          emptyRow.classList.toggle('hidden', visibleCount > 0);
        }
        if (countLabel) {
          countLabel.textContent = `Menampilkan ${visibleCount} pengguna`;
        }
      }

      [searchInput, filterRole, filterStatus].forEach(el => {
        el?.addEventListener('input', applyFilters);
        el?.addEventListener('change', applyFilters);
      });
    });
  </script>
@endpush