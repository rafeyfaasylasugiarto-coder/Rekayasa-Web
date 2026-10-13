@extends('layouts.app')

@section('title', 'Projects')

@section('content')
<div class="container flex-grow-1">
    <div class="row mb-4">
    <div class="col-12 text-center">
        <h3 class="fw-bold">Portofolio Project</h3>
        <p class="text-muted">Daftar Project yang pernah dikerjakan oleh Mahasiswa</p>
    </div>
</div>

<div class="row g-4">
    @foreach ($projects as $project)
    <div class="col-md-4">
        <div class="card shadow-sm border-0">
            <div class="card-header bg-white text-center py-4">
                <img src="{{ asset('images/' . $project->image) }}" alt="{{ $project->title }}"
                    style="height: 200px; object-fit: cover;"
                    class="card-img-top">
            </div>
            <div class="card-body text-center">
                <span
                    class="badge {{ $project->status == 'Selesai' ? 'bg-success' : 'bg-warning' }}">
                    {{ $project->status }}</span>
                <h5 class="card-title fw-bold">{{ $project->title }}</h5>
                <p class="text-muted card-text">{{ Str::limit($project->description, 50) }}</p>
            </div>
            <div class="card-footer bg-white border-0 pb-3">
                <div class="mb-2">
                    <small class="text-muted">Tech : {{ $project->teknologi }}</small>
                </div>
                <a href="{{ route('project.show', $project->id) }}" class="btn btn-primary w-100">Detail Project</a>
            </div>
        </div>
    </div>
        @endforeach
</div>

<div class="d-flex justify-content-center">
    {{ $projects->links('pagination::bootstrap-5') }}
</div>
@endsection