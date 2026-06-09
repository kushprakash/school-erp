@extends('layouts.school')
@section('title', 'Timetable Master')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card-modern">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-calendar-week me-2"></i>Timetable Master List</h5>
                <button class="btn btn-light btn-sm" data-bs-toggle="modal" data-bs-target="#addModal"><i class="bi bi-plus"></i> Add Timetable Master</button>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover mb-0">
                        <thead class="table-light">
                            <tr>
                                <th>Class</th>
                                <th>Section</th>
                                <th>Subject</th>
                                <th>Teacher</th>
                                <th>Day</th>
                                <th>Period</th>
                                <th>Room</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($timetables as $item)
                            <tr>
                                <td>{{ \App\Models\SchoolClass::find($item->class_id)?->name ?? '-' }}</td>
                                <td>{{ \App\Models\Section::find($item->section_id)?->name ?? '-' }}</td>
                                <td>{{ \App\Models\Subject::find($item->subject_id)?->name ?? '-' }}</td>
                                <td>{{ \App\Models\User::find($item->teacher_id)?->name ?? '-' }}</td>
                                <td>{{ $item->day_of_week }}</td>
                                <td>{{ \App\Models\Period::find($item->period_id)?->name ?? '-' }}</td>
                                <td>{{ $item->room_no }}</td>
                                <td>
                                    <div class="d-flex gap-2">
                                        <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#editModal{{ $item->id }}"><i class="bi bi-pencil"></i></button>
                                        <form action="{{ route('school.academic.timetables.delete', $item->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this record?');">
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
                                            <h5 class="modal-title fw-bold"><i class="bi bi-pencil-square me-2"></i>Edit Timetable Master</h5>
                                            <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                                        </div>
                                        <form action="{{ route('school.academic.timetables.update', $item->id) }}" method="POST">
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
                                                        <label class="form-label fw-semibold" style="color: #475569;">Subject</label>
                                                        <select name="subject_id" class="form-select form-control-modern bg-light">
                                                            <option value="">Select Subject</option>
                                                            @foreach($subjects as $opt)
                                                            <option value="{{ $opt->id }}" {{ $item->subject_id == $opt->id ? 'selected' : '' }}>{{ $opt->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold" style="color: #475569;">Teacher</label>
                                                        <select name="teacher_id" class="form-select form-control-modern bg-light">
                                                            <option value="">Select Teacher</option>
                                                            @foreach($teachers as $opt)
                                                            <option value="{{ $opt->id }}" {{ $item->teacher_id == $opt->id ? 'selected' : '' }}>{{ $opt->name }} ({{ $opt->mobile ?? 'N/A' }})</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold" style="color: #475569;">Period <span class="text-danger">*</span></label>
                                                        <select name="period_id" class="form-select form-control-modern bg-light" required>
                                                            <option value="">Select Period</option>
                                                            @foreach($periods as $opt)
                                                            <option value="{{ $opt->id }}" {{ $item->period_id == $opt->id ? 'selected' : '' }}>{{ $opt->name }}</option>
                                                            @endforeach
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold" style="color: #475569;">Day of Week <span class="text-danger">*</span></label>
                                                        <select name="day_of_week" class="form-select form-control-modern bg-light" required>
                                                            <option value="">Select</option>
                                                            <option value="Monday" {{ $item->day_of_week == 'Monday' ? 'selected' : '' }}>Monday</option>
                                                            <option value="Tuesday" {{ $item->day_of_week == 'Tuesday' ? 'selected' : '' }}>Tuesday</option>
                                                            <option value="Wednesday" {{ $item->day_of_week == 'Wednesday' ? 'selected' : '' }}>Wednesday</option>
                                                            <option value="Thursday" {{ $item->day_of_week == 'Thursday' ? 'selected' : '' }}>Thursday</option>
                                                            <option value="Friday" {{ $item->day_of_week == 'Friday' ? 'selected' : '' }}>Friday</option>
                                                            <option value="Saturday" {{ $item->day_of_week == 'Saturday' ? 'selected' : '' }}>Saturday</option>
                                                            <option value="Sunday" {{ $item->day_of_week == 'Sunday' ? 'selected' : '' }}>Sunday</option>
                                                        </select>
                                                    </div>
                                                    <div class="col-md-6">
                                                        <label class="form-label fw-semibold" style="color: #475569;">Room No</label>
                                                        <input type="text" name="room_no" class="form-control form-control-modern bg-light" value="{{ $item->room_no }}">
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
                <h5 class="modal-title fw-bold"><i class="bi bi-plus-circle me-2"></i>Add Timetable Master</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('school.academic.timetables.store') }}" method="POST">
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
                            <label class="form-label fw-semibold" style="color: #475569;">Subject</label>
                            <select name="subject_id" class="form-select form-control-modern bg-light">
                                <option value="">Select Subject</option>
                                @foreach($subjects as $opt)
                                <option value="{{ $opt->id }}">{{ $opt->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Teacher</label>
                            <select name="teacher_id" class="form-select form-control-modern bg-light">
                                <option value="">Select Teacher</option>
                                @foreach($teachers as $opt)
                                <option value="{{ $opt->id }}">{{ $opt->name }} ({{ $opt->mobile ?? 'N/A' }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Period <span class="text-danger">*</span></label>
                            <select name="period_id" class="form-select form-control-modern bg-light" required>
                                <option value="">Select Period</option>
                                @foreach($periods as $opt)
                                <option value="{{ $opt->id }}">{{ $opt->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Day of Week <span class="text-danger">*</span></label>
                            <select name="day_of_week" class="form-select form-control-modern bg-light" required>
                                <option value="">Select</option>
                                <option value="Monday">Monday</option>
                                <option value="Tuesday">Tuesday</option>
                                <option value="Wednesday">Wednesday</option>
                                <option value="Thursday">Thursday</option>
                                <option value="Friday">Friday</option>
                                <option value="Saturday">Saturday</option>
                                <option value="Sunday">Sunday</option>
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-semibold" style="color: #475569;">Room No</label>
                            <input type="text" name="room_no" class="form-control form-control-modern bg-light" value="">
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
