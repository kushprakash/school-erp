@extends('layouts.school')

@section('title', 'RFID Attendance Terminal')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- RFID Simulation Panel -->
    <div class="col-md-5">
        <div class="card-modern p-4">
            <h5 class="fw-bold text-dark mb-4">
                <i class="bi bi-broadcast text-primary me-2"></i>RFID Card Swipe Simulator
            </h5>

            @if(session('success'))
                <div class="alert alert-success alert-dismissible fade show mb-4">
                    <i class="bi bi-check-circle me-2"></i>{{ session('success') }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            @if($errors->any())
                <div class="alert alert-danger alert-dismissible fade show mb-4">
                    <i class="bi bi-exclamation-triangle me-2"></i>{{ $errors->first() }}
                    <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                </div>
            @endif

            <form action="{{ route('school.attendance.rfid.store') }}" method="POST" id="rfidForm">
                @csrf
                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">USER TYPE</label>
                    <select name="user_type" id="user_type" class="form-select form-control-modern" required>
                        <option value="student">Student</option>
                        <option value="teacher">Teacher</option>
                        <option value="staff">Staff (Other Staff/Admin)</option>
                    </select>
                </div>

                <!-- Student Selection -->
                <div class="mb-3 user-select-group" id="student_select_group">
                    <label class="form-label text-muted small fw-bold">SELECT STUDENT</label>
                    <select name="user_id" id="student_id_select" class="form-select form-control-modern">
                        <option value="">-- Choose Student --</option>
                        @foreach($students as $st)
                            <option value="{{ $st->id }}" data-card="RFID-STU-{{ str_pad($st->id, 4, '0', STR_PAD_LEFT) }}">{{ $st->name }} (Adm: {{ $st->admission_no }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Teacher Selection -->
                <div class="mb-3 user-select-group d-none" id="teacher_select_group">
                    <label class="form-label text-muted small fw-bold">SELECT TEACHER</label>
                    <select id="teacher_id_select" class="form-select form-control-modern">
                        <option value="">-- Choose Teacher --</option>
                        @foreach($teachers as $t)
                            <option value="{{ $t->id }}" data-card="RFID-TEA-{{ str_pad($t->id, 4, '0', STR_PAD_LEFT) }}">{{ $t->name }} (Code: {{ $t->employee_code ?? 'N/A' }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- Staff Selection -->
                <div class="mb-3 user-select-group d-none" id="staff_select_group">
                    <label class="form-label text-muted small fw-bold">SELECT STAFF</label>
                    <select id="staff_id_select" class="form-select form-control-modern">
                        <option value="">-- Choose Staff --</option>
                        @foreach($staff as $s)
                            <option value="{{ $s->id }}" data-card="RFID-STF-{{ str_pad($s->id, 4, '0', STR_PAD_LEFT) }}">{{ $s->name }} ({{ $s->role->name ?? 'Staff' }})</option>
                        @endforeach
                    </select>
                </div>

                <div class="mb-3">
                    <label class="form-label text-muted small fw-bold">RFID CARD NUMBER / TAG ID</label>
                    <div class="input-group">
                        <input type="text" name="card_no" id="card_no" class="form-control form-control-modern" placeholder="e.g. RFID-STU-0021" required>
                        <button type="button" class="btn btn-outline-secondary" id="btnGenCard"><i class="bi bi-cpu me-1"></i>Gen</button>
                    </div>
                </div>

                <div class="mb-4">
                    <label class="form-label text-muted small fw-bold">SWIPE DATE & TIME</label>
                    <input type="datetime-local" name="log_time" class="form-control form-control-modern" value="{{ date('Y-m-d\TH:i') }}" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-3 fw-bold shadow-sm"><i class="bi bi-phone-vibrate me-2"></i>Simulate Card Tap</button>
            </form>
        </div>
    </div>

    <!-- Recent Scans Terminal -->
    <div class="col-md-7">
        <div class="card-modern p-0 overflow-hidden d-flex flex-column" style="height: 100%; min-height: 480px;">
            <div class="p-3 bg-dark text-white d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold"><i class="bi bi-terminal me-2 text-success"></i>Live RFID Scan Log Terminal</h6>
                <span class="badge bg-success py-1 px-2.5 small">ONLINE</span>
            </div>
            <div class="table-responsive-modern flex-fill overflow-auto" style="max-height: 450px;">
                <table class="table table-dark table-modern align-middle mb-0" style="background-color: #1e293b; color: #f8fafc;">
                    <thead>
                        <tr style="border-bottom-color: #334155;">
                            <th class="ps-4">Log Time</th>
                            <th>User Type</th>
                            <th>Name / Details</th>
                            <th>RFID Card</th>
                            <th class="pe-4 text-end">Device</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($logs as $log)
                            <tr style="border-bottom-color: #334155;">
                                <td class="ps-4 small text-success">{{ \Carbon\Carbon::parse($log->log_time)->format('d-m-Y H:i:s') }}</td>
                                <td>
                                    @if($log->user_type === 'student')
                                        <span class="badge bg-primary">Student</span>
                                    @elseif($log->user_type === 'teacher')
                                        <span class="badge bg-warning text-dark">Teacher</span>
                                    @else
                                        <span class="badge bg-info text-dark">Staff</span>
                                    @endif
                                </td>
                                <td>
                                    @php $userObj = $log->user; @endphp
                                    <div class="fw-bold">{{ $userObj->name ?? 'Unknown User' }}</div>
                                    <div class="small text-muted" style="color: #94a3b8 !important;">ID: {{ $log->user_id }}</div>
                                </td>
                                <td><code>{{ $log->card_no }}</code></td>
                                <td class="pe-4 text-end small" style="color: #94a3b8;">{{ $log->device_id }}</td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="5" class="text-center py-5 text-muted">
                                    <i class="bi bi-rss fs-2 d-block mb-2 text-secondary"></i>No scan logs generated yet.
                                </td>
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
document.addEventListener('DOMContentLoaded', function () {
    const userTypeSelect = document.getElementById('user_type');
    const cardInput = document.getElementById('card_no');
    const genBtn = document.getElementById('btnGenCard');
    const rfidForm = document.getElementById('rfidForm');

    // Mappings
    const groups = {
        student: document.getElementById('student_select_group'),
        teacher: document.getElementById('teacher_select_group'),
        staff: document.getElementById('staff_select_group')
    };

    const selects = {
        student: document.getElementById('student_id_select'),
        teacher: document.getElementById('teacher_id_select'),
        staff: document.getElementById('staff_id_select')
    };

    userTypeSelect.addEventListener('change', function () {
        const val = this.value;
        
        // Hide all select groups and remove name attribute
        Object.keys(groups).forEach(k => {
            groups[k].classList.add('d-none');
            selects[k].removeAttribute('name');
            selects[k].removeAttribute('required');
        });

        // Show selected group and add name attribute
        groups[val].classList.remove('d-none');
        selects[val].setAttribute('name', 'user_id');
        selects[val].setAttribute('required', 'required');

        // Automatically fill RFID card if user is selected
        fillCardNo();
    });

    // Initialize name attribute for student select
    selects.student.setAttribute('name', 'user_id');
    selects.student.setAttribute('required', 'required');

    // Auto card fill handler
    function fillCardNo() {
        const val = userTypeSelect.value;
        const currentSelect = selects[val];
        const selectedOption = currentSelect.options[currentSelect.selectedIndex];
        if (selectedOption && selectedOption.value) {
            cardInput.value = selectedOption.getAttribute('data-card') || '';
        } else {
            cardInput.value = '';
        }
    }

    Object.keys(selects).forEach(k => {
        selects[k].addEventListener('change', fillCardNo);
    });

    // Generate random RFID card code
    genBtn.addEventListener('click', function () {
        const prefix = userTypeSelect.value.substring(0,3).toUpperCase();
        const randNum = Math.floor(1000 + Math.random() * 9000);
        cardInput.value = `RFID-${prefix}-${randNum}`;
    });
});
</script>
@endsection
