<dialog id="logout-modal" role="alertdialog" aria-labelledby="logout-modal-title" aria-describedby="logout-modal-desc"
    class="w-[calc(100%-2rem)] max-w-md rounded-2xl border border-outline-variant bg-surface-container p-0 text-on-surface shadow-xl backdrop:bg-primary-deep/40">
    <div class="p-xl">
        <div class="flex items-start gap-md">
            <span class="flex h-11 w-11 shrink-0 items-center justify-center rounded-full bg-error-container text-on-error-container" aria-hidden="true">
                <i data-lucide="log-out" class="w-5 h-5"></i>
            </span>

            <div class="min-w-0 flex-1">
                <h2 id="logout-modal-title" class="font-headline text-lg font-bold text-on-surface">Keluar dari akun?</h2>
                <p id="logout-modal-desc" class="mt-xs font-body text-sm text-on-surface-variant">
                    Sesi Anda akan diakhiri dan Anda kembali ke halaman masuk.
                </p>
            </div>

            <button type="button" onclick="document.getElementById('logout-modal').close()" aria-label="Tutup dialog"
                class="inline-flex h-9 w-9 shrink-0 items-center justify-center rounded-full text-on-surface-variant hover:bg-surface">
                <i data-lucide="x" class="w-4 h-4"></i>
            </button>
        </div>

        <div class="mt-xl flex flex-col-reverse gap-sm sm:flex-row sm:justify-end">
            <button type="button" onclick="document.getElementById('logout-modal').close()"
                class="inline-flex min-h-11 items-center justify-center rounded-lg border border-outline-variant bg-surface-container px-lg py-sm font-body text-sm font-semibold text-on-surface hover:bg-surface">
                Batal
            </button>
            <a href="{{ route('logout') }}"
                class="inline-flex min-h-11 items-center justify-center rounded-lg bg-error px-lg py-sm font-body text-sm font-semibold text-on-error hover:opacity-90">
                Ya, Keluar
            </a>
        </div>
    </div>
</dialog>
