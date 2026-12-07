@if (Auth::user() && Auth::user()->role === 'admin')
    <header class="bg-surface-container/85 backdrop-blur-md border-b border-outline-variant/80 px-4 sm:px-8 py-4 sticky top-0 z-20">
  <div class="max-w-[1440px] w-full mx-auto flex items-center justify-between gap-4">
    <div class="flex items-center gap-3 min-w-0">
      <button id="btn-open-sidebar" type="button" aria-label="Buka menu navigasi" class="lg:hidden shrink-0 inline-flex items-center justify-center w-11 h-11 rounded-full card-edge text-primary">
        <i data-lucide="menu" class="w-5 h-5"></i>
      </button>
      <div class="min-w-0">
        <h1 class="font-display font-bold text-2xl sm:text-3xl text-on-surface tracking-tight truncate leading-tight">
          @yield('page-title', 'Ringkasan Ekosistem Sirkular')
        </h1>
        <p class="text-xs text-on-surface-variant mt-0.5 tabular-nums truncate">
          @hasSection('page-description')
            @yield('page-description')
          @else
            {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d F Y') }}
          @endif
        </p>
      </div>
    </div>

    <!-- Right Controls dengan Rim Highlight Simpel -->
    <div class="flex items-center gap-2.5 sm:gap-3 shrink-0">
      <button type="button" aria-label="Cari transaksi" class="inline-flex items-center justify-center w-10 h-10 sm:w-11 sm:h-11 rounded-full card-edge text-on-surface hover:text-primary">
        <i data-lucide="search" class="w-4 h-4"></i>
      </button>

      <button type="button" onclick="document.getElementById('logout-modal').showModal()" class="inline-flex items-center justify-center gap-2 h-10 sm:h-11 px-3 sm:px-4 rounded-full card-edge text-on-surface-variant hover:text-error" aria-label="Keluar dari akun" title="Keluar">
        <i data-lucide="log-out" class="w-4 h-4"></i>
        <span class="hidden sm:inline font-semibold text-xs">Keluar</span>
      </button>

      <a href="{{ route('profil.index') }}" class="flex items-center gap-3 pl-1.5 pr-3.5 py-1.5 rounded-full card-edge" aria-label="Buka profil {{ auth()->user()->name }}">
        @if (auth()->user()->avatar_url)
          <img src="{{ auth()->user()->avatar_url }}" alt="Foto profil {{ auth()->user()->name }}" width="36" height="36"
            class="w-8 h-8 sm:w-9 sm:h-9 rounded-full object-cover ring-1 ring-primary/15">
        @else
          <span class="w-8 h-8 sm:w-9 sm:h-9 rounded-full bg-primary text-on-primary flex items-center justify-center font-display font-bold text-xs" aria-hidden="true">
            {{ auth()->user()->avatar_initials }}
          </span>
        @endif
        <div class="hidden md:flex flex-col text-left">
          <span class="font-semibold text-xs text-on-surface leading-tight">{{ auth()->user()->name }}</span>
          <span class="text-[11px] text-on-surface-variant">{{ auth()->user()->role_label }}</span>
        </div>
      </a>
    </div>
  </div>
</header>
@elseif(Auth::user() && Auth::user()->role === 'masyarakat')
   <header class="sticky top-0 z-30 bg-surface-container/95 backdrop-blur-xs border-b border-outline-variant px-lg sm:px-xl py-md flex items-center justify-between gap-md">
    {{-- Kiri: Tombol Menu Mobile + Breadcrumb & Judul Halaman --}}
    <div class="flex items-center gap-md min-w-0">
        <button type="button" onclick="toggleMobileSidebar()" aria-label="Buka menu navigasi"
            class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl border border-outline-variant bg-surface text-on-surface hover:border-primary hover:text-primary transition-colors cursor-pointer shrink-0">
            <i data-lucide="menu" aria-hidden="true" class="w-5 h-5"></i>
        </button>

        <div class="flex flex-col min-w-0">
            <nav aria-label="Breadcrumb"
                class="flex items-center gap-xs font-title text-label-sm text-on-surface-variant">
                <span>Masyarakat</span>
                <i data-lucide="chevron-right" aria-hidden="true" class="w-3.5 h-3.5 shrink-0"></i>
                <span class="text-primary truncate">@yield('page-title', 'Dashboard')</span>
            </nav>
            <h1 class="font-headline text-title-lg sm:text-headline-md text-on-surface truncate">
                @yield('page-title', 'Dashboard')
            </h1>
        </div>
    </div>

    {{-- Kanan: Tanggal Hari Ini, User Menu & Keluar --}}
    <div class="flex items-center gap-sm sm:gap-md shrink-0">
        <div class="hidden md:flex items-center gap-xs px-md py-sm rounded-xl border border-outline-variant bg-surface text-on-surface-variant">
            <i data-lucide="calendar" aria-hidden="true" class="w-4 h-4 text-primary shrink-0"></i>
            <span class="font-body text-body-sm tabular-nums">{{ now()->translatedFormat('l, d M Y') }}</span>
        </div>

        @include('components.user-menu')

        <button type="button"
            onclick="const m = document.getElementById('logout-modal'); if (m) { m.showModal(); } else if (confirm('Yakin ingin keluar dari akun ini?')) { window.location.href = '{{ route('logout') }}'; }"
            aria-label="Keluar dari akun" title="Keluar"
            class="inline-flex items-center justify-center gap-xs min-h-[40px] px-md rounded-xl border border-outline-variant bg-surface text-on-surface-variant hover:border-error/40 hover:bg-error-container hover:text-error font-title text-label-md transition-colors cursor-pointer">
            <i data-lucide="log-out" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
            <span class="hidden sm:inline">Keluar</span>
        </button>
    </div>
</header>
@elseif(Auth::user() && Auth::user()->role === 'mitra')
   <header class="sticky top-0 z-20 bg-surface-container border-b border-outline-variant px-md sm:px-2xl py-lg flex items-center justify-between gap-md">
        <div class="flex items-center gap-md min-w-0">
          <button type="button" onclick="toggleMobileSidebar()" aria-label="Buka menu" class="lg:hidden w-11 h-11 rounded-lg border border-outline-variant bg-surface flex items-center justify-center text-primary shrink-0 hover:bg-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
            <i data-lucide="menu" aria-hidden="true" class="w-5 h-5"></i>
          </button>
          <div class="flex flex-col min-w-0">
            <h1 class="font-headline text-headline-md sm:text-headline-lg text-on-surface truncate">@yield('page-title', 'Beranda Mitra')</h1>
            @if (trim($__env->yieldContent('page-subtitle', 'Temukan bahan baku daur ulang terpilah dari bank sampah desa.')) !== '')
              <p class="font-body text-body-sm text-on-surface-variant truncate hidden sm:block">@yield('page-subtitle', 'Temukan bahan baku daur ulang terpilah dari bank sampah desa.')</p>
            @endif
          </div>
        </div>

        <!-- Search, Cart & Profile Pill -->
        <div class="flex items-center gap-sm shrink-0">
          @hasSection('header-search')
            @yield('header-search')
          @endif

          <button type="button" onclick="openCartDrawer()" aria-label="Keranjang pembelian" class="relative w-11 h-11 rounded-lg border border-outline-variant bg-surface-container hover:bg-primary-container flex items-center justify-center text-primary focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
            <i data-lucide="shopping-cart" aria-hidden="true" class="w-4 h-4"></i>
            <span id="cart-badge" class="absolute -top-1 -right-1 min-w-5 h-5 px-1 rounded-full bg-primary text-on-primary font-mono text-label-sm flex items-center justify-center">{{ count(session('mitra_cart.'.auth()->id(), [])) }}</span>
          </button>

          <button type="button" onclick="document.getElementById('logout-modal').showModal()"
            aria-label="Keluar dari akun" title="Keluar"
            class="min-h-11 flex items-center justify-center gap-sm px-md py-sm rounded-lg border border-outline-variant bg-surface-container text-on-surface-variant hover:bg-error-container hover:text-on-error-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
            <i data-lucide="log-out" aria-hidden="true" class="w-4 h-4"></i>
            <span class="hidden sm:inline font-body text-body-sm">Keluar</span>
          </button>

          <a href="{{ route('mitra.profil') }}" aria-label="Buka profil {{ auth()->user()->name }}"
            class="flex items-center gap-sm pl-xs pr-md py-xs rounded-lg border border-outline-variant bg-surface-container hover:bg-primary-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
            @if (auth()->user()->avatar_url)
              <img src="{{ auth()->user()->avatar_url }}" alt="Foto profil {{ auth()->user()->name }}"
                width="36" height="36" class="w-9 h-9 rounded-full object-cover border-2 border-primary shrink-0">
            @else
              <span class="w-9 h-9 rounded-full bg-primary text-on-primary flex items-center justify-center font-headline text-label-sm shrink-0"
                aria-hidden="true">{{ auth()->user()->avatar_initials }}</span>
            @endif
            <div class="hidden sm:flex flex-col min-w-0">
              <span class="font-title text-label-sm text-on-surface leading-tight truncate max-w-[160px]">
                {{ auth()->user()->Mitra?->nama_perusahaan ?: auth()->user()->name }}
              </span>
              <span class="font-body text-label-sm text-on-surface-variant leading-tight">{{ auth()->user()->role_label }}</span>
            </div>
          </a>
        </div>
      </header>
@elseif(Auth::user() && Auth::user()->role === 'pengelola')
    <header class="sticky top-0 z-30 bg-surface-container/95 backdrop-blur-xs border-b border-outline-variant px-lg sm:px-xl py-md flex items-center justify-between gap-md">
    {{-- Kiri: Tombol Menu Mobile + Breadcrumb & Judul Halaman --}}
    <div class="flex items-center gap-md min-w-0">
        <button type="button" onclick="toggleMobileSidebar()" aria-label="Buka menu navigasi"
            class="lg:hidden inline-flex items-center justify-center w-10 h-10 rounded-xl border border-outline-variant bg-surface text-on-surface hover:border-primary hover:text-primary transition-colors cursor-pointer shrink-0">
            <i data-lucide="menu" aria-hidden="true" class="w-5 h-5"></i>
        </button>

        <div class="flex flex-col min-w-0">
            <nav aria-label="Breadcrumb"
                class="flex items-center gap-xs font-title text-label-sm text-on-surface-variant">
                <span>Pengelola</span>
                <i data-lucide="chevron-right" aria-hidden="true" class="w-3.5 h-3.5 shrink-0"></i>
                <span class="text-primary truncate">@yield('page-title', 'Dashboard')</span>
            </nav>
            <h1 class="font-headline text-title-lg sm:text-headline-md text-on-surface truncate">
                @yield('page-title', 'Dashboard')
            </h1>
        </div>
    </div>

    {{-- Kanan: Tanggal Hari Ini, User Menu & Keluar --}}
    <div class="flex items-center gap-sm sm:gap-md shrink-0">
        <div class="hidden md:flex items-center gap-xs px-md py-sm rounded-xl border border-outline-variant bg-surface text-on-surface-variant">
            <i data-lucide="calendar" aria-hidden="true" class="w-4 h-4 text-primary shrink-0"></i>
            <span class="font-body text-body-sm tabular-nums">{{ now()->translatedFormat('l, d M Y') }}</span>
        </div>

        @include('components.user-menu')

        <button type="button"
            onclick="document.getElementById('logout-modal').showModal()"
            aria-label="Keluar dari akun" title="Keluar"
            class="inline-flex items-center justify-center gap-xs min-h-[40px] px-md rounded-xl border border-outline-variant bg-surface text-on-surface-variant hover:border-error/40 hover:bg-error-container hover:text-error font-title text-label-md transition-colors cursor-pointer">
            <i data-lucide="log-out" aria-hidden="true" class="w-4 h-4 shrink-0"></i>
            <span class="hidden sm:inline">Keluar</span>
        </button>
    </div>
</header>
@elseif (Auth::user() && Auth::user()->role === 'petugas')
 {{-- HEADER PETUGAS (Simpel & Bersih) --}}
            <header class="bg-surface-container border-b border-outline-variant px-lg sm:px-2xl py-md flex items-center justify-between gap-md">
                <div class="flex items-center gap-md min-w-0">
                    <button type="button"
                            onclick="toggleMobileSidebar()"
                            aria-label="Buka menu navigasi"
                            class="lg:hidden inline-flex items-center justify-center w-11 h-11 shrink-0 rounded-xl border border-outline-variant bg-surface text-on-surface hover:border-primary active:scale-95 transition-all">
                        <i data-lucide="menu" aria-hidden="true" class="w-5 h-5"></i>
                    </button>

                    <div class="flex flex-col min-w-0">
                        <nav aria-label="Breadcrumb"
                             class="flex items-center gap-xs font-title text-label-sm text-on-surface-variant">
                            <span>Petugas</span>
                            <i data-lucide="chevron-right" aria-hidden="true" class="w-3.5 h-3.5 shrink-0"></i>
                            <span class="text-primary truncate">@yield('page-title', 'Dashboard')</span>
                        </nav>
                        <h1 class="font-headline text-title-lg sm:text-headline-md text-on-surface truncate">
                            @yield('page-title', 'Dashboard')
                        </h1>
                    </div>
                </div>

                <div class="flex items-center gap-sm sm:gap-md shrink-0">
                    <div class="hidden md:flex items-center gap-sm min-h-[44px] px-md py-sm rounded-xl border border-outline-variant bg-surface text-on-surface-variant">
                        <i data-lucide="calendar" aria-hidden="true" class="w-4 h-4 text-primary"></i>
                        <span class="font-body text-body-sm tabular-nums">
                            {{ \Carbon\Carbon::now()->locale('id')->translatedFormat('l, d M Y') }}
                        </span>
                    </div>

                    <button type="button" onclick="document.getElementById('logout-modal').showModal()"
                            aria-label="Keluar dari akun"
                            title="Keluar"
                            class="inline-flex items-center justify-center gap-sm min-h-11 px-md py-sm rounded-xl border border-outline-variant bg-surface text-on-surface-variant hover:border-error hover:bg-error-container hover:text-on-error-container transition-colors">
                        <i data-lucide="log-out" aria-hidden="true" class="w-5 h-5"></i>
                        <span class="hidden sm:inline font-body text-body-sm">Keluar</span>
                    </button>

                    @include('components.user-menu')
                </div>
            </header>
@endif
