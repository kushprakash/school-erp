@extends('layouts.school')
@section('title', 'Student Documents')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card-modern">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-file-earmark-person me-2"></i>Select Student to Manage Documents</h5>
            </div>
            <div class="card-body">
                <div class="table-responsive">
                    <table class="table table-hover align-middle">
                        <thead class="table-light">
                            <tr>
                                <th>Adm. No</th>
                                <th>Student Name</th>
                                <th>Class & Section</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($students as $student)
                            <tr>
                                <td><span class="badge bg-secondary">{{ $student->admission_no }}</span></td>
                                <td>
                                    <div class="d-flex align-items-center">
                                        @if($student->photo)
                                        <img src="{{ asset($student->photo) }}" class="rounded-circle me-2" style="width: 35px; height: 35px; object-fit: cover;">
                                        @else
                                        <div class="rounded-circle me-2 bg-light d-flex align-items-center justify-content-center text-secondary fw-bold" style="width: 35px; height: 35px; border: 1px solid #e2e8f0;">
                                            {{ strtoupper(substr($student->name, 0, 1)) }}
                                        </div>
                                        @endif
                                        <span class="fw-bold text-dark">{{ $student->name }}</span>
                                    </div>
                                </td>
                                <td>
                                    @if($student->currentAcademic)
                                        {{ $student->currentAcademic->schoolClass->name ?? '-' }} / {{ $student->currentAcademic->section->name ?? '-' }}
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    <a href="{{ route('school.student.documents.manage', $student->id) }}" class="btn btn-sm btn-primary"><i class="bi bi-folder me-1"></i> Manage Docs</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="4" class="text-center py-4 text-muted">No students found.</td>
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
