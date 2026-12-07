@extends('layouts.app')
@section('content')
 <section class="bg-surface-container border border-outline-variant rounded-md p-xl shadow-sm flex flex-wrap items-center justify-between gap-lg">
          <div class="flex items-center gap-lg">
            <img src="https://lh3.googleusercontent.com/aida/ALJJyrCmx564p3AuUooZSdci_VwA9QV9g_d9iqW1Q3t1Kt59dRpuUPC38_Lhl3UVBNod08QBOdWn7j4t0toiYLy_kuN8OqBtjQtXIBpK0FoZIAupyr4FeNxMmymT2VL4qd9JJsorAka41v-cUEYz8nQu3mx9Vdk8OVM996tr-ztBfRFgkJy3-2-A3eZzpitzdgGNDbAJN83uVNzGSeKizujOZCkPiLJSTDFtdqZGIpmRO_llk9Rol8xKT4Iz0w" alt="Nur Aini" class="w-20 h-20 rounded-full object-cover border-2 border-primary">
            <div class="flex flex-col gap-xs">
              <div class="flex items-center gap-sm">
                <h2 class="font-headline text-headline-md text-on-surface">Nur Aini</h2>
                <span class="px-sm py-xs rounded-full bg-success-container text-on-success-container font-label text-label-sm">Aktif</span>
              </div>
              <p class="font-body text-body-md text-on-surface-variant">Admin Pemerintah Desa • Bergabung sejak 12 Jan 2025</p>
            </div>
          </div>
          <label class="cursor-pointer inline-flex items-center gap-sm px-md py-sm rounded border border-outline-variant bg-surface text-on-surface hover:bg-surface-container-low font-label text-label-md">
            <i data-lucide="camera" class="w-4 h-4"></i>
            <span>Unggah Foto Profil</span>
            <input type="file" accept="image/*" class="hidden">
          </label>
        </section>

        <!-- Tabs: Informasi Profil & Keamanan Akun -->
        <section class="bg-surface-container border border-outline-variant rounded-md shadow-sm overflow-hidden">
          <div class="px-xl pt-lg border-b border-outline-variant flex gap-lg" role="tablist">
            <button type="button" onclick="switchProfileTab('info', this)" class="prof-tab pb-md border-b-2 border-primary text-primary font-label text-label-lg">Informasi Profil</button>
            <button type="button" onclick="switchProfileTab('security', this)" class="prof-tab pb-md border-b-2 border-transparent text-on-surface-variant hover:text-on-surface font-label text-label-lg">Keamanan Akun</button>
          </div>

          <form id="prof-info" class="prof-panel p-xl grid grid-cols-1 sm:grid-cols-2 gap-md">
            <div class="flex flex-col gap-xs"><label class="font-label text-label-md">Nama Lengkap</label><input type="text" value="Nur Aini" class="rounded border border-outline-variant bg-surface px-md py-sm text-body-md"></div>
            <div class="flex flex-col gap-xs"><label class="font-label text-label-md">Username</label><input type="text" value="nuraini.admin" class="rounded border border-outline-variant bg-surface px-md py-sm text-body-md font-mono"></div>
            <div class="flex flex-col gap-xs"><label class="font-label text-label-md">Email</label><input type="email" value="nur.aini@desasirkular.id" class="rounded border border-outline-variant bg-surface px-md py-sm text-body-md"></div>
            <div class="flex flex-col gap-xs"><label class="font-label text-label-md">Nomor HP</label><input type="tel" value="0812-3456-7890" class="rounded border border-outline-variant bg-surface px-md py-sm text-body-md font-mono"></div>
            <div class="flex flex-col gap-xs"><label class="font-label text-label-md">Role</label><input type="text" value="Admin Pemerintah Desa" readonly class="rounded border border-outline-variant bg-surface px-md py-sm text-body-md text-on-surface-variant"></div>
            <div class="flex flex-col gap-xs"><label class="font-label text-label-md">Tanggal Bergabung</label><input type="text" value="12 Januari 2025" readonly class="rounded border border-outline-variant bg-surface px-md py-sm text-body-md text-on-surface-variant"></div>
            <div class="sm:col-span-2 pt-md border-t border-outline-variant flex justify-end"><button type="button" class="px-xl py-sm rounded bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg">Simpan Profil</button></div>
          </form>

          <form id="prof-security" class="prof-panel hidden p-xl flex flex-col gap-md max-w-md">
            <div class="flex flex-col gap-xs"><label class="font-label text-label-md">Password Saat Ini</label><input type="password" placeholder="••••••••" class="rounded border border-outline-variant bg-surface px-md py-sm text-body-md"></div>
            <div class="flex flex-col gap-xs"><label class="font-label text-label-md">Password Baru</label><input type="password" placeholder="••••••••" class="rounded border border-outline-variant bg-surface px-md py-sm text-body-md"></div>
            <div class="flex flex-col gap-xs"><label class="font-label text-label-md">Konfirmasi Password Baru</label><input type="password" placeholder="••••••••" class="rounded border border-outline-variant bg-surface px-md py-sm text-body-md"></div>
            <div class="pt-md"><button type="button" class="px-xl py-sm rounded bg-primary text-on-primary hover:bg-primary-hover font-label text-label-lg">Ubah Password</button></div>
          </form>
        </section>
        <dialog id="modal-keluar" role="alertdialog" aria-labelledby="modal-keluar-title" class="rounded-md border border-outline-variant bg-surface-container text-on-surface p-0 w-full max-w-md shadow-lg backdrop:bg-primary-deep/40">
    <header class="px-xl py-lg border-b border-outline-variant"><h2 id="modal-keluar-title" class="font-headline text-title-lg text-on-surface">Keluar dari Aplikasi?</h2></header>
    <div class="p-xl"><p class="font-body text-body-md text-on-surface-variant">Apakah Anda yakin ingin mengakhiri sesi dan keluar dari DESA-SIRKULAR?</p></div>
    <footer class="flex items-center justify-end gap-sm px-xl py-lg border-t border-outline-variant bg-surface">
      <button type="button" onclick="document.getElementById('modal-keluar').close()" class="px-lg py-sm rounded border border-outline-variant bg-surface-container text-on-surface font-label text-label-lg">Batal</button>
      <button type="button" onclick="document.getElementById('modal-keluar').close()" class="px-lg py-sm rounded bg-error text-on-error font-label text-label-lg">Ya, Keluar</button>
    </footer>
  </dialog>

  <script>
    document.addEventListener('DOMContentLoaded', () => { if (window.lucide) lucide.createIcons(); });
    function toggleMobileSidebar() { document.getElementById('sidebar').classList.toggle('-translate-x-full'); document.getElementById('sidebar-backdrop').classList.toggle('hidden'); }
    function toggleSidebarCollapse() { document.getElementById('sidebar').classList.toggle('w-64'); document.getElementById('sidebar').classList.toggle('w-20'); document.querySelectorAll('.sidebar-label').forEach(el => el.classList.toggle('hidden')); }
    function switchProfileTab(name, btn) {
      document.querySelectorAll('.prof-panel').forEach(p => p.classList.add('hidden'));
      document.getElementById('prof-' + name).classList.remove('hidden');
      document.querySelectorAll('.prof-tab').forEach(b => { b.classList.remove('border-primary', 'text-primary'); b.classList.add('border-transparent', 'text-on-surface-variant'); });
      btn.classList.add('border-primary', 'text-primary'); btn.classList.remove('border-transparent', 'text-on-surface-variant');
    }
  </script>
@endsection