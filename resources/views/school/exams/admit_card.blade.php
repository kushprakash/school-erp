@extends('layouts.school')
@section('title', 'Exam Admit Cards')
@section('content')
<div class="row text-start">
    <!-- Filters Card -->
    <div class="col-12 mb-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="mb-0"><i class="bi bi-card-heading me-2"></i>Filter Students for Admit Cards</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('school.exams.admit_card') }}" method="POST">
                    @csrf
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="color: #475569;">Select Exam <span class="text-danger">*</span></label>
                            <select name="exam_id" class="form-select form-control-modern bg-light" required onchange="this.form.submit()">
                                <option value="">-- Choose Exam --</option>
                                @foreach($exams as $ex)
                                    <option value="{{ $ex->id }}" {{ $examId == $ex->id ? 'selected' : '' }}>{{ $ex->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="color: #475569;">Select Class <span class="text-danger">*</span></label>
                            <select name="class_id" id="admit_class_id" class="form-select form-control-modern bg-light" required>
                                <option value="">-- Choose Class --</option>
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}" {{ $classId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="color: #475569;">Select Section <span class="text-danger">*</span></label>
                            <select name="section_id" id="admit_section_id" class="form-select form-control-modern bg-light" required onchange="this.form.submit()">
                                <option value="">-- Choose Section --</option>
                                @foreach($sections as $s)
                                    <option value="{{ $s->id }}" {{ $sectionId == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100 py-2.5 rounded-3 fw-semibold"><i class="bi bi-search me-2"></i> View Students</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if($examId)
    <!-- Admit Card Config & List Column -->
    <div class="col-lg-4 mb-4 d-none">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="mb-0"><i class="bi bi-gear-fill me-2"></i>Admit Card Settings</h5>
            </div>
            <form action="{{ route('school.exams.admit_card.store_settings') }}" method="POST">
                @csrf
                <input type="hidden" name="exam_id" value="{{ $examId }}">
                <div class="card-body p-4 text-start">
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color: #475569;">Examination Venue / Center Name</label>
                        <input type="text" name="center_name" class="form-control form-control-modern bg-light" 
                            placeholder="e.g. St. Jude High School / Campus Center" 
                            value="{{ $admitCardSetting->center_name ?? '' }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color: #475569;">Center Code</label>
                        <input type="text" name="center_code" class="form-control form-control-modern bg-light" 
                            placeholder="e.g. 8104 / ND-90" 
                            value="{{ $admitCardSetting->center_code ?? '' }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color: #475569;">Permitted Materials</label>
                        <input type="text" name="allowed_materials" class="form-control form-control-modern bg-light" 
                            placeholder="e.g. Pen, Pencil, Admit Card, Ruler" 
                            value="{{ $admitCardSetting->allowed_materials ?? '' }}">
                    </div>
                    <div class="mb-3">
                        <label class="form-label fw-semibold" style="color: #475569;">Candidate Instructions</label>
                        <textarea name="instructions" class="form-control form-control-modern bg-light" rows="5" placeholder="Enter instructions (one per line)...">{{ $admitCardSetting->instructions ?? '' }}</textarea>
                    </div>
                </div>
                <div class="card-footer bg-light border-top p-3 d-flex justify-content-end">
                    <button type="submit" class="btn btn-primary px-4"><i class="bi bi-save2 me-1"></i> Save Settings</button>
                </div>
            </form>
        </div>
    </div>

    <div class="col-lg-12 mb-4">
        @if($classId && $sectionId)
        <div class="card-modern">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-people me-2"></i>Students Directory</h5>
                @if(count($studentsList) > 0)
                    <a href="{{ route('school.exams.admit_card.print', 'bulk') }}?exam_id={{ $examId }}&class_id={{ $classId }}&section_id={{ $sectionId }}" target="_blank" class="btn btn-success text-white btn-sm"><i class="bi bi-printer-fill me-1"></i> Bulk Print Admit Cards</a>
                @endif
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 80px;">Photo</th>
                                <th>Roll No.</th>
                                <th>Student Name</th>
                                <th>Admission No.</th>
                                <th>Father's Name</th>
                                <th>Action</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($studentsList as $student)
                            <tr>
                                <td class="ps-4">
                                    @if($student->photo)
                                        <img src="{{ asset($student->photo) }}" class="rounded" style="width: 45px; height: 45px; object-fit: cover; border: 1px solid #e2e8f0;">
                                    @else
                                        <div class="rounded bg-light text-secondary d-flex align-items-center justify-content-center fw-bold" style="width: 45px; height: 45px; border: 1px solid #e2e8f0; font-size: 14px;">
                                            {{ strtoupper(substr($student->name, 0, 1)) }}
                                        </div>
                                    @endif
                                </td>
                                <td>{{ $student->academics->first()->roll_no ?? '-' }}</td>
                                <td class="fw-semibold text-dark">{{ $student->name }}</td>
                                <td><code>{{ $student->admission_no }}</code></td>
                                <td>{{ $student->family->father_name ?? '-' }}</td>
                                <td>
                                    <a href="{{ route('school.exams.admit_card.print', $student->id) }}?exam_id={{ $examId }}" target="_blank" class="btn btn-sm btn-outline-success"><i class="bi bi-printer me-1"></i> Print Admit Card</a>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">No active students found in this selection.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
        @else
        <div class="card-modern p-5 bg-white shadow-sm border border-light text-center">
            <i class="bi bi-info-circle text-primary" style="font-size: 2.5rem;"></i>
            <h5 class="mt-3 fw-bold">Select Class and Section</h5>
            <p class="text-muted mb-0">Select a Class and Section in the filter above to view and print student admit cards.</p>
        </div>
        @endif
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    const classSelect = document.getElementById('admit_class_id');
    const sectionSelect = document.getElementById('admit_section_id');

    if(classSelect) {
        classSelect.addEventListener('change', function() {
            const classId = this.value;
            sectionSelect.innerHTML = '<option value="">-- Choose Section --</option>';
            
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
