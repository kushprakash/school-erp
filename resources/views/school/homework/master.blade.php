@extends('layouts.school')

@section('title', 'Homework Master - School ERP')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Filter Card -->
    <div class="col-12">
        <div class="card-modern">
            <h5 class="fw-bold text-dark mb-4"><i class="bi bi-filter-left text-primary me-2"></i>Filter Homework</h5>
            <form action="{{ route('school.homework.master') }}" method="POST" class="row g-3">
                @csrf
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">CLASS</label>
                    <select name="class_id" id="filter_class_id" class="form-select form-control-modern">
                        <option value="">All Classes</option>
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}" {{ $classId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">SECTION</label>
                    <select name="section_id" id="filter_section_id" class="form-select form-control-modern">
                        <option value="">All Sections</option>
                        @foreach($sections as $s)
                            <option value="{{ $s->id }}" {{ $sectionId == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">SUBJECT</label>
                    <select name="subject_id" class="form-select form-control-modern">
                        <option value="">All Subjects</option>
                        @foreach($subjects as $sub)
                            <option value="{{ $sub->id }}" {{ $subjectId == $sub->id ? 'selected' : '' }}>{{ $sub->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100 py-2"><i class="bi bi-search me-2"></i>Filter</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Homework Tasks List -->
    <div class="col-12">
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-4 bg-white border-bottom border-light d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-dark"><i class="bi bi-list-task text-primary me-2"></i>Homework Tasks Master</h5>
                <a href="{{ route('school.homework.assign') }}" class="btn btn-primary btn-sm"><i class="bi bi-plus-lg me-2"></i>Assign New Homework</a>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle">
                    <thead>
                        <tr>
                            <th class="ps-4">Homework Details</th>
                            <th>Class & Section</th>
                            <th>Subject</th>
                            <th>Assigned Date</th>
                            <th>Submission Due</th>
                            <th>Max Marks</th>
                            <th>Attachments</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($homeworks as $hw)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark mb-1">{{ $hw->title }}</div>
                                    <p class="text-muted small mb-0 text-truncate" style="max-width: 250px;">{{ $hw->description ?? 'No extra instructions.' }}</p>
                                </td>
                                <td>
                                    <span class="badge bg-light text-secondary border px-3 py-1.5 rounded-pill">
                                        {{ $hw->class->name ?? '-' }} ({{ $hw->section->name ?? '-' }})
                                    </span>
                                </td>
                                <td>
                                    <span class="badge bg-primary-subtle text-primary border-primary-subtle border px-3 py-1.5">
                                        {{ $hw->subject->name ?? '-' }}
                                    </span>
                                </td>
                                <td class="small text-muted">{{ $hw->homework_date->format('d M, Y') }}</td>
                                <td class="small text-muted fw-bold text-danger">{{ $hw->submission_date->format('d M, Y') }}</td>
                                <td class="fw-bold text-dark">{{ number_format($hw->marks, 1) }}</td>
                                <td>
                                    @if($hw->attachments->count() > 0)
                                        <div class="d-flex gap-1 flex-wrap">
                                            @foreach($hw->attachments as $attach)
                                                @php
                                                    $icon = 'bi-file-earmark';
                                                    $color = 'text-secondary';
                                                    if($attach->file_type == 'pdf') { $icon = 'bi-filetype-pdf'; $color = 'text-danger'; }
                                                    elseif($attach->file_type == 'image') { $icon = 'bi-image'; $color = 'text-success'; }
                                                    elseif($attach->file_type == 'video') { $icon = 'bi-file-play'; $color = 'text-info'; }
                                                @endphp
                                                <a href="{{ asset($attach->file_path) }}" target="_blank" class="text-decoration-none me-1" title="{{ $attach->file_name }}">
                                                    <i class="bi {{ $icon }} {{ $color }} fs-5"></i>
                                                </a>
                                            @endforeach
                                        </div>
                                    @else
                                        <span class="text-muted small">None</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <div class="d-flex align-items-center justify-content-end gap-2">
                                        <!-- Edit Action Trigger -->
                                        <button class="btn btn-outline-secondary btn-sm bg-light border text-dark" 
                                                data-bs-toggle="modal" 
                                                data-bs-target="#editModal{{ $hw->id }}" 
                                                title="Edit Homework">
                                            <i class="bi bi-pencil-square"></i>
                                        </button>
                                        
                                        <!-- Reminder Action Form -->
                                        <form action="{{ route('school.homework.assign.store') }}" method="POST" class="d-inline">
                                            @csrf
                                            <input type="hidden" name="class_id" value="{{ $hw->class_id }}">
                                            <input type="hidden" name="section_id" value="{{ $hw->section_id }}">
                                            <input type="hidden" name="subject_id" value="{{ $hw->subject_id }}">
                                            <input type="hidden" name="title" value="{{ $hw->title }}">
                                            <input type="hidden" name="homework_date" value="{{ $hw->homework_date->format('Y-m-d') }}">
                                            <input type="hidden" name="submission_date" value="{{ $hw->submission_date->format('Y-m-d') }}">
                                            <input type="hidden" name="marks" value="{{ $hw->marks }}">
                                            <input type="hidden" name="send_reminder" value="1">
                                            <button type="submit" class="btn btn-outline-warning btn-sm bg-light border text-warning" title="Send SMS/Email Reminder">
                                                <i class="bi bi-bell"></i>
                                            </button>
                                        </form>

                                        <!-- Delete Action Form -->
                                        <form action="{{ route('school.homework.master.delete', $hw->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this homework?');">
                                            @csrf
                                            @method('DELETE')
                                            <button type="submit" class="btn btn-outline-danger btn-sm bg-light border text-danger" title="Delete Homework">
                                                <i class="bi bi-trash"></i>
                                            </button>
                                        </form>
                                    </div>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="8" class="text-center py-5">
                                    <div class="text-muted fs-4 mb-2"><i class="bi bi-journal-x"></i></div>
                                    <div>No homework assignments found matching the filter criteria.</div>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
</div>
@endsection

@section('modals')
<!-- Edit Modals -->
@foreach($homeworks as $hw)
    <div class="modal fade text-start" id="editModal{{ $hw->id }}" tabindex="-1" aria-labelledby="editModalLabel{{ $hw->id }}" aria-hidden="true">
        <div class="modal-dialog modal-lg">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header bg-dark text-white">
                    <h5 class="modal-title fw-bold" id="editModalLabel{{ $hw->id }}"><i class="bi bi-pencil-square me-2"></i>Edit Homework Assignment</h5>
                    <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form action="{{ route('school.homework.master.update', $hw->id) }}" method="POST" enctype="multipart/form-data">
                    @csrf
                    <div class="modal-body p-4">
                        <div class="row g-3">
                            <div class="col-12">
                                <label class="form-label text-muted small fw-bold">HOMEWORK TITLE</label>
                                <input type="text" name="title" class="form-control form-control-modern" value="{{ $hw->title }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">ASSIGNMENT DATE</label>
                                <input type="date" name="homework_date" class="form-control form-control-modern" value="{{ $hw->homework_date->format('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">SUBMISSION DUE DATE</label>
                                <input type="date" name="submission_date" class="form-control form-control-modern" value="{{ $hw->submission_date->format('Y-m-d') }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">MAXIMUM MARKS</label>
                                <input type="number" name="marks" step="0.1" min="0" class="form-control form-control-modern" value="{{ $hw->marks }}" required>
                            </div>
                            <div class="col-md-6">
                                <label class="form-label text-muted small fw-bold">ADD NEW ATTACHMENTS (PDF, Images, Video)</label>
                                <input type="file" name="files[]" class="form-control form-control-modern" multiple accept=".pdf,image/*,video/*">
                            </div>
                            <div class="col-12">
                                <label class="form-label text-muted small fw-bold">DESCRIPTION & INSTRUCTIONS</label>
                                <textarea name="description" class="form-control form-control-modern" rows="5">{{ $hw->description }}</textarea>
                            </div>

                            <!-- Existing Attachments Manager -->
                            @if($hw->attachments->count() > 0)
                                <div class="col-12">
                                    <label class="form-label text-muted small fw-bold">MANAGE EXISTING ATTACHMENTS</label>
                                    <div class="border p-3 rounded-2 bg-light">
                                        <div class="row g-2">
                                            @foreach($hw->attachments as $attach)
                                                <div class="col-md-6 d-flex align-items-center justify-content-between border-bottom pb-2 mb-2">
                                                    <div class="d-flex align-items-center text-truncate me-2">
                                                        @if($attach->file_type == 'pdf')
                                                            <i class="bi bi-filetype-pdf text-danger me-2 fs-5"></i>
                                                        @elseif($attach->file_type == 'image')
                                                            <i class="bi bi-image text-success me-2 fs-5"></i>
                                                        @elseif($attach->file_type == 'video')
                                                            <i class="bi bi-file-play text-info me-2 fs-5"></i>
                                                        @else
                                                            <i class="bi bi-file-earmark text-secondary me-2 fs-5"></i>
                                                        @endif
                                                        <a href="{{ asset($attach->file_path) }}" target="_blank" class="small text-dark text-truncate d-inline-block" style="max-width: 180px;">
                                                            {{ $attach->file_name }}
                                                        </a>
                                                    </div>
                                                    <div class="form-check">
                                                        <input class="form-check-input" type="checkbox" name="delete_attachments[]" value="{{ $attach->id }}" id="del_attach_{{ $attach->id }}">
                                                        <label class="form-check-label text-danger small fw-bold" for="del_attach_{{ $attach->id }}">
                                                            Delete
                                                        </label>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endif
                        </div>
                    </div>
                    <div class="modal-footer bg-light">
                        <button type="button" class="btn btn-secondary border bg-white text-dark py-2 px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-primary py-2 px-4"><i class="bi bi-save me-2"></i>Save Changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endforeach
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const classSelect = document.getElementById('filter_class_id');
    const sectionSelect = document.getElementById('filter_section_id');

    if(classSelect) {
        classSelect.addEventListener('change', function() {
            const classId = this.value;
            sectionSelect.innerHTML = '<option value="">All Sections</option>';
            
            if(classId) {
                fetch(`{{ route('school.ajax.get_sections') }}?class_id=${classId}`)
                    .then(response => response.json())
                    .then(data => {
                        data.forEach(sec => {
                            const option = document.createElement('option');
                            option.value = sec.id;
                            option.textContent = sec.name;
                            sectionSelect.appendChild(option);
                        });
                    })
                    .catch(err => console.error('Error fetching sections:', err));
            }
        });
    }
});
</script>
@endsection
