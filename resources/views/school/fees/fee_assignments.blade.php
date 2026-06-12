@extends('layouts.school')
@section('title', 'Assign Fees')
@section('content')
<div class="row">
    <div class="col-12">
        <div class="card-modern mb-4">
            <div class="card-header-modern">
                <h5 class="mb-0"><i class="bi bi-funnel me-2"></i>Filter Students</h5>
            </div>
            <div class="card-body" style="padding: 1.5rem 2rem;">
                <form action="{{ route('school.fee.assignments') }}" method="POST">
                    @csrf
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
                            <label class="form-label fw-semibold text-secondary">Fee Structure <span class="text-danger">*</span></label>
                            <select name="fee_structure_id" class="form-control form-control-modern bg-light" required>
                                <option value="">Select Fee Structure</option>
                                @foreach($feeStructures as $structure)
                                    @php $calcTotal = $structure->feeTypes->sum('pivot.amount'); @endphp
                                    <option value="{{ $structure->id }}" {{ $selectedStructureId == $structure->id ? 'selected' : '' }}>
                                        {{ $structure->name }} (₹{{ number_format($calcTotal, 2) }})
                                    </option>
                                @endforeach
                            </select>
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

        @if($selectedClass && $selectedStructureId)
        <div class="card-modern">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-people me-2"></i>Student List</h5>
            </div>
            
            <form action="{{ route('school.fee.assignments.store') }}" method="POST">
                @csrf
                <input type="hidden" name="fee_structure_id" value="{{ $selectedStructureId }}">
                
                <div class="card-body bg-light border-bottom" style="padding: 1.5rem 2rem;">
                    <div class="row g-4 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-secondary">Start Month <span class="text-danger">*</span></label>
                            <select name="start_month" class="form-control form-control-modern bg-white" required>
                                @foreach([4=>'April', 5=>'May', 6=>'June', 7=>'July', 8=>'August', 9=>'September', 10=>'October', 11=>'November', 12=>'December', 1=>'January', 2=>'February', 3=>'March'] as $num => $name)
                                    <option value="{{ $num }}">{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <label class="form-label fw-semibold text-secondary">End Month <span class="text-danger">*</span></label>
                            <select name="end_month" class="form-control form-control-modern bg-white" required>
                                @foreach([4=>'April', 5=>'May', 6=>'June', 7=>'July', 8=>'August', 9=>'September', 10=>'October', 11=>'November', 12=>'December', 1=>'January', 2=>'February', 3=>'March'] as $num => $name)
                                    <option value="{{ $num }}" {{ $num == 3 ? 'selected' : '' }}>{{ $name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-4">
                            <button type="submit" class="btn btn-success w-100" style="border-radius: 0 !important; font-weight: 500;" id="assignBtn" disabled>
                                <i class="bi bi-check-circle me-2"></i>Assign Fees to Selected
                            </button>
                        </div>
                    </div>
                </div>

                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 50px;">
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" id="selectAll" onchange="toggleAll(this)">
                                        </div>
                                    </th>
                                    <th>Admission No</th>
                                    <th>Student Details</th>
                                    <th>Roll No</th>
                                    <th>Father Details</th>
                                    <th>Status</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($students as $student)
                                    @php
                                        // Check if already assigned
                                        $isAssigned = $student->feeAssignments->count() > 0;
                                    @endphp
                                    <tr class="{{ $isAssigned ? 'table-success' : '' }}">
                                        <td>
                                            <div class="form-check">
                                                <input class="form-check-input student-checkbox" type="checkbox" name="students[]" value="{{ $student->id }}" {{ $isAssigned ? 'checked' : '' }} onchange="updateBtn()">
                                            </div>
                                        </td>
                                        <td>{{ $student->admission_no }}</td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                   @if($student->photo)
                                                    <img src="{{ asset($student->photo) }}" class="rounded-circle me-2" style="width:35px;height:35px;object-fit:cover;">
                                                    @else
                                                    <div class="rounded-circle me-2 bg-light d-flex align-items-center justify-content-center text-secondary fw-bold"
                                                        style="width:35px;height:35px;border:1px solid #e2e8f0;">
                                                        {{ strtoupper(substr($student->name,0,1)) }}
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
                                            <div class="fw-bold text-secondary" style="font-size: 14px;">{{ optional($student->family)->father_name ?? 'N/A' }}</div>
                                            <div class="small text-muted"><i class="bi bi-telephone"></i> {{ optional($student->family)->father_mobile ?? $student->student_mobile ?? 'N/A' }}</div>
                                        </td>
                                        <td>
                                            @if($isAssigned)
                                                <span class="badge bg-success"><i class="bi bi-check2-all me-1"></i>Assigned</span>
                                            @else
                                                <span class="badge bg-secondary">Unassigned</span>
                                            @endif
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-4 text-muted">
                                            No active students found in this selection.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </form>
        </div>
        @endif
    </div>
</div>

<script>
    function filterSections() {
        const classId = document.getElementById('class_id').value;
        const sectionSelect = document.getElementById('section_id');
        const options = sectionSelect.options;

        for (let i = 0; i < options.length; i++) {
            if (options[i].value === "") {
                continue;
            }
            if (classId === "" || options[i].getAttribute('data-class') === classId) {
                options[i].style.display = "";
            } else {
                options[i].style.display = "none";
            }
        }
        sectionSelect.value = "";
    }

    function toggleAll(source) {
        const checkboxes = document.querySelectorAll('.student-checkbox');
        checkboxes.forEach(checkbox => checkbox.checked = source.checked);
        updateBtn();
    }

    function updateBtn() {
        const checkedCount = document.querySelectorAll('.student-checkbox:checked').length;
        const btn = document.getElementById('assignBtn');
        if (checkedCount > 0) {
            btn.disabled = false;
            btn.innerHTML = `<i class="bi bi-check-circle me-2"></i>Assign Fees to ${checkedCount} Selected`;
        } else {
            btn.disabled = true;
            btn.innerHTML = `<i class="bi bi-check-circle me-2"></i>Assign Fees to Selected`;
        }
    }

    // Call on load
    document.addEventListener('DOMContentLoaded', function() {
        filterSections();
        updateBtn();
    });
</script>
@endsection
