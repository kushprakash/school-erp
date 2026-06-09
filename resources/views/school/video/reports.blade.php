@extends('layouts.school')

@section('title', 'Student Watch Analytics - School ERP')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Filter Card -->
    <div class="col-12">
        <div class="card-modern">
            <h5 class="fw-bold text-dark mb-4"><i class="bi bi-file-earmark-bar-graph text-primary me-2"></i>Student Watch Analytics</h5>
            <form action="{{ route('school.video.reports') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-4">
                    <label class="form-label text-muted small fw-bold">CLASS</label>
                    <select name="class_id" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="">All Classes</option>
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}" {{ $classId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label text-muted small fw-bold">RECORDED VIDEO</label>
                    <select name="video_class_id" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="">All Videos</option>
                        @foreach($videos as $v)
                            <option value="{{ $v->id }}" {{ $videoClassId == $v->id ? 'selected' : '' }}>{{ $v->title }} (Class: {{ $v->class->name ?? '' }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 py-2.5 fw-bold"><i class="bi bi-funnel me-2"></i>Generate Report</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Analytics Dashboard Cards -->
    <div class="col-md-4">
        <div class="card-stat-modern bg-white p-4 d-flex align-items-center">
            <div class="stat-icon bg-primary text-white me-3">
                <i class="bi bi-clock-history"></i>
            </div>
            <div>
                <h6 class="text-muted small fw-bold mb-1">TOTAL WATCH TIME</h6>
                <h3 class="fw-bold mb-0 text-dark">{{ $totalMinutesWatched }} <span class="fs-6 fw-normal text-muted">Minutes</span></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-stat-modern bg-white p-4 d-flex align-items-center">
            <div class="stat-icon bg-success text-white me-3">
                <i class="bi bi-patch-check"></i>
            </div>
            <div>
                <h6 class="text-muted small fw-bold mb-1">COMPLETED VIEWS</h6>
                <h3 class="fw-bold mb-0 text-success">{{ $totalCompleted }} <span class="fs-6 fw-normal text-muted">Views</span></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-stat-modern bg-white p-4 d-flex align-items-center">
            <div class="stat-icon bg-info text-white me-3">
                <i class="bi bi-people-fill"></i>
            </div>
            <div>
                <h6 class="text-muted small fw-bold mb-1">ACTIVE STUDENTS</h6>
                <h3 class="fw-bold mb-0 text-info">{{ $totalActiveStudents }} <span class="fs-6 fw-normal text-muted">Students</span></h3>
            </div>
        </div>
    </div>

    <!-- Details Table -->
    <div class="col-12">
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-4 border-bottom bg-white d-flex align-items-center justify-content-between">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-list-check text-primary me-2"></i>Detailed Watch History</h5>
                <span class="badge bg-light text-dark border px-3 py-2 fw-normal">{{ count($logs) }} History Entries</span>
            </div>

            <div class="table-responsive-modern">
                <table class="table table-modern align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Student Details</th>
                            <th>Video Class Title</th>
                            <th>Watch Duration</th>
                            <th>Progress & Status</th>
                            <th class="pe-4">Last Active</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $log->student->name }}</div>
                                    <div class="text-muted small">Admission No: {{ $log->student->admission_no }} | Class: {{ $log->student->currentAcademic->class->name ?? 'N/A' }}</div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark text-truncate" style="max-width: 250px;" title="{{ $log->videoClass->title }}">
                                        {{ $log->videoClass->title }}
                                    </div>
                                    <div class="text-muted small">Subject: {{ $log->videoClass->subject->name ?? 'N/A' }}</div>
                                </td>
                                <td>
                                    @php
                                        $minutes = floor($log->watch_duration / 60);
                                        $seconds = $log->watch_duration % 60;
                                    @endphp
                                    <span class="fw-bold text-dark">{{ $minutes }}m {{ $seconds }}s</span>
                                </td>
                                <td>
                                    @if($log->completed)
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-success text-white px-2.5 py-1.5"><i class="bi bi-check-circle-fill me-1"></i>Completed</span>
                                        </div>
                                    @else
                                        @php
                                            $percent = min(95, round(($log->watch_duration / 600) * 100));
                                        @endphp
                                        <div class="d-flex align-items-center gap-2" style="width: 150px;">
                                            <div class="progress w-100" style="height: 6px; border-radius: 3px;">
                                                <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $percent }}%;" aria-valuenow="{{ $percent }}" aria-valuemin="0" aria-valuemax="100"></div>
                                            </div>
                                            <span class="small text-muted fw-semibold">{{ $percent }}%</span>
                                        </div>
                                    @endif
                                </td>
                                <td class="pe-4 small text-secondary">
                                    {{ $log->updated_at->diffForHumans() }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5">
                                    <div class="text-muted fs-4 mb-2"><i class="bi bi-bar-chart-steps"></i></div>
                                    <div class="text-secondary">No watch history records found.</div>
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
