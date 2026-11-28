@extends('layouts.master')

@section('content')
    <!-- Breadcrumb & Status Bar -->
    <div class="erp-breadcrumb-bar">
        <div class="d-flex align-items-center gap-2 text-secondary" style="font-size: 12.5px;">
            <a href="javascript:history.back()" class="erp-back-btn" title="Back">
                <i class="bi bi-chevron-left"></i>
            </a>
            <span>&raquo; Overview &raquo; <strong class="text-dark">Master Dashboard</strong></span>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="erp-pill-db">Master DB: Isolated</span>
            <span class="badge bg-white text-secondary border" style="font-size: 11px; border-color: #e2e8f0 !important;">
                Role: Super Admin
            </span>
        </div>
    </div>

    <!-- Welcome Hero Card -->
    <div class="erp-hero-card">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
                    <span class="badge bg-info-subtle text-info border border-info-subtle" style="font-size: 11px;">
                        <i class="bi bi-hdd-network-fill me-1"></i>SchoolWala SaaS
                    </span>
                    <span class="badge bg-light text-secondary border" style="font-size: 11px;">MASTER-CONTROL</span>
                    <span class="text-muted" style="font-size: 11.5px;">
                        <i class="bi bi-calendar3 me-1"></i>{{ now()->format('D, d M, Y') }}
                    </span>
                </div>
                <h3 class="fw-bold text-dark mb-1" style="font-size: 21px; letter-spacing: -0.02em;">
                    Welcome back, {{ session('super_admin_name', 'Super Admin') }}
                </h3>
                <p class="text-secondary mb-0" style="font-size: 12.5px;">
                    Live SaaS operations across <strong>{{ $totalSchools }} registered {{ $totalSchools == 1 ? 'school' : 'schools' }}</strong>
                    &bull; Annual revenue <strong>₹{{ number_format($totalRevenue, 2) }}</strong>
                    &bull; {{ $schools->where('status', 'active')->count() }} active subscriptions
                </p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                <a href="#schools-section" class="btn btn-erp-outline text-decoration-none">
                    <i class="bi bi-buildings"></i>
                    <span>All Schools</span>
                </a>
                <button class="btn btn-erp-cyan" data-bs-toggle="modal" data-bs-target="#createSchoolModal">
                    <i class="bi bi-plus-lg"></i>
                    <span>Register New School</span>
                </button>
            </div>
        </div>
    </div>

    <!-- Top 4 KPI Cards -->
    <div class="row g-3 mb-3">
        <div class="col-md-6 col-xl-3">
            <div class="erp-kpi-card d-flex flex-column justify-content-between">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="erp-kpi-label">TOTAL SCHOOLS</div>
                        <div class="erp-kpi-value">{{ $totalSchools }}</div>
                    </div>
                    <div class="erp-icon-tile" style="background: #ecfeff; color: #0284c7;">
                        <i class="bi bi-buildings"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top" style="border-color: #f1f5f9 !important; font-size: 11px;">
                    <span class="text-secondary">Provisioned tenants</span>
                    <span class="badge bg-info-subtle text-info" style="font-size: 10px;">Multi-DB</span>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="erp-kpi-card d-flex flex-column justify-content-between">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="erp-kpi-label">ACTIVE SUBSCRIPTIONS</div>
                        <div class="erp-kpi-value">{{ $schools->where('status', 'active')->count() }}</div>
                    </div>
                    <div class="erp-icon-tile" style="background: #ecfdf5; color: #059669;">
                        <i class="bi bi-check-circle-fill"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top" style="border-color: #f1f5f9 !important; font-size: 11px;">
                    <span class="text-success fw-semibold">Live portals</span>
                    <span class="text-muted">Auto-synced</span>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="erp-kpi-card d-flex flex-column justify-content-between">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="erp-kpi-label">ANNUAL REVENUE</div>
                        <div class="erp-kpi-value">₹{{ number_format($totalRevenue, 2) }}</div>
                    </div>
                    <div class="erp-icon-tile" style="background: #fffbeb; color: #d97706;">
                        <i class="bi bi-currency-rupee"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top" style="border-color: #f1f5f9 !important; font-size: 11px;">
                    <span class="text-success fw-semibold"><i class="bi bi-arrow-up-short"></i> SaaS Billing</span>
                    <span class="text-muted">{{ $plans->count() }} Plans</span>
                </div>
            </div>
        </div>

        <div class="col-md-6 col-xl-3">
            <div class="erp-kpi-card d-flex flex-column justify-content-between">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="erp-kpi-label">SYSTEM STATUS</div>
                        <div class="erp-kpi-value text-success" style="font-size: 20px;">Healthy</div>
                    </div>
                    <div class="erp-icon-tile" style="background: #eef2ff; color: #4f46e5;">
                        <i class="bi bi-hdd-rack-fill"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top" style="border-color: #f1f5f9 !important; font-size: 11px;">
                    <span class="text-secondary">Pipeline Ready</span>
                    <span class="text-success fw-semibold">99.9% Uptime</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Module Shortcuts -->
    <div class="erp-section-card">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between mb-3 gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-grid-fill text-info"></i>
                <h6 class="fw-bold text-dark mb-0" style="font-size: 13.5px;">Quick Actions &amp; SaaS Shortcuts</h6>
            </div>
            <span class="text-muted" style="font-size: 11px;">One-click tenant provisioning, billing tiers &amp; portal access</span>
        </div>

        <div class="row g-2 row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-5">
            <div class="col">
                <a href="#" class="erp-shortcut-tile" data-bs-toggle="modal" data-bs-target="#createSchoolModal">
                    <div class="erp-icon-tile" style="width:34px;height:34px;background:#ecfeff;color:#0284c7;"><i class="bi bi-plus-circle"></i></div>
                    <div>
                        <div class="erp-shortcut-title">New School</div>
                        <div class="erp-shortcut-sub">Auto DB &amp; portal</div>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="#schools-section" class="erp-shortcut-tile">
                    <div class="erp-icon-tile" style="width:34px;height:34px;background:#eef2ff;color:#4f46e5;"><i class="bi bi-buildings"></i></div>
                    <div>
                        <div class="erp-shortcut-title">All Tenants</div>
                        <div class="erp-shortcut-sub">{{ $totalSchools }} registered</div>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="{{ route('school.login') }}" target="_blank" class="erp-shortcut-tile">
                    <div class="erp-icon-tile" style="width:34px;height:34px;background:#ecfdf5;color:#059669;"><i class="bi bi-box-arrow-up-right"></i></div>
                    <div>
                        <div class="erp-shortcut-title">School Login</div>
                        <div class="erp-shortcut-sub">Open ERP portal</div>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="#schools-section" class="erp-shortcut-tile">
                    <div class="erp-icon-tile" style="width:34px;height:34px;background:#fffbeb;color:#d97706;"><i class="bi bi-layers"></i></div>
                    <div>
                        <div class="erp-shortcut-title">Plans &amp; Tiers</div>
                        <div class="erp-shortcut-sub">{{ $plans->count() }} active plans</div>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="#schools-section" class="erp-shortcut-tile">
                    <div class="erp-icon-tile" style="width:34px;height:34px;background:#f5f3ff;color:#7c3aed;"><i class="bi bi-database-check"></i></div>
                    <div>
                        <div class="erp-shortcut-title">Tenant DBs</div>
                        <div class="erp-shortcut-sub">Isolated schemas</div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Bottom 2/3 + 1/3 Split -->
    <div class="row g-3" id="schools-section">
        <!-- Registered Schools Table -->
        <div class="col-lg-8">
            <div class="erp-section-card p-0 overflow-hidden h-100 mb-0">
                <div class="px-4 py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2" style="border-color: #e2e8f0 !important;">
                    <div>
                        <h6 class="fw-bold text-dark mb-0" style="font-size: 14px;">
                            Registered Schools
                            <span class="badge bg-light text-secondary border ms-1">{{ $totalSchools }}</span>
                        </h6>
                        <div class="text-muted" style="font-size: 11px;">Isolated tenant databases with live student, teacher &amp; fee sync</div>
                    </div>
                    <button class="btn btn-erp-cyan btn-sm" data-bs-toggle="modal" data-bs-target="#createSchoolModal">
                        <i class="bi bi-plus-lg"></i> Add School
                    </button>
                </div>

                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th>SCHOOL DETAILS</th>
                                <th>DOMAINS &amp; DB</th>
                                <th>PLAN</th>
                                <th class="text-center">TENANT STATS</th>
                                <th>STATUS</th>
                                <th class="text-end">ACTION</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($schools as $school)
                                <tr>
                                    <td>
                                        <div class="d-flex align-items-center gap-2">
                                            <div class="rounded-3 d-flex align-items-center justify-content-center fw-bold flex-shrink-0"
                                                 style="width: 36px; height: 36px; background-color: {{ $school->theme_color ?? '#0ea5e9' }}; color: white; font-size: 12px;">
                                                {{ strtoupper(substr($school->school_name, 0, 2)) }}
                                            </div>
                                            <div>
                                                <div class="fw-bold text-dark" style="font-size: 13px;">{{ $school->school_name }}</div>
                                                <div class="text-muted" style="font-size: 11px;">
                                                    <span class="badge bg-light text-secondary border">{{ $school->school_code }}</span>
                                                    {{ $school->owner_name }}
                                                </div>
                                            </div>
                                        </div>
                                    </td>
                                    <td>
                                        <div style="font-size: 12px;">
                                            <a href="http://{{ $school->subdomain }}.localhost:8000" target="_blank" class="text-decoration-none fw-semibold text-info">
                                                {{ $school->subdomain }}.schoolwala.com
                                            </a>
                                        </div>
                                        <code class="text-secondary" style="font-size: 11px;">{{ $school->database_name }}</code>
                                    </td>
                                    <td>
                                        <span class="fw-semibold text-dark" style="font-size: 12px;">{{ $school->plan->name ?? 'No Plan' }}</span>
                                    </td>
                                    <td class="text-center">
                                        <div class="d-flex justify-content-center gap-3" style="font-size: 11px;">
                                            <div><span class="text-muted d-block">Students</span><strong>{{ $school->statistics->students ?? 0 }}</strong></div>
                                            <div><span class="text-muted d-block">Teachers</span><strong>{{ $school->statistics->teachers ?? 0 }}</strong></div>
                                            <div><span class="text-muted d-block">Fees</span><strong class="text-success">₹{{ number_format($school->statistics->fee_collection ?? 0, 0) }}</strong></div>
                                        </div>
                                    </td>
                                    <td>
                                        <span class="badge" style="background: #dcfce7; color: #15803d;">{{ ucfirst($school->status) }}</span>
                                    </td>
                                    <td class="text-end">
                                        <a href="{{ route('school.login') }}?school_code={{ $school->school_code }}" class="btn btn-erp-outline btn-sm text-decoration-none" target="_blank">
                                            <i class="bi bi-box-arrow-up-right"></i> Portal
                                        </a>
                                    </td>
                                </tr>
                            @empty
                                <tr>
                                    <td colspan="6" class="text-center py-5 text-muted">
                                        <i class="bi bi-buildings fs-2 d-block mb-2 text-secondary"></i>
                                        No schools registered yet. Click <strong>Register New School</strong> to provision your first tenant!
                                    </td>
                                </tr>
                            @endforelse
                        </tbody>
                    </table>
                </div>
            </div>
        </div>

        <!-- Right Side Summary Cards -->
        <div class="col-lg-4 d-flex flex-column gap-3">
            <div class="erp-section-card mb-0">
                <div class="d-flex align-items-center justify-content-between mb-2">
                    <h6 class="fw-bold text-dark mb-0" style="font-size: 13.5px;">Subscription Plans</h6>
                    <span class="badge bg-light text-secondary border" style="font-size: 10px;">TIERS</span>
                </div>
                <p class="text-muted mb-3" style="font-size: 11px;">Available SaaS pricing plans for school tenants</p>

                @foreach($plans as $plan)
                <div class="d-flex justify-content-between align-items-center py-2 border-bottom" style="font-size: 12px; border-color: #f1f5f9 !important;">
                    <div>
                        <div class="fw-semibold text-dark">{{ $plan->name }}</div>
                        <div class="text-muted" style="font-size: 10.5px;">Max {{ $plan->max_students }} students &bull; {{ $plan->max_branches }} branches</div>
                    </div>
                    <span class="fw-bold text-info">₹{{ number_format($plan->price, 0) }}/mo</span>
                </div>
                @endforeach
            </div>

            <div class="erp-section-card mb-0 flex-grow-1">
                <h6 class="fw-bold text-dark mb-1" style="font-size: 13.5px;">Platform Readiness</h6>
                <p class="text-muted mb-3" style="font-size: 11px;">SaaS core provisioning &amp; database health</p>

                <div class="d-flex justify-content-between py-2 border-bottom" style="font-size: 12px; border-color: #f1f5f9 !important;">
                    <span class="text-secondary">Tenant Provisioning</span>
                    <span class="fw-semibold text-success">Automated</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom" style="font-size: 12px; border-color: #f1f5f9 !important;">
                    <span class="text-secondary">Master Database</span>
                    <span class="fw-semibold text-dark">{{ config('database.connections.mysql.database') }}</span>
                </div>
                <div class="d-flex justify-content-between pt-2" style="font-size: 12px;">
                    <span class="text-secondary">Active Tenants</span>
                    <span class="fw-bold text-info">{{ $schools->where('status', 'active')->count() }} / {{ $totalSchools }}</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Create School Modal -->
    <div class="modal fade" id="createSchoolModal" tabindex="-1" aria-labelledby="createSchoolModalLabel" aria-hidden="true">
        <div class="modal-dialog modal-lg modal-dialog-centered">
            <div class="modal-content border-0 shadow-lg">
                <div class="modal-header p-4 text-white" style="background: #0f2133;">
                    <h5 class="modal-title fw-bold" id="createSchoolModalLabel"><i class="bi bi-building-add me-2 text-info"></i>Register New School Tenant</h5>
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
                                    <input type="color" name="theme_color" class="form-control form-control-color me-3" style="width: 50px;" value="#0ea5e9" title="Choose branding color">
                                    <span class="text-muted small">Choose the primary color for their portal.</span>
                                </div>
                            </div>
                        </div>

                        <div class="alert alert-info mt-4 mb-0 border-0 shadow-sm d-flex align-items-center">
                            <i class="bi bi-info-circle-fill fs-4 me-3 text-info"></i>
                            <div style="font-size: 12.5px;">
                                <strong>Dynamic Installation Pipeline:</strong> Saving this form will automatically create a separate MySQL database, execute tenant migrations, seed default roles and settings, inject the school ID, and deploy a default branch and admin credentials.
                            </div>
                        </div>
                    </div>
                    <div class="modal-footer p-3 bg-light border-top-0">
                        <button type="button" class="btn btn-erp-outline px-4" data-bs-dismiss="modal">Cancel</button>
                        <button type="submit" class="btn btn-erp-cyan px-4"><i class="bi bi-gear-fill me-1"></i>Run Pipeline &amp; Install</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
@endsection
