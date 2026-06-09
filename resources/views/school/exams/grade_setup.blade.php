@extends('layouts.school')
@section('title', 'Grade Setup')
@section('content')
<div class="row">
    <div class="col-lg-4">
        <div class="card-modern mb-4">
            <div class="card-header-modern">
                <h5 class="mb-0"><i class="bi bi-plus-circle-fill me-2"></i>Create Grade Rule</h5>
            </div>
            <form action="{{ route('school.exams.grade_setup.store') }}" method="POST">
                @csrf
                <div class="card-body p-4 text-start">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color: #475569;">Grade Name <span class="text-danger">*</span></label>
                        <input type="text" name="grade_name" class="form-control form-control-modern bg-light" placeholder="e.g. A1, B2, Fail" required>
                    </div>
                    <div class="row g-2 mb-3">
                        <div class="col-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Min Percentage <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="min_mark" class="form-control form-control-modern bg-light" placeholder="0" required>
                        </div>
                        <div class="col-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Max Percentage <span class="text-danger">*</span></label>
                            <input type="number" step="0.01" name="max_mark" class="form-control form-control-modern bg-light" placeholder="100" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color: #475569;">Grade Point <span class="text-danger">*</span></label>
                        <input type="number" step="0.1" name="grade_point" class="form-control form-control-modern bg-light" placeholder="e.g. 10.0, 8.0" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color: #475569;">Remarks / Remarks</label>
                        <input type="text" name="remarks" class="form-control form-control-modern bg-light" placeholder="e.g. Outstanding, Pass">
                    </div>
                </div>
                <div class="card-footer bg-light border-top p-3 d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save me-1"></i> Save Grade</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-8">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="mb-0"><i class="bi bi-list-stars me-2"></i>CBSE Grading Scale Setup</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Grade</th>
                                <th>Min Pct</th>
                                <th>Max Pct</th>
                                <th>Grade Point</th>
                                <th>Remarks</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($grades as $grade)
                            <tr>
                                <td class="fw-bold fs-5 text-primary">{{ $grade->grade_name }}</td>
                                <td>{{ $grade->min_mark }}%</td>
                                <td>{{ $grade->max_mark }}%</td>
                                <td><span class="badge bg-primary px-3 py-1.5 fs-6">{{ $grade->grade_point }}</span></td>
                                <td>{{ $grade->remarks ?? '-' }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editGradeModal{{ $grade->id }}"><i class="bi bi-pencil"></i></button>
                                        <form action="{{ route('school.exams.grade_setup.delete', $grade->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this grade mapping?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <!-- Edit Grade Modal -->
                            <div class="modal fade" id="editGradeModal{{ $grade->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-md modal-dialog-centered">
                                    <div class="modal-content border-0 shadow-lg" style="border-radius: 8px !important;">
                                        <div class="modal-header card-header-modern m-0 rounded-0">
                                            <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Grade Mapping</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('school.exams.grade_setup.update', $grade->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-body p-4">
                                                <div class="mb-3 text-start">
                                                    <label class="form-label fw-semibold" style="color: #475569;">Grade Name <span class="text-danger">*</span></label>
                                                    <input type="text" name="grade_name" class="form-control form-control-modern bg-light" value="{{ $grade->grade_name }}" required>
                                                </div>
                                                <div class="row g-2 mb-3 text-start">
                                                    <div class="col-6">
                                                        <label class="form-label fw-semibold" style="color: #475569;">Min Percentage <span class="text-danger">*</span></label>
                                                        <input type="number" step="0.01" name="min_mark" class="form-control form-control-modern bg-light" value="{{ $grade->min_mark }}" required>
                                                    </div>
                                                    <div class="col-6">
                                                        <label class="form-label fw-semibold" style="color: #475569;">Max Percentage <span class="text-danger">*</span></label>
                                                        <input type="number" step="0.01" name="max_mark" class="form-control form-control-modern bg-light" value="{{ $grade->max_mark }}" required>
                                                    </div>
                                                </div>
                                                <div class="mb-3 text-start">
                                                    <label class="form-label fw-semibold" style="color: #475569;">Grade Point <span class="text-danger">*</span></label>
                                                    <input type="number" step="0.1" name="grade_point" class="form-control form-control-modern bg-light" value="{{ $grade->grade_point }}" required>
                                                </div>
                                                <div class="mb-3 text-start">
                                                    <label class="form-label fw-semibold" style="color: #475569;">Remarks / Remarks</label>
                                                    <input type="text" name="remarks" class="form-control form-control-modern bg-light" value="{{ $grade->remarks }}">
                                                </div>
                                            </div>
                                            <div class="modal-footer bg-light border-top p-3">
                                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-circle me-1"></i> Update Grade</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No grade mappings configured.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
