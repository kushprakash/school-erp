@extends('layouts.school')

@section('title', 'Biometric Log Console')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Filter and Actions Panel -->
    <div class="col-12">
        <div class="card-modern p-4">
            <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-fingerprint text-primary me-2"></i>Biometric Device logs</h5>
                <form action="{{ route('school.attendance.biometric.sync') }}" method="POST" class="d-inline">
                    @csrf
                    <input type="hidden" name="sync_date" value="{{ $date }}">
                    <button type="submit" class="btn btn-success shadow-sm"><i class="bi bi-arrow-repeat me-2"></i>Sync Biometric Logs (Mock)</button>
                </form>
            </div>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-4">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ $errors->first() }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('school.attendance.biometric') }}" method="GET" class="row g-3 align-items-end">
                <div class="col-md-5">
                    <label class="form-label text-muted small fw-bold">USER TYPE</label>
                    <select name="user_type" class="form-select form-control-modern">
                        <option value="">All Users</option>
                        <option value="student" {{ $user_type === 'student' ? 'selected' : '' }}>Student</option>
                        <option value="teacher" {{ $user_type === 'teacher' ? 'selected' : '' }}>Teacher</option>
                        <option value="staff" {{ $user_type === 'staff' ? 'selected' : '' }}>Staff</option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label class="form-label text-muted small fw-bold">LOG DATE</label>
                    <input type="date" name="date" class="form-control form-control-modern" value="{{ $date }}" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100 py-2.5 shadow-sm"><i class="bi bi-search me-2"></i>Fetch Logs</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Logs Table -->
    <div class="col-12">
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-list-columns-reverse text-primary me-2"></i>Device Log Entries ({{ \Carbon\Carbon::parse($date)->format('d M Y') }})</h6>
                <div class="small text-muted">Records: {{ count($logs) }}</div>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Timestamp</th>
                            <th>User Type</th>
                            <th>User Details</th>
                            <th>Verification Code</th>
                            <th class="pe-4 text-end">Device Signature</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ \Carbon\Carbon::parse($log->log_time)->format('h:i A') }}</div>
                                    <div class="small text-muted">{{ \Carbon\Carbon::parse($log->log_time)->format('d-m-Y') }}</div>
                                </td>
                                <td>
                                    @if($log->user_type === 'student')
                                        <span class="badge bg-primary px-2.5 py-1.5">Student</span>
                                    @elseif($log->user_type === 'teacher')
                                        <span class="badge bg-warning text-dark px-2.5 py-1.5">Teacher</span>
                                    @else
                                        <span class="badge bg-info text-dark px-2.5 py-1.5">Staff</span>
                                    @endif
                                </td>
                                <td>
                                    @php $userObj = $log->user; @endphp
                                    <div class="fw-bold text-dark">{{ $userObj->name ?? 'Unknown User' }}</div>
                                    <div class="small text-muted">ID: {{ $log->user_id }}</div>
                                </td>
                                <td>
                                    <code>{{ $log->card_no }}</code>
                                </td>
                                <td class="pe-4 text-end text-muted small">
                                    {{ $log->device_id }}
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-inbox fs-2 d-block mb-2"></i>No biometric log entries found for this query. Use the Sync button above to load mock data.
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
