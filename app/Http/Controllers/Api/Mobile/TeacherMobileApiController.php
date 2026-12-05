<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\Controller;
use App\Models\ClassNotice;
use App\Models\Complaint;
use App\Models\Employee;
use App\Models\Exam;
use App\Models\ExamMark;
use App\Models\ExamSubject;
use App\Models\Grade;
use App\Models\Homework;
use App\Models\HomeworkAttachment;
use App\Models\HomeworkReview;
use App\Models\HomeworkSubmission;
use App\Models\Mark;
use App\Models\MessageLog;
use App\Models\Notice;
use App\Models\NotificationLog;
use App\Models\ParentTeacherMeeting;
use App\Models\ReportCard;
use App\Models\Result;
use App\Models\Setting;
use App\Models\Student;
use App\Models\StudentAcademic;
use App\Models\StudentAttendance;
use App\Models\StudentLeave;
use App\Models\StudentRemark;
use App\Models\Subject;
use App\Models\Timetable;
use App\Models\User;
use App\Services\BunnyStorageService;
use App\Services\MobileAuthService;
use App\Services\MobileNotificationService;
use App\Services\PortalBirthdayService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class TeacherMobileApiController extends Controller
{
    public function __construct(
        protected MobileAuthService $authService,
        protected MobileNotificationService $notificationService,
        protected PortalBirthdayService $birthdayService
    ) {}

    /**
     * Resolve authenticated Teacher context or abort with 401/403.
     */
    protected function requireTeacher(Request $request): array
    {
        $auth = $this->authService->resolveTokenSession($request);
        if (!$auth || ($auth['role'] ?? '') !== 'teacher' || empty($auth['user_id'])) {
            abort(response()->json(['success' => false, 'message' => 'Unauthorized teacher session.'], 401));
        }

        $user = User::with('role:id,name')->find($auth['user_id']);
        if (!$user || $user->status !== 'active') {
            abort(response()->json(['success' => false, 'message' => 'Teacher account inactive or not found.'], 403));
        }

        $school = app('current_school');
        $permissions = $this->authService->resolveUserPermissions($user);
        $scope = $this->authService->resolveTeacherScope($user);

        return compact('auth', 'user', 'school', 'permissions', 'scope');
    }

    /**
     * Query active students strictly scoped to the teacher's assigned classes & sections.
     */
    protected function scopedStudentsQuery(array $scope, ?int $classId = null, ?int $sectionId = null)
    {
        $sessionId = $scope['session_id'];
        $assigned = collect($scope['assigned_classes']);

        if ($classId) {
            if (!$this->authService->canTeacherAccessClassSection($scope, $classId, $sectionId)) {
                abort(response()->json(['success' => false, 'message' => 'Access denied for the requested class or section.'], 403));
            }
            $assigned = $assigned->filter(function ($p) use ($classId, $sectionId) {
                if ((int) $p['class_id'] !== $classId) {
                    return false;
                }
                return !$sectionId || (int) $p['section_id'] === $sectionId;
            });
        }

        if ($assigned->isEmpty()) {
            return Student::whereRaw('1 = 0');
        }

        $pairs = $assigned->values()->all();

        return Student::where('branch_id', $scope['branch_id'])
            ->where('status', 'active')
            ->whereHas('academics', function ($aq) use ($sessionId, $pairs) {
                $aq->where('status', 'studying')
                    ->when($sessionId, fn ($q) => $q->where('session_id', $sessionId))
                    ->where(function ($sub) use ($pairs) {
                        foreach ($pairs as $p) {
                            $sub->orWhere(function ($pairQ) use ($p) {
                                $pairQ->where('class_id', $p['class_id']);
                                if ((int) $p['section_id'] > 0) {
                                    $pairQ->where('section_id', $p['section_id']);
                                }
                            });
                        }
                    });
            });
    }

    protected function verifyStudentAccess(array $scope, int $studentId): Student
    {
        $student = $this->scopedStudentsQuery($scope)
            ->with(['currentAcademic.schoolClass:id,name', 'currentAcademic.section:id,name', 'family'])
            ->find($studentId);

        if (!$student) {
            abort(response()->json(['success' => false, 'message' => 'Student not found in your assigned classes.'], 403));
        }

        return $student;
    }

    /**
     * GET /api/mobile/teacher/dashboard
     */
    public function dashboard(Request $request): JsonResponse
    {
        $ctx = $this->requireTeacher($request);
        $user = $ctx['user'];
        $school = $ctx['school'];
        $scope = $ctx['scope'];
        $permissions = $ctx['permissions'];

        $settingsMap = Setting::where('school_id', $school->id)->pluck('key_value', 'key_name')->all();
        $tz = $this->birthdayService->resolveSchoolTimezone($school, $settingsMap);
        $now = Carbon::now($tz);
        $todayStr = $now->format('Y-m-d');

        $employee = Employee::with(['department:id,name', 'designation:id,name'])
            ->where('user_id', $user->id)
            ->first();

        $students = $this->scopedStudentsQuery($scope)
            ->with(['currentAcademic.schoolClass:id,name', 'currentAcademic.section:id,name'])
            ->get(['id', 'name', 'admission_no', 'photo', 'dob']);

        $studentIds = $students->pluck('id')->all();
        $totalStudents = $students->count();

        // Today's attendance summary across assigned students
        $todayAtt = !empty($studentIds)
            ? StudentAttendance::whereIn('student_id', $studentIds)
                ->whereDate('attendance_date', $todayStr)
                ->get(['student_id', 'status'])
            : collect();

        $presentCount = $todayAtt->where('status', 'present')->count();
        $absentCount = $todayAtt->where('status', 'absent')->count();
        $lateCount = $todayAtt->where('status', 'late')->count();
        $leaveCount = $todayAtt->whereIn('status', ['leave', 'half_day'])->count();
        $markedCount = $todayAtt->pluck('student_id')->unique()->count();

        // Pending homework reviews
        $assignedClassIds = $scope['assigned_class_ids'];
        $homeworkIds = !empty($assignedClassIds)
            ? Homework::where('branch_id', $scope['branch_id'])
                ->whereIn('class_id', $assignedClassIds)
                ->pluck('id')
                ->all()
            : [];

        $pendingSubmissionsCount = !empty($homeworkIds)
            ? HomeworkSubmission::whereIn('homework_id', $homeworkIds)
                ->where('status', 'submitted')
                ->whereDoesntHave('review')
                ->count()
            : 0;

        // Pending student leave requests
        StudentLeave::ensureTableExists();
        $pendingLeavesCount = !empty($studentIds)
            ? StudentLeave::whereIn('student_id', $studentIds)->where('status', 'pending')->count()
            : 0;

        // Upcoming exams for assigned classes
        $upcomingExams = !empty($assignedClassIds)
            ? Exam::where('branch_id', $scope['branch_id'])
                ->where(function ($q) use ($todayStr) {
                    $q->whereDate('exam_date', '>=', $todayStr)
                        ->orWhereHas('examSubjects', fn ($s) => $s->whereDate('exam_date', '>=', $todayStr));
                })
                ->with(['examSubjects' => fn ($q) => $q->whereIn('class_id', $assignedClassIds)->with('subject:id,name')])
                ->orderBy('exam_date')
                ->take(5)
                ->get()
                ->map(fn ($ex) => [
                    'id' => $ex->id,
                    'name' => $ex->name,
                    'exam_date' => $ex->exam_date?->format('Y-m-d'),
                    'subjects_count' => $ex->examSubjects->count(),
                ])
                ->values()
                ->all()
            : [];

        // Recent school & class notices
        ClassNotice::ensureTableExists();
        $schoolNotices = Notice::where('branch_id', $scope['branch_id'])
            ->latest('id')
            ->take(5)
            ->get(['id', 'title', 'description', 'created_at'])
            ->map(fn ($n) => [
                'id' => $n->id,
                'type' => 'school',
                'title' => $n->title,
                'description' => $n->description,
                'created_at' => $n->created_at?->setTimezone($tz)?->format('d M Y'),
            ]);

        $classNotices = !empty($assignedClassIds)
            ? ClassNotice::where('branch_id', $scope['branch_id'])
                ->whereIn('class_id', $assignedClassIds)
                ->latest('id')
                ->take(5)
                ->get()
                ->map(fn ($cn) => [
                    'id' => $cn->id,
                    'type' => 'class',
                    'title' => $cn->title,
                    'description' => $cn->description,
                    'created_at' => $cn->created_at?->setTimezone($tz)?->format('d M Y'),
                ])
            : collect();

        $announcements = $classNotices->concat($schoolNotices)->take(8)->values()->all();

        // Today's timetable for this teacher
        $todayDay = $now->format('l');
        $todaySchedule = Timetable::with(['schoolClass:id,name', 'section:id,name', 'subject:id,name', 'period:id,name,start_time,end_time'])
            ->whereIn('teacher_id', $scope['teacher_ids'])
            ->whereRaw('LOWER(day_of_week) = ?', [strtolower($todayDay)])
            ->get()
            ->sortBy(fn ($r) => $r->period?->start_time ?? '99:99:99')
            ->map(fn ($r) => [
                'id' => $r->id,
                'period' => $r->period?->name ?? 'Period',
                'start_time' => $r->period?->start_time ? substr((string) $r->period->start_time, 0, 5) : '',
                'end_time' => $r->period?->end_time ? substr((string) $r->period->end_time, 0, 5) : '',
                'subject' => $r->subject?->name ?? 'Subject',
                'class_name' => $r->schoolClass?->name ?? '',
                'section_name' => $r->section?->name ?? '',
                'room_no' => $r->room_no ?: '-',
            ])
            ->values()
            ->all();

        // Birthdays among assigned students
        $birthdays = $this->buildTeacherBirthdays($students, $tz, $now);

        // Unread notifications
        $unreadNotifs = NotificationLog::where('receiver_type', 'teacher')
            ->where('receiver_id', $user->id)
            ->where('status', 'unread')
            ->count();

        $recentNotifs = NotificationLog::where('receiver_type', 'teacher')
            ->where('receiver_id', $user->id)
            ->latest('id')
            ->take(10)
            ->get()
            ->map(fn ($n) => [
                'id' => $n->id,
                'title' => $n->title,
                'message' => $n->message,
                'is_read' => $n->status === 'read',
                'time' => $n->created_at?->setTimezone($tz)?->diffForHumans(),
            ])
            ->values()
            ->all();

        return response()->json([
            'success' => true,
            'message' => 'Teacher dashboard loaded.',
            'data' => [
                'timezone' => $tz,
                'today_date' => $todayStr,
                'teacher' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'mobile' => $user->mobile ?: ($employee?->mobile ?? ''),
                    'photo' => $user->photo ?: ($employee?->photo ?? null),
                    'role_name' => $user->role?->name ?? 'Class Teacher',
                    'employee_code' => $employee?->employee_code,
                    'department' => $employee?->department?->name,
                    'designation' => $employee?->designation?->name,
                ],
                'permissions' => $permissions,
                'assigned_classes' => $scope['assigned_classes'],
                'subjects' => $scope['subjects'],
                'subjects_by_class' => $scope['subjects_by_class'],
                'overview' => [
                    'total_students' => $totalStudents,
                    'assigned_classes_count' => count($scope['assigned_classes']),
                    'today_marked' => $markedCount,
                    'today_present' => $presentCount,
                    'today_absent' => $absentCount,
                    'today_late' => $lateCount,
                    'today_leave' => $leaveCount,
                    'attendance_marked_today' => $markedCount > 0,
                    'pending_homework_submissions' => $pendingSubmissionsCount,
                    'pending_leaves' => $pendingLeavesCount,
                    'upcoming_exams_count' => count($upcomingExams),
                    'unread_notifications' => $unreadNotifs,
                ],
                'today_timetable' => $todaySchedule,
                'upcoming_exams' => $upcomingExams,
                'announcements' => $announcements,
                'birthdays' => $birthdays,
                'notifications' => $recentNotifs,
            ],
        ]);
    }

    /**
     * GET /api/mobile/teacher/students
     */
    public function students(Request $request): JsonResponse
    {
        $ctx = $this->requireTeacher($request);
        $scope = $ctx['scope'];
        $permissions = $ctx['permissions'];

        $classId = $request->filled('class_id') ? (int) $request->query('class_id') : null;
        $sectionId = $request->filled('section_id') ? (int) $request->query('section_id') : null;
        $search = trim((string) $request->query('q', ''));
        $perPage = min(50, max(10, (int) $request->query('per_page', 25)));
        $canViewParentContact = $this->authService->hasPermission($permissions, 'parent_contact.view', 'students.view', 'manage_students');

        $query = $this->scopedStudentsQuery($scope, $classId, $sectionId)
            ->with(['currentAcademic.schoolClass:id,name', 'currentAcademic.section:id,name', 'family']);

        if ($search !== '') {
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                    ->orWhere('admission_no', 'like', "%{$search}%")
                    ->orWhereHas('family', fn ($fq) => $fq->where('father_name', 'like', "%{$search}%")->orWhere('father_mobile', 'like', "%{$search}%"));
            });
        }

        $paginated = $query->orderBy('name')->paginate($perPage);
        $studentIds = $paginated->getCollection()->pluck('id')->all();

        $attStats = !empty($studentIds)
            ? StudentAttendance::whereIn('student_id', $studentIds)
                ->when($scope['session_id'], fn ($q) => $q->where('session_id', $scope['session_id']))
                ->get(['student_id', 'status'])
                ->groupBy('student_id')
            : collect();

        $items = $paginated->getCollection()->map(function (Student $s) use ($attStats, $canViewParentContact) {
            $rows = $attStats->get($s->id, collect());
            $total = $rows->count();
            $present = $rows->whereIn('status', ['present', 'late'])->count();
            $attPct = $total > 0 ? round(($present / $total) * 100, 1) : null;

            return [
                'id' => $s->id,
                'name' => $s->name,
                'admission_no' => $s->admission_no,
                'photo' => $s->photo,
                'dob' => $s->dob,
                'gender' => $s->gender,
                'class_id' => $s->currentAcademic?->class_id,
                'class_name' => $s->currentAcademic?->schoolClass?->name ?? 'N/A',
                'section_id' => $s->currentAcademic?->section_id,
                'section_name' => $s->currentAcademic?->section?->name ?? '',
                'roll_no' => $s->currentAcademic?->roll_no ?? '-',
                'attendance_pct' => $attPct,
                'father_name' => $s->family?->father_name ?? '',
                'parent_mobile' => $canViewParentContact
                    ? ($s->family?->father_mobile ?: ($s->family?->mother_mobile ?: ($s->family?->guardian_mobile ?? '')))
                    : null,
            ];
        })->values();

        return response()->json([
            'success' => true,
            'message' => 'Assigned students fetched.',
            'data' => $items,
            'meta' => [
                'current_page' => $paginated->currentPage(),
                'last_page' => $paginated->lastPage(),
                'per_page' => $paginated->perPage(),
                'total' => $paginated->total(),
                'can_view_parent_contact' => $canViewParentContact,
            ],
        ]);
    }

    /**
     * GET /api/mobile/teacher/students/{studentId}
     */
    public function studentDetail(Request $request, int $studentId): JsonResponse
    {
        $ctx = $this->requireTeacher($request);
        $scope = $ctx['scope'];
        $permissions = $ctx['permissions'];
        $student = $this->verifyStudentAccess($scope, $studentId);

        $canViewParentContact = $this->authService->hasPermission($permissions, 'parent_contact.view', 'students.view', 'manage_students');

        $attLogs = StudentAttendance::where('student_id', $student->id)
            ->when($scope['session_id'], fn ($q) => $q->where('session_id', $scope['session_id']))
            ->orderByDesc('attendance_date')
            ->get(['id', 'attendance_date', 'status', 'remarks']);

        $attTotal = $attLogs->count();
        $attPresent = $attLogs->where('status', 'present')->count();
        $attAbsent = $attLogs->where('status', 'absent')->count();
        $attLate = $attLogs->where('status', 'late')->count();
        $attLeave = $attLogs->whereIn('status', ['leave', 'half_day'])->count();
        $attPct = $attTotal > 0 ? round((($attPresent + $attLate) / $attTotal) * 100, 1) : 0.0;

        $results = Result::with('exam:id,name,exam_date')
            ->where('student_id', $student->id)
            ->latest('id')
            ->get()
            ->map(fn ($r) => [
                'exam_id' => $r->exam_id,
                'exam_name' => $r->exam?->name ?? 'Exam',
                'total_obtained' => (float) $r->total_obtained_marks,
                'total_max' => (float) $r->total_max_marks,
                'percentage' => (float) $r->percentage,
                'grade' => $r->grade,
                'result_status' => $r->result_status,
            ]);

        StudentRemark::ensureTableExists();
        $remarks = StudentRemark::where('student_id', $student->id)
            ->latest('id')
            ->take(20)
            ->get()
            ->map(fn ($r) => [
                'id' => $r->id,
                'category' => $r->category,
                'remark' => $r->remark,
                'teacher_name' => $r->teacher_name,
                'created_at' => $r->created_at?->format('d M Y, h:i A'),
            ]);

        return response()->json([
            'success' => true,
            'message' => 'Student profile fetched.',
            'data' => [
                'profile' => [
                    'id' => $student->id,
                    'name' => $student->name,
                    'admission_no' => $student->admission_no,
                    'photo' => $student->photo,
                    'dob' => $student->dob,
                    'gender' => $student->gender,
                    'blood_group' => $student->blood_group,
                    'class_id' => $student->currentAcademic?->class_id,
                    'class_name' => $student->currentAcademic?->schoolClass?->name ?? 'N/A',
                    'section_id' => $student->currentAcademic?->section_id,
                    'section_name' => $student->currentAcademic?->section?->name ?? '',
                    'roll_no' => $student->currentAcademic?->roll_no ?? '-',
                    'student_mobile' => $canViewParentContact ? $student->student_mobile : null,
                    'student_email' => $canViewParentContact ? $student->student_email : null,
                    'parent' => $canViewParentContact ? [
                        'father_name' => $student->family?->father_name ?? '',
                        'father_mobile' => $student->family?->father_mobile ?? '',
                        'mother_name' => $student->family?->mother_name ?? '',
                        'mother_mobile' => $student->family?->mother_mobile ?? '',
                        'guardian_name' => $student->family?->guardian_name ?? '',
                        'guardian_mobile' => $student->family?->guardian_mobile ?? '',
                        'email' => $student->family?->parent_email ?? '',
                        'address' => $student->family?->address ?? '',
                    ] : null,
                ],
                'attendance' => [
                    'summary' => [
                        'total' => $attTotal,
                        'present' => $attPresent,
                        'absent' => $attAbsent,
                        'late' => $attLate,
                        'leave' => $attLeave,
                        'percentage' => $attPct,
                    ],
                    'recent' => $attLogs->take(20)->map(fn ($l) => [
                        'date' => $l->attendance_date?->format('Y-m-d'),
                        'status' => $l->status,
                        'remarks' => $l->remarks,
                    ])->values(),
                ],
                'academic_results' => $results,
                'remarks' => $remarks,
            ],
        ]);
    }

    /**
     * POST /api/mobile/teacher/students/{studentId}/remarks
     */
    public function addStudentRemark(Request $request, int $studentId): JsonResponse
    {
        $ctx = $this->requireTeacher($request);
        $student = $this->verifyStudentAccess($ctx['scope'], $studentId);

        $request->validate([
            'remark' => 'required|string|max:2000',
            'category' => 'nullable|in:academic,behavior,attendance,general',
            'notify_parent' => 'nullable|boolean',
        ]);

        StudentRemark::ensureTableExists();
        $remark = StudentRemark::create([
            'branch_id' => $ctx['scope']['branch_id'],
            'session_id' => $ctx['scope']['session_id'],
            'student_id' => $student->id,
            'teacher_user_id' => $ctx['user']->id,
            'teacher_name' => $ctx['user']->name,
            'category' => $request->input('category', 'general'),
            'remark' => trim((string) $request->input('remark')),
        ]);

        if ($request->boolean('notify_parent', true) && $student->family_id) {
            $this->notificationService->notify(
                $ctx['scope']['branch_id'],
                'parent',
                (int) $student->family_id,
                "Teacher Remark for {$student->name}",
                trim((string) $request->input('remark')),
                ['screen' => 'communication', 'student_id' => $student->id],
                $ctx['user']->id,
                $ctx['school']->id
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Student remark saved successfully.',
            'data' => $remark,
        ], 201);
    }

    /**
     * GET /api/mobile/teacher/attendance?class_id=&section_id=&date=YYYY-MM-DD
     */
    public function attendance(Request $request): JsonResponse
    {
        $ctx = $this->requireTeacher($request);
        $scope = $ctx['scope'];
        $permissions = $ctx['permissions'];

        if (!$this->authService->hasPermission($permissions, 'attendance.view', 'attendance.add', 'manage_attendance')) {
            return response()->json(['success' => false, 'message' => 'You do not have permission to view attendance.'], 403);
        }

        $firstAssigned = $scope['assigned_classes'][0] ?? null;
        $classId = (int) ($request->query('class_id') ?: ($firstAssigned['class_id'] ?? 0));
        $sectionId = (int) ($request->query('section_id') ?: ($firstAssigned['section_id'] ?? 0));
        $date = $request->query('date', date('Y-m-d'));

        if (!$classId || !$this->authService->canTeacherAccessClassSection($scope, $classId, $sectionId ?: null)) {
            return response()->json(['success' => false, 'message' => 'No assigned class/section found or access denied.'], 403);
        }

        $students = $this->scopedStudentsQuery($scope, $classId, $sectionId ?: null)
            ->with(['currentAcademic:id,student_id,roll_no'])
            ->orderBy('name')
            ->get();

        $studentIds = $students->pluck('id')->all();
        $existingMap = !empty($studentIds)
            ? StudentAttendance::whereIn('student_id', $studentIds)
                ->whereDate('attendance_date', $date)
                ->get()
                ->keyBy('student_id')
            : collect();

        StudentLeave::ensureTableExists();
        $approvedLeaves = !empty($studentIds)
            ? StudentLeave::whereIn('student_id', $studentIds)
                ->where('status', 'approved')
                ->whereDate('start_date', '<=', $date)
                ->whereDate('end_date', '>=', $date)
                ->pluck('leave_type', 'student_id')
            : collect();

        $isAlreadyMarked = $existingMap->isNotEmpty();
        $canAdd = $this->authService->hasPermission($permissions, 'attendance.add', 'manage_attendance');
        $canEdit = $this->authService->hasPermission($permissions, 'attendance.edit', 'manage_attendance');

        $roster = $students->map(function (Student $st) use ($existingMap, $approvedLeaves) {
            $att = $existingMap->get($st->id);
            $onApprovedLeave = $approvedLeaves->has($st->id);
            $defaultStatus = $att?->status ?: ($onApprovedLeave ? 'leave' : 'present');

            return [
                'student_id' => $st->id,
                'name' => $st->name,
                'admission_no' => $st->admission_no,
                'photo' => $st->photo,
                'roll_no' => $st->currentAcademic?->roll_no ?? '-',
                'status' => $defaultStatus,
                'remarks' => $att?->remarks ?? ($onApprovedLeave ? $approvedLeaves->get($st->id) : ''),
                'is_marked' => $att !== null,
                'has_approved_leave' => $onApprovedLeave,
            ];
        })->values();

        return response()->json([
            'success' => true,
            'message' => 'Attendance roster fetched.',
            'data' => [
                'date' => $date,
                'class_id' => $classId,
                'section_id' => $sectionId,
                'is_already_marked' => $isAlreadyMarked,
                'can_save' => $isAlreadyMarked ? $canEdit : $canAdd,
                'can_edit' => $canEdit,
                'assigned_classes' => $scope['assigned_classes'],
                'students' => $roster,
            ],
        ]);
    }

    /**
     * POST /api/mobile/teacher/attendance
     */
    public function storeAttendance(Request $request): JsonResponse
    {
        $ctx = $this->requireTeacher($request);
        $scope = $ctx['scope'];
        $permissions = $ctx['permissions'];

        $request->validate([
            'class_id' => 'required|integer',
            'section_id' => 'nullable|integer',
            'attendance_date' => 'required|date',
            'records' => 'required|array|min:1',
            'records.*.student_id' => 'required|integer',
            'records.*.status' => 'required|in:present,absent,late,leave,half_day',
            'records.*.remarks' => 'nullable|string|max:255',
        ]);

        $classId = (int) $request->input('class_id');
        $sectionId = $request->filled('section_id') ? (int) $request->input('section_id') : null;
        $date = Carbon::parse($request->input('attendance_date'))->format('Y-m-d');

        if (!$this->authService->canTeacherAccessClassSection($scope, $classId, $sectionId)) {
            return response()->json(['success' => false, 'message' => 'Access denied for this class/section.'], 403);
        }

        $allowedIds = $this->scopedStudentsQuery($scope, $classId, $sectionId)->pluck('id')->all();
        $allowedLookup = array_flip($allowedIds);

        $alreadyMarked = !empty($allowedIds) && StudentAttendance::whereIn('student_id', $allowedIds)
            ->whereDate('attendance_date', $date)
            ->exists();

        if ($alreadyMarked && !$this->authService->hasPermission($permissions, 'attendance.edit', 'manage_attendance')) {
            return response()->json(['success' => false, 'message' => 'You do not have permission to edit already marked attendance.'], 403);
        }
        if (!$alreadyMarked && !$this->authService->hasPermission($permissions, 'attendance.add', 'manage_attendance')) {
            return response()->json(['success' => false, 'message' => 'You do not have permission to mark attendance.'], 403);
        }

        $savedCount = 0;
        $absentStudentIds = [];

        DB::connection('tenant')->beginTransaction();
        try {
            foreach ($request->input('records') as $rec) {
                $sid = (int) $rec['student_id'];
                if (!isset($allowedLookup[$sid])) {
                    continue;
                }
                $status = $rec['status'] === 'half_day' ? 'leave' : $rec['status'];
                StudentAttendance::updateOrCreate(
                    [
                        'branch_id' => $scope['branch_id'],
                        'student_id' => $sid,
                        'attendance_date' => $date,
                    ],
                    [
                        'session_id' => $scope['session_id'],
                        'status' => $status,
                        'remarks' => $rec['remarks'] ?? null,
                        'created_by' => $ctx['user']->id,
                    ]
                );
                $savedCount++;
                if (in_array($status, ['absent', 'late'], true)) {
                    $absentStudentIds[$sid] = $status;
                }
            }
            DB::connection('tenant')->commit();
        } catch (\Throwable $e) {
            DB::connection('tenant')->rollBack();
            return response()->json(['success' => false, 'message' => 'Failed to save attendance: ' . $e->getMessage()], 500);
        }

        // Notify parents for absent/late students
        if (!empty($absentStudentIds)) {
            $notifyStudents = Student::whereIn('id', array_keys($absentStudentIds))->get(['id', 'name', 'family_id', 'branch_id']);
            foreach ($notifyStudents as $st) {
                $statusWord = ucfirst($absentStudentIds[$st->id]);
                if ($st->family_id) {
                    $this->notificationService->notify(
                        $st->branch_id ?: $scope['branch_id'],
                        'parent',
                        (int) $st->family_id,
                        "Attendance Alert: {$st->name} ({$statusWord})",
                        "{$st->name} was marked {$statusWord} on {$date}.",
                        ['screen' => 'attendance', 'student_id' => $st->id, 'date' => $date],
                        $ctx['user']->id,
                        $ctx['school']->id
                    );
                }
            }
        }

        return response()->json([
            'success' => true,
            'message' => "Attendance saved for {$savedCount} student(s).",
            'data' => ['saved_count' => $savedCount, 'date' => $date],
        ]);
    }

    /**
     * GET /api/mobile/teacher/leaves
     */
    public function leaves(Request $request): JsonResponse
    {
        $ctx = $this->requireTeacher($request);
        StudentLeave::ensureTableExists();
        $studentIds = $this->scopedStudentsQuery($ctx['scope'])->pluck('id')->all();

        $leaves = !empty($studentIds)
            ? StudentLeave::with(['student:id,name,admission_no,photo', 'student.currentAcademic.schoolClass:id,name', 'student.currentAcademic.section:id,name'])
                ->whereIn('student_id', $studentIds)
                ->latest('id')
                ->take(50)
                ->get()
                ->map(fn ($l) => [
                    'id' => $l->id,
                    'student_id' => $l->student_id,
                    'student_name' => $l->student?->name ?? 'Student',
                    'admission_no' => $l->student?->admission_no ?? '',
                    'class_name' => $l->student?->currentAcademic?->schoolClass?->name ?? '',
                    'section_name' => $l->student?->currentAcademic?->section?->name ?? '',
                    'leave_type' => $l->leave_type,
                    'start_date' => $l->start_date?->format('Y-m-d'),
                    'end_date' => $l->end_date?->format('Y-m-d'),
                    'total_days' => $l->total_days,
                    'reason' => $l->reason,
                    'status' => $l->status,
                    'admin_remarks' => $l->admin_remarks,
                ])
            : collect();

        return response()->json([
            'success' => true,
            'message' => 'Leave requests fetched.',
            'data' => $leaves->values()->all(),
        ]);
    }

    /**
     * POST /api/mobile/teacher/leaves/{id}/review
     */
    public function reviewLeave(Request $request, int $id): JsonResponse
    {
        $ctx = $this->requireTeacher($request);
        StudentLeave::ensureTableExists();
        $leave = StudentLeave::findOrFail($id);
        $student = $this->verifyStudentAccess($ctx['scope'], (int) $leave->student_id);

        $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_remarks' => 'nullable|string|max:1000',
        ]);

        $leave->update([
            'status' => $request->input('status'),
            'admin_remarks' => $request->input('admin_remarks'),
            'reviewed_by' => $ctx['user']->id,
            'reviewed_at' => now(),
        ]);

        if ($student->family_id) {
            $this->notificationService->notify(
                $ctx['scope']['branch_id'],
                'parent',
                (int) $student->family_id,
                'Leave Request ' . ucfirst($request->input('status')),
                "{$student->name}'s leave ({$leave->start_date?->format('d M')}) was {$request->input('status')}.",
                ['screen' => 'attendance', 'student_id' => $student->id],
                $ctx['user']->id,
                $ctx['school']->id
            );
        }

        return response()->json([
            'success' => true,
            'message' => 'Leave request updated.',
            'data' => $leave,
        ]);
    }

    /**
     * GET /api/mobile/teacher/homeworks
     */
    public function homeworks(Request $request): JsonResponse
    {
        $ctx = $this->requireTeacher($request);
        $scope = $ctx['scope'];
        $assignedClassIds = $scope['assigned_class_ids'];

        if (empty($assignedClassIds)) {
            return response()->json(['success' => true, 'message' => 'No assigned classes.', 'data' => []]);
        }

        $classId = $request->filled('class_id') ? (int) $request->query('class_id') : null;
        $sectionId = $request->filled('section_id') ? (int) $request->query('section_id') : null;
        if ($classId && !$this->authService->canTeacherAccessClassSection($scope, $classId, $sectionId)) {
            return response()->json(['success' => false, 'message' => 'Access denied.'], 403);
        }

        $homeworks = Homework::with(['class:id,name', 'section:id,name', 'subject:id,name', 'attachments', 'submissions'])
            ->where('branch_id', $scope['branch_id'])
            ->when($classId, fn ($q) => $q->where('class_id', $classId), fn ($q) => $q->whereIn('class_id', $assignedClassIds))
            ->when($sectionId, fn ($q) => $q->where(fn ($s) => $s->whereNull('section_id')->orWhere('section_id', $sectionId)))
            ->latest('homework_date')
            ->latest('id')
            ->take(40)
            ->get();

        // Precompute class-section student counts
        $studentCounts = [];
        foreach ($scope['assigned_classes'] as $pair) {
            $key = "{$pair['class_id']}:{$pair['section_id']}";
            $studentCounts[$key] = StudentAcademic::where('class_id', $pair['class_id'])
                ->when((int) $pair['section_id'] > 0, fn ($q) => $q->where('section_id', $pair['section_id']))
                ->where('status', 'studying')
                ->count();
        }

        $items = $homeworks->map(function (Homework $hw) use ($studentCounts) {
            $key = "{$hw->class_id}:" . ($hw->section_id ?: 0);
            $totalStudents = $studentCounts[$key] ?? 0;
            $submittedCount = $hw->submissions->count();
            $reviewedCount = $hw->submissions->where('status', 'reviewed')->count();

            return [
                'id' => $hw->id,
                'class_id' => $hw->class_id,
                'class_name' => $hw->class?->name ?? '',
                'section_id' => $hw->section_id,
                'section_name' => $hw->section?->name ?? 'All',
                'subject_id' => $hw->subject_id,
                'subject_name' => $hw->subject?->name ?? 'Subject',
                'title' => $hw->title,
                'description' => $hw->description,
                'homework_date' => $hw->homework_date?->format('Y-m-d'),
                'submission_date' => $hw->submission_date?->format('Y-m-d'),
                'marks' => (float) $hw->marks,
                'status' => $hw->status,
                'total_students' => $totalStudents,
                'submitted_count' => $submittedCount,
                'reviewed_count' => $reviewedCount,
                'pending_count' => max(0, $totalStudents - $submittedCount),
                'attachments' => $hw->attachments->whereNull('homework_submission_id')->values()->map(fn ($a) => [
                    'id' => $a->id,
                    'file_name' => $a->file_name,
                    'file_path' => $a->file_path,
                    'file_type' => $a->file_type,
                ]),
            ];
        })->values();

        return response()->json([
            'success' => true,
            'message' => 'Homeworks fetched.',
            'data' => $items,
        ]);
    }

    /**
     * POST /api/mobile/teacher/homeworks
     */
    public function storeHomework(Request $request): JsonResponse
    {
        $ctx = $this->requireTeacher($request);
        $scope = $ctx['scope'];

        if (!$this->authService->hasPermission($ctx['permissions'], 'homeworks.add', 'manage_homeworks')) {
            return response()->json(['success' => false, 'message' => 'You do not have permission to assign homework.'], 403);
        }

        $request->validate([
            'class_id' => 'required|integer',
            'section_id' => 'required|integer',
            'subject_id' => 'required|integer',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'homework_date' => 'nullable|date',
            'submission_date' => 'required|date',
            'marks' => 'nullable|numeric|min:0',
            'files.*' => 'nullable|file|max:20480',
        ]);

        $classId = (int) $request->input('class_id');
        $sectionId = (int) $request->input('section_id');

        if (!$this->authService->canTeacherAccessClassSection($scope, $classId, $sectionId)) {
            return response()->json(['success' => false, 'message' => 'Access denied for this class/section.'], 403);
        }

        $hwDate = $request->input('homework_date', date('Y-m-d'));

        DB::connection('tenant')->beginTransaction();
        try {
            $homework = Homework::create([
                'branch_id' => $scope['branch_id'],
                'session_id' => $scope['session_id'] ?: 1,
                'class_id' => $classId,
                'section_id' => $sectionId,
                'subject_id' => (int) $request->input('subject_id'),
                'title' => trim((string) $request->input('title')),
                'description' => $request->input('description'),
                'homework_date' => $hwDate,
                'submission_date' => $request->input('submission_date'),
                'marks' => $request->input('marks', 10),
                'status' => 'published',
                'created_by' => $ctx['user']->id,
            ]);

            if ($request->hasFile('files')) {
                $bunny = new BunnyStorageService();
                $folder = "schools/{$ctx['school']->school_code}/homeworks";
                foreach ($request->file('files') as $file) {
                    $ext = strtolower($file->getClientOriginalExtension());
                    $fileType = in_array($ext, ['pdf'], true) ? 'pdf' : (in_array($ext, ['png', 'jpg', 'jpeg', 'gif', 'webp'], true) ? 'image' : 'doc');
                    $filePath = null;
                    if ($bunny->isConfigured()) {
                        $up = $bunny->upload($file, $folder);
                        if ($up['success']) {
                            $filePath = $up['url'];
                        }
                    }
                    if (!$filePath) {
                        $dir = public_path('uploads/homeworks');
                        if (!is_dir($dir)) {
                            mkdir($dir, 0755, true);
                        }
                        $safeName = time() . '_' . Str::random(6) . '.' . $ext;
                        $file->move($dir, $safeName);
                        $filePath = '/uploads/homeworks/' . $safeName;
                    }
                    HomeworkAttachment::create([
                        'homework_id' => $homework->id,
                        'file_path' => $filePath,
                        'file_name' => $file->getClientOriginalName(),
                        'file_type' => $fileType,
                    ]);
                }
            }

            DB::connection('tenant')->commit();
        } catch (\Throwable $e) {
            DB::connection('tenant')->rollBack();
            return response()->json(['success' => false, 'message' => 'Failed to create homework: ' . $e->getMessage()], 500);
        }

        // Notify students & parents in that class/section
        $subjectName = Subject::where('id', $homework->subject_id)->value('name') ?? 'Subject';
        $students = $this->scopedStudentsQuery($scope, $classId, $sectionId)->get(['id', 'family_id', 'branch_id']);
        $notifiedFamilies = [];
        foreach ($students as $st) {
            $this->notificationService->notify(
                $scope['branch_id'],
                'student',
                $st->id,
                "New Homework ({$subjectName})",
                "{$homework->title} — Due {$homework->submission_date?->format('d M Y')}",
                ['screen' => 'homework', 'homework_id' => $homework->id],
                $ctx['user']->id,
                $ctx['school']->id
            );
            if ($st->family_id && !isset($notifiedFamilies[$st->family_id])) {
                $notifiedFamilies[$st->family_id] = true;
                $this->notificationService->notify(
                    $scope['branch_id'],
                    'parent',
                    (int) $st->family_id,
                    "New Homework Assigned ({$subjectName})",
                    "{$homework->title} — Due {$homework->submission_date?->format('d M Y')}",
                    ['screen' => 'homework', 'homework_id' => $homework->id],
                    $ctx['user']->id,
                    $ctx['school']->id
                );
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Homework assigned successfully.',
            'data' => $homework->load(['subject:id,name', 'attachments']),
        ], 201);
    }

    /**
     * PUT /api/mobile/teacher/homeworks/{id}
     */
    public function updateHomework(Request $request, int $id): JsonResponse
    {
        $ctx = $this->requireTeacher($request);
        if (!$this->authService->hasPermission($ctx['permissions'], 'homeworks.edit', 'manage_homeworks')) {
            return response()->json(['success' => false, 'message' => 'Permission denied.'], 403);
        }

        $hw = Homework::findOrFail($id);
        if (!$this->authService->canTeacherAccessClassSection($ctx['scope'], (int) $hw->class_id, (int) $hw->section_id)) {
            return response()->json(['success' => false, 'message' => 'Access denied for this homework.'], 403);
        }

        $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string|max:5000',
            'submission_date' => 'required|date',
            'marks' => 'nullable|numeric|min:0',
        ]);

        $hw->update([
            'title' => trim((string) $request->input('title')),
            'description' => $request->input('description'),
            'submission_date' => $request->input('submission_date'),
            'marks' => $request->input('marks', $hw->marks),
            'updated_by' => $ctx['user']->id,
        ]);

        return response()->json(['success' => true, 'message' => 'Homework updated.', 'data' => $hw]);
    }

    /**
     * DELETE /api/mobile/teacher/homeworks/{id}
     */
    public function destroyHomework(Request $request, int $id): JsonResponse
    {
        $ctx = $this->requireTeacher($request);
        if (!$this->authService->hasPermission($ctx['permissions'], 'homeworks.delete', 'manage_homeworks')) {
            return response()->json(['success' => false, 'message' => 'Permission denied.'], 403);
        }

        $hw = Homework::findOrFail($id);
        if (!$this->authService->canTeacherAccessClassSection($ctx['scope'], (int) $hw->class_id, (int) $hw->section_id)) {
            return response()->json(['success' => false, 'message' => 'Access denied.'], 403);
        }

        $hw->delete();

        return response()->json(['success' => true, 'message' => 'Homework deleted.']);
    }

    /**
     * GET /api/mobile/teacher/homeworks/{id}/submissions
     */
    public function homeworkSubmissions(Request $request, int $id): JsonResponse
    {
        $ctx = $this->requireTeacher($request);
        $hw = Homework::with(['class:id,name', 'section:id,name', 'subject:id,name'])->findOrFail($id);

        if (!$this->authService->canTeacherAccessClassSection($ctx['scope'], (int) $hw->class_id, (int) $hw->section_id)) {
            return response()->json(['success' => false, 'message' => 'Access denied.'], 403);
        }

        $students = $this->scopedStudentsQuery($ctx['scope'], (int) $hw->class_id, (int) $hw->section_id)
            ->with('currentAcademic:id,student_id,roll_no')
            ->orderBy('name')
            ->get();

        $submissions = HomeworkSubmission::with(['attachments', 'review'])
            ->where('homework_id', $hw->id)
            ->get()
            ->keyBy('student_id');

        $rows = $students->map(function (Student $st) use ($submissions) {
            $sub = $submissions->get($st->id);
            return [
                'student_id' => $st->id,
                'student_name' => $st->name,
                'admission_no' => $st->admission_no,
                'photo' => $st->photo,
                'roll_no' => $st->currentAcademic?->roll_no ?? '-',
                'status' => $sub?->review ? 'reviewed' : ($sub ? 'submitted' : 'pending'),
                'submission' => $sub ? [
                    'id' => $sub->id,
                    'description' => $sub->description,
                    'submission_date' => $sub->submission_date?->format('d M Y, h:i A'),
                    'attachments' => $sub->attachments->map(fn ($a) => [
                        'id' => $a->id,
                        'file_name' => $a->file_name,
                        'file_path' => $a->file_path,
                    ]),
                    'review' => $sub->review ? [
                        'marks_obtained' => $sub->review->marks_obtained,
                        'remarks' => $sub->review->remarks,
                        'review_date' => $sub->review->review_date?->format('d M Y'),
                    ] : null,
                ] : null,
            ];
        })->values();

        return response()->json([
            'success' => true,
            'message' => 'Submissions fetched.',
            'data' => [
                'homework' => [
                    'id' => $hw->id,
                    'title' => $hw->title,
                    'subject' => $hw->subject?->name ?? '',
                    'class_name' => $hw->class?->name ?? '',
                    'section_name' => $hw->section?->name ?? '',
                    'max_marks' => (float) $hw->marks,
                ],
                'students' => $rows,
            ],
        ]);
    }

    /**
     * POST /api/mobile/teacher/submissions/{submissionId}/review
     */
    public function reviewSubmission(Request $request, int $submissionId): JsonResponse
    {
        $ctx = $this->requireTeacher($request);
        $sub = HomeworkSubmission::with('homework')->findOrFail($submissionId);
        $hw = $sub->homework;

        if (!$hw || !$this->authService->canTeacherAccessClassSection($ctx['scope'], (int) $hw->class_id, (int) $hw->section_id)) {
            return response()->json(['success' => false, 'message' => 'Access denied.'], 403);
        }

        $request->validate([
            'marks_obtained' => 'nullable|numeric|min:0',
            'remarks' => 'nullable|string|max:2000',
        ]);

        $review = HomeworkReview::updateOrCreate(
            ['homework_submission_id' => $sub->id],
            [
                'marks_obtained' => $request->input('marks_obtained'),
                'remarks' => $request->input('remarks'),
                'reviewed_by' => $ctx['user']->id,
                'review_date' => now(),
            ]
        );

        $sub->update(['status' => 'reviewed', 'updated_by' => $ctx['user']->id]);

        $student = Student::find($sub->student_id);
        if ($student) {
            $this->notificationService->notify(
                $ctx['scope']['branch_id'],
                'student',
                $student->id,
                "Homework Reviewed: {$hw->title}",
                $request->input('remarks') ?: 'Your homework submission has been reviewed.',
                ['screen' => 'homework', 'homework_id' => $hw->id],
                $ctx['user']->id,
                $ctx['school']->id
            );
            if ($student->family_id) {
                $this->notificationService->notify(
                    $ctx['scope']['branch_id'],
                    'parent',
                    (int) $student->family_id,
                    "Homework Reviewed for {$student->name}",
                    "{$hw->title}: " . ($request->input('remarks') ?: 'Reviewed by class teacher.'),
                    ['screen' => 'homework', 'homework_id' => $hw->id],
                    $ctx['user']->id,
                    $ctx['school']->id
                );
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Submission reviewed successfully.',
            'data' => $review,
        ]);
    }

    /**
     * GET /api/mobile/teacher/exams
     */
    public function exams(Request $request): JsonResponse
    {
        $ctx = $this->requireTeacher($request);
        $scope = $ctx['scope'];
        $assignedClassIds = $scope['assigned_class_ids'];

        if (empty($assignedClassIds)) {
            return response()->json(['success' => true, 'message' => 'No assigned classes.', 'data' => []]);
        }

        $exams = Exam::where('branch_id', $scope['branch_id'])
            ->when($scope['session_id'], fn ($q) => $q->where(fn ($s) => $s->where('session_id', $scope['session_id'])->orWhereNull('session_id')))
            ->orderByDesc('exam_date')
            ->orderByDesc('id')
            ->get();

        $examSubjects = ExamSubject::with(['schoolClass:id,name', 'subject:id,name'])
            ->whereIn('class_id', $assignedClassIds)
            ->get()
            ->groupBy('exam_id');

        $studentsByClass = [];
        foreach ($scope['assigned_classes'] as $pair) {
            $cid = (int) $pair['class_id'];
            $studentsByClass[$cid] = $this->scopedStudentsQuery($scope, $cid, (int) $pair['section_id'])->pluck('id')->all();
        }

        $items = $exams->map(function (Exam $ex) use ($examSubjects, $studentsByClass) {
            $subs = $examSubjects->get($ex->id, collect());
            $subList = $subs->map(function (ExamSubject $es) use ($ex, $studentsByClass) {
                $stuIds = $studentsByClass[$es->class_id] ?? [];
                $enteredCount = !empty($stuIds)
                    ? ExamMark::where('exam_id', $ex->id)
                        ->where('subject_id', $es->subject_id)
                        ->whereIn('student_id', $stuIds)
                        ->count()
                    : 0;
                $isFinalized = Result::where('exam_id', $ex->id)->where('class_id', $es->class_id)->exists()
                    || ReportCard::where('exam_id', $ex->id)->where('class_id', $es->class_id)->where('is_published', true)->exists();

                return [
                    'id' => $es->id,
                    'class_id' => $es->class_id,
                    'class_name' => $es->schoolClass?->name ?? '',
                    'subject_id' => $es->subject_id,
                    'subject_name' => $es->subject?->name ?? '',
                    'exam_date' => $es->exam_date?->format('Y-m-d'),
                    'start_time' => $es->start_time,
                    'end_time' => $es->end_time,
                    'max_marks' => (float) $es->max_marks,
                    'passing_marks' => (float) $es->passing_marks,
                    'total_students' => count($stuIds),
                    'marks_entered' => $enteredCount,
                    'pending_marks' => max(0, count($stuIds) - $enteredCount),
                    'is_finalized' => $isFinalized,
                ];
            })->values();

            return [
                'id' => $ex->id,
                'name' => $ex->name,
                'exam_date' => $ex->exam_date?->format('Y-m-d'),
                'status' => $ex->status,
                'pending_entries' => $subList->sum('pending_marks'),
                'subjects' => $subList,
            ];
        })->values();

        return response()->json([
            'success' => true,
            'message' => 'Exams fetched.',
            'data' => $items,
        ]);
    }

    /**
     * GET /api/mobile/teacher/marks?exam_id=&class_id=&section_id=&subject_id=
     */
    public function marks(Request $request): JsonResponse
    {
        $ctx = $this->requireTeacher($request);
        $scope = $ctx['scope'];

        $examId = (int) $request->query('exam_id', 0);
        $classId = (int) $request->query('class_id', 0);
        $sectionId = (int) $request->query('section_id', 0);
        $subjectId = (int) $request->query('subject_id', 0);

        if (!$examId || !$classId || !$subjectId) {
            return response()->json(['success' => false, 'message' => 'exam_id, class_id, and subject_id are required.'], 422);
        }

        if (!$this->authService->canTeacherAccessClassSection($scope, $classId, $sectionId ?: null)) {
            return response()->json(['success' => false, 'message' => 'Access denied for this class/section.'], 403);
        }

        $examSubject = ExamSubject::where('exam_id', $examId)
            ->where('class_id', $classId)
            ->where('subject_id', $subjectId)
            ->first();

        $maxMarks = (float) ($examSubject?->max_marks ?? 100);
        $passingMarks = (float) ($examSubject?->passing_marks ?? 33);

        $isFinalized = ReportCard::where('exam_id', $examId)
            ->where('class_id', $classId)
            ->when($sectionId > 0, fn ($q) => $q->where('section_id', $sectionId))
            ->where('is_published', true)
            ->exists()
            || Result::where('exam_id', $examId)
                ->where('class_id', $classId)
                ->when($sectionId > 0, fn ($q) => $q->where('section_id', $sectionId))
                ->where('status', 'locked')
                ->exists();

        $canEdit = !$isFinalized && $this->authService->hasPermission($ctx['permissions'], 'exams.add', 'exams.edit', 'manage_exams');

        $students = $this->scopedStudentsQuery($scope, $classId, $sectionId ?: null)
            ->with('currentAcademic:id,student_id,roll_no')
            ->orderBy('name')
            ->get();

        $existing = ExamMark::where('exam_id', $examId)
            ->where('subject_id', $subjectId)
            ->whereIn('student_id', $students->pluck('id'))
            ->get()
            ->keyBy('student_id');

        $grades = Grade::where('branch_id', $scope['branch_id'])->orderByDesc('min_mark')->get();

        $rows = $students->map(function (Student $st) use ($existing, $maxMarks, $grades) {
            $m = $existing->get($st->id);
            $obt = $m ? (float) $m->marks_obtained : null;
            $pct = ($obt !== null && $maxMarks > 0) ? round(($obt / $maxMarks) * 100, 1) : null;
            $grade = null;
            if ($pct !== null) {
                $g = $grades->first(fn ($gr) => $pct >= (float) $gr->min_mark && $pct <= (float) $gr->max_mark);
                $grade = $g?->grade_name ?? ($pct >= 90 ? 'A+' : ($pct >= 75 ? 'A' : ($pct >= 60 ? 'B' : ($pct >= 45 ? 'C' : ($pct >= 33 ? 'D' : 'F')))));
            }

            return [
                'student_id' => $st->id,
                'name' => $st->name,
                'admission_no' => $st->admission_no,
                'photo' => $st->photo,
                'roll_no' => $st->currentAcademic?->roll_no ?? '-',
                'marks_obtained' => $obt,
                'percentage' => $pct,
                'grade' => $grade,
            ];
        })->values();

        return response()->json([
            'success' => true,
            'message' => 'Marks roster fetched.',
            'data' => [
                'exam_id' => $examId,
                'class_id' => $classId,
                'section_id' => $sectionId,
                'subject_id' => $subjectId,
                'max_marks' => $maxMarks,
                'passing_marks' => $passingMarks,
                'is_finalized' => $isFinalized,
                'can_edit' => $canEdit,
                'students' => $rows,
            ],
        ]);
    }

    /**
     * POST /api/mobile/teacher/marks
     */
    public function storeMarks(Request $request): JsonResponse
    {
        $ctx = $this->requireTeacher($request);
        $scope = $ctx['scope'];

        if (!$this->authService->hasPermission($ctx['permissions'], 'exams.add', 'exams.edit', 'manage_exams')) {
            return response()->json(['success' => false, 'message' => 'You do not have permission to enter marks.'], 403);
        }

        $request->validate([
            'exam_id' => 'required|integer',
            'class_id' => 'required|integer',
            'section_id' => 'nullable|integer',
            'subject_id' => 'required|integer',
            'records' => 'required|array|min:1',
            'records.*.student_id' => 'required|integer',
            'records.*.marks_obtained' => 'nullable|numeric|min:0',
        ]);

        $examId = (int) $request->input('exam_id');
        $classId = (int) $request->input('class_id');
        $sectionId = $request->filled('section_id') ? (int) $request->input('section_id') : null;
        $subjectId = (int) $request->input('subject_id');

        if (!$this->authService->canTeacherAccessClassSection($scope, $classId, $sectionId)) {
            return response()->json(['success' => false, 'message' => 'Access denied for this class/section.'], 403);
        }

        // Prevent editing after result finalization
        $isFinalized = ReportCard::where('exam_id', $examId)
            ->where('class_id', $classId)
            ->when($sectionId, fn ($q) => $q->where('section_id', $sectionId))
            ->where('is_published', true)
            ->exists()
            || Result::where('exam_id', $examId)
                ->where('class_id', $classId)
                ->when($sectionId, fn ($q) => $q->where('section_id', $sectionId))
                ->where('status', 'locked')
                ->exists();

        if ($isFinalized) {
            return response()->json(['success' => false, 'message' => 'Results for this exam have been finalized and cannot be edited.'], 403);
        }

        $examSubject = ExamSubject::where('exam_id', $examId)->where('class_id', $classId)->where('subject_id', $subjectId)->first();
        $maxMarks = (float) ($examSubject?->max_marks ?? 100);

        $allowedLookup = array_flip($this->scopedStudentsQuery($scope, $classId, $sectionId)->pluck('id')->all());
        $saved = 0;

        DB::connection('tenant')->beginTransaction();
        try {
            foreach ($request->input('records') as $rec) {
                $sid = (int) $rec['student_id'];
                if (!isset($allowedLookup[$sid])) {
                    continue;
                }
                if (!isset($rec['marks_obtained']) || $rec['marks_obtained'] === '' || $rec['marks_obtained'] === null) {
                    continue;
                }
                $val = (float) $rec['marks_obtained'];
                if ($val > $maxMarks) {
                    DB::connection('tenant')->rollBack();
                    return response()->json(['success' => false, 'message' => "Marks cannot exceed maximum marks ({$maxMarks})."], 422);
                }

                ExamMark::updateOrCreate(
                    [
                        'branch_id' => $scope['branch_id'],
                        'session_id' => $scope['session_id'],
                        'exam_id' => $examId,
                        'subject_id' => $subjectId,
                        'student_id' => $sid,
                    ],
                    [
                        'marks_obtained' => $val,
                        'status' => 'active',
                        'created_by' => $ctx['user']->id,
                        'updated_by' => $ctx['user']->id,
                    ]
                );
                $saved++;
            }
            DB::connection('tenant')->commit();
        } catch (\Throwable $e) {
            DB::connection('tenant')->rollBack();
            return response()->json(['success' => false, 'message' => 'Failed to save marks: ' . $e->getMessage()], 500);
        }

        return response()->json([
            'success' => true,
            'message' => "Marks saved for {$saved} student(s).",
            'data' => ['saved_count' => $saved],
        ]);
    }

    /**
     * GET /api/mobile/teacher/analytics?class_id=&section_id=
     */
    public function analytics(Request $request): JsonResponse
    {
        $ctx = $this->requireTeacher($request);
        $scope = $ctx['scope'];

        $first = $scope['assigned_classes'][0] ?? null;
        $classId = (int) ($request->query('class_id') ?: ($first['class_id'] ?? 0));
        $sectionId = (int) ($request->query('section_id') ?: ($first['section_id'] ?? 0));

        if (!$classId || !$this->authService->canTeacherAccessClassSection($scope, $classId, $sectionId ?: null)) {
            return response()->json(['success' => false, 'message' => 'Access denied.'], 403);
        }

        $students = $this->scopedStudentsQuery($scope, $classId, $sectionId ?: null)
            ->with('currentAcademic:id,student_id,roll_no')
            ->get(['id', 'name', 'admission_no', 'photo']);

        $studentIds = $students->pluck('id')->all();
        $studentMap = $students->keyBy('id');

        // Attendance summary
        $attRows = !empty($studentIds)
            ? StudentAttendance::whereIn('student_id', $studentIds)
                ->when($scope['session_id'], fn ($q) => $q->where('session_id', $scope['session_id']))
                ->get(['student_id', 'attendance_date', 'status'])
            : collect();

        $attTotal = $attRows->count();
        $attPresent = $attRows->whereIn('status', ['present', 'late'])->count();
        $classAttendancePct = $attTotal > 0 ? round(($attPresent / $attTotal) * 100, 1) : 0.0;

        // Results & rankings
        $results = !empty($studentIds)
            ? Result::with('exam:id,name,exam_date')
                ->whereIn('student_id', $studentIds)
                ->orderByDesc('exam_id')
                ->get()
            : collect();

        $latestExamId = $results->first()?->exam_id;
        $latestResults = $latestExamId ? $results->where('exam_id', $latestExamId)->sortByDesc('percentage')->values() : collect();

        $classAvgPct = $latestResults->isNotEmpty()
            ? round((float) $latestResults->avg('percentage'), 1)
            : 0.0;

        $rankings = $latestResults->map(function (Result $r, int $idx) use ($studentMap) {
            $st = $studentMap->get($r->student_id);
            return [
                'rank' => $idx + 1,
                'student_id' => $r->student_id,
                'name' => $st?->name ?? 'Student',
                'admission_no' => $st?->admission_no ?? '',
                'photo' => $st?->photo,
                'percentage' => (float) $r->percentage,
                'grade' => $r->grade,
                'result_status' => $r->result_status,
            ];
        })->values();

        $topPerformers = $rankings->take(5)->values()->all();
        $needsImprovement = $rankings->filter(fn ($r) => $r['percentage'] < 50)->values()->all();

        // Subject-wise performance
        $examSubjects = ExamSubject::where('class_id', $classId)->get()->keyBy(fn ($es) => "{$es->exam_id}_{$es->subject_id}");
        $marks = !empty($studentIds)
            ? ExamMark::with('subject:id,name')->whereIn('student_id', $studentIds)->get()
            : collect();

        $subjectPerformance = $marks->groupBy('subject_id')->map(function ($rows, $subId) use ($examSubjects) {
            $avgPct = round((float) $rows->avg(function ($m) use ($examSubjects) {
                $max = (float) ($examSubjects->get("{$m->exam_id}_{$m->subject_id}")?->max_marks ?: 100);
                return $max > 0 ? ((float) $m->marks_obtained / $max) * 100 : 0;
            }), 1);
            return [
                'subject_id' => (int) $subId,
                'subject' => $rows->first()?->subject?->name ?? 'Subject',
                'average_percentage' => $avgPct,
                'students_evaluated' => $rows->pluck('student_id')->unique()->count(),
            ];
        })->values()->all();

        // Exam-wise monthly trend
        $examTrend = $results->groupBy('exam_id')->map(function ($rows) {
            $ex = $rows->first()->exam;
            return [
                'exam_id' => $rows->first()->exam_id,
                'label' => $ex?->name ?? 'Exam',
                'average_percentage' => round((float) $rows->avg('percentage'), 1),
            ];
        })->values()->all();

        return response()->json([
            'success' => true,
            'message' => 'Class analytics loaded.',
            'data' => [
                'class_id' => $classId,
                'section_id' => $sectionId,
                'summary' => [
                    'total_students' => $students->count(),
                    'class_average_percentage' => $classAvgPct,
                    'attendance_percentage' => $classAttendancePct,
                    'top_performers_count' => count($topPerformers),
                    'needs_improvement_count' => count($needsImprovement),
                ],
                'subject_performance' => $subjectPerformance,
                'exam_trend' => $examTrend,
                'top_performers' => $topPerformers,
                'needs_improvement' => $needsImprovement,
                'rankings' => $rankings->all(),
            ],
        ]);
    }

    /**
     * GET /api/mobile/teacher/communication
     */
    public function communication(Request $request): JsonResponse
    {
        $ctx = $this->requireTeacher($request);
        $scope = $ctx['scope'];
        $assignedClassIds = $scope['assigned_class_ids'];

        ClassNotice::ensureTableExists();
        ParentTeacherMeeting::ensureTableExists();

        $classNotices = !empty($assignedClassIds)
            ? ClassNotice::with(['schoolClass:id,name', 'section:id,name'])
                ->where('branch_id', $scope['branch_id'])
                ->whereIn('class_id', $assignedClassIds)
                ->latest('id')
                ->take(25)
                ->get()
                ->map(fn ($n) => [
                    'id' => $n->id,
                    'class_name' => $n->schoolClass?->name ?? '',
                    'section_name' => $n->section?->name ?? 'All',
                    'title' => $n->title,
                    'description' => $n->description,
                    'teacher_name' => $n->teacher_name,
                    'created_at' => $n->created_at?->format('d M Y, h:i A'),
                ])
            : collect();

        $schoolNotices = Notice::where('branch_id', $scope['branch_id'])
            ->latest('id')
            ->take(15)
            ->get(['id', 'title', 'description', 'created_at'])
            ->map(fn ($n) => [
                'id' => $n->id,
                'title' => $n->title,
                'description' => $n->description,
                'created_at' => $n->created_at?->format('d M Y'),
            ]);

        $meetings = !empty($assignedClassIds)
            ? ParentTeacherMeeting::with(['schoolClass:id,name', 'section:id,name', 'student:id,name'])
                ->where('branch_id', $scope['branch_id'])
                ->whereIn('class_id', $assignedClassIds)
                ->orderByDesc('meeting_date')
                ->take(25)
                ->get()
                ->map(fn ($m) => [
                    'id' => $m->id,
                    'title' => $m->title,
                    'class_name' => $m->schoolClass?->name ?? '',
                    'section_name' => $m->section?->name ?? 'All',
                    'student_name' => $m->student?->name,
                    'meeting_date' => $m->meeting_date?->format('Y-m-d'),
                    'start_time' => $m->start_time,
                    'end_time' => $m->end_time,
                    'location' => $m->location,
                    'notes' => $m->notes,
                    'status' => $m->status,
                ])
            : collect();

        $studentIds = $this->scopedStudentsQuery($scope)->pluck('id')->all();
        $queries = !empty($studentIds)
            ? Complaint::where('branch_id', $scope['branch_id'])
                ->where(function ($q) use ($studentIds) {
                    foreach ($studentIds as $sid) {
                        $q->orWhere('note', "student_id:{$sid}");
                    }
                })
                ->latest('id')
                ->take(25)
                ->get(['id', 'complaint_by', 'complaint_type', 'description', 'action_taken', 'status', 'date'])
            : collect();

        return response()->json([
            'success' => true,
            'message' => 'Communication center loaded.',
            'data' => [
                'class_notices' => $classNotices->values()->all(),
                'school_notices' => $schoolNotices->values()->all(),
                'meetings' => $meetings->values()->all(),
                'parent_queries' => $queries->values()->all(),
            ],
        ]);
    }

    /**
     * POST /api/mobile/teacher/notices
     */
    public function storeNotice(Request $request): JsonResponse
    {
        $ctx = $this->requireTeacher($request);
        $scope = $ctx['scope'];

        if (!$this->authService->hasPermission($ctx['permissions'], 'notices.add', 'manage_notices')) {
            return response()->json(['success' => false, 'message' => 'Permission denied.'], 403);
        }

        $request->validate([
            'class_id' => 'required|integer',
            'section_id' => 'nullable|integer',
            'title' => 'required|string|max:255',
            'description' => 'required|string|max:4000',
        ]);

        $classId = (int) $request->input('class_id');
        $sectionId = $request->filled('section_id') ? (int) $request->input('section_id') : null;

        if (!$this->authService->canTeacherAccessClassSection($scope, $classId, $sectionId)) {
            return response()->json(['success' => false, 'message' => 'Access denied for this class/section.'], 403);
        }

        ClassNotice::ensureTableExists();
        $notice = ClassNotice::create([
            'branch_id' => $scope['branch_id'],
            'session_id' => $scope['session_id'],
            'class_id' => $classId,
            'section_id' => $sectionId,
            'teacher_user_id' => $ctx['user']->id,
            'teacher_name' => $ctx['user']->name,
            'title' => trim((string) $request->input('title')),
            'description' => trim((string) $request->input('description')),
        ]);

        $students = $this->scopedStudentsQuery($scope, $classId, $sectionId)->get(['id', 'family_id']);
        $notifiedFamilies = [];
        foreach ($students as $st) {
            $this->notificationService->notify(
                $scope['branch_id'],
                'student',
                $st->id,
                "Class Notice: {$notice->title}",
                Str::limit($notice->description, 160),
                ['screen' => 'communication', 'notice_id' => $notice->id],
                $ctx['user']->id,
                $ctx['school']->id
            );
            if ($st->family_id && !isset($notifiedFamilies[$st->family_id])) {
                $notifiedFamilies[$st->family_id] = true;
                $this->notificationService->notify(
                    $scope['branch_id'],
                    'parent',
                    (int) $st->family_id,
                    "Class Notice: {$notice->title}",
                    Str::limit($notice->description, 160),
                    ['screen' => 'communication', 'notice_id' => $notice->id],
                    $ctx['user']->id,
                    $ctx['school']->id
                );
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Class notice published and sent to students & parents.',
            'data' => $notice,
        ], 201);
    }

    /**
     * POST /api/mobile/teacher/messages
     */
    public function sendMessage(Request $request): JsonResponse
    {
        $ctx = $this->requireTeacher($request);
        $request->validate([
            'student_id' => 'required|integer',
            'title' => 'required|string|max:200',
            'message' => 'required|string|max:2000',
            'category' => 'nullable|in:attendance,homework,general',
        ]);

        $student = $this->verifyStudentAccess($ctx['scope'], (int) $request->input('student_id'));
        $title = trim((string) $request->input('title'));
        $body = trim((string) $request->input('message'));

        if ($student->family_id) {
            $this->notificationService->notify(
                $ctx['scope']['branch_id'],
                'parent',
                (int) $student->family_id,
                "{$title} ({$student->name})",
                $body,
                ['screen' => 'communication', 'student_id' => $student->id],
                $ctx['user']->id,
                $ctx['school']->id
            );
        }

        MessageLog::create([
            'branch_id' => $ctx['scope']['branch_id'],
            'sender_id' => $ctx['user']->id,
            'receiver_type' => 'parent',
            'receiver_id' => $student->family_id ?: $student->id,
            'type' => 'in_app',
            'recipient' => $student->family?->father_mobile ?: ($student->name),
            'subject' => $title,
            'message' => $body,
            'status' => 'sent',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Message sent to parent successfully.',
        ], 201);
    }

    /**
     * POST /api/mobile/teacher/meetings
     */
    public function storeMeeting(Request $request): JsonResponse
    {
        $ctx = $this->requireTeacher($request);
        $scope = $ctx['scope'];

        $request->validate([
            'class_id' => 'required|integer',
            'section_id' => 'nullable|integer',
            'student_id' => 'nullable|integer',
            'title' => 'required|string|max:255',
            'meeting_date' => 'required|date',
            'start_time' => 'nullable|string|max:20',
            'end_time' => 'nullable|string|max:20',
            'location' => 'nullable|string|max:255',
            'notes' => 'nullable|string|max:2000',
        ]);

        $classId = (int) $request->input('class_id');
        $sectionId = $request->filled('section_id') ? (int) $request->input('section_id') : null;
        $studentId = $request->filled('student_id') ? (int) $request->input('student_id') : null;

        if (!$this->authService->canTeacherAccessClassSection($scope, $classId, $sectionId)) {
            return response()->json(['success' => false, 'message' => 'Access denied.'], 403);
        }
        if ($studentId) {
            $this->verifyStudentAccess($scope, $studentId);
        }

        ParentTeacherMeeting::ensureTableExists();
        $meeting = ParentTeacherMeeting::create([
            'branch_id' => $scope['branch_id'],
            'session_id' => $scope['session_id'],
            'class_id' => $classId,
            'section_id' => $sectionId,
            'student_id' => $studentId,
            'teacher_user_id' => $ctx['user']->id,
            'teacher_name' => $ctx['user']->name,
            'title' => trim((string) $request->input('title')),
            'meeting_date' => $request->input('meeting_date'),
            'start_time' => $request->input('start_time'),
            'end_time' => $request->input('end_time'),
            'location' => $request->input('location', 'Classroom'),
            'notes' => $request->input('notes'),
            'status' => 'scheduled',
        ]);

        $targetStudents = $studentId
            ? Student::where('id', $studentId)->get(['id', 'family_id'])
            : $this->scopedStudentsQuery($scope, $classId, $sectionId)->get(['id', 'family_id']);

        $notifiedFamilies = [];
        foreach ($targetStudents as $st) {
            if ($st->family_id && !isset($notifiedFamilies[$st->family_id])) {
                $notifiedFamilies[$st->family_id] = true;
                $this->notificationService->notify(
                    $scope['branch_id'],
                    'parent',
                    (int) $st->family_id,
                    "PTM Scheduled: {$meeting->title}",
                    "Date: {$meeting->meeting_date?->format('d M Y')} " . ($meeting->start_time ? "at {$meeting->start_time}" : ''),
                    ['screen' => 'communication', 'meeting_id' => $meeting->id],
                    $ctx['user']->id,
                    $ctx['school']->id
                );
            }
        }

        return response()->json([
            'success' => true,
            'message' => 'Parent-Teacher Meeting scheduled.',
            'data' => $meeting,
        ], 201);
    }

    /**
     * POST /api/mobile/teacher/queries/{id}/reply
     */
    public function replyQuery(Request $request, int $id): JsonResponse
    {
        $ctx = $this->requireTeacher($request);
        $complaint = Complaint::findOrFail($id);

        if (preg_match('/student_id:(\d+)/', (string) $complaint->note, $m)) {
            $this->verifyStudentAccess($ctx['scope'], (int) $m[1]);
        }

        $request->validate([
            'action_taken' => 'required|string|max:2000',
            'status' => 'nullable|in:pending,in_progress,resolved',
        ]);

        $complaint->update([
            'action_taken' => trim((string) $request->input('action_taken')),
            'status' => $request->input('status', 'resolved'),
            'updated_by' => $ctx['user']->id,
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Reply saved.',
            'data' => $complaint,
        ]);
    }

    /**
     * GET /api/mobile/teacher/birthdays
     */
    public function birthdays(Request $request): JsonResponse
    {
        $ctx = $this->requireTeacher($request);
        $school = $ctx['school'];
        $settingsMap = Setting::where('school_id', $school->id)->pluck('key_value', 'key_name')->all();
        $tz = $this->birthdayService->resolveSchoolTimezone($school, $settingsMap);
        $now = Carbon::now($tz);

        $students = $this->scopedStudentsQuery($ctx['scope'])
            ->with(['currentAcademic.schoolClass:id,name', 'currentAcademic.section:id,name'])
            ->whereNotNull('dob')
            ->get(['id', 'name', 'admission_no', 'photo', 'dob', 'family_id']);

        return response()->json([
            'success' => true,
            'message' => 'Class birthdays fetched.',
            'data' => $this->buildTeacherBirthdays($students, $tz, $now),
        ]);
    }

    /**
     * POST /api/mobile/teacher/birthdays/wish
     */
    public function sendBirthdayWish(Request $request): JsonResponse
    {
        $ctx = $this->requireTeacher($request);
        $request->validate([
            'student_id' => 'required|integer',
            'message' => 'nullable|string|max:1000',
        ]);

        $student = $this->verifyStudentAccess($ctx['scope'], (int) $request->input('student_id'));
        $school = $ctx['school'];
        $settingsMap = Setting::where('school_id', $school->id)->pluck('key_value', 'key_name')->all();
        $tz = $this->birthdayService->resolveSchoolTimezone($school, $settingsMap);
        $todayStr = Carbon::now($tz)->format('Y-m-d');

        $dedupKey = "teacher_bday_wish_{$school->school_code}_{$ctx['user']->id}_{$student->id}_{$todayStr}";
        if (Cache::has($dedupKey)) {
            return response()->json([
                'success' => true,
                'already_sent' => true,
                'message' => "Birthday wish already sent to {$student->name} today.",
            ]);
        }

        $wishMsg = trim((string) $request->input('message'))
            ?: "Happy Birthday, {$student->name}! Best wishes from your class teacher {$ctx['user']->name} and {$school->school_name}.";

        $this->notificationService->notify(
            $ctx['scope']['branch_id'],
            'student',
            $student->id,
            "Birthday Wishes from {$ctx['user']->name}",
            $wishMsg,
            ['screen' => 'birthday', 'student_id' => $student->id],
            $ctx['user']->id,
            $school->id
        );

        if ($student->family_id) {
            $this->notificationService->notify(
                $ctx['scope']['branch_id'],
                'parent',
                (int) $student->family_id,
                "Birthday Wishes for {$student->name}",
                $wishMsg,
                ['screen' => 'birthday', 'student_id' => $student->id],
                $ctx['user']->id,
                $school->id
            );
        }

        Cache::put($dedupKey, true, now()->addHours(24));

        return response()->json([
            'success' => true,
            'message' => "Birthday wish sent to {$student->name}!",
        ], 201);
    }

    protected function buildTeacherBirthdays($students, string $tz, Carbon $now): array
    {
        $todayKey = $now->format('m-d');
        $todayList = [];
        $upcomingList = [];
        $calendar = [];

        foreach ($students as $st) {
            if (!$st->dob) {
                continue;
            }
            try {
                $dob = Carbon::parse($st->dob, $tz);
            } catch (\Throwable) {
                continue;
            }

            $nextBday = $dob->copy()->year($now->year)->startOfDay();
            if ($nextBday->lt($now->copy()->startOfDay())) {
                $nextBday->addYear();
            }

            $daysUntil = (int) $now->copy()->startOfDay()->diffInDays($nextBday, false);
            $ageTurning = max(1, (int) ($nextBday->year - $dob->year));

            $card = [
                'id' => $st->id,
                'name' => $st->name,
                'admission_no' => $st->admission_no,
                'photo' => $st->photo,
                'class_name' => $st->currentAcademic?->schoolClass?->name ?? '',
                'section_name' => $st->currentAcademic?->section?->name ?? '',
                'dob_display' => $dob->format('d M'),
                'birth_month' => $dob->month,
                'birth_day' => $dob->day,
                'days_until' => $daysUntil,
                'age_turning' => $ageTurning,
                'is_today' => $dob->format('m-d') === $todayKey,
            ];

            $calendar[] = $card;
            if ($card['is_today']) {
                $todayList[] = $card;
            } elseif ($daysUntil > 0 && $daysUntil <= 30) {
                $upcomingList[] = $card;
            }
        }

        usort($upcomingList, fn ($a, $b) => $a['days_until'] <=> $b['days_until']);
        usort($calendar, fn ($a, $b) => ($a['birth_month'] <=> $b['birth_month']) ?: ($a['birth_day'] <=> $b['birth_day']));

        return [
            'timezone' => $tz,
            'today_date' => $now->format('Y-m-d'),
            'today_birthdays' => $todayList,
            'upcoming_birthdays' => $upcomingList,
            'class_calendar' => $calendar,
        ];
    }
}

