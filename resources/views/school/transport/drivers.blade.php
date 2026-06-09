@extends('layouts.school')

@section('title', 'Driver Master')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Driver Creation Panel -->
    <div class="col-lg-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="fw-bold text-dark mb-4"><i class="bi bi-person-plus-fill text-primary me-2"></i>Register Driver</h5>
            </div>
            <form action="{{ route('school.transport.drivers.store') }}" method="POST">
                @csrf
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">DRIVER NAME</label>
                    <input type="text" name="name" class="form-control form-control-modern" placeholder="e.g. Ramesh Kumar" required>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">LICENSE NUMBER</label>
                    <input type="text" name="license_no" class="form-control form-control-modern" placeholder="e.g. DL-1420200003423">
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">PHONE NUMBER</label>
                    <input type="text" name="phone" class="form-control form-control-modern" placeholder="e.g. 9876543210">
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">ADDRESS</label>
                    <textarea name="address" class="form-control form-control-modern" rows="2" placeholder="e.g. Sector 12 Dwarka, New Delhi"></textarea>
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2.5 mt-2 shadow-sm"><i class="bi bi-check-circle me-2"></i>Save Driver</button>
            </form>
        </div>
    </div>

    <!-- Active Drivers List -->
    <div class="col-lg-8">
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-person-badge text-primary me-2"></i>Driver Directory</h6>
                <div style="width: 250px;">
                    <input type="text" id="driverSearchInput" class="form-control form-control-sm" placeholder="Search Drivers...">
                </div>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle" id="driversTable">
                    <thead>
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Name</th>
                            <th>Contact details</th>
                            <th>License No</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($drivers as $index => $d)
                            <tr>
                                <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                                <td class="fw-bold text-dark driver-name-cell">{{ $d->name }}</td>
                                <td>
                                    <div><i class="bi bi-telephone text-muted me-2"></i>{{ $d->phone ?? '-' }}</div>
                                    <div class="small text-muted mt-1"><i class="bi bi-geo-alt text-muted me-2"></i>{{ $d->address ?? '-' }}</div>
                                </td>
                                <td><span class="badge bg-light text-secondary border rounded px-2 py-1">{{ $d->license_no ?? '-' }}</span></td>
                                <td>
                                    @if($d->status == 'active')
                                        <span class="badge bg-success-subtle text-success border border-success rounded-pill px-2.5 py-1">Active</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger rounded-pill px-2.5 py-1">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-outline-primary me-1 py-1" onclick="editDriver({{ json_encode($d) }})">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="{{ route('school.transport.drivers.delete', $d->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this driver? This will affect vehicle mapping!')">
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
                                <td colspan="6" class="text-center py-4 text-muted">No drivers registered.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Edit Driver Modal -->
<div class="modal fade" id="editDriverModal" tabindex="-1" aria-labelledby="editDriverModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editDriverModalLabel"><i class="bi bi-pencil-square me-2"></i>Edit Driver Details</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('school.transport.drivers.update') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="driver_id" id="edit_driver_id">
                    
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">DRIVER NAME</label>
                        <input type="text" name="name" id="edit_driver_name" class="form-control form-control-modern" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">LICENSE NUMBER</label>
                        <input type="text" name="license_no" id="edit_driver_license" class="form-control form-control-modern">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">PHONE NUMBER</label>
                        <input type="text" name="phone" id="edit_driver_phone" class="form-control form-control-modern">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">ADDRESS</label>
                        <textarea name="address" id="edit_driver_address" class="form-control form-control-modern" rows="2"></textarea>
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
    function editDriver(driver) {
        document.getElementById('edit_driver_id').value = driver.id;
        document.getElementById('edit_driver_name').value = driver.name;
        document.getElementById('edit_driver_license').value = driver.license_no || '';
        document.getElementById('edit_driver_phone').value = driver.phone || '';
        document.getElementById('edit_driver_address').value = driver.address || '';
        document.getElementById('edit_status').value = driver.status;

        var modalEl = document.getElementById('editDriverModal');
        document.body.appendChild(modalEl);
        var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
    }

    document.getElementById('driverSearchInput').addEventListener('keyup', function() {
        var query = this.value.toLowerCase();
        var rows = document.querySelectorAll('#driversTable tbody tr');
        rows.forEach(function(row) {
            var nameCell = row.querySelector('.driver-name-cell');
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
