@extends('layouts.school')

@section('title', 'Homework Review & Grading - School ERP')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Filter Card -->
    <div class="col-12">
        <div class="card-modern">
            <h5 class="fw-bold text-dark mb-4"><i class="bi bi-star-half text-primary me-2"></i>Review & Grade Submissions</h5>
            <form action="{{ route('school.homework.review') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">CLASS</label>
                    <select name="class_id" id="rev_class_id" class="form-select form-control-modern">
                        <option value="" disabled selected>Choose Class...</option>
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}" {{ $classId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">SECTION</label>
                    <select name="section_id" id="rev_section_id" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="" disabled selected>Choose Section...</option>
                        @foreach($sections as $s)
                            <option value="{{ $s->id }}" {{ $sectionId == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-muted small fw-bold">SELECT HOMEWORK</label>
                    <select name="homework_id" id="rev_homework_id" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="" disabled selected>Choose Homework...</option>
                        @foreach($homeworks as $hw)
                            <option value="{{ $hw->id }}" {{ $homeworkId == $hw->id ? 'selected' : '' }}>
                                {{ $hw->title }} (Max Marks: {{ number_format($hw->marks, 1) }})
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 py-2"><i class="bi bi-arrow-clockwise me-2"></i>Reload</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Submissions List -->
    @if($homeworkId)
        <div class="col-12">
            <div class="card-modern p-0 overflow-hidden">
                <div class="p-4 bg-white border-bottom border-light">
                    <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-check2-square text-primary me-2"></i>Submitted Work Entries</h5>
                </div>
                <div class="table-responsive-modern">
                    <table class="table table-modern align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4">Student</th>
                                <th>Submitted Date</th>
                                <th>Submission Notes</th>
                                <th>Attachments</th>
                                <th>Status</th>
                                <th>Grade/Marks</th>
                                <th class="text-end pe-4">Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($submissions as $sub)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark">{{ $sub->student->name }}</div>
                                        <div class="text-muted small">Roll No: {{ $sub->student->currentAcademic->roll_no ?? '-' }} | Adm No: {{ $sub->student->admission_no }}</div>
                                    </td>
                                    <td class="small text-muted">{{ $sub->submission_date->format('d M, Y h:i A') }}</td>
                                    <td>
                                        <p class="text-muted small mb-0 text-truncate" style="max-width: 200px;" title="{{ $sub->description }}">
                                            {{ $sub->description ?? 'No text description.' }}
                                        </p>
                                    </td>
                                    <td>
                                        @if($sub->attachments->count() > 0)
                                            <div class="d-flex gap-1">
                                                @foreach($sub->attachments as $attach)
                                                    @php
                                                        $icon = 'bi-file-earmark';
                                                        $color = 'text-secondary';
                                                        if($attach->file_type == 'pdf') { $icon = 'bi-filetype-pdf'; $color = 'text-danger'; }
                                                        elseif($attach->file_type == 'image') { $icon = 'bi-image'; $color = 'text-success'; }
                                                        elseif($attach->file_type == 'video') { $icon = 'bi-file-play'; $color = 'text-info'; }
                                                    @endphp
                                                    <a href="{{ asset($attach->file_path) }}" target="_blank" class="text-decoration-none" title="{{ $attach->file_name }}">
                                                        <i class="bi {{ $icon }} {{ $color }} fs-5"></i>
                                                    </a>
                                                @endforeach
                                            </div>
                                        @else
                                            <span class="text-muted small">None</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($sub->status == 'reviewed')
                                            <span class="badge bg-success text-white px-3 py-1.5">Reviewed</span>
                                        @elseif($sub->status == 'late')
                                            <span class="badge bg-warning text-dark border-warning border px-3 py-1.5">Late</span>
                                        @else
                                            <span class="badge bg-info text-white px-3 py-1.5">Submitted</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if($sub->review)
                                            <span class="fw-bold text-success fs-6">{{ number_format($sub->review->marks_obtained, 1) }}</span>
                                            <span class="text-muted small">/ {{ number_format($sub->homework->marks, 1) }}</span>
                                        @else
                                            <span class="text-muted small">Pending Grading</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        <!-- Grade Button Trigger -->
                                        <button class="btn btn-primary btn-sm px-3" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#gradeModal{{ $sub->id }}">
                                            <i class="bi bi-award-fill me-1"></i> {{ $sub->review ? 'Re-Grade' : 'Grade Work' }}
                                        </button>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-muted fs-4 mb-2"><i class="bi bi-folder-x"></i></div>
                                        <div>No student submissions found for this homework assignment.</div>
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    @else
        <div class="col-12 text-center py-5 border rounded-2 bg-light">
            <i class="bi bi-clipboard-data text-muted display-4 mb-3 d-block"></i>
            <h5 class="fw-bold text-dark">No Homework Assignment Selected</h5>
            <p class="text-muted small">Select a Class, Section, and specific Homework Assignment to grade student work.</p>
        </div>
    @endif
</div>
@endsection

@section('modals')
    @if($homeworkId)
        @foreach($submissions as $sub)
            <!-- Grading Modal -->
            <div class="modal fade text-start" id="gradeModal{{ $sub->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-dark text-white">
                            <h5 class="modal-title fw-bold"><i class="bi bi-award me-2"></i>Grade Homework Submission</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('school.homework.review.store') }}" method="POST">
                            @csrf
                            <input type="hidden" name="homework_submission_id" value="{{ $sub->id }}">
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label text-muted small fw-bold">STUDENT</label>
                                    <input type="text" class="form-control" value="{{ $sub->student->name }}" disabled>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label text-muted small fw-bold font-monospace">MAXIMUM MARKS ALLOWED: {{ number_format($sub->homework->marks, 1) }}</label>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label text-muted small fw-bold">MARKS OBTAINED <span class="text-danger">*</span></label>
                                    <input type="number" name="marks_obtained" step="0.1" min="0" max="{{ $sub->homework->marks }}" class="form-control form-control-modern" value="{{ $sub->review ? $sub->review->marks_obtained : '' }}" placeholder="Enter marks (e.g. 8.5)" required>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label text-muted small fw-bold">TEACHER REMARKS / FEEDBACK</label>
                                    <textarea name="remarks" class="form-control form-control-modern" rows="4" placeholder="Good effort! Keep it up.">{{ $sub->review ? $sub->review->remarks : '' }}</textarea>
                                </div>
                            </div>
                            <div class="modal-footer bg-light">
                                <button type="button" class="btn btn-secondary border bg-white text-dark py-2 px-4" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary py-2 px-4"><i class="bi bi-check-circle-fill me-2"></i>Submit Grade</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const classSelect = document.getElementById('rev_class_id');
    const sectionSelect = document.getElementById('rev_section_id');
    const homeworkSelect = document.getElementById('rev_homework_id');

    if(classSelect) {
        classSelect.addEventListener('change', function() {
            const classId = this.value;
            sectionSelect.innerHTML = '<option value="" disabled selected>Choose Section...</option>';
            if (homeworkSelect) {
                homeworkSelect.innerHTML = '<option value="" disabled selected>Choose Homework...</option>';
            }
            
            if(classId) {
                fetch(`{{ route('school.ajax.get_sections') }}?class_id=${classId}`)
                    .then(response => response.json())
                    .then(data => {
                        data.forEach(sec => {
                            const option = document.createElement('option');
                            option.value = sec.id;
                            option.textContent = sec.name;
                            sectionSelect.appendChild(option);
                        });
                    })
                    .catch(err => console.error('Error fetching sections:', err));
            }
        });
    }
});
</script>
@endsection
