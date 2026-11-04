@extends('admin.template')

@section('content')
<div class="container-fluid px-3">
    <div class="card shadow-sm border-0 rounded-4">
        <div class="card-body p-4">
            <h4 class="fw-bold mb-4">Edit Project</h4>

            <form action="{{ route('projects.update', $project->id) }}" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')

                <div class="row">
                    <!-- Nama Project -->
                    <div class="col-md-6 mb-3">
                        <label for="title" class="form-label fw-semibold">Nama Project</label>
                        <input type="text" name="title" id="title" class="form-control" value="{{ old('title', $project->title) }}" required>
                    </div>

                    <!-- Teknologi -->
                    <div class="col-md-6 mb-3">
                        <label for="teknologi" class="form-label fw-semibold">Teknologi</label>
                        <input type="text" name="teknologi" id="teknologi" class="form-control" value="{{ old('teknologi', $project->teknologi) }}" required>
                    </div>
                </div>

                <div class="row">
                    <!-- Status (Panjangnya sudah dibatasi pakai col-md-6 jadi setengah halaman) -->
                    <div class="col-md-6 mb-3">
                        <label for="status" class="form-label fw-semibold">Status</label>
                        <select name="status" id="status" class="form-select" required>
                            <option value="" disabled>Pilih Status</option>
                            <option value="Active" {{ old('status', $project->status) == 'Active' ? 'selected' : '' }}>Active</option>
                            <option value="In Progress" {{ old('status', $project->status) == 'In Progress' ? 'selected' : '' }}>In Progress</option>
                            <option value="Archived" {{ old('status', $project->status) == 'Archived' ? 'selected' : '' }}>Archived</option>
                        </select>
                    </div>

                    <!-- Image -->
                    <div class="col-md-6 mb-3">
                        <label for="image" class="form-label fw-semibold">Image</label>
                        <input type="file" name="image" id="image" class="form-control">
                        
                        @if (!empty($project->image) && file_exists(public_path('image/' . $project->image)))
                            <div class="mt-2">
                                <img src="{{ asset('image/' . $project->image) }}" class="img-thumbnail" style="width: 80px; height: 50px; object-fit: cover;">
                            </div>
                        @endif
                    </div>

                <!-- Description -->
                <div class="mb-3">
                    <label for="description" class="form-label fw-semibold">Description</label>
                    <textarea name="description" id="description" rows="4" class="form-control" required>{{ old('description', $project->description) }}</textarea>
                </div>

                <!-- Tombol Aksi -->
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-4">Ubah</button>
                    <a href="{{ route('projects.index') }}" class="btn btn-danger px-4">Batal</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection