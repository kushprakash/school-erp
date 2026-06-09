@extends('layouts.school')

@section('content')
<div class="container-fluid p-0 animate-slide-up">

    <div class="d-flex justify-content-between align-items-center mb-4">
        <div>
            <h4 class="fw-bold text-dark mb-1">User Role Mapping</h4>
            <p class="text-muted small mb-0">Assign access roles to your staff members</p>
        </div>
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
                        <th class="ps-4 text-dark fw-bold border-0 py-3" style="width: 30%;">User Profile</th>
                        <th class="text-dark fw-bold border-0 py-3" style="width: 30%;">Branch</th>
                        <th class="text-dark fw-bold border-0 py-3" style="width: 25%;">Current Role</th>
                        <th class="pe-4 text-dark fw-bold border-0 py-3 text-end" style="width: 15%;">Assign Role</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse($users as $user)
                    <tr style="border-bottom: 1px solid #E5E7EB;">
                        <td class="ps-4 py-3">
                            <div class="d-flex align-items-center">
                                <div class="bg-primary-subtle text-primary fw-bold rounded-circle d-flex align-items-center justify-content-center me-3" style="width: 40px; height: 40px;">
                                    {{ strtoupper(substr($user->name, 0, 1)) }}
                                </div>
                                <div>
                                    <div class="fw-medium text-dark">{{ $user->name }}</div>
                                    <div class="text-muted small">{{ $user->email }}</div>
                                </div>
                            </div>
                        </td>
                        <td class="text-secondary py-3 fw-medium" style="font-size: 13px;">
                            <i class="bi bi-building me-1"></i> {{ $user->branch ? $user->branch->name : 'Global / Admin' }}
                        </td>
                        <td class="py-3">
                            @if($user->role)
                                <span class="badge bg-success text-white border border-success fw-medium px-3 py-2 rounded-pill"><i class="bi bi-shield-check me-1"></i> {{ $user->role->name }}</span>
                            @else
                                <span class="badge bg-light text-secondary border fw-medium px-3 py-2 rounded-pill">Unassigned</span>
                            @endif
                        </td>
                        <td class="pe-4 py-3 text-end">
                            <form action="{{ route('school.user_roles.update') }}" method="POST" class="d-flex align-items-center justify-content-end gap-2">
                                @csrf
                                <input type="hidden" name="user_id" value="{{ $user->id }}">
                                <select name="role_id" class="form-select form-select-sm shadow-none" style="border-radius: 6px; border-color: #E5E7EB; width: 140px;" required>
                                    <option value="" disabled {{ !$user->role_id ? 'selected' : '' }}>Select Role</option>
                                    @foreach($roles as $role)
                                        <option value="{{ $role->id }}" {{ $user->role_id == $role->id ? 'selected' : '' }}>{{ $role->name }}</option>
                                    @endforeach
                                </select>
                                <button type="submit" class="btn btn-sm btn-primary fw-medium" style="border-radius: 6px;">Assign</button>
                            </form>
                        </td>
                    </tr>
                    @empty
                    <tr>
                        <td colspan="4" class="text-center py-5 text-muted">
                            <i class="bi bi-people fs-1 d-block mb-2 text-black-50"></i>
                            No users found in the system.
                        </td>
                    </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection
