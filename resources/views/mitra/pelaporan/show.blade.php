@extends('layouts.mitra')

@section('title', 'Detail Laporan - DESA-SIRKULAR')
@section('page-title', 'Detail Laporan')
@section('page-description', 'Periksa detail laporan dan riwayat penanganannya.')
@section('page-subtitle', 'Periksa detail laporan dan riwayat penanganannya.')

@section('content')
    @include('components.pelaporan.data-dummy', ['role' => 'mitra', 'jenis' => 'detail', 'nomor' => request()->route('nomor') ?? 'LP-2026-0014'])
@endsection
