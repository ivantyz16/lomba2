@props([
    'code' => '500',
    'title' => 'Terjadi kesalahan',
    'message' => 'Permintaan Anda belum dapat diproses.',
    'alt' => null,
    'frame' => '#2F7D4E',
    'dial' => '#2F7D4E',
    'bands' => ['#52B788', '#D9B65A', '#E07A5F', '#1B3B2B', '#52B788'],
    'icon' => null,
    'status' => null,
])

<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <meta name="robots" content="noindex, nofollow">
  <meta name="theme-color" content="#EFECE6">
  <title>{{ $title }} · {{ $code }} | DESA-SIRKULAR</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&family=Young+Serif&display=swap" rel="stylesheet">
  @php
      $errorStylesheetBuilt = is_file(public_path('hot'));

      if (! $errorStylesheetBuilt && is_file(public_path('build/manifest.json'))) {
          $manifest = json_decode((string) file_get_contents(public_path('build/manifest.json')), true);
          $errorStylesheetBuilt = is_array($manifest) && isset($manifest['resources/css/errors.css']);
      }
  @endphp
  @if ($errorStylesheetBuilt)
    @vite('resources/css/errors.css')
  @else
    <script src="https://cdn.tailwindcss.com/3.4.17"></script>
    <script>
      tailwind.config = {
        theme: {
          extend: {
            colors: {
              canvas: '#EFECE6',
              forest: '#123A2A',
              leaf: '#2F7D4E',
              sprout: '#52B788',
              padi: '#D9B65A',
              mint: '#EEF5EF',
              ink: '#16271E',
              muted: '#6B726E',
              line: '#E6EAE7'
            },
            fontFamily: {
              sans: ['"DM Sans"', 'system-ui', 'Arial', 'sans-serif'],
              serif: ['"Young Serif"', 'Georgia', 'serif']
            }
          }
        }
      };
    </script>
  @endif
  <style>
    /* Dasar tampilan agar halaman tetap terbaca bila aset eksternal gagal dimuat. */
    html { background-color: #EFECE6; }
    body { margin: 0; color: #16271E; font-family: "DM Sans", system-ui, Arial, sans-serif; }

    :focus-visible { outline: 2px solid #2F7D4E; outline-offset: 2px; }

    a[href],
    button:not(:disabled),
    [role="button"]:not([aria-disabled="true"]) { cursor: pointer; }
    button:disabled { cursor: not-allowed; }

    .card-enter { animation: cardEnter 0.75s cubic-bezier(0.22, 1, 0.36, 1) both; }
    .item-enter {
      animation: itemEnter 0.7s cubic-bezier(0.22, 1, 0.36, 1) both;
      animation-delay: var(--d, 0ms);
    }
    @keyframes cardEnter {
      from { opacity: 0; transform: translateY(16px) scale(0.99); }
      to { opacity: 1; transform: translateY(0) scale(1); }
    }
    @keyframes itemEnter {
      from { opacity: 0; transform: translateY(12px); }
      to { opacity: 1; transform: translateY(0); }
    }

    .btn-pill {
      transition: transform 0.25s cubic-bezier(0.22, 1, 0.36, 1),
                  background-color 0.2s ease,
                  border-color 0.2s ease;
    }
    .btn-pill:hover { transform: translateY(-2px); }
    .btn-pill:active { transform: translateY(0) scale(0.97); }

    @media (prefers-reduced-motion: reduce) {
      .card-enter, .item-enter { animation: none; }
      .btn-pill { transition: none; }
    }
  </style>
</head>
<body class="bg-canvas text-ink font-sans antialiased min-h-dvh flex items-center justify-center p-4 sm:p-8">

  <main class="card-enter w-full max-w-[1040px] bg-white rounded-[28px] shadow-[0_24px_60px_-24px_rgba(22,39,30,0.08)] px-6 py-6 sm:px-10 sm:py-9 flex flex-col justify-between min-h-[min(640px,88dvh)]">

    <header class="flex items-center justify-between gap-4">
      <a href="{{ url('/') }}" class="inline-flex items-center gap-2.5 min-h-[44px] group" aria-label="Beranda DESA-SIRKULAR">
        <img src="{{ asset('assets/logo_desa.jpeg') }}" alt="" width="32" height="32" class="w-8 h-8 rounded-lg object-cover ring-1 ring-line transition-transform duration-200 group-hover:scale-105">
        <span class="font-bold text-sm tracking-tight text-forest">DESA-SIRKULAR</span>
      </a>

      @if (filled($status))
        <span class="inline-flex items-center gap-1.5 rounded-full bg-mint px-3 py-1 text-[11px] font-semibold text-forest">
          <span class="w-1.5 h-1.5 rounded-full bg-leaf" aria-hidden="true"></span>
          {{ $status }}
        </span>
      @endif
    </header>

    <div class="my-auto py-10 sm:py-12 grid md:grid-cols-12 gap-8 md:gap-10 items-center max-w-[820px] mx-auto w-full">

      <div class="md:col-span-6 flex justify-center item-enter" style="--d:100ms">
        <x-error-illustration
          :code="$code"
          :frame="$frame"
          :dial="$dial"
          :bands="$bands"
          :icon="$icon"
          :alt="$alt"
          class="w-full max-w-[300px] sm:max-w-[330px] h-auto"
        />
      </div>

      <div class="md:col-span-6 text-center md:text-left item-enter" style="--d:180ms">
        <h1 class="font-serif text-[2.35rem] sm:text-[2.85rem] leading-[1.08] tracking-tight text-ink">
          {{ $title }}
        </h1>
        <p class="mt-3 text-[15px] sm:text-base text-muted leading-relaxed max-w-[33ch] mx-auto md:mx-0">
          {{ $message }}
        </p>

        <div class="mt-6 flex flex-wrap items-center justify-center md:justify-start gap-2.5">
          {{ $slot }}
        </div>
      </div>

    </div>

    <footer class="flex items-center justify-between gap-4 text-xs text-muted pt-2">
      <span>Kode kesalahan {{ $code }}</span>
      <span>Bank Sampah Karanganyar</span>
    </footer>

  </main>

</body>
</html>
