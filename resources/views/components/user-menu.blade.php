@php
    $currentUser = auth()->user();
    $profileUrl = $currentUser->role === 'mitra' ? route('mitra.profil') : route('profil.index');
@endphp

<a href="{{ $profileUrl }}" class="flex items-center gap-md pl-md border-l border-outline-variant" aria-label="Buka profil {{ $currentUser->name }}">
    @if ($currentUser->avatar_url)
        <img src="{{ $currentUser->avatar_url }}" alt="Foto profil {{ $currentUser->name }}" width="40" height="40"
            class="w-10 h-10 rounded-full object-cover border border-outline-variant">
    @else
        <span class="w-10 h-10 rounded-full bg-primary text-on-primary flex items-center justify-center font-headline text-title-sm" aria-hidden="true">
            {{ $currentUser->avatar_initials }}
        </span>
    @endif
    <div class="hidden md:flex flex-col">
        <span class="font-body text-title-sm text-on-surface">{{ $currentUser->name }}</span>
        <span class="font-body text-body-sm text-on-surface-variant">{{ $currentUser->role_label }}</span>
    </div>
</a>
