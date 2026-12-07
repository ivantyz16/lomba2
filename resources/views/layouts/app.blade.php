<!DOCTYPE html>
<html lang="id" class="scroll-smooth no-scrollbar">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <meta name="csrf-token" content="{{ csrf_token() }}">
  <title>@yield('title', 'Beranda Masyarakat') — DesaSirkular</title>

  <script src="https://cdn.tailwindcss.com?plugins=forms,container-queries"></script>
  <script id="tailwind-config">
    tailwind.config = {
      darkMode: 'class',
      theme: {
        extend: {
          colors: {
            'primary': '#194B3A',
            'on-primary': '#FFFFFF',
            'primary-deep': '#163E31',
            'on-primary-deep': '#FFFFFF',
            'primary-hover': '#245B47',
            'on-primary-hover': '#FFFFFF',
            'primary-container': '#E5F5EB',
            'on-primary-container': '#002116',
            'accent': '#F4C735',
            'on-accent': '#241A00',
            'accent-container': '#FFEFCD',
            'on-accent-container': '#241A00',
            'surface': '#F7F9F8',
            'on-surface': '#263B33',
            'surface-container': '#FFFFFF',
            'on-surface-container': '#263B33',
            'surface-container-low': '#F4FFF7',
            'on-surface-container-low': '#263B33',
            'on-surface-variant': '#53625A',
            'outline': '#BACAC1',
            'outline-variant': '#E5EBE7',
            'success': '#16845B',
            'on-success': '#FFFFFF',
            'success-container': '#E5F5EB',
            'on-success-container': '#002116',
            'warning': '#E5A928',
            'on-warning': '#241A00',
            'warning-container': '#FFEFCD',
            'on-warning-container': '#3D2F00',
            'error': '#DC5252',
            'on-error': '#181818',
            'error-container': '#FFEDEA',
            'on-error-container': '#410002',
          },
          borderRadius: {
            'sm': '4px',
            'DEFAULT': '8px',
            'md': '12px',
            'lg': '16px',
            'full': '9999px',
          },
          spacing: {
            'xs': '4px',
            'sm': '8px',
            'md': '12px',
            'lg': '16px',
            'xl': '24px',
            '2xl': '32px',
            'section': '24px',
            'page-margin': '24px',
          },
          fontFamily: {
            'display': ['"Paradiso"', '"Poppins"', 'sans-serif'],
            'headline': ['"Paradiso"', '"Poppins"', 'sans-serif'],
            'title': ['"Poppins"', 'sans-serif'],
            'body': ['"Poppins"', 'sans-serif'],
            'label': ['"Poppins"', 'sans-serif'],
            'mono': ['"Spline Sans Mono"', 'monospace'],
          },
          boxShadow: {
            'marketplace': '0 4px 18px -8px rgba(25, 75, 58, 0.18)',
          },
          fontSize: {
            'display-md': ['32px', { lineHeight: '40px', letterSpacing: '-0.5px', fontWeight: '700' }],
            'headline-lg': ['24px', { lineHeight: '32px', letterSpacing: '-0.25px', fontWeight: '700' }],
            'headline-md': ['20px', { lineHeight: '28px', letterSpacing: '-0.15px', fontWeight: '700' }],
            'title-lg': ['18px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
            'title-md': ['16px', { lineHeight: '24px', letterSpacing: '0px', fontWeight: '600' }],
            'title-sm': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '600' }],
            'body-md': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '400' }],
            'body-sm': ['13px', { lineHeight: '18px', letterSpacing: '0px', fontWeight: '400' }],
            'label-lg': ['14px', { lineHeight: '20px', letterSpacing: '0px', fontWeight: '500' }],
            'label-md': ['12px', { lineHeight: '16px', letterSpacing: '0.25px', fontWeight: '600' }],
            'label-sm': ['11px', { lineHeight: '14px', letterSpacing: '0.5px', fontWeight: '600' }],
            'mono-sm': ['12px', { lineHeight: '16px', letterSpacing: '0px', fontWeight: '500' }],
          },
        },
      },
    };
</script>

  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&family=Spline+Sans+Mono:wght@500;600&display=swap" rel="stylesheet">
  <link href="https://api.fontshare.com/v2/css?f[]=paradiso@400,500,600,700&display=swap" rel="stylesheet">
  <script src="https://unpkg.com/lucide@latest"></script>

  <style>
    a[href],
    button:not(:disabled),
    select:not(:disabled),
    input[type="button"]:not(:disabled),
    input[type="submit"]:not(:disabled),
    input[type="reset"]:not(:disabled) {
      cursor: pointer;
    }

    button:disabled,
    select:disabled,
    input:disabled {
      cursor: not-allowed;
    }

    .no-scrollbar::-webkit-scrollbar,
    html::-webkit-scrollbar,
    body::-webkit-scrollbar {
      display: none;
    }

    .no-scrollbar,
    html,
    body {
      -ms-overflow-style: none;
      scrollbar-width: none;
    }

    @media (prefers-reduced-motion: reduce) {
      *,
      *::before,
      *::after {
        scroll-behavior: auto !important;
        transition-duration: 0.01ms !important;
        animation-duration: 0.01ms !important;
      }
    }
  </style>

  @stack('styles')
  @include('components.page-transition')
</head>
<body class="bg-surface text-on-surface font-body antialiased no-scrollbar">
  <div class="min-h-screen flex bg-surface">

    <!-- Mobile Backdrop -->
    <div id="sidebar-backdrop" class="fixed inset-0 bg-primary-deep/40 z-30 hidden lg:hidden" onclick="toggleMobileSidebar()"></div>

    <!-- SIDEBAR -->
    @include('components.sidebar')

    <!-- MAIN WORKSPACE -->
    <div class="flex-1 flex flex-col min-w-0">

      <!-- HEADER -->
      @include('components.navbar')

      <!-- MAIN CONTENT SLOT -->
      <main class="flex-1 max-w-7xl w-full mx-auto px-md sm:px-2xl py-xl flex flex-col gap-xl">
        @include('components.pesan')
        @yield('content')
      </main>

    </div>
  </div>

  @include('components.logout-modal')
  @include('components.cart-drawer')
  @stack('scripts')
</body>
</html>
