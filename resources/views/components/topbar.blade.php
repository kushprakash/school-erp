<nav class="navbar-modern">
    <!-- Left: Sidebar Toggle, School Name & Tenant DB Badges -->
    <div class="d-flex align-items-center gap-2 flex-wrap">
        <button class="btn btn-link text-secondary p-1 me-1 border-0" id="sidebar-toggle" style="box-shadow: none;" title="Toggle Sidebar">
            <i class="bi bi-layout-sidebar fs-5"></i>
        </button>

        <div class="d-flex align-items-center gap-2">
            <span class="fw-bold text-dark" style="font-size: 14px;">{{ $current_school->school_name ?? ($page_title ?? View::getSection('title') ?? 'School ERP') }}</span>
            @if(!empty($current_school->school_code))
                <span class="erp-pill-id d-none d-md-inline-block">{{ $current_school->school_code }}</span>
            @endif
            <span class="erp-pill-db d-none d-lg-inline-flex">
                Tenant DB: {{ $current_school->database_name ?? 'Isolated' }}
            </span>
        </div>
    </div>

    <!-- Right Section -->
    <div class="d-flex align-items-center gap-2 gap-md-3">

        @if(Route::has('school.fees') && session('school_user_role') !== 'Student')
        <a href="{{ route('school.fees') }}" class="btn btn-erp-emerald d-none d-sm-inline-flex text-decoration-none">
            <i class="bi bi-cash-coin"></i>
            <span>Fee Counter</span>
        </a>
        @endif

        {{-- ══ ACADEMIC SESSION SWITCHER ══ --}}
        @php
            $currentSessionId   = session('school_academic_session_id');
            $currentSessionName = session('school_academic_session_name', 'No Session');
            $branchId           = session('school_user_branch_id');
            $userRole           = session('school_user_role', '');

            $canSwitch = in_array($userRole, ['Admin', 'Super Admin', 'School Admin', 'Principal']);

            $allSessions = \App\Models\AcademicSession::where(function($q) use ($branchId) {
                $q->where('branch_id', $branchId)->orWhereNull('branch_id');
            })->where('status', 'active')->orderBy('start_date', 'desc')->get();
        @endphp

        <div class="dropdown">
            <button class="btn btn-sm d-flex align-items-center gap-2 border rounded-pill px-3 py-1"
                    style="background:#f8fafc; border-color:#e2e8f0 !important; font-size:12px;"
                    type="button"
                    @if($canSwitch && $allSessions->count() > 1) data-bs-toggle="dropdown" @endif
                    aria-expanded="false">
                <i class="bi bi-calendar2-check text-info" style="font-size:12px;"></i>
                <span class="fw-semibold text-dark">{{ $currentSessionName }}</span>
                @if($canSwitch && $allSessions->count() > 1)
                    <i class="bi bi-chevron-down text-muted" style="font-size:10px;"></i>
                @endif
            </button>

            @if($canSwitch && $allSessions->count() > 1)
            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 mt-2 py-1" style="min-width:220px;font-size:13px;">
                <li class="px-3 py-2 border-bottom">
                    <div class="text-muted fw-bold" style="font-size:10px;text-transform:uppercase;letter-spacing:.5px;">Switch Academic Session</div>
                </li>
                @foreach($allSessions as $sess)
                <li>
                    @if($sess->id == $currentSessionId)
                    <span class="dropdown-item d-flex align-items-center gap-2 py-2 active">
                        <i class="bi bi-check2-circle text-success"></i>
                        {{ $sess->session_name }}
                        @if($sess->is_current)<span class="badge bg-success ms-auto" style="font-size:10px;">Current</span>@endif
                    </span>
                    @else
                    <form action="{{ route('school.switch_session') }}" method="POST" class="d-block">
                        @csrf
                        <input type="hidden" name="session_id" value="{{ $sess->id }}">
                        <button type="submit" class="dropdown-item d-flex align-items-center gap-2 py-2">
                            <i class="bi bi-calendar2 text-muted"></i>
                            {{ $sess->session_name }}
                            @if($sess->is_current)<span class="badge bg-primary ms-auto" style="font-size:10px;">Current</span>@endif
                        </button>
                    </form>
                    @endif
                </li>
                @endforeach
            </ul>
            @endif
        </div>

        <!-- Theme Toggle -->
        <button class="btn btn-link text-secondary p-1 border-0" id="theme-toggle" title="Toggle Theme" style="box-shadow:none;">
            <i class="bi bi-moon-stars fs-6"></i>
        </button>

        {{-- ══ USER PROFILE DROPDOWN ══ --}}
        @php
            $loggedInUser = \App\Models\User::find(session('school_user_id'));
        @endphp
        <div class="dropdown">
            <button class="btn btn-link p-0 border-0 d-flex align-items-center gap-2 text-decoration-none"
                    type="button" data-bs-toggle="dropdown" aria-expanded="false" style="box-shadow: none;">
                <div class="d-flex align-items-center justify-content-center text-white fw-bold shadow-sm overflow-hidden"
                     style="width:32px;height:32px;border-radius:50%;background:linear-gradient(135deg,#0ea5e9,#0284c7);font-size:12px;">
                    @if($loggedInUser && $loggedInUser->photo)
                        <img src="{{ asset($loggedInUser->photo) }}" style="width: 100%; height: 100%; object-fit: cover;">
                    @else
                        {{ session('school_user_role') === 'Super Admin' ? 'SA' : (session('school_user_role') === 'Staff' ? 'ST' : 'AD') }}
                    @endif
                </div>
                <i class="bi bi-chevron-down text-muted d-none d-sm-inline" style="font-size:10px;"></i>
            </button>

            <ul class="dropdown-menu dropdown-menu-end border-0 shadow-lg rounded-3 mt-2 py-2" style="width:220px;font-size:13px;">
                <li class="px-3 py-2 border-bottom">
                    <div class="fw-bold text-dark">{{ session('school_user_name', 'User Account') }}</div>
                    <div class="text-muted small" style="font-size:11px;">{{ session('school_user_role', 'Administrator') }}</div>
                </li>
                <li>
                    <a class="dropdown-item py-2" href="{{ route('school.profile') }}">
                        <i class="bi bi-person text-muted me-2"></i> My Profile
                    </a>
                </li>
                <li>
                    <a class="dropdown-item py-2" href="{{ route('school.settings') }}">
                        <i class="bi bi-gear text-muted me-2"></i> Portal Settings
                    </a>
                </li>
                <li><hr class="dropdown-divider"></li>
                <li>
                    <form action="{{ route('school.logout') }}" method="POST">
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
