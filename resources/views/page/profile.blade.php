@extends('layouts.app')

@section('content')
<div class="container py-5 d-flex justify-content-center">
    <div class="card shadow-sm border-0 p-4" style="width: 100%; max-width: 600px;">
        <div class="text-center mb-4">
            <!-- Diubah dari profile.jpeg menjadi formal.jpeg -->
            <img src="{{ asset('images/formal.jpeg') }}" class="rounded-circle shadow-sm border" width="120" height="120" alt="Foto Profil" style="object-fit: cover;">
            <h4 class="fw-bold mt-3">Profile Mahasiswa</h4>
        </div>
        <hr class="text-muted">
        <div class="px-3">
            <div class="row mb-3"><div class="col-4 fw-bold text-secondary">Nama</div><div class="col-8">: {{ $mahasiswa['nama'] }}</div></div>
            <div class="row mb-3"><div class="col-4 fw-bold text-secondary">NIM</div><div class="col-8">: {{ $mahasiswa['nim'] }}</div></div>
            <div class="row mb-3"><div class="col-4 fw-bold text-secondary">Jurusan</div><div class="col-8">: {{ $mahasiswa['jurusan'] }}</div></div>
            <div class="row mb-3"><div class="col-4 fw-bold text-secondary">Email</div><div class="col-8">: {{ $mahasiswa['email'] }}</div></div>
        </div>
    </div>
</div>
@endsection