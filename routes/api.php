<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Api\MasterApiController;
use App\Http\Controllers\Api\PartnerApiController;
use App\Http\Controllers\Api\PublicOnboardingController;
use App\Http\Controllers\Api\SchoolApiController;
use App\Http\Controllers\Api\ModuleCrudApiController;
use App\Http\Controllers\Api\School\AdminAccessApiController;
use App\Http\Controllers\Api\School\FrontOfficeApiController;
use App\Http\Controllers\Api\School\AcademicApiController;
use App\Http\Controllers\Api\School\StudentApiController;
use App\Http\Controllers\Api\School\AttendanceApiController;
use App\Http\Controllers\Api\School\FeeApiController;
use App\Http\Controllers\Api\School\ExamApiController;
use App\Http\Controllers\Api\School\LmsApiController;
use App\Http\Controllers\Api\School\OperationsApiController;
use App\Http\Controllers\Api\School\CampusApiController;

// Public Website APIs
Route::get('/public/plans', [MasterApiController::class, 'publicPlans']);
Route::get('/public/site', [MasterApiController::class, 'publicSite']);
Route::get('/public/blogs', [MasterApiController::class, 'publicBlogs']);
Route::get('/public/blogs/{slug}', [MasterApiController::class, 'publicBlogDetail']);
Route::get('/public/promotions', [MasterApiController::class, 'publicPromotions']);
Route::get('/public/verify-referral', [PublicOnboardingController::class, 'verifyReferral']);
Route::post('/public/onboard-school', [PublicOnboardingController::class, 'onboard']);
Route::post('/public/onboard/initiate-qr', [PublicOnboardingController::class, 'initiateQr']);
Route::get('/public/onboard/order-status', [PublicOnboardingController::class, 'checkOrderStatus']);
Route::post('/public/onboard/verify-qr', [PublicOnboardingController::class, 'verifyAndOnboard']);

Route::post('/school/renew/initiate', [PublicOnboardingController::class, 'initiateRenewal']);
Route::get('/school/renew/status', [PublicOnboardingController::class, 'checkRenewalStatus']);
Route::post('/school/renew/verify', [PublicOnboardingController::class, 'verifyRenewal']);

// Partner Portal APIs
Route::prefix('partner')->group(function () {
    Route::post('/login', [PartnerApiController::class, 'login']);
    Route::post('/logout', [PartnerApiController::class, 'logout']);
    Route::get('/dashboard', [PartnerApiController::class, 'dashboard']);
});

// Master Portal (SaaS Super Admin) APIs
Route::prefix('master')->group(function () {
    Route::get('/me', [MasterApiController::class, 'me']);
    Route::post('/login', [MasterApiController::class, 'login']);
    Route::post('/logout', [MasterApiController::class, 'logout']);
    Route::get('/dashboard', [MasterApiController::class, 'dashboard']);
    Route::post('/schools', [MasterApiController::class, 'createSchool']);
    Route::post('/schools/{id}/renew', [MasterApiController::class, 'renewSchool']);
    Route::post('/plans', [MasterApiController::class, 'storePlan']);
    Route::put('/plans/{id}', [MasterApiController::class, 'updatePlan']);
    Route::delete('/plans/{id}', [MasterApiController::class, 'deletePlan']);
    Route::post('/partners', [MasterApiController::class, 'storePartner']);
    Route::delete('/partners/{id}', [MasterApiController::class, 'deletePartner']);
    Route::post('/passbooks/{id}/payout', [MasterApiController::class, 'payoutPassbook']);
    Route::get('/site-settings', [MasterApiController::class, 'getSiteSettings']);
    Route::post('/site-settings', [MasterApiController::class, 'updateSiteSettings']);
    Route::post('/blogs', [MasterApiController::class, 'storeBlog']);
    Route::put('/blogs/{id}', [MasterApiController::class, 'updateBlog']);
    Route::delete('/blogs/{id}', [MasterApiController::class, 'deleteBlog']);
    Route::post('/promotions', [MasterApiController::class, 'storePromotion']);
    Route::delete('/promotions/{id}', [MasterApiController::class, 'deletePromotion']);
});

