@extends('layouts.school')
@section('title', 'Result Generation')
@section('content')
<div class="row text-start">
    <div class="col-12 mb-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="mb-0"><i class="bi bi-gear-wide-connected me-2"></i>Generate/Compile Class Results</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('school.exams.result_generation.process') }}" method="POST">
                    @csrf
                    <div class="row g-3 align-items-end">
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="color: #475569;">Select Exam <span class="text-danger">*</span></label>
                            <select name="exam_id" class="form-select form-control-modern bg-light" required>
                                <option value="">-- Choose Exam --</option>
                                @foreach($exams as $ex)
                                    <option value="{{ $ex->id }}" {{ $examId == $ex->id ? 'selected' : '' }}>{{ $ex->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="color: #475569;">Select Class <span class="text-danger">*</span></label>
                            <select name="class_id" id="compile_class_id" class="form-select form-control-modern bg-light" required>
                                <option value="">-- Choose Class --</option>
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}" {{ $classId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="color: #475569;">Select Section <span class="text-danger">*</span></label>
                            <select name="section_id" id="compile_section_id" class="form-select form-control-modern bg-light" required>
                                <option value="">-- Choose Section --</option>
                                @foreach($sections as $s)
                                    <option value="{{ $s->id }}" {{ $sectionId == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <button type="submit" class="btn btn-success w-100 py-2.5 rounded-3 fw-semibold shadow-sm"><i class="bi bi-cpu me-2"></i> Compile & Rank Results</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Filter/Search Results -->
    <div class="col-12 mb-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="mb-0"><i class="bi bi-search me-2"></i>Search Compiled Results</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('school.exams.result_generation') }}" method="POST">
                    @csrf
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
                            <label class="form-label fw-semibold" style="color: #475569;">Select Exam</label>
                            <select name="exam_id" class="form-select form-control-modern bg-light" required>
                                <option value="">-- Choose Exam --</option>
                                @foreach($exams as $ex)
                                    <option value="{{ $ex->id }}" {{ $examId == $ex->id ? 'selected' : '' }}>{{ $ex->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="color: #475569;">Select Class</label>
                            <select name="class_id" id="search_class_id" class="form-select form-control-modern bg-light" required>
                                <option value="">-- Choose Class --</option>
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}" {{ $classId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="color: #475569;">Select Section</label>
                            <select name="section_id" id="search_section_id" class="form-select form-control-modern bg-light" required>
                                <option value="">-- Choose Section --</option>
                                @foreach($sections as $s)
                                    <option value="{{ $s->id }}" {{ $sectionId == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100 py-2.5 rounded-3 fw-semibold"><i class="bi bi-search me-2"></i> View Results</button>
                        </div>
                    </div>
                </form>
            </div>
        </div>
    </div>

    @if($examId && $classId && $sectionId)
    <div class="col-12">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="mb-0"><i class="bi bi-file-earmark-spreadsheet me-2"></i>Compiled Results Sheet</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4">Student Name</th>
                                <th>Admission No.</th>
                                <th>Total Marks</th>
                                <th>Percentage</th>
                                <th>Grade</th>
                                <th>Status</th>
                                <th>Rank Details</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($results as $res)
                            <tr>
                                <td class="ps-4 fw-semibold text-dark">{{ $res->student->name }}</td>
                                <td><code>{{ $res->student->admission_no }}</code></td>
                                <td><strong>{{ $res->total_obtained_marks }}</strong> / {{ $res->total_max_marks }}</td>
                                <td><strong>{{ round($res->percentage, 2) }}%</strong></td>
                                <td><span class="badge bg-primary px-3 py-1.5 fs-6">{{ $res->grade }}</span></td>
                                <td>
                                    @if($res->result_status === 'Pass')
                                        <span class="badge bg-success-subtle text-success border border-success px-3 py-1 rounded-pill">Pass</span>
                                    @elseif($res->result_status === 'Compartment')
                                        <span class="badge bg-warning-subtle text-warning border border-warning px-3 py-1 rounded-pill">Compartment</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger px-3 py-1 rounded-pill">Fail</span>
                                    @endif
                                </td>
                                <td><span class="text-muted"><i class="bi bi-trophy-fill text-warning me-1"></i> {{ $res->remarks }}</span></td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No compiled results found for this selection. Click "Compile & Rank Results" to process.</td>
                            </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    function setupClassSectionAjax(classSelectId, sectionSelectId, defaultText) {
        const classSelect = document.getElementById(classSelectId);
        const sectionSelect = document.getElementById(sectionSelectId);

        if (classSelect && sectionSelect) {
            classSelect.addEventListener('change', function() {
                const classId = this.value;
                sectionSelect.innerHTML = `<option value="">${defaultText}</option>`;
                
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
    }

    setupClassSectionAjax('compile_class_id', 'compile_section_id', '-- Choose Section --');
    setupClassSectionAjax('search_class_id', 'search_section_id', '-- Choose Section --');
});
</script>
@endsection
