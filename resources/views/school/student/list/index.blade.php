@extends('layouts.school')
@section('title', 'Student List')
@section('content')

<style>
.filter-bar { background: linear-gradient(135deg,#f8faff 0%,#eef2ff 100%); border: 1px solid #c7d2fe; border-radius: 12px; padding: 1.2rem 1.5rem; margin-bottom: 1.5rem; }
.roll-pill { min-width: 36px; text-align: center; font-weight: 700; }
</style>

<div class="row">
  <div class="col-12">
    <div class="card-modern">
      <div class="card-header-modern d-flex justify-content-between align-items-center">
        <h5 class="mb-0"><i class="bi bi-people me-2"></i>Student List</h5>
        <a href="{{ route('school.student.new_admission') }}" class="btn btn-primary btn-sm">
          <i class="bi bi-plus-circle me-1"></i>New Admission
        </a>
      </div>

      <div class="card-body">

        @if(session('success'))
        <div class="alert alert-success alert-dismissible fade show">
          <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
          <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        @endif

        {{-- ── FILTER BAR (Class + Section only) ─────────── --}}
        <div class="filter-bar">
          <form method="GET" action="{{ route('school.student.list') }}" class="row g-2 align-items-end">

            <div class="col-md-4">
              <label class="form-label fw-semibold small mb-1">Class</label>
              <select name="class_id" id="f_class" class="form-select form-select-sm">
                <option value="">All Classes</option>
                @foreach($classes as $c)
                  <option value="{{ $c->id }}" {{ $c->id == $classId ? 'selected' : '' }}>
                    {{ $c->name }}
                  </option>
                @endforeach
              </select>
            </div>

            <div class="col-md-4">
              <label class="form-label fw-semibold small mb-1">Section</label>
              <select name="section_id" id="f_section" class="form-select form-select-sm" data-old="{{ $sectionId }}">
                <option value="">All Sections</option>
              </select>
            </div>

            <div class="col-md-4 d-flex gap-2">
              <button type="submit" class="btn btn-primary btn-sm flex-fill">
                <i class="bi bi-funnel me-1"></i>Filter
              </button>
              <a href="{{ route('school.student.list') }}" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-x-circle"></i>
              </a>
            </div>

          </form>
        </div>
        {{-- ── END FILTER BAR ─────────────────────────────── --}}

        <div class="table-responsive">
          <table class="table table-hover align-middle">
            <thead style="background:var(--primary);color:#fff;">
              <tr>
                <th>Roll No</th>
                <th>Adm. No</th>
                <th>Student Name</th>
                <th>Class / Section</th>
                <th>Father's Name</th>
                <th>Mobile</th>
                <th>Status</th>
                <th>Action</th>
              </tr>
            </thead>
            <tbody>
              @forelse($students as $student)
              @php $acad = $student->academics->first(); @endphp
              <tr>
                <td class="text-center">
                  @if($acad && $acad->roll_no)
                    <span class="badge bg-primary rounded-pill roll-pill">{{ $acad->roll_no }}</span>
                  @else
                    <span class="text-muted">—</span>
                  @endif
                </td>
                <td>
                  <span class="badge bg-secondary">{{ $student->admission_no ?? '—' }}</span>
                </td>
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
                      <span class="fw-bold text-dark">{{ $student->name }}</span>
                      <div class="small text-muted">{{ $student->gender }}</div>
                    </div>
                  </div>
                </td>
                <td>
                  @if($acad)
                    <span class="fw-semibold text-primary">{{ $acad->schoolClass->name ?? '—' }}</span>
                    <span class="text-muted"> / {{ $acad->section->name ?? '—' }}</span>
                  @else
                    <span class="text-muted small">No record</span>
                  @endif
                </td>
                <td>{{ $student->family?->father_name ?? '—' }}</td>
                <td>{{ $student->family?->father_mobile ?? '—' }}</td>
                <td>
                  @if($student->status == 'active')
                    <span class="badge bg-success">Active</span>
                  @else
                    <span class="badge bg-secondary">{{ ucfirst($student->status) }}</span>
                  @endif
                </td>
                <td>
                  <a href="{{ route('school.student.show', $student->id) }}" class="badge bg-primary">
                    <i class="bi bi-eye me-1"></i>View
                  </a>
                  <a href="{{ route('school.student.edit', $student->id) }}" class="badge bg-info">
                    <i class="bi bi-pencil me-1"></i>Edit
                  </a>
                </td>
              </tr>
              @empty
              <tr>
                <td colspan="8" class="text-center py-5 text-muted">
                  <i class="bi bi-inbox fs-2 d-block mb-2"></i>No students found.
                </td>
              </tr>
              @endforelse
            </tbody>
          </table>
        </div>

        <div class="text-muted small mt-2">
          Showing <strong>{{ $students->count() }}</strong> student(s).
        </div>

      </div>
    </div>
  </div>
</div>

@endsection
@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {
    const classSel   = document.getElementById('f_class');
    const sectionSel = document.getElementById('f_section');
    const getSectionsUrl = '{{ route("school.ajax.get_sections") }}';

    function loadSections(classId, oldSection = null) {
        sectionSel.innerHTML = '<option value="">All Sections</option>';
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

    // On page load — restore section dropdown if class was pre-selected
    const oldClassId   = '{{ $classId }}';
    const oldSectionId = '{{ $sectionId }}';
    if (oldClassId) {
        loadSections(oldClassId, oldSectionId || null);
    }
});
</script>
@endsection
