<style>
    /* State Desktop Collapsed (w-64 -> w-[76px]) */
    @media (min-width: 1024px) {
        #sidebar.is-collapsed {
            width: 76px;
        }
        #sidebar.is-collapsed .sidebar-label {
            display: none !important;
        }
        #sidebar.is-collapsed .sidebar-header {
            padding-left: 0.75rem;
            padding-right: 0.75rem;
            justify-content: center;
        }
        #sidebar.is-collapsed .sidebar-brand {
            display: none !important;
        }
        #sidebar.is-collapsed .sidebar-nav {
            padding-left: 0.75rem;
            padding-right: 0.75rem;
        }
        #sidebar.is-collapsed .sidebar-link {
            justify-content: center;
            padding-left: 0;
            padding-right: 0;
        }
        #sidebar.is-collapsed .sidebar-footer-card {
            justify-content: center;
            padding-left: 0.5rem;
            padding-right: 0.5rem;
        }
        #sidebar.is-collapsed .icon-collapse {
            display: none;
        }
        #sidebar.is-collapsed .icon-expand {
            display: block;
        }
    }
</style>

@if (Auth::user() && Auth::user()->role === 'admin')
    <aside id="sidebar"
        class="fixed inset-y-0 left-0 z-40 w-64 bg-surface-container border-r border-outline-variant flex flex-col shrink-0 transform -translate-x-full lg:translate-x-0 lg:static transition-all duration-200 overflow-y-auto overflow-x-hidden">
        
        <div class="sidebar-header px-6 py-4 border-b border-outline-variant flex items-center justify-between gap-sm shrink-0">
            <a href="{{ route('admin.dashboard') }}" class="sidebar-brand flex items-center gap-sm rounded-md min-w-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <img src="{{ asset('assets/logo_desa.jpeg') }}" alt="Logo DesaSirkular" width="36" height="36" class="w-9 h-9 rounded-lg object-cover shrink-0">
                <span class="sidebar-label font-headline text-[18px] leading-6 font-semibold text-primary tracking-tight truncate">DesaSirkular</span>
            </a>

            {{-- Tombol Collapse Desktop --}}
            <button type="button" onclick="toggleDesktopSidebar()" aria-label="Buka atau tutup sidebar" title="Buka/Tutup Sidebar"
                class="hidden lg:inline-flex items-center justify-center w-9 h-9 rounded-lg text-on-surface-variant hover:bg-surface hover:text-primary transition-colors cursor-pointer shrink-0">
                <i data-lucide="panel-left-close" aria-hidden="true" class="icon-collapse w-4 h-4"></i>
                <i data-lucide="panel-left-open" aria-hidden="true" class="icon-expand hidden w-4 h-4"></i>
            </button>

            {{-- Tombol Tutup Mobile --}}
            <button id="btn-close-sidebar" type="button" onclick="toggleMobileSidebar()" aria-label="Tutup menu"
                class="lg:hidden w-11 h-11 rounded-lg text-on-surface-variant hover:bg-surface flex items-center justify-center focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <i data-lucide="x" aria-hidden="true" class="w-4 h-4"></i>
            </button>
        </div>

        @php
            $isActive = fn (string $pattern) => request()->routeIs($pattern);
            $linkClass = fn (string $pattern) => $isActive($pattern)
                ? 'sidebar-link min-h-11 flex items-center gap-md px-md py-sm rounded-lg font-body text-sm font-semibold transition-colors bg-primary-container text-primary'
                : 'sidebar-link min-h-11 flex items-center gap-md px-md py-sm rounded-lg font-body text-sm transition-colors text-on-surface-variant hover:bg-surface hover:text-primary';
        @endphp

        <nav class="sidebar-nav p-4 flex flex-col gap-6 overflow-y-auto flex-1" aria-label="Menu Admin">
            <div class="flex flex-col gap-xs">
                <span class="sidebar-label px-md font-label text-[11px] leading-[14px] font-semibold text-on-surface-variant uppercase tracking-wider">MENU UTAMA</span>
                <a href="{{ route('admin.dashboard') }}" title="Dashboard" class="{{ $linkClass('admin.dashboard') }}">
                    <i data-lucide="layout-grid" class="w-4 h-4 shrink-0"></i>
                    <span class="sidebar-label truncate">Dashboard</span>
                </a>
            </div>

            <div class="flex flex-col gap-xs">
                <span class="sidebar-label px-md font-label text-[11px] leading-[14px] font-semibold text-on-surface-variant uppercase tracking-wider">MANAJEMEN DATA</span>
                <a href="{{ route('admin.pengguna') }}" title="Pengguna" class="{{ $linkClass('admin.pengguna*') }}">
                    <i data-lucide="users" class="w-4 h-4 shrink-0"></i>
                    <span class="sidebar-label truncate">Pengguna</span>
                </a>
                <a href="{{ route('admin.manajemen.bank-sampah') }}" title="Bank Sampah" class="{{ $linkClass('admin.manajemen.bank-sampah*') }}">
                    <i data-lucide="building-2" class="w-4 h-4 shrink-0"></i>
                    <span class="sidebar-label truncate">Bank Sampah</span>
                </a>
                <a href="{{ route('admin.manajemen.petugas') }}" title="Petugas" class="{{ $linkClass('admin.manajemen.petugas*') }}">
                    <i data-lucide="user-cog" class="w-4 h-4 shrink-0"></i>
                    <span class="sidebar-label truncate">Petugas</span>
                </a>
                <a href="{{ route('admin.manajemen.dusun.index') }}" title="Dusun" class="{{ $linkClass('admin.manajemen.dusun.*') }}">
                    <i data-lucide="map-pin" class="w-4 h-4 shrink-0"></i>
                    <span class="sidebar-label truncate">Dusun</span>
                </a>
                <a href="{{ route('admin.kategori-sampah.index') }}" title="Kategori Sampah" class="{{ $linkClass('admin.kategori-sampah.*') }}">
                    <i data-lucide="package" class="w-4 h-4 shrink-0"></i>
                    <span class="sidebar-label truncate">Kategori Sampah</span>
                </a>
                <a href="{{ route('admin.manajemen.mitra') }}" title="Mitra Daur Ulang" class="{{ $linkClass('admin.manajemen.mitra*') }}">
                    <i data-lucide="handshake" class="w-4 h-4 shrink-0"></i>
                    <span class="sidebar-label truncate">Mitra Daur Ulang</span>
                </a>
            </div>

            <div class="flex flex-col gap-xs">
                <span class="sidebar-label px-md font-label text-[11px] leading-[14px] font-semibold text-on-surface-variant uppercase tracking-wider">MONITORING</span>
                <a href="{{ route('admin.penugasan.index') }}" title="Penjemputan" class="{{ $linkClass('admin.penugasan.*') }}">
                    <i data-lucide="truck" class="w-4 h-4 shrink-0"></i>
                    <span class="sidebar-label truncate">Penjemputan</span>
                </a>
                <a href="{{ route('admin.penarikan.index') }}" title="Penarikan Saldo" class="{{ $linkClass('admin.penarikan.*') }}">
                    <i data-lucide="wallet" class="w-4 h-4 shrink-0"></i>
                    <span class="sidebar-label truncate">Penarikan Saldo</span>
                </a>
                <a href="{{ route('admin.refund.index') }}" title="Refund Pembelian" class="{{ $linkClass('admin.refund.*') }}">
                    <i data-lucide="rotate-ccw" class="w-4 h-4 shrink-0"></i>
                    <span class="sidebar-label truncate">Refund Pembelian</span>
                </a>
                <a href="{{ route('admin.stok.index') }}" title="Stok" class="{{ $linkClass('admin.stok*') }}">
                    <i data-lucide="warehouse" class="w-4 h-4 shrink-0"></i>
                    <span class="sidebar-label truncate">Stok</span>
                </a>
            </div>

            <div class="flex flex-col gap-xs">
                <span class="sidebar-label px-md font-label text-[11px] leading-[14px] font-semibold text-on-surface-variant uppercase tracking-wider">PELAPORAN</span>
                <a href="{{ route('admin.laporan.index') }}" title="Laporan Keuangan" class="{{ $linkClass('admin.laporan*') }}">
                    <i data-lucide="file-bar-chart-2" class="w-4 h-4 shrink-0"></i>
                    <span class="sidebar-label truncate">Laporan Keuangan</span>
                </a>
                <a href="{{ route('admin.pengaduan.index') }}" title="Pengaduan" class="{{ $linkClass('admin.pengaduan*') }}">
                    <i data-lucide="message-square-warning" class="w-4 h-4 shrink-0"></i>
                    <span class="sidebar-label truncate">Pengaduan</span>
                </a>
            </div>

            <div class="flex flex-col gap-xs">
                <span class="sidebar-label px-md font-label text-[11px] leading-[14px] font-semibold text-on-surface-variant uppercase tracking-wider">PENGATURAN</span>
                <a href="#" title="Pengaturan" class="{{ $linkClass('admin.pengaturan*') }}">
                    <i data-lucide="settings" class="w-4 h-4 shrink-0"></i>
                    <span class="sidebar-label truncate">Pengaturan</span>
                </a>
                <a href="{{ route('profil.index') }}" title="Profil Saya" class="{{ $linkClass('profil.*') }}">
                    <i data-lucide="user" class="w-4 h-4 shrink-0"></i>
                    <span class="sidebar-label truncate">Profil Saya</span>
                </a>
            </div>

            <div class="flex flex-col gap-xs">
                <span class="sidebar-label px-md font-label text-[11px] leading-[14px] font-semibold text-on-surface-variant uppercase tracking-wider">AKUN</span>
                <button type="button" title="Keluar" onclick="document.getElementById('logout-modal').showModal()" class="sidebar-link min-h-11 w-full flex items-center gap-md px-md py-sm rounded-lg font-body text-sm text-on-surface-variant hover:bg-surface hover:text-error transition-colors cursor-pointer">
                    <i data-lucide="log-out" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                    <span class="sidebar-label truncate">Keluar</span>
                </button>
            </div>
        </nav>
    </aside>

