@extends('layouts.school')

@php
    $typeName = 'Test';
    if ($type === 'series') $typeName = 'Test Series';
    elseif ($type === 'mock') $typeName = 'Mock Test';
    elseif ($type === 'exam') $typeName = 'Online Exam';
@endphp

@section('title', 'My ' . $typeName . 's - CBT')

@section('styles')
<style>
    .student-test-card {
        border-radius: 12px;
        background: #ffffff;
        border: 1px solid #e2e8f0;
        transition: transform 0.2s ease, box-shadow 0.2s ease;
    }
    .student-test-card:hover {
        transform: translateY(-2px);
        box-shadow: 0 8px 16px rgba(0,0,0,0.05);
    }
</style>
@endsection

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff; background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%); color: white;">
            <div class="d-flex align-items-center justify-content-between flex-wrap gap-3">
                <div>
                    <h4 class="fw-bold mb-1 text-white"><i class="bi bi-laptop me-2"></i>My {{ $typeName }}s</h4>
                    <p class="mb-0 text-white-50 small">Attempt online assessments, check duration guidelines, and view your scorecard reports.</p>
                </div>
                <div class="bg-white bg-opacity-10 rounded-pill px-4 py-2 text-white small fw-bold">
                    Academic Year - {{ session('school_academic_session_name') ?? 'Current Session' }}
                </div>
            </div>
        </div>
    </div>

    <!-- Active Assessments -->
    <div class="col-12">
        <div class="row g-4">
            @forelse($tests as $t)
                @php
                    $attempt = $t->attempts->first(); // since relationship query filters by student
                    $now = now();
                    $isExpired = false;
                    $notStartedYet = false;
                    
                    if ($type === 'exam') {
                        if ($t->start_datetime && $now->lt($t->start_datetime)) {
                            $notStartedYet = true;
                        }
                        if ($t->end_datetime && $now->gt($t->end_datetime)) {
                            $isExpired = true;
                        }
                    }
                @endphp

                <div class="col-md-6 col-lg-4">
                    <div class="student-test-card p-4 shadow-sm h-100 d-flex flex-column justify-content-between">
                        <div>
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <span class="badge bg-secondary px-2.5 py-1.5 small">{{ $t->questions()->count() }} Questions</span>
                                <span class="badge bg-light text-dark border px-2.5 py-1.5 small">{{ $t->duration_minutes }} Mins</span>
                            </div>

                            <h5 class="fw-bold text-dark mb-2">{{ $t->title }}</h5>
                            <p class="text-secondary small mb-3 text-truncate-3" style="line-height: 1.4;">{{ $t->description ?: 'No syllabus description provided.' }}</p>

                            <!-- Exam windows -->
                            @if($type === 'exam' && ($t->start_datetime || $t->end_datetime))
                                <div class="bg-light rounded p-2.5 mb-3 text-secondary small">
                                    <div class="mb-1"><i class="bi bi-calendar-event me-1"></i>Start: {{ $t->start_datetime ? \Carbon\Carbon::parse($t->start_datetime)->format('Y-m-d h:i A') : 'Always' }}</div>
                                    <div><i class="bi bi-calendar-x me-1"></i>End: {{ $t->end_datetime ? \Carbon\Carbon::parse($t->end_datetime)->format('Y-m-d h:i A') : 'Always' }}</div>
                                </div>
                            @endif

                            <!-- Attempt details -->
                            @if($attempt)
                                <div class="border-top pt-3 mb-3">
                                    <h6 class="fw-bold text-dark small mb-2"><i class="bi bi-info-circle text-primary me-1"></i>Attempt Status</h6>
                                    @if(!$attempt->submitted_at)
                                        <div class="alert alert-warning py-2 px-3 small mb-0 d-flex align-items-center gap-2">
                                            <span class="spinner-border spinner-border-sm"></span>
                                            <span>Session is active! Resume now.</span>
                                        </div>
                                    @elseif(!$attempt->is_evaluated)
                                        <div class="alert alert-info py-2 px-3 small mb-0">
                                            <i class="bi bi-hourglass-split me-1"></i>Evaluation Pending (Subjective Answers)
                                        </div>
                                    @else
                                        <div class="p-3 bg-light rounded small">
                                            <div class="d-flex justify-content-between mb-1">
                                                <span>Score Obtained:</span>
                                                <span class="fw-bold text-dark">{{ number_format($attempt->obtained_marks, 1) }} / {{ number_format($attempt->total_marks, 1) }}</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-1">
                                                <span>Percentage:</span>
                                                <span class="fw-bold text-dark">{{ number_format($attempt->percentage, 1) }}%</span>
                                            </div>
                                            <div class="d-flex justify-content-between mb-1">
                                                <span>Grade:</span>
                                                <span class="fw-bold text-dark">{{ $attempt->grade }}</span>
                                            </div>
                                            @if($attempt->rank)
                                                <div class="d-flex justify-content-between mb-1">
                                                    <span>Rank / Position:</span>
                                                    <span class="badge bg-warning text-dark fw-bold">#{{ $attempt->rank }}</span>
                                                </div>
                                            @endif
                                            <div class="d-flex justify-content-between align-items-center mt-2 border-top pt-2">
                                                <span>Result:</span>
                                                @if($attempt->result_status === 'pass')
                                                    <span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i>PASSED</span>
                                                @else
                                                    <span class="badge bg-danger"><i class="bi bi-x-circle-fill me-1"></i>FAILED</span>
                                                @endif
                                            </div>
                                        </div>
                                    @endif
                                </div>
                            @endif
                        </div>

                        <div class="border-top pt-3 mt-auto">
                            @if(!$attempt)
                                @if($notStartedYet)
                                    <button class="btn btn-secondary w-100 py-2 fw-bold" disabled>
                                        <i class="bi bi-clock me-1"></i>Not Started Yet
                                    </button>
                                @elseif($isExpired)
                                    <button class="btn btn-outline-danger w-100 py-2 fw-bold" disabled>
                                        <i class="bi bi-calendar-x me-1"></i>Exam Expired
                                    </button>
                                @else
                                    <a href="{{ route('school.online_test.exam.take', $t->id) }}" class="btn btn-primary w-100 py-2 fw-bold" onclick="return confirm('Do you want to start the CBT test session? The timer will start immediately.')">
                                        <i class="bi bi-play-fill me-1"></i>Start Test
                                    </a>
                                @endif
                            @elseif(!$attempt->submitted_at)
                                <a href="{{ route('school.online_test.exam.take', $t->id) }}" class="btn btn-warning text-dark w-100 py-2 fw-bold">
                                    <i class="bi bi-arrow-right-circle me-1"></i>Resume Test
                                </a>
                            @else
                                <button class="btn btn-success text-white w-100 py-2 fw-bold" disabled>
                                    <i class="bi bi-check-circle-fill me-1"></i>Attempt Completed
                                </button>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center py-5">
                    <div class="card-modern py-5 bg-white shadow-sm border-0" style="border-radius: 12px;">
                        <i class="bi bi-laptop-fill text-muted display-4 mb-3 d-block"></i>
                        <h5 class="fw-bold text-dark">No {{ $typeName }}s Available</h5>
                        <p class="text-secondary small">Your teacher hasn't scheduled or published any tests in this category yet.</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</div>
@endsection
