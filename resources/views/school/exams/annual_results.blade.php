@extends('layouts.school')
@section('title', 'Annual Results & Certificates')
@section('content')
<div class="row text-start">
    <div class="col-12 mb-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="mb-0"><i class="bi bi-trophy me-2"></i>Annual Examination Result Consolidation</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('school.exams.annual') }}" method="POST">
                    @csrf
                    <div class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold" style="color: #475569;">Select Class <span class="text-danger">*</span></label>
                            <select name="class_id" id="ann_class_id" class="form-select form-control-modern bg-light" required>
                                <option value="">-- Choose Class --</option>
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}" {{ $classId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold" style="color: #475569;">Select Section <span class="text-danger">*</span></label>
                            <select name="section_id" id="ann_section_id" class="form-select form-control-modern bg-light" required>
                                <option value="">-- Choose Section --</option>
                                @foreach($sections as $s)
                                    <option value="{{ $s->id }}" {{ $sectionId == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100 py-2.5 rounded-3 fw-semibold"><i class="bi bi-search me-2"></i> View Panel</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if($classId)
    <div class="col-12 mb-4">
        <div class="row g-4">
            <!-- Left Side: Weightage Configuration -->
            <div class="col-lg-4">
                <div class="card-modern h-100">
                    <div class="card-header-modern bg-secondary-subtle text-dark border-bottom">
                        <h6 class="mb-0 fw-bold"><i class="bi bi-sliders me-2 text-primary"></i>Exam Weightage (%) Setup</h6>
                    </div>
                    <div class="card-body p-4">
                        <form action="{{ route('school.exams.annual.weightage') }}" method="POST" id="weightageForm">
                            @csrf
                            <input type="hidden" name="class_id" value="{{ $classId }}">
                            <p class="small text-muted mb-3">Define percentage weightage for each exam in this session. The total weightage <strong>must sum to exactly 100%</strong>.</p>
                            
                            <div class="weightage-list mb-4">
                                @forelse($exams as $ex)
                                    @php $wVal = $weightages->has($ex->id) ? $weightages->get($ex->id)->weightage : 0.00; @endphp
                                    <div class="mb-3">
                                        <label class="form-label fw-semibold small">{{ $ex->name }}</label>
                                        <div class="input-group">
                                            <input type="number" step="0.01" name="weightages[{{ $ex->id }}]" class="form-control form-control-modern bg-light weight-input" min="0" max="100" value="{{ $wVal }}" required>
                                            <span class="input-group-text bg-white border-start-0">%</span>
                                        </div>
                                    </div>
                                @empty
                                    <div class="text-center py-3 text-muted">No exams configured for this session yet.</div>
                                @endforelse
                            </div>

                            <div class="d-flex justify-content-between align-items-center p-3 mb-4 rounded bg-light border">
                                <span class="fw-bold text-dark">Total Weightage:</span>
                                <span class="badge bg-primary fs-6" id="totalWeightageBadge">0.00%</span>
                            </div>

                            <button type="submit" class="btn btn-dark w-100 py-2.5 fw-bold"><i class="bi bi-save me-2"></i> Save Weightages</button>
                        </form>
                    </div>
                </div>
            </div>

            <!-- Right Side: Compile and Results List -->
            <div class="col-lg-8">
                <div class="card-modern h-100">
                    <div class="card-header-modern d-flex justify-content-between align-items-center">
                        <h6 class="mb-0"><i class="bi bi-people-fill me-2"></i>Student Annual Directory</h6>
                        @if($sectionId && count($studentsList) > 0)
                            <div class="d-flex gap-2">
                                <a href="{{ route('school.exams.annual.bulk_report_cards') }}?class_id={{ $classId }}&section_id={{ $sectionId }}" target="_blank" class="btn btn-xs btn-outline-success py-1 px-2.5 rounded fw-semibold"><i class="bi bi-printer me-1"></i> Bulk Report Cards</a>
                                <a href="{{ route('school.exams.annual.bulk_certificates') }}?class_id={{ $classId }}&section_id={{ $sectionId }}" target="_blank" class="btn btn-xs btn-outline-info py-1 px-2.5 rounded fw-semibold"><i class="bi bi-award me-1"></i> Bulk Certificates</a>
                            </div>
                        @endif
                    </div>
                    <div class="card-body p-4 text-center">
                        @if(!$sectionId)
                            <div class="py-5 text-muted">
                                <i class="bi bi-arrow-left-circle display-4 text-secondary mb-3 d-block"></i>
                                Select Class & Section above to manage results compilation and downloads.
                            </div>
                        @else
                            <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4 p-3 bg-light border rounded">
                                <div class="text-start">
                                    <h6 class="fw-bold mb-1 text-dark">Step 1: Compile Results</h6>
                                    <p class="small text-muted mb-0">Consolidates marks from all exams based on the weightages on the left.</p>
                                </div>
                                <form action="{{ route('school.exams.annual.compile') }}" method="POST" class="d-inline">
                                    @csrf
                                    <input type="hidden" name="class_id" value="{{ $classId }}">
                                    <input type="hidden" name="section_id" value="{{ $sectionId }}">
                                    <button type="submit" class="btn btn-primary px-4 py-2.5 fw-bold shadow-sm"><i class="bi bi-cpu me-2"></i> Compile/Recalculate Results</button>
                                </form>
                            </div>

                            @if(count($studentsList) > 0)
                                <div class="d-flex align-items-center justify-content-between mb-3 border-bottom pb-3">
                                    <div class="text-start">
                                        <span class="fw-semibold text-dark">Portal Publishing Status:</span>
                                        @if($isPublished)
                                            <span class="badge bg-success-subtle text-success border border-success ms-2 px-3 py-1 rounded-pill"><i class="bi bi-eye-fill me-1"></i> Published</span>
                                        @else
                                            <span class="badge bg-secondary-subtle text-secondary border border-secondary ms-2 px-3 py-1 rounded-pill"><i class="bi bi-eye-slash-fill me-1"></i> Hidden</span>
                                        @endif
                                    </div>
                                    <form action="{{ route('school.exams.annual.toggle_publish') }}" method="POST" class="d-inline">
                                        @csrf
                                        <input type="hidden" name="class_id" value="{{ $classId }}">
                                        <input type="hidden" name="section_id" value="{{ $sectionId }}">
                                        <input type="hidden" name="is_published" value="{{ $isPublished ? '0' : '1' }}">
                                        @if($isPublished)
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-eye-slash me-1"></i> Unpublish Results</button>
                                        @else
                                            <button type="submit" class="btn btn-sm btn-success text-white"><i class="bi bi-eye me-1"></i> Publish Results to Portal</button>
                                        @endif
                                    </form>
                                </div>

                                <div class="table-responsive">
                                    <table class="table table-hover align-middle mb-0">
                                        <thead class="table-light">
                                            <tr>
                                                <th class="ps-3 text-start">Roll No.</th>
                                                <th class="text-start">Name</th>
                                                <th>Marks</th>
                                                <th>Percent</th>
                                                <th>Grade</th>
                                                <th>Status</th>
                                                <th class="text-end pe-2">Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($studentsList as $student)
                                                <tr id="student-row-{{ $student->id }}">
                                                    <td class="ps-3 text-start">{{ $student->academics->first()->roll_no ?? '-' }}</td>
                                                    <td class="fw-semibold text-dark text-start">{{ $student->name }}</td>
                                                    <td>
                                                        @if($student->annual_result)
                                                            <code>{{ round($student->annual_result->total_obtained_marks, 1) }} / {{ $student->annual_result->total_max_marks }}</code>
                                                        @else
                                                            <span class="text-muted small">Not Compiled</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($student->annual_result)
                                                            <strong>{{ round($student->annual_result->percentage, 1) }}%</strong>
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($student->annual_result)
                                                            <span class="badge bg-secondary-subtle text-dark border border-secondary px-2">{{ $student->annual_result->grade }}</span>
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @if($student->annual_result)
                                                            <span class="badge bg-{{ $student->annual_result->result_status === 'Pass' ? 'success' : ($student->annual_result->result_status === 'Compartment' ? 'warning' : 'danger') }}-subtle text-{{ $student->annual_result->result_status === 'Pass' ? 'success' : ($student->annual_result->result_status === 'Compartment' ? 'warning' : 'danger') }} border px-2 py-1 rounded-pill">
                                                                {{ $student->annual_result->result_status }}
                                                            </span>
                                                        @else
                                                            -
                                                        @endif
                                                    </td>
                                                    <td class="pe-2" style="white-space:nowrap;">
                                                        <div class="d-flex flex-column align-items-end gap-1">
                                                            {{-- Row 1: Setup buttons --}}
                                                            <div class="d-flex gap-1">
                                                                <button type="button"
                                                                    style="font-size:11px;padding:2px 7px;line-height:1.4;"
                                                                    class="btn btn-sm btn-outline-secondary"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#reportCardModal{{ $student->id }}">
                                                                    <i class="bi bi-gear" style="font-size:10px;"></i> Card Setup
                                                                </button>
                                                                <button type="button"
                                                                    style="font-size:11px;padding:2px 7px;line-height:1.4;"
                                                                    class="btn btn-sm btn-outline-secondary"
                                                                    data-bs-toggle="modal"
                                                                    data-bs-target="#certModal{{ $student->id }}">
                                                                    <i class="bi bi-sliders" style="font-size:10px;"></i> Cert Setup
                                                                </button>
                                                            </div>
                                                            {{-- Row 2: Print links (always visible) --}}
                                                            <div class="d-flex gap-1">
                                                                <a href="{{ route('school.exams.annual.report_card.view', $student->id) }}"
                                                                    target="_blank"
                                                                    style="font-size:11px;padding:2px 8px;line-height:1.4;"
                                                                    class="btn btn-sm {{ $student->annual_result ? 'btn-success' : 'btn-outline-success' }} text-{{ $student->annual_result ? 'white' : 'success' }}"
                                                                    title="{{ $student->annual_result ? 'Print Annual Report Card' : 'Result not compiled yet' }}">
                                                                    <i class="bi bi-printer" style="font-size:10px;"></i> Card
                                                                </a>
                                                                <a href="{{ route('school.exams.annual.certificate.view', $student->id) }}"
                                                                    target="_blank"
                                                                    style="font-size:11px;padding:2px 8px;line-height:1.4;"
                                                                    class="btn btn-sm {{ $student->annual_result ? 'btn-primary' : 'btn-outline-primary' }}"
                                                                    title="{{ $student->annual_result ? 'Print Certificate' : 'Result not compiled yet' }}">
                                                                    <i class="bi bi-award" style="font-size:10px;"></i> Cert
                                                                </a>
                                                            </div>
                                                        </div>
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="py-4 text-muted">No students found. Run results compilation.</div>
                            @endif
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@section('modals')
    @if($classId && $sectionId && count($studentsList) > 0)
        @foreach($studentsList as $student)
            <!-- Report Card Setup Modal -->
            <div class="modal fade" id="reportCardModal{{ $student->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg" style="border-radius: 8px !important;">
                        <div class="modal-header card-header-modern m-0 rounded-0">
                            <h5 class="modal-title fw-bold text-white"><i class="bi bi-gear-fill me-2"></i>Annual Report Card Parameters: {{ $student->name }}</h5>
                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('school.exams.annual.store_settings') }}" method="POST" class="ajax-setup-form">
                            @csrf
                            <input type="hidden" name="student_id" value="{{ $student->id }}">
                            <input type="hidden" name="class_id" value="{{ $classId }}">
                            <input type="hidden" name="section_id" value="{{ $sectionId }}">

                            <div class="modal-body p-4 text-start">
                                <h6 class="fw-bold border-bottom pb-2 mb-3"><i class="bi bi-book-half text-primary me-2"></i>CBSE Co-Scholastic Grading (A, B, C Scale)</h6>
                                <div class="row g-3 mb-4">
                                    <div class="col-md-12 text-start">
                                        <label class="form-label fw-semibold">Work Education (Skill-based)</label>
                                        <select name="co_scholastic[work_education]" class="form-select form-control-modern bg-light">
                                            <option value="A" {{ ($student->annual_report_card?->co_scholastic_grades['work_education'] ?? '') === 'A' ? 'selected' : '' }}>A</option>
                                            <option value="B" {{ ($student->annual_report_card?->co_scholastic_grades['work_education'] ?? '') === 'B' ? 'selected' : '' }}>B</option>
                                            <option value="C" {{ ($student->annual_report_card?->co_scholastic_grades['work_education'] ?? '') === 'C' ? 'selected' : '' }}>C</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12 text-start">
                                        <label class="form-label fw-semibold">Art Education (Visual & Performing Arts)</label>
                                        <select name="co_scholastic[art_education]" class="form-select form-control-modern bg-light">
                                            <option value="A" {{ ($student->annual_report_card?->co_scholastic_grades['art_education'] ?? '') === 'A' ? 'selected' : '' }}>A</option>
                                            <option value="B" {{ ($student->annual_report_card?->co_scholastic_grades['art_education'] ?? '') === 'B' ? 'selected' : '' }}>B</option>
                                            <option value="C" {{ ($student->annual_report_card?->co_scholastic_grades['art_education'] ?? '') === 'C' ? 'selected' : '' }}>C</option>
                                        </select>
                                    </div>
                                    <div class="col-md-12 text-start">
                                        <label class="form-label fw-semibold">Health & Physical Education (Sports/Yoga)</label>
                                        <select name="co_scholastic[physical_education]" class="form-select form-control-modern bg-light">
                                            <option value="A" {{ ($student->annual_report_card?->co_scholastic_grades['physical_education'] ?? '') === 'A' ? 'selected' : '' }}>A</option>
                                            <option value="B" {{ ($student->annual_report_card?->co_scholastic_grades['physical_education'] ?? '') === 'B' ? 'selected' : '' }}>B</option>
                                            <option value="C" {{ ($student->annual_report_card?->co_scholastic_grades['physical_education'] ?? '') === 'C' ? 'selected' : '' }}>C</option>
                                        </select>
                                    </div>
                                </div>

                                <h6 class="fw-bold border-bottom pb-2 mb-3"><i class="bi bi-chat-left-dots text-primary me-2"></i>Performance Parameters</h6>
                                <div class="row g-3">
                                    <div class="col-md-12 text-start">
                                        <label class="form-label fw-semibold">Attendance Percentage (%)</label>
                                        <input type="number" step="0.01" name="attendance_percentage" class="form-control form-control-modern bg-light" value="{{ $student->annual_report_card?->attendance_percentage ?? '95.00' }}" min="0" max="100" required>
                                    </div>
                                    <div class="col-md-12 text-start">
                                        <label class="form-label fw-semibold">Teacher Remarks</label>
                                        <textarea name="remarks" class="form-control form-control-modern bg-light" rows="3" placeholder="e.g. Promoted to next class. Very active student.">{{ $student->annual_report_card?->teacher_remarks ?? 'Good performance. Promoted to next class.' }}</textarea>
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

            <!-- Certificate Setup Modal -->
            <div class="modal fade" id="certModal{{ $student->id }}" tabindex="-1" aria-hidden="true">
                <div class="modal-dialog modal-dialog-centered">
                    <div class="modal-content border-0 shadow-lg" style="border-radius: 8px !important;">
                        <div class="modal-header card-header-modern m-0 rounded-0 bg-info-subtle text-dark border-bottom">
                            <h5 class="modal-title fw-bold text-dark"><i class="bi bi-award-fill me-2 text-info"></i>Annual Certificate Setup: {{ $student->name }}</h5>
                            <button type="button" class="btn-close text-dark" data-bs-dismiss="modal" aria-label="Close"></button>
                        </div>
                        <form action="{{ route('school.exams.annual.store_certificate') }}" method="POST" class="ajax-setup-form">
                            @csrf
                            <input type="hidden" name="student_id" value="{{ $student->id }}">
                            <input type="hidden" name="class_id" value="{{ $classId }}">

                            <div class="modal-body p-4 text-start">
                                <div class="row g-3">
                                    <div class="col-md-12">
                                        <label class="form-label fw-semibold">Certificate Number</label>
                                        <input type="text" name="certificate_no" class="form-control form-control-modern bg-light" value="{{ $student->annual_certificate?->certificate_no ?? ('CERT/' . date('Y') . '/' . sprintf('%04d', $student->id)) }}" required>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label fw-semibold">Issue Date</label>
                                        <input type="date" name="issue_date" class="form-control form-control-modern bg-light" value="{{ ($student->annual_certificate?->issue_date) ? (\Carbon\Carbon::parse($student->annual_certificate->issue_date)->format('Y-m-d')) : date('Y-m-d') }}" required>
                                    </div>
                                    <div class="col-md-12">
                                        <label class="form-label fw-semibold">Session Completion Status</label>
                                        <select name="status" class="form-select form-control-modern bg-light" required>
                                            <option value="Promoted" {{ ($student->annual_certificate?->status ?? 'Promoted') === 'Promoted' ? 'selected' : '' }}>Passed & Promoted</option>
                                            <option value="Passed" {{ ($student->annual_certificate?->status ?? '') === 'Passed' ? 'selected' : '' }}>Passed Course</option>
                                            <option value="Detained" {{ ($student->annual_certificate?->status ?? '') === 'Detained' ? 'selected' : '' }}>Detained</option>
                                        </select>
                                    </div>
                                </div>
                            </div>
                            <div class="modal-footer bg-light border-top p-3">
                                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Cancel</button>
                                <button type="submit" class="btn btn-info px-4 text-dark fw-semibold"><i class="bi bi-save2 me-1"></i> Save Certificate</button>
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
    // Dynamic Class to Section Loader
    const classSelect = document.getElementById('ann_class_id');
    const sectionSelect = document.getElementById('ann_section_id');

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

    // Weightage sum calculator
    const weightInputs = document.querySelectorAll('.weight-input');
    const totalWeightBadge = document.getElementById('totalWeightageBadge');

    function calculateTotalWeight() {
        let total = 0;
        weightInputs.forEach(input => {
            total += parseFloat(input.value) || 0;
        });
        if (totalWeightBadge) {
            totalWeightBadge.textContent = total.toFixed(2) + '%';
            if (Math.abs(total - 100) < 0.01) {
                totalWeightBadge.className = 'badge bg-success fs-6';
            } else {
                totalWeightBadge.className = 'badge bg-danger fs-6';
            }
        }
    }

    if (weightInputs.length > 0) {
        weightInputs.forEach(input => {
            input.addEventListener('input', calculateTotalWeight);
        });
        calculateTotalWeight(); // initial run
    }

    // AJAX Form submission for settings modals
    $('.ajax-setup-form').on('submit', function(e) {
        e.preventDefault();
        const $form = $(this);
        const actionUrl = $form.attr('action');
        const $submitBtn = $form.find('button[type="submit"]');
        const originalBtnHtml = $submitBtn.html();

        $submitBtn.prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-2"></span>Saving...');

        $.ajax({
            url: actionUrl,
            type: 'POST',
            data: $form.serialize(),
            success: function(response) {
                $submitBtn.prop('disabled', false).html(originalBtnHtml);
                
                // Close modal
                const $modal = $form.closest('.modal');
                const bootstrapModal = bootstrap.Modal.getInstance($modal[0]);
                if (bootstrapModal) {
                    bootstrapModal.hide();
                } else {
                    $modal.modal('hide');
                }

                // Show dynamic success banner
                alert(response.message || 'Parameters updated successfully.');
            },
            error: function(xhr) {
                $submitBtn.prop('disabled', false).html(originalBtnHtml);
                alert('Error: ' + (xhr.responseJSON?.message || 'Failed to save settings.'));
            }
        });
    });
});
</script>
@endsection
