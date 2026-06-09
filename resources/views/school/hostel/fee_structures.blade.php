@extends('layouts.school')

@section('title', 'Hostel Fee Structure')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Fee Structure Creation Panel -->
    <div class="col-lg-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="fw-bold text-dark mb-4"><i class="bi bi-plus-circle-fill text-primary me-2"></i>Create Fee Structure</h5>
            </div>
            <form action="{{ route('school.hostel.fee_structures.store') }}" method="POST">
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
                    <label class="form-label text-muted small fw-bold">MONTHLY FEE AMOUNT (₹)</label>
                    <input type="number" step="0.01" min="0" name="monthly_fee" class="form-control form-control-modern" placeholder="e.g. 5000.00" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2.5 mt-2 shadow-sm"><i class="bi bi-check-circle me-2"></i>Save Fee Structure</button>
            </form>
        </div>
    </div>

    <!-- Active Fee Structures List -->
    <div class="col-lg-8">
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-wallet2 text-primary me-2"></i>Hostel Fee Catalogue</h6>
                <div style="width: 250px;">
                    <input type="text" id="structureSearchInput" class="form-control form-control-sm" placeholder="Search Fee Structures...">
                </div>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle" id="structuresTable">
                    <thead>
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Hostel Name</th>
                            <th>Room Type</th>
                            <th>Monthly Fee</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($feeStructures as $index => $fs)
                            <tr>
                                <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                                <td class="fw-bold text-dark hostel-name-cell">{{ $fs->hostel->name ?? '-' }}</td>
                                <td><span class="badge bg-secondary bg-opacity-10 text-secondary border px-2.5 py-1">{{ $fs->room_type }}</span></td>
                                <td class="fw-bold text-success">₹{{ number_format($fs->monthly_fee, 2) }}</td>
                                <td>
                                    @if($fs->status == 'active')
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2.5 py-1">Active</span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-2.5 py-1">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-outline-primary me-1 py-1" onclick="editStructure({{ json_encode($fs) }})">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="{{ route('school.hostel.fee_structures.delete', $fs->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this fee structure?')">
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
                                <td colspan="6" class="text-center py-4 text-muted">No hostel fee structures defined yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Edit Fee Structure Modal -->
<div class="modal fade" id="editStructureModal" tabindex="-1" aria-labelledby="editStructureModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editStructureModalLabel"><i class="bi bi-pencil-square me-2"></i>Edit Fee Structure</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('school.hostel.fee_structures.update') }}" method="POST">
                @csrf
                <input type="hidden" name="structure_id" id="edit_structure_id">
                <div class="modal-body p-4">
                    <div class="form-group-modern mb-3">
                        <label class="form-label text-muted small fw-bold">SELECT HOSTEL</label>
                        <select name="hostel_id" id="edit_hostel_id" class="form-select form-control-modern" required>
                            @foreach($hostels as $h)
                                <option value="{{ $h->id }}">{{ $h->name }} ({{ $h->type }})</option>
                            @endforeach
                        </select>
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
                        <label class="form-label text-muted small fw-bold">MONTHLY FEE AMOUNT (₹)</label>
                        <input type="number" step="0.01" min="0" name="monthly_fee" id="edit_monthly_fee" class="form-control form-control-modern" required>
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
    function editStructure(fs) {
        document.getElementById('edit_structure_id').value = fs.id;
        document.getElementById('edit_hostel_id').value = fs.hostel_id;
        document.getElementById('edit_room_type').value = fs.room_type;
        document.getElementById('edit_monthly_fee').value = fs.monthly_fee;
        document.getElementById('edit_status').value = fs.status;
        var myModal = new bootstrap.Modal(document.getElementById('editStructureModal'));
        myModal.show();
    }

    document.getElementById('structureSearchInput').addEventListener('keyup', function() {
        var value = this.value.toLowerCase();
        var rows = document.querySelectorAll('#structuresTable tbody tr');
        rows.forEach(function(row) {
            var cell = row.querySelector('.hostel-name-cell');
            if (cell) {
                var text = cell.textContent.toLowerCase();
                row.style.display = text.indexOf(value) > -1 ? '' : 'none';
            }
        });
    });
</script>
@endsection
