@props([
    'href' => null,
    'variant' => 'primary',
    'icon' => null,
])

@php
    $styles = [
        'primary' => 'group gap-2 px-5 bg-forest hover:bg-leaf text-white',
        'secondary' => 'px-4 border border-line hover:border-forest text-ink',
    ];

    $classes = 'btn-pill inline-flex items-center justify-center min-h-[44px] py-2.5 rounded-full text-xs sm:text-[13px] font-semibold '
        .($styles[$variant] ?? $styles['primary']);
@endphp

@if ($href)
    <a href="{{ $href }}" class="{{ $classes }}">
        @if ($icon === 'back')
            <svg class="w-3.5 h-3.5 transition-transform duration-200 group-hover:-translate-x-0.5" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M19 12H5M12 19l-7-7 7-7"/>
            </svg>
        @elseif ($icon === 'refresh')
            <svg class="w-3.5 h-3.5 transition-transform duration-300 group-hover:rotate-90" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 12a9 9 0 1 1-3-6.7L21 8"/><path d="M21 3v5h-5"/>
            </svg>
        @endif
        <span>{{ $slot }}</span>
    </a>
@else
    <button type="button" {{ $attributes->merge(['class' => $classes]) }}>
        @if ($icon === 'refresh')
            <svg class="w-3.5 h-3.5 transition-transform duration-300 group-hover:rotate-90" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.4" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                <path d="M21 12a9 9 0 1 1-3-6.7L21 8"/><path d="M21 3v5h-5"/>
            </svg>
        @endif
        <span>{{ $slot }}</span>
    </button>
@endif
