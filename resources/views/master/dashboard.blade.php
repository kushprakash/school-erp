@extends('layouts.master')

@section('content')
<div class="container-fluid p-0">

    <!-- KPI Summary Row -->
    <div class="row g-4 mb-5">
        <div class="col-md-6 col-lg-3">
            <div class="card-stat d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-bold mb-1">TOTAL SCHOOLS</h6>
                    <h2 class="fw-bold mb-0">{{ $totalSchools }}</h2>
                </div>
                <div class="icon-box bg-primary-subtle text-primary">
                    <i class="fa-solid fa-school"></i>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card-stat d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-bold mb-1">ACTIVE SUBSCRIPTIONS</h6>
                    <h2 class="fw-bold mb-0">{{ $schools->where('status', 'active')->count() }}</h2>
                </div>
                <div class="icon-box bg-success-subtle text-success">
                    <i class="fa-solid fa-circle-check"></i>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card-stat d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-bold mb-1">ANNUAL REVENUE</h6>
                    <h2 class="fw-bold mb-0">₹{{ number_format($totalRevenue, 2) }}</h2>
                </div>
                <div class="icon-box bg-warning-subtle text-warning">
                    <i class="fa-solid fa-indian-rupee-sign"></i>
                </div>
            </div>
        </div>
        <div class="col-md-6 col-lg-3">
            <div class="card-stat d-flex align-items-center justify-content-between">
                <div>
                    <h6 class="text-muted fw-bold mb-1">SYSTEM STATUS</h6>
                    <h2 class="fw-bold text-success mb-0">Healthy</h2>
                </div>
                <div class="icon-box bg-info-subtle text-info">
                    <i class="fa-solid fa-circle-nodes"></i>
                </div>
            </div>
        </div>
    </div>

    <!-- Actions / School Listing -->
    <div class="d-flex justify-content-between align-items-center mb-4">
        <h4 class="fw-bold text-dark m-0"><i class="fa-solid fa-list me-2"></i>Registered Schools</h4>
        <button class="btn btn-gradient" data-bs-toggle="modal" data-bs-target="#createSchoolModal">
            <i class="fa-solid fa-plus me-2"></i>Register New School
        </button>
    </div>

    <div class="card border-0 shadow-sm rounded-3">
        <div class="card-body p-0">
            <div class="table-responsive">
                <table class="table table-hover align-middle mb-0">
                    <thead class="table-light">
                        <tr>
                            <th class="ps-4">School Details</th>
                            <th>Domains</th>
                            <th>Database Name</th>
                            <th>Plan</th>
                            <th class="text-center">Tenant Statistics</th>
                            <th>Status</th>
                            <th class="pe-4 text-end">Actions</th>
                        </tr>
                    </thead>
                    <tbody>
                        @forelse($schools as $school)
                            <tr>
                                <td class="ps-4">
                                    <div class="d-flex align-items-center">
                                        <div class="rounded-circle me-3 d-flex align-items-center justify-content-center fw-bold" 
                                             style="width: 42px; height: 42px; background-color: {{ $school->theme_color }}; color: white; font-size: 14px;">
                                            {{ substr($school->school_name, 0, 2) }}
                                        </div>
                                        <div>
                                            <h6 class="mb-0 fw-bold text-dark">{{ $school->school_name }}</h6>
                                            <span class="badge bg-secondary-subtle text-secondary small">{{ $school->school_code }}</span>
                                            <span class="text-muted small ms-2">{{ $school->owner_name }} ({{ $school->email }})</span>
                                        </div>
                                    </div>
                                </td>
                                <td>
                                    <div><i class="fa-solid fa-link text-muted small me-1"></i> <a href="http://{{ $school->subdomain }}.localhost:8000" target="_blank" class="text-decoration-none fw-medium">{{ $school->subdomain }}.schoolwala.com</a></div>
                                    @if($school->custom_domain)
                                        <div class="text-success small mt-1"><i class="fa-solid fa-globe me-1"></i>{{ $school->custom_domain }}</div>
                                    @endif
                                </td>
                                <td>
                                    <code class="text-primary">{{ $school->database_name }}</code>
                                </td>
                                <td>
                                    <span class="fw-bold">{{ $school->plan->name ?? 'No Plan' }}</span>
                                </td>
                                <td class="text-center">
                                    <div class="d-flex justify-content-around">
                                        <div>
                                            <small class="text-muted d-block">Branches</small>
                                            <strong class="text-dark">{{ $school->statistics->branches ?? 0 }}</strong>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Students</small>
                                            <strong class="text-dark">{{ $school->statistics->students ?? 0 }}</strong>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Teachers</small>
                                            <strong class="text-dark">{{ $school->statistics->teachers ?? 0 }}</strong>
                                        </div>
                                        <div>
                                            <small class="text-muted d-block">Revenue</small>
                                            <strong class="text-success">₹{{ number_format($school->statistics->fee_collection ?? 0, 2) }}</strong>
                                        </div>
                                    </div>
                                    @if(isset($school->statistics->last_sync))
                                        <small class="text-muted d-block mt-1 style-italic" style="font-size: 10px;">
                                            Synced: {{ $school->statistics->last_sync->diffForHumans() }}
                                        </small>
                                    @endif
                                </td>
                                <td>
                                    <span class="badge bg-success-subtle text-success border border-success-subtle rounded-pill px-3">{{ ucfirst($school->status) }}</span>
                                </td>
                                <td class="pe-4 text-end">
                                    <a href="{{ route('school.login') }}?school_code={{ $school->school_code }}" class="btn btn-sm btn-outline-primary me-2" target="_blank">
                                        <i class="fa-solid fa-arrow-up-right-from-square me-1"></i>Open Portal
                                    </a>
                                </td>
                            </tr>
                        @empty
                            <tr>
                                <td colspan="7" class="text-center py-5">
                                    <img src="https://illustrations.popsy.co/blue/school-class.svg" style="max-height: 150px;" class="mb-3 d-block mx-auto">
                                    <span class="text-muted fw-medium">No schools registered yet. Create your first tenant!</span>
                                </td>
                            </tr>
                        @endforelse
                    </tbody>
                </table>
            </div>
        </div>
    </div>

