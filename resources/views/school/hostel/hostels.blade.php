@extends('layouts.school')

@section('title', 'Hostel Master')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Hostel Creation Panel -->
    <div class="col-lg-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="fw-bold text-dark mb-4"><i class="bi bi-plus-circle-fill text-primary me-2"></i>Create New Hostel</h5>
            </div>
            <form action="{{ route('school.hostel.hostels.store') }}" method="POST">
                @csrf
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">HOSTEL NAME</label>
                    <input type="text" name="name" class="form-control form-control-modern" placeholder="e.g. Tagore Boys Hostel" required>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">HOSTEL TYPE</label>
                    <select name="type" class="form-select form-control-modern" required>
                        <option value="Boys">Boys</option>
                        <option value="Girls">Girls</option>
                        <option value="Co-ed">Co-ed</option>
                    </select>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">ADDRESS</label>
                    <textarea name="address" class="form-control form-control-modern" rows="2" placeholder="e.g. School Campus, Sector 4"></textarea>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">TOTAL INTAKE CAPACITY (BEDS)</label>
                    <input type="number" name="intake" class="form-control form-control-modern" min="1" placeholder="e.g. 100">
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2.5 mt-2 shadow-sm"><i class="bi bi-check-circle me-2"></i>Save Hostel</button>
            </form>
        </div>
    </div>

    <!-- Active Hostels List -->
    <div class="col-lg-8">
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-building text-primary me-2"></i>Hostel Inventory</h6>
                <div style="width: 250px;">
                    <input type="text" id="hostelSearchInput" class="form-control form-control-sm" placeholder="Search Hostels...">
                </div>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle" id="hostelsTable">
                    <thead>
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Hostel Name</th>
                            <th>Type</th>
                            <th>Intake</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($hostels as $index => $h)
                            <tr>
                                <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                                <td class="fw-bold text-dark hostel-name-cell">{{ $h->name }}</td>
                                <td>
                                    <span class="badge bg-secondary bg-opacity-10 text-secondary border px-2.5 py-1">{{ $h->type }}</span>
                                </td>
                                <td>{{ $h->intake ?? '-' }} Beds</td>
                                <td>
                                    @if($h->status == 'active')
                                        <span class="badge bg-success bg-opacity-10 text-success border border-success border-opacity-25 rounded-pill px-2.5 py-1">Active</span>
                                    @else
                                        <span class="badge bg-danger bg-opacity-10 text-danger border border-danger border-opacity-25 rounded-pill px-2.5 py-1">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-outline-primary me-1 py-1" onclick="editHostel({{ json_encode($h) }})">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="{{ route('school.hostel.hostels.delete', $h->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this hostel? This will delete all mapped rooms/beds!')">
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
                                <td colspan="6" class="text-center py-4 text-muted">No hostels defined yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Edit Hostel Modal -->
<div class="modal fade" id="editHostelModal" tabindex="-1" aria-labelledby="editHostelModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editHostelModalLabel"><i class="bi bi-pencil-square me-2"></i>Edit Hostel</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('school.hostel.hostels.update') }}" method="POST">
                @csrf
                <input type="hidden" name="hostel_id" id="edit_hostel_id">
                <div class="modal-body p-4">
                    <div class="form-group-modern mb-3">
                        <label class="form-label text-muted small fw-bold">HOSTEL NAME</label>
                        <input type="text" name="name" id="edit_name" class="form-control form-control-modern" required>
                    </div>
                    <div class="form-group-modern mb-3">
                        <label class="form-label text-muted small fw-bold">HOSTEL TYPE</label>
                        <select name="type" id="edit_type" class="form-select form-control-modern" required>
                            <option value="Boys">Boys</option>
                            <option value="Girls">Girls</option>
                            <option value="Co-ed">Co-ed</option>
                        </select>
                    </div>
                    <div class="form-group-modern mb-3">
                        <label class="form-label text-muted small fw-bold">ADDRESS</label>
                        <textarea name="address" id="edit_address" class="form-control form-control-modern" rows="2"></textarea>
                    </div>
                    <div class="form-group-modern mb-3">
                        <label class="form-label text-muted small fw-bold">INTAKE CAPACITY</label>
                        <input type="number" name="intake" id="edit_intake" class="form-control form-control-modern" min="1">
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
    function editHostel(hostel) {
        document.getElementById('edit_hostel_id').value = hostel.id;
        document.getElementById('edit_name').value = hostel.name;
        document.getElementById('edit_type').value = hostel.type;
        document.getElementById('edit_address').value = hostel.address || '';
        document.getElementById('edit_intake').value = hostel.intake || '';
        document.getElementById('edit_status').value = hostel.status;
        var myModal = new bootstrap.Modal(document.getElementById('editHostelModal'));
        myModal.show();
    }

    document.getElementById('hostelSearchInput').addEventListener('keyup', function() {
        var value = this.value.toLowerCase();
        var rows = document.querySelectorAll('#hostelsTable tbody tr');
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
