@extends('layouts.petugas')

@section('title', 'Buat Laporan - DESA-SIRKULAR')
@section('page-title', 'Buat Laporan')
@section('page-description', 'Laporkan kendala penjemputan, pengiriman, atau kondisi di lapangan.')


@section('content')
    @include('components.pelaporan.judul-halaman', [
        'roleLabel' => 'Petugas',
        'judul' => 'Buat Laporan',
        'deskripsi' => 'Laporkan kendala penjemputan, pengiriman, atau kondisi di lapangan.',
    ])
    @include('components.pelaporan.data-dummy', ['role' => 'petugas', 'jenis' => 'formulir'])
@endsection
