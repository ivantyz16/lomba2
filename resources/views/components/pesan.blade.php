@if (session('success') || session('error'))
        <div class="px-4 sm:px-8 pt-5 max-w-[1440px] w-full mx-auto">
          @if (session('success'))
            <div class="flex items-center justify-between gap-3 px-4 py-3 rounded-2xl bg-success-container text-on-success-container border border-success/20 text-sm">
              <div class="flex items-center gap-2.5">
                <i data-lucide="check-circle-2" class="w-4 h-4 text-success shrink-0"></i>
                <span>{{ session('success') }}</span>
              </div>
              <button type="button" onclick="this.parentElement.parentElement.remove()" class="opacity-70 hover:opacity-100">
                <i data-lucide="x" class="w-4 h-4"></i>
              </button>
            </div>
          @endif

          @if (session('error'))
            <div class="flex items-center justify-between gap-3 px-4 py-3 rounded-2xl bg-error-container text-on-error-container border border-error/20 text-sm">
              <div class="flex items-center gap-2.5">
                <i data-lucide="alert-circle" class="w-4 h-4 text-error shrink-0"></i>
                <span>{{ session('error') }}</span>
              </div>
              <button type="button" onclick="this.parentElement.parentElement.remove()" class="opacity-70 hover:opacity-100">
                <i data-lucide="x" class="w-4 h-4"></i>
              </button>
            </div>
          @endif
        </div>
      @endif