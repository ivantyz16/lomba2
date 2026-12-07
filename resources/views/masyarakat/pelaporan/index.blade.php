@extends('layouts.app')

@section('title', 'Pelaporan & Pengaduan - DESA-SIRKULAR')
@section('page-title', 'Pelaporan & Pengaduan')
@section('page-description', 'Sampaikan kendala layanan dan pantau perkembangan laporan Anda.')


@section('content')
    @include('components.pelaporan.judul-halaman', [
        'roleLabel' => 'Masyarakat',
        'judul' => 'Pelaporan & Pengaduan',
        'deskripsi' => 'Sampaikan kendala layanan dan pantau perkembangan laporan Anda.',
    ])
    @include('components.pelaporan.data-dummy', ['role' => 'masyarakat', 'jenis' => 'daftar'])
@endsection
