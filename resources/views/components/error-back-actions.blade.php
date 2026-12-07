@props([
    'homeLabel' => 'Kembali ke beranda',
    'previousLabel' => 'Halaman sebelumnya',
])

@php
    $homeUrl = url('/');
    $previousUrl = url()->previous();
    $showPrevious = $previousUrl !== $homeUrl && $previousUrl !== url()->current();
@endphp

<x-error-action :href="$homeUrl" icon="back">{{ $homeLabel }}</x-error-action>

@if ($showPrevious)
    <x-error-action :href="$previousUrl" variant="secondary">{{ $previousLabel }}</x-error-action>
@endif