// School Tenant ERP APIs
Route::prefix('school')->group(function () {
    Route::get('/public-schools', [SchoolApiController::class, 'publicSchools']);
    Route::post('/select-school', [SchoolApiController::class, 'selectSchool']);
    Route::get('/public-site/{schoolCode}', [SchoolApiController::class, 'publicSite']);
    Route::post('/public-site/{schoolCode}/enquiry', [SchoolApiController::class, 'publicSiteEnquiry']);
    Route::get('/website-cms', [SchoolApiController::class, 'websiteCms']);
    Route::post('/website-cms', [SchoolApiController::class, 'updateWebsiteCms']);
    Route::get('/me', [SchoolApiController::class, 'me']);
    Route::post('/login', [SchoolApiController::class, 'login']);
    Route::post('/logout', [SchoolApiController::class, 'logout']);
    Route::post('/switch-session', [SchoolApiController::class, 'switchSession']);
    Route::get('/dashboard', [SchoolApiController::class, 'dashboard']);
    Route::get('/students', [SchoolApiController::class, 'students']);
    Route::get('/teachers', [SchoolApiController::class, 'teachers']);
    Route::get('/branches', [SchoolApiController::class, 'branches']);
    Route::get('/fees', [SchoolApiController::class, 'fees']);
    Route::get('/settings', [SchoolApiController::class, 'settings']);
    Route::post('/settings', [SchoolApiController::class, 'updateSettings']);
    Route::post('/settings/test-smtp', [SchoolApiController::class, 'testSmtp']);
    Route::post('/settings/test-sms', [SchoolApiController::class, 'testSms']);
    Route::get('/subscription', [SchoolApiController::class, 'subscription']);

    // Custom Domain Management APIs (Same as Shoppy)
    Route::prefix('domains')->group(function () {
        Route::get('/', [\App\Http\Controllers\Api\School\SchoolDomainController::class, 'getDomain']);
        Route::post('/', [\App\Http\Controllers\Api\School\SchoolDomainController::class, 'connectDomain']);
        Route::post('/{id}/verify', [\App\Http\Controllers\Api\School\SchoolDomainController::class, 'verifyDomain']);
        Route::post('/{id}/retry', [\App\Http\Controllers\Api\School\SchoolDomainController::class, 'retryDomain']);
        Route::delete('/{id}', [\App\Http\Controllers\Api\School\SchoolDomainController::class, 'removeDomain']);
    });

    Route::get('/profile', [SchoolApiController::class, 'profile']);
    Route::post('/profile', [SchoolApiController::class, 'updateProfile']);

    // Organization & Admin Access
    Route::get('/admin/branches', [AdminAccessApiController::class, 'branches']);
    Route::post('/admin/branches', [AdminAccessApiController::class, 'storeBranch']);
    Route::put('/admin/branches/{id}', [AdminAccessApiController::class, 'updateBranch']);
    Route::delete('/admin/branches/{id}', [AdminAccessApiController::class, 'destroyBranch']);

    Route::get('/admin/academic-sessions', [AdminAccessApiController::class, 'academicSessions']);
    Route::post('/admin/academic-sessions', [AdminAccessApiController::class, 'storeAcademicSession']);
    Route::put('/admin/academic-sessions/{id}', [AdminAccessApiController::class, 'updateAcademicSession']);
    Route::delete('/admin/academic-sessions/{id}', [AdminAccessApiController::class, 'destroyAcademicSession']);

    Route::get('/admin/audit-logs', [AdminAccessApiController::class, 'auditLogs']);

    Route::get('/admin/roles', [AdminAccessApiController::class, 'roles']);
    Route::post('/admin/roles', [AdminAccessApiController::class, 'storeRole']);
    Route::put('/admin/roles/{id}', [AdminAccessApiController::class, 'updateRole']);
    Route::delete('/admin/roles/{id}', [AdminAccessApiController::class, 'destroyRole']);

    Route::get('/admin/role-permissions', [AdminAccessApiController::class, 'rolePermissions']);
    Route::post('/admin/role-permissions', [AdminAccessApiController::class, 'updateRolePermissions']);

    Route::get('/admin/users', [AdminAccessApiController::class, 'users']);
    Route::post('/admin/users', [AdminAccessApiController::class, 'storeUser']);
    Route::put('/admin/users/{id}', [AdminAccessApiController::class, 'updateUser']);
    Route::delete('/admin/users/{id}', [AdminAccessApiController::class, 'destroyUser']);
    Route::post('/admin/user-roles', [AdminAccessApiController::class, 'updateUserRole']);
    Route::post('/admin/user-permissions', [AdminAccessApiController::class, 'updateUserPermissions']);

    // Front Office
    Route::get('/front-office/enquiries', [FrontOfficeApiController::class, 'enquiries']);
    Route::post('/front-office/enquiries', [FrontOfficeApiController::class, 'storeEnquiry']);
    Route::put('/front-office/enquiries/{id}', [FrontOfficeApiController::class, 'updateEnquiry']);
    Route::delete('/front-office/enquiries/{id}', [FrontOfficeApiController::class, 'destroyEnquiry']);

    Route::get('/front-office/followups', [FrontOfficeApiController::class, 'followups']);
    Route::post('/front-office/followups', [FrontOfficeApiController::class, 'storeFollowup']);
    Route::put('/front-office/followups/{id}', [FrontOfficeApiController::class, 'updateFollowup']);
    Route::delete('/front-office/followups/{id}', [FrontOfficeApiController::class, 'destroyFollowup']);

    Route::get('/front-office/reports', [FrontOfficeApiController::class, 'reports']);
    Route::get('/front-office/setup/religions', [FrontOfficeApiController::class, 'religions']);
    Route::post('/front-office/setup/religions', [FrontOfficeApiController::class, 'storeReligion']);
    Route::put('/front-office/setup/religions/{id}', [FrontOfficeApiController::class, 'updateReligion']);
    Route::delete('/front-office/setup/religions/{id}', [FrontOfficeApiController::class, 'destroyReligion']);

    Route::get('/front-office/setup/categories', [FrontOfficeApiController::class, 'categories']);
    Route::post('/front-office/setup/categories', [FrontOfficeApiController::class, 'storeCategory']);
    Route::put('/front-office/setup/categories/{id}', [FrontOfficeApiController::class, 'updateCategory']);
    Route::delete('/front-office/setup/categories/{id}', [FrontOfficeApiController::class, 'destroyCategory']);

    Route::get('/front-office/setup/castes', [FrontOfficeApiController::class, 'castes']);
    Route::post('/front-office/setup/castes', [FrontOfficeApiController::class, 'storeCaste']);
    Route::put('/front-office/setup/castes/{id}', [FrontOfficeApiController::class, 'updateCaste']);
    Route::delete('/front-office/setup/castes/{id}', [FrontOfficeApiController::class, 'destroyCaste']);

    Route::get('/front-office/setup/occupations', [FrontOfficeApiController::class, 'occupations']);
    Route::post('/front-office/setup/occupations', [FrontOfficeApiController::class, 'storeOccupation']);
    Route::put('/front-office/setup/occupations/{id}', [FrontOfficeApiController::class, 'updateOccupation']);
    Route::delete('/front-office/setup/occupations/{id}', [FrontOfficeApiController::class, 'destroyOccupation']);

    Route::get('/front-office/{type}', [FrontOfficeApiController::class, 'genericList']);
    Route::post('/front-office/{type}', [FrontOfficeApiController::class, 'genericStore']);
    Route::put('/front-office/{type}/{id}', [FrontOfficeApiController::class, 'genericUpdate']);
    Route::delete('/front-office/{type}/{id}', [FrontOfficeApiController::class, 'genericDestroy']);

    // Academic Master
    Route::prefix('academic')->group(function () {
        Route::get('/classes', [AcademicApiController::class, 'classes']);
        Route::post('/classes', [AcademicApiController::class, 'storeClass']);
        Route::put('/classes/{id}', [AcademicApiController::class, 'updateClass']);
        Route::delete('/classes/{id}', [AcademicApiController::class, 'destroyClass']);

        Route::get('/sections', [AcademicApiController::class, 'sections']);
        Route::post('/sections', [AcademicApiController::class, 'storeSection']);
        Route::put('/sections/{id}', [AcademicApiController::class, 'updateSection']);
        Route::delete('/sections/{id}', [AcademicApiController::class, 'destroySection']);

        Route::get('/subjects', [AcademicApiController::class, 'subjects']);
        Route::post('/subjects', [AcademicApiController::class, 'storeSubject']);
        Route::put('/subjects/{id}', [AcademicApiController::class, 'updateSubject']);
        Route::delete('/subjects/{id}', [AcademicApiController::class, 'destroySubject']);

        Route::get('/houses', [AcademicApiController::class, 'houses']);
        Route::post('/houses', [AcademicApiController::class, 'storeHouse']);
        Route::put('/houses/{id}', [AcademicApiController::class, 'updateHouse']);
        Route::delete('/houses/{id}', [AcademicApiController::class, 'destroyHouse']);

        Route::get('/periods', [AcademicApiController::class, 'periods']);
        Route::post('/periods', [AcademicApiController::class, 'storePeriod']);
        Route::put('/periods/{id}', [AcademicApiController::class, 'updatePeriod']);
        Route::delete('/periods/{id}', [AcademicApiController::class, 'destroyPeriod']);

        Route::get('/class-teachers', [AcademicApiController::class, 'classTeachers']);
        Route::post('/class-teachers', [AcademicApiController::class, 'storeClassTeacher']);
        Route::put('/class-teachers/{id}', [AcademicApiController::class, 'updateClassTeacher']);
        Route::delete('/class-teachers/{id}', [AcademicApiController::class, 'destroyClassTeacher']);

        Route::get('/subject-assignments', [AcademicApiController::class, 'subjectAssignments']);
        Route::post('/subject-assignments', [AcademicApiController::class, 'storeSubjectAssignment']);
        Route::delete('/subject-assignments/{classId}', [AcademicApiController::class, 'destroySubjectAssignment']);

        Route::get('/timetables', [AcademicApiController::class, 'timetables']);
        Route::post('/timetables', [AcademicApiController::class, 'storeTimetable']);
        Route::put('/timetables/{id}', [AcademicApiController::class, 'updateTimetable']);
        Route::delete('/timetables/{id}', [AcademicApiController::class, 'destroyTimetable']);
    });

    // Student Master
    Route::prefix('student')->group(function () {
        Route::get('/meta', [StudentApiController::class, 'meta']);
        Route::get('/registrations', [StudentApiController::class, 'registrations']);
        Route::post('/registrations', [StudentApiController::class, 'storeRegistration']);
        Route::post('/admissions', [StudentApiController::class, 'storeAdmission']);
        Route::post('/existing-admissions', [StudentApiController::class, 'storeExistingAdmission']);
        Route::get('/list', [StudentApiController::class, 'index']);
        Route::get('/families', [StudentApiController::class, 'families']);
        Route::get('/documents', [StudentApiController::class, 'documents']);
        Route::get('/{id}/documents', [StudentApiController::class, 'studentDocuments'])->whereNumber('id');
        Route::post('/{id}/documents', [StudentApiController::class, 'storeDocument'])->whereNumber('id');
        Route::delete('/documents/{docId}', [StudentApiController::class, 'destroyDocument']);
        Route::get('/actions', [StudentApiController::class, 'actionStudents']);
        Route::post('/actions/roll-order', [StudentApiController::class, 'updateRollOrder']);
        Route::post('/actions/section-transfer', [StudentApiController::class, 'sectionTransfer']);
        Route::post('/actions/class-upgrade', [StudentApiController::class, 'classUpgrade']);
        Route::post('/actions/status', [StudentApiController::class, 'updateStudentStatus']);
        Route::get('/next-roll-no', [StudentApiController::class, 'nextRollNo']);
        Route::get('/teachers', [StudentApiController::class, 'teachers']);
        Route::get('/{id}', [StudentApiController::class, 'show'])->whereNumber('id');
        Route::put('/{id}', [StudentApiController::class, 'update'])->whereNumber('id');
    });

    // Attendance Master
    Route::prefix('attendance')->group(function () {
        Route::get('/student', [AttendanceApiController::class, 'studentAttendance']);
        Route::post('/student', [AttendanceApiController::class, 'storeStudentAttendance']);
        Route::get('/teacher', [AttendanceApiController::class, 'teacherAttendance']);
        Route::post('/teacher', [AttendanceApiController::class, 'storeTeacherAttendance']);
        Route::get('/staff', [AttendanceApiController::class, 'staffAttendance']);
        Route::post('/staff', [AttendanceApiController::class, 'storeStaffAttendance']);
        Route::get('/rfid', [AttendanceApiController::class, 'rfidAttendance']);
        Route::post('/rfid', [AttendanceApiController::class, 'storeRfidAttendance']);
        Route::get('/biometric', [AttendanceApiController::class, 'biometricLogs']);
        Route::get('/reports', [AttendanceApiController::class, 'reports']);
        Route::get('/student-leaves', [AttendanceApiController::class, 'studentLeaves']);
        Route::post('/student-leaves/{id}/review', [AttendanceApiController::class, 'reviewStudentLeave']);
        Route::get('/holidays', [AttendanceApiController::class, 'holidays']);
        Route::post('/holidays', [AttendanceApiController::class, 'storeHoliday']);
        Route::put('/holidays/{id}', [AttendanceApiController::class, 'updateHoliday']);
        Route::delete('/holidays/{id}', [AttendanceApiController::class, 'destroyHoliday']);
    });

    // Fee Master
    Route::prefix('fees')->group(function () {
        Route::get('/demand-slip', [FeeApiController::class, 'demandSlipStudents']);
        Route::post('/demand-slip/generate', [FeeApiController::class, 'generateDemandSlips']);
        Route::get('/dues-list', [FeeApiController::class, 'duesList']);
        Route::get('/collections', [FeeApiController::class, 'collections']);
        Route::get('/collections/student-due/{studentId}', [FeeApiController::class, 'studentDue']);
        Route::post('/collections', [FeeApiController::class, 'collectFee']);
        Route::get('/reports', [FeeApiController::class, 'reports']);
        Route::get('/{type}', [FeeApiController::class, 'listMaster']);
        Route::post('/{type}', [FeeApiController::class, 'storeMaster']);
        Route::put('/{type}/{id}', [FeeApiController::class, 'updateMaster']);
        Route::delete('/{type}/{id}', [FeeApiController::class, 'destroyMaster']);
    });

    // Exams & Marks
    Route::prefix('exams')->group(function () {
        Route::get('/setup', [ExamApiController::class, 'exams']);
        Route::post('/setup', [ExamApiController::class, 'storeExam']);
        Route::put('/setup/{id}', [ExamApiController::class, 'updateExam']);
        Route::delete('/setup/{id}', [ExamApiController::class, 'destroyExam']);

        Route::get('/subjects', [ExamApiController::class, 'examSubjects']);
        Route::post('/subjects', [ExamApiController::class, 'storeExamSubject']);
        Route::put('/subjects/{id}', [ExamApiController::class, 'updateExamSubject']);
        Route::delete('/subjects/{id}', [ExamApiController::class, 'destroyExamSubject']);

        Route::get('/grades', [ExamApiController::class, 'grades']);
        Route::post('/grades', [ExamApiController::class, 'storeGrade']);
        Route::put('/grades/{id}', [ExamApiController::class, 'updateGrade']);
        Route::delete('/grades/{id}', [ExamApiController::class, 'destroyGrade']);

        Route::get('/marks', [ExamApiController::class, 'marksMeta']);
        Route::post('/marks', [ExamApiController::class, 'storeMarks']);

        Route::get('/admit-cards', [ExamApiController::class, 'admitCards']);
        Route::get('/results', [ExamApiController::class, 'results']);
        Route::post('/results/generate', [ExamApiController::class, 'generateResults']);
        Route::get('/report-card', [ExamApiController::class, 'reportCard']);
        Route::get('/analytics', [ExamApiController::class, 'analytics']);
        Route::get('/annual', [ExamApiController::class, 'annualResults']);
    });

    // LMS: Homework, Question Desk, Video, Live, Online Test
    Route::prefix('lms')->group(function () {
        Route::get('/homeworks', [LmsApiController::class, 'homeworks']);
        Route::post('/homeworks', [LmsApiController::class, 'storeHomework']);
        Route::put('/homeworks/{id}', [LmsApiController::class, 'updateHomework']);
        Route::delete('/homeworks/{id}', [LmsApiController::class, 'destroyHomework']);
        Route::get('/homework-submissions', [LmsApiController::class, 'homeworkSubmissions']);
        Route::post('/homework-submissions/{id}/review', [LmsApiController::class, 'reviewSubmission']);

        Route::get('/questions', [LmsApiController::class, 'questions']);
        Route::post('/questions', [LmsApiController::class, 'storeQuestion']);
        Route::post('/questions/{id}/reply', [LmsApiController::class, 'replyQuestion']);
        Route::get('/question-categories', [LmsApiController::class, 'questionCategories']);
        Route::post('/question-categories', [LmsApiController::class, 'storeQuestionCategory']);
        Route::delete('/question-categories/{id}', [LmsApiController::class, 'destroyQuestionCategory']);

        Route::get('/video/{type}', [LmsApiController::class, 'videoModule']);
        Route::post('/video/{type}', [LmsApiController::class, 'storeVideoModule']);
        Route::put('/video/{type}/{id}', [LmsApiController::class, 'updateVideoModule']);
        Route::delete('/video/{type}/{id}', [LmsApiController::class, 'destroyVideoModule']);

        Route::get('/live-classes', [LmsApiController::class, 'liveClasses']);
        Route::post('/live-classes', [LmsApiController::class, 'storeLiveClass']);
        Route::delete('/live-classes/{id}', [LmsApiController::class, 'destroyLiveClass']);
        Route::get('/live-recordings', [LmsApiController::class, 'liveRecordings']);
        Route::post('/live-recordings', [LmsApiController::class, 'storeLiveRecording']);
        Route::delete('/live-recordings/{id}', [LmsApiController::class, 'destroyLiveRecording']);

        Route::get('/question-bank', [LmsApiController::class, 'questionBank']);
        Route::post('/question-bank', [LmsApiController::class, 'storeQuestionBank']);
        Route::put('/question-bank/{id}', [LmsApiController::class, 'updateQuestionBank']);
        Route::delete('/question-bank/{id}', [LmsApiController::class, 'destroyQuestionBank']);

        Route::get('/online-tests', [LmsApiController::class, 'onlineTests']);
        Route::post('/online-tests', [LmsApiController::class, 'storeOnlineTest']);
        Route::put('/online-tests/{id}', [LmsApiController::class, 'updateOnlineTest']);
        Route::delete('/online-tests/{id}', [LmsApiController::class, 'destroyOnlineTest']);
        Route::get('/online-test-results', [LmsApiController::class, 'testResults']);
    });

    // HR, Expense, Inventory, Library
    Route::prefix('hr')->group(function () {
        Route::get('/setup', [OperationsApiController::class, 'hrSetup']);
        Route::post('/setup/{type}', [OperationsApiController::class, 'storeHrSetup']);
        Route::delete('/setup/{type}/{id}', [OperationsApiController::class, 'destroyHrSetup']);

        Route::get('/employees', [OperationsApiController::class, 'employees']);
        Route::post('/employees', [OperationsApiController::class, 'storeEmployee']);
        Route::put('/employees/{id}', [OperationsApiController::class, 'updateEmployee']);
        Route::delete('/employees/{id}', [OperationsApiController::class, 'destroyEmployee']);

        Route::get('/leaves', [OperationsApiController::class, 'leaves']);
        Route::post('/leaves', [OperationsApiController::class, 'storeLeave']);
        Route::post('/leaves/{id}/status', [OperationsApiController::class, 'updateLeaveStatus']);

        Route::get('/payrolls', [OperationsApiController::class, 'payrolls']);
        Route::post('/payrolls/generate', [OperationsApiController::class, 'generatePayroll']);
        Route::post('/payrolls/{id}/pay', [OperationsApiController::class, 'payPayroll']);

        Route::get('/reports', [OperationsApiController::class, 'hrReports']);
    });

    Route::prefix('expense')->group(function () {
        Route::get('/{type}', [OperationsApiController::class, 'expenseModule']);
        Route::post('/{type}', [OperationsApiController::class, 'storeExpenseModule']);
        Route::put('/{type}/{id}', [OperationsApiController::class, 'updateExpenseModule']);
        Route::delete('/{type}/{id}', [OperationsApiController::class, 'destroyExpenseModule']);
    });

    Route::prefix('inventory')->group(function () {
        Route::get('/{type}', [OperationsApiController::class, 'inventoryModule']);
        Route::post('/{type}', [OperationsApiController::class, 'storeInventoryModule']);
        Route::put('/{type}/{id}', [OperationsApiController::class, 'updateInventoryModule']);
        Route::delete('/{type}/{id}', [OperationsApiController::class, 'destroyInventoryModule']);
    });

    Route::prefix('library')->group(function () {
        Route::get('/{type}', [OperationsApiController::class, 'libraryModule']);
        Route::post('/{type}', [OperationsApiController::class, 'storeLibraryModule']);
        Route::put('/{type}/{id}', [OperationsApiController::class, 'updateLibraryModule']);
        Route::delete('/{type}/{id}', [OperationsApiController::class, 'destroyLibraryModule']);
    });

    // Transport, Hostel, Certificates, ID Cards, Message Center
    Route::prefix('transport')->group(function () {
        Route::get('/{type}', [CampusApiController::class, 'transportModule']);
        Route::post('/{type}', [CampusApiController::class, 'storeTransportModule']);
        Route::put('/{type}/{id}', [CampusApiController::class, 'updateTransportModule']);
        Route::delete('/{type}/{id}', [CampusApiController::class, 'destroyTransportModule']);
    });

    Route::prefix('hostel')->group(function () {
        Route::get('/{type}', [CampusApiController::class, 'hostelModule']);
        Route::post('/{type}', [CampusApiController::class, 'storeHostelModule']);
        Route::put('/{type}/{id}', [CampusApiController::class, 'updateHostelModule']);
        Route::delete('/{type}/{id}', [CampusApiController::class, 'destroyHostelModule']);
    });

    Route::prefix('certificates')->group(function () {
        Route::get('/templates', [CampusApiController::class, 'certificateTemplates']);
        Route::post('/templates', [CampusApiController::class, 'storeCertificateTemplate']);
        Route::put('/templates/{id}', [CampusApiController::class, 'updateCertificateTemplate']);
        Route::delete('/templates/{id}', [CampusApiController::class, 'destroyCertificateTemplate']);
        Route::get('/', [CampusApiController::class, 'certificates']);
        Route::post('/', [CampusApiController::class, 'issueCertificate']);
    });

    Route::prefix('id-cards')->group(function () {
        Route::get('/settings', [CampusApiController::class, 'idCardSettings']);
        Route::post('/settings', [CampusApiController::class, 'saveIdCardSettings']);
        Route::get('/', [CampusApiController::class, 'idCards']);
        Route::post('/', [CampusApiController::class, 'issueIdCard']);
    });

    Route::prefix('messages')->group(function () {
        Route::get('/templates', [CampusApiController::class, 'messageTemplates']);
        Route::post('/templates', [CampusApiController::class, 'storeMessageTemplate']);
        Route::put('/templates/{id}', [CampusApiController::class, 'updateMessageTemplate']);
        Route::delete('/templates/{id}', [CampusApiController::class, 'destroyMessageTemplate']);
        Route::post('/send', [CampusApiController::class, 'sendMessageCampaign']);
        Route::get('/logs', [CampusApiController::class, 'messageLogs']);
    });

    // Unified CRUD API for all School ERP Modules
    Route::prefix('modules/{module}')->group(function () {
        Route::get('/', [ModuleCrudApiController::class, 'index']);
        Route::post('/', [ModuleCrudApiController::class, 'store']);
        Route::put('/{id}', [ModuleCrudApiController::class, 'update']);
        Route::delete('/{id}', [ModuleCrudApiController::class, 'destroy']);
    });
});

