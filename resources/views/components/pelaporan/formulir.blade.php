@php
    $segment = $role === 'mitra' ? 'mitra' : $role;
@endphp

<section class="bg-surface-container border border-outline-variant rounded-md shadow-sm overflow-hidden">
    <header class="p-xl border-b border-outline-variant">
        <h2 class="font-headline text-title-lg text-on-surface">Formulir Laporan</h2>
        <p class="font-body text-body-sm text-on-surface-variant mt-xs">Isi laporan dengan kronologi yang jelas agar penanganan dapat dilakukan lebih cepat.</p>
    </header>

    <form id="formulir-laporan-{{ $role }}" action="{{ route($role.'.pelaporan.store') }}" method="POST" enctype="multipart/form-data" class="p-xl grid grid-cols-1 lg:grid-cols-12 gap-xl">
        @csrf
        @php($adaErrorBukti = collect($errors->keys())->contains(fn (string $kunci): bool => $kunci === 'bukti' || str_starts_with($kunci, 'bukti.')))
        @if ($errors->any())
            <div role="alert" class="lg:col-span-12 p-md rounded border border-error/30 bg-error-container text-on-error-container text-body-sm">
                <strong class="font-label text-label-md block mb-xs">Laporan belum terkirim:</strong>
                <ul class="list-disc list-inside space-y-xs">
                    @foreach ($errors->all() as $error)
                        <li>{{ $error }}</li>
                    @endforeach
                </ul>
                @if ($adaErrorBukti)
                    <p class="mt-xs">Pilih ulang berkas bukti sebelum mengirim karena browser mengosongkan input file setelah pengiriman gagal.</p>
                @endif
            </div>
        @endif
        <div class="lg:col-span-8 flex flex-col gap-lg">
            <div class="grid grid-cols-1 sm:grid-cols-2 gap-md">
                <div class="flex flex-col gap-xs">
                    <label for="pihak-{{ $role }}" class="font-label text-label-md text-on-surface">Pihak yang Dilaporkan <span class="text-error">*</span></label>
                    <select id="pihak-{{ $role }}" name="pihak" required
                        class="w-full min-h-11 rounded border border-outline-variant bg-surface px-md py-sm text-body-sm text-on-surface focus:border-primary focus:ring-primary">
                        <option value="">Pilih pihak</option>
                        @foreach ($pihakTerlapor as $pihak)
                            <option value="{{ $pihak->id }}" @selected(old('pihak') == $pihak->id)>{{ $pihak->name }} ({{ $pihak->role_label }})</option>
                        @endforeach
                    </select>
                    @error('pihak')<p class="text-error text-body-sm">{{ $message }}</p>@enderror
                </div>
                <div class="flex flex-col gap-xs">
                    <label for="kategori-{{ $role }}" class="font-label text-label-md text-on-surface">Kategori Laporan <span class="text-error">*</span></label>
                    <select id="kategori-{{ $role }}" name="kategori" required
                        class="w-full min-h-11 rounded border border-outline-variant bg-surface px-md py-sm text-body-sm text-on-surface focus:border-primary focus:ring-primary">
                        <option value="">Pilih kategori</option>
                        @foreach ($kategoriLaporan as $kategori)
                            <option value="{{ $kategori }}" @selected(old('kategori') === $kategori)>{{ $kategori }}</option>
                        @endforeach
                    </select>
                    @error('kategori')<p class="text-error text-body-sm">{{ $message }}</p>@enderror
                </div>
            </div>

            <div class="flex flex-col gap-xs">
                <label for="judul-{{ $role }}" class="font-label text-label-md text-on-surface">Judul Laporan <span class="text-error">*</span></label>
                <input id="judul-{{ $role }}" type="text" name="judul" required maxlength="255" value="{{ old('judul') }}"
                    placeholder="Contoh: Selisih berat pada setoran sampah"
                    class="w-full min-h-11 rounded border border-outline-variant bg-surface px-md py-sm text-body-sm text-on-surface focus:border-primary focus:ring-primary">
                @error('judul')<p class="text-error text-body-sm">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-xs">
                <label for="kronologi-{{ $role }}" class="font-label text-label-md text-on-surface">Kronologi Kejadian <span class="text-error">*</span></label>
                <textarea id="kronologi-{{ $role }}" name="kronologi" rows="7" required
                    placeholder="Tuliskan urutan kejadian, waktu, tempat, dan pihak yang terlibat."
                    class="w-full rounded border border-outline-variant bg-surface px-md py-sm text-body-sm text-on-surface focus:border-primary focus:ring-primary">{{ old('kronologi') }}</textarea>
                @error('kronologi')<p class="text-error text-body-sm">{{ $message }}</p>@enderror
            </div>

            <div class="flex flex-col gap-xs">
                <label for="bukti-{{ $role }}" class="font-label text-label-md text-on-surface">Unggah Bukti Pendukung</label>
                <input id="bukti-{{ $role }}" type="file" name="bukti[]" multiple accept=".jpg,.jpeg,.png,.pdf"
                    onchange="tampilkanNamaBerkas('{{ $role }}')"
                    class="w-full rounded border border-outline-variant bg-surface px-md py-sm text-body-sm text-on-surface file:mr-md file:rounded file:border-0 file:bg-primary-container file:px-md file:py-xs file:text-primary file:font-label file:text-label-sm">
                @error('bukti')<p class="text-error text-body-sm">{{ $message }}</p>@enderror
                @error('bukti.*')<p class="text-error text-body-sm">{{ $message }}</p>@enderror
                <p class="font-body text-body-sm text-on-surface-variant">Format yang diterima: JPG, PNG, atau PDF. Maksimal 5 berkas, 5 MB per berkas.</p>
                <ul id="daftar-berkas-{{ $role }}" class="font-body text-body-sm text-on-surface-variant list-disc list-inside"></ul>
            </div>
        </div>

        <div class="lg:col-span-4 flex flex-col gap-lg">
            <div class="p-md rounded border border-outline-variant bg-surface flex flex-col gap-md">
                <div class="flex flex-col gap-xs">
                    <label for="referensi-{{ $role }}" class="font-label text-label-md text-on-surface">Referensi Transaksi <span class="font-normal text-on-surface-variant">(opsional)</span></label>
                    <input id="referensi-{{ $role }}" type="text" name="referensi" maxlength="40"
                        placeholder="Contoh: STR-20261124-0031"
                        class="w-full min-h-11 rounded border border-outline-variant bg-surface-container px-md py-sm text-body-sm text-on-surface focus:border-primary focus:ring-primary">
                </div>
                <p class="font-body text-body-sm text-on-surface-variant">Isi jika laporan terkait setoran, penjemputan, penarikan, atau pembelian.</p>
            </div>

            <div class="p-md rounded border border-outline-variant bg-surface flex flex-col gap-sm">
                <h3 class="font-headline text-title-sm text-on-surface">Sebelum mengirim</h3>
                <ul class="font-body text-body-sm text-on-surface-variant list-disc list-inside space-y-xs">
                    <li>Pastikan nama pihak dan kategori sudah tepat.</li>
                    <li>Sertakan bukti yang dapat dibaca.</li>
                    <li>Hindari data pribadi yang tidak perlu.</li>
                </ul>
            </div>

            <div class="flex flex-col gap-sm">
                <button type="submit"
                    class="inline-flex min-h-11 items-center justify-center gap-sm px-lg py-sm rounded bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    <i data-lucide="send" aria-hidden="true" class="w-4 h-4"></i>
                    <span>Kirim Laporan</span>
                </button>
                <a href="{{ url('/' . $segment . '/pelaporan') }}"
                    class="inline-flex min-h-11 items-center justify-center px-lg py-sm rounded border border-outline-variant bg-surface-container text-on-surface hover:bg-surface font-label text-label-lg focus-visible:outline focus-visible:outline-2 focus-visible:outline-offset-2 focus-visible:outline-primary">
                    Batal
                </a>
            </div>
        </div>
    </form>
</section>

<script>
    function tampilkanNamaBerkas(peran) {
        const input = document.getElementById('bukti-' + peran);
        const daftar = document.getElementById('daftar-berkas-' + peran);
        daftar.innerHTML = '';
        Array.from(input.files).slice(0, 5).forEach((berkas) => {
            const item = document.createElement('li');
            item.textContent = berkas.name;
            daftar.appendChild(item);
        });
    }

    document.addEventListener('DOMContentLoaded', () => {
        if (window.lucide) lucide.createIcons();
    });
</script>
