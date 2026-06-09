@extends('layouts.school')

@section('title', 'HR Setup - Departments & Designations')

@section('content')
<div class="row g-4 animate-slide-up">
    <!-- Header -->
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div>
                <h5 class="fw-bold text-dark mb-1"><i class="bi bi-gear-fill text-primary me-2"></i>Human Resource Setup</h5>
                <p class="text-secondary small mb-0">Configure and manage organizational structures by adding, updating, or deleting Departments and Designations.</p>
            </div>
        </div>
    </div>

    <!-- Departments Panel -->
    <div class="col-md-6">
        <div class="card-modern shadow-sm border-0 p-0 overflow-hidden" style="border-radius: 12px; background: #fff; min-height: 450px;">
            <div class="p-4 border-bottom bg-white d-flex align-items-center justify-content-between">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-building text-primary me-2"></i>Departments</h6>
                <button type="button" class="btn btn-primary btn-sm px-3 fw-bold" onclick="openDeptModal()">
                    <i class="bi bi-plus me-1"></i>Add Department
                </button>
            </div>
            
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Department Name</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($departments as $dept)
                            <tr id="dept_row_{{ $dept->id }}">
                                <td class="ps-4 fw-semibold text-dark">{{ $dept->name }}</td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-outline-warning btn-sm border-0 me-1" onclick="openDeptModal({{ $dept->id }}, '{{ addslashes($dept->name) }}')">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm border-0" onclick="deleteItem('department', {{ $dept->id }})">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center py-5 text-muted">No departments configured yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

    <!-- Designations Panel -->
    <div class="col-md-6">
        <div class="card-modern shadow-sm border-0 p-0 overflow-hidden" style="border-radius: 12px; background: #fff; min-height: 450px;">
            <div class="p-4 border-bottom bg-white d-flex align-items-center justify-content-between">
                <h6 class="fw-bold text-dark mb-0"><i class="bi bi-person-badge text-success me-2"></i>Designations</h6>
                <button type="button" class="btn btn-success btn-sm px-3 text-white fw-bold" onclick="openDesgModal()">
                    <i class="bi bi-plus me-1"></i>Add Designation
                </button>
            </div>
            
            <div class="table-responsive">
                <table class="table table-modern align-middle mb-0">
                    <thead>
                        <tr>
                            <th class="ps-4">Designation Name</th>
                            <th class="text-end pe-4">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($designations as $desg)
                            <tr id="desg_row_{{ $desg->id }}">
                                <td class="ps-4 fw-semibold text-dark">{{ $desg->name }}</td>
                                <td class="text-end pe-4">
                                    <button class="btn btn-outline-warning btn-sm border-0 me-1" onclick="openDesgModal({{ $desg->id }}, '{{ addslashes($desg->name) }}')">
                                        <i class="bi bi-pencil-fill"></i>
                                    </button>
                                    <button class="btn btn-outline-danger btn-sm border-0" onclick="deleteItem('designation', {{ $desg->id }})">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="2" class="text-center py-5 text-muted">No designations configured yet.</td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>
@endsection

@section('modals')
<!-- Department Modal -->
<div class="modal fade" id="deptModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 10px;">
            <form id="deptForm" onsubmit="submitDeptForm(event)">
                @csrf
                <input type="hidden" id="dept_id" name="id">
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold text-dark mb-0" id="deptModalTitle">Add Department</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">DEPARTMENT NAME</label>
                        <input type="text" id="dept_name" name="name" class="form-control form-control-modern" required placeholder="e.g. Academics">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-primary px-4 fw-bold" id="deptSubmitBtn">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>

<!-- Designation Modal -->
<div class="modal fade" id="desgModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg" style="border-radius: 10px;">
            <form id="desgForm" onsubmit="submitDesgForm(event)">
                @csrf
                <input type="hidden" id="desg_id" name="id">
                <div class="modal-header border-0 pb-0">
                    <h5 class="fw-bold text-dark mb-0" id="desgModalTitle">Add Designation</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <div class="modal-body py-4">
                    <div class="mb-3">
                        <label class="form-label text-muted small fw-bold">DESIGNATION NAME</label>
                        <input type="text" id="desg_name" name="name" class="form-control form-control-modern" required placeholder="e.g. Principal">
                    </div>
                </div>
                <div class="modal-footer border-0 pt-0">
                    <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal">Close</button>
                    <button type="submit" class="btn btn-success text-white px-4 fw-bold" id="desgSubmitBtn">Save changes</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection


@section('scripts')
<script src="https://code.jquery.com/jquery-3.7.0.min.js"></script>
<script>
    function openDeptModal(id = null, name = '') {
        $('#dept_id').val(id);
        $('#dept_name').val(name);
        if (id) {
            $('#deptModalTitle').text('Edit Department');
        } else {
            $('#deptModalTitle').text('Add Department');
        }
        $('#deptModal').modal('show');
    }

    function submitDeptForm(e) {
        e.preventDefault();
        const id = $('#dept_id').val();
        const url = id ? `/school/hr/setup/departments/update/${id}` : '/school/hr/setup/departments/store';
        
        $('#deptSubmitBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');
        
        $.ajax({
            url: url,
            type: 'POST',
            data: $('#deptForm').serialize(),
            success: function(res) {
                if (res.success) {
                    location.reload();
                } else {
                    alert(res.message);
                    $('#deptSubmitBtn').prop('disabled', false).text('Save changes');
                }
            },
            error: function(err) {
                alert('Request failed. Please try again.');
                $('#deptSubmitBtn').prop('disabled', false).text('Save changes');
            }
        });
    }

    function openDesgModal(id = null, name = '') {
        $('#desg_id').val(id);
        $('#desg_name').val(name);
        if (id) {
            $('#desgModalTitle').text('Edit Designation');
        } else {
            $('#desgModalTitle').text('Add Designation');
        }
        $('#desgModal').modal('show');
    }

    function submitDesgForm(e) {
        e.preventDefault();
        const id = $('#desg_id').val();
        const url = id ? `/school/hr/setup/designations/update/${id}` : '/school/hr/setup/designations/store';
        
        $('#desgSubmitBtn').prop('disabled', true).html('<span class="spinner-border spinner-border-sm me-1"></span>Saving...');
        
        $.ajax({
            url: url,
            type: 'POST',
            data: $('#desgForm').serialize(),
            success: function(res) {
                if (res.success) {
                    location.reload();
                } else {
                    alert(res.message);
                    $('#desgSubmitBtn').prop('disabled', false).text('Save changes');
                }
            },
            error: function(err) {
                alert('Request failed. Please try again.');
                $('#desgSubmitBtn').prop('disabled', false).text('Save changes');
            }
        });
    }

    function deleteItem(type, id) {
        if (!confirm(`Are you sure you want to delete this ${type}?`)) return;
        const url = `/school/hr/setup/${type}s/delete/${id}`;
        
        $.ajax({
            url: url,
            type: 'DELETE',
            data: { _token: '{{ csrf_token() }}' },
            success: function(res) {
                if (res.success) {
                    location.reload();
                } else {
                    alert(res.message);
                }
            }
        });
    }
</script>
@endsection
