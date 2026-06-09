@extends('layouts.school')

@section('title', 'Leave Management - Human Resource')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <h5 class="fw-bold text-dark mb-1"><i class="bi bi-calendar-event-fill text-primary me-2"></i>Staff Leave Management</h5>
            <p class="text-secondary small mb-0">Record and review leave applications for all employees. Approve or reject requests directly from this panel.</p>
        </div>
    </div>

    <!-- Alert Messages -->
    <div class="col-12">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-3 mb-0">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            </div>
        @endif
        @if(session('error'))
            <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-0">
                <i class="bi bi-exclamation-triangle-fill me-2"></i> {{ session('error') }}
            </div>
        @endif
    </div>

    <!-- Apply Leave Form -->
    <div class="col-lg-4">
        <div class="card-modern shadow-sm border-0 p-4 bg-white" style="border-radius: 12px;">
            <h6 class="fw-bold text-primary mb-3 border-bottom pb-2">Apply for Leave</h6>
            <form action="/school/hr/leaves/store" method="POST">
                @csrf
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">EMPLOYEE <span class="text-danger">*</span></label>
                    <select name="employee_id" class="form-select form-control-modern" required>
                        <option value="" disabled selected>-- Choose Employee --</option>
                        @foreach($employees as $emp)
                            <option value="{{ $emp->id }}" {{ old('employee_id') == $emp->id ? 'selected' : '' }}>{{ $emp->name }} ({{ $emp->employee_code }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">LEAVE TYPE <span class="text-danger">*</span></label>
                    <select name="leave_type" class="form-select form-control-modern" required>
                        <option value="Casual Leave" {{ old('leave_type') === 'Casual Leave' ? 'selected' : '' }}>Casual Leave</option>
                        <option value="Sick Leave" {{ old('leave_type') === 'Sick Leave' ? 'selected' : '' }}>Sick Leave</option>
                        <option value="Earned Leave" {{ old('leave_type') === 'Earned Leave' ? 'selected' : '' }}>Earned Leave</option>
                        <option value="Maternity Leave" {{ old('leave_type') === 'Maternity Leave' ? 'selected' : '' }}>Maternity Leave</option>
                        <option value="Unpaid Leave" {{ old('leave_type') === 'Unpaid Leave' ? 'selected' : '' }}>Unpaid Leave</option>
                    </select>
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">START DATE <span class="text-danger">*</span></label>
                    <input type="date" name="start_date" class="form-control form-control-modern" value="{{ old('start_date', date('Y-m-d')) }}" required>
                </div>
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">END DATE <span class="text-danger">*</span></label>
                    <input type="date" name="end_date" class="form-control form-control-modern" value="{{ old('end_date', date('Y-m-d')) }}" required>
                </div>
                <div class="mb-4">
                    <label class="form-label text-muted small fw-bold">REASON / NOTES</label>
                    <textarea name="reason" class="form-control form-control-modern" rows="3" placeholder="Enter reason for leave...">{{ old('reason') }}</textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2.5 fw-bold"><i class="bi bi-check-circle me-1"></i>Submit Application</button>
            </form>
        </div>
    </div>

    <!-- Leave Requests Listing -->
    <div class="col-lg-8">
        <div class="card-modern shadow-sm border-0 p-0 overflow-hidden bg-white" style="border-radius: 12px; min-height: 480px;">
            <div class="p-4 border-bottom bg-white d-flex align-items-center justify-content-between">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-list-stars text-primary me-2"></i>Leave Applications</h6>
                <div class="d-flex gap-2">
                    <a href="/school/hr/leaves" class="btn btn-sm btn-outline-secondary {{ !request('status') ? 'active' : '' }}">All</a>
                    <a href="/school/hr/leaves?status=pending" class="btn btn-sm btn-outline-secondary {{ request('status') === 'pending' ? 'active' : '' }}">Pending</a>
                    <a href="/school/hr/leaves?status=approved" class="btn btn-sm btn-outline-secondary {{ request('status') === 'approved' ? 'active' : '' }}">Approved</a>
                </div>
            </div>

            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Employee</th>
                            <th>Leave Type</th>
                            <th>Dates</th>
                            <th>Reason</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($leaves as $lv)
                            <tr id="leave_row_{{ $lv->id }}">
                                <td class="ps-4">
                                    <div class="fw-bold text-dark">{{ $lv->employee->name ?? 'N/A' }}</div>
                                    <div class="text-secondary small">{{ $lv->employee->employee_code ?? '' }}</div>
                                </td>
                                <td class="fw-bold text-dark">{{ $lv->leave_type }}</td>
                                <td class="text-secondary small">
                                    {{ $lv->start_date->format('d M Y') }} to {{ $lv->end_date->format('d M Y') }}
                                    <span class="d-block text-muted">({{ $lv->start_date->diffInDays($lv->end_date) + 1 }} Days)</span>
                                </td>
                                <td class="text-dark small text-truncate" style="max-width: 150px;" title="{{ $lv->reason }}">{{ $lv->reason ?: '-' }}</td>
                                <td>
                                    @if($lv->status === 'approved')
                                        <span class="badge bg-success">Approved</span>
                                    @elseif($lv->status === 'rejected')
                                        <span class="badge bg-danger">Rejected</span>
                                    @else
                                        <span class="badge bg-warning text-dark">Pending</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    @if($lv->status === 'pending')
                                        <button class="btn btn-success text-white btn-sm px-2 py-1 me-1" onclick="updateLeaveStatus({{ $lv->id }}, 'approved')">
                                            <i class="bi bi-check-lg"></i>
                                        </button>
                                        <button class="btn btn-danger btn-sm px-2 py-1" onclick="updateLeaveStatus({{ $lv->id }}, 'rejected')">
                                            <i class="bi bi-x-lg"></i>
                                        </button>
                                    @else
                                        <span class="text-muted small">Processed</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-5 text-muted">No leave applications registered.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    function updateLeaveStatus(id, status) {
        if (!confirm(`Are you sure you want to mark this leave request as ${status}?`)) return;
        
        $.ajax({
            url: `/school/hr/leaves/status/${id}`,
            type: 'POST',
            data: {
                _token: '{{ csrf_token() }}',
                status: status
            },
            success: function(res) {
                if (res.success) {
                    location.reload();
                } else {
                    alert(res.message);
                }
            }
        });
    }
</script>
@endsection
