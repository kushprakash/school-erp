@extends('layouts.school')
@section('title', 'Registration List')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card-modern">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-person-check me-2"></i>Existing Student Admission</h5>
            </div>
            <div class="card-body">
                @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">
                    <i class="bi bi-check-circle me-2"></i> {{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
                @endif
                
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Adm. No</th>
                                <th>Student Name</th>
                                <th>Class & Section</th>
                                <th>Father's Name</th>
                                <th>Mobile</th>
                                <th>Status</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $student)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $student->admission_no ?? '-' }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($student->photo)
                                        <img src="{{ asset($student->photo) }}" class="rounded-circle me-2" style="width: 35px; height: 35px; object-fit: cover;">
                                        @else
                                        <div class="rounded-circle me-2 bg-light d-flex align-items-center justify-content-center text-secondary fw-bold" style="width: 35px; height: 35px; border: 1px solid #e2e8f0;">
                                            {{ strtoupper(substr($student->name, 0, 1)) }}
                                        </div>
                                        @endif
                                        <div>
                                            <span class="fw-bold text-dark">{{ $student->name }}</span>
                                            <div class="small text-muted">{{ $student->gender }}</div>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    @if($student->currentAcademic)
                                        <span class="fw-semibold text-primary">{{ $student->currentAcademic->schoolClass->name ?? '-' }}</span>
                                        <span class="text-muted"> / {{ $student->currentAcademic->section->name ?? '-' }}</span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>{{ $student->family ? $student->family->father_name : '-' }}</td>
                                <td>{{ $student->family ? $student->family->father_mobile : '-' }}</td>
                                <td>
                                    @if($student->status == 'active')
                                        <span class="badge bg-success">Active</span>
                                    @elseif($student->status == 'registration')
                                        <span class="badge bg-info">Registered</span>
                                    @else
                                        <span class="badge bg-secondary">{{ ucfirst($student->status) }}</span>
                                    @endif
                                </td>
                                <td>
                                    <form action="{{ route('school.student.existing_admission.store') }}" method="POST" onsubmit="return confirm('Are you sure you want to admit this student?');">
                                        @csrf
                                        <input type="hidden" name="student_id" value="{{ $student->id }}">
                                        <button type="submit" class="btn btn-sm btn-success"><i class="bi bi-check-circle me-1"></i> Admit</button>
                                    </form>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No students found.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection
