@extends('layouts.school')
@section('title', 'Exam Subject Setup')
@section('content')
<div class="row text-start">
    <div class="col-12">
        <div class="card-modern">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-book-half me-2"></i>Subject Setup for Exams</h5>
                <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addMapModal"><i class="bi bi-plus-circle me-1"></i> Map Subject to Exam</button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Exam</th>
                                <th>Class</th>
                                <th>Subject</th>
                                <th>Max Marks</th>
                                <th>Passing Marks</th>
                                <th>Exam Date & Time</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($examSubjects as $es)
                            <tr>
                                <td class="fw-semibold">{{ $es->exam->name }}</td>
                                <td>{{ $es->schoolClass->name }}</td>
                                <td><span class="badge bg-secondary-subtle text-dark">{{ $es->subject->name }} ({{ $es->subject->code ?? '-' }})</span></td>
                                <td><strong>{{ $es->max_marks }}</strong></td>
                                <td><span class="text-danger fw-semibold">{{ $es->passing_marks }}</span></td>
                                <td>
                                    @if($es->exam_date)
                                        {{ $es->exam_date->format('d M, Y') }} 
                                        @if($es->start_time)
                                            <small class="text-muted">({{ date('g:i A', strtotime($es->start_time)) }} - {{ date('g:i A', strtotime($es->end_time)) }})</small>
                                        @endif
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editMapModal{{ $es->id }}"><i class="bi bi-pencil"></i></button>
                                        <form action="{{ route('school.exams.subject_setup.delete', $es->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this subject mapping?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No subject mapping found. Map subjects to schedule exams.</td>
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
<!-- Add Map Modal -->
<div class="modal fade" id="addMapModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 8px !important;">
            <div class="modal-header card-header-modern m-0 rounded-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Map Subject to Exam</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('school.exams.subject_setup.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4 text-start">
                    <div class="row g-3">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold" style="color: #475569;">Select Scheduled Exam <span class="text-danger">*</span></label>
                            <select name="exam_id" class="form-select form-control-modern bg-light" required>
                                <option value="">-- Choose Exam --</option>
                                @foreach($exams as $ex)
                                    <option value="{{ $ex->id }}">{{ $ex->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Select Class <span class="text-danger">*</span></label>
                            <select name="class_id" class="form-select form-control-modern bg-light" required>
                                <option value="">-- Choose Class --</option>
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}">{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Select Subject <span class="text-danger">*</span></label>
                            <select name="subject_id" class="form-select form-control-modern bg-light" required>
                                <option value="">-- Choose Subject --</option>
                                @foreach($subjects as $s)
                                    <option value="{{ $s->id }}">{{ $s->name }} ({{ $s->code ?? '-' }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Max Marks <span class="text-danger">*</span></label>
                            <input type="number" step="0.5" name="max_marks" class="form-control form-control-modern bg-light" value="100" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Passing Marks <span class="text-danger">*</span></label>
                            <input type="number" step="0.5" name="passing_marks" class="form-control form-control-modern bg-light" value="33" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold" style="color: #475569;">Exam Date</label>
                            <input type="date" name="exam_date" class="form-control form-control-modern bg-light">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Start Time</label>
                            <input type="time" name="start_time" class="form-control form-control-modern bg-light">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">End Time</label>
                            <input type="time" name="end_time" class="form-control form-control-modern bg-light">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top p-3">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-circle me-1"></i> Map Subject</button>
                </div>
            </form>
        </div>
    </div>
</div>

@foreach($examSubjects as $es)
<!-- Edit Map Modal -->
<div class="modal fade" id="editMapModal{{ $es->id }}" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-md modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 8px !important;">
            <div class="modal-header card-header-modern m-0 rounded-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Subject Mapping</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('school.exams.subject_setup.update', $es->id) }}" method="POST">
                @csrf
                <div class="modal-body p-4 text-start">
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Max Marks <span class="text-danger">*</span></label>
                            <input type="number" step="0.5" name="max_marks" class="form-control form-control-modern bg-light" value="{{ $es->max_marks }}" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Passing Marks <span class="text-danger">*</span></label>
                            <input type="number" step="0.5" name="passing_marks" class="form-control form-control-modern bg-light" value="{{ $es->passing_marks }}" required>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold" style="color: #475569;">Exam Date</label>
                            <input type="date" name="exam_date" class="form-control form-control-modern bg-light" value="{{ $es->exam_date ? $es->exam_date->format('Y-m-d') : '' }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Start Time</label>
                            <input type="time" name="start_time" class="form-control form-control-modern bg-light" value="{{ $es->start_time }}">
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">End Time</label>
                            <input type="time" name="end_time" class="form-control form-control-modern bg-light" value="{{ $es->end_time }}">
                        </div>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top p-3">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-check-circle me-1"></i> Update Mapping</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endforeach
@endsection
