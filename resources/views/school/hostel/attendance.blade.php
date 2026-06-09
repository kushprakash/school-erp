@extends('layouts.school')

@section('title', 'Hostel Attendance')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Filter Panel -->
    <div class="col-12">
        <div class="card-modern p-4">
            <h5 class="fw-bold text-dark mb-4"><i class="bi bi-calendar-check text-primary me-2"></i>Hostel Attendance Register</h5>
            <form action="{{ route('school.hostel.attendance') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label text-muted small fw-bold">SELECT HOSTEL</label>
                    <select name="hostel_id" class="form-select form-control-modern" required>
                        <option value="">-- Choose Hostel --</option>
                        @foreach($hostels as $h)
                            <option value="{{ $h->id }}" {{ $hostel_id == $h->id ? 'selected' : '' }}>{{ $h->name }} ({{ $h->type }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-muted small fw-bold">ATTENDANCE DATE</label>
                    <input type="date" name="date" class="form-control form-control-modern" value="{{ $date }}" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100 py-2.5 shadow-sm"><i class="bi bi-search me-2"></i>Search Students</button>
                </div>
            </form>
        </div>
    </div>

    @if($hostel_id)
        <!-- Attendance Sheet Panel -->
        <div class="col-12">
            <form action="{{ route('school.hostel.attendance.store') }}" method="POST">
                @csrf
                <input type="hidden" name="hostel_id" value="{{ $hostel_id }}">
                <input type="hidden" name="attendance_date" value="{{ $date }}">

                <div class="card-modern p-0 overflow-hidden">
                    <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-card-checklist text-primary me-2"></i>Attendance Sheet ({{ \Carbon\Carbon::parse($date)->format('d M Y') }})</h6>
                        <div class="small text-muted">Total Students: {{ count($students) }}</div>
                    </div>
                    <div class="table-responsive-modern">
                        <table class="table table-modern align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Student</th>
                                    <th>Class / Sec</th>
                                    <th>Room & Bed</th>
                                    <th style="width: 280px;">Attendance</th>
                                    <th class="pe-4">Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($students as $st)
                                    <tr>
                                        <td class="ps-4">
                                            <div class="fw-bold text-dark">{{ $st->student->name ?? '-' }}</div>
                                            <div class="small text-muted">Adm No: {{ $st->student->admission_no ?? '-' }}</div>
                                        </td>
                                        <td>
                                            @php
                                                $acad = $st->student && $st->student->academics ? $st->student->academics->first() : null;
                                            @endphp
                                            @if($acad)
                                                {{ $acad->schoolClass->name ?? '-' }} ({{ $acad->section->name ?? '-' }})
                                            @else
                                                <span class="text-muted small">N/A</span>
                                            @endif
                                        </td>
                                        <td>Room {{ $st->room->room_no ?? '-' }} {{ $st->bed ? '| Bed: '.$st->bed->bed_no : '' }}</td>
                                        <td>
                                            <div class="btn-group w-100" role="group" aria-label="Attendance status">
                                                <input type="radio" class="btn-check" name="attendance[{{ $st->student_id }}][status]" id="pres_{{ $st->student_id }}" value="present" {{ $st->attendance_status === 'present' ? 'checked' : '' }}>
                                                <label class="btn btn-outline-success py-1.5 fw-bold" for="pres_{{ $st->student_id }}">P</label>

                                                <input type="radio" class="btn-check" name="attendance[{{ $st->student_id }}][status]" id="abs_{{ $st->student_id }}" value="absent" {{ $st->attendance_status === 'absent' ? 'checked' : '' }}>
                                                <label class="btn btn-outline-danger py-1.5 fw-bold" for="abs_{{ $st->student_id }}">A</label>

                                                <input type="radio" class="btn-check" name="attendance[{{ $st->student_id }}][status]" id="lv_{{ $st->student_id }}" value="leave" {{ $st->attendance_status === 'leave' ? 'checked' : '' }}>
                                                <label class="btn btn-outline-warning py-1.5 fw-bold" for="lv_{{ $st->student_id }}">L</label>
                                            </div>
                                        </td>
                                        <td class="pe-4">
                                            <input type="text" name="attendance[{{ $st->student_id }}][remarks]" class="form-control form-control-sm" placeholder="e.g. sick, out of town" value="{{ $st->remarks }}">
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">No students allocated to this hostel.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if(count($students) > 0)
                        <div class="card-footer bg-light border-top p-3 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary px-4 py-2 shadow-sm"><i class="bi bi-save me-2"></i>Save Attendance</button>
                        </div>
                    @endif
                </div>
            </form>
        </div>
    @endif
</div>
@endsection