// Parent & Student Portal APIs (Web Session + Mobile App Bearer Token)
Route::prefix('portal')->group(function () {
    Route::post('/login', [\App\Http\Controllers\Api\School\PortalApiController::class, 'login']);
    Route::get('/me', [\App\Http\Controllers\Api\School\PortalApiController::class, 'me']);
    Route::post('/logout', [\App\Http\Controllers\Api\School\PortalApiController::class, 'logout']);
    Route::get('/dashboard', [\App\Http\Controllers\Api\School\PortalApiController::class, 'dashboard']);
    Route::post('/homework/{homeworkId}/submit', [\App\Http\Controllers\Api\School\PortalApiController::class, 'submitHomework']);
    Route::post('/leaves', [\App\Http\Controllers\Api\School\PortalApiController::class, 'applyLeave']);
    Route::post('/complaints', [\App\Http\Controllers\Api\School\PortalApiController::class, 'storeComplaint']);
    Route::post('/notifications/read', [\App\Http\Controllers\Api\School\PortalApiController::class, 'markNotificationsRead']);
    Route::get('/receipt/{collectionId}', [\App\Http\Controllers\Api\School\PortalApiController::class, 'receipt']);
    Route::get('/report-card/{examId}', [\App\Http\Controllers\Api\School\PortalApiController::class, 'reportCard']);
});

