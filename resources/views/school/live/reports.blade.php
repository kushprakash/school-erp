@extends('layouts.school')

@section('title', 'Live Class Reports - School ERP')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Filter Card -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <h5 class="fw-bold text-dark mb-4"><i class="bi bi-file-earmark-bar-graph text-primary me-2"></i>Live Class Attendance Reports</h5>
            <form action="{{ route('school.live.reports') }}" method="POST" class="row g-3">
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
                    <label class="form-label text-muted small fw-bold">LIVE LECTURE</label>
                    <select name="live_class_id" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="">All Live Lectures</option>
                        @foreach($liveClasses as $lc)
                            <option value="{{ $lc->id }}" {{ $liveClassId == $lc->id ? 'selected' : '' }}>
                                {{ $lc->title }} (Class: {{ $lc->class->name ?? 'N/A' }} | Date: {{ $lc->start_time->format('d M') }})
                            </option>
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
    <div class="col-md-4">
        <div class="card-stat-modern bg-white p-4 d-flex align-items-center shadow-sm border-0" style="border-radius: 12px; min-height: 100px;">
            <div class="stat-icon bg-primary text-white me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; border-radius: 10px; font-size: 20px;">
                <i class="bi bi-person-check-fill"></i>
            </div>
            <div>
                <h6 class="text-muted small fw-bold mb-1">TOTAL ATTENDANCE LOGS</h6>
                <h3 class="fw-bold mb-0 text-dark">{{ $totalJoins }} <span class="fs-6 fw-normal text-muted">Joins</span></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-stat-modern bg-white p-4 d-flex align-items-center shadow-sm border-0" style="border-radius: 12px; min-height: 100px;">
            <div class="stat-icon bg-success text-white me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; border-radius: 10px; font-size: 20px;">
                <i class="bi bi-clock-history"></i>
            </div>
            <div>
                <h6 class="text-muted small fw-bold mb-1">TOTAL DURATION</h6>
                <h3 class="fw-bold mb-0 text-success">{{ $totalHours }} <span class="fs-6 fw-normal text-muted">Hours</span></h3>
            </div>
        </div>
    </div>
    <div class="col-md-4">
        <div class="card-stat-modern bg-white p-4 d-flex align-items-center shadow-sm border-0" style="border-radius: 12px; min-height: 100px;">
            <div class="stat-icon bg-info text-white me-3 d-flex align-items-center justify-content-center" style="width: 48px; height: 48px; border-radius: 10px; font-size: 20px;">
                <i class="bi bi-people-fill"></i>
            </div>
            <div>
                <h6 class="text-muted small fw-bold mb-1">ACTIVE STUDENTS</h6>
                <h3 class="fw-bold mb-0 text-info">{{ $activeStudents }} <span class="fs-6 fw-normal text-muted">Students</span></h3>
            </div>
        </div>
    </div>

    <!-- Details Table -->
    <div class="col-12">
        <div class="card-modern p-0 overflow-hidden shadow-sm border-0 bg-white" style="border-radius: 12px;">
            <div class="p-4 border-bottom bg-white d-flex align-items-center justify-content-between">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-list-check text-primary me-2"></i>Student Join & Duration Details</h5>
                <span class="badge bg-light text-dark border px-3 py-2 fw-normal">{{ count($logs) }} Entries</span>
            </div>

            <div class="table-responsive-modern">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Student Details</th>
                            <th>Live Class / Platform</th>
                            <th>Meeting Host</th>
                            <th>Joined & Last Active</th>
                            <th>Time Spent</th>
                            <th class="pe-4">Attendance Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            @php
                                $lc = $log->liveClass;
                                $minutes = floor($log->duration / 60);
                                $seconds = $log->duration % 60;
                                $durationFormatted = "{$minutes}m {$seconds}s";
                                
                                // Calculate presence ratio if meeting duration is available
                                $ratio = 0;
                                if ($lc && $lc->duration > 0) {
                                    $targetSeconds = $lc->duration * 60;
                                    $ratio = min(100, round(($log->duration / $targetSeconds) * 100));
                                }
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $log->student->name ?? 'Unknown Student' }}</div>
                                    <div class="text-muted small">
                                        Adm No: {{ $log->student->admission_no ?? 'N/A' }} | Class: {{ $log->student->currentAcademic->class->name ?? 'N/A' }}
                                    </div>
                                </td>
                                <td>
                                    <div class="fw-bold text-dark text-truncate" style="max-width: 250px;" title="{{ $lc->title ?? 'N/A' }}">
                                        {{ $lc->title ?? 'Deleted Lecture' }}
                                    </div>
                                    <div class="text-secondary small d-flex align-items-center gap-1">
                                        @if($lc)
                                            @if($lc->live_type === 'zoom')
                                                <span class="badge bg-primary-subtle text-primary border border-primary-subtle px-2 py-0.5" style="font-size: 10px;">Zoom</span>
                                            @elseif($lc->live_type === 'youtube_live')
                                                <span class="badge bg-danger-subtle text-danger border border-danger-subtle px-2 py-0.5" style="font-size: 10px;">YouTube</span>
                                            @else
                                                <span class="badge bg-info-subtle text-info border border-info-subtle px-2 py-0.5" style="font-size: 10px;">Google Meet</span>
                                            @endif
                                            <span>Sub: {{ $lc->subject->name ?? 'N/A' }}</span>
                                        @endif
                                    </div>
                                </td>
                                <td>
                                    @if($lc && $lc->teacher)
                                        <div class="fw-bold text-dark" style="font-size: 13px;">{{ $lc->teacher->name }}</div>
                                        <div class="text-muted small" style="font-size: 11px;">Host / Presenter</div>
                                    @else
                                        <div class="text-muted">N/A</div>
                                    @endif
                                </td>
                                <td>
                                    <div class="text-dark fw-medium" style="font-size: 13px;">
                                        <span class="text-muted">In:</span> {{ $log->joined_at ? $log->joined_at->format('h:i:s A') : 'N/A' }}
                                    </div>
                                    <div class="text-secondary small" style="font-size: 11px;">
                                        <span class="text-muted">Last Active:</span> {{ $log->left_at ? $log->left_at->diffForHumans() : 'N/A' }}
                                    </div>
                                </td>
                                <td>
                                    <span class="fw-bold text-dark fs-6">{{ $durationFormatted }}</span>
                                    @if($lc)
                                        <div class="text-muted small" style="font-size: 11px;">Target: {{ $lc->duration }} mins</div>
                                    @endif
                                </td>
                                <td class="pe-4">
                                    @if($ratio >= 75)
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-success text-white px-2.5 py-1.5"><i class="bi bi-check-circle-fill me-1"></i>Full ({{ $ratio }}%)</span>
                                        </div>
                                    @elseif($ratio >= 40)
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-warning text-dark px-2.5 py-1.5"><i class="bi bi-exclamation-triangle-fill me-1"></i>Partial ({{ $ratio }}%)</span>
                                        </div>
                                    @else
                                        <div class="d-flex align-items-center gap-2">
                                            <span class="badge bg-danger text-white px-2.5 py-1.5"><i class="bi bi-x-circle-fill me-1"></i>Short ({{ $ratio }}%)</span>
                                        </div>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5">
                                    <div class="text-muted fs-3 mb-2"><i class="bi bi-calendar-x"></i></div>
                                    <h6 class="fw-semibold text-secondary">No attendance logs found for current filter selections.</h6>
                                    <p class="text-muted small mb-0">Attendance heartbeats are logged every 30 seconds when students join zoom or youtube live classes.</p>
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
