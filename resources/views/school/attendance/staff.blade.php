@extends('layouts.school')

@section('title', 'Staff Attendance')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Filter Panel -->
    <div class="col-12">
        <div class="card-modern p-4">
            <h5 class="fw-bold text-dark mb-4"><i class="bi bi-calendar-check text-primary me-2"></i>Staff Attendance Register</h5>
            <form action="{{ route('school.attendance.staff') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-8">
                    <label class="form-label text-muted small fw-bold">ATTENDANCE DATE</label>
                    <input type="date" name="date" class="form-control form-control-modern" value="{{ $date }}" required>
                </div>
                <div class="col-md-4">
                    <button type="submit" class="btn btn-primary w-100 py-2.5 shadow-sm"><i class="bi bi-search me-2"></i>Load Staff List</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Attendance Sheet Panel -->
    <div class="col-12">
        @if(session('success'))
            <div class="alert alert-success alert-dismissible fade show mb-4">
                <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        @endif

        <form action="{{ route('school.attendance.staff.store') }}" method="POST">
            @csrf
            <input type="hidden" name="attendance_date" value="{{ $date }}">

            <div class="card-modern p-0 overflow-hidden">
                <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                    <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-card-checklist text-primary me-2"></i>Staff Attendance Sheet ({{ \Carbon\Carbon::parse($date)->format('d M Y') }})</h6>
                    <div class="small text-muted">Total Staff: {{ count($staff) }}</div>
                </div>
                <div class="table-responsive-modern">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4">Staff Name</th>
                                <th>Role</th>
                                <th>Contact Number</th>
                                <th style="width: 340px;">Attendance Status</th>
                                <th class="pe-4">Remarks</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($staff as $s)
                                <tr>
                                    <td class="ps-4">
                                        <div class="fw-bold text-dark">{{ $s->name }}</div>
                                        <div class="small text-muted">{{ $s->email }}</div>
                                    </td>
                                    <td>
                                        <span class="badge bg-secondary">{{ $s->role->name ?? 'Staff' }}</span>
                                    </td>
                                    <td>{{ $s->mobile ?? '—' }}</td>
                                    <td>
                                        <div class="btn-group w-100" role="group">
                                            <input type="radio" class="btn-check" name="attendance[{{ $s->id }}][status]" id="pres_{{ $s->id }}" value="present" {{ $s->attendance_status === 'present' ? 'checked' : '' }}>
                                            <label class="btn btn-outline-success py-1.5 fw-bold" for="pres_{{ $s->id }}">Present</label>

                                            <input type="radio" class="btn-check" name="attendance[{{ $s->id }}][status]" id="abs_{{ $s->id }}" value="absent" {{ $s->attendance_status === 'absent' ? 'checked' : '' }}>
                                            <label class="btn btn-outline-danger py-1.5 fw-bold" for="abs_{{ $s->id }}">Absent</label>

                                            <input type="radio" class="btn-check" name="attendance[{{ $s->id }}][status]" id="late_{{ $s->id }}" value="late" {{ $s->attendance_status === 'late' ? 'checked' : '' }}>
                                            <label class="btn btn-outline-warning py-1.5 fw-bold" for="late_{{ $s->id }}">Late</label>

                                            <input type="radio" class="btn-check" name="attendance[{{ $s->id }}][status]" id="half_{{ $s->id }}" value="half_day" {{ $s->attendance_status === 'half_day' ? 'checked' : '' }}>
                                            <label class="btn btn-outline-info py-1.5 fw-bold" for="half_{{ $s->id }}">Half Day</label>
                                        </div>
                                    </td>
                                    <td class="pe-4">
                                        <input type="text" name="attendance[{{ $s->id }}][remarks]" class="form-control form-control-modern py-1 px-2" placeholder="Remarks" value="{{ $s->remarks }}">
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>No staff users registered.
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
                @if(count($staff) > 0)
                    <div class="card-footer bg-light border-top p-3 d-flex justify-content-end">
                        <button type="submit" class="btn btn-primary px-4 py-2 shadow-sm"><i class="bi bi-save me-2"></i>Save Attendance</button>
                    </div>
                @endif
            </div>
        </form>
    </div>
</div>
@endsection
