<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MasterController;
use App\Http\Controllers\SchoolController;
use App\Http\Controllers\RoleController;
use App\Http\Controllers\UserController;
use App\Http\Controllers\AcademicController;
use App\Http\Controllers\AcademicSessionController;
use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\SettingController;
use App\Http\Controllers\FrontOfficeController;
use App\Http\Controllers\StudentController;
use App\Http\Controllers\FeeTypeController;
use App\Http\Controllers\FeeGroupController;
use App\Http\Controllers\FeeStructureController;
use App\Http\Controllers\FineRuleController;
use App\Http\Controllers\FeeAssignmentController;
use App\Http\Controllers\AjaxController;
use App\Http\Controllers\TransportController;
use App\Http\Controllers\HostelController;
use App\Http\Controllers\AttendanceController;
use App\Http\Controllers\HomeworkController;
use App\Http\Controllers\VideoController;
use App\Http\Controllers\LiveClassController;
use App\Http\Controllers\QuestionDeskController;
use App\Http\Controllers\ExamController;
use App\Http\Controllers\OnlineTestController;
use App\Http\Controllers\MessageController;
use App\Http\Controllers\HrSetupController;
use App\Http\Controllers\EmployeeController;
use App\Http\Controllers\EmployeeAttendanceController;
use App\Http\Controllers\LeaveController;
use App\Http\Controllers\PayrollController;
use App\Http\Controllers\ExpenseController;
use App\Http\Controllers\InventoryController;
use App\Http\Controllers\LibraryController;
use App\Http\Controllers\CertificateController;
use App\Http\Controllers\IdCardController;

// 1. Public Portal & School Tenant Login
Route::get('/', [SchoolController::class, 'showLogin'])->name('school.login');
Route::post('/login', [SchoolController::class, 'login'])->name('school.login.submit');
Route::post('/logout', [SchoolController::class, 'logout'])->name('school.logout');
Route::get('/change', [SchoolController::class, 'changeSchool'])->name('school.change');
Route::post('/switch-session', [SchoolController::class, 'switchSession'])->name('school.switch_session');
Route::post('/search-school', [SchoolController::class, 'publicSearch'])->name('public.search');

// 2. Master Portal (SaaS Super Admin)
Route::prefix('master')->group(function () {
    Route::get('/', [MasterController::class, 'showLoginForm'])->name('master.login');
    Route::post('/login', [MasterController::class, 'login'])->name('master.login.submit');
    Route::post('/logout', [MasterController::class, 'logout'])->name('master.logout');
    Route::get('/dashboard', [MasterController::class, 'dashboard'])->name('master.dashboard');
    Route::post('/schools', [MasterController::class, 'createSchool'])->name('master.schools.store');
});

