@extends('layouts.user')

@section('title', 'Akses Ditolak - Rental Mobil')

@section('content')
<div class="container py-5 text-center">
    <h1 class="display-1 fw-bold">403</h1>
    <p class="fs-3"> <span class="text-danger">Akses Ditolak!</span> Anda tidak memiliki izin untuk mengakses halaman ini.</p>
    <p class="lead">
        Silakan hubungi administrator jika Anda yakin ini adalah kesalahan.
    </p>
    <p class="mb-4">
        {{ $exception->getMessage() ?: 'Anda tidak memiliki izin.' }}
    </p>
    <a href="{{ route('user.beranda') }}" class="btn btn-primary rounded-pill py-2 px-4">Kembali ke Beranda</a>
@endsection