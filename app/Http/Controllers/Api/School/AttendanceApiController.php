<?php

namespace App\Http\Controllers\Api\School;

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\BiometricLog;
use App\Models\Branch;
use App\Models\Employee;
use App\Models\EmployeeAttendance;
use App\Models\NotificationLog;
use App\Models\SchoolClass;
use App\Models\SchoolHoliday;
use App\Models\Section;
use App\Models\StaffAttendance;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\StudentLeave;
use App\Models\Teacher;
use App\Models\TeacherAttendance;
use Carbon\Carbon;
use Illuminate\Http\Request;

class AttendanceApiController extends Controller
{
    protected function ensureAuth()
    {
        if (!session()->has('school_user_logged_in')) {
            abort(response()->json(['message' => 'Unauthorized'], 401));
        }
    }

    protected function branchId(): int
    {
        return (int) (session('school_user_branch_id') ?: (Branch::first()->id ?? 1));
    }

    protected function sessionId(): ?int
    {
        return session('school_academic_session_id')
            ?: (AcademicSession::where('is_current', 1)->first()->id ?? AcademicSession::first()->id ?? null);
    }

    public function studentAttendance(Request $request)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        $sid = $this->sessionId();
        $classId = $request->query('class_id');
        $sectionId = $request->query('section_id');
        $date = $request->query('date', date('Y-m-d'));

        $students = [];
        if ($classId && $sectionId) {
            $students = Student::where('branch_id', $bid)
                ->where('status', 'active')
                ->whereHas('academics', function ($q) use ($sid, $classId, $sectionId) {
                    $q->where('session_id', $sid)->where('class_id', $classId)->where('section_id', $sectionId)->where('status', 'studying');
                })
                ->with(['academics' => fn ($q) => $q->where('session_id', $sid)])
                ->orderBy('name')
                ->get()
                ->map(function ($st) use ($date) {
                    $att = StudentAttendance::where('student_id', $st->id)->where('attendance_date', $date)->first();
                    return [
                        'id' => $st->id,
                        'name' => $st->name,
                        'admission_no' => $st->admission_no,
                        'roll_no' => $st->academics->first()?->roll_no ?? '-',
                        'status' => $att?->status ?? 'present',
                        'remarks' => $att?->remarks ?? '',
                    ];
                });
        }

