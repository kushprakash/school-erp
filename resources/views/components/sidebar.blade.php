<div class="sidebar">
    <!-- Centered Brand Logo & Title -->
    <div class="sidebar-brand-section text-center">
        <div class="sidebar-logo-container mx-auto mt-3" style="width: 65px; height: 65px; border-radius: 8px; overflow: hidden; background-color: white; padding: 4px;">
            <img src="{{ !empty($current_school->logo) ? asset($current_school->logo) : 'https://cdn-icons-png.flaticon.com/512/3364/3364134.png' }}" alt="Logo" class="img-fluid" style="width: 100%; height: 100%; object-fit: contain;">
        </div>
        <div style="font-size: 13px; color: #94A3B8; font-weight: 500;" class="mt-2">
            <h5 style="color: white;">{{ $current_school->school_name ?? 'None Government Organization' }}</h5>
            <p style="font-size: 12px; color: #94A3B8;font-weight: 400;">School Code - {{ $current_school->school_code ?? '' }}</p>
        </div>
    </div>

    <!-- Scrollable Navigation menu categories (Matches Image groups) -->
    <div class="sidebar-menu">
        <!-- Dashboard Link -->
        <a href="{{ route('school.dashboard') }}" class="menu-item {{ Route::is('school.dashboard') ? 'active' : '' }}">
            <i class="bi bi-speedometer2"></i>
            <span>Dashboard</span>
        </a>

        @if(session('school_user_role') === 'Student')
        <!-- Category: STUDENT PORTAL -->
        <div class="menu-category">STUDENT PORTAL</div>
        <a href="{{ route('school.video.my_videos') }}" class="menu-item {{ Route::is('school.video.my_videos') ? 'active' : '' }}">
            <i class="bi bi-play-btn"></i>
            <span>My Video Classes</span>
        </a>
        <a href="{{ route('school.live.index') }}" class="menu-item {{ Route::is('school.live.index') || Route::is('school.live.join') ? 'active' : '' }}">
            <i class="bi bi-camera-video"></i>
            <span>Join Live Classes</span>
        </a>
        <a href="{{ route('school.live.recordings') }}" class="menu-item {{ Route::is('school.live.recordings') ? 'active' : '' }}">
            <i class="bi bi-film"></i>
            <span>Recorded Live Classes</span>
        </a>
        <a href="{{ route('school.question.index') }}" class="menu-item {{ Route::is('school.question.index') || Route::is('school.question.show') ? 'active' : '' }}">
            <i class="bi bi-patch-question"></i>
            <span>Question Desk (Doubts)</span>
        </a>
        
        <!-- Student CBT Dropdown -->
        <a href="#studentCbtSubmenu" data-bs-toggle="collapse" class="menu-item d-flex justify-content-between align-items-center {{ Route::is('school.online_test.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-laptop"></i>
                <span>Online Test / CBT</span>
            </div>
            <i class="bi bi-chevron-down" style="margin-right: 0; width: auto; font-size: 12px;"></i>
        </a>
        <div class="collapse {{ Route::is('school.online_test.*') ? 'show' : '' }}" id="studentCbtSubmenu">
            <div class="ms-3 border-start border-secondary ps-2 mb-2 mt-1">
                <a href="{{ route('school.online_test.series') }}" class="menu-item {{ Route::is('school.online_test.series') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Test Series</span>
                </a>
                <a href="{{ route('school.online_test.mock') }}" class="menu-item {{ Route::is('school.online_test.mock') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Mock Test</span>
                </a>
                <a href="{{ route('school.online_test.exam') }}" class="menu-item {{ Route::is('school.online_test.exam') || Route::is('school.online_test.exam.take') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Online Exam</span>
                </a>
                <a href="{{ route('school.online_test.results') }}" class="menu-item {{ Route::is('school.online_test.results') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Result Analysis</span>
                </a>
            </div>
        </div>

        <a href="{{ route('school.student.my_results') }}" class="menu-item {{ Route::is('school.student.my_results') ? 'active' : '' }}">
            <i class="bi bi-award"></i>
            <span>My Annual Results</span>
        </a>
        @else

        <!-- Category: ORGANIZATION -->
        <div class="menu-category">ORGANIZATION</div>
        
        <!-- Admin Access Dropdown -->
        <a href="#adminAccessSubmenu" data-bs-toggle="collapse" class="menu-item d-flex justify-content-between align-items-center {{ Route::is('school.branches', 'school.academic_sessions', 'school.audit_logs', 'school.roles', 'school.role_permissions', 'school.users', 'school.user_roles', 'school.settings') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-shield-lock"></i>
                <span>Admin Access</span>
            </div>
            <i class="bi bi-chevron-down" style="margin-right: 0; width: auto; font-size: 12px;"></i>
        </a>
        <div class="collapse {{ Route::is('school.branches', 'school.academic_sessions', 'school.audit_logs', 'school.roles', 'school.role_permissions', 'school.users', 'school.user_roles', 'school.settings') ? 'show' : '' }}" id="adminAccessSubmenu">
            <div class="ms-3 border-start border-secondary ps-2 mb-2 mt-1">
                <a href="{{ route('school.branches') }}" class="menu-item {{ Route::is('school.branches') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Branch Management</span>
                </a>
                <a href="{{ route('school.academic_sessions') }}" class="menu-item {{ Route::is('school.academic_sessions') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Academic Sessions</span>
                </a>
                <a href="{{ route('school.audit_logs') }}" class="menu-item {{ Route::is('school.audit_logs') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>System Audit Logs</span>
                </a>
                <a href="{{ route('school.roles') }}" class="menu-item {{ Route::is('school.roles') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Role Management</span>
                </a>
                <a href="{{ route('school.role_permissions') }}" class="menu-item {{ Route::is('school.role_permissions') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Role Permissions</span>
                </a>
                <a href="{{ route('school.users') }}" class="menu-item {{ Route::is('school.users') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>User Management</span>
                </a>
                <a href="{{ route('school.user_roles') }}" class="menu-item {{ Route::is('school.user_roles') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>User Role Mapping</span>
                </a>
                <a href="{{ route('school.settings') }}" class="menu-item {{ Route::is('school.settings') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Portal Settings</span>
                </a>
            </div>
        </div>

        
        <!-- Front Office Dropdown -->
        <a href="#frontOfficeSubmenu" data-bs-toggle="collapse" class="menu-item d-flex justify-content-between align-items-center {{ Route::is('school.front_office.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-building"></i>
                <span>Front Office</span>
            </div>
            <i class="bi bi-chevron-down" style="margin-right: 0; width: auto; font-size: 12px;"></i>
        </a>
        <div class="collapse {{ Route::is('school.front_office.*') ? 'show' : '' }}" id="frontOfficeSubmenu">
            <div class="ms-3 border-start border-secondary ps-2 mb-2 mt-1">
                <a href="{{ route('school.front_office.enquiries') }}" class="menu-item {{ Route::is('school.front_office.enquiries') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Enquiry</span>
                </a>
                <a href="{{ route('school.front_office.followups') }}" class="menu-item {{ Route::is('school.front_office.followups') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Follow Up</span>
                </a>
                <a href="{{ route('school.front_office.visitors') }}" class="menu-item {{ Route::is('school.front_office.visitors') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Visitor Book</span>
                </a>
                <a href="{{ route('school.front_office.call_logs') }}" class="menu-item {{ Route::is('school.front_office.call_logs') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Call Log</span>
                </a>
                <a href="{{ route('school.front_office.complaints') }}" class="menu-item {{ Route::is('school.front_office.complaints') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Complaint Register</span>
                </a>
                <a href="{{ route('school.front_office.postal_receives') }}" class="menu-item {{ Route::is('school.front_office.postal_receives') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Postal Receive</span>
                </a>
                <a href="{{ route('school.front_office.postal_dispatches') }}" class="menu-item {{ Route::is('school.front_office.postal_dispatches') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Postal Dispatch</span>
                </a>
                <a href="{{ route('school.front_office.gate_passes') }}" class="menu-item {{ Route::is('school.front_office.gate_passes') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Gate Pass</span>
                </a>
                <a href="{{ route('school.front_office.reports') }}" class="menu-item {{ Route::is('school.front_office.reports') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Reports</span>
                </a>
                
                <!-- Setup Front Office Dropdown -->
                <a href="#setupFrontOfficeSubmenu" data-bs-toggle="collapse" class="menu-item d-flex justify-content-between align-items-center {{ Route::is('school.front_office.setup.*') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <div class="d-flex align-items-center">
                        <i class="bi bi-gear" style="width: auto; margin-right: 8px;"></i>
                        <span>Setup Front Office</span>
                    </div>
                    <i class="bi bi-chevron-down" style="margin-right: 0; width: auto; font-size: 12px;"></i>
                </a>
                <div class="collapse {{ Route::is('school.front_office.setup.*') ? 'show' : '' }}" id="setupFrontOfficeSubmenu">
                    <div class="ms-3 border-start border-secondary ps-2 mb-2 mt-1">
                        <a href="{{ route('school.front_office.setup.religions') }}" class="menu-item {{ Route::is('school.front_office.setup.religions') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 12px;">
                            <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                            <span>Religions</span>
                        </a>
                        <a href="{{ route('school.front_office.setup.castes') }}" class="menu-item {{ Route::is('school.front_office.setup.castes') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 12px;">
                            <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                            <span>Castes</span>
                        </a>
                        <a href="{{ route('school.front_office.setup.occupations') }}" class="menu-item {{ Route::is('school.front_office.setup.occupations') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 12px;">
                            <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                            <span>Occupations</span>
                        </a>
                    </div>
                </div>

            </div>
        </div>
        <div class="menu-category">ACADEMICS & HR</div>
        
        <!-- Academic Master Dropdown -->
        <a href="#academicMasterSubmenu" data-bs-toggle="collapse" class="menu-item d-flex justify-content-between align-items-center {{ Route::is('school.academic.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-journal-bookmark"></i>
                <span>Academic Master</span>
            </div>
            <i class="bi bi-chevron-down" style="margin-right: 0; width: auto; font-size: 12px;"></i>
        </a>
        <div class="collapse {{ Route::is('school.academic.*') ? 'show' : '' }}" id="academicMasterSubmenu">
            <div class="ms-3 border-start border-secondary ps-2 mb-2 mt-1">
                <a href="{{ route('school.academic.classes') }}" class="menu-item {{ Route::is('school.academic.classes') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Class Master</span>
                </a>
                <a href="{{ route('school.academic.sections') }}" class="menu-item {{ Route::is('school.academic.sections') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Section Master</span>
                </a>
                <a href="{{ route('school.academic.subjects') }}" class="menu-item {{ Route::is('school.academic.subjects') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Subject Master</span>
                </a>
                <a href="{{ route('school.academic.houses') }}" class="menu-item {{ Route::is('school.academic.houses') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>House Master</span>
                </a>
                <a href="{{ route('school.academic.periods') }}" class="menu-item {{ Route::is('school.academic.periods') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Period Master</span>
                </a>
                <a href="{{ route('school.academic.class_teachers') }}" class="menu-item {{ Route::is('school.academic.class_teachers') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Class Teacher Assign</span>
                </a>
                <a href="{{ route('school.academic.subject_assignments') }}" class="menu-item {{ Route::is('school.academic.subject_assignments') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Subject Assign</span>
                </a>
                <a href="{{ route('school.academic.timetables') }}" class="menu-item {{ Route::is('school.academic.timetables') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Timetable Master</span>
                </a>
            </div>
        </div>

        <!-- Student Master Dropdown -->
        <a href="#studentMasterSubmenu" data-bs-toggle="collapse" class="menu-item d-flex justify-content-between align-items-center {{ Route::is('school.student.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-people"></i>
                <span>Student Master</span>
            </div>
            <i class="bi bi-chevron-down" style="margin-right: 0; width: auto; font-size: 12px;"></i>
        </a>
        <div class="collapse {{ Route::is('school.student.*') ? 'show' : '' }}" id="studentMasterSubmenu">
            <div class="ms-3 border-start border-secondary ps-2 mb-2 mt-1">
                <a href="{{ route('school.student.registration') }}" class="menu-item {{ Route::is('school.student.registration') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Registration</span>
                </a>
                <a href="{{ route('school.student.registration_list') }}" class="menu-item {{ Route::is('school.student.registration_list') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Registration List</span>
                </a>
                <a href="{{ route('school.student.new_admission') }}" class="menu-item {{ Route::is('school.student.new_admission') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>New Admission</span>
                </a>
                <a href="{{ route('school.student.existing_admission') }}" class="menu-item {{ Route::is('school.student.existing_admission') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Existing Admission</span>
                </a>
                <a href="{{ route('school.student.list') }}" class="menu-item {{ Route::is('school.student.list') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Student List</span>
                </a>
                <a href="{{ route('school.student.family_management') }}" class="menu-item {{ Route::is('school.student.family_management') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Family Management</span>
                </a>
                <a href="{{ route('school.student.documents') }}" class="menu-item {{ Route::is('school.student.documents') || Route::is('school.student.documents.*') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Student Documents</span>
                </a>
                <a href="{{ route('school.student.manage_roll') }}" class="menu-item {{ Route::is('school.student.manage_roll') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Manage Roll</span>
                </a>
                <a href="{{ route('school.student.section_transfer') }}" class="menu-item {{ Route::is('school.student.section_transfer') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Section Transfer</span>
                </a>
                <a href="{{ route('school.student.class_upgrade') }}" class="menu-item {{ Route::is('school.student.class_upgrade') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Class Upgrade</span>
                </a>
                <a href="{{ route('school.student.status_update', 'dropout') }}" class="menu-item {{ request()->is('school/student/status/dropout') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Student Dropout</span>
                </a>
                <a href="{{ route('school.student.status_update', 'alumni') }}" class="menu-item {{ request()->is('school/student/status/alumni') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Alumni</span>
                </a>
            </div>
        </div>

        <!-- Fee Master Dropdown -->
        <a href="#feeMasterSubmenu" data-bs-toggle="collapse" class="menu-item d-flex justify-content-between align-items-center {{ Route::is('school.fee.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-cash-coin"></i>
                <span>Fee Master</span>
            </div>
            <i class="bi bi-chevron-down" style="margin-right: 0; width: auto; font-size: 12px;"></i>
        </a>
        <div class="collapse {{ Route::is('school.fee.*') ? 'show' : '' }}" id="feeMasterSubmenu">
            <div class="ms-3 border-start border-secondary ps-2 mb-2 mt-1">
                <a href="{{ route('school.fee.types') }}" class="menu-item {{ Route::is('school.fee.types') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Fee Type Master</span>
                </a>
                <a href="{{ route('school.fee.groups') }}" class="menu-item {{ Route::is('school.fee.groups') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Fee Group Master</span>
                </a>
                <a href="{{ route('school.fee.structures') }}" class="menu-item {{ Route::is('school.fee.structures') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Fee Structure Master</span>
                </a>
                <a href="{{ route('school.fee.fine_rules') }}" class="menu-item {{ Route::is('school.fee.fine_rules') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Fine Rules Master</span>
                </a>
                <a href="{{ route('school.fee.assignments') }}" class="menu-item {{ Route::is('school.fee.assignments') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Assign Fees</span>
                </a>
                <a href="{{ route('school.fee.demand_slip') }}" class="menu-item {{ Route::is('school.fee.demand_slip') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Demand Slip</span>
                </a>
                <a href="{{ route('school.fee.collection') }}" class="menu-item {{ Route::is('school.fee.collection') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Fee Collection</span>
                </a>
                
                <div class="menu-divider" style="padding: 10px 15px 5px; font-size: 11px; text-transform: uppercase; color: #a0aec0; font-weight: 600; letter-spacing: 0.5px;">Discounts & Refunds</div>
                
                <a href="{{ route('school.fee.discounts', ['type' => 'scholarship']) }}" class="menu-item {{ request('type') == 'scholarship' ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Scholarship</span>
                </a>
                <a href="{{ route('school.fee.discounts', ['type' => 'student_discount']) }}" class="menu-item {{ request('type') == 'student_discount' ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Student Discount</span>
                </a>
                <a href="{{ route('school.fee.discounts', ['type' => 'sibling_discount']) }}" class="menu-item {{ request('type') == 'sibling_discount' ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Sibling Discount</span>
                </a>
                <a href="{{ route('school.fee.refunds') }}" class="menu-item {{ Route::is('school.fee.refunds') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Refund Management</span>
                </a>
                <a href="{{ route('school.fee.reports') }}" class="menu-item {{ Route::is('school.fee.reports') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Fee Reports</span>
                </a>
            </div>
        </div>

        <!-- Transport Management Dropdown -->
        <a href="#transportManagementSubmenu" data-bs-toggle="collapse" class="menu-item d-flex justify-content-between align-items-center {{ Route::is('school.transport.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-bus-front"></i>
                <span>Transport Master</span>
            </div>
            <i class="bi bi-chevron-down" style="margin-right: 0; width: auto; font-size: 12px;"></i>
        </a>
        <div class="collapse {{ Route::is('school.transport.*') ? 'show' : '' }}" id="transportManagementSubmenu">
            <div class="ms-3 border-start border-secondary ps-2 mb-2 mt-1">
                <a href="{{ route('school.transport.routes') }}" class="menu-item {{ Route::is('school.transport.routes') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Route Master</span>
                </a>
                <a href="{{ route('school.transport.stops') }}" class="menu-item {{ Route::is('school.transport.stops') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Stop Master</span>
                </a>
                <a href="{{ route('school.transport.vehicles') }}" class="menu-item {{ Route::is('school.transport.vehicles') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Vehicle Master</span>
                </a>
                <a href="{{ route('school.transport.drivers') }}" class="menu-item {{ Route::is('school.transport.drivers') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Driver Master</span>
                </a>
                <a href="{{ route('school.transport.fee_structures') }}" class="menu-item {{ Route::is('school.transport.fee_structures') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Route Fee Structure</span>
                </a>
                <a href="{{ route('school.transport.assign') }}" class="menu-item {{ Route::is('school.transport.assign') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Assign Transport</span>
                </a>
                <a href="{{ route('school.transport.gps') }}" class="menu-item {{ Route::is('school.transport.gps') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>GPS Tracking</span>
                </a>
                <a href="{{ route('school.transport.attendance') }}" class="menu-item {{ Route::is('school.transport.attendance') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Transport Attendance</span>
                </a>
                <a href="{{ route('school.transport.reports') }}" class="menu-item {{ Route::is('school.transport.reports') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Transport Reports</span>
                </a>
            </div>
        </div>

        <!-- Hostel Management Dropdown -->
        <a href="#hostelManagementSubmenu" data-bs-toggle="collapse" class="menu-item d-flex justify-content-between align-items-center {{ Route::is('school.hostel.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-house-door"></i>
                <span>Hostel Master</span>
            </div>
            <i class="bi bi-chevron-down" style="margin-right: 0; width: auto; font-size: 12px;"></i>
        </a>
        <div class="collapse {{ Route::is('school.hostel.*') ? 'show' : '' }}" id="hostelManagementSubmenu">
            <div class="ms-3 border-start border-secondary ps-2 mb-2 mt-1">
                <a href="{{ route('school.hostel.hostels') }}" class="menu-item {{ Route::is('school.hostel.hostels') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Hostel Master</span>
                </a>
                <a href="{{ route('school.hostel.blocks') }}" class="menu-item {{ Route::is('school.hostel.blocks') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Block Master</span>
                </a>
                <a href="{{ route('school.hostel.rooms') }}" class="menu-item {{ Route::is('school.hostel.rooms') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Room Master</span>
                </a>
                <a href="{{ route('school.hostel.beds') }}" class="menu-item {{ Route::is('school.hostel.beds') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Bed Master</span>
                </a>
                <a href="{{ route('school.hostel.fee_structures') }}" class="menu-item {{ Route::is('school.hostel.fee_structures') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Hostel Fee Structure</span>
                </a>
                <a href="{{ route('school.hostel.allocations') }}" class="menu-item {{ Route::is('school.hostel.allocations') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Student Allocation</span>
                </a>
                <a href="{{ route('school.hostel.attendance') }}" class="menu-item {{ Route::is('school.hostel.attendance') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Hostel Attendance</span>
                </a>
                <a href="{{ route('school.hostel.visitors') }}" class="menu-item {{ Route::is('school.hostel.visitors') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Visitor Register</span>
                </a>
                <a href="{{ route('school.hostel.reports') }}" class="menu-item {{ Route::is('school.hostel.reports') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Hostel Reports</span>
                </a>
            </div>
        </div>

        <!-- Attendance Master Dropdown -->
        <a href="#attendanceMasterSubmenu" data-bs-toggle="collapse" class="menu-item d-flex justify-content-between align-items-center {{ Route::is('school.attendance.*') || Route::is('school.hr.attendance') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-calendar-check"></i>
                <span>Attendance Master</span>
            </div>
            <i class="bi bi-chevron-down" style="margin-right: 0; width: auto; font-size: 12px;"></i>
        </a>
        <div class="collapse {{ Route::is('school.attendance.*') || Route::is('school.hr.attendance') ? 'show' : '' }}" id="attendanceMasterSubmenu">
            <div class="ms-3 border-start border-secondary ps-2 mb-2 mt-1">
                <a href="{{ route('school.attendance.student') }}" class="menu-item {{ Route::is('school.attendance.student') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Student Attendance</span>
                </a>
                @php
                    $branchId = session('school_user_branch_id') ?? 1;
                    $academicsDept = \App\Models\Department::where('branch_id', $branchId)->where('name', 'Academics')->first();
                    $academicsDeptId = $academicsDept ? $academicsDept->id : '';
                @endphp
                <a href="{{ route('school.hr.attendance', ['department_id' => $academicsDeptId]) }}" class="menu-item {{ Route::is('school.hr.attendance') && request('department_id') == $academicsDeptId ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Teacher Attendance</span>
                </a>
                <a href="{{ route('school.hr.attendance') }}" class="menu-item {{ Route::is('school.hr.attendance') && (!request()->has('department_id') || request('department_id') != $academicsDeptId) ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Staff Attendance</span>
                </a>

                <a href="{{ route('school.hostel.attendance') }}" class="menu-item {{ Route::is('school.hostel.attendance') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Hostel Attendance</span>
                </a>
                <a href="{{ route('school.transport.attendance') }}" class="menu-item {{ Route::is('school.transport.attendance') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Bus Attendance</span>
                </a>
                <a href="{{ route('school.attendance.rfid') }}" class="menu-item {{ Route::is('school.attendance.rfid') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>RFID Attendance</span>
                </a>
                <a href="{{ route('school.attendance.biometric') }}" class="menu-item {{ Route::is('school.attendance.biometric') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Biometric Attendance</span>
                </a>
                <a href="{{ route('school.attendance.reports') }}" class="menu-item {{ Route::is('school.attendance.reports') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Attendance Reports</span>
                </a>
            </div>
        </div>

        <!-- Homework Management Dropdown -->
        <a href="#homeworkManagementSubmenu" data-bs-toggle="collapse" class="menu-item d-flex justify-content-between align-items-center {{ Route::is('school.homework.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-journal-bookmark"></i>
                <span>Homework Master</span>
            </div>
            <i class="bi bi-chevron-down" style="margin-right: 0; width: auto; font-size: 12px;"></i>
        </a>
        <div class="collapse {{ Route::is('school.homework.*') ? 'show' : '' }}" id="homeworkManagementSubmenu">
            <div class="ms-3 border-start border-secondary ps-2 mb-2 mt-1">
                <a href="{{ route('school.homework.master') }}" class="menu-item {{ Route::is('school.homework.master') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Homework Master</span>
                </a>
                <a href="{{ route('school.homework.assign') }}" class="menu-item {{ Route::is('school.homework.assign') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Assign Homework</span>
                </a>
                <a href="{{ route('school.homework.submission') }}" class="menu-item {{ Route::is('school.homework.submission') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Homework Submission</span>
                </a>
                <a href="{{ route('school.homework.review') }}" class="menu-item {{ Route::is('school.homework.review') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Homework Review</span>
                </a>
                <a href="{{ route('school.homework.reports') }}" class="menu-item {{ Route::is('school.homework.reports') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Homework Reports</span>
                </a>
            </div>
        </div>

        <!-- Library Management Dropdown -->
        <a href="#libraryManagementSubmenu" data-bs-toggle="collapse" class="menu-item d-flex justify-content-between align-items-center {{ Route::is('school.library.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-book-half"></i>
                <span>Library Master</span>
            </div>
            <i class="bi bi-chevron-down" style="margin-right: 0; width: auto; font-size: 12px;"></i>
        </a>
        <div class="collapse {{ Route::is('school.library.*') ? 'show' : '' }}" id="libraryManagementSubmenu">
            <div class="ms-3 border-start border-secondary ps-2 mb-2 mt-1">
                <a href="{{ route('school.library.books') }}" class="menu-item {{ Route::is('school.library.books') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Book Master</span>
                </a>
                <a href="{{ route('school.library.issues') }}" class="menu-item {{ Route::is('school.library.issues') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Issue Book</span>
                </a>
                <a href="{{ route('school.library.returns') }}" class="menu-item {{ Route::is('school.library.returns') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Return Book</span>
                </a>
                <a href="{{ route('school.library.fines') }}" class="menu-item {{ Route::is('school.library.fines') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Fine Management</span>
                </a>
                <a href="{{ route('school.library.reports') }}" class="menu-item {{ Route::is('school.library.reports') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Reports</span>
                </a>
            </div>
        </div>

        <!-- Certificate Management Dropdown -->
        <a href="#certificateManagementSubmenu" data-bs-toggle="collapse" class="menu-item d-flex justify-content-between align-items-center {{ Route::is('school.certificates.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-award"></i>
                <span>Certificate Master</span>
            </div>
            <i class="bi bi-chevron-down" style="margin-right: 0; width: auto; font-size: 12px;"></i>
        </a>
        <div class="collapse {{ Route::is('school.certificates.*') ? 'show' : '' }}" id="certificateManagementSubmenu">
            <div class="ms-3 border-start border-secondary ps-2 mb-2 mt-1">
                <a href="{{ route('school.certificates.issue_form', 'bonafide') }}" class="menu-item {{ request()->is('school/certificates/issue/bonafide') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Bonafide Certificate</span>
                </a>
                <a href="{{ route('school.certificates.issue_form', 'character') }}" class="menu-item {{ request()->is('school/certificates/issue/character') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Character Certificate</span>
                </a>
                <a href="{{ route('school.certificates.issue_form', 'transfer') }}" class="menu-item {{ request()->is('school/certificates/issue/transfer') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Transfer Certificate</span>
                </a>
                <a href="{{ route('school.certificates.issue_form', 'migration') }}" class="menu-item {{ request()->is('school/certificates/issue/migration') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Migration Certificate</span>
                </a>
                <a href="{{ route('school.certificates.issue_form', 'custom') }}" class="menu-item {{ request()->is('school/certificates/issue/custom') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Custom Certificate</span>
                </a>
                <a href="{{ route('school.certificates.templates') }}" class="menu-item {{ Route::is('school.certificates.templates') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Template Manager</span>
                </a>
            </div>
        </div>

        <!-- ID Card Management Dropdown -->
        <a href="#idCardManagementSubmenu" data-bs-toggle="collapse" class="menu-item d-flex justify-content-between align-items-center {{ Route::is('school.id_cards.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-person-badge"></i>
                <span>ID Card Master</span>
            </div>
            <i class="bi bi-chevron-down" style="margin-right: 0; width: auto; font-size: 12px;"></i>
        </a>
        <div class="collapse {{ Route::is('school.id_cards.*') ? 'show' : '' }}" id="idCardManagementSubmenu">
            <div class="ms-3 border-start border-secondary ps-2 mb-2 mt-1">
                <a href="{{ route('school.id_cards.settings') }}" class="menu-item {{ Route::is('school.id_cards.settings') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>ID Card Settings</span>
                </a>
                <a href="{{ route('school.id_cards.student') }}" class="menu-item {{ Route::is('school.id_cards.student') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Student ID Card</span>
                </a>
                <a href="{{ route('school.id_cards.staff') }}" class="menu-item {{ Route::is('school.id_cards.staff') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Staff ID Card</span>
                </a>
               
                <a href="{{ route('school.id_cards.bulk') }}" class="menu-item {{ Route::is('school.id_cards.bulk') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Bulk Print Card</span>
                </a>
            </div>
        </div>

        <!-- Video Class Management Dropdown -->
        <a href="#videoManagementSubmenu" data-bs-toggle="collapse" class="menu-item d-flex justify-content-between align-items-center {{ Route::is('school.video.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-play-btn"></i>
                <span>Video Class</span>
            </div>
            <i class="bi bi-chevron-down" style="margin-right: 0; width: auto; font-size: 12px;"></i>
        </a>
        <div class="collapse {{ Route::is('school.video.*') ? 'show' : '' }}" id="videoManagementSubmenu">
            <div class="ms-3 border-start border-secondary ps-2 mb-2 mt-1">
                <a href="{{ route('school.video.category') }}" class="menu-item {{ Route::is('school.video.category') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Video Category</span>
                </a>
                <a href="{{ route('school.video.library') }}" class="menu-item {{ Route::is('school.video.library') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Video Library</span>
                </a>
                <a href="{{ route('school.video.playlist') }}" class="menu-item {{ Route::is('school.video.playlist') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Video Playlist</span>
                </a>
                <a href="{{ route('school.video.assign') }}" class="menu-item {{ Route::is('school.video.assign') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Assign Video</span>
                </a>
                <a href="{{ route('school.video.reports') }}" class="menu-item {{ Route::is('school.video.reports') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Student Watch Reports</span>
                </a>
            </div>
        </div>

        <!-- Live Class Management Dropdown -->
        <a href="#liveClassManagementSubmenu" data-bs-toggle="collapse" class="menu-item d-flex justify-content-between align-items-center {{ Route::is('school.live.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-camera-video"></i>
                <span>Live Class</span>
            </div>
            <i class="bi bi-chevron-down" style="margin-right: 0; width: auto; font-size: 12px;"></i>
        </a>
        <div class="collapse {{ Route::is('school.live.*') ? 'show' : '' }}" id="liveClassManagementSubmenu">
            <div class="ms-3 border-start border-secondary ps-2 mb-2 mt-1">
                <a href="{{ route('school.live.index') }}" class="menu-item {{ Route::is('school.live.index') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Schedule Live Class</span>
                </a>
                <a href="{{ route('school.live.recordings') }}" class="menu-item {{ Route::is('school.live.recordings') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Class Recording</span>
                </a>
                <a href="{{ route('school.live.reports') }}" class="menu-item {{ Route::is('school.live.reports') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Live Class Reports</span>
                </a>
            </div>
        </div>

        <!-- Question Desk Dropdown -->
        <a href="#questionDeskSubmenu" data-bs-toggle="collapse" class="menu-item d-flex justify-content-between align-items-center {{ Route::is('school.question.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-patch-question"></i>
                <span>Question Desk</span>
            </div>
            <i class="bi bi-chevron-down" style="margin-right: 0; width: auto; font-size: 12px;"></i>
        </a>
        <div class="collapse {{ Route::is('school.question.*') ? 'show' : '' }}" id="questionDeskSubmenu">
            <div class="ms-3 border-start border-secondary ps-2 mb-2 mt-1">
                <a href="{{ route('school.question.index') }}" class="menu-item {{ Route::is('school.question.index') || Route::is('school.question.show') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Doubt Board</span>
                </a>
                <a href="{{ route('school.question.category') }}" class="menu-item {{ Route::is('school.question.category') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Doubt Categories</span>
                </a>
                <a href="{{ route('school.question.reports') }}" class="menu-item {{ Route::is('school.question.reports') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Doubt Reports</span>
                </a>
            </div>
        </div>

        <!-- Online Test / CBT Dropdown -->
        <a href="#onlineTestSubmenu" data-bs-toggle="collapse" class="menu-item d-flex justify-content-between align-items-center {{ Route::is('school.online_test.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-laptop"></i>
                <span>Online Test / CBT</span>
            </div>
            <i class="bi bi-chevron-down" style="margin-right: 0; width: auto; font-size: 12px;"></i>
        </a>
        <div class="collapse {{ Route::is('school.online_test.*') ? 'show' : '' }}" id="onlineTestSubmenu">
            <div class="ms-3 border-start border-secondary ps-2 mb-2 mt-1">
                <a href="{{ route('school.online_test.questions') }}" class="menu-item {{ Route::is('school.online_test.questions') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Question Bank</span>
                </a>
                <a href="{{ route('school.online_test.series') }}" class="menu-item {{ Route::is('school.online_test.series') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Test Series</span>
                </a>
                <a href="{{ route('school.online_test.mock') }}" class="menu-item {{ Route::is('school.online_test.mock') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Mock Test</span>
                </a>
                <a href="{{ route('school.online_test.exam') }}" class="menu-item {{ Route::is('school.online_test.exam') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Online Exam</span>
                </a>
                <a href="{{ route('school.online_test.results') }}" class="menu-item {{ Route::is('school.online_test.results') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Result Analysis</span>
                </a>
            </div>
        </div>

        <!-- Human Resource Dropdown -->
        <a href="#hrManagementSubmenu" data-bs-toggle="collapse" class="menu-item d-flex justify-content-between align-items-center {{ Route::is('school.hr.*') || Route::is('school.employees.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-people-fill"></i>
                <span>Human Resource</span>
            </div>
            <i class="bi bi-chevron-down" style="margin-right: 0; width: auto; font-size: 12px;"></i>
        </a>
        <div class="collapse {{ Route::is('school.hr.*') || Route::is('school.employees.*') ? 'show' : '' }}" id="hrManagementSubmenu">
            <div class="ms-3 border-start border-secondary ps-2 mb-2 mt-1">
                <a href="{{ route('school.hr.setup') }}" class="menu-item {{ Route::is('school.hr.setup') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>HR Setup</span>
                </a>
                <a href="{{ route('school.employees.index') }}" class="menu-item {{ Route::is('school.employees.index') || Route::is('school.employees.create') || Route::is('school.employees.show') || Route::is('school.employees.edit') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Employee Master</span>
                </a>
                <a href="{{ route('school.hr.attendance') }}" class="menu-item {{ Route::is('school.hr.attendance') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Daily Attendance</span>
                </a>
                <a href="{{ route('school.hr.leaves') }}" class="menu-item {{ Route::is('school.hr.leaves') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Leave Management</span>
                </a>
                <a href="{{ route('school.hr.payroll') }}" class="menu-item {{ Route::is('school.hr.payroll') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Monthly Payroll</span>
                </a>
                <a href="{{ route('school.hr.reports') }}" class="menu-item {{ Route::is('school.hr.reports') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>HR Reports</span>
                </a>
            </div>
        </div>

        <!-- Office Expense Dropdown -->
        <a href="#expenseManagementSubmenu" data-bs-toggle="collapse" class="menu-item d-flex justify-content-between align-items-center {{ Route::is('school.expense.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-wallet2"></i>
                <span>Office Expense</span>
            </div>
            <i class="bi bi-chevron-down" style="margin-right: 0; width: auto; font-size: 12px;"></i>
        </a>
        <div class="collapse {{ Route::is('school.expense.*') ? 'show' : '' }}" id="expenseManagementSubmenu">
            <div class="ms-3 border-start border-secondary ps-2 mb-2 mt-1">
                <a href="{{ route('school.expense.categories') }}" class="menu-item {{ Route::is('school.expense.categories') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Expense Category</span>
                </a>
                <a href="{{ route('school.expense.entries') }}" class="menu-item {{ Route::is('school.expense.entries') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Expense Entry</span>
                </a>
                <a href="{{ route('school.expense.vendors') }}" class="menu-item {{ Route::is('school.expense.vendors') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Vendor Master</span>
                </a>
                <a href="{{ route('school.expense.approvals') }}" class="menu-item {{ Route::is('school.expense.approvals') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Expense Approval</span>
                </a>
                <a href="{{ route('school.expense.reports') }}" class="menu-item {{ Route::is('school.expense.reports') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Reports</span>
                </a>
            </div>
        </div>

        <!-- Inventory Management Dropdown -->
        <a href="#inventoryManagementSubmenu" data-bs-toggle="collapse" class="menu-item d-flex justify-content-between align-items-center {{ Route::is('school.inventory.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-box-seam"></i>
                <span>Inventory Master</span>
            </div>
            <i class="bi bi-chevron-down" style="margin-right: 0; width: auto; font-size: 12px;"></i>
        </a>
        <div class="collapse {{ Route::is('school.inventory.*') ? 'show' : '' }}" id="inventoryManagementSubmenu">
            <div class="ms-3 border-start border-secondary ps-2 mb-2 mt-1">
                <a href="{{ route('school.inventory.items') }}" class="menu-item {{ Route::is('school.inventory.items') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Item Master</span>
                </a>
                <a href="{{ route('school.inventory.categories') }}" class="menu-item {{ Route::is('school.inventory.categories') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Category Master</span>
                </a>
                <a href="{{ route('school.inventory.purchases') }}" class="menu-item {{ Route::is('school.inventory.purchases') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Purchase Entry</span>
                </a>
                <a href="{{ route('school.inventory.stock_in') }}" class="menu-item {{ Route::is('school.inventory.stock_in') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Stock In</span>
                </a>
                <a href="{{ route('school.inventory.stock_out') }}" class="menu-item {{ Route::is('school.inventory.stock_out') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Stock Out</span>
                </a>
                <a href="{{ route('school.inventory.vendors') }}" class="menu-item {{ Route::is('school.inventory.vendors') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Vendor Master</span>
                </a>
                <a href="{{ route('school.inventory.reports') }}" class="menu-item {{ Route::is('school.inventory.reports') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Reports</span>
                </a>
            </div>
        </div>

        {{--
        <div class="menu-category">ACADEMICS & HR</div>
        
        <a href="{{ route('school.students') }}" class="menu-item {{ Route::is('school.students') ? 'active' : '' }}">
            <i class="bi bi-people"></i>
            <span>Students</span>
        </a>
        
        <a href="{{ route('school.teachers') }}" class="menu-item {{ Route::is('school.teachers') ? 'active' : '' }}">
            <i class="bi bi-person-badge"></i>
            <span>Teachers Directory</span>
        </a>

        <a href="{{ route('school.attendance') }}" class="menu-item {{ Route::is('school.attendance') ? 'active' : '' }}">
            <i class="bi bi-calendar-check"></i>
            <span>Attendance System</span>
        </a>

        <div class="menu-category">OPERATIONS</div>

        <a href="{{ route('school.fees') }}" class="menu-item {{ Route::is('school.fees') ? 'active' : '' }}">
            <i class="bi bi-cash-coin"></i>
            <span>Fees & Collections</span>
        </a>

        <a href="{{ route('school.exams') }}" class="menu-item {{ Route::is('school.exams') ? 'active' : '' }}">
            <i class="bi bi-file-earmark-text"></i>
            <span>Exams & Marks</span>
        </a>

        <a href="{{ route('school.homeworks') }}" class="menu-item {{ Route::is('school.homeworks') ? 'active' : '' }}">
            <i class="bi bi-pencil-square"></i>
            <span>Homework Board</span>
        </a>

        <a href="{{ route('school.notices') }}" class="menu-item {{ Route::is('school.notices') ? 'active' : '' }}">
            <i class="bi bi-megaphone"></i>
            <span>Notice Board</span>
        </a>
        --}}

        <!-- Examination Management Dropdown (CBSE Pattern) -->
        <a href="#examManagementSubmenu" data-bs-toggle="collapse" class="menu-item d-flex justify-content-between align-items-center {{ Route::is('school.exams.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-file-earmark-text"></i>
                <span>Exams & Marks</span>
            </div>
            <i class="bi bi-chevron-down" style="margin-right: 0; width: auto; font-size: 12px;"></i>
        </a>
        <div class="collapse {{ Route::is('school.exams.*') ? 'show' : '' }}" id="examManagementSubmenu">
            <div class="ms-3 border-start border-secondary ps-2 mb-2 mt-1">
                <a href="{{ route('school.exams.setup') }}" class="menu-item {{ Route::is('school.exams.setup') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Exam Setup</span>
                </a>
                <a href="{{ route('school.exams.subject_setup') }}" class="menu-item {{ Route::is('school.exams.subject_setup') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Subject Setup</span>
                </a>
                <a href="{{ route('school.exams.admit_card') }}" class="menu-item {{ Route::is('school.exams.admit_card') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Admit Card</span>
                </a>
                <a href="{{ route('school.exams.marks_entry') }}" class="menu-item {{ Route::is('school.exams.marks_entry') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Marks Entry</span>
                </a>
                <a href="{{ route('school.exams.grade_setup') }}" class="menu-item {{ Route::is('school.exams.grade_setup') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Grade Setup</span>
                </a>
                <a href="{{ route('school.exams.result_generation') }}" class="menu-item {{ Route::is('school.exams.result_generation') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Result Generation</span>
                </a>
                <a href="{{ route('school.exams.report_card') }}" class="menu-item {{ Route::is('school.exams.report_card') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Report Card</span>
                </a>
                <a href="{{ route('school.exams.ranking') }}" class="menu-item {{ Route::is('school.exams.ranking') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Ranking</span>
                </a>
                <a href="{{ route('school.exams.analytics') }}" class="menu-item {{ Route::is('school.exams.analytics') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Analytics</span>
                </a>
                <a href="{{ route('school.exams.annual') }}" class="menu-item {{ Route::is('school.exams.annual') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Annual Results</span>
                </a>
            </div>
        </div>

        <!-- Message Center Dropdown -->
        <a href="#messageCenterSubmenu" data-bs-toggle="collapse" class="menu-item d-flex justify-content-between align-items-center {{ Route::is('school.messages.*') ? 'active' : '' }}">
            <div class="d-flex align-items-center">
                <i class="bi bi-chat-left-dots-fill"></i>
                <span>Message Center</span>
            </div>
            <i class="bi bi-chevron-down" style="margin-right: 0; width: auto; font-size: 12px;"></i>
        </a>
        <div class="collapse {{ Route::is('school.messages.*') ? 'show' : '' }}" id="messageCenterSubmenu">
            <div class="ms-3 border-start border-secondary ps-2 mb-2 mt-1">
                <a href="{{ route('school.messages.templates') }}" class="menu-item {{ Route::is('school.messages.templates') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Templates</span>
                </a>
                <a href="{{ route('school.messages.sms') }}" class="menu-item {{ Route::is('school.messages.sms') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>SMS</span>
                </a>
                <a href="{{ route('school.messages.whatsapp') }}" class="menu-item {{ Route::is('school.messages.whatsapp') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>WhatsApp</span>
                </a>
                <a href="{{ route('school.messages.email') }}" class="menu-item {{ Route::is('school.messages.email') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Email</span>
                </a>
                <a href="{{ route('school.messages.push') }}" class="menu-item {{ Route::is('school.messages.push') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Push Notification</span>
                </a>
                <a href="{{ route('school.messages.reports') }}" class="menu-item {{ Route::is('school.messages.reports') ? 'active' : '' }}" style="padding: 10px 15px; font-size: 13px;">
                    <i class="bi bi-dash" style="width: auto; margin-right: 8px;"></i>
                    <span>Campaign Reports</span>
                </a>
            </div>
        </div>

        @endif
    </div>

    <!-- Sign Out button at footer of sidebar -->
    <!-- Sign Out & Footer -->
    <div>
        <form action="{{ route('school.logout') }}" method="POST">
            @csrf
            <button type="submit" class="border-top  border-bottom border-light menu-item bg-transparent border-0 w-100 text-start" style="padding-left: 24px; padding-right: 24px;">
                <i class="bi bi-box-arrow-right"></i>
                <span class="ms-0">Sign Out</span>
            </button>

           <div style="font-size: 10px;color: rgba(255,255,255,0.4);padding: 0px 0px 15px 23px;line-height: 1.5;">
                <br>Software Version 1.0.0<br>
                © 2026 ENEXA IT SOLUTIONS PVT. LTD. 
            </div>
        </form>
       
    </div>
</div>
