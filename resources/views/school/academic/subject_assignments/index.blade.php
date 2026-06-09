@extends('layouts.school')
@section('title', 'Subject Assign')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card-modern">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-journal-bookmark me-2"></i>Subject Assign List</h5>
                <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addModal"><i class="bi bi-plus"></i> Add Subject Assign</button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Class</th>
                                <th>Subject</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($subject_assignments as $groupKey => $groupItems)
                            @php
                                $firstItem = $groupItems->first();
                                $assignedSubjects = $groupItems->pluck('subject_id')->toArray();
                                $subjectNames = [];
                                foreach($assignedSubjects as $subId) {
                                    $sub = \App\Models\Subject::find($subId);
                                    if($sub) $subjectNames[] = '<span class="badge bg-secondary me-1">'.$sub->name.'</span>';
                                }
                            @endphp
                            <tr>
                                <td>{{ \App\Models\SchoolClass::find($firstItem->class_id)?->name ?? '-' }}</td>
                                <td>{!! implode('', $subjectNames) !!}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $groupKey }}"><i class="bi bi-pencil"></i></button>
                                        <form action="{{ route('school.academic.subject_assignments.delete', $groupKey) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this batch of records?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-sm btn-outline-danger"><i class="bi bi-trash"></i></button>
                                        </form>
                                    </div>
                                </td>
                            </tr>

                            <!-- Edit Modal -->
                            <div class="modal fade" id="editModal{{ $groupKey }}" tabindex="-1" aria-hidden="true">
                                <div class="modal-dialog modal-lg modal-dialog-centered">
                                    <div class="modal-content border-0 shadow-lg" style="border-radius: 0 !important;">
                                        <div class="modal-header card-header-modern m-0 rounded-0">
                                            <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Subject Assign</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('school.academic.subject_assignments.update', $groupKey) }}" method="POST">
                                            @csrf
                                            <div class="modal-body" style="padding: 2.5rem 2rem;">
                                                <div class="row g-4 text-start">
                                                    <div class="col-md-12">
                                                        <label class="form-label fw-semibold" style="color: #475569;">Class <span class="text-danger">*</span></label>
                                                        <select name="class_id" class="form-select form-control-modern bg-light" required>
                                                            <option value="">Select Class</option>
                                                            @foreach($classes as $opt)
                                                            <option value="{{ $opt->id }}" {{ $firstItem->class_id == $opt->id ? 'selected' : '' }}>{{ $opt->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-12">
                                                        <label class="form-label fw-semibold" style="color: #475569;">Subjects <span class="text-danger">*</span></label>
                                                        <div class="row bg-light p-3 border rounded m-0">
                                                            @foreach($subjects as $opt)
                                                            <div class="col-md-4 mb-2">
                                                                <div class="form-check">
                                                                    <input class="form-check-input" type="checkbox" name="subject_id[]" value="{{ $opt->id }}" id="edit_subject_{{ $groupKey }}_{{ $opt->id }}" {{ in_array($opt->id, $assignedSubjects) ? 'checked' : '' }}>
                                                                    <label class="form-check-label" for="edit_subject_{{ $groupKey }}_{{ $opt->id }}">
                                                                        {{ $opt->name }}
                                                                    </label>
                                                                </div>
                                                            </div>
                                                            @endforeach
                                                        </div>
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
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Add Subject Assign</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('school.academic.subject_assignments.store') }}" method="POST">
                @csrf
                <div class="modal-body" style="padding: 2.5rem 2rem;">
                    <div class="row g-4 text-start">
                        <div class="col-md-12">
                            <label class="form-label fw-semibold" style="color: #475569;">Class <span class="text-danger">*</span></label>
                            <select name="class_id" class="form-select form-control-modern bg-light" required>
                                <option value="">Select Class</option>
                                @foreach($classes as $opt)
                                <option value="{{ $opt->id }}">{{ $opt->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-12">
                            <label class="form-label fw-semibold" style="color: #475569;">Subjects <span class="text-danger">*</span></label>
                            <div class="row bg-light p-3 border rounded m-0">
                                @foreach($subjects as $opt)
                                <div class="col-md-4 mb-2">
                                    <div class="form-check">
                                        <input class="form-check-input" type="checkbox" name="subject_id[]" value="{{ $opt->id }}" id="subject_{{ $opt->id }}">
                                        <label class="form-check-label" for="subject_{{ $opt->id }}">
                                            {{ $opt->name }}
                                        </label>
                                    </div>
                                </div>
                                @endforeach
                            </div>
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
