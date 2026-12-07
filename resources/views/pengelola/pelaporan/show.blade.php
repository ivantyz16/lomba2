@extends('layouts.app')

@section('title', 'Detail Laporan - DESA-SIRKULAR')
@section('page-title', 'Detail Laporan')
@section('page-description', 'Informasi lengkap laporan, bukti pendukung, dan perkembangan penanganan.')


@section('content')
    @include('components.pelaporan.judul-halaman', [
        'roleLabel' => 'Pengelola',
        'judul' => 'Detail Laporan',
        'deskripsi' => 'Informasi lengkap laporan, bukti pendukung, dan perkembangan penanganan.',
    ])
    @include('components.pelaporan.data-dummy', ['role' => 'pengelola', 'jenis' => 'detail', 'nomor' => request()->route('nomor') ?? 'LP-2026-0014'])
@endsection
