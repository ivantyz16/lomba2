@extends('layouts.mitra')

@section('title', 'Pelaporan & Pengaduan - DESA-SIRKULAR')
@section('page-title', 'Pelaporan & Pengaduan')
@section('page-description', 'Laporkan kendala transaksi dan pantau perkembangan penanganannya.')
@section('page-subtitle', 'Laporkan kendala transaksi dan pantau perkembangan penanganannya.')

@section('content')
    @include('components.pelaporan.data-dummy', ['role' => 'mitra', 'jenis' => 'daftar'])
@endsection