</div>

<!-- Create School Modal -->
<div class="modal fade" id="createSchoolModal" tabindex="-1" aria-labelledby="createSchoolModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-gradient p-4 text-white" style="background: linear-gradient(135deg, #1e3c72 0%, #2a5298 100%);">
                <h5 class="modal-title fw-bold" id="createSchoolModalLabel"><i class="fa-solid fa-school-flag me-2"></i>Register New School Tenant</h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <form action="{{ route('master.schools.store') }}" method="POST">
                @csrf
                <div class="modal-body p-4">
                    
                    <div class="row g-3">
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">SCHOOL NAME</label>
                            <input type="text" name="school_name" class="form-control" placeholder="e.g. Gramin Pathshala" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">SCHOOL CODE (Prefix for DB/Admin)</label>
                            <input type="text" name="school_code" class="form-control" placeholder="e.g. GP001" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">OWNER NAME</label>
                            <input type="text" name="owner_name" class="form-control" placeholder="e.g. Ramesh Kumar" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">MOBILE NO</label>
                            <input type="text" name="mobile" class="form-control" placeholder="e.g. 9876543210" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">EMAIL ADDRESS (For Admin Login)</label>
                            <input type="email" name="email" class="form-control" placeholder="e.g. admin@pathshala.com" required>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">PLAN / PRICING TIER</label>
                            <select name="plan_id" class="form-select" required>
                                @foreach($plans as $plan)
                                    <option value="{{ $plan->id }}">{{ $plan->name }} - ₹{{ $plan->price }}/mo (Max students: {{ $plan->max_students }})</option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">SUBDOMAIN (for schoolwala.com)</label>
                            <div class="input-group">
                                <input type="text" name="subdomain" class="form-control text-end" placeholder="e.g. pathshala" required>
                                <span class="input-group-text">.schoolwala.com</span>
                            </div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">CUSTOM DOMAIN (Optional)</label>
                            <input type="text" name="custom_domain" class="form-control" placeholder="e.g. pathshala.com">
                            <div class="form-text text-muted small">CNAME should point to schoolwala.com</div>
                        </div>
                        <div class="col-md-6">
                            <label class="form-label text-muted small fw-bold">BRANDING THEME COLOR</label>
                            <div class="d-flex align-items-center">
                                <input type="color" name="theme_color" class="form-control form-control-color me-3" style="width: 50px;" value="#4e73df" title="Choose branding color">
                                <span class="text-muted small">Choose the primary color for their portal.</span>
                            </div>
                        </div>
                    </div>

                    <div class="alert alert-info mt-4 mb-0 border-0 shadow-sm d-flex align-items-center">
                        <i class="fa-solid fa-circle-info fs-4 me-3 text-info"></i>
                        <div>
                            <strong>Dynamic Installation Pipeline:</strong> Saving this form will automatically create a separate MySQL database, execute tenant migrations, seed default roles and settings, inject the school ID, and deploy a default branch and admin credentials.
                        </div>
                    </div>

                </div>
                <div class="modal-footer p-3 bg-light border-top-0">
                    <button type="button" class="btn btn-outline-secondary px-4" data-bs-dismiss="modal">Cancel</button>
                    <button type="submit" class="btn btn-gradient px-4"><i class="fa-solid fa-gears me-2"></i>Run Pipeline & Install</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
