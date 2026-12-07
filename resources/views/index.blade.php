<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1">
  <title>DESA-SIRKULAR — Bank Sampah Karanganyar</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=DM+Sans:opsz,wght@9..40,400;9..40,500;9..40,600;9..40,700&family=Young+Serif&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script>
    tailwind.config = { theme: { extend: {
      colors: {
        forest:'#123A2A',  // hijau hutan gelap
        leaf:'#2F7D4E',    // hijau daun
        sprout:'#52B788',  // hijau tunas cerah
        mint:'#EEF5EF',
        mint2:'#D6E8DA',
        ink:'#16271E',
        muted:'#5F6F65',
        line:'#E3ECE5'
      },
      fontFamily: { sans:['"DM Sans"','system-ui','Arial','sans-serif'], serif:['"Young Serif"','Georgia','serif'] },
    } } };
  </script>
  <style>
    :focus-visible { outline: 2px solid #2F7D4E; outline-offset: 2px; }
    .sawah { background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='240' height='60'%3E%3Cpath d='M0 40 C60 18 120 18 180 34 S240 46 240 40' fill='none' stroke='%23ffffff' stroke-opacity='.07' stroke-width='1.5'/%3E%3Cpath d='M0 20 C50 4 110 2 170 14 S230 28 240 20' fill='none' stroke='%23ffffff' stroke-opacity='.05' stroke-width='1.5'/%3E%3C/svg%3E"); }
    .notch { position:absolute; right:0; bottom:0; background:#fff; border-top-left-radius:28px; }
    .notch::before, .notch::after { content:""; position:absolute; width:28px; height:28px; background: radial-gradient(circle at 0 0, transparent 27.5px, #fff 28px); }
    .notch::before { right:0; top:-28px; } .notch::after { left:-28px; bottom:0; }

    .up  { animation: up .9s cubic-bezier(.2,0,0,1) both; animation-delay: var(--d,0ms); }
    .zoom{ animation: zoom 1.8s cubic-bezier(.2,0,0,1) both; }
    @keyframes up   { from { opacity:0; transform: translateY(22px); } to { opacity:1; transform:none; } }
    @keyframes zoom { from { transform: scale(1.08); } to { transform:none; } }
    .js [data-reveal] { opacity:0; transform: translateY(18px); transition: opacity .8s cubic-bezier(.2,0,0,1), transform .8s cubic-bezier(.2,0,0,1); transition-delay: var(--d,0ms); }
    .js [data-reveal].in { opacity:1; transform:none; }
    html { scroll-padding-top: 72px; scrollbar-width: none; -ms-overflow-style: none; }
    html::-webkit-scrollbar, body::-webkit-scrollbar { display: none; width: 0; height: 0; }
    html.lenis, html.lenis body { height:auto; } .lenis.lenis-smooth { scroll-behavior:auto !important; }
    @media (prefers-reduced-motion: reduce) { .up,.zoom { animation:none; } .js [data-reveal] { opacity:1; transform:none; transition:none; } }
    input[type=range] { accent-color:#2F7D4E; }
  </style>
  <script>document.documentElement.classList.add('js');</script>
  @include('components.page-transition')
</head>
<body class="bg-white text-ink font-sans antialiased overflow-x-hidden">

<header class="sticky top-0 z-40 bg-white/95 border-b border-line md:border-0 md:static md:bg-white">
<div class="max-w-6xl mx-auto px-4 sm:px-6 h-16 flex items-center justify-between gap-3 up">
  <a href="#beranda" class="flex items-center gap-2">
    <img src="{{ asset('assets/logo_desa.jpeg') }}" alt="" class="w-8 h-8 rounded-full object-cover">
    <span class="font-bold text-forest text-sm sm:text-base">DESA-SIRKULAR</span>
  </a>
  <nav class="hidden md:flex gap-8 text-sm font-medium text-muted">
    <a href="#unit" class="hover:text-forest">Unit</a><a href="#cara" class="hover:text-forest">Cara setor</a><a href="#kalkulator" class="hover:text-forest">Cek harga</a><a href="#kontak" class="hover:text-forest">Kontak</a>
  </nav>
  <div class="flex items-center gap-2">
    <a href="{{ route('login') }}" class="px-4 sm:px-5 py-2.5 rounded-full bg-forest text-white text-sm font-semibold hover:bg-leaf transition-colors duration-300"><span class="sm:hidden">Masuk</span><span class="hidden sm:inline">Masuk / Daftar</span></a>
    <button id="menu-btn" type="button" aria-expanded="false" aria-controls="menu-hp" aria-label="Buka menu" class="md:hidden w-10 h-10 rounded-full border border-line grid place-items-center text-forest">
      <svg id="ic-open" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M4 7h16M4 12h16M4 17h16"/></svg>
      <svg id="ic-close" class="hidden" width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round"><path d="M6 6l12 12M18 6L6 18"/></svg>
    </button>
  </div>
</div>
<nav id="menu-hp" aria-label="Menu" class="md:hidden hidden border-t border-line bg-white">
  <div class="px-4 py-3 grid grid-cols-2 gap-2 text-sm font-medium">
    <a href="#unit" class="px-4 py-3 rounded-2xl bg-mint text-forest">Unit dusun</a>
    <a href="#cara" class="px-4 py-3 rounded-2xl bg-mint text-forest">Cara setor</a>
    <a href="#kalkulator" class="px-4 py-3 rounded-2xl bg-mint text-forest">Cek harga</a>
    <a href="#kontak" class="px-4 py-3 rounded-2xl bg-mint text-forest">Kontak</a>
  </div>
</nav>
</header>

<main class="max-w-6xl mx-auto px-3 sm:px-6 pt-3 md:pt-0">
  <!-- HERO -->
  <section id="beranda" class="relative rounded-[28px] overflow-hidden min-h-[min(560px,92svh)] sm:min-h-[580px] bg-forest">
    <img src="{{ asset('assets/hero.jpeg') }}" alt="Hamparan sawah dan permukiman pedesaan" class="zoom absolute inset-0 w-full h-full object-cover">
    <div class="absolute inset-0 bg-[#0C2A1D]/30 md:hidden"></div>
    <div class="absolute inset-0 bg-gradient-to-r from-[#0C2A1D]/80 via-[#0C2A1D]/40 to-transparent"></div>
    <div class="absolute inset-x-0 bottom-0 h-1/2 bg-gradient-to-t from-[#0C2A1D]/60 to-transparent"></div>

    <div class="relative px-5 sm:px-14 pt-10 sm:pt-24 pb-48 sm:pb-44 max-w-2xl text-white">
      <p class="up inline-flex items-center gap-2 text-sm text-mint2" style="--d:150ms">
        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#52B788" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round"><path d="M12 21V9M12 9c0-3 2-5 6-6 0 4-2 6-6 6zM12 13c0-3-2-5-6-6 0 4 2 6 6 6z"/></svg>
        Bank Sampah Kecamatan Karanganyar</p>
      <h1 class="up mt-4 font-serif text-[clamp(2rem,6vw,3.75rem)] leading-[1.1]" style="--d:250ms">Sampah terpilah, tabungan warga bertambah.</h1>
      <p class="up mt-5 text-white/80 max-w-md" style="--d:350ms">Dari dapur rumah ke unit dusun, ditimbang di tempat, langsung masuk saldo.</p>
      <div class="up mt-7 flex flex-wrap items-center gap-3" style="--d:450ms">
        <!-- Simpel, flat, tanpa bayangan bersinar -->
        <a href="{{ route('login') }}" class="px-6 py-3 rounded-full bg-leaf text-white text-sm font-bold hover:bg-sprout hover:text-forest transition-colors duration-200">Mulai menabung</a>
        <a href="#cara" class="px-5 py-3 rounded-full border border-white/50 text-sm font-semibold hover:bg-white/10 transition-colors duration-200">Lihat cara setor</a>
      </div>
    </div>

    <div class="notch up w-[250px] sm:w-[340px] pl-5 sm:pl-6 pt-5 pb-2 pr-2" style="--d:600ms">
      <p class="font-semibold text-forest">Sudah 3 tahun berjalan</p>
      <div class="mt-3 flex items-center gap-3">
        <div class="flex -space-x-3">
          <img src="{{ asset('assets/foto_setor_ke_unit_terdekat_landing_page.jpeg') }}" alt="" class="w-10 h-10 rounded-full object-cover ring-2 ring-white">
          <img src="{{ asset('assets/foto_jemput_dari_rumah_landing_page.jpeg') }}" alt="" class="w-10 h-10 rounded-full object-cover ring-2 ring-white">
          <img src="{{ asset('assets/foto_salurkan_ke_mitra_landing_page.jpeg') }}" alt="" class="w-10 h-10 rounded-full object-cover ring-2 ring-white">
        </div>
        <p class="text-xs text-muted leading-snug"><b class="text-forest">1.240 nasabah</b><br>dari 12 dusun</p>
      </div>
    </div>
  </section>

  <!-- ANGKA -->
  <dl class="grid grid-cols-2 md:grid-cols-4 gap-x-4 gap-y-6 px-2 sm:px-10 py-8 sm:py-10" data-reveal>
    <div><dt class="text-sm text-muted">Sampah terkumpul</dt><dd class="font-serif text-2xl sm:text-3xl text-forest tabular-nums">14.820 kg</dd></div>
    <div><dt class="text-sm text-muted">Bank sampah aktif</dt><dd class="font-serif text-2xl sm:text-3xl text-forest">{{ $bankSampah->count() }}</dd></div>
    <div><dt class="text-sm text-muted">Jam buka</dt><dd class="font-serif text-2xl sm:text-3xl text-forest">08–15</dd></div>
    <div><dt class="text-sm text-muted">Tidak dibakar lagi</dt><dd class="font-serif text-2xl sm:text-3xl text-forest">± 3.700 karung</dd></div>
  </dl>

  <!-- BANK SAMPAH: daftar dan peta lokasi -->
  <section id="unit" class="py-12 sm:py-16">
    @php
      $bankPertama = $bankSampah->first();
      $lokasiAwal = $bankPertama && is_numeric($bankPertama->latitude) && is_numeric($bankPertama->longitude)
        ? $bankPertama->latitude.','.$bankPertama->longitude
        : 'Kecamatan Karanganyar, Kabupaten Karanganyar, Jawa Tengah';
    @endphp
    <div data-reveal>
      <h2 class="font-serif text-[clamp(1.7rem,4vw,2.25rem)] leading-tight text-forest">Bank sampah di Karanganyar</h2>
      <p class="mt-2 text-muted max-w-[52ch]">Pilih bank sampah untuk melihat lokasinya di peta.</p>
    </div>
    <div class="mt-8 grid lg:grid-cols-12 gap-4 items-stretch">
      <div class="lg:col-span-7 lg:order-2 rounded-[24px] overflow-hidden border border-line bg-mint aspect-[4/3] sm:aspect-[16/10] lg:aspect-auto lg:min-h-[440px]" data-reveal>
        <iframe id="map" title="Peta lokasi bank sampah di Kecamatan Karanganyar" class="block w-full h-full" loading="lazy" referrerpolicy="no-referrer-when-downgrade"
          src="https://www.google.com/maps?q={{ urlencode($lokasiAwal) }}&output=embed"></iframe>
      </div>
      <div class="lg:col-span-5 lg:order-1 rounded-[24px] border border-line flex flex-col" data-reveal>
        <ul class="divide-y divide-line">
          @forelse ($bankSampah as $index => $bank)
          <li>
            <button type="button" class="unit w-full min-h-[44px] text-left px-5 py-4 flex items-start justify-between gap-4 transition-colors hover:bg-mint aria-pressed:bg-mint first:rounded-t-[24px]"
              data-q="{{ is_numeric($bank->latitude) && is_numeric($bank->longitude) ? $bank->latitude.','.$bank->longitude : $bank->alamat }}"
              aria-pressed="{{ $index === 0 ? 'true' : 'false' }}">
              <span class="min-w-0">
                <span class="block font-semibold text-lg">{{ $bank->nama_bank }}</span>
                <span class="block text-sm text-muted">{{ $bank->alamat }}</span>
                <span class="block text-sm text-muted">Pengelola: {{ $bank->pengelola?->name ?? 'Belum ditentukan' }}</span>
              </span>
              <span class="inline-flex shrink-0 items-center gap-1.5 text-sm font-semibold text-leaf"><span class="w-2 h-2 rounded-full bg-leaf"></span>Aktif</span>
            </button>
          </li>
          @empty
          <li class="px-5 py-4 text-sm text-muted">Belum ada bank sampah aktif di Karanganyar.</li>
          @endforelse
        </ul>
        <div class="mt-auto px-5 py-4 border-t border-line flex flex-wrap items-center justify-between gap-2 text-sm">
          <span class="text-muted">{{ $bankSampah->count() }} lokasi</span>
          <a id="map-link" target="_blank" rel="noopener" href="https://www.google.com/maps/search/?api=1&query={{ urlencode($lokasiAwal) }}"
             class="inline-flex items-center min-h-[44px] font-semibold text-leaf underline underline-offset-4">Buka di Google Maps</a>
        </div>
      </div>
    </div>
  </section>

  <!-- CARA SETOR: versi sederhana -->
  <section id="cara" class="py-12 sm:py-20">
    <div class="text-center max-w-2xl mx-auto" data-reveal>
      <h2 class="font-serif text-[clamp(1.8rem,4.2vw,2.5rem)] leading-tight text-forest">Menabung sampah itu sederhana</h2>
      <p class="mt-3 text-muted">Pilah, setor, lalu saldo bertambah.</p>
    </div>

    <div class="mt-10 md:mt-20 grid md:grid-cols-[1fr_minmax(280px,1fr)_1fr] gap-3 md:gap-0 items-center md:bg-mint md:rounded-[24px] md:my-10">
      <div class="rounded-[24px] bg-mint md:bg-transparent p-6 sm:p-8" data-reveal>
        <p class="font-serif text-3xl text-leaf">1</p>
        <h3 class="mt-3 text-lg font-semibold text-forest">Pilah di rumah</h3>
        <p class="mt-1 text-sm text-muted max-w-[28ch]">Pisahkan plastik, kertas, kardus, dan logam.</p>
      </div>

      <article class="md:-my-10 rounded-[24px] bg-forest text-white p-3" data-reveal style="--d:100ms">
        <img src="{{ asset('assets/foto_jemput_dari_rumah_landing_page.jpeg') }}" alt="Petugas menimbang sampah warga" loading="lazy"
             class="w-full aspect-[16/10] object-cover rounded-[18px]">
        <div class="p-4 sm:p-5">
          <p class="font-serif text-3xl text-sprout">2</p>
          <h3 class="mt-3 text-lg font-semibold">Setor atau dijemput</h3>
          <p class="mt-1 text-sm text-white/75">Bawa ke unit terdekat, atau petugas datang menimbang di rumah.</p>
        </div>
      </article>

      <div class="rounded-[24px] bg-mint md:bg-transparent p-6 sm:p-8" data-reveal style="--d:200ms">
        <p class="font-serif text-3xl text-leaf">3</p>
        <h3 class="mt-3 text-lg font-semibold text-forest">Saldo bertambah</h3>
        <p class="mt-1 text-sm text-muted max-w-[28ch]">Berat dicatat dan nilainya masuk ke tabungan Anda.</p>
      </div>
    </div>
  </section>

  <!-- KALKULATOR -->
  <section id="kalkulator" class="py-10 grid md:grid-cols-5 gap-4 items-stretch">
    <div class="md:col-span-3 rounded-[24px] border border-line p-6 sm:p-8" data-reveal>
      <h2 class="font-serif text-2xl sm:text-3xl text-forest">Kira-kira dapat berapa?</h2>
      <p class="mt-1 text-sm text-muted">Harga mengikuti harga mitra daur ulang bulan ini.</p>
      <div class="mt-6 grid grid-cols-2 sm:grid-cols-4 gap-2">
        @foreach ([['Plastik',3000,'botol, gelas'],['Kertas',2200,'HVS, koran'],['Kardus',2500,'kotak bekas'],['Logam',8500,'kaleng, besi']] as $k => $c)
        <button type="button" data-rate="{{ $c[1] }}" data-name="{{ strtolower($c[0]) }}" aria-pressed="{{ $k === 0 ? 'true' : 'false' }}"
          class="cat min-h-[44px] rounded-2xl border border-line p-3 text-left transition-colors hover:border-leaf aria-pressed:bg-forest aria-pressed:text-white aria-pressed:border-forest">
          <span class="block font-semibold">{{ $c[0] }}</span>
          <span class="block text-xs opacity-70">{{ $c[2] }}</span>
          <span class="block mt-2 text-sm font-semibold tabular-nums">Rp {{ number_format($c[1],0,',','.') }}<span class="font-normal opacity-70">/kg</span></span>
        </button>
        @endforeach
      </div>
      <div class="mt-7 flex justify-between text-sm"><label for="w" class="font-semibold">Perkiraan berat</label><span id="wo" class="font-bold text-leaf tabular-nums">5 kg</span></div>
      <input id="w" type="range" min="1" max="50" value="5" class="mt-3 w-full h-11 cursor-pointer">
      <div class="mt-1 flex justify-between text-xs text-muted tabular-nums"><span>1 kg</span><span>25 kg</span><span>50 kg</span></div>
    </div>
    <div class="sawah md:col-span-2 rounded-[24px] bg-forest text-white p-6 sm:p-8 flex flex-col justify-between gap-8" data-reveal aria-live="polite">
      <p class="text-sm text-mint2">Perkiraan masuk saldo</p>
      <div>
        <p id="tot" class="font-serif text-4xl sm:text-5xl tabular-nums break-words">Rp 15.000</p>
        <p id="frm" class="mt-2 text-sm text-white/70 tabular-nums">5 kg plastik × Rp 3.000/kg</p>
      </div>
      <p class="text-sm text-white/80 border-t border-white/15 pt-4">Cukup untuk <b id="eq" class="text-sprout">1 kg beras</b> di warung desa.</p>
    </div>
  </section>

  <!-- PENUTUP -->
  <section class="py-12 sm:py-16 grid md:grid-cols-12 gap-6 items-stretch">
    <div class="md:col-span-5 relative" data-reveal>
      <img src="{{ asset('assets/foto_setor_ke_unit_terdekat_landing_page.jpeg') }}" alt="Warga menyetor sampah di unit dusun" loading="lazy" class="w-full aspect-[4/3] md:aspect-auto md:h-full object-cover rounded-[24px]">
      <div class="absolute left-4 bottom-4 bg-white rounded-2xl px-4 py-3 flex items-center gap-3">
        <b class="font-serif text-2xl text-leaf">Rp 8.500</b><span class="text-xs text-muted leading-tight">per kg<br>untuk logam</span>
      </div>
    </div>
    <div class="md:col-span-7 flex flex-col justify-between gap-8" data-reveal style="--d:100ms">
      <div class="grid sm:grid-cols-2 gap-6 items-start">
        <h2 class="font-serif text-[clamp(1.9rem,4.5vw,3rem)] leading-[1.08] text-forest">Desa bersih, sawah lestari, dapur tetap ngebul.</h2>
        <p class="text-muted">Setiap kilogram yang dipilah berarti satu tumpukan sampah lebih sedikit yang dibakar di pinggir sawah. Daftar gratis di balai desa atau lewat web.</p>
      </div>
      <a href="{{ route('login') }}" class="group sawah rounded-[24px] bg-forest hover:bg-leaf transition-colors duration-300 py-6 text-center font-semibold text-white flex items-center justify-center gap-3">
        <span>Buka tabungan sekarang</span>
        <svg class="transition-transform duration-300 group-hover:translate-x-1" width="18" height="10" viewBox="0 0 18 10" fill="none" stroke="currentColor" stroke-width="1.8"><path d="M0 5h16M12 1l4 4-4 4"/></svg>
      </a>
    </div>
  </section>
</main>

<footer id="kontak" class="sawah bg-forest text-white/70 mt-6">
  <div class="max-w-6xl mx-auto px-6 py-12 grid sm:grid-cols-3 gap-6 text-sm">
    <div><p class="font-serif text-xl text-white">DESA-SIRKULAR</p><p class="mt-2">Bank sampah warga Kecamatan Karanganyar.</p></div>
    <div><p class="text-white font-semibold">Wilayah</p><p class="mt-2">Kecamatan Karanganyar<br>Kabupaten Karanganyar, Jawa Tengah</p></div>
    <div><p class="text-white font-semibold">Lokasi bank sampah</p><p class="mt-2"><a href="#unit" class="hover:text-white">Lihat peta dan daftar lokasi</a></p></div>
  </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/lenis@1.1.13/dist/lenis.min.js"></script>
<script>
  var reduce = matchMedia('(prefers-reduced-motion: reduce)').matches, lenis = null;
  if (!reduce && window.Lenis) { lenis = new Lenis({ lerp: 0.1 }); (function r(t){ lenis.raf(t); requestAnimationFrame(r); })(0); }
  document.querySelectorAll('a[href^="#"]').forEach(function (a) {
    a.addEventListener('click', function (e) {
      var el = document.querySelector(a.getAttribute('href')); if (!el) return;
      e.preventDefault(); lenis ? lenis.scrollTo(el, { offset: innerWidth < 768 ? -72 : -16 }) : el.scrollIntoView();
    });
  });
  var btn = document.getElementById('menu-btn'), menu = document.getElementById('menu-hp');
  function setMenu(open) {
    menu.classList.toggle('hidden', !open); btn.setAttribute('aria-expanded', open);
    document.getElementById('ic-open').classList.toggle('hidden', open);
    document.getElementById('ic-close').classList.toggle('hidden', !open);
  }
  btn.onclick = function () { setMenu(menu.classList.contains('hidden')); };
  menu.querySelectorAll('a').forEach(function (a) { a.addEventListener('click', function () { setMenu(false); }); });
  var io = new IntersectionObserver(function (es) { es.forEach(function (e) { if (e.isIntersecting) { e.target.classList.add('in'); io.unobserve(e.target); } }); }, { rootMargin: '0px 0px -8% 0px' });
  document.querySelectorAll('[data-reveal]').forEach(function (el) { io.observe(el); });

  var map = document.getElementById('map'), mapLink = document.getElementById('map-link');
  document.querySelectorAll('.unit').forEach(function (b) { b.onclick = function () {
    document.querySelectorAll('.unit').forEach(function (x) { x.setAttribute('aria-pressed', 'false'); });
    b.setAttribute('aria-pressed', 'true');
    var q = encodeURIComponent(b.dataset.q);
    map.src = 'https://www.google.com/maps?q=' + q + '&output=embed';
    mapLink.href = 'https://www.google.com/maps/search/?api=1&query=' + q;
  }; });

  // Kalkulator (harga beras ± Rp 14.000/kg, hanya pembanding kasar)
  var rate = 3000, name = 'plastik', w = document.getElementById('w'), f = new Intl.NumberFormat('id-ID');
  function upd() {
    var kg = +w.value, total = kg * rate, beras = new Intl.NumberFormat('id-ID',{maximumFractionDigits:1}).format(total / 14000);
    wo.textContent = kg + ' kg';
    tot.textContent = 'Rp ' + f.format(total);
    frm.textContent = kg + ' kg ' + name + ' × Rp ' + f.format(rate) + '/kg';
    eq.textContent = '± ' + beras + ' kg beras';
  }
  document.querySelectorAll('.cat').forEach(function (b) { b.onclick = function () {
    document.querySelectorAll('.cat').forEach(function (x) { x.setAttribute('aria-pressed', 'false'); });
    b.setAttribute('aria-pressed', 'true'); rate = +b.dataset.rate; name = b.dataset.name; upd(); }; });
  w.oninput = upd; upd();
</script>
</body>
</html>