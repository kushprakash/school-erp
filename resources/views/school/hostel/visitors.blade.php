@extends('layouts.school')

@section('title', 'Hostel Visitor Register')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Visitor Entry Form -->
    <div class="col-lg-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="fw-bold text-dark mb-4"><i class="bi bi-person-badge-fill text-primary me-2"></i>New Visitor Entry</h5>
            </div>
            <form action="{{ route('school.hostel.visitors.store') }}" method="POST">
                @csrf
                
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">SELECT HOSTEL</label>
                    <select name="hostel_id" class="form-select form-control-modern" required>
                        <option value="">-- Choose Hostel --</option>
                        @foreach($hostels as $h)
                            <option value="{{ $h->id }}">{{ $h->name }} ({{ $h->type }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">VISITOR NAME</label>
                    <input type="text" name="visitor_name" class="form-control form-control-modern" placeholder="e.g. Rajesh Kumar" required>
                </div>

                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">PHONE NUMBER</label>
                    <input type="text" name="phone" class="form-control form-control-modern" placeholder="e.g. 9876543210" required>
                </div>

                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">RELATION WITH STUDENT</label>
                    <input type="text" name="relation" class="form-control form-control-modern" placeholder="e.g. Father, Mother, Brother" required>
                </div>

                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">VISITING STUDENT</label>
                    <select name="student_id" class="form-select form-control-modern" required>
                        <option value="">-- Choose Student --</option>
                        @foreach($students as $s)
                            <option value="{{ $s->id }}">{{ $s->name }} (Adm: {{ $s->admission_no }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">CHECK IN DATE & TIME</label>
                    <input type="datetime-local" name="check_in" class="form-control form-control-modern" value="{{ date('Y-m-d\TH:i') }}" required>
                </div>

                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">NOTE / PURPOSE</label>
                    <textarea name="note" class="form-control form-control-modern" rows="2" placeholder="e.g. Weekend visit / bringing home clothes"></textarea>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2.5 mt-3 shadow-sm"><i class="bi bi-box-arrow-in-right me-2"></i>Check In Visitor</button>
            </form>
        </div>
    </div>

    <!-- Visitor Register List -->
    <div class="col-lg-8">
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-journal-text text-primary me-2"></i>Visitor Logbook</h6>
                <div style="width: 250px;">
                    <input type="text" id="visitorSearchInput" class="form-control form-control-sm" placeholder="Search Visitors...">
                </div>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle" id="visitorsTable">
                    <thead>
                        <tr>
                            <th class="ps-4">Visitor Details</th>
                            <th>Hostel</th>
                            <th>Student Visiting</th>
                            <th>Check In</th>
                            <th>Check Out</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($visitors as $v)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark visitor-name-cell">{{ $v->visitor_name }}</div>
                                    <div class="small text-muted mt-0.5">Phone: {{ $v->phone }} | Relation: {{ $v->relation }}</div>
                                </td>
                                <td>{{ $v->hostel->name ?? '-' }}</td>
                                <td>
                                    <div class="fw-semibold">{{ $v->student->name ?? '-' }}</div>
                                    <div class="small text-muted">Adm No: {{ $v->student->admission_no ?? '-' }}</div>
                                </td>
                                <td class="small text-muted">{{ \Carbon\Carbon::parse($v->check_in)->format('d M, h:i A') }}</td>
                                <td class="small">
                                    @if($v->check_out)
                                        <span class="text-success fw-semibold">{{ \Carbon\Carbon::parse($v->check_out)->format('d M, h:i A') }}</span>
                                    @else
                                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 px-2.5 py-1 fw-bold">Still Inside</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    @if(!$v->check_out)
                                        <form action="{{ route('school.hostel.visitors.checkout', $v->id) }}" method="POST" class="d-inline">
                                            @csrf
                                            <button type="submit" class="btn btn-sm btn-success px-3 py-1fw-bold">
                                                <i class="bi bi-box-arrow-right"></i> Check Out
                                            </button>
                                        </form>
                                    @else
                                        <span class="text-muted small">-</span>
                                    @endif
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No visitors logged.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('visitorSearchInput').addEventListener('keyup', function() {
        var value = this.value.toLowerCase();
        var rows = document.querySelectorAll('#visitorsTable tbody tr');
        rows.forEach(function(row) {
            var cell = row.querySelector('.visitor-name-cell');
            if (cell) {
                var text = cell.textContent.toLowerCase();
                row.style.display = text.indexOf(value) > -1 ? '' : 'none';
            }
        });
    });
</script>
@endsection
