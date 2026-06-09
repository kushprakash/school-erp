@extends('layouts.school')

@section('title', 'Employee Directory - Human Resource')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4 d-flex justify-content-between align-items-center flex-wrap gap-3" style="border-radius: 12px; background: #fff;">
            <div>
                <h5 class="fw-bold text-dark mb-1"><i class="bi bi-people-fill text-primary me-2"></i>Employee Master Directory</h5>
                <p class="text-secondary small mb-0">Search, filter, and manage profiles for all teaching and non-teaching staff members.</p>
            </div>
            <div>
                <a href="{{ route('school.student.new_admission') }}" class="btn btn-primary fw-bold px-4 py-2.5" onclick="event.preventDefault(); window.location.href='/school/hr/employees/create';">
                    <i class="bi bi-plus me-1"></i>Register Employee
                </a>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4 bg-white" style="border-radius: 12px;">
            <form action="/school/hr/employees" method="GET" class="row g-3">
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">SEARCH</label>
                    <input type="text" name="search" class="form-control form-control-modern" value="{{ request('search') }}" placeholder="Name, code, phone...">
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">DEPARTMENT</label>
                    <select name="department_id" class="form-select form-control-modern">
                        <option value="">All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ request('department_id') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">DESIGNATION</label>
                    <select name="designation_id" class="form-select form-control-modern">
                        <option value="">All Designations</option>
                        @foreach($designations as $desg)
                            <option value="{{ $desg->id }}" {{ request('designation_id') == $desg->id ? 'selected' : '' }}>{{ $desg->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-2">
                    <label class="form-label text-muted small fw-bold">STATUS</label>
                    <select name="status" class="form-select form-control-modern">
                        <option value="">All Statuses</option>
                        <option value="active" {{ request('status') == 'active' ? 'selected' : '' }}>Active</option>
                        <option value="suspended" {{ request('status') == 'suspended' ? 'selected' : '' }}>Suspended</option>
                        <option value="resigned" {{ request('status') == 'resigned' ? 'selected' : '' }}>Resigned</option>
                        <option value="retired" {{ request('status') == 'retired' ? 'selected' : '' }}>Retired</option>
                    </select>
                </div>
                <div class="col-md-1 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 py-2.5 fw-bold"><i class="bi bi-funnel"></i></button>
                </div>
            </form>
        </div>
    </div>

    <!-- Table -->
    <div class="col-12">
        @if(session('success'))
            <div class="alert alert-success border-0 shadow-sm rounded-3 mb-3">
                <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
            </div>
        @endif

        <div class="card-modern p-0 overflow-hidden shadow-sm border-0 bg-white" style="border-radius: 12px;">
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Employee</th>
                            <th>Code</th>
                            <th>Department</th>
                            <th>Designation</th>
                            <th>Contact details</th>
                            <th>Salary</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($employees as $emp)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center gap-3">
                                        @if($emp->photo)
                                            <img src="{{ asset($emp->photo) }}" class="rounded-circle img-thumbnail" style="width: 44px; height: 44px; object-fit: cover;" alt="Photo">
                                        @else
                                            <div class="bg-primary bg-opacity-10 text-primary rounded-circle d-flex align-items-center justify-content-center fw-bold" style="width: 44px; height: 44px; font-size: 16px;">
                                                {{ strtoupper(substr($emp->name, 0, 1)) }}
                                            </div>
                                        @endif
                                        <div>
                                            <div class="fw-bold text-dark">{{ $emp->name }}</div>
                                            <div class="text-muted small">Joined {{ $emp->joining_date ? $emp->joining_date->format('d M Y') : 'N/A' }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td class="fw-semibold text-secondary">{{ $emp->employee_code }}</td>
                                <td class="text-dark">{{ $emp->department->name ?? 'N/A' }}</td>
                                <td class="text-dark">{{ $emp->designation->name ?? 'N/A' }}</td>
                                <td>
                                    <div class="text-dark small"><i class="bi bi-envelope me-1 text-muted"></i>{{ $emp->email ?: '-' }}</div>
                                    <div class="text-secondary small"><i class="bi bi-telephone me-1 text-muted"></i>{{ $emp->mobile ?: '-' }}</div>
                                </td>
                                <td class="fw-bold text-dark">${{ number_format($emp->basic_salary, 2) }}</td>
                                <td>
                                    @if($emp->status === 'active')
                                        <span class="badge bg-success">Active</span>
                                    @elseif($emp->status === 'suspended')
                                        <span class="badge bg-warning text-dark">Suspended</span>
                                    @elseif($emp->status === 'resigned')
                                        <span class="badge bg-danger">Resigned</span>
                                    @else
                                        <span class="badge bg-secondary">Retired</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <a href="/school/hr/employees/{{ $emp->id }}" class="btn btn-outline-primary btn-sm border-0 me-1" title="View Profile">
                                        <i class="bi bi-eye-fill"></i>
                                    </a>
                                    <a href="/school/hr/employees/{{ $emp->id }}/edit" class="btn btn-outline-warning btn-sm border-0 me-1" title="Edit">
                                        <i class="bi bi-pencil-fill"></i>
                                    </a>
                                    <button class="btn btn-outline-danger btn-sm border-0" onclick="deleteEmployee({{ $emp->id }})" title="Delete">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5 text-muted">No employees registered yet.</td>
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
    function deleteEmployee(id) {
        if (!confirm('Are you sure you want to delete this employee record?')) return;
        
        $.ajax({
            url: `/school/hr/employees/delete/${id}`,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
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
