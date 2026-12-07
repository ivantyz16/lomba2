@extends('layouts.petugas')

@section('title', 'Detail Laporan - DESA-SIRKULAR')
@section('page-title', 'Detail Laporan')
@section('page-description', 'Lihat kronologi, bukti, dan perkembangan penanganan laporan.')


@section('content')
    @include('components.pelaporan.judul-halaman', [
        'roleLabel' => 'Petugas',
        'judul' => 'Detail Laporan',
        'deskripsi' => 'Lihat kronologi, bukti, dan perkembangan penanganan laporan.',
    ])
    @include('components.pelaporan.data-dummy', ['role' => 'petugas', 'jenis' => 'detail', 'nomor' => request()->route('nomor') ?? 'LP-2026-0014'])
@endsection
