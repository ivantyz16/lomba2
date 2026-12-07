@extends('layouts.admin')

@section('title', 'Detail Pengaduan - DESA-SIRKULAR')
@section('page-title', 'Detail Pengaduan')
@section('page-description', 'Periksa kronologi, bukti, pihak terkait, dan riwayat laporan.')

@section('content')
  @php
    $statusClasses = [
        'menunggu' => 'bg-warning-container text-on-warning-container',
        'diajukan' => 'bg-primary-container text-on-primary-container',
        'diverifikasi' => 'bg-success-container text-on-success-container',
        'diproses' => 'bg-primary text-on-primary',
        'menunggu-klarifikasi' => 'bg-warning-container text-on-warning-container',
        'selesai' => 'bg-success text-on-primary',
        'ditolak' => 'bg-error-container text-on-error-container',
    ];
    $status = $laporan->status;
    $statusAkhir = in_array($status, ['selesai', 'ditolak'], true);
    $dapatDiterima = in_array($status, ['diajukan', 'menunggu'], true);
    $dapatDiklarifikasi = in_array($status, ['diajukan', 'menunggu', 'diverifikasi', 'diproses'], true);
    $dapatDiproses = in_array($status, ['diverifikasi', 'menunggu-klarifikasi'], true);
    $dapatDiputuskan = ! $statusAkhir;
  @endphp

  <div class="flex flex-wrap items-center justify-between gap-4">
    <a href="{{ route('admin.pengaduan.index') }}"
      class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full ring-1 ring-outline-variant bg-surface-container text-on-surface hover:bg-surface font-semibold text-xs transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
      <i data-lucide="arrow-left" aria-hidden="true" class="w-4 h-4"></i>
      <span>Kembali ke Pengaduan</span>
    </a>
    <span class="inline-flex items-center px-3 py-1.5 rounded-full font-semibold text-xs {{ $statusClasses[$status] ?? 'bg-surface-container text-on-surface-variant' }}">
      {{ \Illuminate\Support\Str::headline(str_replace('-', ' ', $status)) }}
    </span>
  </div>

  @unless ($statusAkhir)
    <section class="reveal-up card-edge rounded-3xl p-6 flex flex-col gap-5">
      <div>
        <h2 class="font-display font-bold text-lg text-on-surface">Tindakan Penanganan</h2>
        <p class="text-sm text-on-surface-variant mt-1">Setiap tindakan tercatat pada riwayat beserta waktu dan identitas pelaksana.</p>
      </div>

      @if ($dapatDiterima || $dapatDiproses)
        <div class="flex flex-wrap items-center gap-3">
          @if ($dapatDiterima)
            <form action="{{ route('admin.pengaduan.accept', $laporan->kode_laporan) }}" method="POST">
              @csrf
              @method('PATCH')
              <button type="submit"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-primary text-on-primary hover:bg-primary-hover font-semibold text-xs transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <i data-lucide="check" aria-hidden="true" class="w-4 h-4"></i>
                <span>Terima Pengaduan</span>
              </button>
            </form>
          @endif

          @if ($dapatDiproses)
            <form action="{{ route('admin.pengaduan.proses', $laporan->kode_laporan) }}" method="POST">
              @csrf
              @method('PATCH')
              <button type="submit"
                class="inline-flex items-center gap-2 px-4 py-2.5 rounded-full ring-1 ring-outline-variant bg-surface-container text-on-surface hover:bg-surface font-semibold text-xs transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                <i data-lucide="play" aria-hidden="true" class="w-4 h-4"></i>
                <span>Lanjutkan Pemeriksaan</span>
              </button>
            </form>
          @endif
        </div>
      @endif

      <div class="grid grid-cols-1 lg:grid-cols-2 gap-5">
        @if ($dapatDiklarifikasi)
          <form action="{{ route('admin.pengaduan.klarifikasi', $laporan->kode_laporan) }}" method="POST"
            class="rounded-2xl border border-outline-variant/70 bg-surface/50 p-5 flex flex-col gap-3">
            @csrf
            @method('PATCH')
            <div>
              <h3 class="font-display font-bold text-sm text-on-surface">Minta Klarifikasi</h3>
              <p class="text-xs text-on-surface-variant mt-1">Jelaskan informasi tambahan yang dibutuhkan dari pihak terkait.</p>
            </div>
            <div class="flex flex-col gap-1.5">
              <label for="catatan-klarifikasi" class="text-xs font-semibold text-on-surface-variant">Catatan klarifikasi</label>
              <textarea id="catatan-klarifikasi" name="catatan" rows="3" required minlength="10" maxlength="2000"
                class="w-full px-4 py-2.5 rounded-2xl border border-outline-variant bg-surface-container text-sm text-on-surface focus:border-primary focus:ring-primary"
                placeholder="Contoh: Mohon lampirkan bukti transaksi dan kronologi tambahan.">{{ old('catatan') }}</textarea>
              @error('catatan')
                <p class="text-xs text-error mt-1">{{ $message }}</p>
              @enderror
            </div>
            <button type="submit"
              class="self-start inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-warning-container text-on-warning-container hover:bg-warning/20 font-semibold text-xs transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
              <i data-lucide="message-circle-question" aria-hidden="true" class="w-4 h-4"></i>
              <span>Kirim Permintaan Klarifikasi</span>
            </button>
          </form>
        @endif

        @if ($dapatDiputuskan)
          <form action="{{ route('admin.pengaduan.putusan', $laporan->kode_laporan) }}" method="POST"
            class="rounded-2xl border border-outline-variant/70 bg-surface/50 p-5 flex flex-col gap-3">
            @csrf
            @method('PATCH')
            <div>
              <h3 class="font-display font-bold text-sm text-on-surface">Putuskan Laporan</h3>
              <p class="text-xs text-on-surface-variant mt-1">Selesaikan atau tolak laporan beserta hasil pemeriksaannya.</p>
            </div>

            <div class="grid grid-cols-1 sm:grid-cols-2 gap-3">
              <div class="flex flex-col gap-1.5">
                <label for="status-putusan" class="text-xs font-semibold text-on-surface-variant">Status akhir</label>
                <select id="status-putusan" name="status"
                  class="w-full px-4 py-2.5 rounded-2xl border border-outline-variant bg-surface-container text-sm text-on-surface focus:border-primary focus:ring-primary">
                  <option value="selesai" @selected(old('status', 'selesai') === 'selesai')>Selesai</option>
                  <option value="ditolak" @selected(old('status') === 'ditolak')>Ditolak</option>
                </select>
                @error('status')
                  <p class="text-xs text-error mt-1">{{ $message }}</p>
                @enderror
              </div>

              <div class="flex flex-col gap-1.5">
                <label for="keputusan-putusan" class="text-xs font-semibold text-on-surface-variant">Keputusan</label>
                <select id="keputusan-putusan" name="keputusan"
                  class="w-full px-4 py-2.5 rounded-2xl border border-outline-variant bg-surface-container text-sm text-on-surface focus:border-primary focus:ring-primary">
                  @foreach ($keputusanTersedia as $nilai => $label)
                    <option value="{{ $nilai }}" @selected(old('keputusan') === $nilai)>{{ $label }}</option>
                  @endforeach
                </select>
                @error('keputusan')
                  <p class="text-xs text-error mt-1">{{ $message }}</p>
                @enderror
              </div>
            </div>

            <div class="flex flex-col gap-1.5">
              <label for="hasil-pemeriksaan" class="text-xs font-semibold text-on-surface-variant">Hasil pemeriksaan</label>
              <textarea id="hasil-pemeriksaan" name="hasil_pemeriksaan" rows="4" required minlength="20" maxlength="10000"
                class="w-full px-4 py-2.5 rounded-2xl border border-outline-variant bg-surface-container text-sm text-on-surface focus:border-primary focus:ring-primary"
                placeholder="Uraikan temuan, tindakan yang diambil, dan dasar keputusan.">{{ old('hasil_pemeriksaan') }}</textarea>
              @error('hasil_pemeriksaan')
                <p class="text-xs text-error mt-1">{{ $message }}</p>
              @enderror
            </div>

            <button type="submit"
              class="self-start inline-flex items-center gap-2 px-4 py-2.5 rounded-full bg-primary text-on-primary hover:bg-primary-hover font-semibold text-xs transition focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
              <i data-lucide="gavel" aria-hidden="true" class="w-4 h-4"></i>
              <span>Simpan Keputusan</span>
            </button>
          </form>
        @endif
      </div>
    </section>
  @endunless

  <div class="grid grid-cols-1 lg:grid-cols-12 gap-5 items-start">
    <div class="lg:col-span-8 flex flex-col gap-5">
      <section class="reveal-up card-edge rounded-3xl overflow-hidden">
        <header class="p-6 border-b border-outline-variant/60 flex flex-col gap-3 sm:flex-row sm:items-start sm:justify-between">
          <div>
            <span class="font-mono text-sm font-semibold text-primary">{{ $laporan->kode_laporan }}</span>
            <h2 class="font-display font-bold text-2xl text-on-surface mt-1">{{ $laporan->judul }}</h2>
            <p class="text-sm text-on-surface-variant mt-2">Diajukan {{ $laporan->created_at->locale('id')->translatedFormat('d F Y, H:i') }}</p>
          </div>
          <span class="inline-flex items-center px-3 py-1.5 rounded-full bg-primary-container text-on-primary-container font-semibold text-xs self-start">
            {{ $laporan->kategori }}
          </span>
        </header>
        <div class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-5">
          <div>
            <p class="text-xs font-semibold text-on-surface-variant">Pelapor</p>
            <p class="text-sm font-medium text-on-surface mt-1">{{ $laporan->pelapor?->name ?? '-' }}</p>
            <p class="text-xs text-on-surface-variant mt-1">{{ $laporan->pelapor?->role_label ?? '-' }}</p>
          </div>
          <div>
            <p class="text-xs font-semibold text-on-surface-variant">Pihak Dilaporkan</p>
            <p class="text-sm font-medium text-on-surface mt-1">{{ $laporan->terlapor?->name ?? '-' }}</p>
            <p class="text-xs text-on-surface-variant mt-1">{{ $laporan->terlapor?->role_label ?? '-' }}</p>
          </div>
          <div>
            <p class="text-xs font-semibold text-on-surface-variant">Ditangani oleh</p>
            <p class="text-sm font-medium text-on-surface mt-1">{{ $laporan->ditanganiOleh?->name ?? 'Belum ditangani' }}</p>
          </div>
          <div>
            <p class="text-xs font-semibold text-on-surface-variant">Tanggal selesai</p>
            <p class="text-sm font-medium text-on-surface mt-1">
              {{ $laporan->tanggal_selesai?->locale('id')->translatedFormat('d F Y, H:i') ?? '-' }}
            </p>
          </div>
        </div>
      </section>

      <section class="reveal-up card-edge rounded-3xl p-6">
        <h2 class="font-display font-bold text-lg text-on-surface">Kronologi Kejadian</h2>
        <p class="text-sm text-on-surface-variant leading-relaxed whitespace-pre-line mt-3">{{ $laporan->kronologi }}</p>
      </section>

      @if ($laporan->keputusan || $laporan->hasil_pemeriksaan)
        <section class="reveal-up card-edge rounded-3xl p-6">
          <h2 class="font-display font-bold text-lg text-on-surface">Hasil Penanganan</h2>
          <dl class="grid grid-cols-1 sm:grid-cols-2 gap-5 mt-4">
            <div>
              <dt class="text-xs font-semibold text-on-surface-variant">Keputusan</dt>
              <dd class="text-sm font-medium text-on-surface mt-1">
                {{ $laporan->keputusan ? \Illuminate\Support\Str::headline(str_replace('_', ' ', $laporan->keputusan)) : '-' }}
              </dd>
            </div>
            <div>
              <dt class="text-xs font-semibold text-on-surface-variant">Ditangani oleh</dt>
              <dd class="text-sm font-medium text-on-surface mt-1">{{ $laporan->ditanganiOleh?->name ?? '-' }}</dd>
            </div>
          </dl>
          @if ($laporan->hasil_pemeriksaan)
            <p class="text-sm text-on-surface-variant leading-relaxed whitespace-pre-line mt-4">{{ $laporan->hasil_pemeriksaan }}</p>
          @endif
        </section>
      @endif

      <section class="reveal-up card-edge rounded-3xl overflow-hidden">
        <header class="p-6 border-b border-outline-variant/60 flex items-center justify-between gap-3">
          <h2 class="font-display font-bold text-lg text-on-surface">Bukti Pendukung</h2>
          <span class="text-xs text-on-surface-variant">{{ $laporan->bukti->count() }} berkas</span>
        </header>
        <ul class="p-6 grid grid-cols-1 sm:grid-cols-2 gap-3">
          @forelse ($laporan->bukti as $bukti)
            @php($gambar = $bukti->isGambar())
            @php($pratinjau = route('admin.pengaduan.bukti-pratinjau', [$laporan->kode_laporan, $bukti->id]))
            <li class="flex flex-col rounded-2xl border border-outline-variant/70 bg-surface/60 overflow-hidden">
              @if ($gambar)
                <a href="{{ $pratinjau }}" target="_blank" rel="noopener"
                  class="block bg-surface-container focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                  <img src="{{ $pratinjau }}" alt="Pratinjau bukti {{ $bukti->keterangan ?: basename($bukti->file) }}"
                    width="640" height="360" loading="lazy" class="w-full h-40 object-cover">
                </a>
              @endif
              <div class="flex items-center gap-3 p-3">
                <i data-lucide="{{ $gambar ? 'image' : 'file-text' }}" aria-hidden="true" class="w-4 h-4 text-primary shrink-0"></i>
                <span class="text-sm text-on-surface truncate min-w-0">{{ $bukti->keterangan ?: basename($bukti->file) }}</span>
                <a href="{{ route('admin.pengaduan.bukti', [$laporan->kode_laporan, $bukti->id]) }}"
                  class="ml-auto text-xs font-semibold text-primary whitespace-nowrap hover:underline">Unduh</a>
              </div>
            </li>
          @empty
            <li class="text-sm text-on-surface-variant sm:col-span-2">Tidak ada bukti yang dilampirkan.</li>
          @endforelse
        </ul>
      </section>
    </div>

    <aside class="lg:col-span-4 flex flex-col gap-5">
      <section class="reveal-up card-edge rounded-3xl p-6">
        <h2 class="font-display font-bold text-lg text-on-surface">Kontak Pihak Terkait</h2>
        <dl class="flex flex-col gap-4 mt-4">
          <div>
            <dt class="text-xs font-semibold text-on-surface-variant">Kontak Pelapor</dt>
            <dd class="text-sm text-on-surface mt-1">{{ $laporan->pelapor?->phone ?? '-' }}</dd>
            <dd class="text-sm text-on-surface-variant">{{ $laporan->pelapor?->address ?? '-' }}</dd>
          </div>
          <div>
            <dt class="text-xs font-semibold text-on-surface-variant">Kontak Pihak Dilaporkan</dt>
            <dd class="text-sm text-on-surface mt-1">{{ $laporan->terlapor?->phone ?? '-' }}</dd>
            <dd class="text-sm text-on-surface-variant">{{ $laporan->terlapor?->address ?? '-' }}</dd>
          </div>
        </dl>
      </section>

      <section class="reveal-up card-edge rounded-3xl p-6">
        <h2 class="font-display font-bold text-lg text-on-surface">Riwayat Perkembangan</h2>
        <ol class="flex flex-col mt-5">
          @forelse ($laporan->riwayat as $riwayat)
            <li class="flex gap-3 pb-5 last:pb-0">
              <div class="flex flex-col items-center">
                <span class="w-3 h-3 rounded-full {{ $loop->last ? 'bg-primary' : 'bg-outline' }} shrink-0 mt-1"></span>
                @if (! $loop->last)
                  <span class="w-px flex-1 bg-outline-variant mt-1"></span>
                @endif
              </div>
              <div class="min-w-0">
                <p class="text-sm font-semibold text-on-surface">{{ \Illuminate\Support\Str::headline(str_replace('-', ' ', $riwayat->status_baru)) }}</p>
                <p class="text-xs text-on-surface-variant mt-1">{{ $riwayat->created_at->locale('id')->translatedFormat('d M Y, H:i') }}</p>
                @if ($riwayat->user)
                  <p class="text-xs text-on-surface-variant mt-1">Dicatat oleh {{ $riwayat->user->name }}</p>
                @endif
                @if ($riwayat->catatan)
                  <p class="text-sm text-on-surface-variant leading-relaxed mt-2">{{ $riwayat->catatan }}</p>
                @endif
              </div>
            </li>
          @empty
            <li class="text-sm text-on-surface-variant">Belum ada riwayat perkembangan.</li>
          @endforelse
        </ol>
      </section>
    </aside>
  </div>

  <script>
    document.addEventListener('DOMContentLoaded', () => {
      if (window.lucide) lucide.createIcons();
    });
  </script>
@endsection
