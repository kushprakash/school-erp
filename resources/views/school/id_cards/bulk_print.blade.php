@extends('layouts.school')

@section('title', 'Bulk Print - ID Card Management')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div>
                <h5 class="fw-bold text-dark mb-1"><i class="bi bi-collection text-primary me-2"></i>Bulk Print ID Cards</h5>
                <p class="text-secondary small mb-0">Filter students by class/section or staff by department, select cards, choose a template, and print a batch grid.</p>
            </div>
        </div>
    </div>

    <!-- Filters -->
    <div class="col-12">
        <div class="card shadow-sm border-0 bg-white p-4" style="border-radius: 12px;">
            <h6 class="fw-bold text-dark mb-3"><i class="bi bi-funnel text-primary me-2"></i>Filter Records</h6>
            <form method="GET" action="{{ route('school.id_cards.bulk') }}" class="row g-3 align-items-end">
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">HOLDER TYPE</label>
                    <select name="holder_type_filter" id="holder_type_filter" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="student" {{ request('holder_type_filter', 'student') === 'student' ? 'selected' : '' }}>Students</option>
                        <option value="employee" {{ request('holder_type_filter') === 'employee' ? 'selected' : '' }}>Staff</option>
                    </select>
                </div>
                @if(request('holder_type_filter', 'student') === 'student')
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">CLASS</label>
                    <select name="class_id" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="">All Classes</option>
                        @foreach($classes as $cls)
                            <option value="{{ $cls->id }}" {{ request('class_id') == $cls->id ? 'selected' : '' }}>{{ $cls->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">SECTION</label>
                    <select name="section_id" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="">All Sections</option>
                        @foreach($sections as $sec)
                            <option value="{{ $sec->id }}" {{ request('section_id') == $sec->id ? 'selected' : '' }}>{{ $sec->name }}</option>
                        @endforeach
                    </select>
                </div>
                @else
                <div class="col-md-3">
                    <label class="form-label text-muted small fw-bold">DEPARTMENT</label>
                    <select name="department_filter" class="form-select form-control-modern" onchange="this.form.submit()">
                        <option value="">All Departments</option>
                        @foreach($departments as $dept)
                            <option value="{{ $dept->id }}" {{ request('department_filter') == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                        @endforeach
                    </select>
                </div>
                @endif
                <div class="col-md-3">
                    <button type="submit" class="btn btn-outline-secondary w-100">
                        <i class="bi bi-search me-1"></i>Filter
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Bulk Print Form -->
    @php $holderType = request('holder_type_filter', 'student'); $holders = $holderType === 'student' ? $students : $employees; @endphp
    @if($holders->isNotEmpty())
    <div class="col-12">
        <form method="POST" action="{{ route('school.id_cards.print_bulk') }}" target="_blank">
            @csrf
            <input type="hidden" name="holder_type" value="{{ $holderType }}">

            <div class="card shadow-sm border-0 bg-white" style="border-radius: 12px;">
                <div class="px-4 py-3 border-bottom d-flex justify-content-between align-items-center flex-wrap gap-2">
                    <div class="d-flex align-items-center gap-3">
                        <h6 class="fw-bold text-dark mb-0">
                            <i class="bi bi-people text-primary me-2"></i>
                            {{ $holders->count() }} {{ ucfirst($holderType) }}(s) Found
                        </h6>
                        <button type="button" class="btn btn-link btn-sm p-0 text-primary" onclick="selectAll()">Select All</button>
                        <button type="button" class="btn btn-link btn-sm p-0 text-secondary" onclick="clearAll()">Clear</button>
                    </div>
                    <div class="d-flex gap-2 align-items-center">
                        <select name="template_id" class="form-select form-control-modern" style="width: 250px;" required>
                            <option value="">-- Choose Template --</option>
                            @foreach($templates as $tpl)
                                @if($tpl->holder_type === $holderType || $tpl->holder_type === 'staff' && $holderType === 'employee')
                                    <option value="{{ $tpl->id }}">{{ $tpl->name }}</option>
                                @endif
                            @endforeach
                        </select>
                        <button type="submit" class="btn btn-primary fw-bold px-4" onclick="return validateBulkForm()">
                            <i class="bi bi-printer-fill me-1"></i>Print Selected
                        </button>
                    </div>
                </div>

                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th class="ps-4" style="width:40px;"><input type="checkbox" id="selectAllCheck" onchange="toggleAll(this)"></th>
                                <th>Name</th>
                                @if($holderType === 'student')
                                    <th>Class - Section</th>
                                    <th>Roll No</th>
                                    <th>Admission No</th>
                                @else
                                    <th>Department</th>
                                    <th>Designation</th>
                                    <th>Employee Code</th>
                                @endif
                            </tr>
                        </thead>
                        <tbody>
                            @foreach($holders as $holder)
                            @php
                                $academic = null;
                                if ($holderType === 'student') {
                                    $academic = $holder->currentAcademic ?? $holder->academics->sortByDesc('id')->first();
                                }
                            @endphp
                            <tr>
                                <td class="ps-4">
                                    <input type="checkbox" name="holder_ids[]" value="{{ $holder->id }}" class="holder-checkbox">
                                </td>
                                <td class="fw-semibold text-dark">{{ $holder->name }}</td>
                                @if($holderType === 'student')
                                    <td>{{ $academic?->schoolClass?->name ?? 'N/A' }} - {{ $academic?->section?->name ?? 'N/A' }}</td>
                                    <td>{{ $academic?->roll_no ?? 'N/A' }}</td>
                                    <td><code>{{ $holder->admission_no }}</code></td>
                                @else
                                    <td>{{ $holder->department?->name ?? 'N/A' }}</td>
                                    <td>{{ $holder->designation?->name ?? 'N/A' }}</td>
                                    <td><code>{{ $holder->employee_code }}</code></td>
                                @endif
                            </tr>
                            @endforeach
                        </tbody>
                    </table>
                </div>
            </div>
        </form>
    </div>
    @else
    <div class="col-12">
        <div class="card shadow-sm border-0 p-5 text-center text-muted bg-white" style="border-radius: 12px;">
            <i class="bi bi-people display-3 opacity-25 mb-3 d-block"></i>
            <h5>No records found for the current filter.</h5>
            <p class="small">Apply a class/section filter above to list students, or a department filter for staff.</p>
        </div>
    </div>
    @endif
</div>
@endsection

@section('scripts')
<script>
    function selectAll() {
        document.querySelectorAll('.holder-checkbox').forEach(cb => cb.checked = true);
        const all = document.getElementById('selectAllCheck');
        if (all) all.checked = true;
    }
    function clearAll() {
        document.querySelectorAll('.holder-checkbox').forEach(cb => cb.checked = false);
        const all = document.getElementById('selectAllCheck');
        if (all) all.checked = false;
    }
    function toggleAll(master) {
        document.querySelectorAll('.holder-checkbox').forEach(cb => cb.checked = master.checked);
    }
    function validateBulkForm() {
        const checked = document.querySelectorAll('.holder-checkbox:checked');
        if (checked.length === 0) {
            alert('Please select at least one person to print.');
            return false;
        }
        const tpl = document.querySelector('select[name="template_id"]');
        if (!tpl || !tpl.value) {
            alert('Please select a template.');
            return false;
        }
        return true;
    }
</script>
@endsection