@elseif (Auth::user() && Auth::user()->role === 'masyarakat')
    <aside id="sidebar"
        class="fixed inset-y-0 left-0 z-40 w-64 bg-surface-container text-on-surface border-r border-outline-variant min-h-dvh flex flex-col justify-between shrink-0 transform -translate-x-full lg:translate-x-0 lg:static transition-all duration-200 overflow-x-hidden">
        <div class="flex flex-col min-h-0 flex-1">
            {{-- Header Brand Sidebar --}}
            <div class="sidebar-header px-lg py-lg border-b border-outline-variant flex items-center justify-between gap-sm shrink-0">
                <a href="{{ route('masyarakat.dashboard') }}" class="sidebar-brand flex items-center gap-md min-w-0">
                    <img src="{{ asset('assets/logo_desa.jpeg') }}" alt="Logo DesaSirkular" width="36" height="36"
                        class="w-9 h-9 rounded-lg object-cover border border-outline-variant shrink-0">
                    <div class="sidebar-label flex flex-col min-w-0">
                        <span class="font-headline text-title-sm text-primary tracking-wide truncate">DESA-SIRKULAR</span>
                        <span class="font-label text-label-sm text-on-surface-variant truncate">Masyarakat</span>
                    </div>
                </a>

                <button type="button" onclick="toggleDesktopSidebar()" aria-label="Buka atau tutup sidebar" title="Buka/Tutup Sidebar"
                    class="hidden lg:inline-flex items-center justify-center w-9 h-9 rounded-lg text-on-surface-variant hover:bg-surface hover:text-primary transition-colors cursor-pointer shrink-0">
                    <i data-lucide="panel-left-close" aria-hidden="true" class="icon-collapse w-4 h-4"></i>
                    <i data-lucide="panel-left-open" aria-hidden="true" class="icon-expand hidden w-4 h-4"></i>
                </button>

                <button type="button" onclick="toggleMobileSidebar()" aria-label="Tutup menu"
                    class="lg:hidden inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface hover:text-primary transition-colors cursor-pointer shrink-0">
                    <i data-lucide="x" aria-hidden="true" class="w-4 h-4"></i>
                </button>
            </div>

            {{-- Navigasi Utama --}}
            <nav class="sidebar-nav p-md flex flex-col gap-lg overflow-y-auto flex-1" aria-label="Navigasi Masyarakat">
                {{-- MENU UTAMA --}}
                <div class="flex flex-col gap-xs">
                    <span class="sidebar-label px-md font-title text-label-sm text-on-surface-variant uppercase tracking-wider">
                        Menu Utama
                    </span>

                    @php $isDashboard = request()->routeIs('masyarakat.dashboard'); @endphp
                    <a href="{{ route('masyarakat.dashboard') }}" title="Dashboard"
                        @if ($isDashboard) aria-current="page" @endif
                        class="sidebar-link min-h-[42px] flex items-center gap-md px-md py-sm rounded-xl font-label text-label-lg transition-colors {{ $isDashboard ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="layout-dashboard" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Dashboard</span>
                    </a>
                </div>

                {{-- LAYANAN SAMPAH --}}
                <div class="flex flex-col gap-xs">
                    <span class="sidebar-label px-md font-title text-label-sm text-on-surface-variant uppercase tracking-wider">
                        Layanan Sampah
                    </span>

                    @php $isKategori = request()->routeIs('masyarakat.kategori-sampah*'); @endphp
                    <a href="{{ route('masyarakat.kategori-sampah') }}" title="Kategori & Harga Sampah"
                        @if ($isKategori) aria-current="page" @endif
                        class="sidebar-link min-h-[42px] flex items-center gap-md px-md py-sm rounded-xl font-label text-label-lg transition-colors {{ $isKategori ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="tags" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Kategori &amp; Harga Sampah</span>
                    </a>

                    @php $isSetoran = request()->routeIs('masyarakat.setoran*'); @endphp
                    <a href="{{ route('masyarakat.setoran') }}" title="Setoran Sampah"
                        @if ($isSetoran) aria-current="page" @endif
                        class="sidebar-link min-h-[42px] flex items-center gap-md px-md py-sm rounded-xl font-label text-label-lg transition-colors {{ $isSetoran ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="package-plus" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Setoran Sampah</span>
                    </a>

                    @php $isPenjemputan = request()->routeIs('masyarakat.penjemputan.*'); @endphp
                    <a href="{{ route('masyarakat.penjemputan.index') }}" title="Penjemputan Sampah"
                        @if ($isPenjemputan) aria-current="page" @endif
                        class="sidebar-link min-h-[42px] flex items-center gap-md px-md py-sm rounded-xl font-label text-label-lg transition-colors {{ $isPenjemputan ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="truck" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Penjemputan Sampah</span>
                    </a>

                    @php $isStatus = request()->is('masyarakat/status*') || request()->routeIs('masyarakat.status*'); @endphp
                    <a href="{{ url('/masyarakat/status-pengajuan') }}" title="Status Pengajuan"
                        @if ($isStatus) aria-current="page" @endif
                        class="sidebar-link min-h-[42px] flex items-center gap-md px-md py-sm rounded-xl font-label text-label-lg transition-colors {{ $isStatus ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="clock" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Status Pengajuan</span>
                    </a>
                </div>

                {{-- TABUNGAN & INFO --}}
                <div class="flex flex-col gap-xs">
                    <span class="sidebar-label px-md font-title text-label-sm text-on-surface-variant uppercase tracking-wider">
                        Tabungan &amp; Info
                    </span>

                    @php $isSaldo = request()->routeIs('masyarakat.saldo.*'); @endphp
                    <a href="{{ route('masyarakat.saldo.index') }}" title="Saldo & Penarikan"
                        @if ($isSaldo) aria-current="page" @endif
                        class="sidebar-link min-h-[42px] flex items-center gap-md px-md py-sm rounded-xl font-label text-label-lg transition-colors {{ $isSaldo ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="wallet" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Saldo &amp; Penarikan</span>
                    </a>

                    @php $isRiwayat = request()->is('masyarakat/riwayat*') || request()->routeIs('masyarakat.riwayat*'); @endphp
                    <a href="{{ route('masyarakat.riwayat-transaksi') }}" title="Riwayat Transaksi"
                        @if ($isRiwayat) aria-current="page" @endif
                        class="sidebar-link min-h-[42px] flex items-center gap-md px-md py-sm rounded-xl font-label text-label-lg transition-colors {{ $isRiwayat ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="history" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Riwayat Transaksi</span>
                    </a>

                    @php $isLokasi = request()->is('masyarakat/lokasi*') || request()->routeIs('masyarakat.lokasi*'); @endphp
                    <a href="{{ route('masyarakat.lokasi-bank') }}" title="Lokasi Bank Sampah"
                        @if ($isLokasi) aria-current="page" @endif
                        class="sidebar-link min-h-[42px] flex items-center gap-md px-md py-sm rounded-xl font-label text-label-lg transition-colors {{ $isLokasi ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="map-pin" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Lokasi Bank Sampah</span>
                    </a>
                </div>

                {{-- BANTUAN --}}
                <div class="flex flex-col gap-xs">
                    <span class="sidebar-label px-md font-title text-label-sm text-on-surface-variant uppercase tracking-wider">
                        Bantuan
                    </span>

                    @php $isPelaporan = request()->is('masyarakat/pelaporan*'); @endphp
                    <a href="{{ url('/masyarakat/pelaporan') }}" title="Pelaporan & Pengaduan"
                        @if ($isPelaporan) aria-current="page" @endif
                        class="sidebar-link min-h-[42px] flex items-center gap-md px-md py-sm rounded-xl font-label text-label-lg transition-colors {{ $isPelaporan ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="message-square-warning" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Pelaporan &amp; Pengaduan</span>
                    </a>
                </div>

                {{-- AKUN --}}
                <div class="flex flex-col gap-xs">
                    <span class="sidebar-label px-md font-title text-label-sm text-on-surface-variant uppercase tracking-wider">
                        Akun
                    </span>

                    @php $isProfil = request()->routeIs('profil.*'); @endphp
                    <a href="{{ route('profil.index') }}" title="Profil Saya"
                        @if ($isProfil) aria-current="page" @endif
                        class="sidebar-link min-h-[42px] flex items-center gap-md px-md py-sm rounded-xl font-label text-label-lg transition-colors {{ $isProfil ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="user-circle" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Profil Saya</span>
                    </a>

                    <button type="button" title="Keluar" onclick="document.getElementById('logout-modal')?.showModal()"
                        class="sidebar-link w-full min-h-[42px] text-left flex items-center gap-md px-md py-sm rounded-xl text-error hover:bg-error-container/60 font-label text-label-lg transition-colors cursor-pointer">
                        <i data-lucide="log-out" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Keluar</span>
                    </button>
                </div>
            </nav>
        </div>
    </aside>

