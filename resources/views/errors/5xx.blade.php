@php
    $status = isset($exception) && method_exists($exception, 'getStatusCode')
        ? $exception->getStatusCode()
        : 500;
@endphp

<x-error-page
    :code="(string) $status"
    title="Sistem sedang terganggu"
    message="Terjadi kendala pada server kami saat memproses permintaan Anda. Silakan coba muat ulang beberapa saat lagi."
    :alt="'Ilustrasi terminal mengalami gangguan server dengan kode '.$status"
    dial="#E07A5F"
    :bands="['#E07A5F', '#D9B65A', '#52B788', '#1B3B2B']"
>
    <x-error-action :href="url('/')" icon="back">Kembali ke beranda</x-error-action>
    <x-error-action variant="secondary" icon="refresh" onclick="window.location.reload()">Muat ulang</x-error-action>
</x-error-page>
