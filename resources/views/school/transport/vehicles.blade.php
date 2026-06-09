@extends('layouts.school')

@section('title', 'Vehicle Master')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Vehicle Creation Panel -->
    <div class="col-lg-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="fw-bold text-dark mb-4"><i class="bi bi-truck-flatbed text-primary me-2"></i>Add Vehicle</h5>
            </div>
            <form action="{{ route('school.transport.vehicles.store') }}" method="POST">
                @csrf
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">VEHICLE NUMBER</label>
                    <input type="text" name="vehicle_no" class="form-control form-control-modern" placeholder="e.g. DL-3CA-1234" required>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">VEHICLE MODEL / TYPE</label>
                    <input type="text" name="vehicle_model" class="form-control form-control-modern" placeholder="e.g. Tata Winger (52-seater)">
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">ASSIGN DRIVER</label>
                    <select name="driver_id" class="form-select form-control-modern">
                        <option value="">-- No Driver Assigned --</option>
                        @foreach($drivers as $d)
                            <option value="{{ $d->id }}">{{ $d->name }} ({{ $d->phone ?? 'No Phone' }})</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">REGISTRATION NUMBER</label>
                    <input type="text" name="registration_no" class="form-control form-control-modern" placeholder="e.g. REG-42023000">
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">CHASSIS NUMBER</label>
                    <input type="text" name="chassis_no" class="form-control form-control-modern" placeholder="e.g. CHAS-99234832">
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">INSURANCE EXPIRY DATE</label>
                    <input type="date" name="insurance_expiry_date" class="form-control form-control-modern">
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2.5 mt-2 shadow-sm"><i class="bi bi-check-circle me-2"></i>Save Vehicle</button>
            </form>
        </div>
    </div>

    <!-- Active Vehicles List -->
    <div class="col-lg-8">
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-bus-front-fill text-primary me-2"></i>Vehicle Inventory</h6>
                <div style="width: 250px;">
                    <input type="text" id="vehicleSearchInput" class="form-control form-control-sm" placeholder="Search Vehicles...">
                </div>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle" id="vehiclesTable">
                    <thead>
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Vehicle No</th>
                            <th>Model / Type</th>
                            <th>Driver</th>
                            <th>Insurance Expiry</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($vehicles as $index => $v)
                            <tr>
                                <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                                <td class="fw-bold text-dark vehicle-no-cell">{{ $v->vehicle_no }}</td>
                                <td>{{ $v->vehicle_model ?? '-' }}</td>
                                <td class="fw-bold text-primary">
                                    {{ $v->driver ? $v->driver->name : 'Unassigned' }}
                                </td>
                                <td>
                                    @if($v->insurance_expiry_date)
                                        @php
                                            $expiry = \Carbon\Carbon::parse($v->insurance_expiry_date);
                                            $isExpired = $expiry->isPast();
                                        @endphp
                                        <span class="text-{{ $isExpired ? 'danger fw-bold' : 'muted' }}">
                                            {{ $expiry->format('d M Y') }}
                                        </span>
                                    @else
                                        -
                                    @endif
                                </td>
                                <td>
                                    @if($v->status == 'active')
                                        <span class="badge bg-success-subtle text-success border border-success rounded-pill px-2.5 py-1">Active</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger rounded-pill px-2.5 py-1">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-outline-primary me-1 py-1" onclick="editVehicle({{ json_encode($v) }})">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="{{ route('school.transport.vehicles.delete', $v->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this vehicle?')">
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
                                <td colspan="7" class="text-center py-4 text-muted">No vehicles added.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Edit Vehicle Modal -->
<div class="modal fade" id="editVehicleModal" tabindex="-1" aria-labelledby="editVehicleModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editVehicleModalLabel"><i class="bi bi-pencil-square me-2"></i>Edit Vehicle</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('school.transport.vehicles.update') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="vehicle_id" id="edit_vehicle_id">
                    
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">VEHICLE NUMBER</label>
                        <input type="text" name="vehicle_no" id="edit_vehicle_no" class="form-control form-control-modern" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">VEHICLE MODEL / TYPE</label>
                        <input type="text" name="vehicle_model" id="edit_vehicle_model" class="form-control form-control-modern">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">ASSIGN DRIVER</label>
                        <select name="driver_id" id="edit_driver_id" class="form-select form-control-modern">
                            <option value="">-- No Driver Assigned --</option>
                            @foreach($drivers as $d)
                                <option value="{{ $d->id }}">{{ $d->name }}</option>
                            @endforeach
                        </select>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">REGISTRATION NUMBER</label>
                        <input type="text" name="registration_no" id="edit_registration_no" class="form-control form-control-modern">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">CHASSIS NUMBER</label>
                        <input type="text" name="chassis_no" id="edit_chassis_no" class="form-control form-control-modern">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">INSURANCE EXPIRY DATE</label>
                        <input type="date" name="insurance_expiry_date" id="edit_insurance_expiry" class="form-control form-control-modern">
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
    function editVehicle(vehicle) {
        document.getElementById('edit_vehicle_id').value = vehicle.id;
        document.getElementById('edit_vehicle_no').value = vehicle.vehicle_no;
        document.getElementById('edit_vehicle_model').value = vehicle.vehicle_model || '';
        document.getElementById('edit_driver_id').value = vehicle.driver_id || '';
        document.getElementById('edit_registration_no').value = vehicle.registration_no || '';
        document.getElementById('edit_chassis_no').value = vehicle.chassis_no || '';
        document.getElementById('edit_insurance_expiry').value = vehicle.insurance_expiry_date || '';
        document.getElementById('edit_status').value = vehicle.status;

        var modalEl = document.getElementById('editVehicleModal');
        document.body.appendChild(modalEl);
        var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
    }

    document.getElementById('vehicleSearchInput').addEventListener('keyup', function() {
        var query = this.value.toLowerCase();
        var rows = document.querySelectorAll('#vehiclesTable tbody tr');
        rows.forEach(function(row) {
            var noCell = row.querySelector('.vehicle-no-cell');
            if (noCell) {
                var text = noCell.textContent.toLowerCase();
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