// Unified Mobile App APIs (Parent, Student & Class Teacher)
Route::prefix('mobile')->group(function () {
    Route::prefix('auth')->group(function () {
        Route::post('/login', [\App\Http\Controllers\Api\Mobile\MobileAuthController::class, 'login']);
        Route::post('/refresh', [\App\Http\Controllers\Api\Mobile\MobileAuthController::class, 'refresh']);
        Route::get('/me', [\App\Http\Controllers\Api\Mobile\MobileAuthController::class, 'me']);
        Route::post('/logout', [\App\Http\Controllers\Api\Mobile\MobileAuthController::class, 'logout']);
        Route::post('/forgot-password', [\App\Http\Controllers\Api\Mobile\MobileAuthController::class, 'forgotPassword']);
        Route::post('/reset-password', [\App\Http\Controllers\Api\Mobile\MobileAuthController::class, 'resetPassword']);
        Route::post('/change-password', [\App\Http\Controllers\Api\Mobile\MobileAuthController::class, 'changePassword']);
    });

    Route::get('/profile', [\App\Http\Controllers\Api\Mobile\MobileAuthController::class, 'profile']);
    Route::post('/profile', [\App\Http\Controllers\Api\Mobile\MobileAuthController::class, 'updateProfile']);

    Route::post('/device-token', [\App\Http\Controllers\Api\Mobile\MobileAuthController::class, 'registerDeviceToken']);
    Route::delete('/device-token', [\App\Http\Controllers\Api\Mobile\MobileAuthController::class, 'removeDeviceToken']);
    Route::get('/notifications', [\App\Http\Controllers\Api\Mobile\MobileAuthController::class, 'notifications']);
    Route::post('/notifications/read', [\App\Http\Controllers\Api\Mobile\MobileAuthController::class, 'markNotificationsRead']);

    Route::prefix('teacher')->group(function () {
        Route::get('/dashboard', [\App\Http\Controllers\Api\Mobile\TeacherMobileApiController::class, 'dashboard']);
        Route::get('/students', [\App\Http\Controllers\Api\Mobile\TeacherMobileApiController::class, 'students']);
        Route::get('/students/{studentId}', [\App\Http\Controllers\Api\Mobile\TeacherMobileApiController::class, 'studentDetail'])->whereNumber('studentId');
        Route::post('/students/{studentId}/remarks', [\App\Http\Controllers\Api\Mobile\TeacherMobileApiController::class, 'addStudentRemark'])->whereNumber('studentId');

        Route::get('/attendance', [\App\Http\Controllers\Api\Mobile\TeacherMobileApiController::class, 'attendance']);
        Route::post('/attendance', [\App\Http\Controllers\Api\Mobile\TeacherMobileApiController::class, 'storeAttendance']);
        Route::get('/leaves', [\App\Http\Controllers\Api\Mobile\TeacherMobileApiController::class, 'leaves']);
        Route::post('/leaves/{id}/review', [\App\Http\Controllers\Api\Mobile\TeacherMobileApiController::class, 'reviewLeave'])->whereNumber('id');

        Route::get('/homeworks', [\App\Http\Controllers\Api\Mobile\TeacherMobileApiController::class, 'homeworks']);
        Route::post('/homeworks', [\App\Http\Controllers\Api\Mobile\TeacherMobileApiController::class, 'storeHomework']);
        Route::put('/homeworks/{id}', [\App\Http\Controllers\Api\Mobile\TeacherMobileApiController::class, 'updateHomework'])->whereNumber('id');
        Route::delete('/homeworks/{id}', [\App\Http\Controllers\Api\Mobile\TeacherMobileApiController::class, 'destroyHomework'])->whereNumber('id');
        Route::get('/homeworks/{id}/submissions', [\App\Http\Controllers\Api\Mobile\TeacherMobileApiController::class, 'homeworkSubmissions'])->whereNumber('id');
        Route::post('/submissions/{submissionId}/review', [\App\Http\Controllers\Api\Mobile\TeacherMobileApiController::class, 'reviewSubmission'])->whereNumber('submissionId');

        Route::get('/exams', [\App\Http\Controllers\Api\Mobile\TeacherMobileApiController::class, 'exams']);
        Route::get('/marks', [\App\Http\Controllers\Api\Mobile\TeacherMobileApiController::class, 'marks']);
        Route::post('/marks', [\App\Http\Controllers\Api\Mobile\TeacherMobileApiController::class, 'storeMarks']);
        Route::get('/analytics', [\App\Http\Controllers\Api\Mobile\TeacherMobileApiController::class, 'analytics']);

        Route::get('/communication', [\App\Http\Controllers\Api\Mobile\TeacherMobileApiController::class, 'communication']);
        Route::post('/notices', [\App\Http\Controllers\Api\Mobile\TeacherMobileApiController::class, 'storeNotice']);
        Route::post('/messages', [\App\Http\Controllers\Api\Mobile\TeacherMobileApiController::class, 'sendMessage']);
        Route::post('/meetings', [\App\Http\Controllers\Api\Mobile\TeacherMobileApiController::class, 'storeMeeting']);
        Route::post('/queries/{id}/reply', [\App\Http\Controllers\Api\Mobile\TeacherMobileApiController::class, 'replyQuery'])->whereNumber('id');

        Route::get('/birthdays', [\App\Http\Controllers\Api\Mobile\TeacherMobileApiController::class, 'birthdays']);
        Route::post('/birthdays/wish', [\App\Http\Controllers\Api\Mobile\TeacherMobileApiController::class, 'sendBirthdayWish']);
    });
});
