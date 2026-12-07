@php
    $status = isset($exception) && method_exists($exception, 'getStatusCode')
        ? $exception->getStatusCode()
        : 400;
@endphp

<x-error-page
    :code="(string) $status"
    title="Permintaan tidak dapat diproses"
    message="Permintaan Anda belum dapat kami proses. Periksa kembali alamat halaman atau data yang dikirim, lalu coba lagi."
    :alt="'Ilustrasi terminal bank sampah menampilkan kode '.$status"
    dial="#D9B65A"
    :bands="['#D9B65A', '#E07A5F', '#1B3B2B']"
>
    <x-error-back-actions />
</x-error-page>
