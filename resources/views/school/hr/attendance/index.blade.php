@extends('layouts.school')

@section('title', 'Mark Employee Attendance - Human Resource')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <h5 class="fw-bold text-dark mb-1"><i class="bi bi-calendar-check text-primary me-2"></i>Mark Employee Attendance</h5>
            <p class="text-secondary small mb-0">Select a department and date to load and mark attendance for active staff members.</p>
        </div>
    </div>

    <!-- Filter Card -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4 bg-white" style="border-radius: 12px;">
            <form action="/school/hr/attendance" method="GET" class="row g-3">
                <div class="col-md-5">
                    <label class="form-label text-muted small fw-bold">DEPARTMENT <span class="text-danger">*</span></label>
                    <select name="department_id" class="form-select form-control-modern" required onchange="this.form.submit()">
                        <option value="" disabled {{ !$deptId ? 'selected' : '' }}>-- Choose Department --</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ $deptId == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-5">
                    <label class="form-label text-muted small fw-bold">DATE</label>
                    <input type="date" name="date" class="form-control form-control-modern" value="{{ $date }}" onchange="this.form.submit()">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 py-2.5 fw-bold"><i class="bi bi-search me-2"></i>Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Attendance marking grid -->
    @if($deptId)
        <div class="col-12">
            @if(session('success'))
                <div class="alert alert-success border-0 shadow-sm rounded-3 mb-3">
                    <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
                </div>
            @endif
            @if(session('error'))
                <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-3">
                    <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
                </div>
            @endif

            <form action="/school/hr/attendance/store" method="POST">
                @csrf
                <input type="hidden" name="attendance_date" value="{{ $date }}">
                
                <div class="card-modern shadow-sm border-0 p-0 overflow-hidden bg-white" style="border-radius: 12px;">
                    <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-list-task text-primary me-2"></i>Staff List ({{ count($employees) }} active)</h6>
                        <button type="submit" class="btn btn-success text-white btn-sm px-4 fw-bold"><i class="bi bi-save me-1"></i>Save Attendance</button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-modern align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Employee</th>
                                    <th>Designation</th>
                                    <th>Status Details</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($employees as $emp)
                                    @php
                                        $record = $emp->attendance->first();
                                        $status = $record ? $record->status : 'present';
                                        $inTime = $record ? $record->in_time : '09:00';
                                        $outTime = $record ? $record->out_time : '17:00';
                                        $remarks = $record ? $record->remarks : '';
                                    @endphp
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark">{{ $emp->name }}</div>
                                            <div class="small text-secondary">{{ $emp->employee_code }}</div>
                                        </td>
                                        <td class="text-dark">{{ $emp->designation->name ?? 'N/A' }}</td>
                                        <td>
                                            <div class="d-flex align-items-center gap-3">
                                                <div class="btn-group" role="group">
                                                    <input type="radio" class="btn-check" name="attendance[{{ $emp->id }}][status]" id="status_{{ $emp->id }}_present" value="present" {{ $status === 'present' ? 'checked' : '' }}>
                                                    <label class="btn btn-outline-success btn-sm px-3" for="status_{{ $emp->id }}_present">Present</label>

                                                    <input type="radio" class="btn-check" name="attendance[{{ $emp->id }}][status]" id="status_{{ $emp->id }}_absent" value="absent" {{ $status === 'absent' ? 'checked' : '' }}>
                                                    <label class="btn btn-outline-danger btn-sm px-3" for="status_{{ $emp->id }}_absent">Absent</label>

                                                    <input type="radio" class="btn-check" name="attendance[{{ $emp->id }}][status]" id="status_{{ $emp->id }}_late" value="late" {{ $status === 'late' ? 'checked' : '' }}>
                                                    <label class="btn btn-outline-warning btn-sm px-3 text-dark" for="status_{{ $emp->id }}_late">Late</label>

                                                    <input type="radio" class="btn-check" name="attendance[{{ $emp->id }}][status]" id="status_{{ $emp->id }}_leave" value="leave" {{ $status === 'leave' ? 'checked' : '' }}>
                                                    <label class="btn btn-outline-secondary btn-sm px-3" for="status_{{ $emp->id }}_leave">Leave</label>
                                                </div>
                                                
                                                <div class="d-flex align-items-center gap-1">
                                                    <input type="time" name="attendance[{{ $emp->id }}][in_time]" class="form-control form-control-sm" value="{{ $inTime }}" style="width: 100px;">
                                                    <span class="text-muted small">to</span>
                                                    <input type="time" name="attendance[{{ $emp->id }}][out_time]" class="form-control form-control-sm" value="{{ $outTime }}" style="width: 100px;">
                                                </div>
                                            </div>
                                        </td>
                                        <td class="pe-4">
                                            <input type="text" name="attendance[{{ $emp->id }}][remarks]" class="form-control form-control-sm" value="{{ $remarks }}" placeholder="e.g. On-time" style="max-width: 200px;">
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-5 text-muted">No active staff registered under this department.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </form>
        </div>
    @endif
</div>
@endsection
