<header class="flex flex-col gap-xs">
    <nav aria-label="Breadcrumb" class="flex flex-wrap items-center gap-xs font-label text-label-md text-on-surface-variant">
        <span>{{ $roleLabel }}</span>
        <i data-lucide="chevron-right" aria-hidden="true" class="w-3.5 h-3.5"></i>
        <span class="text-primary">{{ $judul }}</span>
    </nav>
    <h1 class="font-headline text-headline-lg text-on-surface">{{ $judul }}</h1>
    <p class="font-body text-body-md text-on-surface-variant max-w-2xl">{{ $deskripsi }}</p>
</header>
