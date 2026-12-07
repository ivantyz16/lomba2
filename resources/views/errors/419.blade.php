<x-error-page
    code="419"
    title="Sesi halaman berakhir"
    message="Halaman terlalu lama tidak aktif sehingga sesi keamanan formulir telah habis. Muat ulang halaman lalu kirim ulang data Anda."
    alt="Ilustrasi terminal menampilkan kode sesi berakhir 419"
    dial="#D9B65A"
    :bands="['#D9B65A', '#52B788', '#1B3B2B']"
    icon="clock"
>
    <x-error-action variant="primary" icon="refresh" onclick="window.location.reload()">Segarkan halaman</x-error-action>
    <x-error-action :href="route('login')" variant="secondary">Ke halaman masuk</x-error-action>
</x-error-page>
