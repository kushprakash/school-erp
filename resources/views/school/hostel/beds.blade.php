@extends('layouts.school')

@section('title', 'Bed Master')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Bed Creation Panel -->
    <div class="col-lg-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="fw-bold text-dark mb-4"><i class="bi bi-plus-circle-fill text-primary me-2"></i>Create New Bed</h5>
            </div>
            <form action="{{ route('school.hostel.beds.store') }}" method="POST">
                @csrf
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">SELECT ROOM</label>
                    <select name="room_id" class="form-select form-control-modern" required>
                        <option value="">-- Choose Room --</option>
                        @foreach($rooms as $r)
                            <option value="{{ $r->id }}">{{ $r->room_no }} [Hostel: {{ $r->hostel->name ?? '-' }} | Block: {{ $r->block->name ?? '-' }} | Type: {{ $r->room_type }}]</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">BED NUMBER / CODE</label>
                    <input type="text" name="bed_no" class="form-control form-control-modern" placeholder="e.g. Bed-1, Bed-2" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2.5 mt-2 shadow-sm"><i class="bi bi-check-circle me-2"></i>Save Bed</button>
            </form>
        </div>
    </div>

    <!-- Active Beds List -->
    <div class="col-lg-8">
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-calendar-check text-primary me-2"></i>Bed Inventory</h6>
                <div style="width: 250px;">
                    <input type="text" id="bedSearchInput" class="form-control form-control-sm" placeholder="Search Beds...">
                </div>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle" id="bedsTable">
                    <thead>
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Bed No / Code</th>
                            <th>Room No</th>
                            <th>Hostel & Block</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($beds as $index => $b)
                            <tr>
                                <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                                <td class="fw-bold text-dark bed-no-cell">{{ $b->bed_no }}</td>
                                <td>Room {{ $b->room->room_no ?? '-' }} ({{ $b->room->room_type ?? '' }})</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $b->room->hostel->name ?? '-' }}</div>
                                    <div class="small text-muted">{{ $b->room->block->name ?? '-' }}</div>
                                </td>
                                <td>
                                    @if($b->status == 'active')
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2.5 py-1">Available</span>
                                    @elseif($b->status == 'occupied')
                                        <span class="badge bg-primary bg-opacity-10 text-primary border border-primary border-opacity-25 rounded-pill px-2.5 py-1">Occupied</span>
                                    @else
                                        <span class="badge bg-warning bg-opacity-10 text-warning border border-warning border-opacity-25 rounded-pill px-2.5 py-1">Maintenance</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-outline-primary me-1 py-1" onclick="editBed({{ json_encode($b) }})">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="{{ route('school.hostel.beds.delete', $b->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this bed?')">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-outline-danger py-1">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="6" class="text-center py-4 text-muted">No beds defined yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Edit Bed Modal -->
<div class="modal fade" id="editBedModal" tabindex="-1" aria-labelledby="editBedModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editBedModalLabel"><i class="bi bi-pencil-square me-2"></i>Edit Bed</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('school.hostel.beds.update') }}" method="POST">
                @csrf
                <input type="hidden" name="bed_id" id="edit_bed_id">
                <div class="modal-body p-4">
                    <div class="form-group-modern mb-3">
                        <label class="form-label text-muted small fw-bold">SELECT ROOM</label>
                        <select name="room_id" id="edit_room_id" class="form-select form-control-modern" required>
                            @foreach($rooms as $r)
                                <option value="{{ $r->id }}">{{ $r->room_no }} [Hostel: {{ $r->hostel->name ?? '-' }} | Block: {{ $r->block->name ?? '-' }} | Type: {{ $r->room_type }}]</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group-modern mb-3">
                        <label class="form-label text-muted small fw-bold">BED NUMBER / CODE</label>
                        <input type="text" name="bed_no" id="edit_bed_no" class="form-control form-control-modern" required>
                    </div>
                    <div class="form-group-modern mb-3">
                        <label class="form-label text-muted small fw-bold">STATUS</label>
                        <select name="status" id="edit_status" class="form-select form-control-modern" required>
                            <option value="active">Available</option>
                            <option value="occupied">Occupied</option>
                            <option value="maintenance">Maintenance</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light border-top p-3">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary px-4">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<script>
    function editBed(bed) {
        document.getElementById('edit_bed_id').value = bed.id;
        document.getElementById('edit_room_id').value = bed.room_id;
        document.getElementById('edit_bed_no').value = bed.bed_no;
        document.getElementById('edit_status').value = bed.status;
        var myModal = new bootstrap.Modal(document.getElementById('editBedModal'));
        myModal.show();
    }

    document.getElementById('bedSearchInput').addEventListener('keyup', function() {
        var value = this.value.toLowerCase();
        var rows = document.querySelectorAll('#bedsTable tbody tr');
        rows.forEach(function(row) {
            var cell = row.querySelector('.bed-no-cell');
            if (cell) {
                var text = cell.textContent.toLowerCase();
                row.style.display = text.indexOf(value) > -1 ? '' : 'none';
            }
        });
    });
</script>
@endsection