        return response()->json([
            'classes' => SchoolClass::where('branch_id', $bid)->get(['id', 'name']),
            'sections' => Section::where('branch_id', $bid)->get(['id', 'name', 'class_id']),
            'students' => $students,
            'date' => $date,
        ]);
    }

    public function storeStudentAttendance(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['attendance_date' => 'required|date', 'records' => 'required|array']);
        $bid = $this->branchId();
        $sid = $this->sessionId();

        foreach ($request->records as $rec) {
            StudentAttendance::updateOrCreate(
                ['branch_id' => $bid, 'student_id' => $rec['student_id'], 'attendance_date' => $request->attendance_date],
                [
                    'session_id' => $sid,
                    'status' => $rec['status'] ?? 'present',
                    'remarks' => $rec['remarks'] ?? null,
                    'created_by' => session('school_user_id'),
                ]
            );
        }
        AuditLogController::log('student_attendance', 'create', 'Saved student attendance for ' . $request->attendance_date);
        return response()->json(['message' => 'Student attendance saved successfully.']);
    }

    public function teacherAttendance(Request $request)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        $date = $request->query('date', date('Y-m-d'));

        $teachers = Teacher::where('branch_id', $bid)->where('status', 'active')->orderBy('name')->get()->map(function ($t) use ($date) {
            $att = TeacherAttendance::where('teacher_id', $t->id)->where('attendance_date', $date)->first();
            return [
                'id' => $t->id,
                'name' => $t->name,
                'employee_code' => $t->employee_code ?? '-',
                'status' => $att?->status ?? 'present',
                'remarks' => $att?->remarks ?? '',
            ];
        });

        return response()->json(['items' => $teachers, 'date' => $date]);
    }

    public function storeTeacherAttendance(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['attendance_date' => 'required|date', 'records' => 'required|array']);
        $bid = $this->branchId();

        foreach ($request->records as $rec) {
            TeacherAttendance::updateOrCreate(
                ['branch_id' => $bid, 'teacher_id' => $rec['teacher_id'], 'attendance_date' => $request->attendance_date],
                ['status' => $rec['status'] ?? 'present', 'remarks' => $rec['remarks'] ?? null, 'created_by' => session('school_user_id')]
            );
        }
        return response()->json(['message' => 'Teacher attendance saved successfully.']);
    }

    public function staffAttendance(Request $request)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        $date = $request->query('date', date('Y-m-d'));

        $staff = Employee::where('branch_id', $bid)->where('status', 'active')->with(['department', 'designation'])->orderBy('first_name')->get()->map(function ($e) use ($date) {
            $att = StaffAttendance::where('employee_id', $e->id)->where('attendance_date', $date)->first();
            return [
                'id' => $e->id,
                'name' => trim($e->first_name . ' ' . $e->last_name),
                'employee_code' => $e->employee_code,
                'department' => $e->department?->name ?? '-',
                'status' => $att?->status ?? 'present',
                'remarks' => $att?->remarks ?? '',
            ];
        });

        return response()->json(['items' => $staff, 'date' => $date]);
    }

    public function storeStaffAttendance(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['attendance_date' => 'required|date', 'records' => 'required|array']);
        $bid = $this->branchId();

        foreach ($request->records as $rec) {
            StaffAttendance::updateOrCreate(
                ['branch_id' => $bid, 'employee_id' => $rec['employee_id'], 'attendance_date' => $request->attendance_date],
                ['status' => $rec['status'] ?? 'present', 'remarks' => $rec['remarks'] ?? null, 'created_by' => session('school_user_id')]
            );
        }
        return response()->json(['message' => 'Staff attendance saved successfully.']);
    }

    public function rfidAttendance(Request $request)
    {
        $this->ensureAuth();
        $date = $request->query('date', date('Y-m-d'));
        return response()->json([
            'items' => StudentAttendance::with('student')
                ->where('branch_id', $this->branchId())
                ->where('attendance_date', $date)
                ->latest('id')
                ->get(),
            'date' => $date,
        ]);
    }

    public function storeRfidAttendance(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['card_no' => 'required|string']);
        $student = Student::where('branch_id', $this->branchId())
            ->where(function ($q) use ($request) {
                $q->where('admission_no', $request->card_no)->orWhere('id', $request->card_no);
            })->first();

        if (!$student) {
            return response()->json(['message' => 'No student matched this RFID / Admission number.'], 404);
        }

        $att = StudentAttendance::updateOrCreate(
            ['branch_id' => $this->branchId(), 'student_id' => $student->id, 'attendance_date' => date('Y-m-d')],
            ['session_id' => $this->sessionId(), 'status' => 'present', 'remarks' => 'RFID Scan: ' . $request->card_no, 'created_by' => session('school_user_id')]
        );

        return response()->json(['message' => "Marked Present for {$student->name} ({$student->admission_no}).", 'item' => $att->load('student')]);
    }

    public function biometricLogs()
    {
        $this->ensureAuth();
        return response()->json([
            'items' => BiometricLog::where('branch_id', $this->branchId())->latest('id')->take(200)->get(),
        ]);
    }

    public function reports(Request $request)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        $month = $request->query('month', date('Y-m'));

        $studentPresent = StudentAttendance::where('branch_id', $bid)->where('attendance_date', 'like', "{$month}%")->where('status', 'present')->count();
        $studentAbsent = StudentAttendance::where('branch_id', $bid)->where('attendance_date', 'like', "{$month}%")->where('status', 'absent')->count();
        $teacherPresent = TeacherAttendance::where('branch_id', $bid)->where('attendance_date', 'like', "{$month}%")->where('status', 'present')->count();
        $staffPresent = StaffAttendance::where('branch_id', $bid)->where('attendance_date', 'like', "{$month}%")->where('status', 'present')->count();

        return response()->json([
            'month' => $month,
            'summary' => [
                'student_present' => $studentPresent,
                'student_absent' => $studentAbsent,
                'teacher_present' => $teacherPresent,
                'staff_present' => $staffPresent,
            ],
            'recent' => StudentAttendance::with('student')->where('branch_id', $bid)->latest('attendance_date')->take(50)->get(),
        ]);
    }

    // ─── Student Leave Requests (Admin Review) ───────────────────
    public function studentLeaves(Request $request)
    {
        $this->ensureAuth();
        StudentLeave::ensureTableExists();
        $bid = $this->branchId();
        $status = $request->query('status');

        $query = StudentLeave::with(['student.currentAcademic.schoolClass', 'student.currentAcademic.section', 'student.family'])
            ->where('branch_id', $bid)
            ->latest('id');

        if ($status && in_array($status, ['pending', 'approved', 'rejected'], true)) {
            $query->where('status', $status);
        }

        $items = $query->take(200)->get()->map(fn ($l) => [
            'id' => $l->id,
            'student_id' => $l->student_id,
            'student_name' => $l->student?->name ?? 'Student',
            'admission_no' => $l->student?->admission_no ?? '-',
            'class_name' => $l->student?->currentAcademic?->schoolClass?->name ?? '-',
            'section_name' => $l->student?->currentAcademic?->section?->name ?? '',
            'applied_by_role' => $l->applied_by_role,
            'applied_by_name' => $l->applied_by_name,
            'leave_type' => $l->leave_type,
            'start_date' => $l->start_date?->format('Y-m-d'),
            'end_date' => $l->end_date?->format('Y-m-d'),
            'total_days' => $l->total_days,
            'reason' => $l->reason,
            'attachment_path' => $l->attachment_path,
            'status' => $l->status,
            'admin_remarks' => $l->admin_remarks,
            'created_at' => $l->created_at?->format('d M Y, h:i A'),
        ]);

        return response()->json([
            'items' => $items,
            'summary' => [
                'pending' => StudentLeave::where('branch_id', $bid)->where('status', 'pending')->count(),
                'approved' => StudentLeave::where('branch_id', $bid)->where('status', 'approved')->count(),
                'rejected' => StudentLeave::where('branch_id', $bid)->where('status', 'rejected')->count(),
            ],
        ]);
    }

    public function reviewStudentLeave(Request $request, int $id)
    {
        $this->ensureAuth();
        StudentLeave::ensureTableExists();
        $request->validate([
            'status' => 'required|in:approved,rejected',
            'admin_remarks' => 'nullable|string|max:1000',
        ]);

        $leave = StudentLeave::with('student')->findOrFail($id);
        $leave->update([
            'status' => $request->status,
            'admin_remarks' => $request->admin_remarks,
            'reviewed_by' => session('school_user_id'),
            'reviewed_at' => now(),
        ]);

        // If approved, reflect 'leave' in StudentAttendance for dates in range
        if ($request->status === 'approved' && $leave->start_date && $leave->end_date) {
            $cursor = $leave->start_date->copy();
            $guard = 0;
            while ($cursor->lte($leave->end_date) && $guard < 60) {
                $guard++;
                StudentAttendance::updateOrCreate(
                    [
                        'branch_id' => $leave->branch_id ?: $this->branchId(),
                        'student_id' => $leave->student_id,
                        'attendance_date' => $cursor->format('Y-m-d'),
                    ],
                    [
                        'session_id' => $leave->session_id ?: $this->sessionId(),
                        'status' => 'leave',
                        'remarks' => "Approved {$leave->leave_type}",
                        'created_by' => session('school_user_id'),
                    ]
                );
                $cursor->addDay();
            }
        }

        // Notify student & parent in-app
        $st = $leave->student;
        $statusLabel = ucfirst($request->status);
        $msg = "Leave request ({$leave->leave_type}: {$leave->start_date?->format('d M Y')} to {$leave->end_date?->format('d M Y')}) has been {$statusLabel}."
            . ($request->admin_remarks ? " Note: {$request->admin_remarks}" : '');

        NotificationLog::create([
            'branch_id' => $leave->branch_id ?: $this->branchId(),
            'sender_id' => session('school_user_id'),
            'receiver_type' => 'student',
            'receiver_id' => $leave->student_id,
            'title' => "Leave {$statusLabel}",
            'message' => $msg,
            'status' => 'unread',
        ]);

        if ($st?->family_id) {
            NotificationLog::create([
                'branch_id' => $leave->branch_id ?: $this->branchId(),
                'sender_id' => session('school_user_id'),
                'receiver_type' => 'parent',
                'receiver_id' => $st->family_id,
                'title' => "Leave {$statusLabel} — {$st->name}",
                'message' => $msg,
                'status' => 'unread',
            ]);
        }

        AuditLogController::log('student_leaves', $request->status, "Marked leave #{$leave->id} as {$request->status}");

        return response()->json(['message' => "Leave request {$request->status} successfully.", 'item' => $leave]);
    }

    // ─── School Holiday Calendar (Admin Management) ──────────────
    public function holidays(Request $request)
    {
        $this->ensureAuth();
        SchoolHoliday::ensureTableExists();
        $bid = $this->branchId();
        $items = SchoolHoliday::where('branch_id', $bid)
            ->orderBy('start_date')
            ->get()
            ->map(fn ($h) => [
                'id' => $h->id,
                'title' => $h->title,
                'holiday_type' => $h->holiday_type,
                'start_date' => $h->start_date?->format('Y-m-d'),
                'end_date' => $h->end_date?->format('Y-m-d'),
                'total_days' => ($h->start_date && $h->end_date) ? ($h->start_date->diffInDays($h->end_date) + 1) : 1,
                'description' => $h->description,
                'is_active' => (bool) $h->is_active,
            ]);

        return response()->json(['items' => $items]);
    }

    public function storeHoliday(Request $request)
    {
        $this->ensureAuth();
        SchoolHoliday::ensureTableExists();
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'holiday_type' => 'required|string|max:100',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'description' => 'nullable|string|max:2000',
            'is_active' => 'nullable|boolean',
        ]);

        $item = SchoolHoliday::create([
            'branch_id' => $this->branchId(),
            'session_id' => $this->sessionId(),
            'title' => $data['title'],
            'holiday_type' => $data['holiday_type'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'] ?? $data['start_date'],
            'description' => $data['description'] ?? null,
            'is_active' => $request->has('is_active') ? (bool) $request->boolean('is_active') : true,
            'created_by' => session('school_user_id'),
        ]);

        AuditLogController::log('school_holidays', 'create', "Created holiday: {$item->title}");
        return response()->json(['message' => 'School holiday added to calendar.', 'item' => $item], 201);
    }

    public function updateHoliday(Request $request, int $id)
    {
        $this->ensureAuth();
        SchoolHoliday::ensureTableExists();
        $data = $request->validate([
            'title' => 'required|string|max:255',
            'holiday_type' => 'required|string|max:100',
            'start_date' => 'required|date',
            'end_date' => 'nullable|date|after_or_equal:start_date',
            'description' => 'nullable|string|max:2000',
            'is_active' => 'nullable|boolean',
        ]);

        $item = SchoolHoliday::findOrFail($id);
        $item->update([
            'title' => $data['title'],
            'holiday_type' => $data['holiday_type'],
            'start_date' => $data['start_date'],
            'end_date' => $data['end_date'] ?? $data['start_date'],
            'description' => $data['description'] ?? null,
            'is_active' => $request->has('is_active') ? (bool) $request->boolean('is_active') : $item->is_active,
            'updated_by' => session('school_user_id'),
        ]);

        AuditLogController::log('school_holidays', 'update', "Updated holiday: {$item->title}");
        return response()->json(['message' => 'School holiday updated.', 'item' => $item]);
    }

    public function destroyHoliday(int $id)
    {
        $this->ensureAuth();
        SchoolHoliday::ensureTableExists();
        $item = SchoolHoliday::findOrFail($id);
        $title = $item->title;
        $item->delete();
        AuditLogController::log('school_holidays', 'delete', "Deleted holiday: {$title}");
        return response()->json(['message' => 'School holiday deleted.']);
    }
}

