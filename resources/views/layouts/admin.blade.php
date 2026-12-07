<!DOCTYPE html>
<html lang="id" class="scroll-smooth admin-shell">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Dashboard Admin — DESA-SIRKULAR')</title>

  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
  <link href="https://api.fontshare.com/v2/css?f[]=paradiso@400,500,600,700&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script>
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            'primary': '#194B3A',
            'on-primary': '#FFFFFF',
            'primary-deep': '#163E31',
            'primary-hover': '#245B47',
            'primary-container': '#E5F5EB',
            'on-primary-container': '#002116',
            'accent': '#F4C735',
            'on-accent': '#241A00',
            'accent-container': '#FFEFCD',
            'on-accent-container': '#241A00',
            'surface': '#F4F7F5',
            'on-surface': '#1B2E27',
            'surface-container': '#FFFFFF',
            'surface-container-low': '#F4FFF7',
            'on-surface-variant': '#53625A',
            'outline': '#BACAC1',
            'outline-variant': '#DCE6E0',
            'success': '#16845B',
            'success-container': '#E5F5EB',
            'on-success-container': '#002116',
            'warning': '#E5A928',
            'warning-container': '#FFEFCD',
            'on-warning-container': '#3D2F00',
            'error': '#DC5252',
            'on-error': '#FFFFFF',
            'error-container': '#FFEDEA',
            'on-error-container': '#410002',
          },
          spacing: {
            'xs': '0.25rem',
            'sm': '0.5rem',
            'md': '0.75rem',
            'lg': '1.25rem',
            'xl': '1.75rem',
            '2xl': '2.5rem',
          },
          fontFamily: {
            display: ['"Paradiso"', '"Poppins"', 'sans-serif'],
            headline: ['"Paradiso"', '"Poppins"', 'sans-serif'],
            sans: ['"Poppins"', 'sans-serif'],
            body: ['"Poppins"', 'sans-serif'],
            label: ['"Poppins"', 'sans-serif'],
          },
          boxShadow: {
            'soft': '0 4px 20px -4px rgba(25, 75, 58, 0.05), 0 1px 2px -1px rgba(25, 75, 58, 0.03)',
            'tooltip': '0 10px 24px -4px rgba(22, 62, 49, 0.30)',
          }
        }
      }
    };
  </script>

  <style>
    .admin-shell,
    .admin-shell body,
    .admin-shell * {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }

    .admin-shell::-webkit-scrollbar,
    .admin-shell body::-webkit-scrollbar,
    .admin-shell *::-webkit-scrollbar {
      display: none;
      width: 0;
      height: 0;
    }

    /* Sembunyikan scrollbar horizontal di semua kontainer tabel */
    .no-scrollbar,
    .overflow-x-auto {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }

    .no-scrollbar::-webkit-scrollbar,
    .overflow-x-auto::-webkit-scrollbar {
      display: none;
    }

    /* Pastikan tabel tidak meluber keluar kartu pada layar desktop */
    @media (min-width: 1024px) {
      main table {
        width: 100%;
      }
    }

    /* Simpel Glass-Rim & Gradient Border Effect untuk Kartu */
    .card-edge {
      background: linear-gradient(#FFFFFF, #FFFFFF) padding-box,
                  linear-gradient(145deg, rgba(25, 75, 58, 0.22), rgba(218, 229, 222, 0.65) 55%, rgba(25, 75, 58, 0.14)) border-box;
      border: 1px solid transparent;
      box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.95),
                  0 6px 22px -6px rgba(25, 75, 58, 0.07);
      transition: transform 0.22s ease, box-shadow 0.22s ease, background 0.22s ease;
    }

    @media (hover: hover) {
      .card-edge:hover {
        transform: translateY(-2px);
        background: linear-gradient(#FFFFFF, #FFFFFF) padding-box,
                    linear-gradient(145deg, rgba(25, 75, 58, 0.42), rgba(22, 132, 91, 0.22) 60%, rgba(244, 199, 53, 0.35)) border-box;
        box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 1),
                    0 12px 26px -8px rgba(25, 75, 58, 0.12);
      }
    }

    /* Simpel Edge Effect untuk Kartu Utama Hijau */
    .card-edge-primary {
      background: linear-gradient(155deg, #1D5643 0%, #194B3A 55%, #143B2E 100%) padding-box,
                  linear-gradient(145deg, rgba(255, 255, 255, 0.28), rgba(244, 199, 53, 0.35) 55%, rgba(22, 62, 49, 0.9)) border-box;
      border: 1px solid transparent;
      box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.18),
                  0 10px 26px -6px rgba(25, 75, 58, 0.24);
      transition: transform 0.22s ease, box-shadow 0.22s ease;
    }

    @media (hover: hover) {
      .card-edge-primary:hover {
        transform: translateY(-2px);
        box-shadow: inset 0 1px 0 0 rgba(255, 255, 255, 0.26),
                    0 14px 30px -6px rgba(25, 75, 58, 0.30);
      }
    }

    .reveal-up {
      opacity: 0;
      transform: translateY(14px);
      transition: opacity 0.55s ease-out, transform 0.55s ease-out;
      will-change: opacity, transform;
    }
    .reveal-up.is-visible {
      opacity: 1;
      transform: translateY(0);
    }

    .pill-bar {
      transform: scaleY(0);
      transform-origin: bottom;
      transition: transform 0.65s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .is-visible .pill-bar {
      transform: scaleY(1);
    }

    .radial-arc {
      stroke-dasharray: 440;
      stroke-dashoffset: 440;
      transition: stroke-dashoffset 0.95s cubic-bezier(0.22, 1, 0.36, 1) 0.1s;
    }
    .is-visible .radial-arc-1 { stroke-dashoffset: 135; }
    .is-visible .radial-arc-2 { stroke-dashoffset: 195; }
    .is-visible .radial-arc-3 { stroke-dashoffset: 255; }

    @media (prefers-reduced-motion: reduce) {
      .reveal-up, .pill-bar, .card-edge, .card-edge-primary {
        opacity: 1 !important;
        transform: none !important;
        transition: none !important;
      }
      .radial-arc-1 { stroke-dashoffset: 135 !important; transition: none !important; }
      .radial-arc-2 { stroke-dashoffset: 195 !important; transition: none !important; }
      .radial-arc-3 { stroke-dashoffset: 255 !important; transition: none !important; }
    }
  </style>
  @stack('styles')
  @include('components.page-transition')
</head>
<body class="bg-surface text-on-surface font-sans antialiased selection:bg-primary-container selection:text-on-primary-container">
  <div class="min-h-screen flex">
    <!-- Mobile Backdrop -->
    <div id="sidebar-backdrop" class="fixed inset-0 bg-primary-deep/40 backdrop-blur-xs z-30 hidden lg:hidden transition-opacity"></div>

    <!-- Sidebar -->
    @include('components.sidebar')

    <!-- Main Content Area -->
    <div class="flex-1 flex flex-col min-w-0">
      <!-- Top Bar -->
      @include('components.navbar')

      <!-- Flash Alert (Jika ada notifikasi session) -->
      @include('components.pesan')

      <!-- Main Content -->
      <main class="flex-1 px-4 sm:px-8 py-6 max-w-[1440px] w-full mx-auto flex flex-col gap-6">
        @yield('content')
      </main>
    </div>
  </div>

  <!-- Modal Keluar -->
  @include('components.logout-modal')

  @stack('modals')

  <script>
    lucide.createIcons();

    const sidebar = document.getElementById('sidebar');
    const backdrop = document.getElementById('sidebar-backdrop');
    const btnOpen = document.getElementById('btn-open-sidebar');
    const btnClose = document.getElementById('btn-close-sidebar');

    function openMobileSidebar() {
      sidebar.classList.remove('-translate-x-full');
      backdrop.classList.remove('hidden');
      document.body.classList.add('overflow-hidden', 'lg:overflow-auto');
    }

    function closeMobileSidebar() {
      sidebar.classList.add('-translate-x-full');
      backdrop.classList.add('hidden');
      document.body.classList.remove('overflow-hidden', 'lg:overflow-auto');
    }

    if (btnOpen) btnOpen.addEventListener('click', openMobileSidebar);
    if (btnClose) btnClose.addEventListener('click', closeMobileSidebar);
    if (backdrop) backdrop.addEventListener('click', closeMobileSidebar);

    document.addEventListener('keydown', (e) => {
      if (e.key === 'Escape' && !sidebar.classList.contains('-translate-x-full')) {
        closeMobileSidebar();
      }
    });

    const prefersReducedMotion = window.matchMedia('(prefers-reduced-motion: reduce)').matches;
    const revealElements = document.querySelectorAll('.reveal-up');

    if (prefersReducedMotion || !('IntersectionObserver' in window)) {
      revealElements.forEach((el) => el.classList.add('is-visible'));
    } else {
      const observer = new IntersectionObserver((entries, obs) => {
        entries.forEach((entry) => {
          if (entry.isIntersecting) {
            entry.target.classList.add('is-visible');
            obs.unobserve(entry.target);
          }
        });
      }, {
        threshold: 0.1,
        rootMargin: '0px 0px -20px 0px'
      });

      revealElements.forEach((el) => observer.observe(el));
    }
  </script>

  @stack('scripts')
  @stack('js')
</body>
</html>
