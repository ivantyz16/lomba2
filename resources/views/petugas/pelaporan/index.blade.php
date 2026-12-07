@extends('layouts.petugas')

@section('title', 'Pelaporan & Pengaduan - DESA-SIRKULAR')
@section('page-title', 'Pelaporan & Pengaduan')
@section('page-description', 'Catat kendala lapangan dan pantau tindak lanjut laporan Anda.')


@section('content')
    @include('components.pelaporan.judul-halaman', [
        'roleLabel' => 'Petugas',
        'judul' => 'Pelaporan & Pengaduan',
        'deskripsi' => 'Catat kendala lapangan dan pantau tindak lanjut laporan Anda.',
    ])
    @include('components.pelaporan.data-dummy', ['role' => 'petugas', 'jenis' => 'daftar'])
@endsection
