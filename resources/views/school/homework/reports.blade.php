@extends('layouts.school')

@section('title', 'Homework Reports - School ERP')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Filter Card -->
    <div class="col-12">
        <div class="card-modern">
            <h5 class="fw-bold text-dark mb-4"><i class="bi bi-file-earmark-bar-graph text-primary me-2"></i>Homework Compliance Reports</h5>
            <form action="{{ route('school.homework.reports') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">CLASS</label>
                    <select name="class_id" id="rep_class_id" class="form-select form-control-modern">
                        <option value="" disabled selected>Choose Class...</option>
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}" {{ $classId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">SECTION</label>
                    <select name="section_id" id="rep_section_id" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="" disabled selected>Choose Section...</option>
                        @foreach($sections as $s)
                            <option value="{{ $s->id }}" {{ $sectionId == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-muted small fw-bold">SELECT HOMEWORK</label>
                    <select name="homework_id" id="rep_homework_id" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="" disabled selected>Choose Homework...</option>
                        @foreach($homeworks as $hw)
                            <option value="{{ $hw->id }}" {{ $homeworkId == $hw->id ? 'selected' : '' }}>
                                {{ $hw->title }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 py-2"><i class="bi bi-funnel me-2"></i>Get Report</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Report Dashboard & Lists -->
    @if($homeworkId && !empty($reportData))
        @php
            $submissionRate = $reportData['total_students'] > 0 ? ($reportData['submitted_count'] / $reportData['total_students']) * 100 : 0;
        @endphp
        <!-- Stats Row -->
        <div class="col-md-3">
            <div class="card-stat-modern bg-white p-4 d-flex align-items-center">
                <div class="stat-icon bg-primary text-white me-3">
                    <i class="bi bi-people-fill"></i>
                </div>
                <div>
                    <h6 class="text-muted small fw-bold mb-1">TOTAL STUDENTS</h6>
                    <h3 class="fw-bold mb-0 text-dark">{{ $reportData['total_students'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat-modern bg-white p-4 d-flex align-items-center">
                <div class="stat-icon bg-success text-white me-3">
                    <i class="bi bi-check-all"></i>
                </div>
                <div>
                    <h6 class="text-muted small fw-bold mb-1">SUBMITTED</h6>
                    <h3 class="fw-bold mb-0 text-success">{{ $reportData['submitted_count'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat-modern bg-white p-4 d-flex align-items-center">
                <div class="stat-icon bg-danger text-white me-3">
                    <i class="bi bi-clock-history"></i>
                </div>
                <div>
                    <h6 class="text-muted small fw-bold mb-1">PENDING</h6>
                    <h3 class="fw-bold mb-0 text-danger">{{ $reportData['pending_count'] }}</h3>
                </div>
            </div>
        </div>
        <div class="col-md-3">
            <div class="card-stat-modern bg-white p-4 d-flex align-items-center">
                <div class="stat-icon bg-info text-white me-3">
                    <i class="bi bi-percent"></i>
                </div>
                <div>
                    <h6 class="text-muted small fw-bold mb-1">SUBMISSION RATE</h6>
                    <h3 class="fw-bold mb-0 text-info">{{ number_format($submissionRate, 0) }}%</h3>
                </div>
            </div>
        </div>

        <!-- Details Tab Section -->
        <div class="col-12">
            <div class="card-modern p-0 overflow-hidden">
                <div class="bg-white border-bottom p-3">
                    <ul class="nav nav-tabs border-bottom-0" id="reportTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link active fw-bold text-dark border-0 px-4 py-2" id="submitted-tab" data-bs-toggle="tab" data-bs-target="#submitted-pane" type="button" role="tab" aria-controls="submitted-pane" aria-selected="true">
                                <i class="bi bi-check-circle-fill text-success me-2"></i>Submitted Students ({{ $reportData['submitted_count'] }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link fw-bold text-dark border-0 px-4 py-2" id="pending-tab" data-bs-toggle="tab" data-bs-target="#pending-pane" type="button" role="tab" aria-controls="pending-pane" aria-selected="false">
                                <i class="bi bi-x-circle-fill text-danger me-2"></i>Pending Students ({{ $reportData['pending_count'] }})
                            </button>
                        </li>
                    </ul>
                </div>
                <div class="tab-content" id="reportTabsContent">
                    <!-- Tab 1: Submitted Students -->
                    <div class="tab-pane fade show active" id="submitted-pane" role="tabpanel" aria-labelledby="submitted-tab">
                        <div class="table-responsive-modern">
                            <table class="table table-modern align-middle">
                                <thead>
                                    <tr>
                                        <th class="ps-4">Student Details</th>
                                        <th>Submitted On</th>
                                        <th>Status</th>
                                        <th>Marks Obtained</th>
                                        <th>Remarks</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($reportData['submissions'] as $sub)
                                        <tr>
                                            <td class="ps-4">
                                                <div class="fw-bold text-dark">{{ $sub->student->name }}</div>
                                                <div class="text-muted small">Roll No: {{ $sub->student->currentAcademic->roll_no ?? '-' }} | Admission No: {{ $sub->student->admission_no }}</div>
                                            </td>
                                            <td class="small text-muted">{{ $sub->submission_date->format('d M, Y h:i A') }}</td>
                                            <td>
                                                @if($sub->status == 'reviewed')
                                                    <span class="badge bg-success text-white px-3 py-1.5">Reviewed</span>
                                                @elseif($sub->status == 'late')
                                                    <span class="badge bg-warning text-dark border-warning border px-3 py-1.5">Late Submission</span>
                                                @else
                                                    <span class="badge bg-info text-white px-3 py-1.5">Submitted</span>
                                                @endif
                                            </td>
                                            <td class="fw-bold text-dark">
                                                @if($sub->review)
                                                    {{ number_format($sub->review->marks_obtained, 1) }}
                                                    <span class="text-muted small">/ {{ number_format($reportData['homework']->marks, 1) }}</span>
                                                @else
                                                    <span class="text-muted small">Not Graded</span>
                                                @endif
                                            </td>
                                            <td class="small text-secondary">{{ $sub->review->remarks ?? '-' }}</td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4">No submissions received yet.</td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>

                    <!-- Tab 2: Pending Students -->
                    <div class="tab-pane fade" id="pending-pane" role="tabpanel" aria-labelledby="pending-tab">
                        <div class="table-responsive-modern">
                            <table class="table table-modern align-middle">
                                <thead>
                                    <tr>
                                        <th class="ps-4">Roll No</th>
                                        <th>Student Name</th>
                                        <th>Admission No</th>
                                        <th>Father Name</th>
                                        <th class="text-end pe-4">Action</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse($reportData['pending_students'] as $student)
                                        <tr>
                                            <td class="ps-4 fw-bold text-dark">{{ $student->academics->first()?->roll_no ?? '-' }}</td>
                                            <td class="fw-bold text-dark">{{ $student->name }}</td>
                                            <td><span class="small text-muted">{{ $student->admission_no }}</span></td>
                                            <td class="small text-muted">{{ $student->family->father_name ?? '-' }}</td>
                                            <td class="text-end pe-4">
                                                <!-- Action form to quick-notify student -->
                                                <form action="{{ route('school.homework.assign.store') }}" method="POST" class="d-inline">
                                                    @csrf
                                                    <input type="hidden" name="class_id" value="{{ $reportData['homework']->class_id }}">
                                                    <input type="hidden" name="section_id" value="{{ $reportData['homework']->section_id }}">
                                                    <input type="hidden" name="subject_id" value="{{ $reportData['homework']->subject_id }}">
                                                    <input type="hidden" name="title" value="{{ $reportData['homework']->title }}">
                                                    <input type="hidden" name="homework_date" value="{{ $reportData['homework']->homework_date->format('Y-m-d') }}">
                                                    <input type="hidden" name="submission_date" value="{{ $reportData['homework']->submission_date->format('Y-m-d') }}">
                                                    <input type="hidden" name="marks" value="{{ $reportData['homework']->marks }}">
                                                    <input type="hidden" name="send_reminder" value="1">
                                                    <button type="submit" class="btn btn-outline-warning btn-sm bg-light border text-warning px-3 py-1.5">
                                                        <i class="bi bi-bell-fill me-1"></i> Remind
                                                    </button>
                                                </form>
                                            </td>
                                        </tr>
                                    @empty
                                        <tr>
                                            <td colspan="5" class="text-center py-4 text-success fw-bold">
                                                <i class="bi bi-emoji-smile me-2"></i>All students have submitted this homework assignment!
                                            </td>
                                        </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    @else
        <div class="col-12 text-center py-5 border rounded-2 bg-light">
            <i class="bi bi-bar-chart-line text-muted display-4 mb-3 d-block"></i>
            <h5 class="fw-bold text-dark">No Homework Report Loaded</h5>
            <p class="text-muted small">Select a Class, Section, and Homework Assignment to load compliance statistics and list pending students.</p>
        </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const classSelect = document.getElementById('rep_class_id');
    const sectionSelect = document.getElementById('rep_section_id');
    const homeworkSelect = document.getElementById('rep_homework_id');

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
