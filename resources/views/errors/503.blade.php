<x-error-page
    code="503"
    title="Sedang pemeliharaan"
    message="Layanan bank sampah sedang menjalani pembaruan sistem sementara. Kami akan segera kembali beroperasi seperti biasa."
    alt="Ilustrasi terminal dalam mode pemeliharaan dengan kode 503"
    dial="#52B788"
    :bands="['#52B788', '#D9B65A', '#52B788']"
    status="Pemeliharaan"
>
    <x-error-action variant="primary" icon="refresh" onclick="window.location.reload()">Periksa kembali</x-error-action>
</x-error-page>
