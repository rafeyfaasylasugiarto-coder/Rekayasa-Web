@extends('layouts.app')

@section('title', 'Profile - UNPAM')

@section('content')
<!-- Memanggil Header / Navbar secara eksplisit di halaman Profile -->
@include('partials.header')

<div class="container flex-grow-1 my-4">
    <div class="row justify-content-center">
        <div class="col-md-6">
            <div class="card shadow-sm">
                <div class="card-header bg-white text-center py-4">
                    <div class="d-flex justify-content-center mb-3">
                        <img src="https://ui-avatars.com/api/?name={{ urlencode($mahasiswa['nama']) }}&size=120&background=random&color=fff" 
                            alt="Foto Profile" 
                            style="width: 120px; height: 120px; object-fit: cover;" 
                            class="rounded-circle img-thumbnail shadow-sm">
                    </div>
                    <h5 class="card-title mb-0">Profile Mahasiswa</h5>
                </div>
                <div class="card-body text-center">
                    <p><strong>Nama: </strong> {{ $mahasiswa['nama'] }}</p>
                    <p><strong>NIM: </strong> {{ $mahasiswa['nim'] }}</p>
                    <p><strong>Jurusan: </strong> {{ $mahasiswa['jurusan'] }}</p>
                    <p><strong>Kampus: </strong> {{ $mahasiswa['kampus'] }}</p>
                    <p><strong>Email: </strong> {{ $mahasiswa['email'] }}</p>
                    <p><strong>Status: </strong> {{ $mahasiswa['status'] }}</p>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection