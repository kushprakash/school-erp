@extends('layouts.school')

@section('title', 'User Management')

@section('content')
<div class="container-fluid p-0 animate-slide-up">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">User Management</h4>
            <p class="text-muted small mb-0">Create staff users and assign them Roles & Branches</p>
        </div>
        <button class="btn btn-primary px-4 fw-medium shadow-sm d-flex align-items-center gap-2" onclick="openCreateModal()">
            <i class="bi bi-person-plus"></i> Create New User
        </button>
    </div>

    @if(session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-3">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger border-0 shadow-sm rounded-3">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="card-modern p-0 overflow-hidden mb-4 border-0" style="border-radius: 12px; box-shadow: 0 2px 10px rgba(0,0,0,0.05);">
        <div class="table-responsive">
            <table class="table align-middle mb-0" style="font-size: 14px;">
                <thead>
                    <tr style="border-bottom: 2px solid #E5E7EB; background-color: #F9FAFB;">
                        <th class="ps-4 text-dark fw-bold border-0 py-3" style="width: 25%;">Name & Email</th>
                        <th class="text-dark fw-bold border-0 py-3">Role</th>
                        <th class="text-dark fw-bold border-0 py-3">Branch</th>
                        <th class="text-dark fw-bold border-0 py-3">Status</th>
                        <th class="pe-4 text-dark fw-bold border-0 py-3 text-end" style="width: 15%;">Actions</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr style="border-bottom: 1px solid #E5E7EB;">
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center">
                                @if($user->photo)
                                    <img src="{{ asset($user->photo) }}" class="rounded-circle me-3" style="width: 40px; height: 40px; object-fit: cover;">
                                @else
                                    <div class="bg-primary-subtle text-primary fw-bold rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                        {{ strtoupper(substr($user->name, 0, 1)) }}
                                    </div>
                                @endif
                                <div>
                                    <div class="fw-medium text-dark">{{ $user->name }}</div>
                                    <div class="text-muted small">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="text-secondary py-3">
                            <span class="badge bg-secondary text-white border">{{ $user->role ? $user->role->name : 'No Role' }}</span>
                        </td>
                        <td class="text-secondary py-3 fw-medium" style="font-size: 13px;">
                            <i class="bi bi-building me-1"></i> {{ $user->branch ? $user->branch->name : 'All Branches / Super Admin' }}
                        </td>
                        <td class="py-3">
                            <span class="badge rounded-pill" style="background-color: #DCFCE7; color: #10B981; font-weight: 500; padding: 6px 12px; font-size: 11px;">{{ ucfirst($user->status) }}</span>
                        </td>
                        <td class="pe-4 py-3 text-end">
                            <div class="btn-group">
                                <button class="btn btn-sm btn-light border text-primary rounded-start" onclick='openEditModal(@json($user))' title="Edit User">
                                    <i class="bi bi-pencil"></i>
                                </button>
                                <form action="{{ route('school.users.delete', $user->id) }}" method="POST" class="d-inline" onsubmit="return confirm('Are you sure you want to delete this user?');">
                                    @csrf
                                    @method('DELETE')
                                    <button type="submit" class="btn btn-sm btn-light border text-danger rounded-end" title="Delete User" {{ $user->id == session('school_user_id') ? 'disabled' : '' }}>
                                        <i class="bi bi-trash"></i>
                                    </button>
                                </form>
                            </div>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="5" class="text-center py-5 text-muted">
                            <i class="bi bi-people fs-1 d-block mb-2 text-black-50"></i>
                            No users have been created yet.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@section('modals')
<!-- User Modal -->
<div class="modal fade" id="userModal" tabindex="-1">
    <div class="modal-dialog modal-dialog-centered">
        <div class="modal-content border-0 shadow" style="border-radius: 12px;">
            <div class="modal-header border-bottom-0 pb-0">
                <h5 class="modal-title fw-bold text-dark" id="modalTitle">Create New User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('school.users.store') }}" method="POST" id="userForm" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="user_id" id="user_id">
                
                <div class="modal-body pb-0">
                    <div class="mb-3">
                        <label class="form-label fw-medium text-dark small mb-1">Full Name</label>
                        <input type="text" name="name" id="user_name" class="form-control shadow-none" required style="border-radius: 8px; border-color: #E5E7EB; padding: 10px 15px;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium text-dark small mb-1">Email Address (Login ID)</label>
                        <input type="email" name="email" id="user_email" class="form-control shadow-none" required style="border-radius: 8px; border-color: #E5E7EB; padding: 10px 15px;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium text-dark small mb-1">Mobile Number (Optional)</label>
                        <input type="text" name="mobile" id="user_mobile" class="form-control shadow-none" style="border-radius: 8px; border-color: #E5E7EB; padding: 10px 15px;">
                    </div>

                    <div class="mb-3">
                        <label class="form-label fw-medium text-dark small mb-1">Profile Photo</label>
                        <input type="file" name="photo" id="user_photo" class="form-control shadow-none" accept="image/*" style="border-radius: 8px; border-color: #E5E7EB; padding: 10px 15px;">
                    </div>
                    
                    <div class="mb-3">
                        <label class="form-label fw-medium text-dark small mb-1">Password <span class="text-muted" id="passwordHint"></span></label>
                        <input type="password" name="password" id="user_password" class="form-control shadow-none" required style="border-radius: 8px; border-color: #E5E7EB; padding: 10px 15px;" placeholder="Min. 6 characters">
                    </div>

                    <div class="row mb-4">
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-dark small mb-1">Assign Role</label>
                            <select name="role_id" id="user_role" class="form-select shadow-none" required style="border-radius: 8px; border-color: #E5E7EB; padding: 10px 15px;">
                                <option value="" disabled selected>Select Role</option>
                                @foreach($roles as $role)
                                    <option value="{{ $role->id }}">{{ $role->name }}</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label fw-medium text-dark small mb-1">Assign Branch</label>
                            <select name="branch_id" id="user_branch" class="form-select shadow-none" style="border-radius: 8px; border-color: #E5E7EB; padding: 10px 15px;">
                                <option value="">Global (All Branches)</option>
                                @foreach($branches as $branch)
                                    <option value="{{ $branch->id }}">{{ $branch->name }}</option>
                                @endforeach
                            </select>
                        </div>
                    </div>
                </div>
                
                <div class="modal-footer border-top-0 pt-0 pb-4 pe-4">
                    <button type="button" class="btn btn-light fw-medium px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-primary fw-medium px-4 shadow-sm" id="submitBtn">Save User</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection

