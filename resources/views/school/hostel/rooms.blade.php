@extends('layouts.school')

@section('title', 'Room Master')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Room Creation Panel -->
    <div class="col-lg-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="fw-bold text-dark mb-4"><i class="bi bi-plus-circle-fill text-primary me-2"></i>Create New Room</h5>
            </div>
            <form action="{{ route('school.hostel.rooms.store') }}" method="POST">
                @csrf
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">SELECT HOSTEL</label>
                    <select name="hostel_id" id="create_hostel_select" class="form-select form-control-modern" onchange="filterBlocks('create_hostel_select', 'create_block_select')" required>
                        <option value="">-- Choose Hostel --</option>
                        @foreach($hostels as $h)
                            <option value="{{ $h->id }}">{{ $h->name }} ({{ $h->type }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">SELECT BLOCK</label>
                    <select name="block_id" id="create_block_select" class="form-select form-control-modern" required>
                        <option value="">-- Choose Block --</option>
                    </select>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">ROOM NUMBER / NAME</label>
                    <input type="text" name="room_no" class="form-control form-control-modern" placeholder="e.g. Room 101, Room 102" required>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">ROOM TYPE</label>
                    <select name="room_type" class="form-select form-control-modern" required>
                        <option value="AC">AC</option>
                        <option value="Non-AC">Non-AC</option>
                        <option value="Deluxe">Deluxe</option>
                        <option value="Single Room">Single Room</option>
                        <option value="Double Room">Double Room</option>
                        <option value="Triple Room">Triple Room</option>
                    </select>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">CAPACITY (NUMBER OF BEDS)</label>
                    <input type="number" name="capacity" class="form-control form-control-modern" min="1" placeholder="e.g. 4" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2.5 mt-2 shadow-sm"><i class="bi bi-check-circle me-2"></i>Save Room</button>
            </form>
        </div>
    </div>

    <!-- Active Rooms List -->
    <div class="col-lg-8">
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-grid-3x3-gap text-primary me-2"></i>Room Inventory</h6>
                <div style="width: 250px;">
                    <input type="text" id="roomSearchInput" class="form-control form-control-sm" placeholder="Search Rooms...">
                </div>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle" id="roomsTable">
                    <thead>
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Room No</th>
                            <th>Hostel / Block</th>
                            <th>Type</th>
                            <th>Capacity</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($rooms as $index => $r)
                            <tr>
                                <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                                <td class="fw-bold text-dark room-no-cell">{{ $r->room_no }}</td>
                                <td>
                                    <div class="fw-semibold text-dark">{{ $r->hostel->name ?? '-' }}</div>
                                    <div class="small text-muted">{{ $r->block->name ?? '-' }}</div>
                                </td>
                                <td><span class="badge bg-secondary bg-opacity-10 text-secondary border px-2.5 py-1">{{ $r->room_type }}</span></td>
                                <td>{{ $r->capacity }} Beds</td>
                                <td>
                                    @if($r->status == 'active')
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2.5 py-1">Active</span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-2.5 py-1">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-outline-primary me-1 py-1" onclick="editRoom({{ json_encode($r) }})">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="{{ route('school.hostel.rooms.delete', $r->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this room? This will delete all beds inside!')">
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
                                <td colspan="7" class="text-center py-4 text-muted">No rooms defined yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Edit Room Modal -->
<div class="modal fade" id="editRoomModal" tabindex="-1" aria-labelledby="editRoomModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editRoomModalLabel"><i class="bi bi-pencil-square me-2"></i>Edit Room</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('school.hostel.rooms.update') }}" method="POST">
                @csrf
                <input type="hidden" name="room_id" id="edit_room_id">
                <div class="modal-body p-4">
                    <div class="form-group-modern mb-3">
                        <label class="form-label text-muted small fw-bold">SELECT HOSTEL</label>
                        <select name="hostel_id" id="edit_hostel_id" class="form-select form-control-modern" onchange="filterBlocks('edit_hostel_id', 'edit_block_id')" required>
                            @foreach($hostels as $h)
                                <option value="{{ $h->id }}">{{ $h->name }} ({{ $h->type }})</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group-modern mb-3">
                        <label class="form-label text-muted small fw-bold">SELECT BLOCK</label>
                        <select name="block_id" id="edit_block_id" class="form-select form-control-modern" required>
                            @foreach($blocks as $b)
                                <option value="{{ $b->id }}">{{ $b->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="form-group-modern mb-3">
                        <label class="form-label text-muted small fw-bold">ROOM NUMBER / NAME</label>
                        <input type="text" name="room_no" id="edit_room_no" class="form-control form-control-modern" required>
                    </div>
                    <div class="form-group-modern mb-3">
                        <label class="form-label text-muted small fw-bold">ROOM TYPE</label>
                        <select name="room_type" id="edit_room_type" class="form-select form-control-modern" required>
                            <option value="AC">AC</option>
                            <option value="Non-AC">Non-AC</option>
                            <option value="Deluxe">Deluxe</option>
                            <option value="Single Room">Single Room</option>
                            <option value="Double Room">Double Room</option>
                            <option value="Triple Room">Triple Room</option>
                        </select>
                    </div>
                    <div class="form-group-modern mb-3">
                        <label class="form-label text-muted small fw-bold">CAPACITY (NUMBER OF BEDS)</label>
                        <input type="number" name="capacity" id="edit_capacity" class="form-control form-control-modern" min="1" required>
                    </div>
                    <div class="form-group-modern mb-3">
                        <label class="form-label text-muted small fw-bold">STATUS</label>
                        <select name="status" id="edit_status" class="form-select form-control-modern" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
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
    const allBlocks = @json($blocks);

    function filterBlocks(hostelSelectId, blockSelectId, selectedBlockId = null) {
        const hostelId = document.getElementById(hostelSelectId).value;
        const blockSelect = document.getElementById(blockSelectId);
        blockSelect.innerHTML = '<option value="">-- Choose Block --</option>';
        
        const filtered = allBlocks.filter(b => b.hostel_id == hostelId);
        filtered.forEach(b => {
            const opt = document.createElement('option');
            opt.value = b.id;
            opt.textContent = b.name;
            if (selectedBlockId && b.id == selectedBlockId) {
                opt.selected = true;
            }
            blockSelect.appendChild(opt);
        });
    }

    function editRoom(room) {
        document.getElementById('edit_room_id').value = room.id;
        document.getElementById('edit_hostel_id').value = room.hostel_id;
        
        // Dynamically load blocks for this hostel and preselect the room's block
        filterBlocks('edit_hostel_id', 'edit_block_id', room.block_id);
        
        document.getElementById('edit_room_no').value = room.room_no;
        document.getElementById('edit_room_type').value = room.room_type;
        document.getElementById('edit_capacity').value = room.capacity;
        document.getElementById('edit_status').value = room.status;
        var myModal = new bootstrap.Modal(document.getElementById('editRoomModal'));
        myModal.show();
    }

    document.getElementById('roomSearchInput').addEventListener('keyup', function() {
        var value = this.value.toLowerCase();
        var rows = document.querySelectorAll('#roomsTable tbody tr');
        rows.forEach(function(row) {
            var cell = row.querySelector('.room-no-cell');
            if (cell) {
                var text = cell.textContent.toLowerCase();
                row.style.display = text.indexOf(value) > -1 ? '' : 'none';
            }
        });
    });
</script>
@endsection