@elseif (Auth::user() && Auth::user()->role === 'mitra')
    <aside id="sidebar"
        class="fixed inset-y-0 left-0 z-40 w-64 bg-surface-container border-r border-outline-variant flex flex-col shrink-0 transform -translate-x-full lg:translate-x-0 lg:static transition-all duration-200 overflow-y-auto overflow-x-hidden">
        
        <div class="sidebar-header px-xl py-lg border-b border-outline-variant flex items-center justify-between gap-sm shrink-0">
            <a href="{{ url('/mitra') }}" class="sidebar-brand flex items-center gap-sm rounded-md min-w-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <img src="{{ asset('assets/logo_desa.jpeg') }}" alt="Logo DesaSirkular" width="36" height="36"
                    class="w-9 h-9 rounded-lg object-cover shrink-0">
                <span class="sidebar-label font-headline text-title-lg text-primary tracking-tight truncate">DesaSirkular</span>
            </a>

            <button type="button" onclick="toggleDesktopSidebar()" aria-label="Buka atau tutup sidebar" title="Buka/Tutup Sidebar"
                class="hidden lg:inline-flex items-center justify-center w-9 h-9 rounded-lg text-on-surface-variant hover:bg-surface hover:text-primary transition-colors cursor-pointer shrink-0">
                <i data-lucide="panel-left-close" aria-hidden="true" class="icon-collapse w-4 h-4"></i>
                <i data-lucide="panel-left-open" aria-hidden="true" class="icon-expand hidden w-4 h-4"></i>
            </button>

            <button type="button" onclick="toggleMobileSidebar()" aria-label="Tutup menu"
                class="lg:hidden w-11 h-11 rounded-lg text-on-surface-variant hover:bg-surface flex items-center justify-center focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <i data-lucide="x" aria-hidden="true" class="w-4 h-4"></i>
            </button>
        </div>

        <nav aria-label="Menu Mitra" class="sidebar-nav p-lg flex flex-col gap-xl flex-1">
            <div class="flex flex-col gap-xs">
                <span class="sidebar-label px-md font-label text-label-sm text-on-surface-variant uppercase tracking-wider">MENU UTAMA</span>
                <a href="{{ route('mitra.dashboard') }}" title="Beranda"
                    class="sidebar-link min-h-11 flex items-center gap-md px-md py-sm rounded-lg font-body text-body-md transition-colors {{ request()->is('mitra') ? 'bg-primary-container text-primary font-title' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                    <i data-lucide="layout-grid" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                    <span class="sidebar-label truncate">Beranda</span>
                </a>
            </div>

            <div class="flex flex-col gap-xs">
                <span class="sidebar-label px-md font-label text-label-sm text-on-surface-variant uppercase tracking-wider">MARKETPLACE SAMPAH</span>
                <a href="{{ route('mitra.katalog.index') }}" title="Katalog Material"
                    class="sidebar-link min-h-11 flex items-center gap-md px-md py-sm rounded-lg font-body text-body-md transition-colors {{ request()->routeIs('mitra.katalog.*') ? 'bg-primary-container text-primary font-title' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                    <i data-lucide="store" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                    <span class="sidebar-label truncate">Katalog Material</span>
                </a>
            </div>

            <div class="flex flex-col gap-xs">
                <span class="sidebar-label px-md font-label text-label-sm text-on-surface-variant uppercase tracking-wider">TRANSAKSI</span>
                <a href="{{ route('mitra.checkout.index') }}" title="Keranjang & Checkout"
                    class="sidebar-link min-h-11 flex items-center gap-md px-md py-sm rounded-lg font-body text-body-md transition-colors {{ request()->routeIs('mitra.checkout.*', 'mitra.cart.*') ? 'bg-primary-container text-primary font-title' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                    <i data-lucide="shopping-cart" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                    <span class="sidebar-label truncate">Keranjang &amp; Checkout</span>
                </a>
                <a href="{{ route('mitra.pengiriman') }}" title="Pesanan & Pengiriman"
                    class="sidebar-link min-h-11 flex items-center gap-md px-md py-sm rounded-lg font-body text-body-md transition-colors {{ request()->routeIs('mitra.pengiriman*') ? 'bg-primary-container text-primary font-title' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                    <i data-lucide="clipboard-list" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                    <span class="sidebar-label truncate">Pesanan &amp; Pengiriman</span>
                </a>
            </div>

            <div class="flex flex-col gap-xs">
                <span class="sidebar-label px-md font-label text-label-sm text-on-surface-variant uppercase tracking-wider">BANTUAN</span>
                <a href="{{ url('/mitra/pelaporan') }}" title="Pelaporan & Pengaduan"
                    class="sidebar-link min-h-11 flex items-center gap-md px-md py-sm rounded-lg font-body text-body-md transition-colors {{ request()->is('mitra/pelaporan*') ? 'bg-primary-container text-primary font-title' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                    <i data-lucide="message-square-warning" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                    <span class="sidebar-label truncate">Pelaporan &amp; Pengaduan</span>
                </a>
            </div>

            <div class="flex flex-col gap-xs">
                <span class="sidebar-label px-md font-label text-label-sm text-on-surface-variant uppercase tracking-wider">AKUN</span>
                <a href="{{ route('mitra.profil') }}" title="Profil Mitra"
                    class="sidebar-link min-h-11 flex items-center gap-md px-md py-sm rounded-lg font-body text-body-md transition-colors {{ request()->is('mitra/profil*') ? 'bg-primary-container text-primary font-title' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                    <i data-lucide="building-2" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                    <span class="sidebar-label truncate">Profil Mitra</span>
                </a>
                <button type="button" title="Keluar" onclick="document.getElementById('logout-modal').showModal()"
                    class="sidebar-link min-h-11 w-full flex items-center gap-md px-md py-sm rounded-lg font-body text-body-md text-on-surface-variant hover:bg-surface hover:text-error transition-colors cursor-pointer">
                    <i data-lucide="log-out" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                    <span class="sidebar-label truncate">Keluar</span>
                </button>
            </div>
        </nav>
    </aside>

