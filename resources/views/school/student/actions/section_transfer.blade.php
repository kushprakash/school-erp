@extends('layouts.school')
@section('title', 'Section Transfer')
@section('content')
<div class="row g-4">
    <div class="col-12">
        <div class="card-modern">
            <div class="card-header-modern d-flex align-items-center justify-content-between">
                <h5 class="mb-0"><i class="bi bi-arrow-left-right me-2 text-primary"></i>Section Transfer</h5>
                <span class="badge bg-secondary rounded-pill fs-6">
                    Session: {{ session('school_academic_session_name', 'N/A') }}
                </span>
            </div>
            <div class="card-body">

                {{-- Source Filter --}}
                <div class="p-3 bg-light rounded-3 border mb-4">
                    <h6 class="fw-bold text-muted mb-3"><i class="bi bi-1-circle-fill me-2 text-primary"></i>Select Source Class &amp; Section</h6>
                    <form action="{{ route('school.student.section_transfer') }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Current Class <span class="text-danger">*</span></label>
                            <select name="class_id" id="class_id" class="form-select" required>
                                <option value="">Select Class</option>
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Current Section <span class="text-danger">*</span></label>
                            <select name="section_id" id="section_id" class="form-select" data-old="{{ request('section_id') }}" required>
                                <option value="">Select Section</option>
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary w-100">
                                <i class="bi bi-search me-1"></i> Get Students
                            </button>
                        </div>
                    </form>
                </div>

                @if(request()->has('class_id') && request()->has('section_id'))
                <form action="{{ route('school.student.section_transfer.update') }}" method="POST" id="transferForm">
                    @csrf
                    {{-- Pass source class + section for roll re-sequencing --}}
                    <input type="hidden" name="class_id" value="{{ request('class_id') }}">
                    <input type="hidden" name="section_id" value="{{ request('section_id') }}">

                    {{-- Target Section --}}
                    <div class="p-3 bg-light rounded-3 border mb-3">
                        <h6 class="fw-bold text-muted mb-3"><i class="bi bi-2-circle-fill me-2 text-success"></i>Select Target Section</h6>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-semibold">Transfer To Section <span class="text-danger">*</span></label>
                                <select name="target_section_id" id="target_section_id" class="form-select border-success" required>
                                    <option value="">Select Target Section</option>
                                    @foreach($classes->find(request('class_id'))?->sections ?? [] as $sec)
                                        <option value="{{ $sec->id }}" {{ old('target_section_id') == $sec->id ? 'selected' : '' }}>{{ $sec->name }}</option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-6">
                                <div class="alert alert-info border-0 py-2 mb-0 mt-3">
                                    <i class="bi bi-info-circle me-2"></i>
                                    Transferred students will get roll numbers <strong>continuing after</strong> the last roll in the target section.<br>
                                    Remaining students in source section will be <strong>re-numbered from 1</strong>.
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- Student Table --}}
                    <h6 class="fw-bold text-muted mb-2"><i class="bi bi-3-circle-fill me-2 text-warning"></i>Select Students to Transfer</h6>
                    <div class="table-responsive">
                        <table class="table table-hover align-middle border">
                            <thead style="background:var(--primary);color:#fff;">
                                <tr>
                                    <th style="width:40px;">
                                        <input class="form-check-input" type="checkbox" id="selectAll">
                                    </th>
                                    <th style="width:70px;">#Roll</th>
                                    <th>Adm. No</th>
                                    <th>Student Name</th>
                                    <th>Gender</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($students as $i => $student)
                                @php $acad = $student->academics->first(); @endphp
                                <tr>
                                    <td>
                                        <input class="form-check-input student-cb" type="checkbox" name="student_ids[]" value="{{ $student->id }}">
                                    </td>
                                    <td><span class="badge bg-secondary">{{ $acad?->roll_no ?? ($i+1) }}</span></td>
                                    <td class="text-muted small">{{ $student->admission_no }}</td>
                                    <td class="fw-bold">{{ $student->name }}</td>
                                    <td>{{ ucfirst($student->gender) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>No students found in this class/section.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    @if(count($students) > 0)
                    <div class="d-flex justify-content-between align-items-center mt-3">
                        <span class="text-muted" id="selectedCount">0 student(s) selected</span>
                        <button type="submit" class="btn btn-success px-5" id="transferBtn" disabled
                            onclick="return confirm('Transfer selected students and auto-update roll numbers?');">
                            <i class="bi bi-arrow-right-circle-fill me-2"></i>Transfer Students
                        </button>
                    </div>
                    @endif
                </form>
                @endif

            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const classSelect        = document.getElementById('class_id');
    const sectionSelect      = document.getElementById('section_id');
    const targetSectionSelect= document.getElementById('target_section_id');
    const selectAll          = document.getElementById('selectAll');
    const transferBtn        = document.getElementById('transferBtn');
    const selectedCount      = document.getElementById('selectedCount');

    function fetchSections(classId, targetEl, oldVal = null) {
        targetEl.innerHTML = '<option value="">Select Section</option>';
        if (!classId) return;
        fetch(`{{ route('school.ajax.get_sections') }}?class_id=${classId}`)
            .then(r => r.json())
            .then(data => {
                data.forEach(sec => {
                    const sel = oldVal && oldVal == sec.id ? 'selected' : '';
                    targetEl.innerHTML += `<option value="${sec.id}" ${sel}>${sec.name}</option>`;
                });
            });
    }

    // Source class → source section
    if (classSelect) {
        classSelect.addEventListener('change', function() {
            fetchSections(this.value, sectionSelect);
            if (targetSectionSelect) fetchSections(this.value, targetSectionSelect);
        });
        if (classSelect.value) {
            fetchSections(classSelect.value, sectionSelect, sectionSelect.getAttribute('data-old'));
            if (targetSectionSelect) fetchSections(classSelect.value, targetSectionSelect, '{{ old('target_section_id') }}');
        }
    }

    // Checkboxes
    if (selectAll) {
        selectAll.addEventListener('change', function() {
            document.querySelectorAll('.student-cb').forEach(cb => cb.checked = this.checked);
            updateCount();
        });
    }
    document.querySelectorAll('.student-cb').forEach(cb => cb.addEventListener('change', updateCount));

    function updateCount() {
        const n = document.querySelectorAll('.student-cb:checked').length;
        if (selectedCount) selectedCount.textContent = `${n} student(s) selected`;
        if (transferBtn) transferBtn.disabled = n === 0;
    }
});
</script>
@endsection
