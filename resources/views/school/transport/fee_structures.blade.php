@extends('layouts.school')

@section('title', 'Route Fee Structure')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Structure Creation Panel -->
    <div class="col-lg-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="fw-bold text-dark mb-4"><i class="bi bi-wallet2 text-primary me-2"></i>Define Route Fee</h5>
            </div>
            <form action="{{ route('school.transport.fee_structures.store') }}" method="POST">
                @csrf
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">SELECT ROUTE</label>
                    <select name="route_id" class="form-select form-control-modern" required>
                        <option value="">-- Choose Route --</option>
                        @foreach($routes as $r)
                            <option value="{{ $r->id }}">{{ $r->route_title }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">SELECT STOP</label>
                    <select name="stop_id" class="form-select form-control-modern" required>
                        <option value="">-- Choose Stop --</option>
                        @foreach($stops as $s)
                            <option value="{{ $s->id }}">{{ $s->stop_name }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">MONTHLY FEE (INR)</label>
                    <div class="input-group">
                        <span class="input-group-text bg-white border-end-0 text-muted">₹</span>
                        <input type="number" step="0.01" name="monthly_fee" class="form-control form-control-modern border-start-0" placeholder="e.g. 1500.00" required>
                    </div>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2.5 mt-2 shadow-sm"><i class="bi bi-check-circle me-2"></i>Save Structure</button>
            </form>
        </div>
    </div>

    <!-- Active Structures List -->
    <div class="col-lg-8">
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-list-columns text-primary me-2"></i>Defined Pricing Matrix</h6>
                <div style="width: 250px;">
                    <input type="text" id="structureSearchInput" class="form-control form-control-sm" placeholder="Search Pricing...">
                </div>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle" id="structuresTable">
                    <thead>
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Route</th>
                            <th>Stop</th>
                            <th>Monthly Fee</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($feeStructures as $index => $fs)
                            <tr>
                                <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                                <td class="fw-bold text-dark route-cell">{{ $fs->route ? $fs->route->route_title : '-' }}</td>
                                <td class="stop-cell">{{ $fs->stop ? $fs->stop->stop_name : '-' }}</td>
                                <td class="fw-bold text-success">₹{{ number_format($fs->monthly_fee, 2) }}</td>
                                <td>
                                    @if($fs->status == 'active')
                                        <span class="badge bg-success-subtle text-success border border-success rounded-pill px-2.5 py-1">Active</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger rounded-pill px-2.5 py-1">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-outline-primary me-1 py-1" onclick="editStructure({{ json_encode($fs) }})">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="{{ route('school.transport.fee_structures.delete', $fs->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this fee structure?')">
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
                                <td colspan="6" class="text-center py-4 text-muted">No fee structures defined.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Edit Structure Modal -->
<div class="modal fade" id="editStructureModal" tabindex="-1" aria-labelledby="editStructureModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editStructureModalLabel"><i class="bi bi-pencil-square me-2"></i>Edit Pricing</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('school.transport.fee_structures.update') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="structure_id" id="edit_structure_id">
                    
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">SELECT ROUTE</label>
                        <select name="route_id" id="edit_route_id" class="form-select form-control-modern" required>
                            @foreach($routes as $r)
                                <option value="{{ $r->id }}">{{ $r->route_title }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">SELECT STOP</label>
                        <select name="stop_id" id="edit_stop_id" class="form-select form-control-modern" required>
                            @foreach($stops as $s)
                                <option value="{{ $s->id }}">{{ $s->stop_name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">MONTHLY FEE (INR)</label>
                        <div class="input-group">
                            <span class="input-group-text bg-white border-end-0 text-muted">₹</span>
                            <input type="number" step="0.01" name="monthly_fee" id="edit_monthly_fee" class="form-control form-control-modern border-start-0" required>
                        </div>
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
    function editStructure(fs) {
        document.getElementById('edit_structure_id').value = fs.id;
        document.getElementById('edit_route_id').value = fs.route_id;
        document.getElementById('edit_stop_id').value = fs.stop_id;
        document.getElementById('edit_monthly_fee').value = fs.monthly_fee;
        document.getElementById('edit_status').value = fs.status;

        var modalEl = document.getElementById('editStructureModal');
        document.body.appendChild(modalEl);
        var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
    }

    document.getElementById('structureSearchInput').addEventListener('keyup', function() {
        var query = this.value.toLowerCase();
        var rows = document.querySelectorAll('#structuresTable tbody tr');
        rows.forEach(function(row) {
            var routeCell = row.querySelector('.route-cell');
            var stopCell = row.querySelector('.stop-cell');
            if (routeCell && stopCell) {
                var text = (routeCell.textContent + ' ' + stopCell.textContent).toLowerCase();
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
