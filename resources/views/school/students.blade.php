@extends('layouts.school')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Student Admission Panel -->
    <div class="col-lg-4">
        <div class="card-modern">
            <h5 class="fw-bold text-dark mb-4"><i class="fa-solid fa-user-plus text-primary me-2"></i>Student Admission Form</h5>
            <form action="{{ route('school.students.store') }}" method="POST">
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
                    <label class="form-label text-muted small fw-bold">ADMISSION NUMBER</label>
                    <input type="text" name="admission_no" class="form-control form-control-modern" placeholder="e.g. ADM-2026-01" required>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">ROLL NUMBER</label>
                    <input type="text" name="roll_no" class="form-control form-control-modern" placeholder="e.g. 05">
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">STUDENT FULL NAME</label>
                    <input type="text" name="name" class="form-control form-control-modern" placeholder="e.g. Amit Kumar" required>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">FATHER NAME</label>
                    <input type="text" name="father_name" class="form-control form-control-modern" placeholder="e.g. Ramesh Kumar">
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">MOTHER NAME</label>
                    <input type="text" name="mother_name" class="form-control form-control-modern" placeholder="e.g. Sunita Devi">
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">MOBILE / CONTACT</label>
                    <input type="text" name="mobile" class="form-control form-control-modern" placeholder="e.g. 9876543212">
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2.5 mt-2"><i class="fa-solid fa-check me-2"></i>Register Student</button>
            </form>
        </div>
    </div>

    <!-- Student Directory -->
    <div class="col-lg-8">
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-4 bg-white border-bottom border-light">
                <h5 class="fw-bold mb-0 text-dark"><i class="fa-solid fa-graduation-cap text-primary me-2"></i>Student Enrollment Roster</h5>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Admission Details</th>
                            <th>Student Name</th>
                            <th>Branch Location</th>
                            <th>Parents Details</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($students as $s)
                            <tr>
                                <td class="ps-4">
                                    <span class="badge bg-light text-primary border rounded-pill px-2.5 py-1 fw-bold">{{ $s->admission_no }}</span>
                                    <div class="text-muted small mt-1">Roll No: <strong>{{ $s->roll_no ?? 'N/A' }}</strong></div>
                                </td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        <div class="sidebar-user-avatar me-3 border shadow-sm" style="width: 36px; height: 36px; font-size: 13px;">
                                            {{ substr($s->name, 0, 1) }}
                                        </div>
                                        <div>
                                            <div class="fw-bold text-dark">{{ $s->name }}</div>
                                            <small class="text-muted"><i class="fa-solid fa-phone me-1 text-secondary"></i>{{ $s->mobile ?? '-' }}</small>
                                        </div>
                                    </div>
                                </td>
                                <td>{{ $s->branch->name ?? '-' }}</td>
                                <td class="small text-muted">
                                    <div>Father: <strong>{{ $s->father_name ?? '-' }}</strong></div>
                                    <div>Mother: <strong>{{ $s->mother_name ?? '-' }}</strong></div>
                                </td>
                                <td><span class="badge badge-modern bg-success-subtle text-success">Enrolled</span></td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-4">No student records found.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection
