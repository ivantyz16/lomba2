@extends('layouts.app')

@section('title', 'Buat Laporan - DESA-SIRKULAR')
@section('page-title', 'Buat Laporan')
@section('page-description', 'Sampaikan kendala atau temuan agar dapat ditindaklanjuti oleh tim DESA-SIRKULAR.')


@section('content')
    @include('components.pelaporan.judul-halaman', [
        'roleLabel' => 'Pengelola',
        'judul' => 'Buat Laporan',
        'deskripsi' => 'Sampaikan kendala atau temuan agar dapat ditindaklanjuti oleh tim DESA-SIRKULAR.',
    ])
    @include('components.pelaporan.data-dummy', ['role' => 'pengelola', 'jenis' => 'formulir'])
@endsection
