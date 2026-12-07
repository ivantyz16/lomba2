@extends('layouts.mitra')

@section('title', 'Buat Laporan - DESA-SIRKULAR')
@section('page-title', 'Buat Laporan')
@section('page-description', 'Sampaikan laporan terkait pembelian, pengiriman, atau kerja sama mitra.')
@section('page-subtitle', 'Sampaikan laporan terkait pembelian, pengiriman, atau kerja sama mitra.')

@section('content')
    @include('components.pelaporan.data-dummy', ['role' => 'mitra', 'jenis' => 'formulir'])
@endsection
