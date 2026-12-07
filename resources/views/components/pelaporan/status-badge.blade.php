@php
    $gaya = [
        'menunggu' => 'bg-warning-container text-on-warning-container',
        'diajukan' => 'bg-primary-container text-on-primary-container',
        'diverifikasi' => 'bg-success-container text-on-success-container',
        'diproses' => 'bg-primary text-on-primary',
        'menunggu-klarifikasi' => 'bg-warning-container text-on-warning-container',
        'selesai' => 'bg-success text-on-success',
        'ditolak' => 'bg-error-container text-on-error-container',
    ];
@endphp

<span class="inline-flex items-center gap-xs px-sm py-xs rounded-full font-label text-label-sm {{ $gaya[$status] ?? 'bg-surface text-on-surface-variant' }}">
    {{ $label }}
</span>
