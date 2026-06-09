@extends('layouts.school')

@section('title', 'Transport Attendance')

@section('content')
<div class="card-modern mb-4">
    <div class="card-header-modern pb-3 border-bottom mb-3">
        <h5 class="fw-bold text-dark mb-1"><i class="bi bi-calendar-check text-primary me-2"></i>Mark Transport Attendance</h5>
        <p class="text-muted small mb-0">Select route, stop and date to search students assigned to transport</p>
    </div>
    
    <form action="{{ route('school.transport.attendance') }}" method="GET">
        <div class="row g-3">
            <div class="col-md-3">
                <label class="form-label text-muted small fw-bold">ROUTE</label>
                <select name="route_id" class="form-select form-control-modern" required>
                    <option value="">-- Choose Route --</option>
                    @foreach($routes as $r)
                        <option value="{{ $r->id }}" {{ $route_id == $r->id ? 'selected' : '' }}>{{ $r->route_title }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label text-muted small fw-bold">STOP</label>
                <select name="stop_id" class="form-select form-control-modern" required>
                    <option value="">-- Choose Stop --</option>
                    @foreach($stops as $s)
                        <option value="{{ $s->id }}" {{ $stop_id == $s->id ? 'selected' : '' }}>{{ $s->stop_name }}</option>
                    @endforeach
                </select>
            </div>
            <div class="col-md-3">
                <label class="form-label text-muted small fw-bold">DATE</label>
                <input type="date" name="date" class="form-control form-control-modern" value="{{ $date }}" required>
            </div>
            <div class="col-md-3 d-flex align-items-end">
                <button type="submit" class="btn btn-primary w-100 py-2.5 shadow-sm"><i class="bi bi-search me-2"></i>Filter Students</button>
            </div>
        </div>
    </form>
</div>

@if($route_id && $stop_id)
    <div class="card-modern p-0 overflow-hidden">
        <form action="{{ route('school.transport.attendance.store') }}" method="POST">
            @csrf
            <input type="hidden" name="route_id" value="{{ $route_id }}">
            <input type="hidden" name="stop_id" value="{{ $stop_id }}">
            <input type="hidden" name="attendance_date" value="{{ $date }}">

            <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-people text-primary me-2"></i>Student List ({{ count($students) }} assigned)</h6>
                <div class="d-flex gap-2">
                    <select name="vehicle_id" class="form-select form-select-sm" required style="width: 200px;">
                        <option value="">-- Select Vehicle --</option>
                        @foreach($vehicles as $v)
                            <option value="{{ $v->id }}">{{ $v->vehicle_no }}</option>
                        @endforeach
                    </select>
                    <button type="submit" class="btn btn-sm btn-success px-4"><i class="bi bi-save me-1"></i> Save Attendance</button>
                </div>
            </div>

            <div class="table-responsive-modern">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Student</th>
                            <th>Class/Sec</th>
                            <th>Status Details</th>
                            <th>Remarks</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $st)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $st->student->name }}</div>
                                    <div class="small text-muted mt-0.5">Adm No: {{ $st->student->admission_no }}</div>
                                </td>
                                <td>
                                    {{ $st->student->currentAcademic->schoolClass->class_name ?? '-' }} ({{ $st->student->currentAcademic->section->section_name ?? '-' }})
                                </td>
                                <td>
                                    <div class="btn-group" role="group" aria-label="Attendance status">
                                        <input type="radio" class="btn-check" name="attendance[{{ $st->student_id }}][status]" id="att_{{ $st->student_id }}_present" value="present" {{ $st->attendance_status == 'present' ? 'checked' : '' }}>
                                        <label class="btn btn-outline-success btn-sm px-3" for="att_{{ $st->student_id }}_present">Present</label>

                                        <input type="radio" class="btn-check" name="attendance[{{ $st->student_id }}][status]" id="att_{{ $st->student_id }}_absent" value="absent" {{ $st->attendance_status == 'absent' ? 'checked' : '' }}>
                                        <label class="btn btn-outline-danger btn-sm px-3" for="att_{{ $st->student_id }}_absent">Absent</label>

                                        <input type="radio" class="btn-check" name="attendance[{{ $st->student_id }}][status]" id="att_{{ $st->student_id }}_late" value="late" {{ $st->attendance_status == 'late' ? 'checked' : '' }}>
                                        <label class="btn btn-outline-warning btn-sm px-3" for="att_{{ $st->student_id }}_late">Late</label>
                                    </div>
                                </td>
                                <td>
                                    <input type="text" name="attendance[{{ $st->student_id }}][remarks]" class="form-control form-control-sm" placeholder="e.g. Left early" value="{{ $st->remarks ?? '' }}">
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-5 text-muted">No students assigned to selected Route and Stop.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </form>
    </div>
@endif
@endsection
