@extends('layouts.school')

@section('title', 'ERP Dashboard')

@section('content')
    <!-- Breadcrumb & Status Bar -->
    <div class="erp-breadcrumb-bar">
        <div class="d-flex align-items-center gap-2 text-secondary" style="font-size: 12.5px;">
            <a href="javascript:history.back()" class="erp-back-btn" title="Back">
                <i class="bi bi-chevron-left"></i>
            </a>
            <span>&raquo; Overview &raquo; <strong class="text-dark">ERP Dashboard</strong></span>
        </div>
        <div class="d-flex align-items-center gap-2 flex-wrap">
            <span class="erp-pill-db">Tenant DB: {{ $current_school->database_name ?? 'Isolated' }}</span>
            <span class="badge bg-white text-secondary border" style="font-size: 11px; border-color: #e2e8f0 !important;">
                Session: {{ session('school_academic_session_name', 'Active') }}
            </span>
        </div>
    </div>

    <!-- Welcome Hero Card -->
    <div class="erp-hero-card">
        <div class="d-flex flex-column flex-lg-row align-items-lg-center justify-content-between gap-3">
            <div>
                <div class="d-flex align-items-center gap-2 flex-wrap mb-2">
                    <span class="badge bg-info-subtle text-info border border-info-subtle" style="font-size: 11px;">
                        <i class="bi bi-mortarboard-fill me-1"></i>{{ $current_school->school_name ?? 'School ERP' }}
                    </span>
                    @if(!empty($current_school->school_code))
                        <span class="badge bg-light text-secondary border" style="font-size: 11px;">{{ $current_school->school_code }}</span>
                    @endif
                    <span class="text-muted" style="font-size: 11.5px;">
                        <i class="bi bi-calendar3 me-1"></i>{{ now()->format('D, d M, Y') }}
                    </span>
                </div>
                <h3 class="fw-bold text-dark mb-1" style="font-size: 21px; letter-spacing: -0.02em;">
                    Welcome back, {{ session('school_user_name', 'Administrator') }}
                </h3>
                <p class="text-secondary mb-0" style="font-size: 12.5px;">
                    Live school operations across <strong>{{ $branchesCount ?? 0 }} active {{ ($branchesCount ?? 0) == 1 ? 'branch' : 'branches' }}</strong>
                    &bull; All-time fees <strong>₹{{ number_format($feesCollected ?? 0, 2) }}</strong>
                    &bull; {{ $studentsCount ?? 0 }} students / {{ $teachersCount ?? 0 }} teachers
                </p>
            </div>
            <div class="d-flex align-items-center gap-2 flex-wrap">
                @if(Route::has('school.audit_logs'))
                    <a href="{{ route('school.audit_logs') }}" class="btn btn-erp-outline text-decoration-none">
                        <i class="bi bi-activity"></i>
                        <span>Audit Logs</span>
                    </a>
                @endif
                @if(Route::has('school.students'))
                    <a href="{{ route('school.students') }}" class="btn btn-erp-outline text-decoration-none">
                        <i class="bi bi-plus-lg"></i>
                        <span>Add Student</span>
                    </a>
                @endif
                @if(Route::has('school.fees'))
                    <a href="{{ route('school.fees') }}" class="btn btn-erp-cyan text-decoration-none">
                        <i class="bi bi-cash-stack"></i>
                        <span>Collect Fees</span>
                    </a>
                @endif
            </div>
        </div>
    </div>

    <!-- Top 4 KPI Cards -->
    <div class="row g-3 mb-3">
        <!-- Fees Collected -->
        <div class="col-md-6 col-xl-3">
            <div class="erp-kpi-card d-flex flex-column justify-content-between">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="erp-kpi-label">FEES COLLECTED</div>
                        <div class="erp-kpi-value">₹{{ number_format($feesCollected ?? 0, 2) }}</div>
                    </div>
                    <div class="erp-icon-tile" style="background: #ecfeff; color: #0284c7;">
                        <i class="bi bi-currency-rupee"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top" style="border-color: #f1f5f9 !important; font-size: 11px;">
                    <span class="text-success fw-semibold"><i class="bi bi-arrow-up-short"></i> All-time ledger</span>
                    <span class="text-muted">Verified</span>
                </div>
            </div>
        </div>

        <!-- Total Students -->
        <div class="col-md-6 col-xl-3">
            <div class="erp-kpi-card d-flex flex-column justify-content-between">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="erp-kpi-label">TOTAL STUDENTS</div>
                        <div class="erp-kpi-value">{{ $studentsCount ?? 0 }}</div>
                    </div>
                    <div class="erp-icon-tile" style="background: #eef2ff; color: #4f46e5;">
                        <i class="bi bi-people-fill"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top" style="border-color: #f1f5f9 !important; font-size: 11px;">
                    <span class="text-secondary">Enrolled in session</span>
                    <span class="badge bg-indigo-subtle text-primary" style="background: #eef2ff !important; color: #4f46e5 !important; font-size: 10px;">Active</span>
                </div>
            </div>
        </div>

        <!-- Teachers & Staff -->
        <div class="col-md-6 col-xl-3">
            <div class="erp-kpi-card d-flex flex-column justify-content-between">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="erp-kpi-label">TEACHERS &amp; STAFF</div>
                        <div class="erp-kpi-value">{{ $teachersCount ?? 0 }}</div>
                    </div>
                    <div class="erp-icon-tile" style="background: #ecfdf5; color: #059669;">
                        <i class="bi bi-person-badge-fill"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top" style="border-color: #f1f5f9 !important; font-size: 11px;">
                    <span class="text-success fw-semibold">Active Faculty</span>
                    <span class="text-muted">Payroll Ready</span>
                </div>
            </div>
        </div>

        <!-- Active Branches -->
        <div class="col-md-6 col-xl-3">
            <div class="erp-kpi-card d-flex flex-column justify-content-between">
                <div class="d-flex align-items-start justify-content-between">
                    <div>
                        <div class="erp-kpi-label">ACTIVE BRANCHES</div>
                        <div class="erp-kpi-value">{{ $branchesCount ?? 0 }}</div>
                    </div>
                    <div class="erp-icon-tile" style="background: #fffbeb; color: #d97706;">
                        <i class="bi bi-building-fill"></i>
                    </div>
                </div>
                <div class="d-flex align-items-center justify-content-between mt-2 pt-2 border-top" style="border-color: #f1f5f9 !important; font-size: 11px;">
                    <span class="text-secondary">Campus Network</span>
                    <span class="text-info fw-semibold">Multi-Branch</span>
                </div>
            </div>
        </div>
    </div>

    <!-- Quick Actions & Module Shortcuts -->
    <div class="erp-section-card">
        <div class="d-flex flex-column flex-sm-row align-items-sm-center justify-content-between mb-3 gap-2">
            <div class="d-flex align-items-center gap-2">
                <i class="bi bi-grid-fill text-info"></i>
                <h6 class="fw-bold text-dark mb-0" style="font-size: 13.5px;">Quick Actions &amp; Module Shortcuts</h6>
            </div>
            <span class="text-muted" style="font-size: 11px;">One-click navigation across admissions, fees, attendance &amp; academics</span>
        </div>

        <div class="row g-2 row-cols-1 row-cols-sm-2 row-cols-md-3 row-cols-xl-5">
            <div class="col">
                <a href="{{ Route::has('school.fees') ? route('school.fees') : '#' }}" class="erp-shortcut-tile">
                    <div class="erp-icon-tile" style="width:34px;height:34px;background:#ecfdf5;color:#059669;"><i class="bi bi-cash-coin"></i></div>
                    <div>
                        <div class="erp-shortcut-title">Collect Fee</div>
                        <div class="erp-shortcut-sub">Fee counter &amp; receipts</div>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="{{ Route::has('school.student.new_admission') ? route('school.student.new_admission') : (Route::has('school.students') ? route('school.students') : '#') }}" class="erp-shortcut-tile">
                    <div class="erp-icon-tile" style="width:34px;height:34px;background:#ecfeff;color:#0284c7;"><i class="bi bi-person-plus"></i></div>
                    <div>
                        <div class="erp-shortcut-title">New Admission</div>
                        <div class="erp-shortcut-sub">Enroll new student</div>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="{{ Route::has('school.students') ? route('school.students') : '#' }}" class="erp-shortcut-tile">
                    <div class="erp-icon-tile" style="width:34px;height:34px;background:#eef2ff;color:#4f46e5;"><i class="bi bi-people"></i></div>
                    <div>
                        <div class="erp-shortcut-title">All Students</div>
                        <div class="erp-shortcut-sub">{{ $studentsCount ?? 0 }} enrolled</div>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="{{ Route::has('school.attendance.student') ? route('school.attendance.student') : (Route::has('school.attendance') ? route('school.attendance') : '#') }}" class="erp-shortcut-tile">
                    <div class="erp-icon-tile" style="width:34px;height:34px;background:#f5f3ff;color:#7c3aed;"><i class="bi bi-calendar2-check"></i></div>
                    <div>
                        <div class="erp-shortcut-title">Attendance</div>
                        <div class="erp-shortcut-sub">Daily student roll</div>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="{{ Route::has('school.exams') ? route('school.exams') : '#' }}" class="erp-shortcut-tile">
                    <div class="erp-icon-tile" style="width:34px;height:34px;background:#fef2f2;color:#dc2626;"><i class="bi bi-journal-check"></i></div>
                    <div>
                        <div class="erp-shortcut-title">Exams &amp; Marks</div>
                        <div class="erp-shortcut-sub">Schedules &amp; results</div>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="{{ Route::has('school.teachers') ? route('school.teachers') : '#' }}" class="erp-shortcut-tile">
                    <div class="erp-icon-tile" style="width:34px;height:34px;background:#f0fdf4;color:#16a34a;"><i class="bi bi-person-workspace"></i></div>
                    <div>
                        <div class="erp-shortcut-title">Teachers</div>
                        <div class="erp-shortcut-sub">{{ $teachersCount ?? 0 }} faculty</div>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="{{ Route::has('school.notices') ? route('school.notices') : '#' }}" class="erp-shortcut-tile">
                    <div class="erp-icon-tile" style="width:34px;height:34px;background:#fff7ed;color:#ea580c;"><i class="bi bi-megaphone"></i></div>
                    <div>
                        <div class="erp-shortcut-title">Notice Board</div>
                        <div class="erp-shortcut-sub">{{ collect($notices ?? [])->count() }} circulars</div>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="{{ Route::has('school.homeworks') ? route('school.homeworks') : '#' }}" class="erp-shortcut-tile">
                    <div class="erp-icon-tile" style="width:34px;height:34px;background:#fdf2f8;color:#db2777;"><i class="bi bi-book"></i></div>
                    <div>
                        <div class="erp-shortcut-title">Homework</div>
                        <div class="erp-shortcut-sub">Class assignments</div>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="{{ Route::has('school.branches') ? route('school.branches') : '#' }}" class="erp-shortcut-tile">
                    <div class="erp-icon-tile" style="width:34px;height:34px;background:#f1f5f9;color:#475569;"><i class="bi bi-diagram-3"></i></div>
                    <div>
                        <div class="erp-shortcut-title">Branches</div>
                        <div class="erp-shortcut-sub">{{ $branchesCount ?? 0 }} campuses</div>
                    </div>
                </a>
            </div>
            <div class="col">
                <a href="{{ Route::has('school.settings') ? route('school.settings') : '#' }}" class="erp-shortcut-tile">
                    <div class="erp-icon-tile" style="width:34px;height:34px;background:#fffbeb;color:#d97706;"><i class="bi bi-gear"></i></div>
                    <div>
                        <div class="erp-shortcut-title">Portal Settings</div>
                        <div class="erp-shortcut-sub">Theme &amp; white-label</div>
                    </div>
                </a>
            </div>
        </div>
    </div>

    <!-- Secondary 4-Column Summary Cards -->
    <div class="row g-3 mb-3">
        <div class="col-sm-6 col-xl-3">
            <div class="erp-kpi-card">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-secondary fw-semibold" style="font-size: 12px;">Active Exams</span>
                    <i class="bi bi-file-earmark-text text-danger"></i>
                </div>
                <div class="fw-bold text-dark" style="font-size: 18px;">{{ \App\Models\Exam::count() ?? 0 }}</div>
                <div class="text-muted" style="font-size: 11px;">Scheduled assessments</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="erp-kpi-card">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-secondary fw-semibold" style="font-size: 12px;">Active Notices</span>
                    <i class="bi bi-megaphone text-warning"></i>
                </div>
                <div class="fw-bold text-dark" style="font-size: 18px;">{{ collect($notices ?? [])->count() }}</div>
                <div class="text-muted" style="font-size: 11px;">Published announcements</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="erp-kpi-card">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-secondary fw-semibold" style="font-size: 12px;">Academic Session</span>
                    <i class="bi bi-calendar-range text-info"></i>
                </div>
                <div class="fw-bold text-dark" style="font-size: 16px;">{{ session('school_academic_session_name', 'Current') }}</div>
                <div class="text-muted" style="font-size: 11px;">Active calendar year</div>
            </div>
        </div>
        <div class="col-sm-6 col-xl-3">
            <div class="erp-kpi-card">
                <div class="d-flex justify-content-between align-items-center mb-1">
                    <span class="text-secondary fw-semibold" style="font-size: 12px;">System Status</span>
                    <i class="bi bi-shield-check text-success"></i>
                </div>
                <div class="fw-bold text-success" style="font-size: 18px;">Healthy</div>
                <div class="text-muted" style="font-size: 11px;">Tenant DB connected</div>
            </div>
        </div>
    </div>

    <!-- Bottom 2/3 + 1/3 Layout -->
    <div class="row g-3">
        <!-- Recent Fee Collections Table -->
        <div class="col-lg-8">
            <div class="erp-section-card p-0 overflow-hidden h-100 mb-0">
                <div class="px-4 py-3 border-bottom d-flex flex-wrap align-items-center justify-content-between gap-2" style="border-color: #e2e8f0 !important;">
                    <div>
                        <h6 class="fw-bold text-dark mb-0" style="font-size: 14px;">
                            Recent Fee Collections
                            <span class="badge bg-light text-secondary border ms-1">{{ collect($recentCollections ?? [])->count() }}</span>
                        </h6>
                        <div class="text-muted" style="font-size: 11px;">Live fee transactions with instant receipt tracking</div>
                    </div>
                    <div class="d-flex align-items-center gap-2">
                        @if(Route::has('school.fees'))
                            <a href="{{ route('school.fees') }}" class="text-info fw-semibold text-decoration-none" style="font-size: 12px;">
                                View All <i class="bi bi-arrow-up-right"></i>
                            </a>
                        @endif
                    </div>
                </div>
                <div class="table-responsive">
                    <table class="table table-modern align-middle mb-0">
                        <thead>
                            <tr>
                                <th>RECEIPT #</th>
                                <th>STUDENT</th>
                                <th>DATE</th>
                                <th>AMOUNT</th>
                                <th class="text-end">STATUS</th>
                            </tr>
                        </thead>
                        <tbody>
                            @forelse($recentCollections ?? [] as $collection)
                            <tr>
                                <td class="fw-bold text-dark">#{{ str_pad($collection->id, 5, '0', STR_PAD_LEFT) }}</td>
                                <td>{{ $collection->student->name ?? 'Unknown' }}</td>
                                <td class="text-secondary">{{ $collection->created_at->format('d M, Y H:i') }}</td>
                                <td class="fw-bold text-success">+₹{{ number_format($collection->amount, 2) }}</td>
                                <td class="text-end">
                                    <span class="badge" style="background: #dcfce7; color: #15803d;">Paid</span>
                                </td>
                            </tr>
                            @empty
                            <tr>
                                <td colspan="5" class="text-center py-4 text-muted">
                                    No recent fee collections found.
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
                    <h6 class="fw-bold text-dark mb-0" style="font-size: 13.5px;">Campus Capacity Share</h6>
                    <span class="badge bg-light text-secondary border" style="font-size: 10px;">LIVE</span>
                </div>
                <p class="text-muted mb-3" style="font-size: 11px;">Student &amp; faculty distribution across active branches</p>

                <div class="mb-2 d-flex justify-content-between" style="font-size: 12px;">
                    <span class="fw-semibold text-dark">Enrolled Students</span>
                    <span class="fw-bold text-dark">{{ $studentsCount ?? 0 }}</span>
                </div>
                <div class="progress mb-3" style="height: 7px; border-radius: 99px; background: #e2e8f0;">
                    <div class="progress-bar" style="width: 100%; background: #0ea5e9; border-radius: 99px;"></div>
                </div>

                <div class="d-flex justify-content-between text-secondary" style="font-size: 11.5px;">
                    <span>Teachers: <strong class="text-dark">{{ $teachersCount ?? 0 }}</strong></span>
                    <span>Branches: <strong class="text-dark">{{ $branchesCount ?? 0 }}</strong></span>
                </div>
            </div>

            <div class="erp-section-card mb-0 flex-grow-1">
                <h6 class="fw-bold text-dark mb-1" style="font-size: 13.5px;">Today's School Readiness</h6>
                <p class="text-muted mb-3" style="font-size: 11px;">Live portal status &amp; active configuration</p>

                <div class="d-flex justify-content-between py-2 border-bottom" style="font-size: 12px; border-color: #f1f5f9 !important;">
                    <span class="text-secondary">Portal Mode</span>
                    <span class="fw-semibold text-success">Active</span>
                </div>
                <div class="d-flex justify-content-between py-2 border-bottom" style="font-size: 12px; border-color: #f1f5f9 !important;">
                    <span class="text-secondary">User Role</span>
                    <span class="fw-semibold text-dark">{{ session('school_user_role', 'Admin') }}</span>
                </div>
                <div class="d-flex justify-content-between pt-2" style="font-size: 12px;">
                    <span class="text-secondary">Fee Ledger</span>
                    <span class="fw-bold text-info">₹{{ number_format($feesCollected ?? 0, 2) }}</span>
                </div>
            </div>
        </div>
    </div>
@endsection
