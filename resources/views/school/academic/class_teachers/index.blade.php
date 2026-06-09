@extends('layouts.school')
@section('title', 'Class Teacher Assign')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card-modern">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-person-badge me-2"></i>Class Teacher Assign List</h5>
                <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addModal"><i class="bi bi-plus"></i> Add Class Teacher Assign</button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Class</th>
                                <th>Section</th>
                                <th>Teacher</th>
                                <th>Mobile</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($class_teachers as $item)
                            <tr>
                                <td>{{ \App\Models\SchoolClass::find($item->class_id)?->name ?? '-' }}</td>
                                <td>{{ \App\Models\Section::find($item->section_id)?->name ?? '-' }}</td>
                                <td>
                                    @php
                                        $teacher = \App\Models\User::find($item->teacher_id);
                                    @endphp
                                    <div class="d-flex align-items-center">
                                        @if($teacher && $teacher->photo)
                                            <img src="{{ asset($teacher->photo) }}" alt="Photo" class="rounded-circle me-2" style="width: 32px; height: 32px; object-fit: cover; border: 1px solid #e2e8f0;">
                                        @else
                                            <div class="rounded-circle d-flex align-items-center justify-content-center bg-secondary text-white me-2" style="width: 32px; height: 32px; font-size: 12px; font-weight: bold;">
                                                <i class="bi bi-person"></i>
                                            </div>
                                        @endif
                                        <span>{{ $teacher?->name ?? '-' }}</span>
                                    </div>
                                </td>
                                <td>{{ $teacher?->mobile ?? '-' }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $item->id }}"><i class="bi bi-pencil"></i></button>
                                        <form action="{{ route('school.academic.class_teachers.delete', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this record?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal{{ $item->id }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content border-0 shadow-lg" style="border-radius: 0 !important;">
                                        <div class="modal-header card-header-modern m-0 rounded-0">
                                            <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Class Teacher Assign</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('school.academic.class_teachers.update', $item->id) }}" method="POST">
                                            @csrf
                                            <div class="modal-body" style="padding: 2.5rem 2rem;">
                                                <div class="row g-4 text-start">
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold" style="color: #475569;">Class <span class="text-danger">*</span></label>
                                                        <select name="class_id" class="form-select form-control-modern bg-light" required>
                                                            <option value="">Select Class</option>
                                                            @foreach($classes as $opt)
                                                            <option value="{{ $opt->id }}" {{ $item->class_id == $opt->id ? 'selected' : '' }}>{{ $opt->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold" style="color: #475569;">Section <span class="text-danger">*</span></label>
                                                        <select name="section_id" class="form-select form-control-modern bg-light" required>
                                                            <option value="">Select Section</option>
                                                            @foreach($sections as $opt)
                                                            <option value="{{ $opt->id }}" {{ $item->section_id == $opt->id ? 'selected' : '' }}>{{ $opt->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold" style="color: #475569;">Teacher <span class="text-danger">*</span></label>
                                                        <select name="teacher_id" class="form-select form-control-modern bg-light" required>
                                                            <option value="">Select Teacher</option>
                                                            @foreach($teachers as $opt)
                                                            <option value="{{ $opt->id }}" {{ $item->teacher_id == $opt->id ? 'selected' : '' }}>{{ $opt->name }} ({{ $opt->mobile ?? 'N/A' }})</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="modal-footer" style="padding: 1.5rem 2rem; background-color: #f8fafc; border-top: 1px solid #e2e8f0;">
                                                <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal" style="border-radius: 0 !important; font-weight: 500;">Cancel</button>
                                                <button type="submit" class="btn btn-primary px-5" style="border-radius: 0 !important; font-weight: 500;"><i class="bi bi-check2-circle me-2"></i> Update</button>
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                            @empty
                            <tr><td colspan="10" class="text-center py-4">No records found</td></tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Add Modal -->
<div class="modal fade" id="addModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 0 !important;">
            <div class="modal-header card-header-modern m-0 rounded-0">
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Add Class Teacher Assign</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('school.academic.class_teachers.store') }}" method="POST">
                @csrf
                <div class="modal-body" style="padding: 2.5rem 2rem;">
                    <div class="row g-4 text-start">
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Class <span class="text-danger">*</span></label>
                            <select name="class_id" class="form-select form-control-modern bg-light" required>
                                <option value="">Select Class</option>
                                @foreach($classes as $opt)
                                <option value="{{ $opt->id }}">{{ $opt->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Section <span class="text-danger">*</span></label>
                            <select name="section_id" class="form-select form-control-modern bg-light" required>
                                <option value="">Select Section</option>
                                @foreach($sections as $opt)
                                <option value="{{ $opt->id }}">{{ $opt->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Teacher <span class="text-danger">*</span></label>
                            <select name="teacher_id" class="form-select form-control-modern bg-light" required>
                                <option value="">Select Teacher</option>
                                @foreach($teachers as $opt)
                                <option value="{{ $opt->id }}">{{ $opt->name }} ({{ $opt->mobile ?? 'N/A' }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                <div class="modal-footer" style="padding: 1.5rem 2rem; background-color: #f8fafc; border-top: 1px solid #e2e8f0;">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal" style="border-radius: 0 !important; font-weight: 500;">Cancel</button>
                    <button type="submit" class="btn btn-primary px-5" style="border-radius: 0 !important; font-weight: 500;"><i class="bi bi-check2-circle me-2"></i> Save</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
