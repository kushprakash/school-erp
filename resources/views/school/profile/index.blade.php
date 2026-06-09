@extends('layouts.school')

@section('title', 'My Profile')

@section('content')
<div class="container-fluid p-0 animate-slide-up">
    <div class="row mb-4">
        <div class="col-12">
            <h4 class="fw-bold text-dark mb-1">My Profile</h4>
            <p class="text-muted small mb-0">Manage your account credentials, contact information, and profile photo</p>
        </div>
    </div>

    @if(session('success'))
    <div class="alert alert-success border-0 shadow-sm rounded-3 mb-4">
        <i class="bi bi-check-circle-fill me-2"></i> {{ session('success') }}
    </div>
    @endif

    @if($errors->any())
    <div class="alert alert-danger border-0 shadow-sm rounded-3 mb-4">
        <ul class="mb-0 ps-3">
            @foreach($errors->all() as $error)
                <li>{{ $error }}</li>
            @endforeach
        </ul>
    </div>
    @endif

    <div class="row g-4">
        <!-- Profile Summary Card -->
        <div class="col-lg-4">
            <div class="card border-0 shadow-sm text-center py-5" style="border-radius: 16px; background: #ffffff;">
                <div class="card-body">
                    <div class="position-relative d-inline-block mb-4">
                        @if($user->photo)
                            <img src="{{ asset($user->photo) }}" id="avatarPreview" class="rounded-circle border border-4 border-light shadow-sm" style="width: 140px; height: 140px; object-fit: cover;">
                        @else
                            <div id="avatarInitials" class="bg-primary-subtle text-primary fw-bold rounded-circle border border-4 border-light shadow-sm d-flex align-items-center justify-content-center mx-auto" style="width: 140px; height: 140px; font-size: 48px;">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                        @endif
                    </div>
                    
                    <h5 class="fw-bold text-dark mb-1">{{ $user->name }}</h5>
                    <p class="text-muted small mb-3">{{ $user->email }}</p>
                    
                    <div class="d-flex flex-wrap justify-content-center gap-2 mb-4">
                        <span class="badge bg-primary px-3 py-2 rounded-pill" style="font-size: 12px; font-weight: 500;">
                            <i class="bi bi-shield-lock me-1"></i> {{ $user->role ? $user->role->name : 'No Role Assigned' }}
                        </span>
                        <span class="badge bg-secondary px-3 py-2 rounded-pill" style="font-size: 12px; font-weight: 500;">
                            <i class="bi bi-building me-1"></i> {{ $user->branch ? $user->branch->name : 'Global / Super Admin' }}
                        </span>
                    </div>

                    <div class="border-top pt-4 text-start px-4">
                        <div class="d-flex justify-content-between mb-2 small text-secondary">
                            <span>Status</span>
                            <span class="text-success fw-semibold">{{ ucfirst($user->status) }}</span>
                        </div>
                        <div class="d-flex justify-content-between small text-secondary">
                            <span>Member Since</span>
                            <span class="text-dark fw-medium">{{ $user->created_at ? $user->created_at->format('M Y') : 'N/A' }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Profile Edit Form -->
        <div class="col-lg-8">
            <div class="card border-0 shadow-sm" style="border-radius: 16px; background: #ffffff;">
                <div class="card-header bg-transparent border-0 pt-4 px-4 pb-0">
                    <h5 class="fw-bold text-dark mb-0">Account Details</h5>
                </div>
                <div class="card-body p-4">
                    <form action="{{ route('school.profile.update') }}" method="POST" enctype="multipart/form-data">
                        @csrf
                        
                        <div class="row g-3">
                            <div class="col-md-6">
                                <label class="form-label fw-medium text-dark small mb-1">Full Name</label>
                                <input type="text" name="name" class="form-control shadow-none" value="{{ old('name', $user->name) }}" required style="border-radius: 8px; border-color: #E5E7EB; padding: 10px 15px;">
                            </div>
                            
                            <div class="col-md-6">
                                <label class="form-label fw-medium text-dark small mb-1">Email Address</label>
                                <input type="email" name="email" class="form-control shadow-none" value="{{ old('email', $user->email) }}" required style="border-radius: 8px; border-color: #E5E7EB; padding: 10px 15px;">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-medium text-dark small mb-1">Mobile Number</label>
                                <input type="text" name="mobile" class="form-control shadow-none" value="{{ old('mobile', $user->mobile) }}" style="border-radius: 8px; border-color: #E5E7EB; padding: 10px 15px;">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-medium text-dark small mb-1">Change Profile Photo</label>
                                <input type="file" name="photo" id="photoInput" class="form-control shadow-none" accept="image/*" style="border-radius: 8px; border-color: #E5E7EB; padding: 9px 15px;">
                            </div>

                            <hr class="my-4 text-muted">
                            
                            <h6 class="fw-bold text-dark mb-2">Change Password</h6>
                            <p class="text-muted small mb-3">Leave these fields blank if you do not want to change your password.</p>

                            <div class="col-md-6">
                                <label class="form-label fw-medium text-dark small mb-1">New Password</label>
                                <input type="password" name="password" class="form-control shadow-none" placeholder="Min. 6 characters" style="border-radius: 8px; border-color: #E5E7EB; padding: 10px 15px;">
                            </div>

                            <div class="col-md-6">
                                <label class="form-label fw-medium text-dark small mb-1">Confirm New Password</label>
                                <input type="password" name="password_confirmation" class="form-control shadow-none" placeholder="Re-type new password" style="border-radius: 8px; border-color: #E5E7EB; padding: 10px 15px;">
                            </div>

                            <div class="col-12 mt-4 text-end">
                                <button type="submit" class="btn btn-primary px-4 fw-medium shadow-sm" style="border-radius: 8px;">
                                    <i class="bi bi-save me-1"></i> Save Changes
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.getElementById('photoInput').addEventListener('change', function(e) {
        if (this.files && this.files[0]) {
            var reader = new FileReader();
            reader.onload = function(e) {
                let preview = document.getElementById('avatarPreview');
                if (preview) {
                    preview.src = e.target.result;
                } else {
                    let initials = document.getElementById('avatarInitials');
                    if (initials) {
                        // Replace initials with image preview tag dynamically
                        let img = document.createElement('img');
                        img.id = 'avatarPreview';
                        img.src = e.target.result;
                        img.className = 'rounded-circle border border-4 border-light shadow-sm';
                        img.style.width = '140px';
                        img.style.height = '140px';
                        img.style.objectFit = 'cover';
                        initials.parentNode.replaceChild(img, initials);
                    }
                }
            }
            reader.readAsDataURL(this.files[0]);
        }
    });
</script>
@endsection
