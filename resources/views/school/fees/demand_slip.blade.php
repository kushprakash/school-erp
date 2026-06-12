@extends('layouts.school')
@section('title', 'Demand Slip Print')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card-modern mb-4">
            <div class="card-header-modern">
                <h5 class="mb-0"><i class="bi bi-printer me-2"></i>Generate Demand Slip</h5>
            </div>
            <div class="card-body" style="padding: 1.5rem 2rem;">
                <form action="{{ route('school.fee.demand_slip') }}" method="GET">
                    <div class="row g-4 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-secondary">Class <span class="text-danger">*</span></label>
                            <select name="class_id" id="class_id" class="form-control form-control-modern bg-light" required onchange="filterSections()">
                                <option value="">Select Class</option>
                                @foreach($classes as $class)
                                    <option value="{{ $class->id }}" {{ $selectedClass == $class->id ? 'selected' : '' }}>{{ $class->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold text-secondary">Section</label>
                            <select name="section_id" id="section_id" class="form-control form-control-modern bg-light">
                                <option value="">All Sections</option>
                                @foreach($sections as $section)
                                    <option value="{{ $section->id }}" data-class="{{ $section->class_id }}" {{ $selectedSection == $section->id ? 'selected' : '' }}>{{ $section->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <div class="form-check mt-2">
                                <input class="form-check-input" type="checkbox" name="include_dropped" id="include_dropped" {{ request('include_dropped') ? 'checked' : '' }}>
                                <label class="form-check-label fw-semibold text-secondary" for="include_dropped">
                                    Include Dropped Students
                                </label>
                            </div>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100" style="border-radius: 0 !important; font-weight: 500;">
                                <i class="bi bi-search me-2"></i>Search
                            </button>
                        </div>
                    </div>
                </form>
            </div>
        </div>

        @if($selectedClass)
        <div class="card-modern">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-people me-2"></i>Students List</h5>
                <div>
                    <span class="badge bg-primary rounded-pill me-2" style="font-size: 0.85rem; padding: 0.5em 1em;">
                        {{ count($students) }} Students Found
                    </span>
                </div>
            </div>
            <div class="card-body p-0">
                <form action="{{ route('school.fee.demand_slip.generate') }}" method="POST" target="_blank">
                    @csrf
                    <div class="table-responsive">
                        <table class="table table-hover mb-0" style="border-collapse: separate; border-spacing: 0;">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 50px; padding-left: 1.5rem;">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="selectAll" onchange="toggleAll(this)">
                                        </div>
                                    </th>
                                    <th>Admission No</th>
                                    <th>Student Details</th>
                                    <th>Roll No</th>
                                    <th>Status</th>
                                    <th class="text-end" style="padding-right: 1.5rem;">Action</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($students as $student)
                                    <tr>
                                        <td style="padding-left: 1.5rem;">
                                            <div class="form-check">
                                                <input class="form-check-input student-checkbox" type="checkbox" name="students[]" value="{{ $student->id }}" onchange="updateBtn()">
                                            </div>
                                        </td>
                                        <td>{{ $student->admission_no }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($student->photo)
                                                    <img src="{{ str_starts_with($student->photo, 'http') ? $student->photo : asset('storage/' . $student->photo) }}" class="rounded-circle me-2" width="30" height="30" style="object-fit: cover;">
                                                @else
                                                    <div class="rounded-circle bg-secondary text-white d-flex align-items-center justify-content-center me-2" style="width: 30px; height: 30px; font-size: 12px;">
                                                        {{ strtoupper(substr($student->name, 0, 1)) }}
                                                    </div>
                                                @endif
                                                <div>
                                                    <div class="fw-bold">{{ $student->name }}</div>
                                                    <div class="small text-muted">{{ optional(optional($student->currentAcademic)->schoolClass)->name ?? 'N/A' }} - {{ optional(optional($student->currentAcademic)->section)->name ?? 'N/A' }}</div>
                                                </div>
                                            </div>
                                        </td>
                                        <td>{{ optional($student->currentAcademic)->roll_no ?? 'N/A' }}</td>
                                        <td>
                                            @if($student->status == 'active')
                                                <span class="badge bg-success">Active</span>
                                            @else
                                                <span class="badge bg-danger">{{ ucfirst($student->status) }}</span>
                                            @endif
                                        </td>
                                        <td class="text-end" style="padding-right: 1.5rem;">
                                            <button type="submit" name="students[]" value="{{ $student->id }}" class="btn btn-sm btn-outline-primary" style="border-radius: 0 !important;">
                                                <i class="bi bi-printer me-1"></i> Print
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-5">
                                            <i class="bi bi-info-circle display-6 d-block mb-3 text-secondary"></i>
                                            No students found for selected criteria.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    
                    @if(count($students) > 0)
                        <div class="card-footer bg-white text-end" style="padding: 1.5rem;">
                            <button type="submit" class="btn btn-success" style="border-radius: 0 !important; font-weight: 500;" id="printBulkBtn" disabled>
                                <i class="bi bi-printer-fill me-2"></i>Print Selected Demand Slips
                            </button>
                        </div>
                    @endif
                </form>
            </div>
        </div>
        @endif
    </div>
</div>
@endsection

@section('scripts')
<script>
    function filterSections() {
        var classId = document.getElementById('class_id').value;
        var sectionSelect = document.getElementById('section_id');
        var options = sectionSelect.getElementsByTagName('option');
        
        for (var i = 1; i < options.length; i++) {
            var opt = options[i];
            if (!classId || opt.getAttribute('data-class') == classId) {
                opt.style.display = '';
            } else {
                opt.style.display = 'none';
            }
        }
        sectionSelect.value = '';
    }
    
    function toggleAll(source) {
        var checkboxes = document.querySelectorAll('.student-checkbox');
        for (var i = 0; i < checkboxes.length; i++) {
            checkboxes[i].checked = source.checked;
        }
        updateBtn();
    }
    
    function updateBtn() {
        var anyChecked = document.querySelectorAll('.student-checkbox:checked').length > 0;
        document.getElementById('printBulkBtn').disabled = !anyChecked;
    }
    
    // Initial setup
    document.addEventListener('DOMContentLoaded', function() {
        if(document.getElementById('class_id').value) {
            filterSections();
            @if($selectedSection)
                document.getElementById('section_id').value = "{{ $selectedSection }}";
            @endif
        }
    });
</script>
@endsection
