@extends('layouts.school')

@section('title', 'My CBT Results')

@section('styles')
<style>
    .result-row {
        transition: background-color 0.15s ease;
    }
    .result-row:hover {
        background-color: #f8fafc;
    }
</style>
@endsection

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff; background: linear-gradient(135deg, #11998e 0%, #38ef7d 100%); color: white;">
            <div>
                <h4 class="fw-bold mb-1 text-white"><i class="bi bi-award-fill me-2"></i>My CBT Results & Analytics</h4>
                <p class="mb-0 text-white-50 small">Track your progress, scores, percentage trends, and compiled ranks across all online assessments.</p>
            </div>
        </div>
    </div>

    <!-- Results Table -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div class="table-responsive">
                <table class="table table-hover align-middle table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th>Test / Exam Name</th>
                            <th>Type</th>
                            <th>Date Attempted</th>
                            <th style="width: 140px;">Total Marks</th>
                            <th style="width: 140px;">Obtained Marks</th>
                            <th style="width: 120px;">Percentage</th>
                            <th style="width: 100px;">Grade</th>
                            <th style="width: 100px;">Rank</th>
                            <th style="width: 140px;" class="text-center">Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attempts as $a)
                            <tr class="result-row">
                                <td class="fw-bold text-dark">{{ $a->test->title ?? 'N/A' }}</td>
                                <td>
                                    <span class="badge bg-secondary">
                                        @if($a->test->test_type === 'series') Test Series
                                        @elseif($a->test->test_type === 'mock') Mock Test
                                        @else Online Exam
                                        @endif
                                    </span>
                                </td>
                                <td>{{ $a->submitted_at ? $a->submitted_at->format('Y-m-d h:i A') : 'In Progress' }}</td>
                                <td>{{ number_format($a->total_marks, 1) }}</td>
                                <td>
                                    @if($a->submitted_at)
                                        <strong class="text-dark">{{ number_format($a->obtained_marks, 1) }}</strong>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>
                                    @if($a->is_evaluated)
                                        <strong>{{ number_format($a->percentage, 1) }}%</strong>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td>{{ $a->grade ?? '-' }}</td>
                                <td>
                                    @if($a->rank)
                                        <span class="badge bg-warning text-dark fw-bold">#{{ $a->rank }}</span>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                                <td class="text-center">
                                    @if(!$a->submitted_at)
                                        <span class="badge bg-warning text-dark">In Progress</span>
                                    @elseif(!$a->is_evaluated)
                                        <span class="badge bg-info text-white">Pending Evaluation</span>
                                    @elseif($a->result_status === 'pass')
                                        <span class="badge bg-success"><i class="bi bi-check-circle-fill me-1"></i>PASSED</span>
                                    @else
                                        <span class="badge bg-danger"><i class="bi bi-x-circle-fill me-1"></i>FAILED</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="9" class="text-center py-5 text-secondary small">
                                    <i class="bi bi-award display-4 d-block mb-3 text-muted"></i>
                                    You have not submitted any online tests yet. Go to Mock Tests or Exams to start.
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
