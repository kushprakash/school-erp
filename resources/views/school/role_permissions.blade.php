@extends('layouts.school')

@section('title', 'Role Permissions')

@section('content')
<div class="container-fluid p-0 animate-slide-up">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">Role Permissions Configuration</h4>
            <p class="text-muted small mb-0">Select a role and toggle its access permissions per module</p>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-0 mb-4">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
    </div>
    @endif

    <div class="card-modern p-4 mb-4 border-0">
        <form action="{{ route('school.role_permissions') }}" method="GET" class="d-flex align-items-end gap-3">
            <div style="flex: 1; max-width: 400px;">
                <label class="form-label fw-medium text-muted small fw-bold mb-1">SELECT ROLE TO MANAGE</label>
                <select name="role_id" class="form-select form-control-modern shadow-none" required onchange="this.form.submit()">
                    <option value="" disabled selected>-- Choose a Role --</option>
                    @foreach($roles as $role)
                        @if(strtolower($role->name) !== 'super admin')
                        <option value="{{ $role->id }}" {{ ($selectedRole && $selectedRole->id == $role->id) ? 'selected' : '' }}>
                            {{ $role->name }}
                        </option>
                        @endif
                    @endforeach
                </select>
            </div>
            @if($selectedRole)
            <div>
                <a href="{{ route('school.role_permissions') }}" class="btn btn-light fw-medium border px-4 rounded-0 py-2">Clear Selection</a>
            </div>
            @endif
        </form>
    </div>

    @if($selectedRole)
    <div class="card-modern p-0 overflow-hidden mb-4 border-0">
        <form action="{{ route('school.role_permissions.update') }}" method="POST">
            @csrf
            <input type="hidden" name="role_id" value="{{ $selectedRole->id }}">
            
            <div class="card-header-modern d-flex justify-content-between align-items-center">
                <h5 class="fw-bold mb-0 text-white"><i class="bi bi-shield-check me-2"></i> Permissions for '{{ $selectedRole->name }}'</h5>
                <button type="button" class="btn btn-sm btn-light fw-medium rounded-0" onclick="toggleAllSwitches()">Toggle All On/Off</button>
            </div>

            <div class="p-4 bg-light">
                <div class="row g-4">
                    @php $rolePermIds = $selectedRole->permissions->pluck('id')->toArray(); @endphp
                    
                    @foreach($permissions as $group => $perms)
                    <div class="col-md-6 col-lg-4 col-xl-3">
                        <div class="card-modern p-0 h-100 border">
                            <div class="bg-white border-bottom py-3 px-3 d-flex justify-content-between align-items-center">
                                <h6 class="fw-bold mb-0 text-dark" style="font-size: 15px;">
                                    <i class="bi bi-box text-primary me-2"></i>{{ $group }}
                                </h6>
                            </div>
                            <div class="p-3 bg-white h-100">
                                @foreach($perms as $perm)
                                    @php 
                                        $actionParts = explode('.', $perm->name);
                                        $actionName = end($actionParts);
                                    @endphp
                                    <div class="d-flex justify-content-between align-items-center mb-3 pb-2 {{ !$loop->last ? 'border-bottom' : '' }}">
                                        <span class="text-secondary text-capitalize fw-medium" style="font-size: 13px;">{{ $actionName }} Access</span>
                                        <div class="form-check form-switch m-0">
                                            <input class="form-check-input perm-switch shadow-none" type="checkbox" name="permissions[]" value="{{ $perm->id }}" {{ in_array($perm->id, $rolePermIds) ? 'checked' : '' }} style="cursor: pointer;">
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        </div>
                    </div>
                    @endforeach
                </div>
            </div>
            
            <div class="p-4 bg-white border-top">
                <button type="submit" class="btn btn-primary px-5 py-2.5 fw-bold shadow-sm">
                    <i class="fa-solid fa-floppy-disk me-2"></i>Save Permissions
                </button>
            </div>
        </form>
    </div>
    @else
    <div class="text-center py-5 my-5">
        <i class="bi bi-shield-lock text-muted" style="font-size: 4rem; opacity: 0.3;"></i>
        <h5 class="fw-bold text-dark mt-3">No Role Selected</h5>
        <p class="text-muted">Please select a role from the dropdown above to manage its permissions.</p>
    </div>
    @endif
</div>

<script>
    function toggleAllSwitches() {
        let switches = document.querySelectorAll('.perm-switch');
        let allChecked = true;
        
        switches.forEach(sw => {
            if(!sw.checked) allChecked = false;
        });
        
        switches.forEach(sw => {
            sw.checked = !allChecked;
        });
    }
</script>
@endsection
