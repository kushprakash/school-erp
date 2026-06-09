@extends('layouts.school')
@section('title', 'Exam Setup')
@section('content')
<div class="row text-start">
    <div class="col-12">
        <div class="card-modern">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-calendar-check me-2"></i>Academic Exam Setup</h5>
                <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addExamModal"><i class="bi bi-plus-circle me-1"></i> Schedule Exam</button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Exam Name</th>
                                <th>Exam Date</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($exams as $exam)
                            <tr>
                                <td class="fw-semibold">{{ $exam->name }}</td>
                                <td>{{ $exam->exam_date->format('d M, Y') }}</td>
                                <td>
                                    @if($exam->status === 'active')
                                        <span class="badge bg-success-subtle text-success border border-success px-3 py-1.5 rounded-pill">Active</span>
                                    @elseif($exam->status === 'completed')
                                        <span class="badge bg-primary-subtle text-primary border border-primary px-3 py-1.5 rounded-pill">Completed</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger px-3 py-1.5 rounded-pill">Cancelled</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editExamModal{{ $exam->id }}"><i class="bi bi-pencil"></i></button>
                                        <form action="{{ route('school.exams.setup.delete', $exam->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this exam? This will delete all associated subjects and marks.');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">No exams scheduled yet. Click "Schedule Exam" to get started.</td>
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

@section('modals')
<!-- Add Exam Modal -->
<div class="modal fade" id="addExamModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 8px !important;">
            <div class="modal-header card-header-modern m-0 rounded-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Schedule New Exam</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('school.exams.setup.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4 text-start">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color: #475569;">Exam Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control form-control-modern bg-light" placeholder="e.g. Mid Term / Term 1" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color: #475569;">Exam Date <span class="text-danger">*</span></label>
                        <input type="date" name="exam_date" class="form-control form-control-modern bg-light" value="{{ date('Y-m-d') }}" required>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top p-3">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-plus-circle me-1"></i> Schedule</button>
                </div>
            </form>
        </div>
    </div>
</div>

@foreach($exams as $exam)
<!-- Edit Exam Modal -->
<div class="modal fade" id="editExamModal{{ $exam->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 8px !important;">
            <div class="modal-header card-header-modern m-0 rounded-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Exam Schedule</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('school.exams.setup.update', $exam->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4 text-start">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color: #475569;">Exam Name <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control form-control-modern bg-light" value="{{ $exam->name }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color: #475569;">Exam Date <span class="text-danger">*</span></label>
                        <input type="date" name="exam_date" class="form-control form-control-modern bg-light" value="{{ $exam->exam_date->format('Y-m-d') }}" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color: #475569;">Status <span class="text-danger">*</span></label>
                        <select name="status" class="form-select form-control-modern bg-light" required>
                            <option value="active" {{ $exam->status === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="completed" {{ $exam->status === 'completed' ? 'selected' : '' }}>Completed</option>
                            <option value="cancelled" {{ $exam->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top p-3">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-circle me-1"></i> Update Exam</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection
