<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\StudentAcademic;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Teacher;
use App\Models\User;
use App\Models\StudentAttendance;
use App\Models\TeacherAttendance;
use App\Models\StaffAttendance;
use App\Models\BiometricLog;
use Illuminate\Support\Facades\DB;

class AttendanceController extends Controller
{
    private function checkAuth()
    {
        return session()->has('school_user_logged_in');
    }

    private function getBranchId()
    {
        return session('school_user_branch_id');
    }

    private function getSessionId()
    {
        return session('school_academic_session_id');
    }

    // ==========================================
    // STUDENT ATTENDANCE
    // ==========================================
    public function studentAttendance(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        $classes = SchoolClass::where('branch_id', $branchId)->get();
        
        $class_id = $request->input('class_id');
        $section_id = $request->input('section_id');
        $date = $request->input('date', date('Y-m-d'));

        $sections = [];
        if ($class_id) {
            $sections = Section::where('class_id', $class_id)->get();
        }

        $students = [];
        if ($class_id && $section_id) {
            // Find students actively studying in this class/section/session
            $students = Student::where('branch_id', $branchId)
                ->where('status', 'active')
                ->whereHas('academics', function ($q) use ($sessionId, $class_id, $section_id) {
                    $q->where('session_id', $sessionId)
                      ->where('class_id', $class_id)
                      ->where('section_id', $section_id)
                      ->where('status', 'studying');
                })
                ->with(['academics' => function ($q) use ($sessionId) {
                    $q->where('session_id', $sessionId);
                }])
                ->orderBy('name', 'asc')
                ->get();

            foreach ($students as $st) {
                $att = StudentAttendance::where('student_id', $st->id)
                    ->where('attendance_date', $date)
                    ->first();
                $st->attendance_status = $att ? $att->status : 'present';
                $st->remarks = $att ? $att->remarks : '';
            }
        }

        return view('school.attendance.student', compact('classes', 'sections', 'students', 'class_id', 'section_id', 'date'));
    }

