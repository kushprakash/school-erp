@extends('layouts.school')
@section('title', 'Student Report Cards')
@section('content')
<div class="row text-start">
    <div class="col-12 mb-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="mb-0"><i class="bi bi-file-earmark-pdf me-2"></i>Filter Students for Report Cards</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('school.exams.report_card') }}" method="POST">
                    @csrf
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="color: #475569;">Select Exam <span class="text-danger">*</span></label>
                            <select name="exam_id" class="form-select form-control-modern bg-light" required>
                                <option value="">-- Choose Exam --</option>
                                @foreach($exams as $ex)
                                    <option value="{{ $ex->id }}" {{ $examId == $ex->id ? 'selected' : '' }}>{{ $ex->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="color: #475569;">Select Class <span class="text-danger">*</span></label>
                            <select name="class_id" id="rc_class_id" class="form-select form-control-modern bg-light" required>
                                <option value="">-- Choose Class --</option>
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}" {{ $classId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="color: #475569;">Select Section <span class="text-danger">*</span></label>
                            <select name="section_id" id="rc_section_id" class="form-select form-control-modern bg-light" required>
                                <option value="">-- Choose Section --</option>
                                @foreach($sections as $s)
                                    <option value="{{ $s->id }}" {{ $sectionId == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100 py-2.5 rounded-3 fw-semibold"><i class="bi bi-search me-2"></i> View Students</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if($examId && $classId && $sectionId)
    <div class="col-12">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="mb-0"><i class="bi bi-people me-2"></i>Students Directory & Report Card Status</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Roll No.</th>
                                <th>Student Name</th>
                                <th>Admission No.</th>
                                <th>Result Compiled</th>
                                <th>Co-Scholastic Grades</th>
                                <th>Actions</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($studentsList as $student)
                            <tr id="student-row-{{ $student->id }}">
                                <td class="ps-4">{{ $student->academics->first()->roll_no ?? '-' }}</td>
                                <td class="fw-semibold text-dark">{{ $student->name }}</td>
                                <td><code>{{ $student->admission_no }}</code></td>
                                <td>
                                    @if($student->result)
                                        <span class="badge bg-success-subtle text-success border border-success px-3 py-1.5 rounded-pill"><i class="bi bi-check-circle-fill me-1"></i> Yes ({{ round($student->result->percentage, 1) }}%)</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger px-3 py-1.5 rounded-pill"><i class="bi bi-x-circle-fill me-1"></i> No</span>
                                    @endif
                                </td>
                                <td class="co-scholastic-status">
                                    @if($student->report_card && $student->report_card->co_scholastic_grades)
                                        <span class="text-success"><i class="bi bi-check-all me-1"></i> Configured</span>
                                    @else
                                        <span class="text-muted"><i class="bi bi-clock me-1"></i> Pending</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <!-- Configure Co-Scholastic & Remarks Modal Button -->
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#configModal{{ $student->id }}"><i class="bi bi-gear me-1"></i> Setup Card</button>
                                        
                                        <!-- View Report Card Button -->
                                        @if($student->result)
                                            <a href="{{ route('school.exams.report_card.view', $student->id) }}?exam_id={{ $examId }}" target="_blank" class="btn btn-sm btn-success text-white"><i class="bi bi-printer me-1"></i> View/Print</a>
                                        @else
                                            <button class="btn btn-sm btn-success text-white" disabled><i class="bi bi-printer me-1"></i> View/Print</button>
                                        @endif
                                    </div>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No students found. Run a search selection first.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@section('modals')
    @if($examId && $classId && $sectionId)
        @foreach($studentsList as $student)
            <!-- Config Report Card Modal -->
            <div class="modal fade" id="configModal{{ $student->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-md modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg" style="border-radius: 8px !important;">
                        <div class="modal-header card-header-modern m-0 rounded-0">
                            <h5 class="modal-title fw-bold"><i class="bi bi-gear-fill me-2"></i>Report Card Parameters: {{ $student->name }}</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('school.exams.report_card.store_settings') }}" method="POST">
                            @csrf
                            <input type="hidden" name="exam_id" value="{{ $examId }}">
                            <input type="hidden" name="student_id" value="{{ $student->id }}">
                            <input type="hidden" name="class_id" value="{{ $classId }}">
                            <input type="hidden" name="section_id" value="{{ $sectionId }}">

                            <div class="modal-body p-4 text-start">
                                <h6 class="fw-bold border-bottom pb-2 mb-3"><i class="bi bi-book-half text-primary me-2"></i>CBSE Co-Scholastic Grading (A, B, C Scale)</h6>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-12 text-start">
                                        <label class="form-label fw-semibold">Work Education (Skill-based)</label>
                                        <select name="co_scholastic[work_education]" class="form-select form-control-modern bg-light">
                                            <option value="A" {{ isset($student->report_card->co_scholastic_grades['work_education']) && $student->report_card->co_scholastic_grades['work_education'] == 'A' ? 'selected' : '' }}>A</option>
                                            <option value="B" {{ isset($student->report_card->co_scholastic_grades['work_education']) && $student->report_card->co_scholastic_grades['work_education'] == 'B' ? 'selected' : '' }}>B</option>
                                            <option value="C" {{ isset($student->report_card->co_scholastic_grades['work_education']) && $student->report_card->co_scholastic_grades['work_education'] == 'C' ? 'selected' : '' }}>C</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12 text-start">
                                        <label class="form-label fw-semibold">Art Education (Visual & Performing Arts)</label>
                                        <select name="co_scholastic[art_education]" class="form-select form-control-modern bg-light">
                                            <option value="A" {{ isset($student->report_card->co_scholastic_grades['art_education']) && $student->report_card->co_scholastic_grades['art_education'] == 'A' ? 'selected' : '' }}>A</option>
                                            <option value="B" {{ isset($student->report_card->co_scholastic_grades['art_education']) && $student->report_card->co_scholastic_grades['art_education'] == 'B' ? 'selected' : '' }}>B</option>
                                            <option value="C" {{ isset($student->report_card->co_scholastic_grades['art_education']) && $student->report_card->co_scholastic_grades['art_education'] == 'C' ? 'selected' : '' }}>C</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12 text-start">
                                        <label class="form-label fw-semibold">Health & Physical Education (Sports/Yoga)</label>
                                        <select name="co_scholastic[physical_education]" class="form-select form-control-modern bg-light">
                                            <option value="A" {{ isset($student->report_card->co_scholastic_grades['physical_education']) && $student->report_card->co_scholastic_grades['physical_education'] == 'A' ? 'selected' : '' }}>A</option>
                                            <option value="B" {{ isset($student->report_card->co_scholastic_grades['physical_education']) && $student->report_card->co_scholastic_grades['physical_education'] == 'B' ? 'selected' : '' }}>B</option>
                                            <option value="C" {{ isset($student->report_card->co_scholastic_grades['physical_education']) && $student->report_card->co_scholastic_grades['physical_education'] == 'C' ? 'selected' : '' }}>C</option>
                                        </select>
                                    </div>
                                </div>

                                <h6 class="fw-bold border-bottom pb-2 mb-3"><i class="bi bi-chat-left-dots text-primary me-2"></i>Performance Parameters</h6>
                                <div class="row g-3">
                                    <div class="col-md-12 text-start">
                                        <label class="form-label fw-semibold">Attendance Percentage (%)</label>
                                        <input type="number" step="0.01" name="attendance_percentage" class="form-control form-control-modern bg-light" value="{{ $student->report_card->attendance_percentage ?? '95.00' }}" min="0" max="100" required>
                                    </div>
                                    <div class="col-md-12 text-start">
                                        <label class="form-label fw-semibold">Teacher Remarks</label>
                                        <textarea name="remarks" class="form-control form-control-modern bg-light" rows="3" placeholder="e.g. Promoted to next class. Very active student.">{{ $student->report_card->teacher_remarks ?? '' }}</textarea>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer bg-light border-top p-3">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save2 me-1"></i> Save Parameters</button>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        @endforeach
    @endif
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const classSelect = document.getElementById('rc_class_id');
    const sectionSelect = document.getElementById('rc_section_id');

    if (classSelect && sectionSelect) {
        classSelect.addEventListener('change', function() {
            const classId = this.value;
            sectionSelect.innerHTML = '<option value="">-- Choose Section --</option>';
            
            if (classId) {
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

    // AJAX submit for modal setup card forms
    $('.modal form').on('submit', function(e) {
        const $form = $(this);
        const actionUrl = $form.attr('action');

        if (actionUrl && actionUrl.includes('store-settings')) {
            e.preventDefault();
            const studentId = $form.find('input[name="student_id"]').val();
            const $submitBtn = $form.find('button[type="submit"]');
            
            const originalBtnHtml = $submitBtn.html();
            $submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Saving...');

            $.ajax({
                url: actionUrl,
                type: 'POST',
                data: $form.serialize(),
                success: function(response) {
                    $submitBtn.prop('disabled', false).html(originalBtnHtml);
                    
                    // Close the modal
                    const $modal = $form.closest('.modal');
                    const bootstrapModal = bootstrap.Modal.getInstance($modal[0]);
                    if (bootstrapModal) {
                        bootstrapModal.hide();
                    } else {
                        $modal.modal('hide');
                    }

                    // Refresh complete page with active filters via GET to avoid POST resubmission dialog
                    const examId = $form.find('input[name="exam_id"]').val();
                    const classId = $form.find('input[name="class_id"]').val();
                    const sectionId = $form.find('input[name="section_id"]').val();
                    window.location.href = "{{ route('school.exams.report_card') }}?exam_id=" + examId + "&class_id=" + classId + "&section_id=" + sectionId;
                },
                error: function(xhr) {
                    $submitBtn.prop('disabled', false).html(originalBtnHtml);
                    alert('Error: ' + (xhr.responseJSON?.message || 'Failed to save parameters.'));
                }
            });
        }
    });
});
</script>
@endsection
