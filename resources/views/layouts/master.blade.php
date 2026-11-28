<!DOCTYPE html>
<html lang="en" data-theme="light">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SchoolWala.com | Super Admin Master Panel</title>
    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Bootstrap Icons (Local) -->
    <link href="{{ asset('assets/css/bootstrap-icons.css') }}" rel="stylesheet">
    <!-- FontAwesome for Icons -->
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" rel="stylesheet">
    <!-- Shared SaaS ERP Design System -->
    <link href="{{ asset('assets/css/admin-modern.css') }}" rel="stylesheet">
    @yield('styles')
</head>
<body>
    <div class="app-wrapper">
        <!-- Dark Navy SaaS Sidebar -->
        <div class="sidebar">
            <div class="sidebar-brand-card">
                <div class="sidebar-brand-icon">
                    <i class="bi bi-hdd-network-fill"></i>
                </div>
                <div class="sidebar-brand-meta">
                    <div class="sidebar-brand-title">SchoolWala</div>
                    <div class="sidebar-brand-sub">ID: SAAS-MASTER</div>
                </div>
            </div>

            <div class="sidebar-menu">
                <div class="menu-category">OVERVIEW</div>
                <a href="{{ route('master.dashboard') }}" class="menu-item {{ Route::is('master.dashboard') ? 'active' : '' }}">
                    <i class="bi bi-grid-1x2-fill"></i>
                    <span>Master Dashboard</span>
                </a>
                <a href="#schools-section" class="menu-item">
                    <i class="bi bi-graph-up-arrow"></i>
                    <span>Revenue &amp; P&amp;L</span>
                </a>

                <div class="menu-category">SAAS MODULES</div>
                <a href="#masterSchoolsSubmenu" data-bs-toggle="collapse" class="menu-item d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-buildings"></i>
                        <span>Schools &amp; Tenants</span>
                    </div>
                    <i class="bi bi-chevron-down"></i>
                </a>
                <div class="collapse" id="masterSchoolsSubmenu">
                    <div>
                        <a href="{{ route('master.dashboard') }}#schools-section" class="menu-item">
                            <i class="bi bi-dash"></i>
                            <span>All Schools</span>
                        </a>
                        <a href="#" class="menu-item" data-bs-toggle="modal" data-bs-target="#createSchoolModal">
                            <i class="bi bi-dash"></i>
                            <span>Register New School</span>
                        </a>
                    </div>
                </div>

                <a href="#masterBillingSubmenu" data-bs-toggle="collapse" class="menu-item d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-credit-card-2-front"></i>
                        <span>Billing &amp; Plans</span>
                    </div>
                    <i class="bi bi-chevron-down"></i>
                </a>
                <div class="collapse" id="masterBillingSubmenu">
                    <div>
                        <a href="{{ route('master.dashboard') }}" class="menu-item">
                            <i class="bi bi-dash"></i>
                            <span>Subscription Tiers</span>
                        </a>
                        <a href="{{ route('master.dashboard') }}" class="menu-item">
                            <i class="bi bi-dash"></i>
                            <span>Invoices &amp; Ledger</span>
                        </a>
                    </div>
                </div>

                <a href="#masterDomainsSubmenu" data-bs-toggle="collapse" class="menu-item d-flex justify-content-between align-items-center">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-globe2"></i>
                        <span>Domains &amp; DBs</span>
                    </div>
                    <i class="bi bi-chevron-down"></i>
                </a>
                <div class="collapse" id="masterDomainsSubmenu">
                    <div>
                        <a href="{{ route('master.dashboard') }}#schools-section" class="menu-item">
                            <i class="bi bi-dash"></i>
                            <span>Tenant Databases</span>
                        </a>
                        <a href="{{ route('master.dashboard') }}#schools-section" class="menu-item">
                            <i class="bi bi-dash"></i>
                            <span>Custom Domains</span>
                        </a>
                    </div>
                </div>

                <div class="menu-category">SYSTEM &amp; CONFIG</div>
                <a href="{{ route('master.dashboard') }}" class="menu-item">
                    <i class="bi bi-shield-check"></i>
                    <span>System Health</span>
                </a>
                <a href="{{ route('master.dashboard') }}" class="menu-item">
                    <i class="bi bi-gear"></i>
                    <span>Master Settings</span>
                </a>
            </div>

            <div class="p-3 border-top" style="border-color: rgba(255,255,255,0.08) !important;">
                <form action="{{ route('master.logout') }}" method="POST">
                    @csrf
                    <button type="submit" class="btn btn-sm w-100 d-flex align-items-center justify-content-center gap-2 text-light" style="background: rgba(255,255,255,0.08); border: 1px solid rgba(255,255,255,0.12);">
                        <i class="bi bi-box-arrow-right"></i>
                        <span>Logout</span>
                    </button>
                </form>
            </div>
        </div>

        <!-- Main Wrapper -->
        <div class="main-wrapper">
            <!-- Top Navbar -->
            <nav class="navbar-modern">
                <div class="d-flex align-items-center gap-2 flex-wrap">
                    <button class="btn btn-link text-secondary p-1 me-1 border-0" id="sidebar-toggle" style="box-shadow: none;" title="Toggle Sidebar">
                        <i class="bi bi-layout-sidebar fs-5"></i>
                    </button>
                    <div class="d-flex align-items-center gap-2">
                        <span class="fw-bold text-dark" style="font-size: 14px;">SchoolWala Master</span>
                        <span class="erp-pill-id d-none d-md-inline-block">SAAS-CORE</span>
                        <span class="erp-pill-db d-none d-lg-inline-flex">Master DB: Connected</span>
                    </div>
                </div>

                <div class="d-flex align-items-center gap-2 gap-md-3">
                    <button class="btn btn-erp-emerald d-none d-sm-inline-flex" data-bs-toggle="modal" data-bs-target="#createSchoolModal">
                        <i class="bi bi-plus-lg"></i>
                        <span>Register School</span>
                    </button>

                    <button class="btn btn-link text-secondary p-1 border-0" id="theme-toggle" title="Toggle Theme" style="box-shadow:none;">
                        <i class="bi bi-moon-stars fs-6"></i>
                    </button>

                    <div class="dropdown">
                        <button class="btn btn-link p-0 border-0 d-flex align-items-center gap-2 text-decoration-none" type="button" data-bs-toggle="dropdown" aria-expanded="false" style="box-shadow: none;">
                            <div class="d-flex align-items-center justify-content-center text-white fw-bold shadow-sm"
                                 style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#0ea5e9,#0284c7);font-size:12px;">
                                SA
                            </div>
                            <i class="bi bi-chevron-down text-muted d-none d-sm-inline" style="font-size:10px;"></i>
                        </button>
                        <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 mt-2 py-2" style="width:210px;font-size:13px;">
                            <li class="px-3 py-2 border-bottom">
                                <div class="fw-bold text-dark">{{ session('super_admin_name', 'Super Admin') }}</div>
                                <div class="text-muted small" style="font-size:11px;">SaaS Master Administrator</div>
                            </li>
                            <li>
                                <form action="{{ route('master.logout') }}" method="POST">
                                    @csrf
                                    <button type="submit" class="dropdown-item text-danger py-2 w-100 border-0 bg-transparent text-start">
                                        <i class="bi bi-power me-2"></i> Log out
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </div>
                </div>
            </nav>

            <!-- Page Content -->
            <div class="page-container flex-grow-1">
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3" role="alert">
                        <i class="bi bi-check-circle-fill me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @if($errors->has('error'))
                    <div class="alert alert-danger alert-dismissible fade show border-0 shadow-sm rounded-3 mb-3" role="alert">
                        <i class="bi bi-exclamation-triangle-fill me-2"></i>{{ $errors->first('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                    </div>
                @endif

                @yield('content')
            </div>

            <footer class="py-3 px-4 bg-white border-top text-center text-muted small mt-auto">
                <div>&copy; {{ date('Y') }} SchoolWala SaaS Master Portal. All rights reserved.</div>
            </footer>
        </div>
    </div>

    <!-- Bootstrap 5 Bundle JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="{{ asset('assets/js/admin-modern.js') }}"></script>
    @yield('scripts')
</body>
</html>
