@extends('layouts.school')
@section('title', 'Marks Entry')
@section('content')
<div class="row">
    <div class="col-12 mb-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="mb-0"><i class="bi bi-filter-square me-2"></i>Filter Students for Marks Entry</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('school.exams.marks_entry') }}" method="POST">
                    @csrf
                    <div class="row g-3">
                        <div class="col-md-3 text-start">
                            <label class="form-label fw-semibold" style="color: #475569;">Select Exam <span class="text-danger">*</span></label>
                            <select name="exam_id" class="form-select form-control-modern bg-light" required onchange="this.form.submit()">
                                <option value="">-- Choose Exam --</option>
                                @foreach($exams as $ex)
                                    <option value="{{ $ex->id }}" {{ $examId == $ex->id ? 'selected' : '' }}>{{ $ex->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 text-start">
                            <label class="form-label fw-semibold" style="color: #475569;">Select Class <span class="text-danger">*</span></label>
                            <select name="class_id" id="marks_class_id" class="form-select form-control-modern bg-light" required>
                                <option value="">-- Choose Class --</option>
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}" {{ $classId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 text-start">
                            <label class="form-label fw-semibold" style="color: #475569;">Select Section <span class="text-danger">*</span></label>
                            <select name="section_id" id="marks_section_id" class="form-select form-control-modern bg-light" required onchange="this.form.submit()">
                                <option value="">-- Choose Section --</option>
                                @foreach($sections as $s)
                                    <option value="{{ $s->id }}" {{ $sectionId == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3 text-start">
                            <label class="form-label fw-semibold" style="color: #475569;">Select Subject <span class="text-danger">*</span></label>
                            <select name="subject_id" id="marks_subject_id" class="form-select form-control-modern bg-light" required onchange="this.form.submit()">
                                <option value="">-- Choose Subject --</option>
                                @foreach($subjects as $sub)
                                    <option value="{{ $sub->id }}" {{ $subjectId == $sub->id ? 'selected' : '' }}>{{ $sub->name }} ({{ $sub->code ?? '-' }})</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if($examSubject && count($studentsList) > 0)
    <div class="col-12">
        <div class="card-modern">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-pencil-square me-2"></i>Enter Marks: {{ $examSubject->exam->name }} - {{ $examSubject->subject->name }}</h5>
                <span class="badge bg-primary px-3 py-2">Max Marks: {{ $examSubject->max_marks }} | Passing Marks: {{ $examSubject->passing_marks }}</span>
            </div>
            <form action="{{ route('school.exams.marks_entry.store') }}" method="POST">
                @csrf
                <input type="hidden" name="exam_id" value="{{ $examId }}">
                <input type="hidden" name="subject_id" value="{{ $subjectId }}">
                
                <div class="card-body p-0">
                    <div class="table-responsive">
                        <table class="table table-hover align-middle mb-0">
                            <thead class="table-light">
                                <tr>
                                    <th class="ps-4">Roll No.</th>
                                    <th>Admission No.</th>
                                    <th>Student Name</th>
                                    <th style="width: 250px;">Marks Obtained</th>
                                </tr>
                            </thead>
                            <tbody>
                                @foreach($studentsList as $student)
                                <tr>
                                    <td class="ps-4">{{ $student->academics->first()->roll_no ?? '-' }}</td>
                                    <td><code>{{ $student->admission_no }}</code></td>
                                    <td class="fw-semibold">{{ $student->name }}</td>
                                    <td>
                                        <div class="input-group">
                                            <input type="number" step="0.1" name="marks[{{ $student->id }}]" 
                                                class="form-control form-control-modern bg-light text-center fw-bold" 
                                                min="0" max="{{ $examSubject->max_marks }}" 
                                                value="{{ $student->marks_obtained }}" 
                                                placeholder="Enter Mark">
                                            <span class="input-group-text bg-light text-muted">/ {{ $examSubject->max_marks }}</span>
                                        </div>
                                    </td>
                                </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                
                <div class="card-footer bg-light border-top p-4 d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary px-5 py-2.5 rounded-3 fw-semibold shadow-sm"><i class="bi bi-check2-square me-2"></i> Save Marks Sheet</button>
                </div>
            </form>
        </div>
    </div>
    @elseif($examId && $classId && $sectionId && $subjectId)
    <div class="col-12 text-center py-5">
        <div class="card-modern p-5 bg-white shadow-sm border border-light">
            <i class="bi bi-exclamation-triangle text-warning" style="font-size: 3rem;"></i>
            <h4 class="mt-3 fw-bold">No Students or Subject Mapping found!</h4>
            <p class="text-muted mb-0">Ensure that the selected subject is mapped to this exam for this class in **Subject Setup**, and active students are enrolled in this class-section.</p>
        </div>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const classSelect = document.getElementById('marks_class_id');
    const sectionSelect = document.getElementById('marks_section_id');
    const subjectSelect = document.getElementById('marks_subject_id');

    if (classSelect) {
        classSelect.addEventListener('change', function() {
            const classId = this.value;
            sectionSelect.innerHTML = '<option value="">-- Choose Section --</option>';
            if (subjectSelect) {
                subjectSelect.innerHTML = '<option value="">-- Choose Subject --</option>';
            }
            
            if (classId) {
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
