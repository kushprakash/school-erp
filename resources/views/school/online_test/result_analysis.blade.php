@extends('layouts.school')

@section('title', 'CBT Result Analysis')

@section('styles')
<style>
    .analytics-card {
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        padding: 24px;
        box-shadow: 0 4px 6px -1px rgba(0,0,0,0.02);
    }
</style>
@endsection

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div class="d-flex align-items-center justify-content-between mb-4 flex-wrap gap-3">
                <div>
                    <h5 class="fw-bold text-dark mb-1"><i class="bi bi-bar-chart-fill text-primary me-2"></i>CBT Result Analysis & Rankings</h5>
                    <p class="text-secondary small mb-0">Grade subjective questions, view online test scorecards, and compile rank lists.</p>
                </div>
                
                @if(request()->filled('test_id'))
                    <button type="button" class="btn btn-warning text-dark fw-bold py-2.5 px-4 shadow-sm" onclick="generateRanks({{ request('test_id') }})">
                        <i class="bi bi-award-fill me-2"></i>Generate / Compile Ranks
                    </button>
                @endif
            </div>

            <!-- Filters -->
            <form action="{{ route('school.online_test.results') }}" method="GET" class="row g-3">
                <div class="col-md-4">
                    <label class="form-label text-muted small fw-bold">CHOOSE TEST</label>
                    <select name="test_id" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="">All Tests / Exams</option>
                        @foreach($tests as $t)
                            <option value="{{ $t->id }}" {{ request('test_id') == $t->id ? 'selected' : '' }}>
                                {{ $t->title }} ({{ ucfirst($t->test_type) }}) - {{ $t->class->name ?? 'N/A' }}
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-muted small fw-bold">CHOOSE CLASS</label>
                    <select name="class_id" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="">All Classes</option>
                        @foreach($classes as $cls)
                            <option value="{{ $cls->id }}" {{ request('class_id') == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-outline-primary w-100 py-2.5 fw-bold"><i class="bi bi-funnel me-2"></i>Apply Filters</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Quick Stats Analytics Summary -->
    @php
        $totalAttempts = $attempts->count();
        $evaluatedAttempts = $attempts->where('is_evaluated', true);
        $pendingAttempts = $attempts->where('is_evaluated', false);
        $passedCount = $evaluatedAttempts->where('result_status', 'pass')->count();
        $failedCount = $evaluatedAttempts->where('result_status', 'fail')->count();
        $averagePct = $evaluatedAttempts->count() > 0 ? $evaluatedAttempts->avg('percentage') : 0.00;
    @endphp
    <div class="col-12">
        <div class="row g-3">
            <div class="col-md-3">
                <div class="analytics-card d-flex align-items-center gap-3">
                    <div class="bg-primary bg-opacity-10 text-primary rounded-circle p-3 fs-3"><i class="bi bi-people-fill"></i></div>
                    <div>
                        <span class="text-secondary small d-block mb-1">TOTAL ATTEMPTS</span>
                        <h4 class="fw-bold text-dark mb-0">{{ $totalAttempts }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="analytics-card d-flex align-items-center gap-3">
                    <div class="bg-success bg-opacity-10 text-success rounded-circle p-3 fs-3"><i class="bi bi-check-circle-fill"></i></div>
                    <div>
                        <span class="text-secondary small d-block mb-1">PASSED COUNT</span>
                        <h4 class="fw-bold text-dark mb-0">{{ $passedCount }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="analytics-card d-flex align-items-center gap-3">
                    <div class="bg-danger bg-opacity-10 text-danger rounded-circle p-3 fs-3"><i class="bi bi-x-circle-fill"></i></div>
                    <div>
                        <span class="text-secondary small d-block mb-1">FAILED COUNT</span>
                        <h4 class="fw-bold text-dark mb-0">{{ $failedCount }}</h4>
                    </div>
                </div>
            </div>
            <div class="col-md-3">
                <div class="analytics-card d-flex align-items-center gap-3">
                    <div class="bg-warning bg-opacity-10 text-warning rounded-circle p-3 fs-3"><i class="bi bi-clock-history"></i></div>
                    <div>
                        <span class="text-secondary small d-block mb-1">EVALUATIONS PENDING</span>
                        <h4 class="fw-bold text-dark mb-0 text-warning">{{ $pendingAttempts->count() }}</h4>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Attempts Table -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div class="table-responsive">
                <table class="table table-hover table-bordered align-middle">
                    <thead class="table-dark">
                        <tr>
                            <th style="width: 80px;" class="text-center">Rank</th>
                            <th>Student</th>
                            <th>Test / Exam</th>
                            <th>Submitted At</th>
                            <th style="width: 130px;">Score</th>
                            <th style="width: 100px;">Percentage</th>
                            <th style="width: 80px;">Grade</th>
                            <th style="width: 120px;">Result</th>
                            <th style="width: 130px;" class="text-center">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attempts as $a)
                            <tr>
                                <td class="text-center">
                                    @if($a->rank)
                                        <span class="badge bg-warning text-dark fw-bold fs-6">#{{ $a->rank }}</span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $a->student->name ?? 'N/A' }}</div>
                                    <span class="text-muted small">Adm No: {{ $a->student->admission_no ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $a->test->title ?? 'N/A' }}</div>
                                    <span class="badge bg-secondary small">{{ ucfirst($a->test->test_type ?? '') }}</span>
                                </td>
                                <td>{{ $a->submitted_at ? $a->submitted_at->format('Y-m-d h:i A') : 'In Progress' }}</td>
                                <td>
                                    @if($a->submitted_at)
                                        <strong class="text-dark">{{ number_format($a->obtained_marks, 1) }}</strong> / {{ number_format($a->total_marks, 1) }}
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($a->submitted_at && $a->is_evaluated)
                                        <strong>{{ number_format($a->percentage, 1) }}%</strong>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>{{ $a->grade ?? '-' }}</td>
                                <td>
                                    @if(!$a->submitted_at)
                                        <span class="badge bg-warning text-dark">IN PROGRESS</span>
                                    @elseif(!$a->is_evaluated)
                                        <span class="badge bg-info text-white">PENDING GRADING</span>
                                    @elseif($a->result_status === 'pass')
                                        <span class="badge bg-success"><i class="bi bi-check-circle me-1"></i>PASS</span>
                                    @else
                                        <span class="badge bg-danger"><i class="bi bi-x-circle me-1"></i>FAIL</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if($a->submitted_at)
                                        <button type="button" class="btn btn-xs {{ $a->is_evaluated ? 'btn-outline-primary' : 'btn-primary' }} fw-bold" onclick='openEvaluateModal({!! json_encode($a) !!})'>
                                            <i class="bi {{ $a->is_evaluated ? 'bi-search' : 'bi-vector-pen' }} me-1"></i>
                                            {{ $a->is_evaluated ? 'Details' : 'Evaluate' }}
                                        </button>
                                    @else
                                        <button class="btn btn-xs btn-outline-secondary" disabled>Active Session</button>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-4 text-secondary small">No online test attempts recorded matching the filters.</td>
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
<!-- Evaluation & Details Modal -->
<div class="modal fade" id="evaluateModal" tabindex="-1" aria-labelledby="evaluateModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 16px;">
            <div class="modal-header bg-dark text-white p-4">
                <h5 class="modal-title fw-bold" id="evaluateModalLabel"><i class="bi bi-vector-pen me-2"></i>Evaluate Student Attempt</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            
            <form id="evaluationForm" method="POST">
                @csrf
                <input type="hidden" id="modal_attempt_id">
                <div class="modal-body p-4" style="max-height: 70vh; overflow-y: auto;">
                    
                    <!-- Candidate Details Card -->
                    <div class="card bg-light border p-3 rounded mb-4">
                        <div class="row g-2 text-dark small">
                            <div class="col-md-6">Candidate: <strong id="studentName">N/A</strong></div>
                            <div class="col-md-6">Admission No: <strong id="studentAdm">N/A</strong></div>
                            <div class="col-md-6">Test Attempted: <strong id="testTitle">N/A</strong></div>
                            <div class="col-md-6">Submission Time: <strong id="submittedAt">N/A</strong></div>
                        </div>
                    </div>

                    <!-- Questions & Student Answers Container -->
                    <div id="evaluationQuestionsContainer">
                        <!-- Populated by JS -->
                    </div>

                    <div class="col-12 mt-4">
                        <label class="form-label text-muted small fw-bold">TEACHER REMARKS / FEEDBACK (OPTIONAL)</label>
                        <textarea name="feedback" id="modal_feedback" class="form-control form-control-modern" rows="2" placeholder="Provide overall feedback to the student..."></textarea>
                    </div>
                </div>
                
                <div class="modal-footer border-top bg-light p-3" style="border-radius: 0 0 16px 16px;">
                    <button type="button" class="btn btn-outline-secondary px-4 py-2" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success text-white px-5 fw-bold" id="submitEvaluationBtn">Submit Evaluation</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    function openEvaluateModal(attempt) {
        $('#modal_attempt_id').val(attempt.id);
        $('#studentName').text(attempt.student?.name || 'N/A');
        $('#studentAdm').text(attempt.student?.admission_no || 'N/A');
        $('#testTitle').text(attempt.test?.title || 'N/A');
        $('#submittedAt').text(attempt.submitted_at ? new Date(attempt.submitted_at).toLocaleString() : 'N/A');
        $('#modal_feedback').val(attempt.feedback || '');

        const container = $('#evaluationQuestionsContainer');
        container.empty();

        const answers = attempt.answers || {};
        const test = attempt.test;

        if (!test || !test.questions) {
            container.append('<p class="text-danger small">No questions associated with this test.</p>');
            return;
        }

        // Display check options or score field
        test.questions.forEach(function(q, idx) {
            const qId = q.id;
            const pivotMarks = q.pivot?.marks || q.marks;
            const studentAns = answers[qId] || '';

            let fieldHtml = '';

            if (q.question_type === 'mcq') {
                const isCorrect = studentAns === q.correct_option;
                let negativeDeduction = 0.00;
                if (!isCorrect && studentAns !== '' && test.has_negative_marking) {
                    negativeDeduction = parseFloat(test.negative_mark);
                }
                const scoreEarned = isCorrect ? pivotMarks : (negativeDeduction > 0 ? -negativeDeduction : 0);

                fieldHtml = `
                    <div class="p-3 bg-light rounded small mt-2">
                        <div class="mb-1">Options: A: <strong>${q.option_a}</strong> | B: <strong>${q.option_b}</strong> | C: <strong>${q.option_c}</strong> | D: <strong>${q.option_d}</strong></div>
                        <div class="mb-1">Correct Option: <span class="badge bg-success">${q.correct_option}</span></div>
                        <div class="mb-1">Student Option Selected: <span class="badge ${isCorrect ? 'bg-success' : (studentAns === '' ? 'bg-secondary' : 'bg-danger')}">${studentAns || 'Skipped'}</span></div>
                        <div class="fw-bold text-dark mt-2 border-top pt-2">Auto-Scored: <span class="${scoreEarned > 0 ? 'text-success' : (scoreEarned < 0 ? 'text-danger' : 'text-secondary')}">${scoreEarned.toFixed(1)} Marks</span></div>
                    </div>
                `;
            } else {
                // Subjective scoring input
                const scoreFieldId = `marks_override_${qId}`;
                
                // If already evaluated, pre-fill from score logic. Since we only save total obtained marks on attempt, 
                // for subjective evaluations we let teacher input the scores manually in this form.
                fieldHtml = `
                    <div class="p-3 bg-light rounded mt-2">
                        <label class="form-label text-muted small fw-bold">Student Long Text Response:</label>
                        <div class="bg-white border rounded p-3 text-dark small mb-3" style="white-space: pre-wrap;">${studentAns || '(Left blank)'}</div>
                        <div class="row g-2 align-items-center">
                            <div class="col-auto">
                                <label class="form-label small text-muted fw-bold mb-0">Award Marks (Max: ${pivotMarks}):</label>
                            </div>
                            <div class="col-md-3">
                                <input type="number" step="0.5" name="marks[${qId}]" id="${scoreFieldId}" class="form-control form-control-modern py-1 px-2 border-primary subjective-score-field" max="${pivotMarks}" min="0" required placeholder="Score">
                            </div>
                        </div>
                    </div>
                `;
            }

            container.append(`
                <div class="border-bottom pb-4 mb-4">
                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold text-dark mb-0">Q${idx + 1}. <span class="badge bg-secondary ms-2">${q.question_type.toUpperCase()}</span></h6>
                        <span class="text-secondary small fw-semibold">Weightage: ${pivotMarks} Marks</span>
                    </div>
                    <div class="text-dark small mb-2" style="font-weight: 500;">${q.question_text}</div>
                    ${fieldHtml}
                </div>
            `);
        });

        // Hide or show Submit evaluation button based on details vs evaluate action
        if (attempt.is_evaluated) {
            $('#evaluateModalLabel').html('<i class="bi bi-search me-2"></i>View Scorecard Details');
            $('#submitEvaluationBtn').hide();
            $('.subjective-score-field').prop('disabled', true);
            $('#modal_feedback').prop('disabled', true);

            // Fetch attempt subjective scores breakdown or just general details?
            // To simplify, if evaluated, we just let them view without submit capability. 
            // We can also let them view anyway.
        } else {
            $('#evaluateModalLabel').html('<i class="bi bi-vector-pen me-2"></i>Evaluate Student Attempt');
            $('#submitEvaluationBtn').show();
            $('.subjective-score-field').prop('disabled', false);
            $('#modal_feedback').prop('disabled', false);
        }

        $('#evaluateModal').modal('show');
    }

    $(document).ready(function() {
        $('#evaluationForm').on('submit', function(e) {
            e.preventDefault();

            const submitBtn = $('#submitEvaluationBtn');
            const origText = submitBtn.html();
            submitBtn.html('<span class="spinner-border spinner-border-sm me-2"></span>Submitting...').prop('disabled', true);

            const attemptId = $('#modal_attempt_id').val();

            $.ajax({
                url: `/school/online-test/results/evaluate/${attemptId}`,
                type: 'POST',
                data: $(this).serialize(),
                success: function(res) {
                    if (res.success) {
                        $('#evaluateModal').modal('hide');
                        alert(res.message);
                        window.location.reload();
                    } else {
                        alert(res.message || 'Error submitting evaluation.');
                        submitBtn.html(origText).prop('disabled', false);
                    }
                },
                error: function(xhr) {
                    alert('Submission failed: ' + (xhr.responseJSON?.message || 'Server error.'));
                    submitBtn.html(origText).prop('disabled', false);
                }
            });
        });
    });

    function generateRanks(testId) {
        if (confirm('Compile and recalculate rankings for all evaluated students on this test?')) {
            $.ajax({
                url: `/school/online-test/results/generate-ranks/${testId}`,
                type: 'POST',
                data: {
                    _token: "{{ csrf_token() }}"
                },
                success: function(res) {
                    alert(res.message);
                    window.location.reload();
                },
                error: function(xhr) {
                    alert('Error compiling ranks: ' + (xhr.responseJSON?.message || 'Server error.'));
                }
            });
        }
    }
</script>
@endsection