@elseif (Auth::user() && Auth::user()->role === 'pengelola')
    <aside id="sidebar"
        class="fixed inset-y-0 left-0 z-40 w-64 bg-surface-container text-on-surface border-r border-outline-variant min-h-dvh flex flex-col justify-between shrink-0 transform -translate-x-full lg:translate-x-0 lg:static transition-all duration-200 overflow-x-hidden">
        <div class="flex flex-col min-h-0 flex-1">
            {{-- Header Brand Sidebar --}}
            <div class="sidebar-header px-lg py-lg border-b border-outline-variant flex items-center justify-between gap-sm shrink-0">
                <a href="{{ route('pengelola.dashboard') }}" class="sidebar-brand flex items-center gap-md min-w-0">
                    <img src="{{ asset('assets/logo_desa.jpeg') }}" alt="Logo DESA-SIRKULAR"
                        class="w-9 h-9 rounded-lg object-cover border border-outline-variant shrink-0">
                    <div class="sidebar-label flex flex-col min-w-0">
                        <span class="font-headline text-title-sm text-primary tracking-wide truncate">DESA-SIRKULAR</span>
                        <span class="font-label text-label-sm text-on-surface-variant truncate">Pengelola Bank Sampah</span>
                    </div>
                </a>

                <button type="button" onclick="toggleDesktopSidebar()" aria-label="Buka atau tutup sidebar" title="Buka/Tutup Sidebar"
                    class="hidden lg:inline-flex items-center justify-center w-9 h-9 rounded-lg text-on-surface-variant hover:bg-surface hover:text-primary transition-colors cursor-pointer shrink-0">
                    <i data-lucide="panel-left-close" aria-hidden="true" class="icon-collapse w-4 h-4"></i>
                    <i data-lucide="panel-left-open" aria-hidden="true" class="icon-expand hidden w-4 h-4"></i>
                </button>

                <button type="button" onclick="toggleMobileSidebar()" aria-label="Tutup menu"
                    class="lg:hidden inline-flex items-center justify-center w-8 h-8 rounded-lg text-on-surface-variant hover:bg-surface hover:text-primary transition-colors cursor-pointer shrink-0">
                    <i data-lucide="x" aria-hidden="true" class="w-4 h-4"></i>
                </button>
            </div>

            {{-- Navigasi Utama --}}
            <nav class="sidebar-nav p-md flex flex-col gap-lg overflow-y-auto flex-1" aria-label="Navigasi Pengelola">
                {{-- MENU UTAMA --}}
                <div class="flex flex-col gap-xs">
                    <span class="sidebar-label px-md font-title text-label-sm text-on-surface-variant uppercase tracking-wider">
                        Menu Utama
                    </span>

                    @php $isDashboard = request()->routeIs('pengelola.dashboard'); @endphp
                    <a href="{{ route('pengelola.dashboard') }}" title="Dashboard"
                        @if ($isDashboard) aria-current="page" @endif
                        class="sidebar-link min-h-[42px] flex items-center gap-md px-md py-sm rounded-xl font-title text-label-lg transition-colors {{ $isDashboard ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="layout-dashboard" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Dashboard</span>
                    </a>
                </div>

                {{-- OPERASIONAL --}}
                <div class="flex flex-col gap-xs">
                    <span class="sidebar-label px-md font-title text-label-sm text-on-surface-variant uppercase tracking-wider">
                        Operasional
                    </span>

                    @php $isKategori = request()->routeIs('pengelola.kategori-sampah.*'); @endphp
                    <a href="{{ route('pengelola.kategori-sampah.index') }}" title="Kategori & Harga Sampah"
                        @if ($isKategori) aria-current="page" @endif
                        class="sidebar-link min-h-[42px] flex items-center gap-md px-md py-sm rounded-xl font-title text-label-lg transition-colors {{ $isKategori ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="tags" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Kategori &amp; Harga Sampah</span>
                    </a>

                    @php $isSetoran = request()->routeIs('pengelola.setoran*'); @endphp
                    <a href="{{ route('pengelola.setoran') }}" title="Pengajuan Setoran"
                        @if ($isSetoran) aria-current="page" @endif
                        class="sidebar-link min-h-[42px] flex items-center gap-md px-md py-sm rounded-xl font-title text-label-lg transition-colors {{ $isSetoran ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="inbox" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Pengajuan Setoran</span>
                    </a>

                    @php $isMonitoring = request()->routeIs('pengelola.monitoring.penjemputan*'); @endphp
                    <a href="{{ route('pengelola.monitoring.penjemputan') }}" title="Monitoring Penjemputan"
                        @if ($isMonitoring) aria-current="page" @endif
                        class="sidebar-link min-h-[42px] flex items-center gap-md px-md py-sm rounded-xl font-title text-label-lg transition-colors {{ $isMonitoring ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="truck" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Monitoring Penjemputan</span>
                    </a>

                    @php $isPenimbangan = request()->routeIs('pengelola.riwayat.penimbangan*'); @endphp
                    <a href="{{ route('pengelola.riwayat.penimbangan') }}" title="Riwayat Penimbangan"
                        @if ($isPenimbangan) aria-current="page" @endif
                        class="sidebar-link min-h-[42px] flex items-center gap-md px-md py-sm rounded-xl font-title text-label-lg transition-colors {{ $isPenimbangan ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="scale" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Riwayat Penimbangan</span>
                    </a>

                    @php $isStok = request()->routeIs('pengelola.stok*'); @endphp
                    <a href="{{ route('pengelola.stok') }}" title="Monitoring Stok"
                        @if ($isStok) aria-current="page" @endif
                        class="sidebar-link min-h-[42px] flex items-center gap-md px-md py-sm rounded-xl font-title text-label-lg transition-colors {{ $isStok ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="package" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Monitoring Stok</span>
                    </a>

                    @php $isPenarikan = request()->routeIs('pengelola.penarikan.*'); @endphp
                    <a href="{{ route('pengelola.penarikan.index') }}" title="Penarikan Saldo"
                        @if ($isPenarikan) aria-current="page" @endif
                        class="sidebar-link min-h-[42px] flex items-center gap-md px-md py-sm rounded-xl font-title text-label-lg transition-colors {{ $isPenarikan ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="wallet" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Penarikan Saldo</span>
                    </a>

                    @php $isPembelian = request()->routeIs('pengelola.pembelian.*'); @endphp
                    <a href="{{ route('pengelola.pembelian.index') }}" title="Pembelian Mitra"
                        @if ($isPembelian) aria-current="page" @endif
                        class="sidebar-link min-h-[42px] flex items-center gap-md px-md py-sm rounded-xl font-title text-label-lg transition-colors {{ $isPembelian ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="handshake" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Pembelian Mitra</span>
                    </a>
                </div>

                {{-- LAPORAN & AKUN --}}
                <div class="flex flex-col gap-xs">
                    <span class="sidebar-label px-md font-title text-label-sm text-on-surface-variant uppercase tracking-wider">
                        Laporan &amp; Akun
                    </span>

                    @php $isPelaporan = request()->is('pengelola/pelaporan*'); @endphp
                    <a href="{{ url('/pengelola/pelaporan') }}" title="Pelaporan & Pengaduan"
                        @if ($isPelaporan) aria-current="page" @endif
                        class="sidebar-link min-h-[42px] flex items-center gap-md px-md py-sm rounded-xl font-title text-label-lg transition-colors {{ $isPelaporan ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="message-square-warning" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Pelaporan &amp; Pengaduan</span>
                    </a>

                    @php $isProfil = request()->routeIs('profil.*'); @endphp
                    <a href="{{ route('profil.index') }}" title="Profil Saya"
                        @if ($isProfil) aria-current="page" @endif
                        class="sidebar-link min-h-[42px] flex items-center gap-md px-md py-sm rounded-xl font-title text-label-lg transition-colors {{ $isProfil ? 'bg-primary text-on-primary' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="user-circle" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Profil Saya</span>
                    </a>

                    <button type="button" title="Keluar" onclick="document.getElementById('logout-modal').showModal()"
                        class="sidebar-link w-full min-h-[42px] text-left flex items-center gap-md px-md py-sm rounded-xl text-error hover:bg-error-container/60 font-title text-label-lg transition-colors cursor-pointer">
                        <i data-lucide="log-out" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Keluar</span>
                    </button>
                </div>
            </nav>
        </div>

        {{-- Footer Akun Pengelola --}}
        <div class="sidebar-footer-card p-md border-t border-outline-variant shrink-0 bg-surface/50 flex items-center gap-sm" title="{{ Auth::user()->name }}">
            <div class="w-9 h-9 rounded-xl bg-primary-container border border-outline-variant text-primary font-title text-label-sm flex items-center justify-center shrink-0">
                {{ strtoupper(substr(Auth::user()->name ?? 'P', 0, 1)) }}
            </div>
            <div class="sidebar-label min-w-0">
                <p class="font-title text-label-md text-on-surface truncate">{{ Auth::user()->name }}</p>
                <p class="font-body text-label-sm text-on-surface-variant truncate">Pengelola Unit</p>
            </div>
        </div>
    </aside>

