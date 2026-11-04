@extends('layouts.app')

@section('content')
<div class="container py-4 flex-grow-1">
    <div class="mb-3">
        <a href="{{ route('projects') }}" class="btn btn-danger btn-sm px-3">Kembali</a>
    </div>
    <div class="card shadow-sm border-0 p-4">
        <div class="row g-4 align-items-center">
            <div class="col-md-5 text-center">
                @php
                    // Mendeteksi apakah key pakai 'images' atau 'image'
                    $img = $project['images'] ?? $project['image'] ?? 'default.jpg';
                    // Memastikan folder 'images/' terpanggil dengan benar
                    $imgSrc = Str::startsWith($img, 'images/') ? $img : 'images/' . $img;
                @endphp
                <img src="{{ asset($imgSrc) }}" class="img-fluid rounded shadow-sm" alt="{{ $project['title'] ?? 'Project' }}" style="max-height: 300px; object-fit: cover;">
            </div>
            <div class="col-md-7">
                <h3 class="fw-bold text-dark mb-3">{{ $project['title'] ?? '' }}</h3>
                <p class="text-muted">{{ $project['full_description'] ?? $project['description'] ?? 'Tidak ada deskripsi.' }}</p>
                <p class="mt-3"><strong>Tech:</strong> {{ $project['teknologi'] ?? $project['tech'] ?? '-' }}</p>
            </div>
        </div>
    </div>
</div>
@endsection