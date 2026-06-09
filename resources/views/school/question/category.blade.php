@extends('layouts.school')

@section('title', 'Doubt Categories - School ERP')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Add Category Form -->
    <div class="col-md-4">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <h5 class="fw-bold text-dark mb-4"><i class="bi bi-folder-plus text-primary me-2"></i>Add Doubt Category</h5>
            <form action="{{ route('school.question.category') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-12">
                    <label class="form-label text-muted small fw-bold">CATEGORY NAME</label>
                    <input type="text" name="name" class="form-control form-control-modern" placeholder="e.g. Science Doubts, General Math, English Grammar" required>
                </div>
                <div class="col-12 mt-4">
                    <button type="submit" class="btn btn-primary w-100 py-2.5 fw-bold"><i class="bi bi-check-lg me-2"></i>Save Category</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Category List Table -->
    <div class="col-md-8">
        <div class="card-modern p-0 overflow-hidden shadow-sm border-0 bg-white" style="border-radius: 12px;">
            <div class="p-4 border-bottom bg-white d-flex align-items-center justify-content-between">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-folder text-primary me-2"></i>Doubt Categories</h5>
                <span class="badge bg-light text-dark border px-3 py-2 fw-normal">{{ count($categories) }} Categories</span>
            </div>
            
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4" style="width: 80px;">#</th>
                            <th>Category Name</th>
                            <th>Total Doubts</th>
                            <th class="text-end pe-4" style="width: 150px;">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($categories as $index => $cat)
                            <tr>
                                <td class="ps-4 fw-bold text-dark">{{ $index + 1 }}</td>
                                <td class="fw-bold text-dark">{{ $cat->name }}</td>
                                <td>
                                    <span class="badge bg-light text-primary border border-primary-subtle px-2.5 py-1.5">{{ $cat->questions_count }} Doubts</span>
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex align-items-center justify-content-end gap-2">
                                        <form action="{{ route('school.question.category.delete', $cat->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this category?')">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm bg-light border text-danger">
                                                <i class="bi bi-trash"></i> Delete
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5">
                                    <div class="text-muted fs-3 mb-2"><i class="bi bi-folder-x"></i></div>
                                    <h6 class="fw-semibold text-secondary">No categories created yet.</h6>
                                    <p class="text-muted small mb-0">Create doubt categories to help students categorize their questions under Question Bank.</p>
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
