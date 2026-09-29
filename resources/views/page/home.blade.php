@extends('layouts.app')

@section('title', 'Home - Prodi SI UNPAM')

@section('content')
<div class="container my-5 text-center">
    <h2 class="text-primary fw-bold">Selamat Datang</h2>
    <p class="text-muted">Ini adalah halaman utama project web profile prodi SI UNPAM</p>
    <a href="{{ url('/profile') }}" class="btn btn-success mt-2">Lihat Detail</a>
</div>
@endsection