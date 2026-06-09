@extends('layouts.school')

@section('title', 'Student Attendance')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Filter Panel -->
    <div class="col-12">
        <div class="card-modern p-4">
            <h5 class="fw-bold text-dark mb-4"><i class="bi bi-calendar-check text-primary me-2"></i>Student Attendance Register</h5>
            <form action="{{ route('school.attendance.student') }}" method="POST" class="row g-3 align-items-end">
                @csrf
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">SELECT CLASS</label>
                    <select name="class_id" id="f_class" class="form-select form-control-modern" required>
                        <option value="">-- Choose Class --</option>
                        @foreach($classes as $c)
                            <option value="{{ $c->id }}" {{ $class_id == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">SELECT SECTION</label>
                    <select name="section_id" id="f_section" class="form-select form-control-modern" required>
                        <option value="">-- Choose Section --</option>
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">ATTENDANCE DATE</label>
                    <input type="date" name="date" class="form-control form-control-modern" value="{{ $date }}" required>
                </div>
                <div class="col-md-3">
                    <button type="submit" class="btn btn-primary w-100 py-2.5 shadow-sm"><i class="bi bi-search me-2"></i>Load Class list</button>
                </div>
            </form>
        </div>
    </div>

    @if($class_id && $section_id)
        <!-- Attendance Sheet Panel -->
        <div class="col-12">
            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('school.attendance.student.store') }}" method="POST">
                @csrf
                <input type="hidden" name="attendance_date" value="{{ $date }}">
                <input type="hidden" name="class_id" value="{{ $class_id }}">
                <input type="hidden" name="section_id" value="{{ $section_id }}">

                <div class="card-modern p-0 overflow-hidden">
                    <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                        <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-card-checklist text-primary me-2"></i>Attendance Sheet ({{ \Carbon\Carbon::parse($date)->format('d M Y') }})</h6>
                        <div class="small text-muted">Total Students: {{ count($students) }}</div>
                    </div>
                    <div class="table-responsive-modern">
                        <table class="table table-modern align-middle mb-0">
                            <thead>
                                <tr>
                                    <th class="ps-4">Roll No</th>
                                    <th>Student Name</th>
                                    <th>Admission No</th>
                                    <th style="width: 340px;">Attendance Status</th>
                                    <th class="pe-4">Remarks</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($students as $st)
                                    @php $acad = $st->academics->first(); @endphp
                                    <tr>
                                        <td class="ps-4">
                                            @if($acad && $acad->roll_no)
                                                <span class="badge bg-primary px-2.5 py-1.5 rounded-pill">{{ $acad->roll_no }}</span>
                                            @else
                                                <span class="text-muted">—</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                @if($st->photo)
                                                    <img src="{{ asset($st->photo) }}" class="rounded-circle me-2" style="width:35px;height:35px;object-fit:cover;">
                                                @else
                                                    <div class="rounded-circle me-2 bg-light d-flex align-items-center justify-content-center text-secondary fw-bold" style="width:35px;height:35px;border:1px solid #e2e8f0;">
                                                        {{ strtoupper(substr($st->name, 0, 1)) }}
                                                    </div>
                                                @endif
                                                <div class="fw-bold text-dark">{{ $st->name }}</div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="badge bg-secondary">{{ $st->admission_no }}</span>
                                        </td>
                                        <td>
                                            <div class="d-flex gap-3 align-items-center">
                                                <div class="form-check form-check-inline mb-0">
                                                    <input type="radio" class="form-check-input" name="attendance[{{ $st->id }}][status]" id="pres_{{ $st->id }}" value="present" {{ $st->attendance_status === 'present' ? 'checked' : '' }}>
                                                    <label class="form-check-label text-success fw-bold mb-0" for="pres_{{ $st->id }}">Present</label>
                                                </div>
                                                <div class="form-check form-check-inline mb-0">
                                                    <input type="radio" class="form-check-input" name="attendance[{{ $st->id }}][status]" id="abs_{{ $st->id }}" value="absent" {{ $st->attendance_status === 'absent' ? 'checked' : '' }}>
                                                    <label class="form-check-label text-danger fw-bold mb-0" for="abs_{{ $st->id }}">Absent</label>
                                                </div>
                                                <div class="form-check form-check-inline mb-0">
                                                    <input type="radio" class="form-check-input" name="attendance[{{ $st->id }}][status]" id="late_{{ $st->id }}" value="late" {{ $st->attendance_status === 'late' ? 'checked' : '' }}>
                                                    <label class="form-check-label text-warning fw-bold mb-0" for="late_{{ $st->id }}">Late</label>
                                                </div>
                                                <div class="form-check form-check-inline mb-0">
                                                    <input type="radio" class="form-check-input" name="attendance[{{ $st->id }}][status]" id="half_{{ $st->id }}" value="half_day" {{ $st->attendance_status === 'half_day' ? 'checked' : '' }}>
                                                    <label class="form-check-label text-info fw-bold mb-0" for="half_{{ $st->id }}">Half Day</label>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="pe-4">
                                            <input type="text" name="attendance[{{ $st->id }}][remarks]" class="form-control form-control-modern py-1 px-2" placeholder="Remarks" value="{{ $st->remarks }}">
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="5" class="text-center py-5 text-muted">
                                            <i class="bi bi-inbox fs-2 d-block mb-2"></i>No active students in this Class & Section.
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                    @if(count($students) > 0)
                        <div class="card-footer bg-light border-top p-3 d-flex justify-content-end">
                            <button type="submit" class="btn btn-primary px-4 py-2 shadow-sm"><i class="bi bi-save me-2"></i>Save Attendance</button>
                        </div>
                    @endif
                </div>
            </form>
        </div>
    @endif
</div>
@endsection

@section('styles')
<style>
.form-check-input:checked[value="present"] {
    background-color: #198754 !important;
    border-color: #198754 !important;
}
.form-check-input:checked[value="absent"] {
    background-color: #dc3545 !important;
    border-color: #dc3545 !important;
}
.form-check-input:checked[value="late"] {
    background-color: #ffc107 !important;
    border-color: #ffc107 !important;
}
.form-check-input:checked[value="half_day"] {
    background-color: #0dcaf0 !important;
    border-color: #0dcaf0 !important;
}
.form-check-input {
    cursor: pointer;
    width: 1.15em;
    height: 1.15em;
}
.form-check-label {
    cursor: pointer;
    font-size: 0.95rem;
    user-select: none;
}
</style>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const classSel = document.getElementById('f_class');
    const sectionSel = document.getElementById('f_section');
    const getSectionsUrl = '{{ route("school.ajax.get_sections") }}';

    function loadSections(classId, oldSection = null) {
        sectionSel.innerHTML = '<option value="">-- Choose Section --</option>';
        if (!classId) return;
        fetch(`${getSectionsUrl}?class_id=${classId}`)
            .then(r => r.json())
            .then(data => {
                data.forEach(sec => {
                    const sel = (oldSection && oldSection == sec.id) ? 'selected' : '';
                    sectionSel.innerHTML += `<option value="${sec.id}" ${sel}>${sec.name}</option>`;
                });
            });
    }

    classSel.addEventListener('change', function () {
        loadSections(this.value);
    });

    const oldClassId = '{{ $class_id }}';
    const oldSectionId = '{{ $section_id }}';
    if (oldClassId) {
        loadSections(oldClassId, oldSectionId || null);
    }
});
</script>
@endsection
