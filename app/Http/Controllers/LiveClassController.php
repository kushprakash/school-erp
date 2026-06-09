<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\LiveClass;
use App\Models\LiveClassStudent;
use App\Models\LiveClassAttendance;
use App\Models\LiveRecording;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Student;
use App\Models\User;
use App\Services\ZoomService;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class LiveClassController extends Controller
{
    private ZoomService $zoomService;

    public function __construct(ZoomService $zoomService)
    {
        $this->zoomService = $zoomService;
    }

    private function checkAuth()
    {
        return session()->has('school_user_logged_in');
    }

    private function getBranchId()
    {
        $branchId = session('school_user_branch_id');
        if (!$branchId) {
            $branch = \App\Models\Branch::first();
            return $branch ? $branch->id : 1;
        }
        return $branchId;
    }

    private function getSessionId()
    {
        $sessionId = session('school_academic_session_id');
        if (!$sessionId) {
            $session = \App\Models\AcademicSession::where('is_current', 1)->first() ?? \App\Models\AcademicSession::first();
            return $session ? $session->id : null;
        }
        return $sessionId;
    }

    // Helper to get logged-in student
    private function getLoggedInStudent()
    {
        $userId = session('school_user_id');
        $student = Student::where('user_id', $userId)->first();
        if (!$student) {
            $user = \App\Models\User::find($userId);
            if ($user) {
                $student = Student::where('student_email', $user->email)
                    ->orWhere('student_mobile', $user->mobile)
                    ->first();
            }
        }
        return $student;
    }

    /**
     * List live classes
     */
    public function index(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();
        $role = session('school_user_role');

        if ($role === 'Student') {
            $student = $this->getLoggedInStudent();
            if (!$student) {
                return redirect()->route('school.dashboard')->with('error', 'No student profile found linked to this account.');
            }

            $academic = $student->currentAcademic ?? $student->academics()->latest()->first();
            if (!$academic) {
                return redirect()->route('school.dashboard')->with('error', 'No active academic record found.');
            }

            $classId = $academic->class_id;
            $sectionId = $academic->section_id;

            // Fetch live classes scheduled for this student's class and section (or all sections)
            $liveClasses = LiveClass::where('branch_id', $branchId)
                ->where('session_id', $sessionId)
                ->where('class_id', $classId)
                ->where(function ($q) use ($sectionId) {
                    $q->whereNull('section_id')->orWhere('section_id', $sectionId);
                })
                ->where('start_time', '>=', now()->subHours(2)) // Show classes scheduled today/upcoming
                ->with(['class', 'section', 'subject', 'teacher'])
                ->orderBy('start_time', 'asc')
                ->get();

            return view('school.live.index', compact('liveClasses', 'role', 'student'));
        }

        // Admin/Teacher view: List scheduled meetings
        $classes = SchoolClass::where('branch_id', $branchId)->get();
        $sections = Section::where('branch_id', $branchId)->get();
        $subjects = Subject::where('branch_id', $branchId)->get();
        $teachers = User::where('branch_id', $branchId)->get(); // Teachers are users

        $query = LiveClass::where('branch_id', $branchId)
            ->where('session_id', $sessionId)
            ->with(['class', 'section', 'subject', 'teacher']);

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        $liveClasses = $query->orderBy('start_time', 'desc')->get();

        return view('school.live.index', compact('liveClasses', 'classes', 'sections', 'subjects', 'teachers', 'role'));
    }

    /**
     * Store scheduled live class
     */
    public function store(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'class_id' => 'required|exists:tenant.classes,id',
            'section_id' => 'nullable|exists:tenant.sections,id',
            'subject_id' => 'required|exists:tenant.subjects,id',
            'teacher_id' => 'required|exists:tenant.users,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'live_type' => 'required|string|in:zoom,youtube_live,google_meet',
            'start_time' => 'required|date',
            'duration' => 'required|integer|min:5|max:300',
            'meeting_url' => 'nullable|url|required_if:live_type,youtube_live,google_meet',
        ]);

        DB::connection('tenant')->beginTransaction();
        try {
            $meetingId = null;
            $password = null;
            $joinUrl = $request->meeting_url;

            if ($request->live_type === 'zoom') {
                if (!$this->zoomService->isConfigured()) {
                    Log::warning('Zoom Server-to-Server OAuth is not configured. Falling back to mock meeting.');
                }

                // Create Zoom meeting using our API service
                $meetingResult = $this->zoomService->createMeeting($request->title, $request->start_time, $request->duration);

                if (!$meetingResult['success']) {
                    throw new \Exception($meetingResult['error']);
                }

                $meetingId = $meetingResult['meeting_id'];
                $password = $meetingResult['password'];
                $joinUrl = $meetingResult['join_url'];
            } elseif ($request->live_type === 'youtube_live') {
                // Extract video ID from youtube URL if it's YouTube Live stream link
                preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?|live)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $request->meeting_url, $match);
                $meetingId = $match[1] ?? null;
            }

            $liveClass = LiveClass::create([
                'branch_id' => $this->getBranchId(),
                'session_id' => $this->getSessionId(),
                'class_id' => $request->class_id,
                'section_id' => $request->section_id,
                'subject_id' => $request->subject_id,
                'teacher_id' => $request->teacher_id,
                'title' => $request->title,
                'description' => $request->description,
                'live_type' => $request->live_type,
                'start_time' => $request->start_time,
                'duration' => $request->duration,
                'meeting_id' => $meetingId,
                'meeting_password' => $password,
                'join_url' => $joinUrl,
                'status' => 'pending',
                'created_by' => session('school_user_id'),
            ]);

            DB::connection('tenant')->commit();
            AuditLogController::log('live_class', 'create', 'Scheduled live class meeting: ' . $liveClass->title);

            return redirect()->route('school.live.index')->with('success', 'Live class scheduled successfully.');
        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return back()->with('error', 'Error scheduling live class: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Delete scheduled live class
     */
    public function destroy($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        try {
            $liveClass = LiveClass::findOrFail($id);
            $liveClass->delete();

            AuditLogController::log('live_class', 'delete', 'Cancelled/Deleted live class: ' . $liveClass->title);
            return redirect()->route('school.live.index')->with('success', 'Live class deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error deleting live class: ' . $e->getMessage());
        }
    }

    /**
     * Join Video Portal (Teacher hosts or Student attends)
     */
    public function join(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $liveClass = LiveClass::with(['class', 'section', 'subject', 'teacher'])->findOrFail($id);
        $role = session('school_user_role');
        
        $signature = null;
        $apiKey = null;
        $meetingRole = 0; // default student/attendee

        $user = \App\Models\User::find(session('school_user_id'));
        $userName = $user ? $user->name : 'Guest User';
        $userEmail = $user ? $user->email : 'guest@school.com';

        if ($liveClass->live_type === 'zoom') {
            if (!$this->zoomService->isConfigured()) {
                Log::warning('Zoom integration is not configured. Falling back to dummy key/signature for testing.');
            }

            // If the user role is School Admin, Principal, or the assigned Teacher, they join as HOST (role=1)
            if (in_array($role, ['School Admin', 'Principal']) || session('school_user_id') == $liveClass->teacher_id) {
                $meetingRole = 1;
            }

            $signature = $this->zoomService->generateSignature($liveClass->meeting_id, $meetingRole);
            $apiKey = $this->zoomService->getClientId();
        }

        // Get student id if student is joining (for attendance heartbeat logging)
        $student = null;
        if ($role === 'Student') {
            $student = $this->getLoggedInStudent();
        }

        return view('school.live.join', compact('liveClass', 'signature', 'apiKey', 'meetingRole', 'student', 'role', 'userName', 'userEmail'));
    }

    /**
     * Dynamic Attendance Heartbeat Endpoint
     * Log attendance every 30 seconds while student is inside join portal
     */
    public function trackAttendance(Request $request)
    {
        if (!$this->checkAuth()) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $request->validate([
            'live_class_id' => 'required|exists:tenant.live_classes,id',
            'ping_duration' => 'required|integer' // seconds in this ping (e.g. 30)
        ]);

        $student = $this->getLoggedInStudent();
        if (!$student) {
            return response()->json(['error' => 'Student record not found.'], 404);
        }

        // Find or create attendance entry for today
        $attendance = LiveClassAttendance::firstOrNew([
            'branch_id' => $student->branch_id,
            'live_class_id' => $request->live_class_id,
            'student_id' => $student->id,
        ]);

        if (!$attendance->exists) {
            $attendance->joined_at = now();
        }
        
        $attendance->left_at = now();
        $attendance->duration += $request->ping_duration;
        $attendance->save();

        return response()->json([
            'success' => true,
            'duration' => $attendance->duration
        ]);
    }

    /**
     * Recordings archives
     */
    public function recordings(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $role = session('school_user_role');

        $liveClasses = LiveClass::where('branch_id', $branchId)->get();

        $query = LiveRecording::where('branch_id', $branchId)->with('liveClass');
        
        if ($role === 'Student') {
            $student = $this->getLoggedInStudent();
            if ($student) {
                $academic = $student->currentAcademic ?? $student->academics()->latest()->first();
                if ($academic) {
                    $query->whereHas('liveClass', function ($q) use ($academic) {
                        $q->where('class_id', $academic->class_id);
                    });
                }
            }
        }

        $recordings = $query->latest()->get();

        return view('school.live.recordings', compact('recordings', 'liveClasses', 'role'));
    }

    /**
     * Save class recording link
     */
    public function storeRecording(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'live_class_id' => 'required|exists:tenant.live_classes,id',
            'title' => 'required|string|max:255',
            'video_source' => 'required|string|in:bunny_stream,youtube,vimeo,upload',
            'video_url' => 'required|string',
        ]);

        try {
            $videoId = null;
            if ($request->video_source === 'youtube') {
                preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?|live)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $request->video_url, $match);
                $videoId = $match[1] ?? null;
            } elseif ($request->video_source === 'vimeo') {
                preg_match('%vimeo\.com/(?:video/)?([0-9]+)%i', $request->video_url, $match);
                $videoId = $match[1] ?? null;
            }

            LiveRecording::create([
                'branch_id' => $this->getBranchId(),
                'live_class_id' => $request->live_class_id,
                'title' => $request->title,
                'video_source' => $request->video_source,
                'video_id' => $videoId,
                'video_url' => $request->video_url,
                'created_by' => session('school_user_id'),
            ]);

            AuditLogController::log('live_class_recording', 'create', 'Uploaded live class recording: ' . $request->title);
            return redirect()->route('school.live.recordings')->with('success', 'Recording added successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error adding recording: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Delete class recording
     */
    public function deleteRecording($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        try {
            $recording = LiveRecording::findOrFail($id);
            $recording->delete();

            AuditLogController::log('live_class_recording', 'delete', 'Deleted class recording: ' . $recording->title);
            return redirect()->route('school.live.recordings')->with('success', 'Recording deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error deleting recording: ' . $e->getMessage());
        }
    }

    /**
     * Live Attendance Reports
     */
    public function reports(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $classId = $request->input('class_id');
        $liveClassId = $request->input('live_class_id');

        $classes = SchoolClass::where('branch_id', $branchId)->get();
        $liveClasses = LiveClass::where('branch_id', $branchId)->get();

        $query = LiveClassAttendance::where('branch_id', $branchId)
            ->with(['student.currentAcademic.class', 'liveClass.class']);

        if ($classId) {
            $query->whereHas('student.currentAcademic', function ($q) use ($classId) {
                $q->where('class_id', $classId);
            });
        }

        if ($liveClassId) {
            $query->where('live_class_id', $liveClassId);
        }

        $logs = $query->latest()->get();

        // Calculate statistics
        $totalHours = round(LiveClassAttendance::where('branch_id', $branchId)->sum('duration') / 3600, 1);
        $totalJoins = LiveClassAttendance::where('branch_id', $branchId)->count();
        $activeStudents = LiveClassAttendance::where('branch_id', $branchId)->distinct('student_id')->count('student_id');

        return view('school.live.reports', compact('logs', 'classes', 'liveClasses', 'classId', 'liveClassId', 'totalHours', 'totalJoins', 'activeStudents'));
    }
}