@section('scripts')
<script>
    function openCreateModal() {
        document.getElementById('modalTitle').innerText = 'Create New User';
        document.getElementById('userForm').action = "{{ route('school.users.store') }}";
        document.getElementById('user_id').value = '';
        document.getElementById('user_name').value = '';
        document.getElementById('user_email').value = '';
        document.getElementById('user_mobile').value = '';
        document.getElementById('user_photo').value = '';
        document.getElementById('user_role').value = '';
        document.getElementById('user_branch').value = '';
        
        let pwdInput = document.getElementById('user_password');
        pwdInput.required = true;
        pwdInput.placeholder = "Min. 6 characters";
        document.getElementById('passwordHint').innerText = '';
        
        document.getElementById('submitBtn').innerText = 'Save User';

        var modalEl = document.getElementById('userModal');
        var myModal = bootstrap.Modal.getOrCreateInstance(modalEl);
        myModal.show();
    }

    function openEditModal(user) {
        document.getElementById('modalTitle').innerText = 'Edit User: ' + user.name;
        document.getElementById('userForm').action = "{{ route('school.users.update') }}";
        document.getElementById('user_id').value = user.id;
        document.getElementById('user_name').value = user.name;
        document.getElementById('user_email').value = user.email;
        document.getElementById('user_mobile').value = user.mobile || '';
        document.getElementById('user_photo').value = '';
        document.getElementById('user_role').value = user.role_id || '';
        document.getElementById('user_branch').value = user.branch_id || '';
        
        let pwdInput = document.getElementById('user_password');
        pwdInput.required = false;
        pwdInput.placeholder = "Leave blank to keep current";
        document.getElementById('passwordHint').innerText = '(Leave blank to keep current)';
        
        document.getElementById('submitBtn').innerText = 'Update User';

        var modalEl = document.getElementById('userModal');
        var myModal = bootstrap.Modal.getOrCreateInstance(modalEl);
        myModal.show();
    }
</script>
@endsection
