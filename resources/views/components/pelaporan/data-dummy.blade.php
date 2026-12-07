@if (($jenis ?? 'daftar') === 'daftar')
    @include('components.pelaporan.daftar', ['role' => $role, 'laporans' => $laporans])
@elseif ($jenis === 'formulir')
    @include('components.pelaporan.formulir', [
        'role' => $role,
        'pihakTerlapor' => $pihakTerlapor,
        'kategoriLaporan' => $kategoriLaporan,
    ])
@elseif ($jenis === 'detail')
    @include('components.pelaporan.detail', [
        'role' => $role,
        'laporan' => $laporan,
        'nomor' => $nomor,
    ])
@endif