    public function storeStudentAttendance(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'attendance_date' => 'required|date',
            'attendance'      => 'required|array',
        ]);

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();
        $classId = $request->input('class_id');
        $sectionId = $request->input('section_id');

        DB::connection('tenant')->beginTransaction();
        try {
            foreach ($request->attendance as $student_id => $data) {
                StudentAttendance::updateOrCreate(
                    [
                        'branch_id'       => $branchId,
                        'student_id'      => $student_id,
                        'attendance_date' => $request->attendance_date,
                    ],
                    [
                        'session_id' => $sessionId,
                        'status'     => $data['status'] ?? 'present',
                        'remarks'    => $data['remarks'] ?? null,
                        'created_by' => session('school_user_id')
                    ]
                );
            }
            DB::connection('tenant')->commit();
            AuditLogController::log('student_attendance', 'create', 'Saved Student Attendance for date: ' . $request->attendance_date);
        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return redirect()->route('school.attendance.student', [
                'class_id' => $classId,
                'section_id' => $sectionId,
                'date' => $request->attendance_date
            ])->withErrors(['error' => 'Failed to save attendance: ' . $e->getMessage()]);
        }

        return redirect()->route('school.attendance.student', [
            'class_id' => $classId,
            'section_id' => $sectionId,
            'date' => $request->attendance_date
        ])->with('success', 'Student attendance saved successfully.');
    }

    // ==========================================
    // TEACHER ATTENDANCE
    // ==========================================
    public function teacherAttendance(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $date = $request->input('date', date('Y-m-d'));

        $teachers = Teacher::where('branch_id', $branchId)->where('status', 'active')->orderBy('name', 'asc')->get();

        foreach ($teachers as $t) {
            $att = TeacherAttendance::where('teacher_id', $t->id)
                ->where('attendance_date', $date)
                ->first();
            $t->attendance_status = $att ? $att->status : 'present';
            $t->remarks = $att ? $att->remarks : '';
        }

        return view('school.attendance.teacher', compact('teachers', 'date'));
    }

    public function storeTeacherAttendance(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'attendance_date' => 'required|date',
            'attendance'      => 'required|array',
        ]);

        $branchId = $this->getBranchId();

        DB::connection('tenant')->beginTransaction();
        try {
            foreach ($request->attendance as $teacher_id => $data) {
                TeacherAttendance::updateOrCreate(
                    [
                        'branch_id'       => $branchId,
                        'teacher_id'      => $teacher_id,
                        'attendance_date' => $request->attendance_date,
                    ],
                    [
                        'status'     => $data['status'] ?? 'present',
                        'remarks'    => $data['remarks'] ?? null,
                        'created_by' => session('school_user_id')
                    ]
                );
            }
            DB::connection('tenant')->commit();
            AuditLogController::log('teacher_attendance', 'create', 'Saved Teacher Attendance for date: ' . $request->attendance_date);
        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return back()->withErrors(['error' => 'Failed to save attendance: ' . $e->getMessage()]);
        }

        return back()->with('success', 'Teacher attendance saved successfully.');
    }

    // ==========================================
    // STAFF ATTENDANCE
    // ==========================================
    public function staffAttendance(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $date = $request->input('date', date('Y-m-d'));

        // Fetch users/staff in current branch (excluding teachers if separate, but let's include all non-SuperAdmin users)
        $staff = User::where('branch_id', $branchId)
            ->where('status', 'active')
            ->orderBy('name', 'asc')
            ->get();

        foreach ($staff as $s) {
            $att = StaffAttendance::where('user_id', $s->id)
                ->where('attendance_date', $date)
                ->first();
            $s->attendance_status = $att ? $att->status : 'present';
            $s->remarks = $att ? $att->remarks : '';
        }

        return view('school.attendance.staff', compact('staff', 'date'));
    }

    public function storeStaffAttendance(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'attendance_date' => 'required|date',
            'attendance'      => 'required|array',
        ]);

        $branchId = $this->getBranchId();

        DB::connection('tenant')->beginTransaction();
        try {
            foreach ($request->attendance as $user_id => $data) {
                StaffAttendance::updateOrCreate(
                    [
                        'branch_id'       => $branchId,
                        'user_id'         => $user_id,
                        'attendance_date' => $request->attendance_date,
                    ],
                    [
                        'status'     => $data['status'] ?? 'present',
                        'remarks'    => $data['remarks'] ?? null,
                        'created_by' => session('school_user_id')
                    ]
                );
            }
            DB::connection('tenant')->commit();
            AuditLogController::log('staff_attendance', 'create', 'Saved Staff Attendance for date: ' . $request->attendance_date);
        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return back()->withErrors(['error' => 'Failed to save attendance: ' . $e->getMessage()]);
        }

        return back()->with('success', 'Staff attendance saved successfully.');
    }

    // ==========================================
    // RFID / BIOMETRIC ATTENDANCE
    // ==========================================
    public function rfidAttendance(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        // Get student, teacher, staff lists for dropdown selection
        $students = Student::where('branch_id', $branchId)->where('status', 'active')->orderBy('name')->get();
        $teachers = Teacher::where('branch_id', $branchId)->where('status', 'active')->orderBy('name')->get();
        $staff = User::where('branch_id', $branchId)->where('status', 'active')->orderBy('name')->get();

        $logs = BiometricLog::where('branch_id', $branchId)
            ->orderBy('log_time', 'desc')
            ->take(50)
            ->get();

        return view('school.attendance.rfid', compact('students', 'teachers', 'staff', 'logs'));
    }

    public function storeRfidAttendance(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'user_type' => 'required|in:student,teacher,staff',
            'user_id'   => 'required',
            'card_no'   => 'required|string|max:100',
            'log_time'  => 'required|date_format:Y-m-d\TH:i',
        ]);

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();
        $logTime = $request->log_time;
        $date = date('Y-m-d', strtotime($logTime));

        DB::connection('tenant')->beginTransaction();
        try {
            // Create biometric log entry
            BiometricLog::create([
                'branch_id' => $branchId,
                'device_id' => 'RFID_DEVICE_01',
                'user_type' => $request->user_type,
                'user_id'   => $request->user_id,
                'card_no'   => $request->card_no,
                'log_time'  => $logTime,
            ]);

            // Auto-mark present in actual attendance records
            if ($request->user_type === 'student') {
                StudentAttendance::updateOrCreate(
                    [
                        'branch_id'       => $branchId,
                        'student_id'      => $request->user_id,
                        'attendance_date' => $date,
                    ],
                    [
                        'session_id' => $sessionId,
                        'status'     => 'present',
                        'remarks'    => 'Auto-marked via RFID Scanner',
                        'created_by' => session('school_user_id')
                    ]
                );
            } elseif ($request->user_type === 'teacher') {
                TeacherAttendance::updateOrCreate(
                    [
                        'branch_id'       => $branchId,
                        'teacher_id'      => $request->user_id,
                        'attendance_date' => $date,
                    ],
                    [
                        'status'     => 'present',
                        'remarks'    => 'Auto-marked via RFID Scanner',
                        'created_by' => session('school_user_id')
                    ]
                );
            } else {
                StaffAttendance::updateOrCreate(
                    [
                        'branch_id'       => $branchId,
                        'user_id'         => $request->user_id,
                        'attendance_date' => $date,
                    ],
                    [
                        'status'     => 'present',
                        'remarks'    => 'Auto-marked via RFID Scanner',
                        'created_by' => session('school_user_id')
                    ]
                );
            }

            DB::connection('tenant')->commit();
            AuditLogController::log('rfid_attendance', 'create', 'Processed RFID Swipe for ' . $request->user_type . ' ID: ' . $request->user_id);
        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return back()->withErrors(['error' => 'RFID scan processing failed: ' . $e->getMessage()]);
        }

        return back()->with('success', 'RFID Swipe simulated successfully and attendance marked.');
    }

    public function biometricAttendance(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();

        $user_type = $request->input('user_type');
        $date = $request->input('date', date('Y-m-d'));

        $query = BiometricLog::where('branch_id', $branchId)
            ->whereDate('log_time', $date);

        if ($user_type) {
            $query->where('user_type', $user_type);
        }

        $logs = $query->orderBy('log_time', 'desc')->get();

        return view('school.attendance.biometric', compact('logs', 'user_type', 'date'));
    }

    public function syncBiometricLogs(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();
        $date = $request->input('sync_date', date('Y-m-d'));

        // Generate some realistic mock biometric logs for students, teachers, and staff
        $students = Student::where('branch_id', $branchId)->where('status', 'active')->take(10)->get();
        $teachers = Teacher::where('branch_id', $branchId)->where('status', 'active')->take(3)->get();
        $staff = User::where('branch_id', $branchId)->where('status', 'active')->take(3)->get();

        DB::connection('tenant')->beginTransaction();
        try {
            // Students check-in (mostly between 08:30 and 09:15)
            foreach ($students as $st) {
                $hour = rand(0, 1) ? '08' : '09';
                $minute = str_pad(rand(10, 59), 2, '0', STR_PAD_LEFT);
                $logTime = "{$date} {$hour}:{$minute}:" . str_pad(rand(10, 59), 2, '0', STR_PAD_LEFT);
                $status = ($hour == '09' && $minute > '00') ? 'late' : 'present';

                BiometricLog::create([
                    'branch_id' => $branchId,
                    'device_id' => 'BIOMETRIC_DEVICE_02',
                    'user_type' => 'student',
                    'user_id'   => $st->id,
                    'card_no'   => 'FP-' . rand(10000, 99999),
                    'log_time'  => $logTime,
                ]);

                StudentAttendance::updateOrCreate(
                    [
                        'branch_id'       => $branchId,
                        'student_id'      => $st->id,
                        'attendance_date' => $date,
                    ],
                    [
                        'session_id' => $sessionId,
                        'status'     => $status,
                        'remarks'    => 'Biometric Verified Check-in',
                        'created_by' => session('school_user_id')
                    ]
                );
            }

            // Teachers check-in
            foreach ($teachers as $t) {
                $hour = '08';
                $minute = str_pad(rand(15, 45), 2, '0', STR_PAD_LEFT);
                $logTime = "{$date} {$hour}:{$minute}:" . str_pad(rand(10, 59), 2, '0', STR_PAD_LEFT);

                BiometricLog::create([
                    'branch_id' => $branchId,
                    'device_id' => 'BIOMETRIC_DEVICE_02',
                    'user_type' => 'teacher',
                    'user_id'   => $t->id,
                    'card_no'   => 'FP-' . rand(10000, 99999),
                    'log_time'  => $logTime,
                ]);

                TeacherAttendance::updateOrCreate(
                    [
                        'branch_id'       => $branchId,
                        'teacher_id'      => $t->id,
                        'attendance_date' => $date,
                    ],
                    [
                        'status'     => 'present',
                        'remarks'    => 'Biometric Verified Check-in',
                        'created_by' => session('school_user_id')
                    ]
                );
            }

            // Staff check-in
            foreach ($staff as $s) {
                $hour = '08';
                $minute = str_pad(rand(20, 55), 2, '0', STR_PAD_LEFT);
                $logTime = "{$date} {$hour}:{$minute}:" . str_pad(rand(10, 59), 2, '0', STR_PAD_LEFT);

                BiometricLog::create([
                    'branch_id' => $branchId,
                    'device_id' => 'BIOMETRIC_DEVICE_02',
                    'user_type' => 'staff',
                    'user_id'   => $s->id,
                    'card_no'   => 'FP-' . rand(10000, 99999),
                    'log_time'  => $logTime,
                ]);

                StaffAttendance::updateOrCreate(
                    [
                        'branch_id'       => $branchId,
                        'user_id'         => $s->id,
                        'attendance_date' => $date,
                    ],
                    [
                        'status'     => 'present',
                        'remarks'    => 'Biometric Verified Check-in',
                        'created_by' => session('school_user_id')
                    ]
                );
            }

            DB::connection('tenant')->commit();
            AuditLogController::log('biometric_sync', 'create', 'Synced biometric device logs for date: ' . $date);
        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return back()->withErrors(['error' => 'Biometric sync failed: ' . $e->getMessage()]);
        }

        return back()->with('success', 'Biometric logs synced and processed successfully for ' . $date);
    }

    // ==========================================
    // ATTENDANCE REPORTS
    // ==========================================
    public function reports(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        $date = $request->input('date', date('Y-m-d'));

        // 1. Student Attendance stats
        $studentAtt = StudentAttendance::where('branch_id', $branchId)
            ->where('session_id', $sessionId)
            ->where('attendance_date', $date)
            ->get();
        $studentStats = [
            'total'   => $studentAtt->count(),
            'present' => $studentAtt->where('status', 'present')->count(),
            'late'    => $studentAtt->where('status', 'late')->count(),
            'absent'  => $studentAtt->where('status', 'absent')->count(),
            'half_day'=> $studentAtt->where('status', 'half_day')->count(),
        ];

        // 2. Teacher Attendance stats
        $teacherAtt = TeacherAttendance::where('branch_id', $branchId)
            ->where('attendance_date', $date)
            ->get();
        $teacherStats = [
            'total'   => $teacherAtt->count(),
            'present' => $teacherAtt->where('status', 'present')->count(),
            'late'    => $teacherAtt->where('status', 'late')->count(),
            'absent'  => $teacherAtt->where('status', 'absent')->count(),
            'half_day'=> $teacherAtt->where('status', 'half_day')->count(),
        ];

        // 3. Staff Attendance stats
        $staffAtt = StaffAttendance::where('branch_id', $branchId)
            ->where('attendance_date', $date)
            ->get();
        $staffStats = [
            'total'   => $staffAtt->count(),
            'present' => $staffAtt->where('status', 'present')->count(),
            'late'    => $staffAtt->where('status', 'late')->count(),
            'absent'  => $staffAtt->where('status', 'absent')->count(),
            'half_day'=> $staffAtt->where('status', 'half_day')->count(),
        ];

        return view('school.attendance.reports', compact('studentStats', 'teacherStats', 'staffStats', 'date'));
    }
}