// 3. School Tenant Portal (White-Label ERP)
Route::prefix('school')->group(function () {
    
    // Authenticated Tenant Routes
    Route::get('/dashboard', [SchoolController::class, 'dashboard'])->name('school.dashboard');
    
    // Branches
    Route::get('/branches', [SchoolController::class, 'branches'])->name('school.branches');
    Route::post('/branches', [SchoolController::class, 'storeBranch'])->name('school.branches.store');
    
    // Roles
    Route::get('/roles', [SchoolController::class, 'roles'])->name('school.roles');
    Route::post('/roles', [SchoolController::class, 'storeRole'])->name('school.roles.store');
    Route::post('/roles/update', [SchoolController::class, 'updateRole'])->name('school.roles.update');
    Route::delete('/roles/{id}', [SchoolController::class, 'deleteRole'])->name('school.roles.delete');

    // Role Permissions (Standalone)
    Route::get('/role-permissions', [SchoolController::class, 'rolePermissions'])->name('school.role_permissions');
    Route::post('/role-permissions/update', [SchoolController::class, 'updateRolePermissions'])->name('school.role_permissions.update');

    // Users (Staff)
    Route::get('/users', [SchoolController::class, 'users'])->name('school.users');
    Route::post('/users', [SchoolController::class, 'storeUser'])->name('school.users.store');
    Route::post('/users/update', [SchoolController::class, 'updateUser'])->name('school.users.update');
    Route::delete('/users/{id}', [SchoolController::class, 'deleteUser'])->name('school.users.delete');

    // User Profile
    Route::get('/profile', [SchoolController::class, 'showProfile'])->name('school.profile');
    Route::post('/profile', [SchoolController::class, 'updateProfile'])->name('school.profile.update');

    // User Role Permissions (Standalone)
    Route::get('/user-roles', [SchoolController::class, 'userRoles'])->name('school.user_roles');
    Route::post('/user-roles/update', [SchoolController::class, 'updateUserRoles'])->name('school.user_roles.update');

    // Academic Sessions
    Route::get('/academic-sessions', [AcademicSessionController::class, 'index'])->name('school.academic_sessions');
    Route::post('/academic-sessions', [AcademicSessionController::class, 'store'])->name('school.academic_sessions.store');
    Route::post('/academic-sessions/{id}', [AcademicSessionController::class, 'update'])->name('school.academic_sessions.update');
    Route::delete('/academic-sessions/{id}', [AcademicSessionController::class, 'destroy'])->name('school.academic_sessions.delete');

    // Audit Logs
    Route::get('/audit-logs', [AuditLogController::class, 'index'])->name('school.audit_logs');

    // Settings
    Route::get('/settings', [SettingController::class, 'index'])->name('school.settings');
    Route::post('/settings', [SettingController::class, 'update'])->name('school.settings.update');

    // Front Office
    Route::get('/front-office/enquiries', [FrontOfficeController::class, 'enquiries'])->name('school.front_office.enquiries');
    Route::post('/front-office/enquiries', [FrontOfficeController::class, 'storeEnquiry'])->name('school.front_office.enquiries.store');
    Route::post('/front-office/enquiries/{id}', [FrontOfficeController::class, 'updateEnquiry'])->name('school.front_office.enquiries.update');
    Route::delete('/front-office/enquiries/{id}', [FrontOfficeController::class, 'deleteEnquiry'])->name('school.front_office.enquiries.delete');
    Route::get('/front-office/followups', [FrontOfficeController::class, 'followups'])->name('school.front_office.followups');
    Route::post('/front-office/followups', [FrontOfficeController::class, 'storeFollowup'])->name('school.front_office.followups.store');
    Route::post('/front-office/followups/{id}', [FrontOfficeController::class, 'updateFollowup'])->name('school.front_office.followups.update');
    Route::delete('/front-office/followups/{id}', [FrontOfficeController::class, 'deleteFollowup'])->name('school.front_office.followups.delete');
    Route::get('/front-office/visitors', [FrontOfficeController::class, 'visitors'])->name('school.front_office.visitors');
    Route::post('/front-office/visitors', [FrontOfficeController::class, 'storeVisitor'])->name('school.front_office.visitors.store');
    Route::post('/front-office/visitors/{id}', [FrontOfficeController::class, 'updateVisitor'])->name('school.front_office.visitors.update');
    Route::delete('/front-office/visitors/{id}', [FrontOfficeController::class, 'deleteVisitor'])->name('school.front_office.visitors.delete');

    Route::get('/front-office/call-logs', [FrontOfficeController::class, 'callLogs'])->name('school.front_office.call_logs');
    Route::post('/front-office/call-logs', [FrontOfficeController::class, 'storeCallLog'])->name('school.front_office.call_logs.store');
    Route::post('/front-office/call-logs/{id}', [FrontOfficeController::class, 'updateCallLog'])->name('school.front_office.call_logs.update');
    Route::delete('/front-office/call-logs/{id}', [FrontOfficeController::class, 'deleteCallLog'])->name('school.front_office.call_logs.delete');

    Route::get('/front-office/complaints', [FrontOfficeController::class, 'complaints'])->name('school.front_office.complaints');
    Route::post('/front-office/complaints', [FrontOfficeController::class, 'storeComplaint'])->name('school.front_office.complaints.store');
    Route::post('/front-office/complaints/{id}', [FrontOfficeController::class, 'updateComplaint'])->name('school.front_office.complaints.update');
    Route::delete('/front-office/complaints/{id}', [FrontOfficeController::class, 'deleteComplaint'])->name('school.front_office.complaints.delete');

    Route::get('/front-office/postal-receives', [FrontOfficeController::class, 'postalReceives'])->name('school.front_office.postal_receives');
    Route::post('/front-office/postal-receives', [FrontOfficeController::class, 'storePostalReceive'])->name('school.front_office.postal_receives.store');
    Route::post('/front-office/postal-receives/{id}', [FrontOfficeController::class, 'updatePostalReceive'])->name('school.front_office.postal_receives.update');
    Route::delete('/front-office/postal-receives/{id}', [FrontOfficeController::class, 'deletePostalReceive'])->name('school.front_office.postal_receives.delete');

    Route::get('/front-office/postal-dispatches', [FrontOfficeController::class, 'postalDispatches'])->name('school.front_office.postal_dispatches');
    Route::post('/front-office/postal-dispatches', [FrontOfficeController::class, 'storePostalDispatch'])->name('school.front_office.postal_dispatches.store');
    Route::post('/front-office/postal-dispatches/{id}', [FrontOfficeController::class, 'updatePostalDispatch'])->name('school.front_office.postal_dispatches.update');
    Route::delete('/front-office/postal-dispatches/{id}', [FrontOfficeController::class, 'deletePostalDispatch'])->name('school.front_office.postal_dispatches.delete');

    Route::get('/front-office/gate-passes', [FrontOfficeController::class, 'gatePasses'])->name('school.front_office.gate_passes');
    Route::post('/front-office/gate-passes', [FrontOfficeController::class, 'storeGatePass'])->name('school.front_office.gate_passes.store');
    Route::post('/front-office/gate-passes/{id}', [FrontOfficeController::class, 'updateGatePass'])->name('school.front_office.gate_passes.update');
    Route::delete('/front-office/gate-passes/{id}', [FrontOfficeController::class, 'deleteGatePass'])->name('school.front_office.gate_passes.delete');
    Route::get('/front-office/reports', [FrontOfficeController::class, 'reports'])->name('school.front_office.reports');

    // Setup Front Office
    Route::prefix('front-office/setup')->name('school.front_office.setup.')->group(function () {
        $setupModules = [
            'religions' => 'Religion',
            'castes' => 'Caste',
            'occupations' => 'Occupation',
        ];
        foreach ($setupModules as $uri => $method) {
            $vars = str_replace('-', '_', $uri);
            Route::get("/{$uri}", [FrontOfficeController::class, $vars])->name($vars);
            Route::post("/{$uri}", [FrontOfficeController::class, "store{$method}"])->name("{$vars}.store");
            Route::post("/{$uri}/{id}", [FrontOfficeController::class, "update{$method}"])->name("{$vars}.update");
            Route::delete("/{$uri}/{id}", [FrontOfficeController::class, "delete{$method}"])->name("{$vars}.delete");
        }
    });

    // Academic Master
    Route::prefix('academic')->name('school.academic.')->group(function () {
        $modules = [
            'classes' => 'SchoolClass',
            'sections' => 'Section',
            'subjects' => 'Subject',
            'houses' => 'House',
            'periods' => 'Period',
            'class-teachers' => 'ClassTeacher',
            'subject-assignments' => 'SubjectAssignment',
            'timetables' => 'Timetable'
        ];

        foreach ($modules as $uri => $method) {
            $vars = str_replace('-', '_', $uri);
            Route::get("/{$uri}", [AcademicController::class, $vars])->name($vars);
            Route::post("/{$uri}", [AcademicController::class, "store{$method}"])->name("{$vars}.store");
            Route::post("/{$uri}/{id}", [AcademicController::class, "update{$method}"])->name("{$vars}.update");
            Route::delete("/{$uri}/{id}", [AcademicController::class, "delete{$method}"])->name("{$vars}.delete");
        }
    });


    // Student Master
    Route::prefix('student')->name('school.student.')->group(function () {
        Route::get('/registration', [StudentController::class, 'registration'])->name('registration');
        Route::post('/registration', [StudentController::class, 'storeRegistration'])->name('registration.store');
        
        Route::get('/registration-list', [StudentController::class, 'registrationList'])->name('registration_list');
        
        Route::get('/new-admission', [StudentController::class, 'newAdmission'])->name('new_admission');
        Route::post('/new-admission', [StudentController::class, 'storeAdmission'])->name('new_admission.store');
        
        Route::get('/existing-admission', [StudentController::class, 'existingAdmission'])->name('existing_admission');
        Route::post('/existing-admission', [StudentController::class, 'storeExistingAdmission'])->name('existing_admission.store');
        
        Route::get('/list', [StudentController::class, 'studentList'])->name('list');
        Route::get('/family-management', [StudentController::class, 'familyManagement'])->name('family_management');
        Route::get('/documents', [StudentController::class, 'documents'])->name('documents');
        Route::get('/{id}/documents', [StudentController::class, 'manageDocuments'])->name('documents.manage');
        Route::post('/{id}/documents', [StudentController::class, 'storeDocument'])->name('documents.store');
        Route::delete('/documents/{doc_id}', [StudentController::class, 'deleteDocument'])->name('documents.destroy');

        Route::match(['get', 'post'], '/manage-roll', [\App\Http\Controllers\StudentActionController::class, 'manageRoll'])->name('manage_roll');
        Route::post('/manage-roll/update', [\App\Http\Controllers\StudentActionController::class, 'updateRoll'])->name('manage_roll.update');
        Route::post('/manage-roll/order', [\App\Http\Controllers\StudentActionController::class, 'updateRollOrder'])->name('manage_roll.order');

        Route::match(['get', 'post'], '/section-transfer', [\App\Http\Controllers\StudentActionController::class, 'sectionTransfer'])->name('section_transfer');
        Route::post('/section-transfer/update', [\App\Http\Controllers\StudentActionController::class, 'updateSection'])->name('section_transfer.update');

        Route::match(['get', 'post'], '/class-upgrade', [\App\Http\Controllers\StudentActionController::class, 'classUpgrade'])->name('class_upgrade');
        Route::post('/class-upgrade/update', [\App\Http\Controllers\StudentActionController::class, 'updateClass'])->name('class_upgrade.update');

        Route::match(['get', 'post'], '/status/{status}', [\App\Http\Controllers\StudentActionController::class, 'statusUpdate'])->name('status_update');
        Route::post('/status/{status}/process', [\App\Http\Controllers\StudentActionController::class, 'processStatusUpdate'])->name('status_update.process');
        Route::post('/status/{status}/revert', [\App\Http\Controllers\StudentActionController::class, 'processStatusRevert'])->name('status_update.revert');

        Route::get('/{id}/profile', [StudentController::class, 'show'])->name('show');
        Route::get('/{id}/edit', [StudentController::class, 'edit'])->name('edit');
        Route::put('/{id}/edit', [StudentController::class, 'update'])->name('update');
        Route::get('/my-results', [ExamController::class, 'myAnnualResults'])->name('my_results');
    });

    // Fee Management
    Route::prefix('fee')->name('school.fee.')->group(function () {
        Route::get('/types', [FeeTypeController::class, 'index'])->name('types');
        Route::post('/types', [FeeTypeController::class, 'store'])->name('types.store');
        Route::post('/types/update', [FeeTypeController::class, 'update'])->name('types.update');
        Route::delete('/types/{id}', [FeeTypeController::class, 'destroy'])->name('types.delete');
        
        // Placeholders for the rest
        Route::get('/groups', [FeeGroupController::class, 'index'])->name('groups');
        Route::post('/groups', [FeeGroupController::class, 'store'])->name('groups.store');
        Route::post('/groups/update', [FeeGroupController::class, 'update'])->name('groups.update');
        Route::delete('/groups/{id}', [FeeGroupController::class, 'destroy'])->name('groups.delete');
        Route::get('/structures', [FeeStructureController::class, 'index'])->name('structures');
        Route::post('/structures', [FeeStructureController::class, 'store'])->name('structures.store');
        Route::post('/structures/update', [FeeStructureController::class, 'update'])->name('structures.update');
        Route::delete('/structures/{id}', [FeeStructureController::class, 'destroy'])->name('structures.delete');
        Route::get('/fine-rules', [FineRuleController::class, 'index'])->name('fine_rules');
        Route::post('/fine-rules', [FineRuleController::class, 'store'])->name('fine_rules.store');
        Route::post('/fine-rules/update', [FineRuleController::class, 'update'])->name('fine_rules.update');
        Route::delete('/fine-rules/{id}', [FineRuleController::class, 'destroy'])->name('fine_rules.delete');
        Route::get('/assignments', [FeeAssignmentController::class, 'index'])->name('assignments');
        Route::post('/assignments', [FeeAssignmentController::class, 'index'])->name('assignments.filter');
        Route::post('/assignments/store', [FeeAssignmentController::class, 'store'])->name('assignments.store');
        Route::delete('/assignments/{id}', [FeeAssignmentController::class, 'destroy'])->name('assignments.delete');
        
        // Demand Slip
        Route::get('/demand-slip', [\App\Http\Controllers\DemandSlipController::class, 'index'])->name('demand_slip');
        Route::post('/demand-slip/generate', [\App\Http\Controllers\DemandSlipController::class, 'generate'])->name('demand_slip.generate');
        
        // Discounts
        Route::get('/discounts', [\App\Http\Controllers\FeeDiscountController::class, 'index'])->name('discounts');
        Route::post('/discounts', [\App\Http\Controllers\FeeDiscountController::class, 'store'])->name('discounts.store');
        Route::delete('/discounts/{id}', [\App\Http\Controllers\FeeDiscountController::class, 'destroy'])->name('discounts.delete');
        
        // Refunds
        Route::get('/refunds', [\App\Http\Controllers\FeeRefundController::class, 'index'])->name('refunds');
        Route::post('/refunds', [\App\Http\Controllers\FeeRefundController::class, 'store'])->name('refunds.store');
        
        Route::get('/collection', function() { return 'Fee Collection'; })->name('collection');
        Route::get('/reports', function() { return 'Fee Reports'; })->name('reports');
    });

    // Transport Management
    Route::prefix('transport')->name('school.transport.')->group(function () {
        // Route Master
        Route::get('/routes', [TransportController::class, 'routes'])->name('routes');
        Route::post('/routes', [TransportController::class, 'storeRoute'])->name('routes.store');
        Route::post('/routes/update', [TransportController::class, 'updateRoute'])->name('routes.update');
        Route::delete('/routes/{id}', [TransportController::class, 'deleteRoute'])->name('routes.delete');

        // Stop Master
        Route::get('/stops', [TransportController::class, 'stops'])->name('stops');
        Route::post('/stops', [TransportController::class, 'storeStop'])->name('stops.store');
        Route::post('/stops/update', [TransportController::class, 'updateStop'])->name('stops.update');
        Route::delete('/stops/{id}', [TransportController::class, 'deleteStop'])->name('stops.delete');

        // Vehicle Master
        Route::get('/vehicles', [TransportController::class, 'vehicles'])->name('vehicles');
        Route::post('/vehicles', [TransportController::class, 'storeVehicle'])->name('vehicles.store');
        Route::post('/vehicles/update', [TransportController::class, 'updateVehicle'])->name('vehicles.update');
        Route::delete('/vehicles/{id}', [TransportController::class, 'deleteVehicle'])->name('vehicles.delete');

        // Driver Master
        Route::get('/drivers', [TransportController::class, 'drivers'])->name('drivers');
        Route::post('/drivers', [TransportController::class, 'storeDriver'])->name('drivers.store');
        Route::post('/drivers/update', [TransportController::class, 'updateDriver'])->name('drivers.update');
        Route::delete('/drivers/{id}', [TransportController::class, 'deleteDriver'])->name('drivers.delete');

        // Route Fee Structure
        Route::get('/fee-structures', [TransportController::class, 'feeStructures'])->name('fee_structures');
        Route::post('/fee-structures', [TransportController::class, 'storeFeeStructure'])->name('fee_structures.store');
        Route::post('/fee-structures/update', [TransportController::class, 'updateFeeStructure'])->name('fee_structures.update');
        Route::delete('/fee-structures/{id}', [TransportController::class, 'deleteFeeStructure'])->name('fee_structures.delete');

        // Assign Transport
        Route::get('/assign', [TransportController::class, 'assign'])->name('assign');
        Route::post('/assign', [TransportController::class, 'storeAssign'])->name('assign.store');
        Route::delete('/assign/{id}', [TransportController::class, 'deleteAssign'])->name('assign.delete');

        // GPS Tracking
        Route::get('/gps', [TransportController::class, 'gps'])->name('gps');

        // Transport Attendance
        Route::get('/attendance', [TransportController::class, 'attendance'])->name('attendance');
        Route::post('/attendance', [TransportController::class, 'storeAttendance'])->name('attendance.store');

        // Transport Reports
        Route::get('/reports', [TransportController::class, 'reports'])->name('reports');
    });

    // Hostel Management
    Route::prefix('hostel')->name('school.hostel.')->group(function () {
        // Hostel Master
        Route::get('/hostels', [HostelController::class, 'hostels'])->name('hostels');
        Route::post('/hostels', [HostelController::class, 'storeHostel'])->name('hostels.store');
        Route::post('/hostels/update', [HostelController::class, 'updateHostel'])->name('hostels.update');
        Route::delete('/hostels/{id}', [HostelController::class, 'deleteHostel'])->name('hostels.delete');

        // Block Master
        Route::get('/blocks', [HostelController::class, 'blocks'])->name('blocks');
        Route::post('/blocks', [HostelController::class, 'storeBlock'])->name('blocks.store');
        Route::post('/blocks/update', [HostelController::class, 'updateBlock'])->name('blocks.update');
        Route::delete('/blocks/{id}', [HostelController::class, 'deleteBlock'])->name('blocks.delete');

        // Room Master
        Route::get('/rooms', [HostelController::class, 'rooms'])->name('rooms');
        Route::post('/rooms', [HostelController::class, 'storeRoom'])->name('rooms.store');
        Route::post('/rooms/update', [HostelController::class, 'updateRoom'])->name('rooms.update');
        Route::delete('/rooms/{id}', [HostelController::class, 'deleteRoom'])->name('rooms.delete');

        // Bed Master
        Route::get('/beds', [HostelController::class, 'beds'])->name('beds');
        Route::post('/beds', [HostelController::class, 'storeBed'])->name('beds.store');
        Route::post('/beds/update', [HostelController::class, 'updateBed'])->name('beds.update');
        Route::delete('/beds/{id}', [HostelController::class, 'deleteBed'])->name('beds.delete');

        // Hostel Fee Structure
        Route::get('/fee-structures', [HostelController::class, 'feeStructures'])->name('fee_structures');
        Route::post('/fee-structures', [HostelController::class, 'storeFeeStructure'])->name('fee_structures.store');
        Route::post('/fee-structures/update', [HostelController::class, 'updateFeeStructure'])->name('fee_structures.update');
        Route::delete('/fee-structures/{id}', [HostelController::class, 'deleteFeeStructure'])->name('fee_structures.delete');

        // Student Allocation
        Route::get('/assign', [HostelController::class, 'allocations'])->name('allocations');
        Route::post('/assign', [HostelController::class, 'storeAllocation'])->name('allocations.store');
        Route::delete('/assign/{id}', [HostelController::class, 'deleteAllocation'])->name('allocations.delete');

        // Hostel Attendance
        Route::get('/attendance', [HostelController::class, 'attendance'])->name('attendance');
        Route::post('/attendance', [HostelController::class, 'storeAttendance'])->name('attendance.store');

        // Visitor Register
        Route::get('/visitors', [HostelController::class, 'visitors'])->name('visitors');
        Route::post('/visitors', [HostelController::class, 'storeVisitor'])->name('visitors.store');
        Route::post('/visitors/checkout/{id}', [HostelController::class, 'checkoutVisitor'])->name('visitors.checkout');

        // Hostel Reports
        Route::get('/reports', [HostelController::class, 'reports'])->name('reports');
    });

    // Attendance Management
    Route::prefix('attendance')->name('school.attendance.')->group(function () {
        // Student Attendance
        Route::match(['get', 'post'], '/student', [AttendanceController::class, 'studentAttendance'])->name('student');
        Route::post('/student/save', [AttendanceController::class, 'storeStudentAttendance'])->name('student.store');

        // Teacher Attendance
        Route::get('/teacher', [AttendanceController::class, 'teacherAttendance'])->name('teacher');
        Route::post('/teacher', [AttendanceController::class, 'storeTeacherAttendance'])->name('teacher.store');

        // Staff Attendance
        Route::get('/staff', [AttendanceController::class, 'staffAttendance'])->name('staff');
        Route::post('/staff', [AttendanceController::class, 'storeStaffAttendance'])->name('staff.store');

        // RFID Attendance
        Route::get('/rfid', [AttendanceController::class, 'rfidAttendance'])->name('rfid');
        Route::post('/rfid', [AttendanceController::class, 'storeRfidAttendance'])->name('rfid.store');

        // Biometric Attendance
        Route::get('/biometric', [AttendanceController::class, 'biometricAttendance'])->name('biometric');
        Route::post('/biometric/sync', [AttendanceController::class, 'syncBiometricLogs'])->name('biometric.sync');

        // Attendance Reports
        Route::get('/reports', [AttendanceController::class, 'reports'])->name('reports');
    });

    // Homework Management
    Route::prefix('homework')->name('school.homework.')->group(function () {
        Route::get('/master', [HomeworkController::class, 'master'])->name('master');
        Route::post('/master', [HomeworkController::class, 'master'])->name('master');
        Route::post('/master/update/{id}', [HomeworkController::class, 'updateHomework'])->name('master.update');
        Route::delete('/master/delete/{id}', [HomeworkController::class, 'deleteHomework'])->name('master.delete');

        Route::get('/assign', [HomeworkController::class, 'assign'])->name('assign');
        Route::post('/assign', [HomeworkController::class, 'storeHomework'])->name('assign.store');

        Route::get('/submission', [HomeworkController::class, 'submissions'])->name('submission');
        Route::post('/submission', [HomeworkController::class, 'submissions'])->name('submission');
        Route::post('/submission-store', [HomeworkController::class, 'storeSubmission'])->name('submission.store');

        Route::get('/review', [HomeworkController::class, 'reviews'])->name('review');
        Route::post('/review', [HomeworkController::class, 'reviews'])->name('review');
        Route::post('/review/save', [HomeworkController::class, 'storeReview'])->name('review.store');

        Route::get('/review', [HomeworkController::class, 'reviews'])->name('review');
        Route::get('/reports', [HomeworkController::class, 'reports'])->name('reports');
        Route::post('/reports', [HomeworkController::class, 'reports'])->name('reports');
    });

    // Video Class Management
    Route::prefix('video')->name('school.video.')->group(function () {
        Route::get('/category', [VideoController::class, 'categories'])->name('category');
        Route::post('/category', [VideoController::class, 'categories'])->name('category');
        Route::post('/category/store', [VideoController::class, 'storeCategory'])->name('category.store');
        Route::post('/category/update/{id}', [VideoController::class, 'updateCategory'])->name('category.update');
        Route::delete('/category/delete/{id}', [VideoController::class, 'deleteCategory'])->name('category.delete');

        Route::get('/library', [VideoController::class, 'library'])->name('library');
        Route::post('/library', [VideoController::class, 'library'])->name('library');
        Route::post('/library/store', [VideoController::class, 'storeVideo'])->name('library.store');
        Route::post('/library/update/{id}', [VideoController::class, 'updateVideo'])->name('library.update');
        Route::delete('/library/delete/{id}', [VideoController::class, 'deleteVideo'])->name('library.delete');

        Route::get('/playlist', [VideoController::class, 'playlists'])->name('playlist');
        Route::post('/playlist', [VideoController::class, 'playlists'])->name('playlist');
        Route::post('/playlist/store', [VideoController::class, 'storePlaylist'])->name('playlist.store');
        Route::post('/playlist/update/{id}', [VideoController::class, 'updatePlaylist'])->name('playlist.update');
        Route::delete('/playlist/delete/{id}', [VideoController::class, 'deletePlaylist'])->name('playlist.delete');

        Route::get('/assign', [VideoController::class, 'assignments'])->name('assign');
        Route::post('/assign', [VideoController::class, 'assignments'])->name('assign');
        Route::post('/assign/store', [VideoController::class, 'storeAssignment'])->name('assign.store');
        Route::delete('/assign/delete/{id}', [VideoController::class, 'deleteAssignment'])->name('assign.delete');

        Route::get('/reports', [VideoController::class, 'reports'])->name('reports');
        Route::post('/reports', [VideoController::class, 'reports'])->name('reports');
        
        Route::get('/ajax-get-videos', [VideoController::class, 'getVideosAjax'])->name('ajax.get_videos');

        Route::get('/my-videos', [VideoController::class, 'myVideos'])->name('my_videos');
        Route::post('/track-progress', [VideoController::class, 'trackProgress'])->name('track_progress');
    });

    // Live Class Management
    Route::prefix('live')->name('school.live.')->group(function () {
        Route::get('/', [LiveClassController::class, 'index'])->name('index');
        Route::post('/', [LiveClassController::class, 'index'])->name('index');
        Route::post('/store', [LiveClassController::class, 'store'])->name('store');
        Route::delete('/delete/{id}', [LiveClassController::class, 'destroy'])->name('delete');

        Route::get('/join/{id}', [LiveClassController::class, 'join'])->name('join');
        Route::post('/track-attendance', [LiveClassController::class, 'trackAttendance'])->name('track_attendance');

        Route::get('/recordings', [LiveClassController::class, 'recordings'])->name('recordings');
        Route::post('/recordings/store', [LiveClassController::class, 'storeRecording'])->name('recordings.store');
        Route::delete('/recordings/delete/{id}', [LiveClassController::class, 'deleteRecording'])->name('recordings.delete');

        Route::get('/reports', [LiveClassController::class, 'reports'])->name('reports');
        Route::post('/reports', [LiveClassController::class, 'reports'])->name('reports');
    });

    // Question Desk Management (Doubt Center)
    Route::prefix('question')->name('school.question.')->group(function () {
        Route::get('/', [QuestionDeskController::class, 'index'])->name('index');
        Route::post('/', [QuestionDeskController::class, 'index'])->name('index');
        Route::post('/store', [QuestionDeskController::class, 'store'])->name('store');
        Route::get('/show/{id}', [QuestionDeskController::class, 'show'])->name('show');
        Route::post('/reply/{id}', [QuestionDeskController::class, 'storeReply'])->name('reply');
        Route::post('/resolve/{id}', [QuestionDeskController::class, 'resolve'])->name('resolve');
        
        Route::match(['get', 'post'], '/category', [QuestionDeskController::class, 'categories'])->name('category');
        Route::delete('/category/delete/{id}', [QuestionDeskController::class, 'deleteCategory'])->name('category.delete');

        Route::get('/reports', [QuestionDeskController::class, 'reports'])->name('reports');
        Route::post('/reports', [QuestionDeskController::class, 'reports'])->name('reports');
    });

    // Online Test / CBT Management
    Route::prefix('online-test')->name('school.online_test.')->group(function () {
        // Question Bank
        Route::match(['get', 'post'], '/questions', [OnlineTestController::class, 'questions'])->name('questions');
        Route::post('/questions/store', [OnlineTestController::class, 'storeQuestion'])->name('questions.store');
        Route::post('/questions/update/{id}', [OnlineTestController::class, 'updateQuestion'])->name('questions.update');
        Route::delete('/questions/delete/{id}', [OnlineTestController::class, 'deleteQuestion'])->name('questions.delete');

        // Test Series
        Route::match(['get', 'post'], '/series', [OnlineTestController::class, 'testSeries'])->name('series');
        
        // Mock Test
        Route::match(['get', 'post'], '/mock', [OnlineTestController::class, 'mockTests'])->name('mock');
        
        // Online Exam
        Route::match(['get', 'post'], '/exam', [OnlineTestController::class, 'onlineExams'])->name('exam');
        
        // Test Management CRUD
        Route::post('/tests/store', [OnlineTestController::class, 'storeTest'])->name('tests.store');
        Route::post('/tests/update/{id}', [OnlineTestController::class, 'updateTest'])->name('tests.update');
        Route::delete('/tests/delete/{id}', [OnlineTestController::class, 'deleteTest'])->name('tests.delete');
        Route::get('/tests/{id}/questions', [OnlineTestController::class, 'manageTestQuestions'])->name('tests.questions');
        Route::post('/tests/{id}/questions/save', [OnlineTestController::class, 'saveTestQuestions'])->name('tests.questions.save');

        // Student Exam Portal
        Route::get('/exam/take/{id}', [OnlineTestController::class, 'takeExam'])->name('exam.take');
        Route::post('/exam/submit/{id}', [OnlineTestController::class, 'submitExam'])->name('exam.submit');
        
        // Result Analysis
        Route::match(['get', 'post'], '/results', [OnlineTestController::class, 'results'])->name('results');
        Route::post('/results/evaluate/{attempt_id}', [OnlineTestController::class, 'evaluateAttempt'])->name('results.evaluate');
        Route::post('/results/generate-ranks/{test_id}', [OnlineTestController::class, 'generateRanks'])->name('results.generate_ranks');
    });

    // Message Center Module
    Route::prefix('message-center')->name('school.messages.')->group(function () {
        // Templates
        Route::get('/templates', [MessageController::class, 'templates'])->name('templates');
        Route::post('/templates/store', [MessageController::class, 'storeTemplate'])->name('templates.store');
        Route::post('/templates/update/{id}', [MessageController::class, 'updateTemplate'])->name('templates.update');
        Route::delete('/templates/delete/{id}', [MessageController::class, 'deleteTemplate'])->name('templates.delete');
        Route::get('/templates/fetch/{type}', [MessageController::class, 'fetchTemplatesByType'])->name('templates.fetch');

        // SMS Dispatcher
        Route::match(['get', 'post'], '/sms', [MessageController::class, 'smsGateway'])->name('sms');

        // WhatsApp Dispatcher
        Route::match(['get', 'post'], '/whatsapp', [MessageController::class, 'whatsappGateway'])->name('whatsapp');

        // Email Dispatcher
        Route::match(['get', 'post'], '/email', [MessageController::class, 'emailGateway'])->name('email');

        // Push Notification Dispatcher
        Route::match(['get', 'post'], '/push', [MessageController::class, 'pushGateway'])->name('push');

        // Campaign Reports
        Route::get('/reports', [MessageController::class, 'reports'])->name('reports');
    });

    // Exam Management (CBSE Pattern)
    Route::prefix('exams')->name('school.exams.')->group(function () {
        Route::get('/setup', [ExamController::class, 'setup'])->name('setup');
        Route::post('/setup', [ExamController::class, 'storeSetup'])->name('setup.store');
        Route::post('/setup/update/{id}', [ExamController::class, 'updateSetup'])->name('setup.update');
        Route::delete('/setup/delete/{id}', [ExamController::class, 'deleteSetup'])->name('setup.delete');

        Route::get('/subject-setup', [ExamController::class, 'subjectSetup'])->name('subject_setup');
        Route::post('/subject-setup', [ExamController::class, 'storeSubjectSetup'])->name('subject_setup.store');
        Route::post('/subject-setup/update/{id}', [ExamController::class, 'updateSubjectSetup'])->name('subject_setup.update');
        Route::delete('/subject-setup/delete/{id}', [ExamController::class, 'deleteSubjectSetup'])->name('subject_setup.delete');

        Route::match(['get', 'post'], '/marks-entry', [ExamController::class, 'marksEntry'])->name('marks_entry');
        Route::post('/marks-entry/fetch', [ExamController::class, 'fetchStudentsForMarks'])->name('marks_entry.fetch');
        Route::post('/marks-entry/store', [ExamController::class, 'storeMarks'])->name('marks_entry.store');

        Route::get('/grade-setup', [ExamController::class, 'gradeSetup'])->name('grade_setup');
        Route::post('/grade-setup', [ExamController::class, 'storeGrade'])->name('grade_setup.store');
        Route::post('/grade-setup/update/{id}', [ExamController::class, 'updateGrade'])->name('grade_setup.update');
        Route::delete('/grade-setup/delete/{id}', [ExamController::class, 'deleteGrade'])->name('grade_setup.delete');

        Route::match(['get', 'post'], '/result-generation', [ExamController::class, 'resultGeneration'])->name('result_generation');
        Route::post('/result-generation/process', [ExamController::class, 'processResults'])->name('result_generation.process');

        Route::match(['get', 'post'], '/admit-card', [ExamController::class, 'admitCard'])->name('admit_card');
        Route::post('/admit-card/settings', [ExamController::class, 'storeAdmitCardSettings'])->name('admit_card.store_settings');
        Route::get('/admit-card/print/{student_id}', [ExamController::class, 'printAdmitCard'])->name('admit_card.print');

        Route::match(['get', 'post'], '/report-card', [ExamController::class, 'reportCard'])->name('report_card');
        Route::get('/report-card/view/{student_id}', [ExamController::class, 'viewReportCard'])->name('report_card.view');
        Route::post('/report-card/store-settings', [ExamController::class, 'storeReportCardSettings'])->name('report_card.store_settings');

        Route::match(['get', 'post'], '/ranking', [ExamController::class, 'ranking'])->name('ranking');
        Route::match(['get', 'post'], '/analytics', [ExamController::class, 'analytics'])->name('analytics');

        // Annual Exam Result & Certificate Management
        Route::match(['get', 'post'], '/annual', [ExamController::class, 'annualResults'])->name('annual');
        Route::post('/annual/weightage', [ExamController::class, 'storeAnnualWeightages'])->name('annual.weightage');
        Route::post('/annual/compile', [ExamController::class, 'compileAnnualResults'])->name('annual.compile');
        Route::post('/annual/store-settings', [ExamController::class, 'storeAnnualReportCardSettings'])->name('annual.store_settings');
        Route::post('/annual/store-certificate', [ExamController::class, 'storeAnnualCertificateSettings'])->name('annual.store_certificate');
        Route::post('/annual/toggle-publish', [ExamController::class, 'togglePublishAnnualResults'])->name('annual.toggle_publish');

        // Printable and bulk views
        Route::get('/annual/report-card/{student_id}', [ExamController::class, 'viewAnnualReportCard'])->name('annual.report_card.view');
        Route::get('/annual/certificate/{student_id}', [ExamController::class, 'viewAnnualCertificate'])->name('annual.certificate.view');
        Route::get('/annual/bulk-report-cards', [ExamController::class, 'bulkAnnualReportCards'])->name('annual.bulk_report_cards');
        Route::get('/annual/bulk-certificates', [ExamController::class, 'bulkAnnualCertificates'])->name('annual.bulk_certificates');
    });

    // Human Resource Module
    Route::prefix('hr')->group(function () {
        // HR Setup (Departments & Designations)
        Route::get('/setup', [HrSetupController::class, 'index'])->name('school.hr.setup');
        Route::post('/setup/departments/store', [HrSetupController::class, 'storeDepartment']);
        Route::post('/setup/departments/update/{id}', [HrSetupController::class, 'updateDepartment']);
        Route::delete('/setup/departments/delete/{id}', [HrSetupController::class, 'deleteDepartment']);
        Route::post('/setup/designations/store', [HrSetupController::class, 'storeDesignation']);
        Route::post('/setup/designations/update/{id}', [HrSetupController::class, 'updateDesignation']);
        Route::delete('/setup/designations/delete/{id}', [HrSetupController::class, 'deleteDesignation']);

        // Employees
        Route::get('/employees', [EmployeeController::class, 'index'])->name('school.employees.index');
        Route::get('/employees/create', [EmployeeController::class, 'create'])->name('school.employees.create');
        Route::post('/employees/store', [EmployeeController::class, 'store']);
        Route::get('/employees/{id}', [EmployeeController::class, 'show'])->name('school.employees.show');
        Route::get('/employees/{id}/edit', [EmployeeController::class, 'edit'])->name('school.employees.edit');
        Route::put('/employees/{id}/edit', [EmployeeController::class, 'update']);
        Route::delete('/employees/delete/{id}', [EmployeeController::class, 'destroy']);
        Route::post('/employees/{id}/increment', [EmployeeController::class, 'storeIncrement']);
        Route::post('/employees/{id}/promotion', [EmployeeController::class, 'storePromotion']);
        Route::get('/employees/{id}/experience-letter', [EmployeeController::class, 'experienceLetter']);

        // Leave Management
        Route::get('/leaves', [LeaveController::class, 'index'])->name('school.hr.leaves');
        Route::post('/leaves/store', [LeaveController::class, 'store']);
        Route::post('/leaves/status/{id}', [LeaveController::class, 'updateStatus']);

        // Payroll
        Route::get('/payroll', [PayrollController::class, 'index'])->name('school.hr.payroll');
        Route::post('/payroll/generate', [PayrollController::class, 'generate']);
        Route::post('/payroll/update-details/{id}', [PayrollController::class, 'updateSalaryDetails']);
        Route::post('/payroll/pay/{id}', [PayrollController::class, 'pay']);
        Route::get('/payroll/payslip/{id}', [PayrollController::class, 'payslip']);

        // Attendance
        Route::get('/attendance', [EmployeeAttendanceController::class, 'index'])->name('school.hr.attendance');
        Route::post('/attendance/store', [EmployeeAttendanceController::class, 'store']);

        // Reports
        Route::get('/reports', [EmployeeController::class, 'reports'])->name('school.hr.reports');
    });

    // Office Expense Module
    Route::prefix('expense')->group(function () {
        // Categories
        Route::get('/categories', [ExpenseController::class, 'categories'])->name('school.expense.categories');
        Route::post('/categories', [ExpenseController::class, 'storeCategory'])->name('school.expense.categories.store');
        Route::post('/categories/update/{id}', [ExpenseController::class, 'updateCategory'])->name('school.expense.categories.update');
        Route::delete('/categories/delete/{id}', [ExpenseController::class, 'deleteCategory'])->name('school.expense.categories.delete');

        // Vendors
        Route::get('/vendors', [ExpenseController::class, 'vendors'])->name('school.expense.vendors');
        Route::post('/vendors', [ExpenseController::class, 'storeVendor'])->name('school.expense.vendors.store');
        Route::post('/vendors/update/{id}', [ExpenseController::class, 'updateVendor'])->name('school.expense.vendors.update');
        Route::delete('/vendors/delete/{id}', [ExpenseController::class, 'deleteVendor'])->name('school.expense.vendors.delete');

        // Expense Entries
        Route::get('/entries', [ExpenseController::class, 'entries'])->name('school.expense.entries');
        Route::post('/entries', [ExpenseController::class, 'storeEntry'])->name('school.expense.entries.store');
        Route::post('/entries/update/{id}', [ExpenseController::class, 'updateEntry'])->name('school.expense.entries.update');
        Route::delete('/entries/delete/{id}', [ExpenseController::class, 'deleteEntry'])->name('school.expense.entries.delete');

        // Approvals
        Route::get('/approvals', [ExpenseController::class, 'approvals'])->name('school.expense.approvals');
        Route::post('/approvals/process/{id}', [ExpenseController::class, 'processApproval'])->name('school.expense.approvals.process');

        // Reports
        Route::get('/reports', [ExpenseController::class, 'reports'])->name('school.expense.reports');
    });

    // Inventory Management Module
    Route::prefix('inventory')->group(function () {
        // Categories
        Route::get('/categories', [InventoryController::class, 'categories'])->name('school.inventory.categories');
        Route::post('/categories', [InventoryController::class, 'storeCategory'])->name('school.inventory.categories.store');
        Route::post('/categories/update/{id}', [InventoryController::class, 'updateCategory'])->name('school.inventory.categories.update');
        Route::delete('/categories/delete/{id}', [InventoryController::class, 'deleteCategory'])->name('school.inventory.categories.delete');

        // Items
        Route::get('/items', [InventoryController::class, 'items'])->name('school.inventory.items');
        Route::post('/items', [InventoryController::class, 'storeItem'])->name('school.inventory.items.store');
        Route::post('/items/update/{id}', [InventoryController::class, 'updateItem'])->name('school.inventory.items.update');
        Route::delete('/items/delete/{id}', [InventoryController::class, 'deleteItem'])->name('school.inventory.items.delete');

        // Vendors
        Route::get('/vendors', [InventoryController::class, 'vendors'])->name('school.inventory.vendors');
        Route::post('/vendors', [InventoryController::class, 'storeVendor'])->name('school.inventory.vendors.store');
        Route::post('/vendors/update/{id}', [InventoryController::class, 'updateVendor'])->name('school.inventory.vendors.update');
        Route::delete('/vendors/delete/{id}', [InventoryController::class, 'deleteVendor'])->name('school.inventory.vendors.delete');

        // Purchase Entries
        Route::get('/purchases', [InventoryController::class, 'purchases'])->name('school.inventory.purchases');
        Route::post('/purchases', [InventoryController::class, 'storePurchase'])->name('school.inventory.purchases.store');
        Route::post('/purchases/update/{id}', [InventoryController::class, 'updatePurchase'])->name('school.inventory.purchases.update');
        Route::delete('/purchases/delete/{id}', [InventoryController::class, 'deletePurchase'])->name('school.inventory.purchases.delete');

        // Stock In
        Route::get('/stock-in', [InventoryController::class, 'stockIn'])->name('school.inventory.stock_in');
        Route::post('/stock-in', [InventoryController::class, 'storeStockIn'])->name('school.inventory.stock_in.store');
        Route::delete('/stock-in/delete/{id}', [InventoryController::class, 'deleteStockIn'])->name('school.inventory.stock_in.delete');

        // Stock Out
        Route::get('/stock-out', [InventoryController::class, 'stockOut'])->name('school.inventory.stock_out');
        Route::post('/stock-out', [InventoryController::class, 'storeStockOut'])->name('school.inventory.stock_out.store');
        Route::delete('/stock-out/delete/{id}', [InventoryController::class, 'deleteStockOut'])->name('school.inventory.stock_out.delete');

        // Reports
        Route::get('/reports', [InventoryController::class, 'reports'])->name('school.inventory.reports');
    });

    // Library Management Module
    Route::prefix('library')->group(function () {
        // Books
        Route::get('/books', [LibraryController::class, 'books'])->name('school.library.books');
        Route::post('/books', [LibraryController::class, 'storeBook'])->name('school.library.books.store');
        Route::post('/books/update/{id}', [LibraryController::class, 'updateBook'])->name('school.library.books.update');
        Route::delete('/books/delete/{id}', [LibraryController::class, 'deleteBook'])->name('school.library.books.delete');

        // Issues & Returns
        Route::get('/issues', [LibraryController::class, 'issueList'])->name('school.library.issues');
        Route::post('/issues', [LibraryController::class, 'storeIssue'])->name('school.library.issues.store');
        Route::get('/returns', [LibraryController::class, 'returnList'])->name('school.library.returns');
        Route::post('/returns', [LibraryController::class, 'storeReturn'])->name('school.library.returns.store');

        // Fines
        Route::get('/fines', [LibraryController::class, 'fines'])->name('school.library.fines');
        Route::post('/fines/pay/{id}', [LibraryController::class, 'payFine'])->name('school.library.fines.pay');

        // Reports
        Route::get('/reports', [LibraryController::class, 'reports'])->name('school.library.reports');
    });

    // Certificate Management Module
    Route::prefix('certificates')->group(function () {
        Route::get('/templates', [CertificateController::class, 'templates'])->name('school.certificates.templates');
        Route::post('/templates', [CertificateController::class, 'storeTemplate'])->name('school.certificates.templates.store');
        Route::post('/templates/update/{id}', [CertificateController::class, 'updateTemplate'])->name('school.certificates.templates.update');
        Route::delete('/templates/delete/{id}', [CertificateController::class, 'deleteTemplate'])->name('school.certificates.templates.delete');

        Route::get('/issue/{type?}', [CertificateController::class, 'issueForm'])->name('school.certificates.issue_form');
        Route::post('/issue', [CertificateController::class, 'issue'])->name('school.certificates.issue');
        Route::post('/preview', [CertificateController::class, 'compilePreview'])->name('school.certificates.preview');
        Route::get('/print/{id}', [CertificateController::class, 'print'])->name('school.certificates.print');
    });

    // ID Card Management Module
    Route::prefix('id-cards')->group(function () {
        Route::get('/settings', [IdCardController::class, 'settings'])->name('school.id_cards.settings');
        Route::post('/settings', [IdCardController::class, 'saveSettings'])->name('school.id_cards.settings.save');

        Route::get('/templates', [IdCardController::class, 'templates'])->name('school.id_cards.templates');
        Route::post('/templates', [IdCardController::class, 'storeTemplate'])->name('school.id_cards.templates.store');
        Route::post('/templates/update/{id}', [IdCardController::class, 'updateTemplate'])->name('school.id_cards.templates.update');
        Route::delete('/templates/delete/{id}', [IdCardController::class, 'deleteTemplate'])->name('school.id_cards.templates.delete');

        Route::match(['get', 'post'], '/student', [IdCardController::class, 'studentCard'])->name('school.id_cards.student');
        Route::post('/student/issue', [IdCardController::class, 'issueStudentCard'])->name('school.id_cards.student.issue');

        Route::match(['get', 'post'], '/staff', [IdCardController::class, 'staffCard'])->name('school.id_cards.staff');
        Route::post('/staff/issue', [IdCardController::class, 'issueStaffCard'])->name('school.id_cards.staff.issue');

        Route::get('/qr-code', [IdCardController::class, 'qrCode'])->name('school.id_cards.qrcode');
        Route::get('/barcode', [IdCardController::class, 'barcode'])->name('school.id_cards.barcode');

        Route::get('/bulk', [IdCardController::class, 'bulkPrint'])->name('school.id_cards.bulk');
        Route::post('/print-bulk', [IdCardController::class, 'printBulk'])->name('school.id_cards.print_bulk');
        Route::get('/print/{id}', [IdCardController::class, 'printCard'])->name('school.id_cards.print');
        
        Route::get('/print-student/{id}', [IdCardController::class, 'printStudentCard'])->name('school.id_cards.print_student');
        Route::get('/print-staff/{id}', [IdCardController::class, 'printStaffCard'])->name('school.id_cards.print_staff');
    });

    // Ajax Routes
    Route::prefix('ajax')->name('school.ajax.')->group(function () {
        Route::get('/get-castes', [AjaxController::class, 'getCastes'])->name('get_castes');
        Route::get('/get-sections', [AjaxController::class, 'getSections'])->name('get_sections');
        Route::post('/store-religion', [AjaxController::class, 'storeReligion'])->name('store_religion');
        Route::post('/store-caste', [AjaxController::class, 'storeCaste'])->name('store_caste');
        Route::post('/store-occupation', [AjaxController::class, 'storeOccupation'])->name('store_occupation');
        Route::get('/fetch-family', [AjaxController::class, 'fetchFamily'])->name('fetch_family');
        Route::get('/get-next-roll-no', [AjaxController::class, 'getNextRollNo'])->name('get_next_roll_no');
        Route::get('/get-student-roll', [AjaxController::class, 'getStudentRoll'])->name('get_student_roll');
    });
});

