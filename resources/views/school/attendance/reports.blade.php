@extends('layouts.school')

@section('title', 'Attendance Reports')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Date Filter Panel -->
    <div class="col-12">
        <div class="card-modern p-4">
            <h5 class="fw-bold text-dark mb-4"><i class="bi bi-bar-chart-line text-primary me-2"></i>Attendance Statistics Dashboard</h5>
            <form action="{{ route('school.attendance.reports') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-9">
                    <label class="form-label text-muted small fw-bold">REPORT DATE</label>
                    <input type="date" name="date" class="form-control form-control-modern" value="{{ $date }}" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100 py-2.5 shadow-sm"><i class="bi bi-search me-2"></i>Generate Report</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Summary Cards -->
    <div class="col-12">
        <div class="row g-4">
            <!-- Students Summary Card -->
            <div class="col-md-4">
                <div class="card-modern p-4 d-flex flex-column h-100 justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-primary-soft text-primary px-2.5 py-1.5 fw-bold"><i class="bi bi-people me-1"></i>STUDENTS</span>
                            <span class="text-muted small">Date: {{ \Carbon\Carbon::parse($date)->format('d M Y') }}</span>
                        </div>
                        <h2 class="fw-bold text-dark mb-1">{{ $studentStats['total'] }}</h2>
                        <p class="text-muted small mb-4">Total Students Tracked</p>
                    </div>

                    @if($studentStats['total'] > 0)
                        @php
                            $pPercent = round(($studentStats['present'] / $studentStats['total']) * 100);
                            $aPercent = round(($studentStats['absent'] / $studentStats['total']) * 100);
                            $lPercent = round(($studentStats['late'] / $studentStats['total']) * 100);
                            $hPercent = round(($studentStats['half_day'] / $studentStats['total']) * 100);
                        @endphp
                        <div>
                            <div class="mb-2">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="text-success fw-bold">Present</span>
                                    <span>{{ $studentStats['present'] }} ({{ $pPercent }}%)</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $pPercent }}%"></div>
                                </div>
                            </div>
                            <div class="mb-2">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="text-danger fw-bold">Absent</span>
                                    <span>{{ $studentStats['absent'] }} ({{ $aPercent }}%)</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $aPercent }}%"></div>
                                </div>
                            </div>
                            <div class="mb-2">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="text-warning fw-bold">Late</span>
                                    <span>{{ $studentStats['late'] }} ({{ $lPercent }}%)</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $lPercent }}%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="text-info fw-bold">Half Day</span>
                                    <span>{{ $studentStats['half_day'] }} ({{ $hPercent }}%)</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-info" role="progressbar" style="width: {{ $hPercent }}%"></div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted small bg-light rounded">
                            <i class="bi bi-slash-circle me-1"></i>No data recorded for this date.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Teachers Summary Card -->
            <div class="col-md-4">
                <div class="card-modern p-4 d-flex flex-column h-100 justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-warning-soft text-warning px-2.5 py-1.5 fw-bold"><i class="bi bi-person-badge me-1"></i>TEACHERS</span>
                            <span class="text-muted small">Date: {{ \Carbon\Carbon::parse($date)->format('d M Y') }}</span>
                        </div>
                        <h2 class="fw-bold text-dark mb-1">{{ $teacherStats['total'] }}</h2>
                        <p class="text-muted small mb-4">Total Teachers Tracked</p>
                    </div>

                    @if($teacherStats['total'] > 0)
                        @php
                            $pPercent = round(($teacherStats['present'] / $teacherStats['total']) * 100);
                            $aPercent = round(($teacherStats['absent'] / $teacherStats['total']) * 100);
                            $lPercent = round(($teacherStats['late'] / $teacherStats['total']) * 100);
                            $hPercent = round(($teacherStats['half_day'] / $teacherStats['total']) * 100);
                        @endphp
                        <div>
                            <div class="mb-2">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="text-success fw-bold">Present</span>
                                    <span>{{ $teacherStats['present'] }} ({{ $pPercent }}%)</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $pPercent }}%"></div>
                                </div>
                            </div>
                            <div class="mb-2">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="text-danger fw-bold">Absent</span>
                                    <span>{{ $teacherStats['absent'] }} ({{ $aPercent }}%)</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $aPercent }}%"></div>
                                </div>
                            </div>
                            <div class="mb-2">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="text-warning fw-bold">Late</span>
                                    <span>{{ $teacherStats['late'] }} ({{ $lPercent }}%)</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $lPercent }}%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="text-info fw-bold">Half Day</span>
                                    <span>{{ $teacherStats['half_day'] }} ({{ $hPercent }}%)</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-info" role="progressbar" style="width: {{ $hPercent }}%"></div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted small bg-light rounded">
                            <i class="bi bi-slash-circle me-1"></i>No data recorded for this date.
                        </div>
                    @endif
                </div>
            </div>

            <!-- Staff Summary Card -->
            <div class="col-md-4">
                <div class="card-modern p-4 d-flex flex-column h-100 justify-content-between">
                    <div>
                        <div class="d-flex justify-content-between align-items-center mb-3">
                            <span class="badge bg-info-soft text-info px-2.5 py-1.5 fw-bold"><i class="bi bi-briefcase me-1"></i>STAFF</span>
                            <span class="text-muted small">Date: {{ \Carbon\Carbon::parse($date)->format('d M Y') }}</span>
                        </div>
                        <h2 class="fw-bold text-dark mb-1">{{ $staffStats['total'] }}</h2>
                        <p class="text-muted small mb-4">Total Staff Tracked</p>
                    </div>

                    @if($staffStats['total'] > 0)
                        @php
                            $pPercent = round(($staffStats['present'] / $staffStats['total']) * 100);
                            $aPercent = round(($staffStats['absent'] / $staffStats['total']) * 100);
                            $lPercent = round(($staffStats['late'] / $staffStats['total']) * 100);
                            $hPercent = round(($staffStats['half_day'] / $staffStats['total']) * 100);
                        @endphp
                        <div>
                            <div class="mb-2">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="text-success fw-bold">Present</span>
                                    <span>{{ $staffStats['present'] }} ({{ $pPercent }}%)</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-success" role="progressbar" style="width: {{ $pPercent }}%"></div>
                                </div>
                            </div>
                            <div class="mb-2">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="text-danger fw-bold">Absent</span>
                                    <span>{{ $staffStats['absent'] }} ({{ $aPercent }}%)</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-danger" role="progressbar" style="width: {{ $aPercent }}%"></div>
                                </div>
                            </div>
                            <div class="mb-2">
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="text-warning fw-bold">Late</span>
                                    <span>{{ $staffStats['late'] }} ({{ $lPercent }}%)</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-warning" role="progressbar" style="width: {{ $lPercent }}%"></div>
                                </div>
                            </div>
                            <div>
                                <div class="d-flex justify-content-between small mb-1">
                                    <span class="text-info fw-bold">Half Day</span>
                                    <span>{{ $staffStats['half_day'] }} ({{ $hPercent }}%)</span>
                                </div>
                                <div class="progress" style="height: 6px;">
                                    <div class="progress-bar bg-info" role="progressbar" style="width: {{ $hPercent }}%"></div>
                                </div>
                            </div>
                        </div>
                    @else
                        <div class="text-center py-4 text-muted small bg-light rounded">
                            <i class="bi bi-slash-circle me-1"></i>No data recorded for this date.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
