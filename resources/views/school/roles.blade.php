@extends('layouts.school')

@section('title', 'Role Management')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Role Creation Panel -->
    <div class="col-lg-4">
        <div class="card-modern">
            <div class="card-header-modern">
                <h5 class="fw-bold mb-0 text-dark" id="formTitle"><i class="fa-solid fa-shield-plus text-primary me-2"></i>Create New Role</h5>
            </div>
            <form action="{{ route('school.roles.store') }}" method="POST" id="roleForm">
                @csrf
                <input type="hidden" name="role_id" id="role_id" value="">
                
                <div class="form-group-modern">
                    <label class="form-label text-muted small fw-bold">ROLE NAME</label>
                    <input type="text" name="name" id="role_name" class="form-control form-control-modern" placeholder="e.g. Accountant, Librarian" required>
                </div>
                
                <div class="mt-4">
                    <button type="submit" class="btn btn-primary w-100 fw-bold" id="submitBtn">
                        <i class="fa-solid fa-plus me-2"></i>Create Role
                    </button>
                    <button type="button" class="btn btn-light border w-100 fw-bold mt-2 d-none" id="cancelBtn" onclick="resetForm()">
                        Cancel
                    </button>
                </div>
            </form>
        </div>
    </div>

    <!-- Active Roles List -->
    <div class="col-lg-8">
        <div class="card-modern p-0 overflow-hidden">
            <div class="table-responsive-modern">
                <table class="table table-modern align-middle mb-0" id="rolesTable">
                    <thead>
                        <tr>
                            <th class="ps-4">Role Name</th>
                            <th>Total Permissions</th>
                            <th>Status</th>
                            <th class="pe-4 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($roles as $role)
                        <tr>
                            <td class="ps-4 py-3 fw-medium text-dark">
                                <i class="bi bi-shield-lock text-primary me-2"></i> {{ $role->name }}
                            </td>
                            <td class="py-3">
                                <span class="badge badge-modern bg-light text-dark border">{{ $role->permissions->count() }} permissions</span>
                            </td>
                            <td class="py-3">
                                <span class="badge badge-modern bg-light text-success border">Active</span>
                            </td>
                            <td class="pe-4 py-3 text-end">
                                <div class="btn-group">
                                    <button class="btn btn-sm btn-light border text-primary rounded-start" onclick="editRole({{ $role->id }}, '{{ $role->name }}')" title="Edit Role">
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    @if(strtolower($role->name) !== 'admin' && strtolower($role->name) !== 'super admin')
                                    <form action="{{ route('school.roles.delete', $role->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this role?');">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-sm btn-light border-top border-bottom border-end text-danger rounded-end" title="Delete Role">
                                            <i class="bi bi-trash"></i>
                                        </button>
                                    </form>
                                    @else
                                    <button type="button" class="btn btn-sm btn-light border-top border-bottom border-end text-muted rounded-end" title="System Role (Cannot Delete)" disabled>
                                        <i class="bi bi-lock-fill"></i>
                                    </button>
                                    @endif
                                </div>
                            </td>
                        </tr>
                        @empty
                        <tr>
                            <td colspan="3" class="text-center py-5 text-muted">
                                <div class="mb-3"><i class="bi bi-shield-x fs-1 text-light"></i></div>
                                <h6 class="fw-bold text-dark">No Roles Found</h6>
                                <p class="small mb-0">Create your first role using the form on the left.</p>
                            </td>
                        </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<link rel="stylesheet" href="https://cdn.datatables.net/1.13.6/css/dataTables.bootstrap5.min.css">
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/jquery.dataTables.min.js"></script>
<script src="https://cdn.datatables.net/1.13.6/js/dataTables.bootstrap5.min.js"></script>
<script>
    $(document).ready(function() {
        $('#rolesTable').DataTable({
            "pageLength": 10,
            "ordering": false,
            "language": {
                "search": "",
                "searchPlaceholder": "Search roles..."
            },
            "dom": "<'row mb-3 px-3 pt-3'<'col-sm-12 col-md-6'l><'col-sm-12 col-md-6'f>>" +
                   "<'row'<'col-sm-12'tr>>" +
                   "<'row p-3'<'col-sm-12 col-md-5'i><'col-sm-12 col-md-7'p>>",
        });
    });

    function editRole(id, name) {
        document.getElementById('role_id').value = id;
        document.getElementById('role_name').value = name;
        
        let form = document.getElementById('roleForm');
        form.action = "{{ route('school.roles.update') }}";
        
        document.getElementById('formTitle').innerHTML = '<i class="fa-solid fa-pen-to-square text-primary me-2"></i>Edit Role';
        let submitBtn = document.getElementById('submitBtn');
        submitBtn.innerHTML = '<i class="fa-solid fa-floppy-disk me-2"></i>Update Role';
        submitBtn.classList.remove('btn-primary');
        submitBtn.classList.add('btn-success');
        
        document.getElementById('cancelBtn').classList.remove('d-none');
    }

    function resetForm() {
        document.getElementById('role_id').value = '';
        document.getElementById('role_name').value = '';
        
        let form = document.getElementById('roleForm');
        form.action = "{{ route('school.roles.store') }}";
        
        document.getElementById('formTitle').innerHTML = '<i class="fa-solid fa-shield-plus text-primary me-2"></i>Create New Role';
        let submitBtn = document.getElementById('submitBtn');
        submitBtn.innerHTML = '<i class="fa-solid fa-plus me-2"></i>Create Role';
        submitBtn.classList.add('btn-primary');
        submitBtn.classList.remove('btn-success');
        
        document.getElementById('cancelBtn').classList.add('d-none');
    }
</script>
@endsection
