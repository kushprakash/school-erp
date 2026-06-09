@extends('layouts.school')
@section('title', 'Registration List')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card-modern">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-list-ul me-2"></i>Registration List</h5>
                <a href="{{ route('school.student.registration') }}" class="btn btn-primary"><i class="bi bi-plus-circle me-1"></i> New Registration</a>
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
                        <thead style="background:var(--primary);color:#fff;">
                            <tr>
                                <th>Roll No</th>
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
                                <td class="text-center">
                                    @if($student->currentAcademic && $student->currentAcademic->roll_no)
                                        <span class="badge bg-primary rounded-pill">{{ $student->currentAcademic->roll_no }}</span>
                                    @else
                                        <span class="text-muted">-</span>
                                    @endif
                                </td>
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
                                   <a href="{{ route('school.student.show', $student->id) }}" class="badge bg-primary"><i class="bi bi-eye me-1"></i> View</a>
                                   <a href="{{ route('school.student.edit', $student->id) }}" class="badge bg-info"><i class="bi bi-pencil me-1"></i> Edit</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="8" class="text-center py-4 text-muted">No students found.</td>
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
