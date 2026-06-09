@extends('layouts.school')

@section('title', 'Transport Reports')

@section('content')
<div class="row g-4 mb-4 animate-slide-up">
    <!-- Stat Card: Total Dues -->
    <div class="col-md-4">
        <div class="card-modern p-3 d-flex align-items-center gap-3">
            <div class="bg-primary bg-opacity-10 text-primary p-3 rounded-3">
                <i class="bi bi-wallet2 fs-3"></i>
            </div>
            <div>
                <h6 class="text-muted small fw-bold mb-1">TOTAL DUES GENERATED</h6>
                <h3 class="fw-bold text-dark mb-0">₹{{ number_format($totalDues, 2) }}</h3>
            </div>
        </div>
    </div>

    <!-- Stat Card: Total Paid -->
    <div class="col-md-4">
        <div class="card-modern p-3 d-flex align-items-center gap-3">
            <div class="bg-success bg-opacity-10 text-success p-3 rounded-3">
                <i class="bi bi-cash-stack fs-3"></i>
            </div>
            <div>
                <h6 class="text-muted small fw-bold mb-1">TOTAL COLLECTION</h6>
                <h3 class="fw-bold text-success mb-0">₹{{ number_format($paidDues, 2) }}</h3>
            </div>
        </div>
    </div>

    <!-- Stat Card: Pending Dues -->
    <div class="col-md-4">
        <div class="card-modern p-3 d-flex align-items-center gap-3">
            <div class="bg-danger bg-opacity-10 text-danger p-3 rounded-3">
                <i class="bi bi-exclamation-triangle fs-3"></i>
            </div>
            <div>
                <h6 class="text-muted small fw-bold mb-1">PENDING BALANCE</h6>
                <h3 class="fw-bold text-danger mb-0">₹{{ number_format($unpaidDues, 2) }}</h3>
            </div>
        </div>
    </div>
</div>

<div class="row g-4">
    <!-- Route-wise Student Counts -->
    <div class="col-lg-6">
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-3 bg-light border-bottom">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-map-fill text-primary me-2"></i>Route-wise Student Counts</h6>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Route Title</th>
                            <th>Start Point</th>
                            <th>End Point</th>
                            <th class="text-end pe-4">Assigned Students</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($routeReport as $rr)
                            <tr>
                                <td class="ps-4 fw-bold text-dark">{{ $rr->route_title }}</td>
                                <td>{{ $rr->start_place ?? '-' }}</td>
                                <td>{{ $rr->end_place ?? '-' }}</td>
                                <td class="text-end pe-4"><span class="badge bg-primary rounded-pill px-3 py-1.5 fw-bold">{{ $rr->student_count }}</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">No route metrics available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Vehicle Occupancy Report -->
    <div class="col-lg-6">
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-3 bg-light border-bottom">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-bus-front-fill text-primary me-2"></i>Vehicle Occupancy Report</h6>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Vehicle No</th>
                            <th>Model / Type</th>
                            <th>Driver</th>
                            <th class="text-end pe-4">Occupied Seats</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vehicleReport as $vr)
                            <tr>
                                <td class="ps-4 fw-bold text-dark">{{ $vr->vehicle_no }}</td>
                                <td>{{ $vr->vehicle_model ?? '-' }}</td>
                                <td>{{ $vr->driver ? $vr->driver->name : 'Unassigned' }}</td>
                                <td class="text-end pe-4">
                                    <span class="badge bg-success rounded-pill px-3 py-1.5 fw-bold">{{ $vr->assigned_students_count }}</span>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">No vehicle metrics available.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Transport Attendance Report Section -->
<div class="row g-4 mt-2">
    <div class="col-12">
        <div class="card-modern p-4">
            <div class="d-flex flex-wrap justify-content-between align-items-center gap-3 border-bottom pb-3 mb-4">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-calendar-check text-primary me-2"></i>Daily Transport Attendance Report</h5>
                
                <!-- Quick Attendance Stats -->
                <div class="d-flex flex-wrap gap-2">
                    <span class="badge bg-light text-dark border px-3 py-2 fw-semibold">Total Marked: <strong class="text-primary">{{ $totalMarked }}</strong></span>
                    <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-20 px-3 py-2 fw-semibold">Present: <strong>{{ $totalPresent }}</strong></span>
                    <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-20 px-3 py-2 fw-semibold">Absent: <strong>{{ $totalAbsent }}</strong></span>
                    <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-20 px-3 py-2 fw-semibold">Late: <strong>{{ $totalLate }}</strong></span>
                </div>
            </div>

            <!-- Attendance Filters Form -->
            <form action="{{ route('school.transport.reports') }}" method="GET" class="row g-3 align-items-end mb-4">
                <div class="col-md-4">
                    <label class="form-label text-muted small fw-bold">ATTENDANCE DATE</label>
                    <input type="date" name="att_date" class="form-control form-control-modern" value="{{ $attDate }}" required>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-muted small fw-bold">ROUTE (OPTIONAL)</label>
                    <select name="att_route_id" class="form-select form-control-modern">
                        <option value="">-- All Routes --</option>
                        @foreach($routes as $r)
                            <option value="{{ $r->id }}" {{ $attRoute == $r->id ? 'selected' : '' }}>{{ $r->route_title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100 py-2.5 shadow-sm"><i class="bi bi-search me-2"></i>Filter Attendance</button>
                </div>
            </form>

            <!-- Attendance List Table -->
            <div class="table-responsive-modern border rounded overflow-hidden">
                <table class="table table-modern align-middle mb-0" id="attendanceReportTable">
                    <thead>
                         <tr>
                             <th class="ps-4">Student</th>
                             <th>Class / Sec</th>
                             <th>Route & Stop</th>
                             <th>Attendance Status</th>
                             <th>Remarks</th>
                             <th class="text-end pe-4">Date</th>
                         </tr>
                    </thead>
                    <tbody>
                         @forelse($attendanceRecords as $ar)
                             <tr>
                                 <td class="ps-4">
                                     <div class="fw-bold text-dark">{{ $ar->student ? $ar->student->name : '-' }}</div>
                                     <div class="small text-muted mt-0.5">Adm No: {{ $ar->student ? $ar->student->admission_no : '-' }}</div>
                                 </td>
                                 <td>
                                     @php
                                         $acad = $ar->student && $ar->student->academics ? $ar->student->academics->first() : null;
                                     @endphp
                                     @if($acad)
                                         {{ $acad->schoolClass->name ?? '-' }} ({{ $acad->section->name ?? '-' }})
                                     @else
                                         <span class="text-muted small">N/A</span>
                                     @endif
                                 </td>
                                 <td>
                                     <div class="fw-semibold">{{ $ar->route ? $ar->route->route_title : '-' }}</div>
                                     <div class="small text-muted mt-0.5">Stop: {{ $ar->stop ? $ar->stop->stop_name : '-' }}</div>
                                 </td>
                                 <td>
                                     @if($ar->status === 'present')
                                         <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-20 px-2.5 py-1 fw-bold"><i class="bi bi-check-circle-fill me-1"></i>Present</span>
                                     @elseif($ar->status === 'absent')
                                         <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-20 px-2.5 py-1 fw-bold"><i class="bi bi-x-circle-fill me-1"></i>Absent</span>
                                     @elseif($ar->status === 'late')
                                         <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-20 px-2.5 py-1 fw-bold"><i class="bi bi-clock-fill me-1"></i>Late</span>
                                     @else
                                         <span class="badge bg-secondary px-2.5 py-1 fw-bold">{{ ucfirst($ar->status) }}</span>
                                     @endif
                                 </td>
                                 <td class="text-muted small">{{ $ar->remarks ?? '-' }}</td>
                                 <td class="text-end pe-4 small">{{ \Carbon\Carbon::parse($ar->attendance_date)->format('d M Y') }}</td>
                             </tr>
                         @empty
                             <tr>
                                 <td colspan="6" class="text-center py-4 text-muted">No transport attendance records found for this date.</td>
                             </tr>
                         @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
