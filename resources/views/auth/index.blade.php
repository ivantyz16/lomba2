<!DOCTYPE html>
<html lang="id">
<head>
  <meta charset="utf-8">
  <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
  <title>Masuk & Daftar — DESA-SIRKULAR</title>
  <link rel="preconnect" href="https://fonts.googleapis.com">
  <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
  <link href="https://fonts.googleapis.com/css2?family=Fraunces:opsz,wght@9..144,700;9..144,800&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.tailwindcss.com/3.4.17"></script>
  <script>
    tailwind.config = {
      theme: {
        extend: {
          colors: {
            cream: '#FAF6F2',
            leaf: '#236B43',
            leafHover: '#195232',
            forest: '#142B1E',
            mint: '#E8F3EC',
            muted: '#66706A',
            placeholder: '#9CA39F',
            line: '#E4EAE6',
            danger: '#B42318'
          },
          fontFamily: {
            sans: ['"Plus Jakarta Sans"', 'system-ui', 'sans-serif'],
            serif: ['"Fraunces"', 'Georgia', 'serif']
          }
        }
      }
    };
  </script>
  <style type="text/tailwindcss">
    .lbl {
      @apply block text-[13px] font-semibold text-forest mb-2;
    }
    .field {
      @apply w-full min-h-[48px] rounded-xl bg-white border border-transparent px-4 text-[14.5px] text-forest placeholder:text-placeholder shadow-[0_1px_2px_rgba(20,43,30,0.04)] transition-all duration-200 ease-out hover:border-line focus:outline-none focus:border-leaf focus:ring-4 focus:ring-leaf/15;
    }
    .field-icon {
      @apply pl-11;
    }
    select.field {
      @apply appearance-none pr-10 bg-no-repeat bg-[right_1rem_center];
      background-image: url("data:image/svg+xml,%3Csvg xmlns='http://www.w3.org/2000/svg' width='12' height='8' fill='none' stroke='%2366706A' stroke-width='1.6'%3E%3Cpath d='M1 1.5l5 5 5-5'/%3E%3C/svg%3E");
    }
    .input-ico {
      @apply absolute left-3.5 top-1/2 -translate-y-1/2 w-[18px] h-[18px] text-muted pointer-events-none transition-colors duration-200;
    }
    .err {
      @apply mt-1.5 text-xs font-medium text-danger;
    }
    .eye {
      @apply absolute right-1 top-1/2 -translate-y-1/2 w-10 h-10 grid place-items-center text-muted hover:text-forest transition-transform duration-200 active:scale-90;
    }
  </style>
  <style>
    html, body { scrollbar-width: none; -ms-overflow-style: none; }
    html::-webkit-scrollbar, body::-webkit-scrollbar, .card::-webkit-scrollbar { display: none; }
    .card { scrollbar-width: none; scroll-behavior: smooth; }

    /* Menjaga latar tetap putih bersih saat autofill browser */
    .field:-webkit-autofill,
    .field:-webkit-autofill:hover,
    .field:-webkit-autofill:focus {
      -webkit-text-fill-color: #142B1E;
      caret-color: #142B1E;
      -webkit-box-shadow: 0 0 0 1000px #FFFFFF inset;
      transition: background-color 9999s;
    }

    :focus-visible { outline: 2px solid #236B43; outline-offset: 2px; }

    /* Smooth Entrance Animations */
    .up {
      animation: up 0.8s cubic-bezier(0.22, 1, 0.36, 1) both;
      animation-delay: var(--d, 0ms);
    }
    .zoom {
      animation: zoom 2s cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    @keyframes up {
      from { opacity: 0; transform: translateY(18px); }
      to { opacity: 1; transform: translateY(0); }
    }
    @keyframes zoom {
      from { transform: scale(1.06); }
      to { transform: scale(1); }
    }

    /* Smooth Panel Switch */
    .panel-anim {
      animation: panelFade 0.42s cubic-bezier(0.22, 1, 0.36, 1) both;
    }
    @keyframes panelFade {
      from { opacity: 0; transform: translateY(10px); }
      to { opacity: 1; transform: translateY(0); }
    }

    /* Smooth Tactile Primary Button + Shimmer Sweep */
    .btn-primary {
      position: relative;
      overflow: hidden;
      background: linear-gradient(135deg, #277549 0%, #1C5836 100%);
      box-shadow: 0 8px 20px -6px rgba(28, 88, 54, 0.48), inset 0 1px 0 rgba(255, 255, 255, 0.18);
      transition: transform 0.35s cubic-bezier(0.22, 1, 0.36, 1),
                  box-shadow 0.35s cubic-bezier(0.22, 1, 0.36, 1),
                  filter 0.25s ease;
    }
    .btn-primary::after {
      content: "";
      position: absolute;
      inset: 0;
      background: linear-gradient(110deg, transparent 25%, rgba(255, 255, 255, 0.22) 50%, transparent 75%);
      transform: translateX(-120%);
      transition: transform 0.75s cubic-bezier(0.22, 1, 0.36, 1);
      pointer-events: none;
    }
    .btn-primary:hover {
      transform: translateY(-2px);
      box-shadow: 0 14px 26px -6px rgba(28, 88, 54, 0.55), inset 0 1px 0 rgba(255, 255, 255, 0.25);
      filter: brightness(1.04);
    }
    .btn-primary:hover::after {
      transform: translateX(120%);
    }
    .btn-primary:active {
      transform: translateY(0) scale(0.985);
      box-shadow: 0 4px 12px -3px rgba(28, 88, 54, 0.45);
      transition-duration: 0.12s;
    }

    /* Smooth Secondary Button */
    .btn-secondary {
      transition: transform 0.32s cubic-bezier(0.22, 1, 0.36, 1),
                  background-color 0.25s ease,
                  border-color 0.25s ease,
                  box-shadow 0.32s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .btn-secondary:hover {
      transform: translateY(-1.5px);
      border-color: #C7D6CD;
      box-shadow: 0 6px 16px -6px rgba(20, 43, 30, 0.1);
    }
    .btn-secondary:active {
      transform: translateY(0) scale(0.985);
      transition-duration: 0.12s;
    }

    /* Smooth Role Card */
    .role-btn {
      transition: transform 0.3s cubic-bezier(0.22, 1, 0.36, 1),
                  background-color 0.25s ease,
                  border-color 0.25s ease,
                  box-shadow 0.3s cubic-bezier(0.22, 1, 0.36, 1);
    }
    .role-btn:hover {
      transform: translateY(-1px);
    }
    .role-btn:active {
      transform: scale(0.985);
    }

    @media (prefers-reduced-motion: reduce) {
      .up, .zoom, .panel-anim { animation: none; }
      .btn-primary, .btn-secondary, .role-btn { transition: none; }
    }
  </style>
</head>
<body class="bg-[#182B20] text-forest font-sans antialiased min-h-dvh">

@php
  $activeRole = old('role') === 'mitra' ? 'mitra' : 'masyarakat';
  $showRegister = old('role') !== null || $errors->hasAny(['name','username','email','phone','dusun_id','nama_perusahaan','jenis_usaha','alamat_perusahaan']);
@endphp

<!-- Latar foto penuh layar -->
<div class="relative md:fixed md:inset-0 h-[36svh] min-h-[250px] md:h-auto overflow-hidden bg-[#13291D]">
  <img src="{{ asset('assets/hero.jpeg') }}" alt="" class="zoom absolute inset-0 w-full h-full object-cover object-center">
  <div class="absolute inset-0 bg-gradient-to-t md:bg-gradient-to-r from-[#0D2116]/65 via-[#0D2116]/25 to-transparent"></div>

  <!-- Header versi mobile -->
  <div class="md:hidden absolute inset-0 flex flex-col justify-between px-6 pt-[max(1.25rem,env(safe-area-inset-top))] pb-11 text-white">
    <a href="{{ url('/') }}" class="up self-start flex items-center gap-2">
      <img src="{{ asset('assets/logo_desa.jpeg') }}" alt="" class="w-7 h-7 rounded-full object-cover ring-1 ring-white/50">
      <span class="font-serif font-bold text-lg tracking-tight drop-shadow-sm">DESA-SIRKULAR</span>
    </a>
    <div>
      <h1 class="up font-serif font-bold text-[1.95rem] leading-[1.08] tracking-tight drop-shadow-sm" style="--d:100ms">Sampah kecil,<br>tabungan tumbuh.</h1>
      <p class="up mt-2 text-white/90 text-sm drop-shadow-sm" style="--d:180ms">Masuk untuk melihat saldo dan riwayat setoran.</p>
    </div>
  </div>
</div>

<!-- Kontainer utama -->
<div class="relative z-10 md:max-w-[1160px] md:mx-auto md:px-10 md:min-h-dvh md:grid md:grid-cols-[1fr_440px] md:gap-12 md:items-center md:py-8">

  <!-- Kolom kiri (Desktop) -->
  <div class="hidden md:flex flex-col justify-between self-stretch py-3 text-white">
    <a href="{{ url('/') }}" class="up self-start flex items-center gap-2.5 group">
      <img src="{{ asset('assets/logo_desa.jpeg') }}" alt="" class="w-8 h-8 rounded-full object-cover ring-2 ring-white/40 transition-transform duration-300 group-hover:scale-105">
      <span class="font-serif font-bold text-[1.45rem] tracking-tight drop-shadow-sm">DESA-SIRKULAR</span>
    </a>

    <div class="my-auto pb-12 max-w-[440px]">
      <h1 class="up font-serif font-bold text-[clamp(2.6rem,4.3vw,3.65rem)] leading-[1.06] tracking-[-0.02em] drop-shadow-sm" style="--d:100ms">
        Sampah kecil,<br>tabungan tumbuh.
      </h1>
      <p class="up mt-4 text-white/95 text-[1.05rem] font-normal drop-shadow-sm" style="--d:180ms">
        Masuk untuk melihat saldo dan riwayat setoran Anda.
      </p>
    </div>

    <div class="up" style="--d:240ms">
      <a href="{{ url('/') }}" class="inline-flex items-center gap-1.5 text-xs font-medium text-white/80 hover:text-white transition-all duration-200 hover:-translate-x-0.5">
        ← Kembali ke beranda
      </a>
    </div>
  </div>

  <!-- Kolom kanan: Kartu mengambang Warm Cream (#FAF6F2) -->
  <main class="-mt-7 md:mt-0">
    <section class="card up w-full bg-cream rounded-t-[32px] md:rounded-[32px] px-6 sm:px-9 pt-9 pb-[max(2.25rem,env(safe-area-inset-bottom))] md:py-11 md:max-h-[calc(100dvh-3.5rem)] md:overflow-y-auto shadow-[0_24px_60px_-15px_rgba(10,24,16,0.34)]" style="--d:160ms">

      @if (session('success'))
        <p role="status" class="mb-5 rounded-xl bg-mint text-leaf px-4 py-3 text-sm font-medium">{{ session('success') }}</p>
      @endif
      @if (session('error'))
        <p role="alert" class="mb-5 rounded-xl bg-red-50 text-danger px-4 py-3 text-sm font-medium">{{ session('error') }}</p>
      @endif
      <p id="forgot-notice" class="hidden mb-5 rounded-xl bg-[#F5EDD6] text-[#5E4908] px-4 py-3 text-sm">
        Hubungi pengelola bank sampah atau admin desa untuk mengatur ulang kata sandi Anda.
      </p>

      <!-- ================= PANEL MASUK ================= -->
      <div id="panel-login" class="{{ $showRegister ? 'hidden' : 'panel-anim' }}">
        <h2 class="text-center font-sans font-semibold text-[1.45rem] tracking-[-0.015em] text-forest">Masuk ke akun Anda</h2>

        <form method="POST" action="{{ route('post-login') }}" class="mt-8 space-y-5">
          @csrf
          <div>
            <label for="login-email" class="lbl">Username atau email</label>
            <div class="relative group">
              <svg class="input-ico group-focus-within:text-leaf" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                <rect x="3" y="5" width="18" height="14" rx="2.5"/>
                <path d="m3 7 9 6 9-6"/>
              </svg>
              <input id="login-email" name="login" type="text" required autofocus autocomplete="username"
                value="{{ old('login') }}" placeholder="Masukkan username atau email" class="field field-icon">
            </div>
            @error('login') <p class="err">{{ $message }}</p> @enderror
          </div>

          <div>
            <label for="login-password" class="lbl">Kata sandi</label>
            <div class="relative group">
              <svg class="input-ico group-focus-within:text-leaf" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round">
                <rect x="5" y="11" width="14" height="10" rx="2.5"/>
                <path d="M8 11V7a4 4 0 0 1 8 0v4"/>
                <circle cx="12" cy="16" r="1"/>
              </svg>
              <input id="login-password" name="password" type="password" required autocomplete="current-password"
                placeholder="Masukkan kata sandi" class="field field-icon pr-11">
              <button type="button" class="eye" data-toggle="login-password" aria-label="Tampilkan kata sandi"></button>
            </div>
            @error('password') <p class="err">{{ $message }}</p> @enderror

            <div class="mt-2.5 flex items-center justify-between">
              <label class="inline-flex items-center gap-2 text-xs font-medium text-muted cursor-pointer select-none">
                <input type="checkbox" name="remember" value="1" @checked(old('remember')) class="w-3.5 h-3.5 rounded accent-leaf"> Ingat saya
              </label>
              <button type="button" id="forgot-btn" class="text-xs font-medium text-forest hover:text-leaf transition-colors">
                Lupa kata sandi?
              </button>
            </div>
          </div>

          <div class="pt-2">
            <button type="submit" class="btn-primary w-full min-h-[48px] rounded-xl text-white text-[15px] font-semibold">
              Masuk
            </button>
          </div>
        </form>

        <div class="my-6 flex items-center gap-3 text-xs text-placeholder">
          <span class="h-px flex-1 bg-line"></span>
          <span>atau</span>
          <span class="h-px flex-1 bg-line"></span>
        </div>

        <button type="button" data-mode="register"
          class="btn-secondary w-full min-h-[48px] rounded-xl bg-white border border-line/80 text-[14.5px] font-semibold text-forest shadow-[0_1px_2px_rgba(0,0,0,0.03)] flex items-center justify-center gap-2">
          <span>Daftar akun baru</span>
        </button>

        <p class="mt-6 text-center text-[13px] text-muted">
          Belum punya akun?
          <button type="button" data-mode="register" class="font-semibold text-leaf hover:underline ml-0.5 transition-colors">Daftar di sini</button>
        </p>
      </div>

      <!-- ================= PANEL DAFTAR ================= -->
      <div id="panel-register" class="{{ $showRegister ? 'panel-anim' : 'hidden' }}">
        <h2 class="text-center font-sans font-semibold text-[1.45rem] tracking-[-0.015em] text-forest">Buat akun baru</h2>
        <p class="mt-1 text-center text-xs text-muted">Pilih peran lalu lengkapi data pendaftaran Anda.</p>

        <!-- Pilihan Role (Masyarakat / Mitra) -->
        <div class="mt-5 grid grid-cols-2 gap-2.5" role="radiogroup" aria-label="Jenis akun">
          <button type="button" role="radio" data-role="masyarakat" aria-checked="{{ $activeRole === 'masyarakat' ? 'true' : 'false' }}"
            class="role role-btn rounded-xl bg-white/75 border border-line/80 p-3 text-left hover:bg-white aria-checked:bg-white aria-checked:border-leaf aria-checked:ring-2 aria-checked:ring-leaf/20 aria-checked:shadow-sm">
            <span class="block text-[13.5px] font-semibold text-forest">Masyarakat</span>
            <span class="block text-[11.5px] text-muted mt-0.5">Nasabah penyetor</span>
          </button>
          <button type="button" role="radio" data-role="mitra" aria-checked="{{ $activeRole === 'mitra' ? 'true' : 'false' }}"
            class="role role-btn rounded-xl bg-white/75 border border-line/80 p-3 text-left hover:bg-white aria-checked:bg-white aria-checked:border-leaf aria-checked:ring-2 aria-checked:ring-leaf/20 aria-checked:shadow-sm">
            <span class="block text-[13.5px] font-semibold text-forest">Mitra daur ulang</span>
            <span class="block text-[11.5px] text-muted mt-0.5">Pengepul & industri</span>
          </button>
        </div>

        <form method="POST" action="{{ route('register') }}" class="mt-5 space-y-4">
          @csrf
          <input type="hidden" name="role" id="reg-role" value="{{ $activeRole }}">

          @if ($errors->any() && $showRegister)
            <p role="alert" class="rounded-xl bg-red-50 text-danger px-4 py-3 text-xs font-medium">Periksa kembali data pendaftaran Anda.</p>
          @endif

          <div class="grid sm:grid-cols-2 gap-3.5">
            <div>
              <label for="reg-name" id="reg-name-label" class="lbl">Nama lengkap</label>
              <input id="reg-name" name="name" type="text" required autocomplete="name" value="{{ old('name') }}" placeholder="Masukkan nama lengkap" class="field">
              @error('name') <p class="err">{{ $message }}</p> @enderror
            </div>
            <div>
              <label for="reg-username" class="lbl">Username</label>
              <input id="reg-username" name="username" type="text" required autocomplete="username" value="{{ old('username') }}" placeholder="Buat username" class="field">
              @error('username') <p class="err">{{ $message }}</p> @enderror
            </div>
            <div>
              <label for="reg-email" class="lbl">Email</label>
              <input id="reg-email" name="email" type="email" required autocomplete="email" value="{{ old('email') }}" placeholder="Masukkan alamat email" class="field">
              @error('email') <p class="err">{{ $message }}</p> @enderror
            </div>
            <div>
              <label for="reg-phone" class="lbl">No. telepon / WA</label>
              <input id="reg-phone" name="phone" type="tel" required autocomplete="tel" inputmode="tel" value="{{ old('phone') }}" placeholder="Masukkan nomor aktif" class="field">
              @error('phone') <p class="err">{{ $message }}</p> @enderror
            </div>
          </div>

          <!-- Khusus Masyarakat -->
          <div id="fields-masyarakat" class="{{ $activeRole === 'mitra' ? 'hidden' : 'panel-anim' }}">
            <label for="reg-dusun" class="lbl">Dusun domisili</label>
            <select id="reg-dusun" name="dusun_id" class="field" @if ($activeRole === 'masyarakat') required @endif>
              <option value="" disabled @selected(old('dusun_id') === null)>Pilih dusun</option>
              @foreach ($dusuns as $dusun)
                <option value="{{ $dusun->id }}" @selected((string) old('dusun_id') === (string) $dusun->id)>Dusun {{ $dusun->nama_dusun }}</option>
              @endforeach
            </select>
            @error('dusun_id') <p class="err">{{ $message }}</p> @enderror
          </div>

          <!-- Khusus Mitra -->
          <div id="fields-mitra" class="{{ $activeRole === 'mitra' ? 'panel-anim' : 'hidden' }} space-y-3.5">
            <div class="grid sm:grid-cols-2 gap-3.5">
              <div>
                <label for="reg-company" class="lbl">Nama perusahaan</label>
                <input id="reg-company" name="nama_perusahaan" type="text" value="{{ old('nama_perusahaan') }}" placeholder="Masukkan nama usaha" class="field">
                @error('nama_perusahaan') <p class="err">{{ $message }}</p> @enderror
              </div>
              <div>
                <label for="reg-sector" class="lbl">Bidang usaha</label>
                <input id="reg-sector" name="jenis_usaha" type="text" value="{{ old('jenis_usaha') }}" placeholder="Masukkan bidang usaha" class="field">
                @error('jenis_usaha') <p class="err">{{ $message }}</p> @enderror
              </div>
            </div>
            <div>
              <label for="reg-address" class="lbl">Alamat perusahaan</label>
              <textarea id="reg-address" name="alamat_perusahaan" rows="2" placeholder="Masukkan alamat lengkap" class="field py-3">{{ old('alamat_perusahaan') }}</textarea>
              @error('alamat_perusahaan') <p class="err">{{ $message }}</p> @enderror
            </div>
          </div>

          <div class="grid sm:grid-cols-2 gap-3.5">
            <div>
              <label for="reg-password" class="lbl">Kata sandi</label>
              <div class="relative">
                <input id="reg-password" name="password" type="password" required minlength="8" autocomplete="new-password" placeholder="Minimal 8 karakter" class="field pr-10">
                <button type="button" class="eye" data-toggle="reg-password" aria-label="Tampilkan kata sandi"></button>
              </div>
              @error('password') <p class="err">{{ $message }}</p> @enderror
            </div>
            <div>
              <label for="reg-password-confirm" class="lbl">Ulangi sandi</label>
              <div class="relative">
                <input id="reg-password-confirm" name="password_confirmation" type="password" required autocomplete="new-password" placeholder="Ulangi kata sandi" class="field pr-10">
                <button type="button" class="eye" data-toggle="reg-password-confirm" aria-label="Tampilkan kata sandi"></button>
              </div>
            </div>
          </div>

          <div class="pt-1">
            <button type="submit" id="reg-submit"
              class="btn-primary w-full min-h-[48px] rounded-xl text-white text-[15px] font-semibold">
              Daftar sebagai masyarakat
            </button>
          </div>
        </form>

        <p class="mt-5 text-center text-[13px] text-muted">
          Sudah punya akun?
          <button type="button" data-mode="login" class="font-semibold text-leaf hover:underline ml-0.5 transition-colors">Masuk</button>
        </p>
      </div>

    </section>
  </main>
</div>

<script>
  var EYE_CLOSED = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M2 10s3.5 5 10 5 10-5 10-5"/><path d="m6 13.5-1.5 2.5"/><path d="m10 15-.5 3"/><path d="m14 15 .5 3"/><path d="m18 13.5 1.5 2.5"/></svg>';
  var EYE_OPEN = '<svg width="18" height="18" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7S2 12 2 12z"/><circle cx="12" cy="12" r="3"/></svg>';

  document.querySelectorAll('.eye').forEach(function (b) {
    b.innerHTML = EYE_CLOSED;
    b.onclick = function () {
      var i = document.getElementById(b.dataset.toggle), show = i.type === 'password';
      i.type = show ? 'text' : 'password';
      b.innerHTML = show ? EYE_OPEN : EYE_CLOSED;
      b.setAttribute('aria-label', show ? 'Sembunyikan kata sandi' : 'Tampilkan kata sandi');
    };
  });

  var login = document.getElementById('panel-login'),
      reg = document.getElementById('panel-register'),
      card = document.querySelector('.card');

  function replayAnim(el) {
    el.classList.remove('panel-anim');
    void el.offsetWidth;
    el.classList.add('panel-anim');
  }

  document.querySelectorAll('[data-mode]').forEach(function (b) {
    b.onclick = function () {
      var toReg = b.dataset.mode === 'register';
      login.classList.toggle('hidden', toReg);
      reg.classList.toggle('hidden', !toReg);
      replayAnim(toReg ? reg : login);
      document.getElementById('forgot-notice').classList.add('hidden');
      card.scrollTop = 0;
      (toReg ? document.getElementById('reg-name') : document.getElementById('login-email')).focus({ preventScroll: true });
    };
  });

  document.getElementById('forgot-btn').onclick = function () {
    var notice = document.getElementById('forgot-notice');
    notice.classList.remove('hidden');
    replayAnim(notice);
  };

  function setRole(role) {
    var mitra = role === 'mitra';
    document.querySelectorAll('.role').forEach(function (r) {
      r.setAttribute('aria-checked', r.dataset.role === role);
    });
    document.getElementById('reg-role').value = role;

    var fMasy = document.getElementById('fields-masyarakat');
    var fMitra = document.getElementById('fields-mitra');
    fMasy.classList.toggle('hidden', mitra);
    fMitra.classList.toggle('hidden', !mitra);
    replayAnim(mitra ? fMitra : fMasy);

    document.getElementById('reg-dusun').required = !mitra;
    ['reg-company', 'reg-sector', 'reg-address'].forEach(function (id) {
      document.getElementById(id).required = mitra;
    });
    document.getElementById('reg-name-label').textContent = mitra ? 'Nama penanggung jawab' : 'Nama lengkap';
    document.getElementById('reg-submit').textContent = mitra ? 'Daftar sebagai mitra daur ulang' : 'Daftar sebagai masyarakat';
  }

  document.querySelectorAll('.role').forEach(function (r) {
    r.onclick = function () { setRole(r.dataset.role); };
  });
  setRole('{{ $activeRole }}');
</script>
</body>
</html>