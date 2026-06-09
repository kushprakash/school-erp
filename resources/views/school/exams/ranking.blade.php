@extends('layouts.school')
@section('title', 'Class Ranking Leaderboard')
@section('content')
<div class="row text-start">
    <div class="col-12 mb-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="mb-0"><i class="bi bi-trophy me-2"></i>Filter Class Leaderboard</h5>
            </div>
            <div class="card-body p-4">
                <form action="{{ route('school.exams.ranking') }}" method="POST">
                    @csrf
                    <div class="row g-3 align-items-end">
                        <div class="col-md-4">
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
                            <select name="class_id" id="rank_class_id" class="form-select form-control-modern bg-light" required>
                                <option value="">-- Choose Class --</option>
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}" {{ $classId == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label class="form-label fw-semibold" style="color: #475569;">Select Section <span class="text-danger">*</span></label>
                            <select name="section_id" id="rank_section_id" class="form-select form-control-modern bg-light" required>
                                <option value="">-- Choose Section --</option>
                                @foreach($sections as $s)
                                    <option value="{{ $s->id }}" {{ $sectionId == $s->id ? 'selected' : '' }}>{{ $s->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <button type="submit" class="btn btn-primary w-100 py-2.5 rounded-3 fw-semibold"><i class="bi bi-search me-2"></i> View Leaderboard</button>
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
                <h5 class="mb-0"><i class="bi bi-stars me-2"></i>Class Rankings & Leaderboard</h5>
            </div>
            <div class="card-body p-0">
                <div class="table-responsive">
                    <table class="table table-hover align-middle mb-0">
                        <thead class="table-light">
                            <tr>
                                <th class="ps-4" style="width: 100px;">Rank</th>
                                <th>Student Name</th>
                                <th>Admission No.</th>
                                <th>Total Obtained Marks</th>
                                <th>Percentage</th>
                                <th>Grade</th>
                                <th>Status</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($rankings as $index => $rank)
                            <tr class="{{ $index == 0 ? 'table-warning-subtle' : ($index == 1 ? 'table-secondary-subtle' : ($index == 2 ? 'table-danger-subtle' : '')) }}">
                                <td class="ps-4">
                                    @if($index == 0)
                                        <span class="badge bg-warning text-dark fs-6 py-1 px-3 rounded-pill"><i class="bi bi-trophy-fill"></i> 1st</span>
                                    @elseif($index == 1)
                                        <span class="badge bg-secondary text-white fs-6 py-1 px-3 rounded-pill">2nd</span>
                                    @elseif($index == 2)
                                        <span class="badge bg-danger text-white fs-6 py-1 px-3 rounded-pill">3rd</span>
                                    @else
                                        <span class="fw-bold text-muted ps-2">{{ $index + 1 }}</span>
                                    @endif
                                </td>
                                <td class="fw-bold text-dark">{{ $rank->student->name }}</td>
                                <td><code>{{ $rank->student->admission_no }}</code></td>
                                <td><strong>{{ $rank->total_obtained_marks }}</strong> / {{ $rank->total_max_marks }}</td>
                                <td><strong class="text-primary fs-5">{{ round($rank->percentage, 2) }}%</strong></td>
                                <td><span class="badge bg-dark px-3 py-1.5">{{ $rank->grade }}</span></td>
                                <td>
                                    @if($rank->result_status === 'Pass')
                                        <span class="badge bg-success-subtle text-success border border-success px-3 py-1 rounded-pill">Pass</span>
                                    @elseif($rank->result_status === 'Compartment')
                                        <span class="badge bg-warning-subtle text-warning border border-warning px-3 py-1 rounded-pill">Compartment</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger px-3 py-1 rounded-pill">Fail</span>
                                    @endif
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No compiled rankings found. Compile results under **Result Generation** first.</td>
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
    const classSelect = document.getElementById('rank_class_id');
    const sectionSelect = document.getElementById('rank_section_id');

    if (classSelect && sectionSelect) {
        classSelect.addEventListener('change', function() {
            const classId = this.value;
            sectionSelect.innerHTML = '<option value="">-- Choose Section --</option>';
            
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
