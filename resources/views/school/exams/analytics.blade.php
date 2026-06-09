@extends('layouts.school')
@section('title', 'Exam & Marks Analytics')
@section('content')
<div class="row text-start">
    <div class="col-12 mb-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="mb-0"><i class="bi bi-bar-chart-line me-2"></i>Filter Class Performance Analytics</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('school.exams.analytics') }}" method="POST">
                    @csrf
                    <div class="row g-3 align-items-end">
                        <div class="col-md-5">
                            <label class="form-label fw-semibold" style="color: #475569;">Select Exam <span class="text-danger">*</span></label>
                            <select name="exam_id" class="form-select form-control-modern bg-light" required>
                                <option value="">-- Choose Exam --</option>
                                @foreach($exams as $ex)
                                    <option value="{{ $ex->id }}" {{ $examId == $ex->id ? 'selected' : '' }}>{{ $ex->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold" style="color: #475569;">Select Class <span class="text-danger">*</span></label>
                            <select name="class_id" class="form-select form-control-modern bg-light" required>
                                <option value="">-- Choose Class --</option>
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}" {{ $classId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100 py-2.5 rounded-3 fw-semibold"><i class="bi bi-pie-chart me-2"></i> View Analytics</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if($examId && $classId && !empty($analyticsData))
    <!-- Metric Cards -->
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm p-4 text-center rounded-3 bg-white">
            <div class="text-muted small fw-semibold uppercase" style="letter-spacing: 0.5px;">TOTAL STUDENTS</div>
            <h2 class="fw-bold text-dark mt-2 mb-0" style="font-size: 32px;">{{ $analyticsData['total_students'] }}</h2>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm p-4 text-center rounded-3 bg-success-subtle border border-success">
            <div class="text-success small fw-semibold uppercase" style="letter-spacing: 0.5px;">PASSED STUDENTS</div>
            <h2 class="fw-bold text-success mt-2 mb-0" style="font-size: 32px;">{{ $analyticsData['passed'] }}</h2>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm p-4 text-center rounded-3 bg-danger-subtle border border-danger">
            <div class="text-danger small fw-semibold uppercase" style="letter-spacing: 0.5px;">FAILED / REPEAT</div>
            <h2 class="fw-bold text-danger mt-2 mb-0" style="font-size: 32px;">{{ $analyticsData['failed'] }}</h2>
        </div>
    </div>
    <div class="col-md-3 mb-4">
        <div class="card border-0 shadow-sm p-4 text-center rounded-3 bg-primary-subtle border border-primary">
            <div class="text-primary small fw-semibold uppercase" style="letter-spacing: 0.5px;">CLASS AVERAGE</div>
            <h2 class="fw-bold text-primary mt-2 mb-0" style="font-size: 32px;">{{ round($analyticsData['average_pct'], 1) }}%</h2>
        </div>
    </div>

    <!-- Leaderboard and Grade Distribution -->
    <div class="col-lg-6 mb-4">
        <div class="card-modern h-100">
            <div class="card-header-modern">
                <h5 class="mb-0"><i class="bi bi-award me-2"></i>Top 5 Performers (Toppers)</h5>
            </div>
            <div class="card-body p-0">
                <ul class="list-group list-group-flush">
                    @foreach($analyticsData['toppers'] as $index => $top)
                    <li class="list-group-item d-flex justify-content-between align-items-center p-3 border-light">
                        <div class="d-flex align-items-center">
                            <span class="badge bg-dark rounded-circle me-3 d-flex align-items-center justify-content-center" style="width: 28px; height: 28px;">{{ $index + 1 }}</span>
                            <span class="fw-bold text-dark">{{ $top->student->name }}</span>
                        </div>
                        <div class="text-end">
                            <span class="fw-bold text-primary">{{ round($top->percentage, 1) }}%</span>
                            <div class="small text-muted">Grade: {{ $top->grade }}</div>
                        </div>
                    </li>
                    @endforeach
                </ul>
            </div>
        </div>
    </div>

    <div class="col-lg-6 mb-4">
        <div class="card-modern h-100">
            <div class="card-header-modern">
                <h5 class="mb-0"><i class="bi bi-grid-3x3-gap me-2"></i>Grade Distribution Analysis</h5>
            </div>
            <div class="card-body p-4">
                <div class="row g-2">
                    @php
                        $availableGrades = ['A1', 'A2', 'B1', 'B2', 'C1', 'C2', 'D', 'E'];
                    @endphp
                    @foreach($availableGrades as $g)
                    <div class="col-6 mb-3">
                        <div class="p-3 border rounded bg-light d-flex justify-content-between align-items-center">
                            <div>
                                <span class="fw-bold text-muted small">Grade</span>
                                <h4 class="mb-0 fw-bold text-primary">{{ $g }}</h4>
                            </div>
                            <div class="text-end">
                                <span class="fw-bold text-muted small">Total</span>
                                <h4 class="mb-0 fw-bold">{{ $analyticsData['grade_distribution'][$g] ?? 0 }}</h4>
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
        </div>
    </div>
    @elseif($examId && $classId)
    <div class="col-12 text-center py-5">
        <div class="card-modern p-5 bg-white shadow-sm border border-light">
            <i class="bi bi-activity text-muted" style="font-size: 3rem;"></i>
            <h4 class="mt-3 fw-bold">No results found to compute metrics!</h4>
            <p class="text-muted mb-0">Ensure that class results are compiled under **Result Generation** first.</p>
        </div>
    </div>
    @endif
</div>
@endsection
