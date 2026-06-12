@extends('layouts.school')

@section('title', 'Edit Employee - Human Resource')

@section('content')
<div class="row">
    <div class="col-12">
        <div class="card-modern shadow-sm border-0 p-4" style="border-radius: 12px; background: #fff;">
            <div class="border-bottom pb-3 mb-4 d-flex justify-content-between align-items-center">
                <h5 class="fw-bold text-dark mb-0"><i class="bi bi-pencil-square text-primary me-2"></i>Edit Employee: {{ $employee->name }}</h5>
                <a href="/school/hr/employees/{{ $employee->id }}" class="btn btn-outline-secondary btn-sm px-3 fw-bold">
                    <i class="bi bi-arrow-left me-1"></i>Back to Profile
                </a>
            </div>

            @if($errors->any())
                <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
                    <ul class="mb-0">
                        @foreach($errors->all() as $error)
                            <li>{{ $error }}</li>
                        @endforeach
                    </ul>
                </div>
            @endif

            <form action="/school/hr/employees/{{ $employee->id }}/edit" method="POST" enctype="multipart/form-data">
                @csrf
                @method('PUT')
                
                <h6 class="fw-bold text-primary mb-3 border-bottom pb-2">1. Personal Information</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-4">
                        <label class="form-label text-muted small fw-bold">FULL NAME <span class="text-danger">*</span></label>
                        <input type="text" name="name" class="form-control form-control-modern" value="{{ old('name', $employee->name) }}" required placeholder="e.g. John Doe">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted small fw-bold">EMAIL ADDRESS</label>
                        <input type="email" name="email" class="form-control form-control-modern" value="{{ old('email', $employee->email) }}" placeholder="e.g. john@school.com">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted small fw-bold">MOBILE PHONE</label>
                        <input type="text" name="mobile" class="form-control form-control-modern" value="{{ old('mobile', $employee->mobile) }}" placeholder="e.g. +1234567890">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted small fw-bold">GENDER</label>
                        <select name="gender" class="form-select form-control-modern">
                            <option value="">Choose Gender...</option>
                            <option value="Male" {{ old('gender', $employee->gender) === 'Male' ? 'selected' : '' }}>Male</option>
                            <option value="Female" {{ old('gender', $employee->gender) === 'Female' ? 'selected' : '' }}>Female</option>
                            <option value="Other" {{ old('gender', $employee->gender) === 'Other' ? 'selected' : '' }}>Other</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted small fw-bold">DATE OF BIRTH</label>
                        <input type="date" name="dob" class="form-control form-control-modern" value="{{ old('dob', $employee->dob ? $employee->dob->format('Y-m-d') : '') }}">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted small fw-bold">QUALIFICATION</label>
                        <input type="text" name="qualification" class="form-control form-control-modern" value="{{ old('qualification', $employee->qualification) }}" placeholder="e.g. M.Sc. B.Ed.">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted small fw-bold">BLOOD GROUP</label>
                        <select name="blood_group" class="form-select form-control-modern">
                            <option value="">Choose...</option>
                            <option value="A+" {{ old('blood_group', $employee->blood_group) === 'A+' ? 'selected' : '' }}>A+</option>
                            <option value="A-" {{ old('blood_group', $employee->blood_group) === 'A-' ? 'selected' : '' }}>A-</option>
                            <option value="B+" {{ old('blood_group', $employee->blood_group) === 'B+' ? 'selected' : '' }}>B+</option>
                            <option value="B-" {{ old('blood_group', $employee->blood_group) === 'B-' ? 'selected' : '' }}>B-</option>
                            <option value="O+" {{ old('blood_group', $employee->blood_group) === 'O+' ? 'selected' : '' }}>O+</option>
                            <option value="O-" {{ old('blood_group', $employee->blood_group) === 'O-' ? 'selected' : '' }}>O-</option>
                            <option value="AB+" {{ old('blood_group', $employee->blood_group) === 'AB+' ? 'selected' : '' }}>AB+</option>
                            <option value="AB-" {{ old('blood_group', $employee->blood_group) === 'AB-' ? 'selected' : '' }}>AB-</option>
                        </select>
                    </div>
                    <div class="col-md-8">
                        <label class="form-label text-muted small fw-bold">EXPERIENCE DETAILS</label>
                        <input type="text" name="experience" class="form-control form-control-modern" value="{{ old('experience', $employee->experience) }}" placeholder="e.g. 5 Years in High School Science">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted small fw-bold">PROFILE PHOTO</label>
                        <input type="file" name="photo" class="form-control form-control-modern" accept="image/*">
                        @if($employee->photo)
                            <div class="mt-2">
                                <span class="text-secondary small">Current:</span>
                                <a href="{{ asset($employee->photo) }}" target="_blank" class="small text-decoration-none ms-1">View image</a>
                            </div>
                        @endif
                    </div>
                    <div class="col-12">
                        <label class="form-label text-muted small fw-bold">ADDRESS</label>
                        <textarea name="address" class="form-control form-control-modern" rows="2" placeholder="Full Address">{{ old('address', $employee->address) }}</textarea>
                    </div>
                </div>

                <h6 class="fw-bold text-primary mb-3 border-bottom pb-2">2. Professional Information</h6>
                <div class="row g-3 mb-4">
                    <div class="col-md-3">
                        <label class="form-label text-muted small fw-bold">EMPLOYEE CODE <span class="text-danger">*</span></label>
                        <input type="text" name="employee_code" class="form-control form-control-modern fw-bold text-secondary" value="{{ old('employee_code', $employee->employee_code) }}" required>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted small fw-bold">JOINING DATE</label>
                        <input type="date" name="joining_date" class="form-control form-control-modern" value="{{ old('joining_date', $employee->joining_date ? $employee->joining_date->format('Y-m-d') : '') }}">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted small fw-bold">DEPARTMENT <span class="text-danger">*</span></label>
                        <select name="department_id" class="form-select form-control-modern" required>
                            <option value="" disabled>Select Department...</option>
                            @foreach($departments as $dept)
                                <option value="{{ $dept->id }}" {{ old('department_id', $employee->department_id) == $dept->id ? 'selected' : '' }}>{{ $dept->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label text-muted small fw-bold">DESIGNATION <span class="text-danger">*</span></label>
                        <select name="designation_id" class="form-select form-control-modern" required>
                            <option value="" disabled>Select Designation...</option>
                            @foreach($designations as $desg)
                                <option value="{{ $desg->id }}" {{ old('designation_id', $employee->designation_id) == $desg->id ? 'selected' : '' }}>{{ $desg->name }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted small fw-bold">BASIC MONTHLY SALARY (₹) <span class="text-danger">*</span></label>
                        <input type="number" name="basic_salary" class="form-control form-control-modern" step="0.01" value="{{ old('basic_salary', $employee->basic_salary) }}" required>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted small fw-bold">EMPLOYEE STATUS <span class="text-danger">*</span></label>
                        <select name="status" class="form-select form-control-modern" required>
                            <option value="active" {{ old('status', $employee->status) === 'active' ? 'selected' : '' }}>Active</option>
                            <option value="suspended" {{ old('status', $employee->status) === 'suspended' ? 'selected' : '' }}>Suspended</option>
                            <option value="resigned" {{ old('status', $employee->status) === 'resigned' ? 'selected' : '' }}>Resigned</option>
                            <option value="retired" {{ old('status', $employee->status) === 'retired' ? 'selected' : '' }}>Retired</option>
                        </select>
                    </div>
                    <div class="col-md-4">
                        <label class="form-label text-muted small fw-bold">LINK USER ACCOUNT</label>
                        <select name="user_id" class="form-select form-control-modern">
                            <option value="">No System Account</option>
                            @foreach($users as $usr)
                                <option value="{{ $usr->id }}" {{ old('user_id', $employee->user_id) == $usr->id ? 'selected' : '' }}>{{ $usr->name }} (Role: {{ $usr->role->name ?? 'None' }} | Email: {{ $usr->email }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>

                <div class="pt-3 border-top text-end">
                    <button type="submit" class="btn btn-primary px-5 py-2.5 fw-bold">
                        <i class="bi bi-save-fill me-2"></i>Update Employee
                    </button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
