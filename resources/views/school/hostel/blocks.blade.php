@extends('layouts.school')

@section('title', 'Block Master')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Block Creation Panel -->
    <div class="col-lg-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="fw-bold text-dark mb-4"><i class="bi bi-plus-circle-fill text-primary me-2"></i>Create New Block</h5>
            </div>
            <form action="{{ route('school.hostel.blocks.store') }}" method="POST">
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
                    <label class="form-label text-muted small fw-bold">BLOCK / WING NAME</label>
                    <input type="text" name="name" class="form-control form-control-modern" placeholder="e.g. Block A, Wing B" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2.5 mt-2 shadow-sm"><i class="bi bi-check-circle me-2"></i>Save Block</button>
            </form>
        </div>
    </div>

    <!-- Active Blocks List -->
    <div class="col-lg-8">
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-tag text-primary me-2"></i>Block Inventory</h6>
                <div style="width: 250px;">
                    <input type="text" id="blockSearchInput" class="form-control form-control-sm" placeholder="Search Blocks...">
                </div>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle" id="blocksTable">
                    <thead>
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Block Name</th>
                            <th>Hostel</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($blocks as $index => $b)
                            <tr>
                                <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                                <td class="fw-bold text-dark block-name-cell">{{ $b->name }}</td>
                                <td>{{ $b->hostel->name ?? '-' }} ({{ $b->hostel->type ?? '' }})</td>
                                <td>
                                    @if($b->status == 'active')
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2.5 py-1">Active</span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-2.5 py-1">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-outline-primary me-1 py-1" onclick="editBlock({{ json_encode($b) }})">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="{{ route('school.hostel.blocks.delete', $b->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this block? This will delete all rooms inside!')">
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
                                <td colspan="5" class="text-center py-4 text-muted">No blocks defined yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Edit Block Modal -->
<div class="modal fade" id="editBlockModal" tabindex="-1" aria-labelledby="editBlockModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editBlockModalLabel"><i class="bi bi-pencil-square me-2"></i>Edit Block</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('school.hostel.blocks.update') }}" method="POST">
                @csrf
                <input type="hidden" name="block_id" id="edit_block_id">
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
                        <label class="form-label text-muted small fw-bold">BLOCK NAME</label>
                        <input type="text" name="name" id="edit_name" class="form-control form-control-modern" required>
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
    function editBlock(block) {
        document.getElementById('edit_block_id').value = block.id;
        document.getElementById('edit_hostel_id').value = block.hostel_id;
        document.getElementById('edit_name').value = block.name;
        document.getElementById('edit_status').value = block.status;
        var myModal = new bootstrap.Modal(document.getElementById('editBlockModal'));
        myModal.show();
    }

    document.getElementById('blockSearchInput').addEventListener('keyup', function() {
        var value = this.value.toLowerCase();
        var rows = document.querySelectorAll('#blocksTable tbody tr');
        rows.forEach(function(row) {
            var cell = row.querySelector('.block-name-cell');
            if (cell) {
                var text = cell.textContent.toLowerCase();
                row.style.display = text.indexOf(value) > -1 ? '' : 'none';
            }
        });
    });
</script>
@endsection
