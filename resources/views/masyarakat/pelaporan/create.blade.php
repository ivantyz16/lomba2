@extends('layouts.app')

@section('title', 'Buat Laporan - DESA-SIRKULAR')
@section('page-title', 'Buat Laporan')
@section('page-description', 'Laporkan kendala setoran, penjemputan, saldo, atau layanan lainnya.')


@section('content')
    @include('components.pelaporan.judul-halaman', [
        'roleLabel' => 'Masyarakat',
        'judul' => 'Buat Laporan',
        'deskripsi' => 'Laporkan kendala setoran, penjemputan, saldo, atau layanan lainnya.',
    ])
    @include('components.pelaporan.data-dummy', ['role' => 'masyarakat', 'jenis' => 'formulir'])
@endsection
