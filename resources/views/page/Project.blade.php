@extends('layouts.app')

@section('title', 'Projects')

@section('content')
<div class="container flex-grow-1 py-4">
    <div class="row mb-4">
        <div class="col-12 text-center">
            <h3 class="fw-bold">Portofolio Project</h3>
            <p class="text-muted">Daftar Project yang pernah dikerjakan oleh Mahasiswa</p>
        </div>
    </div>

    <div class="row g-4">
        @foreach ($projects as $project)
        <div class="col-md-4">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header bg-white text-center py-4">
                    <!-- Menggabungkan folder 'images/' dengan nama file dari database ($project->image) -->
                    <img src="{{ asset('images/' . $project->image) }}" alt="{{ $project->title }}"
                        style="height: 200px; object-fit: cover;"
                        class="card-img-top img-fluid">
                </div>
                <div class="card-body text-center">
                    <!-- Pengecekan status menggunakan object -->
                    <span class="badge {{ strtolower($project->status) == 'selesai' ? 'bg-success' : 'bg-warning text-dark' }}">
                        {{ ucfirst($project->status) }}
                    </span>
                    <h5 class="card-title fw-bold mt-2">{{ $project->title }}</h5>
                    <p class="text-muted card-text">{{ Str::limit($project->description, 50) }}</p>
                </div>
                <div class="card-footer bg-white border-0 pb-3 text-center">
                    <div class="mb-2">
                        <!-- Menyesuaikan dengan kolom 'teknologi' di database -->
                        <small class="text-muted">Tech : {{ $project->teknologi }}</small>
                    </div>
                    <a href="{{ route('project.detail', $project->id) }}" class="btn btn-primary w-100">Detail Project</a>
                </div>
            </div>
        </div>
        @endforeach
    </div>

    <!-- Pagination -->
    <div class="d-flex justify-content-center mt-4">
        {{ $projects->links('pagination::bootstrap-5') }}
    </div>
</div>
@endsection