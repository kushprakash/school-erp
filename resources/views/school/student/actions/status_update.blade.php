@extends('layouts.school')
@section('title', $title)
@section('content')

<style>
.tab-btn {
    font-weight: 600;
    font-size: 0.88rem;
    padding: 0.5rem 1.2rem;
    border-radius: 8px;
}
.tab-btn.active {
    background-color: var(--primary) !important;
    color: white !important;
}
.status-card {
    border-radius: 12px;
    box-shadow: 0 4px 6px -1px rgba(0,0,0,0.05);
}
</style>

<div class="row">
    <div class="col-12">
        <div class="card-modern status-card">
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <h5 class="mb-0"><i class="bi bi-person-gear me-2"></i>{{ $title }} Management</h5>
                <span class="badge bg-secondary">Session: {{ session('school_academic_session_name') }}</span>
            </div>
            <div class="card-body">

                {{-- Class / Section Selector --}}
                <form action="{{ route('school.student.status_update', $status) }}" method="GET" class="row g-3 mb-4 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Class</label>
                        <select name="class_id" id="class_id" class="form-select form-select-sm" required>
                            <option value="">Select Class</option>
                            @foreach($classes as $c)
                                <option value="{{ $c->id }}" {{ request('class_id') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold small">Section</label>
                        <select name="section_id" id="section_id" class="form-select form-select-sm" data-old="{{ request('section_id') }}" required>
                            <option value="">Select Section</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <button type="submit" class="btn btn-primary btn-sm w-100"><i class="bi bi-funnel me-2"></i>Load Students</button>
                    </div>
                </form>

                @if(request()->has('class_id') && request()->has('section_id'))
                    @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show">
                      <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                      <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                    @endif

                    {{-- Navigation Tabs --}}
                    <ul class="nav nav-pills gap-2 mb-4 border-bottom pb-3" id="statusTabs" role="tablist">
                        <li class="nav-item" role="presentation">
                            <button class="nav-link tab-btn active" id="active-tab" data-bs-toggle="tab" data-bs-target="#active-pane" type="button" role="tab">
                                <i class="bi bi-people me-1"></i>Active Students ({{ count($students) }})
                            </button>
                        </li>
                        <li class="nav-item" role="presentation">
                            <button class="nav-link tab-btn" id="inactive-tab" data-bs-toggle="tab" data-bs-target="#inactive-pane" type="button" role="tab">
                                <i class="bi bi-person-x me-1"></i>{{ $status == 'dropout' ? 'Dropout' : 'Alumni' }} Students ({{ count($inactiveStudents) }})
                            </button>
                        </li>
                    </ul>

                    {{-- Tab Panes --}}
                    <div class="tab-content" id="statusTabsContent">
                        
                        {{-- ── TAB 1: MARK AS DROPOUT / ALUMNI ──────────────────────── --}}
                        <div class="tab-pane fade show active" id="active-pane" role="tabpanel">
                            
                            {{-- Table Instant Filter --}}
                            <div class="mb-3">
                                <input type="text" id="activeSearch" class="form-control form-control-sm" placeholder="Search active students by name or admission number...">
                            </div>

                            <form action="{{ route('school.student.status_update.process', $status) }}" method="POST" id="activeForm">
                                @csrf
                                <input type="hidden" name="class_id" value="{{ request('class_id') }}">
                                <input type="hidden" name="section_id" value="{{ request('section_id') }}">

                                <div class="table-responsive">
                                    <table class="table table-hover align-middle border" id="activeTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 40px;">
                                                    <input class="form-check-input" type="checkbox" id="selectAllActive">
                                                </th>
                                                <th>Adm. No</th>
                                                <th>Student Name</th>
                                                <th>Gender</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($students as $student)
                                            <tr data-search="{{ strtolower($student->name . ' ' . $student->admission_no) }}">
                                                <td>
                                                    <input class="form-check-input student-cb active-cb" type="checkbox" name="student_ids[]" value="{{ $student->id }}">
                                                </td>
                                                <td><span class="badge bg-secondary">{{ $student->admission_no }}</span></td>
                                                <td class="fw-bold">{{ $student->name }}</td>
                                                <td>{{ ucfirst($student->gender) }}</td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="4" class="text-center py-4 text-muted">
                                                    <i class="bi bi-inbox fs-3 d-block mb-1"></i>No active students in this class/section.
                                                </td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                @if(count($students) > 0)
                                <div class="text-end mt-3">
                                    <button type="submit" class="btn btn-danger" onclick="return confirm('Are you sure you want to mark selected students as {{ ucfirst($status) }}?');">
                                        <i class="bi bi-exclamation-triangle me-2"></i>Mark as {{ ucfirst($status) }}
                                    </button>
                                </div>
                                @endif
                            </form>
                        </div>

                        {{-- ── TAB 2: DROPPED / ALUMNI LIST & REVERT TO ACTIVE ──────── --}}
                        <div class="tab-pane fade" id="inactive-pane" role="tabpanel">

                            {{-- Table Instant Filter --}}
                            <div class="mb-3">
                                <input type="text" id="inactiveSearch" class="form-control form-control-sm" placeholder="Search {{ $status }} students by name or admission number...">
                            </div>

                            <form action="{{ route('school.student.status_update.revert', $status) }}" method="POST" id="revertForm">
                                @csrf
                                <input type="hidden" name="class_id" value="{{ request('class_id') }}">
                                <input type="hidden" name="section_id" value="{{ request('section_id') }}">

                                <div class="table-responsive">
                                    <table class="table table-hover align-middle border" id="inactiveTable">
                                        <thead class="table-light">
                                            <tr>
                                                <th style="width: 40px;">
                                                    <input class="form-check-input" type="checkbox" id="selectAllInactive">
                                                </th>
                                                <th>Adm. No</th>
                                                <th>Student Name</th>
                                                <th>Gender</th>
                                                <th>Current Status</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @forelse($inactiveStudents as $student)
                                            <tr data-search="{{ strtolower($student->name . ' ' . $student->admission_no) }}">
                                                <td>
                                                    <input class="form-check-input student-cb inactive-cb" type="checkbox" name="student_ids[]" value="{{ $student->id }}">
                                                </td>
                                                <td><span class="badge bg-secondary">{{ $student->admission_no }}</span></td>
                                                <td class="fw-bold">{{ $student->name }}</td>
                                                <td>{{ ucfirst($student->gender) }}</td>
                                                <td>
                                                    <span class="badge bg-warning text-dark"><i class="bi bi-exclamation-circle me-1"></i>{{ ucfirst($student->status) }}</span>
                                                </td>
                                            </tr>
                                            @empty
                                            <tr>
                                                <td colspan="5" class="text-center py-4 text-muted">
                                                    <i class="bi bi-inbox fs-3 d-block mb-1"></i>No {{ $status }} students in this class/section.
                                                </td>
                                            </tr>
                                            @endforelse
                                        </tbody>
                                    </table>
                                </div>
                                @if(count($inactiveStudents) > 0)
                                <div class="text-end mt-3">
                                    <button type="submit" class="btn btn-success" onclick="return confirm('Revert selected {{ $status }} students back to Active?');">
                                        <i class="bi bi-arrow-counterclockwise me-2"></i>Revert to Active
                                    </button>
                                </div>
                                @endif
                            </form>
                        </div>

                    </div>
                @endif

            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
document.addEventListener('DOMContentLoaded', function() {
    // ── Class / Section Dropdown Cascading ────────────────────────
    const classSelect = document.getElementById('class_id');
    const sectionSelect = document.getElementById('section_id');

    function fetchSections(classId, oldSection = null) {
        sectionSelect.innerHTML = '<option value="">Select Section</option>';
        if (classId) {
            fetch(`{{ route('school.ajax.get_sections') }}?class_id=${classId}`)
                .then(res => res.json())
                .then(data => {
                    data.forEach(sec => {
                        const isSelected = oldSection && oldSection == sec.id ? 'selected' : '';
                        sectionSelect.innerHTML += `<option value="${sec.id}" ${isSelected}>${sec.name}</option>`;
                    });
                });
        }
    }

    if (classSelect) {
        classSelect.addEventListener('change', function() {
            fetchSections(this.value);
        });

        if (classSelect.value) {
            fetchSections(classSelect.value, sectionSelect.getAttribute('data-old'));
        }
    }

    // ── Active Students Select All ────────────────────────────────
    const selectAllActive = document.getElementById('selectAllActive');
    if (selectAllActive) {
        selectAllActive.addEventListener('change', function() {
            document.querySelectorAll('#activeTable tbody tr').forEach(row => {
                if (row.style.display !== 'none') {
                    const cb = row.querySelector('.active-cb');
                    if (cb) cb.checked = this.checked;
                }
            });
        });
    }

    // ── Inactive Students Select All ──────────────────────────────
    const selectAllInactive = document.getElementById('selectAllInactive');
    if (selectAllInactive) {
        selectAllInactive.addEventListener('change', function() {
            document.querySelectorAll('#inactiveTable tbody tr').forEach(row => {
                if (row.style.display !== 'none') {
                    const cb = row.querySelector('.inactive-cb');
                    if (cb) cb.checked = this.checked;
                }
            });
        });
    }

    // ── Active List Instant Filter ────────────────────────────────
    const activeSearch = document.getElementById('activeSearch');
    if (activeSearch) {
        activeSearch.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            document.querySelectorAll('#activeTable tbody tr').forEach(row => {
                const searchVal = row.getAttribute('data-search') || '';
                if (!query || searchVal.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                    const cb = row.querySelector('.active-cb');
                    if (cb) cb.checked = false; // uncheck if hidden
                }
            });
        });
    }

    // ── Inactive List Instant Filter ──────────────────────────────
    const inactiveSearch = document.getElementById('inactiveSearch');
    if (inactiveSearch) {
        inactiveSearch.addEventListener('input', function() {
            const query = this.value.toLowerCase().trim();
            document.querySelectorAll('#inactiveTable tbody tr').forEach(row => {
                const searchVal = row.getAttribute('data-search') || '';
                if (!query || searchVal.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                    const cb = row.querySelector('.inactive-cb');
                    if (cb) cb.checked = false; // uncheck if hidden
                }
            });
        });
    }
});
</script>
@endsection
