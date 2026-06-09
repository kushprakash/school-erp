@extends('layouts.school')

@section('title', 'Doubt Reports & Analytics - School ERP')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Filter Card -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <h5 class="fw-bold text-dark mb-4"><i class="bi bi-file-earmark-bar-graph text-primary me-2"></i>Doubt Resolution Reports & Analytics</h5>
            <form action="{{ route('school.question.reports') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-4">
                    <label class="form-label text-muted small fw-bold">CLASS</label>
                    <select name="class_id" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="">All Classes</option>
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->class_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label text-muted small fw-bold">SUBJECT</label>
                    <select name="subject_id" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="">All Subjects</option>
                        @foreach($subjects as $sub)
                            <option value="{{ $sub->id }}" {{ request('subject_id') == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 py-2.5 fw-bold"><i class="bi bi-funnel me-2"></i>Filter Logs</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Analytics Dashboard Cards -->
    <div class="col-md-3">
        <div class="card-stat-modern bg-white p-4 d-flex align-items-center shadow-sm border-0" style="border-radius: 12px; min-height: 100px;">
            <div class="stat-icon bg-primary text-white me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; border-radius: 10px; font-size: 20px;">
                <i class="bi bi-patch-question-fill"></i>
            </div>
            <div>
                <h6 class="text-muted small fw-bold mb-1">TOTAL DOUBTS</h6>
                <h3 class="fw-bold mb-0 text-dark">{{ $totalQuestions }} <span class="fs-6 fw-normal text-muted">Questions</span></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-stat-modern bg-white p-4 d-flex align-items-center shadow-sm border-0" style="border-radius: 12px; min-height: 100px;">
            <div class="stat-icon bg-success text-white me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; border-radius: 10px; font-size: 20px;">
                <i class="bi bi-check-circle-fill"></i>
            </div>
            <div>
                <h6 class="text-muted small fw-bold mb-1">SOLVED DOUBTS</h6>
                <h3 class="fw-bold mb-0 text-success">{{ $solvedQuestions }} <span class="fs-6 fw-normal text-muted">Solved</span></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-stat-modern bg-white p-4 d-flex align-items-center shadow-sm border-0" style="border-radius: 12px; min-height: 100px;">
            <div class="stat-icon bg-danger text-white me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; border-radius: 10px; font-size: 20px;">
                <i class="bi bi-exclamation-triangle-fill"></i>
            </div>
            <div>
                <h6 class="text-muted small fw-bold mb-1">UNSOLVED DOUBTS</h6>
                <h3 class="fw-bold mb-0 text-danger">{{ $unsolvedQuestions }} <span class="fs-6 fw-normal text-muted">Active</span></h3>
            </div>
        </div>
    </div>
    <div class="col-md-3">
        <div class="card-stat-modern bg-white p-4 d-flex align-items-center shadow-sm border-0" style="border-radius: 12px; min-height: 100px;">
            <div class="stat-icon bg-info text-white me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; border-radius: 10px; font-size: 20px;">
                <i class="bi bi-percent"></i>
            </div>
            <div>
                <h6 class="text-muted small fw-bold mb-1">SOLVED RATIO</h6>
                <h3 class="fw-bold mb-0 text-info">{{ $solvedRatio }}% <span class="fs-6 fw-normal text-muted">Rate</span></h3>
            </div>
        </div>
    </div>

    <!-- Breakdown Grid -->
    <div class="col-md-6">
        <div class="card-modern shadow-sm border-0 p-4 bg-white" style="border-radius: 12px; min-height: 250px;">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-book-half text-primary me-2"></i>Subject-wise Breakdown</h6>
            <div class="d-flex flex-column gap-3">
                @forelse($subjectBreakdown as $sb)
                    @php
                        $percentage = $totalQuestions > 0 ? round(($sb->total / $totalQuestions) * 100) : 0;
                    @endphp
                    <div>
                        <div class="d-flex justify-content-between mb-1 small fw-semibold">
                            <span>{{ $sb->subject_name }}</span>
                            <span class="text-muted">{{ $sb->total }} ({{ $percentage }}%)</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-primary" role="progressbar" style="width: {{ $percentage }}%" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-5 small">No subject statistics available.</div>
                @endforelse
            </div>
        </div>
    </div>

    <div class="col-md-6">
        <div class="card-modern shadow-sm border-0 p-4 bg-white" style="border-radius: 12px; min-height: 250px;">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-folder-fill text-success me-2"></i>Category-wise Breakdown</h6>
            <div class="d-flex flex-column gap-3">
                @forelse($categoryBreakdown as $cb)
                    @php
                        $percentage = $totalQuestions > 0 ? round(($cb->total / $totalQuestions) * 100) : 0;
                    @endphp
                    <div>
                        <div class="d-flex justify-content-between mb-1 small fw-semibold">
                            <span>{{ $cb->category_name }}</span>
                            <span class="text-muted">{{ $cb->total }} ({{ $percentage }}%)</span>
                        </div>
                        <div class="progress" style="height: 8px;">
                            <div class="progress-bar bg-success" role="progressbar" style="width: {{ $percentage }}%" aria-valuenow="{{ $percentage }}" aria-valuemin="0" aria-valuemax="100"></div>
                        </div>
                    </div>
                @empty
                    <div class="text-center text-muted py-5 small">No category statistics available.</div>
                @endforelse
            </div>
        </div>
    </div>

    <!-- Details Table -->
    <div class="col-12">
        <div class="card-modern p-0 overflow-hidden shadow-sm border-0 bg-white" style="border-radius: 12px;">
            <div class="p-4 border-bottom bg-white d-flex align-items-center justify-content-between">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-list-check text-primary me-2"></i>Doubt List Log Details</h5>
                <span class="badge bg-light text-dark border px-3 py-2 fw-normal">{{ count($logs) }} Entries</span>
            </div>

            <div class="table-responsive-modern">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Title & Subject</th>
                            <th>Student Author</th>
                            <th>Category</th>
                            <th>Sub Date</th>
                            <th>Status</th>
                            <th class="pe-4 text-end">Action</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark text-truncate" style="max-width: 250px;">{{ $log->title }}</div>
                                    <div class="text-muted small">Subject: {{ $log->subject->name ?? 'N/A' }}</div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $log->student->name ?? 'N/A' }}</div>
                                    <div class="text-muted small">Class: {{ $log->student->currentAcademic->class->class_name ?? 'N/A' }}</div>
                                </td>
                                <td>
                                    <span class="badge bg-light text-dark border px-2 py-1 small">{{ $log->category->name ?? 'N/A' }}</span>
                                </td>
                                <td>
                                    <span class="text-secondary small fw-medium">{{ $log->created_at->format('d M Y, h:i A') }}</span>
                                </td>
                                <td>
                                    @if($log->status === 'solved')
                                        <span class="badge bg-success px-2.5 py-1.5"><i class="bi bi-check-circle-fill me-1"></i>Solved</span>
                                    @elseif($log->status === 'active')
                                        <span class="badge bg-warning text-dark px-2.5 py-1.5"><i class="bi bi-chat-text-fill me-1"></i>Active</span>
                                    @else
                                        <span class="badge bg-danger text-white px-2.5 py-1.5"><i class="bi bi-hourglass-split me-1"></i>Pending</span>
                                    @endif
                                </td>
                                <td class="pe-4 text-end">
                                    <a href="{{ route('school.question.show', $log->id) }}" class="btn btn-outline-primary btn-sm px-3 fw-bold">View Thread</a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted fs-3 mb-2"><i class="bi bi-patch-question-fill"></i></div>
                                    <h6 class="fw-semibold text-secondary">No doubt entries match the filter criteria.</h6>
                                    <p class="text-muted small mb-0">Select a class or subject filter to narrow down doubt logs.</p>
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
