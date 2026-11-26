@extends('admin.template')

@section('content')
<div class="container-fluid px-3">
    <!-- Header Title & Tombol Aksi (Tambah & Cetak PDF) -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h3 class="fw-bold text-dark mb-1">Data Projects</h3>
            <p class="text-muted small mb-0">Kelola daftar project portfolio web kamu di sini.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="{{ route('admin.pdf') }}" target="_blank" class="btn btn-danger fw-semibold px-3 shadow-sm">
                <i class="fas fa-file-pdf me-1"></i> Cetak PDF
            </a>
            <a href="{{ route('projects.create') }}" class="btn btn-primary fw-semibold px-3 shadow-sm">
                + Tambah Project
            </a>
        </div>
    </div>

    <!-- Alert Success -->
    @if (session('success'))
        <div class="alert alert-success alert-dismissible fade show shadow-sm" role="alert">
            {{ session('success') }}
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    @endif

    <!-- Card Pembungkus Tabel -->
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4">
            
            <!-- Form Search Input Manual -->
            <div class="row mb-4">
                <div class="col-md-5">
                    <form action="{{ route('projects.index') }}" method="GET" class="d-flex gap-2">
                        <input type="text" name="search" class="form-control" placeholder="Cari title, teknologi, atau deskripsi..." value="{{ request('search') }}">
                        <button type="submit" class="btn btn-secondary px-3">Cari</button>
                        @if(request('search'))
                            <a href="{{ route('projects.index') }}" class="btn btn-outline-danger">Reset</a>
                        @endif
                    </form>
                </div>
            </div>

            <!-- Tabel Data -->
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle mb-0" id="tabel_project">
                    <thead class="table-light text-center">
                        <tr>
                            <th width="5%">No</th>
                            <th width="12%">Image</th>
                            <th width="20%">Title</th>
                            <th width="15%">Teknologi</th>
                            <th width="28%">Description</th>
                            <th width="10%">Status</th>
                            <th width="10%">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse ($projects as $project)
                        <tr>
                            <td class="text-center fw-semibold text-secondary">{{ $loop->iteration }}</td>
                            <td class="text-center">
                                @if ($project->image)
                                    <img src="{{ asset('images/' . $project->image) }}" class="img-thumbnail rounded shadow-sm" style="width: 75px; height: 50px; object-fit: cover;">
                                @else
                                    <span class="badge bg-light text-muted border">No Image</span>
                                @endif
                            </td>
                            <td class="fw-bold text-dark">{{ $project->title }}</td>
                            <td>
                                <span class="badge bg-secondary bg-opacity-10 text-secondary border px-2 py-1">{{ $project->teknologi }}</span>
                            </td>
                            <td class="text-muted small">{{ Str::limit($project->description, 60) }}</td>
                            <td class="text-center">
                                <span class="badge {{ $project->status == 'Selesai' ? 'bg-success' : 'bg-warning text-dark' }} px-2 py-1">
                                    {{ $project->status }}
                                </span>
                            </td>
                            <td class="text-center">
                                <div class="d-flex justify-content-center gap-1">
                                    <a href="{{ route('projects.edit', $project->id) }}" class="btn btn-sm btn-warning text-white fw-bold px-2 py-1 shadow-sm">
                                        Edit
                                    </a>
                                    <form action="{{ route('projects.destroy', $project->id) }}" method="POST" class="d-inline">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-danger fw-bold px-2 py-1 shadow-sm" onclick="return confirm('Apakah Anda yakin ingin menghapus project ini?')">
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="7" class="text-center text-muted py-4">Tidak ada data project yang ditemukan.</td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>

        </div>
    </div>
</div>
@endsection