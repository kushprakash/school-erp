@extends('layouts.school')

@section('title', 'Stop Master')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Stop Creation Panel -->
    <div class="col-lg-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="fw-bold text-dark mb-4"><i class="bi bi-plus-circle-fill text-primary me-2"></i>Create New Stop</h5>
            </div>
            <form action="{{ route('school.transport.stops.store') }}" method="POST">
                @csrf
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">STOP NAME</label>
                    <input type="text" name="stop_name" class="form-control form-control-modern" placeholder="e.g. Dwarka Mor Crossroad" required>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2.5 mt-2 shadow-sm"><i class="bi bi-check-circle me-2"></i>Save Stop</button>
            </form>
        </div>
    </div>

    <!-- Active Stops List -->
    <div class="col-lg-8">
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-geo-alt text-primary me-2"></i>Stop Inventory</h6>
                <div style="width: 250px;">
                    <input type="text" id="stopSearchInput" class="form-control form-control-sm" placeholder="Search Stops...">
                </div>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle" id="stopsTable">
                    <thead>
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Stop Name</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($stops as $index => $s)
                            <tr>
                                <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                                <td class="fw-bold text-dark stop-name-cell">{{ $s->stop_name }}</td>
                                <td>
                                    @if($s->status == 'active')
                                        <span class="badge bg-success-subtle text-success border border-success rounded-pill px-2.5 py-1">Active</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger rounded-pill px-2.5 py-1">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-outline-primary me-1 py-1" onclick="editStop({{ json_encode($s) }})">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="{{ route('school.transport.stops.delete', $s->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this stop? This will affect mapped fee structures!')">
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
                                <td colspan="4" class="text-center py-4 text-muted">No transport stops defined.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Edit Stop Modal -->
<div class="modal fade" id="editStopModal" tabindex="-1" aria-labelledby="editStopModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editStopModalLabel"><i class="bi bi-pencil-square me-2"></i>Edit Stop</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('school.transport.stops.update') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="stop_id" id="edit_stop_id">
                    
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">STOP NAME</label>
                        <input type="text" name="stop_name" id="edit_stop_name" class="form-control form-control-modern" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">STATUS</label>
                        <select name="status" id="edit_status" class="form-select form-control-modern" required>
                            <option value="active">Active</option>
                            <option value="inactive">Inactive</option>
                        </select>
                    </div>
                </div>
                <div class="modal-footer bg-light">
                    <button type="button" class="btn btn-secondary px-4 py-2" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary px-4 py-2">Save Changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function editStop(stop) {
        document.getElementById('edit_stop_id').value = stop.id;
        document.getElementById('edit_stop_name').value = stop.stop_name;
        document.getElementById('edit_status').value = stop.status;

        var modalEl = document.getElementById('editStopModal');
        document.body.appendChild(modalEl);
        var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
    }

    document.getElementById('stopSearchInput').addEventListener('keyup', function() {
        var query = this.value.toLowerCase();
        var rows = document.querySelectorAll('#stopsTable tbody tr');
        rows.forEach(function(row) {
            var nameCell = row.querySelector('.stop-name-cell');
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
