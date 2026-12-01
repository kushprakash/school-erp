<?php

namespace App\Http\Controllers\Api\School;

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\BiometricLog;
use App\Models\Branch;
use App\Models\Employee;
use App\Models\EmployeeAttendance;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\StaffAttendance;
use App\Models\Student;
use App\Models\StudentAttendance;
use App\Models\Teacher;
use App\Models\TeacherAttendance;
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
}

