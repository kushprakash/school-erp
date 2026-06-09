@extends('layouts.school')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Record Attendance Panel -->
    <div class="col-lg-4">
        <div class="card-modern">
            <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-calendar-check text-primary me-2"></i>Record Attendance</h5>
            <form action="{{ route('school.attendance.store') }}" method="POST">
                @csrf
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">ATTENDANCE DATE</label>
                    <input type="date" name="attendance_date" class="form-control form-control-modern" value="{{ date('Y-m-d') }}" required>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">SELECT STUDENT</label>
                    <select name="student_id" class="form-select form-control-modern" required>
                        @foreach($students as $s)
                            <option value="{{ $s->id }}">{{ $s->name }} (Roll: {{ $s->roll_no ?? '-' }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">STATUS</label>
                    <select name="status" class="form-select form-control-modern" required>
                        <option value="present">Present</option>
                        <option value="absent">Absent</option>
                        <option value="late">Late</option>
                        <option value="half_day">Half Day</option>
                    </select>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2.5 mt-2"><i class="fa-solid fa-check me-2"></i>Save Record</button>
            </form>
        </div>
    </div>

    <!-- Attendance History Log -->
    <div class="col-lg-8">
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-4 bg-white border-bottom border-light">
                <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-clipboard-list text-primary me-2"></i>Attendance Audit Trail</h5>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Date</th>
                            <th>Student</th>
                            <th>Branch</th>
                            <th>Attendance Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($attendanceRecords as $record)
                            <tr>
                                <td class="ps-4 fw-bold text-dark">{{ $record->attendance_date->format('d M, Y') }}</td>
                                <td>
                                    <div class="fw-bold text-dark">{{ $record->student->name ?? '-' }}</div>
                                    <small class="text-muted">Roll No: {{ $record->student->roll_no ?? '-' }}</small>
                                </td>
                                <td>{{ $record->branch->name ?? '-' }}</td>
                                <td>
                                    @if($record->status === 'present')
                                        <span class="badge badge-modern bg-success-subtle text-success"><i class="fa-solid fa-circle-check me-1"></i>Present</span>
                                    @elseif($record->status === 'absent')
                                        <span class="badge badge-modern bg-danger-subtle text-danger"><i class="fa-solid fa-circle-xmark me-1"></i>Absent</span>
                                    @elseif($record->status === 'late')
                                        <span class="badge badge-modern bg-warning-subtle text-warning"><i class="fa-solid fa-clock me-1"></i>Late</span>
                                    @else
                                        <span class="badge badge-modern bg-info-subtle text-info"><i class="fa-solid fa-circle-half-stroke me-1"></i>Half Day</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="4" class="text-center py-4">No attendance records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
