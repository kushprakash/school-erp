@extends('layouts.school')

@section('title', 'Assign Transport')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Assignment Panel -->
    <div class="col-lg-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="fw-bold text-dark mb-4"><i class="bi bi-person-check-fill text-primary me-2"></i>Assign Route to Student</h5>
            </div>
            <form action="{{ route('school.transport.assign.store') }}" method="POST">
                @csrf
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">SELECT STUDENT</label>
                    <select name="student_id" class="form-select form-control-modern" required>
                        <option value="">-- Choose Student --</option>
                        @foreach($students as $s)
                            @php
                                $academic = $s->academics->first();
                            @endphp
                            <option value="{{ $s->id }}">
                                {{ $s->name }} (Adm No: {{ $s->admission_no }}) 
                                [Class: {{ $academic->schoolClass->name ?? 'N/A' }} | Sec: {{ $academic->section->name ?? 'N/A' }} | Roll: {{ $academic->roll_no ?? '-' }}]
                            </option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">SELECT ROUTE</label>
                    <select name="route_id" id="assign_route_id" class="form-select form-control-modern" required>
                        <option value="">-- Choose Route --</option>
                        @foreach($routes as $r)
                            <option value="{{ $r->id }}">{{ $r->route_title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">SELECT STOP</label>
                    <select name="stop_id" id="assign_stop_id" class="form-select form-control-modern" required>
                        <option value="">-- Choose Stop --</option>
                        @foreach($stops as $s)
                            <option value="{{ $s->id }}">{{ $s->stop_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">ASSIGN VEHICLE (OPTIONAL)</label>
                    <select name="vehicle_id" class="form-select form-control-modern">
                        <option value="">-- Choose Vehicle --</option>
                        @foreach($vehicles as $v)
                            <option value="{{ $v->id }}">{{ $v->vehicle_no }} ({{ $v->vehicle_model ?? 'Standard' }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">START DATE</label>
                    <input type="date" name="start_date" class="form-control form-control-modern" value="{{ date('Y-m-d') }}" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2.5 mt-2 shadow-sm"><i class="bi bi-check-circle me-2"></i>Assign & Generate Fee</button>
            </form>
        </div>
    </div>

    <!-- Assignments List -->
    <div class="col-lg-8">
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-people-fill text-primary me-2"></i>Assigned Students List</h6>
                <div style="width: 250px;">
                    <input type="text" id="assignmentSearchInput" class="form-control form-control-sm" placeholder="Search Assigned Students...">
                </div>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle" id="assignmentsTable">
                    <thead>
                        <tr>
                            <th class="ps-4">Student</th>
                            <th>Class / Sec / Roll</th>
                            <th>Route & Stop Details</th>
                            <th>Vehicle</th>
                            <th>Monthly Fee</th>
                            <th>Start Date</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($assignments as $a)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark student-name-cell">{{ $a->student ? $a->student->name : '-' }}</div>
                                    <div class="small text-muted mt-0.5">Adm No: {{ $a->student ? $a->student->admission_no : '-' }}</div>
                                </td>
                                <td>
                                    @php
                                        $acad = $a->student && $a->student->academics ? $a->student->academics->first() : null;
                                    @endphp
                                    @if($acad)
                                        <div class="fw-bold text-dark">{{ $acad->schoolClass->name ?? '-' }} - {{ $acad->section->name ?? '-' }}</div>
                                        <div class="small text-muted mt-0.5">Roll No: {{ $acad->roll_no ?? '-' }}</div>
                                    @else
                                        <span class="text-muted small">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-bold"><i class="bi bi-map-fill text-muted me-1"></i>{{ $a->route ? $a->route->route_title : '-' }}</div>
                                    <div class="small text-muted"><i class="bi bi-geo-alt-fill text-muted me-1"></i>Stop: {{ $a->stop ? $a->stop->stop_name : '-' }}</div>
                                </td>
                                <td>
                                    @if($a->vehicle)
                                        <span class="badge bg-light text-dark border"><i class="bi bi-truck text-muted me-1"></i>{{ $a->vehicle->vehicle_no }}</span>
                                    @else
                                        <span class="text-muted small">Not set</span>
                                    @endif
                                </td>
                                <td class="fw-bold text-success">₹{{ number_format($a->monthly_fee, 2) }}</td>
                                <td class="small">{{ \Carbon\Carbon::parse($a->start_date)->format('d M Y') }}</td>
                                <td class="text-end pe-4">
                                    <form action="{{ route('school.transport.assign.delete', $a->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this assignment?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-1">
                                            <i class="bi bi-trash"></i> Cancel
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-4 text-muted">No students assigned to transport routes.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    document.getElementById('assignmentSearchInput').addEventListener('keyup', function() {
        var query = this.value.toLowerCase();
        var rows = document.querySelectorAll('#assignmentsTable tbody tr');
        rows.forEach(function(row) {
            var nameCell = row.querySelector('.student-name-cell');
            if (nameCell) {
                var text = nameCell.textContent.toLowerCase();
                if (text.includes(query)) {
                    row.style.display = '';
                } else {
                    row.style.display = 'none';
                }
            }
        });
    });
</script>
@endsection
