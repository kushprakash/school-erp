@extends('layouts.school')

@section('title', 'Route Master')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Route Creation Panel -->
    <div class="col-lg-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="fw-bold text-dark mb-4"><i class="bi bi-plus-circle-fill text-primary me-2"></i>Create New Route</h5>
            </div>
            <form action="{{ route('school.transport.routes.store') }}" method="POST">
                @csrf
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">ROUTE TITLE</label>
                    <input type="text" name="route_title" class="form-control form-control-modern" placeholder="e.g. Route A - Dwarka Route" required>
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">START PLACE</label>
                    <input type="text" name="start_place" class="form-control form-control-modern" placeholder="e.g. Sector-10 Dwarka Metro">
                </div>
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">END PLACE</label>
                    <input type="text" name="end_place" class="form-control form-control-modern" placeholder="e.g. Gurukul School campus">
                </div>
                <button type="submit" class="btn btn-primary w-100 py-2.5 mt-2 shadow-sm"><i class="bi bi-check-circle me-2"></i>Save Route</button>
            </form>
        </div>
    </div>

    <!-- Active Routes List -->
    <div class="col-lg-8">
        <div class="card-modern p-0 overflow-hidden">
            <div class="p-3 bg-light border-bottom d-flex justify-content-between align-items-center">
                <h6 class="mb-0 fw-bold text-dark"><i class="bi bi-map text-primary me-2"></i>Route Inventory</h6>
                <div style="width: 250px;">
                    <input type="text" id="routeSearchInput" class="form-control form-control-sm" placeholder="Search Routes...">
                </div>
            </div>
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle" id="routesTable">
                    <thead>
                        <tr>
                            <th class="ps-4">#</th>
                            <th>Route Title</th>
                            <th>Start Place</th>
                            <th>End Place</th>
                            <th>Status</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($routes as $index => $r)
                            <tr>
                                <td class="ps-4 text-muted">{{ $index + 1 }}</td>
                                <td class="fw-bold text-dark route-title-cell">{{ $r->route_title }}</td>
                                <td>{{ $r->start_place ?? '-' }}</td>
                                <td>{{ $r->end_place ?? '-' }}</td>
                                <td>
                                    @if($r->status == 'active')
                                        <span class="badge bg-success-subtle text-success border border-success rounded-pill px-2.5 py-1">Active</span>
                                    @else
                                        <span class="badge bg-danger-subtle text-danger border border-danger rounded-pill px-2.5 py-1">Inactive</span>
                                    @endif
                                </td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-sm btn-outline-primary me-1 py-1" onclick="editRoute({{ json_encode($r) }})">
                                        <i class="bi bi-pencil-square"></i>
                                    </button>
                                    <form action="{{ route('school.transport.routes.delete', $r->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this route? This will affect mapped fee structures!')">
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
                                <td colspan="6" class="text-center py-4 text-muted">No transport routes defined.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>

<!-- Edit Route Modal -->
<div class="modal fade" id="editRouteModal" tabindex="-1" aria-labelledby="editRouteModalLabel" aria-hidden="true">
    <div class="modal-dialog">
        <div class="modal-content border-0 shadow-lg rounded-3">
            <div class="modal-header bg-primary text-white">
                <h5 class="modal-title" id="editRouteModalLabel"><i class="bi bi-pencil-square me-2"></i>Edit Route</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('school.transport.routes.update') }}" method="POST">
                @csrf
                <div class="modal-body">
                    <input type="hidden" name="route_id" id="edit_route_id">
                    
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">ROUTE TITLE</label>
                        <input type="text" name="route_title" id="edit_route_title" class="form-control form-control-modern" required>
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">START PLACE</label>
                        <input type="text" name="start_place" id="edit_start_place" class="form-control form-control-modern">
                    </div>

                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">END PLACE</label>
                        <input type="text" name="end_place" id="edit_end_place" class="form-control form-control-modern">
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
    function editRoute(route) {
        document.getElementById('edit_route_id').value = route.id;
        document.getElementById('edit_route_title').value = route.route_title;
        document.getElementById('edit_start_place').value = route.start_place || '';
        document.getElementById('edit_end_place').value = route.end_place || '';
        document.getElementById('edit_status').value = route.status;

        var modalEl = document.getElementById('editRouteModal');
        document.body.appendChild(modalEl);
        var modal = bootstrap.Modal.getOrCreateInstance(modalEl);
        modal.show();
    }

    document.getElementById('routeSearchInput').addEventListener('keyup', function() {
        var query = this.value.toLowerCase();
        var rows = document.querySelectorAll('#routesTable tbody tr');
        rows.forEach(function(row) {
            var titleCell = row.querySelector('.route-title-cell');
            if (titleCell) {
                var text = titleCell.textContent.toLowerCase();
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