@elseif (Auth::user() && Auth::user()->role === 'petugas')
    <aside id="sidebar"
        class="fixed inset-y-0 left-0 z-40 w-64 bg-surface-container border-r border-outline-variant flex flex-col justify-between shrink-0 transform -translate-x-full lg:translate-x-0 lg:static transition-all duration-200 overflow-y-auto overflow-x-hidden">
        <div>
            {{-- Brand Header --}}
            <div class="sidebar-header px-xl py-lg border-b border-outline-variant flex items-center justify-between gap-sm">
                <a href="{{ route('petugas.dashboard') }}"
                    class="sidebar-brand flex items-center gap-sm rounded-md min-w-0 focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <img src="{{ asset('assets/logo_desa.jpeg') }}" alt="Logo DesaSirkular" width="36" height="36"
                        class="w-9 h-9 rounded-lg object-cover shrink-0">
                    <div class="sidebar-label flex flex-col min-w-0">
                        <span class="font-headline text-title-md text-primary tracking-tight leading-tight truncate">DesaSirkular</span>
                        <span class="font-label text-label-sm text-on-surface-variant truncate">Petugas Lapangan</span>
                    </div>
                </a>

                <button type="button" onclick="toggleDesktopSidebar()" aria-label="Buka atau tutup sidebar" title="Buka/Tutup Sidebar"
                    class="hidden lg:inline-flex items-center justify-center w-9 h-9 rounded-lg text-on-surface-variant hover:bg-surface hover:text-primary transition-colors cursor-pointer shrink-0">
                    <i data-lucide="panel-left-close" aria-hidden="true" class="icon-collapse w-4 h-4"></i>
                    <i data-lucide="panel-left-open" aria-hidden="true" class="icon-expand hidden w-4 h-4"></i>
                </button>

                <button type="button" onclick="toggleMobileSidebar()" aria-label="Tutup menu"
                    class="lg:hidden w-11 h-11 rounded-lg text-on-surface-variant hover:bg-surface flex items-center justify-center focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <i data-lucide="x" aria-hidden="true" class="w-4 h-4"></i>
                </button>
            </div>

            {{-- Categorized Navigation --}}
            <nav aria-label="Menu Petugas" class="sidebar-nav p-lg flex flex-col gap-xl">
                {{-- MENU UTAMA --}}
                <div class="flex flex-col gap-xs">
                    <span class="sidebar-label px-md font-label text-label-sm text-on-surface-variant uppercase tracking-wider">MENU UTAMA</span>
                    <a href="{{ route('petugas.dashboard') }}" title="Dashboard"
                        class="sidebar-link min-h-11 flex items-center gap-md px-md py-sm rounded-lg font-body text-body-md transition-colors {{ request()->routeIs('petugas.dashboard') ? 'bg-primary-container text-primary font-title' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="layout-grid" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Dashboard</span>
                    </a>
                </div>

                {{-- PENGANGKUTAN --}}
                <div class="flex flex-col gap-xs">
                    <span class="sidebar-label px-md font-label text-label-sm text-on-surface-variant uppercase tracking-wider">PENGANGKUTAN</span>
                    <a href="{{ route('petugas.daftar-tugas') }}" title="Daftar Tugas"
                        class="sidebar-link min-h-11 flex items-center gap-md px-md py-sm rounded-lg font-body text-body-md transition-colors {{ request()->routeIs('petugas.daftar-tugas*') ? 'bg-primary-container text-primary font-title' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="clipboard-list" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Daftar Tugas</span>
                    </a>
                    <a href="{{ route('petugas.lokasi.index') }}" title="Lokasi Penjemputan"
                        class="sidebar-link min-h-11 flex items-center gap-md px-md py-sm rounded-lg font-body text-body-md transition-colors {{ request()->routeIs('petugas.lokasi.*') ? 'bg-primary-container text-primary font-title' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="map-pin" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Lokasi Penjemputan</span>
                    </a>
                    <a href="{{ route('petugas.berlangsung.index') }}" title="Tugas Berlangsung"
                        class="sidebar-link min-h-11 flex items-center gap-md px-md py-sm rounded-lg font-body text-body-md transition-colors {{ request()->routeIs('petugas.berlangsung.*') ? 'bg-primary-container text-primary font-title' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="truck" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Tugas Berlangsung</span>
                    </a>
                    <a href="{{ route('petugas.pengiriman') }}" title="Tugas Pengiriman"
                        class="sidebar-link min-h-11 flex items-center gap-md px-md py-sm rounded-lg font-body text-body-md transition-colors {{ request()->routeIs('petugas.pengiriman*') ? 'bg-primary-container text-primary font-title' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="package-check" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Tugas Pengiriman</span>
                    </a>
                    <a href="{{ route('petugas.riwayat.penjemputan') }}" title="Riwayat Pengangkutan"
                        class="sidebar-link min-h-11 flex items-center gap-md px-md py-sm rounded-lg font-body text-body-md transition-colors {{ request()->routeIs('petugas.riwayat.*') ? 'bg-primary-container text-primary font-title' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="history" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Riwayat Pengangkutan</span>
                    </a>
                </div>

                {{-- BANTUAN --}}
                <div class="flex flex-col gap-xs">
                    <span class="sidebar-label px-md font-label text-label-sm text-on-surface-variant uppercase tracking-wider">BANTUAN</span>
                    <a href="{{ url('/petugas/pelaporan') }}" title="Pelaporan & Pengaduan"
                        class="sidebar-link min-h-11 flex items-center gap-md px-md py-sm rounded-lg font-body text-body-md transition-colors {{ request()->is('petugas/pelaporan*') ? 'bg-primary-container text-primary font-title' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="message-square-warning" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Pelaporan &amp; Pengaduan</span>
                    </a>
                </div>

                {{-- AKUN --}}
                <div class="flex flex-col gap-xs">
                    <span class="sidebar-label px-md font-label text-label-sm text-on-surface-variant uppercase tracking-wider">AKUN</span>
                    <a href="{{ route('profil.index') }}" title="Profil Saya"
                        class="sidebar-link min-h-11 flex items-center gap-md px-md py-sm rounded-lg font-body text-body-md transition-colors {{ request()->routeIs('profil.*') ? 'bg-primary-container text-primary font-title' : 'text-on-surface-variant hover:bg-surface hover:text-primary' }}">
                        <i data-lucide="user-circle" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Profil Saya</span>
                    </a>
                    <button type="button" title="Keluar" onclick="document.getElementById('logout-modal').showModal()"
                        class="sidebar-link w-full min-h-11 flex items-center gap-md px-md py-sm rounded-lg font-body text-body-md text-on-surface-variant hover:bg-surface hover:text-error transition-colors cursor-pointer">
                        <i data-lucide="log-out" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
                        <span class="sidebar-label truncate">Keluar</span>
                    </button>
                </div>
            </nav>
        </div>

        {{-- Info Petugas Aktif --}}
        <div class="p-lg border-t border-outline-variant" title="Petugas: {{ Auth::user()->name }}">
            <div class="sidebar-footer-card px-md py-sm rounded-xl bg-surface border border-outline-variant flex items-center gap-sm">
                <span class="w-2.5 h-2.5 rounded-full bg-primary shrink-0"></span>
                <p class="sidebar-label font-body text-body-sm text-on-surface-variant truncate">
                    Petugas: <span class="font-title text-on-surface">{{ Auth::user()->name }}</span>
                </p>
            </div>
        </div>
    </aside>
@endif

<script>
    (function () {
        const STORAGE_KEY = 'desa_sirkular_sidebar_collapsed';
        const sidebar = document.getElementById('sidebar');

        // Terapkan status tersimpan saat halaman dimuat (hanya di desktop)
        if (sidebar && localStorage.getItem(STORAGE_KEY) === '1') {
            sidebar.classList.add('is-collapsed');
        }

        window.toggleDesktopSidebar = function () {
            if (!sidebar) return;
            const collapsed = sidebar.classList.toggle('is-collapsed');
            localStorage.setItem(STORAGE_KEY, collapsed ? '1' : '0');
        };

        // Kompatibilitas dengan pemanggilan lama jika masih dipakai di layout lain
        window.toggleSidebarCollapse = window.toggleDesktopSidebar;
    })();
</script>