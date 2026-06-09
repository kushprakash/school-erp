@extends('layouts.school')

@section('title', 'Student Hostel Allocation')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Allocation Form Panel -->
    <div class="col-lg-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="fw-bold text-dark mb-4"><i class="bi bi-person-plus-fill text-primary me-2"></i>Allocate Hostel</h5>
            </div>
            <form action="{{ route('school.hostel.allocations.store') }}" method="POST">
                @csrf
                
                <!-- SELECT STUDENT -->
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

                <!-- SELECT HOSTEL -->
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">SELECT HOSTEL</label>
                    <select name="hostel_id" id="alloc_hostel" class="form-select form-control-modern" onchange="onHostelChange()" required>
                        <option value="">-- Choose Hostel --</option>
                        @foreach($hostels as $h)
                            <option value="{{ $h->id }}">{{ $h->name }} ({{ $h->type }})</option>
                        @endforeach
                    </select>
                </div>

                <!-- SELECT BLOCK -->
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">SELECT BLOCK</label>
                    <select name="block_id" id="alloc_block" class="form-select form-control-modern" onchange="onBlockChange()" required>
                        <option value="">-- Choose Block --</option>
                    </select>
                </div>

                <!-- SELECT ROOM -->
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">SELECT ROOM</label>
                    <select name="room_id" id="alloc_room" class="form-select form-control-modern" onchange="onRoomChange()" required>
                        <option value="">-- Choose Room --</option>
                    </select>
                </div>

                <!-- SELECT BED -->
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">SELECT BED (OPTIONAL)</label>
                    <select name="bed_id" id="alloc_bed" class="form-select form-control-modern">
                        <option value="">-- Choose Bed --</option>
                    </select>
                </div>

                <!-- ALLOTMENT DATE -->
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">ALLOTMENT DATE</label>
                    <input type="date" name="allotment_date" class="form-control form-control-modern" value="{{ date('Y-m-d') }}" required>
                </div>

                <button type="submit" class="btn btn-primary w-100 py-2.5 mt-3 shadow-sm"><i class="bi bi-check-circle-fill me-2"></i>Allocate & Generate Fee</button>
            </form>
        </div>
    </div>

    <!-- Active Allocations List -->
    <div class="col-lg-8">
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-people-fill text-primary me-2"></i>Hostel Allocation Register</h6>
                <div style="width: 250px;">
                    <input type="text" id="allocSearchInput" class="form-control form-control-sm" placeholder="Search Registrations...">
                </div>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle" id="allocationsTable">
                    <thead>
                        <tr>
                            <th class="ps-4">Student</th>
                            <th>Class / Section</th>
                            <th>Hostel, Block & Room</th>
                            <th>Monthly Fee</th>
                            <th>Allotment Date</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($allocations as $a)
                            <tr>
                                <td class="ps-4">
                                    <div class="fw-bold text-dark student-name-cell">{{ $a->student->name ?? '-' }}</div>
                                    <div class="small text-muted mt-0.5">Adm No: {{ $a->student->admission_no ?? '-' }}</div>
                                </td>
                                <td>
                                    @php
                                        $acad = $a->student && $a->student->academics ? $a->student->academics->first() : null;
                                    @endphp
                                    @if($acad)
                                        <div class="fw-semibold text-dark">{{ $acad->schoolClass->name ?? '-' }} - {{ $acad->section->name ?? '-' }}</div>
                                        <div class="small text-muted mt-0.5">Roll No: {{ $acad->roll_no ?? '-' }}</div>
                                    @else
                                        <span class="text-muted small">N/A</span>
                                    @endif
                                </td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $a->hostel->name ?? '-' }}</div>
                                    <div class="small text-muted">Block: {{ $a->block->name ?? '-' }} | Room: {{ $a->room->room_no ?? '-' }} {{ $a->bed ? '| Bed: '.$a->bed->bed_no : '' }}</div>
                                </td>
                                <td class="fw-bold text-success">₹{{ number_format($a->monthly_fee, 2) }}</td>
                                <td>{{ \Carbon\Carbon::parse($a->allotment_date)->format('d M Y') }}</td>
                                <td class="text-end pe-4">
                                    <form action="{{ route('school.hostel.allocations.delete', $a->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to remove this hostel allocation? The bed will be freed.')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-1">
                                            <i class="bi bi-person-x"></i> Deallocate
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No students currently allocated to hostel.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<script>
    const allBlocks = @json($blocks);
    const allRooms = @json($rooms);
    const allBeds = @json($beds);

    function onHostelChange() {
        const hostelId = document.getElementById('alloc_hostel').value;
        const blockSelect = document.getElementById('alloc_block');
        blockSelect.innerHTML = '<option value="">-- Choose Block --</option>';
        
        allBlocks.filter(b => b.hostel_id == hostelId).forEach(b => {
            const opt = document.createElement('option');
            opt.value = b.id;
            opt.textContent = b.name;
            blockSelect.appendChild(opt);
        });

        document.getElementById('alloc_room').innerHTML = '<option value="">-- Choose Room --</option>';
        document.getElementById('alloc_bed').innerHTML = '<option value="">-- Choose Bed --</option>';
    }

    function onBlockChange() {
        const blockId = document.getElementById('alloc_block').value;
        const roomSelect = document.getElementById('alloc_room');
        roomSelect.innerHTML = '<option value="">-- Choose Room --</option>';
        
        allRooms.filter(r => r.block_id == blockId).forEach(r => {
            const opt = document.createElement('option');
            opt.value = r.id;
            opt.textContent = `${r.room_no} (${r.room_type}) [Cap: ${r.capacity}]`;
            roomSelect.appendChild(opt);
        });

        document.getElementById('alloc_bed').innerHTML = '<option value="">-- Choose Bed --</option>';
    }

    function onRoomChange() {
        const roomId = document.getElementById('alloc_room').value;
        const bedSelect = document.getElementById('alloc_bed');
        bedSelect.innerHTML = '<option value="">-- Choose Bed --</option>';
        
        allBeds.filter(b => b.room_id == roomId && b.status == 'active').forEach(b => {
            const opt = document.createElement('option');
            opt.value = b.id;
            opt.textContent = b.bed_no;
            bedSelect.appendChild(opt);
        });
    }

    document.getElementById('allocSearchInput').addEventListener('keyup', function() {
        var value = this.value.toLowerCase();
        var rows = document.querySelectorAll('#allocationsTable tbody tr');
        rows.forEach(function(row) {
            var cell = row.querySelector('.student-name-cell');
            if (cell) {
                var text = cell.textContent.toLowerCase();
                row.style.display = text.indexOf(value) > -1 ? '' : 'none';
            }
        });
    });
</script>
@endsection
