@extends('layouts.school')

@section('title', 'Homework Submissions - School ERP')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Filter Card -->
    <div class="col-12">
        <div class="card-modern">
            <h5 class="fw-bold text-dark mb-4"><i class="bi bi-filter-left text-primary me-2"></i>Select Homework Assignment</h5>
            <form id="filterForm" action="{{ route('school.homework.submission') }}" method="POST" class="row g-3">
                @csrf
            <div class="col-md-4">
                    <label class="form-label text-muted small fw-bold">CLASS</label>
                    <select name="class_id" id="sub_class_id" class="form-select form-control-modern">
                        <option value="" disabled selected>Choose Class...</option>
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}" {{ $classId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-muted small fw-bold">SECTION</label>
                    <select name="section_id" id="sub_section_id" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="" disabled selected>Choose Section...</option>
                        @foreach($sections as $s)
                            <option value="{{ $s->id }}" {{ $sectionId == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-muted small fw-bold">SELECT ASSIGNED HOMEWORK</label>
                    <select name="homework_id" id="sub_homework_id" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="" disabled selected>Choose Homework...</option>
                        @foreach($homeworks as $hw)
                            <option value="{{ $hw->id }}" {{ $homeworkId == $hw->id ? 'selected' : '' }}>
                                {{ $hw->title }} (Due: {{ $hw->submission_date->format('d M, Y') }})
                            </option>
                        @endforeach
                    </select>
                </div>
            </form>
        </div>
    </div>

    <!-- Details and Student Grid -->
    @if($selectedHomework)
        <!-- Homework Info Banner -->
        <div class="col-12">
            <div class="card-modern bg-white border-start border-primary border-4 p-4">
                <div class="row align-items-center">
                    <div class="col-md-8">
                        <h4 class="fw-bold text-dark mb-1">{{ $selectedHomework->title }}</h4>
                        <div class="text-muted small">
                            <span class="me-3"><i class="bi bi-book-half me-1"></i> Subject: <strong>{{ $selectedHomework->subject->name ?? '-' }}</strong></span>
                            <span class="me-3"><i class="bi bi-calendar-check me-1"></i> Assigned: <strong>{{ $selectedHomework->homework_date->format('d M, Y') }}</strong></span>
                            <span class="me-3"><i class="bi bi-calendar-x me-1"></i> Due Date: <strong class="text-danger">{{ $selectedHomework->submission_date->format('d M, Y') }}</strong></span>
                            <span><i class="bi bi-patch-check me-1"></i> Max Marks: <strong>{{ number_format($selectedHomework->marks, 1) }}</strong></span>
                        </div>
                        @if($selectedHomework->description)
                            <div class="mt-3 p-3 bg-light rounded-2 text-secondary small border">
                                <strong>Instructions:</strong><br>{!! nl2br(e($selectedHomework->description)) !!}
                            </div>
                        @endif
                    </div>
                    <div class="col-md-4 text-md-end mt-3 mt-md-0">
                        @if($selectedHomework->attachments->count() > 0)
                            <div class="dropdown">
                                <button class="btn btn-outline-secondary dropdown-toggle bg-white border text-dark btn-sm" type="button" data-bs-toggle="dropdown">
                                    <i class="bi bi-paperclip me-1"></i> Download Assignment Files
                                </button>
                                <ul class="dropdown-menu">
                                    @foreach($selectedHomework->attachments as $attach)
                                        <li>
                                            <a class="dropdown-item small text-truncate" href="{{ asset($attach->file_path) }}" target="_blank">
                                                <i class="bi bi-file-earmark-arrow-down me-1"></i> {{ $attach->file_name }}
                                            </a>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>

        <!-- Student Submission Statuses -->
        <div class="col-12">
            <div class="card-modern p-0 overflow-hidden">
                <div class="p-4 bg-white border-bottom border-light">
                    <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-people text-primary me-2"></i>Class Student Submissions Status</h5>
                </div>
                <div class="table-responsive-modern">
                    <table class="table table-modern align-middle">
                        <thead>
                            <tr>
                                <th class="ps-4">Roll No</th>
                                <th>Student Details</th>
                                <th>Admission No</th>
                                <th>Submission Status</th>
                                <th>Submitted On</th>
                                <th>Score / Grade</th>
                                <th class="text-end pe-4">Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($studentsList as $student)
                                <tr>
                                    <td class="ps-4 fw-bold text-dark">{{ $student->academics->first()?->roll_no ?? '-' }}</td>
                                    <td>
                                        <div class="fw-bold text-dark">{{ $student->name }}</div>
                                        <div class="text-muted small">Father: {{ $student->family->father_name ?? '-' }}</div>
                                    </td>
                                    <td><span class="small text-muted">{{ $student->admission_no }}</span></td>
                                    <td>
                                        @if($student->submission)
                                            @if($student->submission->status == 'late')
                                                <span class="badge bg-warning text-dark border-warning border px-3 py-1.5">Late Submission</span>
                                            @elseif($student->submission->status == 'reviewed')
                                                <span class="badge bg-success text-white px-3 py-1.5">Reviewed</span>
                                            @else
                                                <span class="badge bg-info text-white px-3 py-1.5">Submitted</span>
                                            @endif
                                        @else
                                            <span class="badge bg-danger-subtle text-danger border-danger-subtle border px-3 py-1.5">Pending</span>
                                        @endif
                                    </td>
                                    <td class="small text-muted">
                                        {{ $student->submission ? $student->submission->submission_date->format('d M, Y h:i A') : '-' }}
                                    </td>
                                    <td>
                                        @if($student->submission && $student->submission->review)
                                            <span class="fw-bold text-success fs-6">{{ number_format($student->submission->review->marks_obtained, 1) }}</span>
                                            <span class="text-muted small">/ {{ number_format($selectedHomework->marks, 1) }}</span>
                                        @else
                                            <span class="text-muted small">Not Graded</span>
                                        @endif
                                    </td>
                                    <td class="text-end pe-4">
                                        @if(!$student->submission)
                                            <!-- Submit On Behalf Button -->
                                            <button class="btn btn-outline-primary btn-sm bg-light border text-primary" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#submitModal{{ $student->id }}">
                                                <i class="bi bi-cloud-upload me-1"></i> Submit Work
                                            </button>
                                        @else
                                            <!-- View Submission / Edit Button -->
                                            <button class="btn btn-outline-secondary btn-sm bg-light border text-dark me-2" 
                                                    data-bs-toggle="modal" 
                                                    data-bs-target="#viewModal{{ $student->id }}">
                                                <i class="bi bi-eye me-1"></i> View Submission
                                            </button>
                                        @endif
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="7" class="text-center py-5">
                                        <div class="text-muted fs-4 mb-2"><i class="bi bi-people"></i></div>
                                        <div>No active students found in the selected class and section.</div>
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
            <i class="bi bi-journal-text text-muted display-4 mb-3 d-block"></i>
            <h5 class="fw-bold text-dark">No Homework Selected</h5>
            <p class="text-muted small">Select a Class, Section, and specific Homework Assignment to manage submissions.</p>
        </div>
    @endif
</div>
@endsection

@section('modals')
    @if($selectedHomework)
        @foreach($studentsList as $student)
            <!-- Submit Modal (Upload work on behalf of student) -->
            <div class="modal fade text-start" id="submitModal{{ $student->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog">
                    <div class="modal-content border-0 shadow-lg">
                        <div class="modal-header bg-dark text-white">
                            <h5 class="modal-title fw-bold"><i class="bi bi-cloud-upload me-2"></i>Submit Work on Behalf</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('school.homework.submission.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <input type="hidden" name="homework_id" value="{{ $selectedHomework->id }}">
                            <input type="hidden" name="student_id" value="{{ $student->id }}">
                            <div class="modal-body p-4">
                                <div class="mb-3">
                                    <label class="form-label text-muted small fw-bold">STUDENT</label>
                                    <input type="text" class="form-control" value="{{ $student->name }} (Roll: {{ $student->academics->first()?->roll_no ?? '-' }})" disabled>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label text-muted small fw-bold">SUBMISSION NOTES / DESCRIPTION</label>
                                    <textarea name="submission_description" class="form-control form-control-modern" rows="4" placeholder="Enter answers description or submission notes..."></textarea>
                                </div>
                                <div class="mb-3">
                                    <label class="form-label text-muted small fw-bold">UPLOAD SUBMISSION FILES</label>
                                    <input type="file" name="submission_files[]" class="form-control form-control-modern" multiple accept=".pdf,image/*,video/*">
                                    <div class="form-text text-muted small">Supports PDFs, Images, and Videos up to 20MB.</div>
                                </div>
                            </div>
                            <div class="modal-footer bg-light">
                                <button type="button" class="btn btn-secondary border bg-white text-dark py-2 px-4" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary py-2 px-4"><i class="bi bi-cloud-arrow-up me-2"></i>Save Submission</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>

            <!-- View Modal -->
            @if($student->submission)
                <div class="modal fade text-start" id="viewModal{{ $student->id }}" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg">
                        <div class="modal-content border-0 shadow-lg">
                            <div class="modal-header bg-dark text-white">
                                <h5 class="modal-title fw-bold"><i class="bi bi-journal-check me-2"></i>Student Homework Submission</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body p-4">
                                <div class="row g-3">
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small fw-bold">STUDENT NAME</label>
                                        <div class="fw-bold fs-6 text-dark">{{ $student->name }}</div>
                                    </div>
                                    <div class="col-md-6">
                                        <label class="form-label text-muted small fw-bold">SUBMITTED DATE & TIME</label>
                                        <div class="fw-bold fs-6 text-dark">{{ $student->submission->submission_date->format('d M, Y h:i A') }}</div>
                                    </div>
                                    
                                    <div class="col-12">
                                        <label class="form-label text-muted small fw-bold">SUBMISSION NOTES / ANSWERS</label>
                                        <div class="border p-3 rounded-2 bg-light text-secondary small">
                                            {!! nl2br(e($student->submission->description ?? 'No submission text provided.')) !!}
                                        </div>
                                    </div>

                                    <div class="col-12">
                                        <label class="form-label text-muted small fw-bold">SUBMITTED ATTACHMENTS</label>
                                        @if($student->submission->attachments->count() > 0)
                                            <div class="row g-2 mt-1">
                                                @foreach($student->submission->attachments as $subAttach)
                                                    <div class="col-md-6">
                                                        <div class="border p-3 rounded-2 d-flex align-items-center justify-content-between bg-white shadow-sm">
                                                            <div class="d-flex align-items-center text-truncate me-2">
                                                                @if($subAttach->file_type == 'pdf')
                                                                    <i class="bi bi-filetype-pdf text-danger me-2 fs-4"></i>
                                                                @elseif($subAttach->file_type == 'image')
                                                                    <i class="bi bi-image text-success me-2 fs-4"></i>
                                                                @elseif($subAttach->file_type == 'video')
                                                                    <i class="bi bi-file-play text-info me-2 fs-4"></i>
                                                                @else
                                                                    <i class="bi bi-file-earmark text-secondary me-2 fs-4"></i>
                                                                @endif
                                                                <span class="text-dark small text-truncate d-inline-block" style="max-width: 180px;">
                                                                    {{ $subAttach->file_name }}
                                                                </span>
                                                            </div>
                                                            <a href="{{ asset($subAttach->file_path) }}" target="_blank" class="btn btn-sm btn-outline-primary border py-1.5 px-3">
                                                                <i class="bi bi-eye"></i> View
                                                            </a>
                                                        </div>
                                                    </div>
                                                @endforeach
                                            </div>
                                        @else
                                            <div class="text-muted small">No files attached to this submission.</div>
                                        @endif
                                    </div>

                                    <!-- Grading Overview -->
                                    @if($student->submission->review)
                                        <div class="col-12 border-top pt-3 mt-3">
                                            <h6 class="fw-bold text-success"><i class="bi bi-clipboard-check me-2"></i>Grading Assessment</h6>
                                            <div class="row g-2 mt-2">
                                                <div class="col-md-4">
                                                    <label class="form-label text-muted small fw-bold">MARKS OBTAINED</label>
                                                    <div class="fw-bold fs-5 text-success">
                                                        {{ number_format($student->submission->review->marks_obtained, 1) }}
                                                        <span class="text-muted small">/ {{ number_format($selectedHomework->marks, 1) }}</span>
                                                    </div>
                                                </div>
                                                <div class="col-md-8">
                                                    <label class="form-label text-muted small fw-bold">REVIEW REMARKS</label>
                                                    <div class="text-secondary small">{{ $student->submission->review->remarks ?? 'No remarks provided.' }}</div>
                                                </div>
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            </div>
                            <div class="modal-footer bg-light">
                                <button type="button" class="btn btn-secondary border bg-white text-dark py-2 px-4" data-bs-dismiss="modal">Close</button>
                            </div>
                        </div>
                    </div>
                </div>
            @endif
        @endforeach
    @endif
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const classSelect = document.getElementById('sub_class_id');
    const sectionSelect = document.getElementById('sub_section_id');
    const homeworkSelect = document.getElementById('sub_homework_id');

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
