@extends('layouts.school')

@section('title', 'Employee Profile - Human Resource')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4 d-flex justify-content-between align-items-center flex-wrap gap-3" style="border-radius: 12px; background: #fff;">
            <div>
                <h5 class="fw-bold text-dark mb-1"><i class="bi bi-person-circle text-primary me-2"></i>Employee Profile: {{ $employee->name }}</h5>
                <p class="text-secondary small mb-0">View profile information, log increments, assign promotions, view attendance history, and print letters.</p>
            </div>
            <div class="d-flex gap-2">
                <a href="/school/hr/employees" class="btn btn-outline-secondary fw-bold">
                    <i class="bi bi-arrow-left me-1"></i>Directory
                </a>
                <a href="/school/hr/employees/{{ $employee->id }}/edit" class="btn btn-warning text-dark fw-bold">
                    <i class="bi bi-pencil-fill me-1"></i>Edit Profile
                </a>
            </div>
        </div>
    </div>

    <!-- Message Alerts -->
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

    <!-- Profile Sidebar -->
    <div class="col-lg-4">
        <div class="card-modern shadow-sm border-0 p-4 text-center" style="border-radius: 12px; background: #fff; min-height: 400px;">
            @if($employee->photo)
                <img src="{{ asset($employee->photo) }}" class="rounded-circle img-thumbnail mb-3" style="width: 120px; height: 120px; object-fit: cover;" alt="Photo">
            @else
                <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold mx-auto mb-3" style="width: 120px; height: 120px; font-size: 40px;">
                    {{ strtoupper(substr($employee->name, 0, 1)) }}
                </div>
            @endif

            <h5 class="fw-bold text-dark mb-1">{{ $employee->name }}</h5>
            <span class="badge bg-light text-secondary border px-3 py-1.5 mb-4">{{ $employee->employee_code }}</span>

            <div class="text-start border-top pt-3">
                <div class="mb-3">
                    <label class="text-muted small fw-bold d-block mb-0.5">DEPARTMENT</label>
                    <span class="text-dark fw-bold">{{ $employee->department->name ?? 'N/A' }}</span>
                </div>
                <div class="mb-3">
                    <label class="text-muted small fw-bold d-block mb-0.5">DESIGNATION</label>
                    <span class="text-dark fw-bold">{{ $employee->designation->name ?? 'N/A' }}</span>
                </div>
                <div class="mb-3">
                    <label class="text-muted small fw-bold d-block mb-0.5">CURRENT SALARY</label>
                    <span class="text-success fw-bold fs-5">₹{{ number_format($employee->basic_salary, 2) }}</span>
                </div>
                <div class="mb-0">
                    <label class="text-muted small fw-bold d-block mb-0.5">STATUS</label>
                    @if($employee->status === 'active')
                        <span class="badge bg-success">Active</span>
                    @elseif($employee->status === 'suspended')
                        <span class="badge bg-warning text-dark">Suspended</span>
                    @elseif($employee->status === 'resigned')
                        <span class="badge bg-danger">Resigned</span>
                    @else
                        <span class="badge bg-secondary">Retired</span>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Profile Details & Action Tabs -->
    <div class="col-lg-8">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff; min-height: 500px;">
            <!-- Tab Headers -->
            <ul class="nav nav-tabs border-bottom mb-4" id="profileTabs" role="tablist">
                <li class="nav-item" role="presentation">
                    <button class="nav-link active fw-bold" id="info-tab" data-bs-toggle="tab" data-bs-target="#info" type="button" role="tab">Details</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold" id="attendance-tab" data-bs-toggle="tab" data-bs-target="#attendance" type="button" role="tab">Attendance</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold" id="leaves-tab" data-bs-toggle="tab" data-bs-target="#leaves" type="button" role="tab">Leaves</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold" id="increments-tab" data-bs-toggle="tab" data-bs-target="#increments" type="button" role="tab">Increments</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold" id="promotions-tab" data-bs-toggle="tab" data-bs-target="#promotions" type="button" role="tab">Promotions</button>
                </li>
                <li class="nav-item" role="presentation">
                    <button class="nav-link fw-bold" id="letters-tab" data-bs-toggle="tab" data-bs-target="#letters" type="button" role="tab">Letters</button>
                </li>
            </ul>

            <!-- Tab Contents -->
            <div class="tab-content" id="profileTabsContent">
                
                <!-- 1. Details Tab -->
                <div class="tab-pane fade show active" id="info" role="tabpanel">
                    <h6 class="fw-bold text-primary mb-3">Employment Details</h6>
                    <div class="row g-3 mb-4">
                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Joining Date</span>
                            <span class="text-dark fw-semibold">{{ $employee->joining_date ? $employee->joining_date->format('d M Y') : 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Qualification</span>
                            <span class="text-dark fw-semibold">{{ $employee->qualification ?: 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Experience Details</span>
                            <span class="text-dark fw-semibold">{{ $employee->experience ?: 'N/A' }}</span>
                        </div>
                        <div class="col-sm-6">
                            <span class="text-muted small d-block">Linked System Account</span>
                            <span class="text-dark fw-semibold">{{ $employee->user ? $employee->user->name . ' (' . $employee->user->email . ')' : 'None (No login details)' }}</span>
                        </div>
                    </div>

                    <h6 class="fw-bold text-primary mb-3">Personal Details</h6>
                    <div class="row g-3">
                        <div class="col-sm-4">
                            <span class="text-muted small d-block">Email</span>
                            <span class="text-dark fw-semibold">{{ $employee->email ?: '-' }}</span>
                        </div>
                        <div class="col-sm-4">
                            <span class="text-muted small d-block">Mobile</span>
                            <span class="text-dark fw-semibold">{{ $employee->mobile ?: '-' }}</span>
                        </div>
                        <div class="col-sm-4">
                            <span class="text-muted small d-block">Gender</span>
                            <span class="text-dark fw-semibold">{{ $employee->gender ?: '-' }}</span>
                        </div>
                        <div class="col-sm-4">
                            <span class="text-muted small d-block">Date of Birth</span>
                            <span class="text-dark fw-semibold">{{ $employee->dob ? $employee->dob->format('d M Y') : '-' }}</span>
                        </div>
                    </div>
                </div>

                <!-- 2. Attendance Tab -->
                <div class="tab-pane fade" id="attendance" role="tabpanel">
                    <h6 class="fw-bold text-primary mb-3">Recent Attendance Logs</h6>
                    <div class="table-responsive">
                        <table class="table table-modern align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Status</th>
                                    <th>In / Out Time</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($attendance as $att)
                                    <tr>
                                        <td class="fw-semibold text-dark">{{ $att->attendance_date->format('d M Y, l') }}</td>
                                        <td>
                                            @if($att->status === 'present')
                                                <span class="badge bg-success">Present</span>
                                            @elseif($att->status === 'absent')
                                                <span class="badge bg-danger">Absent</span>
                                            @elseif($att->status === 'late')
                                                <span class="badge bg-warning text-dark">Late</span>
                                            @elseif($att->status === 'half_day')
                                                <span class="badge bg-info text-white">Half Day</span>
                                            @else
                                                <span class="badge bg-secondary">On Leave</span>
                                            @endif
                                        </td>
                                        <td class="text-secondary small">{{ $att->in_time ?: '-' }} / {{ $att->out_time ?: '-' }}</td>
                                        <td class="text-secondary small">{{ $att->remarks ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">No attendance logs logged yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 3. Leaves Tab -->
                <div class="tab-pane fade" id="leaves" role="tabpanel">
                    <h6 class="fw-bold text-primary mb-3">Leave Log History</h6>
                    <div class="table-responsive">
                        <table class="table table-modern align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Leave Type</th>
                                    <th>Dates</th>
                                    <th>Reason</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($leaves as $lv)
                                    <tr>
                                        <td class="fw-semibold text-dark">{{ $lv->leave_type }}</td>
                                        <td class="text-secondary small">
                                            {{ $lv->start_date->format('d M Y') }} to {{ $lv->end_date->format('d M Y') }}
                                        </td>
                                        <td class="text-dark text-truncate" style="max-width: 200px;" title="{{ $lv->reason }}">{{ $lv->reason ?: '-' }}</td>
                                        <td>
                                            @if($lv->status === 'approved')
                                                <span class="badge bg-success">Approved</span>
                                            @elseif($lv->status === 'rejected')
                                                <span class="badge bg-danger">Rejected</span>
                                            @else
                                                <span class="badge bg-warning text-dark">Pending</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">No leave logs found.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 4. Increments Tab -->
                <div class="tab-pane fade" id="increments" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                        <h6 class="fw-bold text-primary mb-0">Salary Adjustment & Increment Logs</h6>
                        <button type="button" class="btn btn-primary btn-sm px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#incrementModal">
                            <i class="bi bi-plus me-1"></i>Log Increment
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-modern align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Previous Salary</th>
                                    <th>Increment Amount</th>
                                    <th>New Base Salary</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($employee->increments as $inc)
                                    <tr>
                                        <td class="fw-semibold text-dark">{{ $inc->increment_date->format('d M Y') }}</td>
                                        <td class="text-secondary small">₹{{ number_format($inc->previous_salary, 2) }}</td>
                                        <td class="text-success fw-bold">+₹{{ number_format($inc->increment_amount, 2) }}</td>
                                        <td class="text-dark fw-bold">₹{{ number_format($inc->new_salary, 2) }}</td>
                                        <td class="text-secondary small">{{ $inc->remarks ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">No increments logged yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 5. Promotions Tab -->
                <div class="tab-pane fade" id="promotions" role="tabpanel">
                    <div class="d-flex justify-content-between align-items-center border-bottom pb-2 mb-3">
                        <h6 class="fw-bold text-primary mb-0">Designation Shift & Promotion Logs</h6>
                        <button type="button" class="btn btn-success text-white btn-sm px-3 fw-bold" data-bs-toggle="modal" data-bs-target="#promotionModal">
                            <i class="bi bi-plus me-1"></i>Log Promotion
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-modern align-middle mb-0">
                            <thead>
                                <tr>
                                    <th>Date</th>
                                    <th>Previous Office</th>
                                    <th>New Position</th>
                                    <th>Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($employee->promotions as $promo)
                                    <tr>
                                        <td class="fw-semibold text-dark">{{ $promo->promotion_date->format('d M Y') }}</td>
                                        <td class="text-secondary small">
                                            {{ $promo->previousDepartment->name ?? 'N/A' }} / {{ $promo->previousDesignation->name ?? 'N/A' }}
                                        </td>
                                        <td class="text-success fw-bold">
                                            {{ $promo->newDepartment->name ?? 'N/A' }} / {{ $promo->newDesignation->name ?? 'N/A' }}
                                        </td>
                                        <td class="text-secondary small">{{ $promo->remarks ?: '-' }}</td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="text-center py-4 text-muted">No promotions logged yet.</td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>

                <!-- 6. Letters Tab -->
                <div class="tab-pane fade" id="letters" role="tabpanel">
                    <h6 class="fw-bold text-primary mb-3">Generate HR Documents</h6>
                    <div class="card border p-4 bg-light-subtle d-flex flex-column align-items-center justify-content-center text-center">
                        <i class="bi bi-file-earmark-pdf-fill text-danger display-4 mb-2"></i>
                        <h6 class="fw-bold text-dark">Staff Experience Letter</h6>
                        <p class="text-secondary small">Generate and print a standard experience and clean certificate of employment for this staff member.</p>
                        <a href="/school/hr/employees/{{ $employee->id }}/experience-letter" target="_blank" class="btn btn-outline-primary px-4 fw-bold">
                            <i class="bi bi-printer me-1"></i>Generate Experience Letter
                        </a>
                    </div>
                </div>

            </div>
        </div>
    </div>
</div>

<!-- Increment Modal -->
<div class="modal fade" id="incrementModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 10px;">
            <form action="/school/hr/employees/{{ $employee->id }}/increment" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold text-dark mb-0">Record Salary Increment</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <span class="text-muted small fw-bold d-block mb-1">CURRENT BASE SALARY</span>
                        <h5 class="fw-bold text-success">₹{{ number_format($employee->basic_salary, 2) }}</h5>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">INCREMENT AMOUNT (₹) <span class="text-danger">*</span></label>
                        <input type="number" name="increment_amount" class="form-control form-control-modern" step="0.01" required placeholder="e.g. 500.00">
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">EFFECTIVE DATE <span class="text-danger">*</span></label>
                        <input type="date" name="increment_date" class="form-control form-control-modern" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label text-muted small fw-bold">REMARKS</label>
                        <textarea name="remarks" class="form-control form-control-modern" rows="2" placeholder="e.g. Annual performance raise"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold">Save Increment</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Promotion Modal -->
<div class="modal fade" id="promotionModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 10px;">
            <form action="/school/hr/employees/{{ $employee->id }}/promotion" method="POST">
                @csrf
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold text-dark mb-0">Record Employee Promotion</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <span class="text-muted small fw-bold d-block mb-1">CURRENT DEPARTMENT / DESIGNATION</span>
                        <h6 class="fw-bold text-dark">{{ $employee->department->name ?? 'N/A' }} / {{ $employee->designation->name ?? 'N/A' }}</h6>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">NEW DEPARTMENT <span class="text-danger">*</span></label>
                        <select name="department_id" class="form-select form-control-modern" required>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ $employee->department_id == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">NEW DESIGNATION <span class="text-danger">*</span></label>
                        <select name="designation_id" class="form-select form-control-modern" required>
                            @foreach($designations as $desg)
                                <option value="{{ $desg->id }}" {{ $employee->designation_id == $desg->id ? 'selected' : '' }}>{{ $desg->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">PROMOTION DATE <span class="text-danger">*</span></label>
                        <input type="date" name="promotion_date" class="form-control form-control-modern" value="{{ date('Y-m-d') }}" required>
                    </div>
                    <div class="mb-0">
                        <label class="form-label text-muted small fw-bold">REMARKS</label>
                        <textarea name="remarks" class="form-control form-control-modern" rows="2" placeholder="e.g. Promoted due to leadership capability"></textarea>
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success text-white px-4 fw-bold">Save Promotion</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
