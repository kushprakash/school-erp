@extends('layouts.school')

@section('title', 'Video Categories - School ERP')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Add Category Form -->
    <div class="col-md-4">
        <div class="card-modern">
            <h5 class="fw-bold text-dark mb-4"><i class="bi bi-folder-plus text-primary me-2"></i>Add Video Category</h5>
            <form action="{{ route('school.video.category.store') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-12">
                    <label class="form-label text-muted small fw-bold">CATEGORY NAME</label>
                    <input type="text" name="name" class="form-control form-control-modern" placeholder="e.g. Physics Lectures, Mathematics" required>
                </div>
                <div class="col-12">
                    <label class="form-label text-muted small fw-bold">DESCRIPTION</label>
                    <textarea name="description" class="form-control form-control-modern" rows="3" placeholder="Category description..."></textarea>
                </div>
                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary w-100 py-2.5 fw-bold"><i class="bi bi-check-lg me-2"></i>Save Category</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Category List Table -->
    <div class="col-md-8">
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-4 border-bottom bg-white d-flex align-items-center justify-content-between">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-folder text-primary me-2"></i>Video Categories</h5>
                <span class="badge bg-light text-dark border px-3 py-2 fw-normal">{{ count($categories) }} Categories</span>
            </div>
            
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 80px;">#</th>
                            <th>Category Name</th>
                            <th>Description</th>
                            <th class="text-end pe-4" style="width: 150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $index => $cat)
                            <tr>
                                <td class="ps-4 fw-bold text-dark">{{ $index + 1 }}</td>
                                <td class="fw-bold text-dark">{{ $cat->name }}</td>
                                <td class="text-secondary small">{{ $cat->description ?: '-' }}</td>
                                <td class="text-end pe-4">
                                    <div class="d-flex align-items-center justify-content-end gap-2">
                                        <button class="btn btn-outline-primary btn-sm bg-light border text-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $cat->id }}">
                                            <i class="bi bi-pencil"></i>
                                        </button>
                                        <form action="{{ route('school.video.category.delete', $cat->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this category?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm bg-light border text-danger">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div class="text-muted fs-4 mb-2"><i class="bi bi-folder-x"></i></div>
                                    <div class="text-secondary">No categories created yet.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('modals')
<!-- Edit Modals -->
@foreach($categories as $cat)
    <div class="modal fade text-start" id="editModal{{ $cat->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $cat->id }}" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title fw-bold" id="editModalLabel{{ $cat->id }}"><i class="bi bi-pencil-square me-2"></i>Edit Video Category</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('school.video.category.update', $cat->id) }}" method="POST">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">CATEGORY NAME</label>
                            <input type="text" name="name" class="form-control form-control-modern" value="{{ $cat->name }}" required>
                        </div>
                        <div class="mb-3">
                            <label class="form-label text-muted small fw-bold">DESCRIPTION</label>
                            <textarea name="description" class="form-control form-control-modern" rows="3">{{ $cat->description }}</textarea>
                        </div>
                    </div>
                    <div class="modal-footer border-top bg-light p-3">
                        <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary px-4 fw-bold">Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach
@endsection
