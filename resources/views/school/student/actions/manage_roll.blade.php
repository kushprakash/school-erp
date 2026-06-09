@extends('layouts.school')
@section('title', 'Manage Roll Numbers')
@section('content')

<div class="row g-4">
    <div class="col-12">
        <div class="card-modern">
            <div class="card-header-modern d-flex align-items-center justify-content-between">
                <h5 class="mb-0"><i class="bi bi-list-ol me-2 text-primary"></i>Manage Roll Numbers</h5>
                <span class="badge bg-secondary rounded-pill fs-6">
                    <i class="bi bi-arrows-move me-1"></i> Drag to Reorder
                </span>
            </div>
            <div class="card-body">
                {{-- Filter Form --}}
                <div class="p-3 bg-light rounded-3 border mb-4">
                    <form action="{{ route('school.student.manage_roll') }}" method="POST" class="row g-3">
                        @csrf
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Class <span class="text-danger">*</span></label>
                            <select name="class_id" id="class_id" class="form-select" required>
                                <option value="">Select Class</option>
                                @foreach($classes as $c)
                                    <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-5">
                            <label class="form-label fw-semibold">Section <span class="text-danger">*</span></label>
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
                    <div id="saveStatus" class="alert alert-info d-none py-2 mb-3">
                        <i class="bi bi-hourglass-split me-2"></i> Saving roll numbers…
                    </div>
                    <div id="saveSuccess" class="alert alert-success d-none py-2 mb-3">
                        <i class="bi bi-check-circle me-2"></i> Roll numbers saved successfully!
                    </div>

                    <div class="d-flex justify-content-between align-items-center mb-2">
                        <h6 class="fw-bold text-muted mb-0">
                            <i class="bi bi-grip-vertical me-1"></i>
                            Drag students to reorder — roll numbers auto-update on drop
                        </h6>
                        <button type="button" class="btn btn-success btn-sm px-4" id="saveRollBtn">
                            <i class="bi bi-save me-1"></i> Save Order
                        </button>
                    </div>

                    <div class="table-responsive">
                        <table class="table table-hover align-middle border" id="rollTable">
                            <thead style="background:var(--primary);color:#fff;">
                                <tr>
                                    <th style="width:40px;"></th>
                                    <th style="width:80px;">#Roll</th>
                                    <th>Adm. No</th>
                                    <th>Student Name</th>
                                    <th>Gender</th>
                                </tr>
                            </thead>
                            <tbody id="sortableBody">
                                @forelse($students as $i => $student)
                                @php $acad = $student->academics->first(); @endphp
                                <tr class="sortable-row" data-id="{{ $student->id }}" style="cursor:grab;">
                                    <td class="text-muted drag-handle" style="cursor:grab;">
                                        <i class="bi bi-grip-vertical fs-5"></i>
                                    </td>
                                    <td>
                                        <span class="roll-badge badge bg-primary">{{ $acad?->roll_no ?? ($i+1) }}</span>
                                    </td>
                                    <td class="text-muted small">{{ $student->admission_no }}</td>
                                    <td class="fw-bold">{{ $student->name }}</td>
                                    <td>{{ ucfirst($student->gender) }}</td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="5" class="text-center py-5 text-muted">
                                        <i class="bi bi-inbox fs-2 d-block mb-2"></i>
                                        No students found in this class/section for the current session.
                                    </td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                @endif
            </div>
        </div>
    </div>
</div>

@endsection
@section('scripts')
{{-- SortableJS CDN --}}
<script src="https://cdn.jsdelivr.net/npm/sortablejs@1.15.2/Sortable.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function () {
    // Cascading section dropdown
    const classSelect   = document.getElementById('class_id');
    const sectionSelect = document.getElementById('section_id');

    function fetchSections(classId, oldSection = null) {
        sectionSelect.innerHTML = '<option value="">Select Section</option>';
        if (!classId) return;
        fetch(`{{ route('school.ajax.get_sections') }}?class_id=${classId}`)
            .then(r => r.json())
            .then(data => {
                data.forEach(sec => {
                    const sel = oldSection && oldSection == sec.id ? 'selected' : '';
                    sectionSelect.innerHTML += `<option value="${sec.id}" ${sel}>${sec.name}</option>`;
                });
            });
    }

    if (classSelect) {
        classSelect.addEventListener('change', () => fetchSections(classSelect.value));
        if (classSelect.value) fetchSections(classSelect.value, sectionSelect.getAttribute('data-old'));
    }

    // Drag & Drop with SortableJS
    const sortableBody = document.getElementById('sortableBody');
    const saveBtn      = document.getElementById('saveRollBtn');
    const saveStatus   = document.getElementById('saveStatus');
    const saveSuccess  = document.getElementById('saveSuccess');

    if (!sortableBody) return;

    let orderChanged = false;

    const sortable = Sortable.create(sortableBody, {
        handle: '.drag-handle',
        animation: 150,
        ghostClass: 'bg-warning',
        onEnd: function () {
            updateRollBadges();
            orderChanged = true;
        }
    });

    function updateRollBadges() {
        const rows = sortableBody.querySelectorAll('.sortable-row');
        rows.forEach((row, i) => {
            const badge = row.querySelector('.roll-badge');
            if (badge) badge.textContent = i + 1;
        });
    }

    if (saveBtn) {
        saveBtn.addEventListener('click', function () {
            const rows  = sortableBody.querySelectorAll('.sortable-row');
            const order = [];
            rows.forEach((row, i) => {
                order.push({ student_id: parseInt(row.getAttribute('data-id')), roll_no: i + 1 });
            });

            saveStatus?.classList.remove('d-none');
            saveSuccess?.classList.add('d-none');
            saveBtn.disabled = true;

            fetch('{{ route('school.student.manage_roll.order') }}', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json',
                    'X-CSRF-TOKEN': '{{ csrf_token() }}'
                },
                body: JSON.stringify({
                    order,
                    class_id:   {{ request('class_id', 0) }},
                    section_id: {{ request('section_id', 0) }}
                })
            })
            .then(r => r.json())
            .then(data => {
                saveStatus?.classList.add('d-none');
                if (data.success) {
                    saveSuccess?.classList.remove('d-none');
                    orderChanged = false;
                } else {
                    alert('Error: ' + (data.error || 'Unknown error'));
                }
            })
            .catch(err => {
                saveStatus?.classList.add('d-none');
                alert('Network error. Please try again.');
            })
            .finally(() => { saveBtn.disabled = false; });
        });
    }

    // Warn on page leave if unsaved
    window.addEventListener('beforeunload', function (e) {
        if (orderChanged) {
            e.preventDefault();
            e.returnValue = '';
        }
    });
});
</script>
@endsection
