@extends('layouts.app')

@section('title', 'Pelaporan & Pengaduan - DESA-SIRKULAR')
@section('page-title', 'Pelaporan & Pengaduan')
@section('page-description', 'Pantau laporan yang Anda ajukan dan tindak lanjuti permasalahan layanan.')


@section('content')
    @include('components.pelaporan.judul-halaman', [
        'roleLabel' => 'Pengelola',
        'judul' => 'Pelaporan & Pengaduan',
        'deskripsi' => 'Pantau laporan yang Anda ajukan dan tindak lanjuti permasalahan layanan.',
    ])
    @include('components.pelaporan.data-dummy', ['role' => 'pengelola', 'jenis' => 'daftar'])
@endsection
