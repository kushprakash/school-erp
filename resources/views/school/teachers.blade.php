@extends('layouts.school')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Teacher Registration -->
    <div class="col-lg-4">
        <div class="card-modern">
            <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-user-plus text-primary me-2"></i>Register Faculty Staff</h5>
            <form action="{{ route('school.teachers.store') }}" method="POST">
                @csrf
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">SELECT BRANCH</label>
                    <select name="branch_id" class="form-select form-control-modern" required>
                        @foreach($branches as $b)
                            <option value="{{ $b->id }}">{{ $b->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">EMPLOYEE CODE</label>
                    <input type="text" name="employee_code" class="form-control form-control-modern" placeholder="e.g. EMP-2026-01" required>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">FULL NAME</label>
                    <input type="text" name="name" class="form-control form-control-modern" placeholder="e.g. Dr. Sunita Sharma" required>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">MOBILE</label>
                    <input type="text" name="mobile" class="form-control form-control-modern" placeholder="e.g. 9876543213">
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">EMAIL ADDRESS</label>
                    <input type="email" name="email" class="form-control form-control-modern" placeholder="e.g. sunita@gurukul.com">
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2.5 mt-2"><i class="fa-solid fa-check me-2"></i>Add Staff Member</button>
            </form>
        </div>
    </div>

    <!-- Teacher Directory -->
    <div class="col-lg-8">
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-4 bg-white border-bottom border-light">
                <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-chalkboard-user text-primary me-2"></i>Active Faculty Roster</h5>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Employee Code</th>
                            <th>Teacher Name</th>
                            <th>Campus Branch</th>
                            <th>Contact Details</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($teachers as $t)
                            <tr>
                                <td class="ps-4"><code>{{ $t->employee_code }}</code></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="sidebar-user-avatar me-3 border shadow-sm" style="width: 36px; height: 36px; font-size: 13px;">
                                            {{ substr($t->name, 0, 1) }}
                                        </div>
                                        <div class="fw-bold text-dark">{{ $t->name }}</div>
                                    </div>
                                </td>
                                <td>{{ $t->branch->name ?? '-' }}</td>
                                <td class="small text-muted">
                                    <div><i class="fa-solid fa-envelope me-1"></i>{{ $t->email ?? '-' }}</div>
                                    <div><i class="fa-solid fa-phone me-1"></i>{{ $t->mobile ?? '-' }}</div>
                                </td>
                                <td><span class="badge badge-modern bg-success-subtle text-success">Active</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">No registered faculty found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
