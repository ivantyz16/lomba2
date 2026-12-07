@extends('layouts.app')

@section('title', 'Detail Laporan - DESA-SIRKULAR')
@section('page-title', 'Detail Laporan')
@section('page-description', 'Lihat kronologi, bukti, dan status penanganan laporan Anda.')


@section('content')
    @include('components.pelaporan.judul-halaman', [
        'roleLabel' => 'Masyarakat',
        'judul' => 'Detail Laporan',
        'deskripsi' => 'Lihat kronologi, bukti, dan status penanganan laporan Anda.',
    ])
    @include('components.pelaporan.data-dummy', ['role' => 'masyarakat', 'jenis' => 'detail', 'nomor' => request()->route('nomor') ?? 'LP-2026-0014'])
@endsection
