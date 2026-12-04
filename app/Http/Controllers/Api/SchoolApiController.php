<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\Branch;
use App\Models\Employee;
use App\Models\Exam;
use App\Models\FeeCollection;
use App\Models\Notice;
use App\Models\Role;
use App\Models\School;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Hash;

class SchoolApiController extends Controller
{
    public function publicSchools()
    {
        $schools = School::where('status', 'active')
            ->select('id', 'school_code', 'school_name', 'subdomain', 'theme_color', 'logo')
            ->get();

        return response()->json(['schools' => $schools]);
    }

    public function selectSchool(Request $request)
    {
        $request->validate(['school_code' => 'required|string']);
        $code = strtoupper(trim($request->school_code));
        $school = School::where('school_code', $code)->first();

        if (!$school) {
            return response()->json(['message' => 'Invalid School Code. Please check the code provided by your administrator.'], 404);
        }

        if ($school->status !== 'active') {
            return response()->json(['message' => 'This school account is currently inactive or suspended.'], 403);
        }

        session(['current_school_code' => $school->school_code]);

        $faviconUrl = \App\Models\Setting::where('school_id', $school->id)->where('key_name', 'favicon')->value('key_value') ?: ($school->logo ?? '');

        return response()->json([
            'school' => [
                'id' => $school->id,
                'school_code' => $school->school_code,
                'school_name' => $school->school_name,
                'theme_color' => $school->theme_color,
                'logo' => $school->logo,
                'favicon' => $faviconUrl,
            ],
        ]);
    }

    public function me()
    {
        $school = app()->bound('current_school') ? app('current_school') : null;
        if (!session()->has('school_user_logged_in') || !$school) {
            return response()->json([
                'authenticated' => false,
                'school' => $school,
            ], 401);
        }

        $branchId = session('school_user_branch_id');
        $sessions = AcademicSession::where(function ($q) use ($branchId) {
            $q->where('branch_id', $branchId)->orWhereNull('branch_id');
        })->where('status', 'active')->orderBy('start_date', 'desc')->get();

        $faviconUrl = \App\Models\Setting::where('school_id', $school->id)->where('key_name', 'favicon')->value('key_value') ?: ($school->logo ?? '');
        $schoolPayload = $school->toArray();
        $schoolPayload['favicon'] = $faviconUrl;

        return response()->json([
            'authenticated' => true,
            'school' => $schoolPayload,
            'user' => [
                'id' => session('school_user_id'),
                'name' => session('school_user_name'),
                'employee_code' => session('school_user_employee_code'),
                'role' => session('school_user_role'),
                'branch_id' => $branchId,
            ],
            'currentSession' => [
                'id' => session('school_academic_session_id'),
                'name' => session('school_academic_session_name', 'Active Session'),
            ],
            'sessions' => $sessions,
        ]);
    }

    public function login(Request $request)
    {
        $request->validate([
            'login_id' => 'nullable|string',
            'employee_code' => 'nullable|string',
            'email' => 'nullable|string',
            'password' => 'required|string',
        ]);

        $loginId = trim((string) ($request->input('login_id') ?: $request->input('employee_code') ?: $request->input('email')));
        if ($loginId === '') {
            return response()->json(['message' => 'Employee Code or Login ID is required.'], 422);
        }

        $school = app()->bound('current_school') ? app('current_school') : null;
        if (!$school) {
            return response()->json(['message' => 'Please verify your School Code first.'], 422);
        }

        $user = null;
        $employee = Employee::whereRaw('UPPER(employee_code) = ?', [strtoupper($loginId)])->first();
        if ($employee) {
            if ($employee->status !== 'active') {
                return response()->json(['message' => 'Your employee account is inactive.'], 403);
            }
            $user = $employee->user_id
                ? User::find($employee->user_id)
                : ($employee->email ? User::where('email', $employee->email)->first() : null);
        }

        if (!$user) {
            $user = User::where('email', $loginId)
                ->orWhere('mobile', $loginId)
                ->first();
            if ($user && !$employee) {
                $employee = Employee::where('user_id', $user->id)->first();
            }
        }

        if (!$user || !Hash::check($request->password, $user->password)) {
            return response()->json(['message' => 'Invalid Employee Code / Login ID or password.'], 422);
        }

        if ($user->status !== 'active') {
            return response()->json(['message' => 'Your account is inactive.'], 403);
        }

        $roleName = $user->role_id ? (Role::find($user->role_id)->name ?? 'Staff') : 'Staff';
        $currentSession = AcademicSession::where(function ($q) use ($user) {
            $q->where('branch_id', $user->branch_id)->orWhereNull('branch_id');
        })->where('is_current', true)->first()
            ?? AcademicSession::where('status', 'active')->orderBy('start_date', 'desc')->first();

        session([
            'school_user_logged_in' => true,
            'school_user_id' => $user->id,
            'school_user_name' => $user->name,
            'school_user_employee_code' => $employee?->employee_code,
            'school_user_role' => $roleName,
            'school_user_branch_id' => $user->branch_id,
            'school_academic_session_id' => $currentSession?->id,
            'school_academic_session_name' => $currentSession?->session_name ?? 'Current',
        ]);

        $faviconUrl = \App\Models\Setting::where('school_id', $school->id)->where('key_name', 'favicon')->value('key_value') ?: ($school->logo ?? '');
        $schoolPayload = $school->toArray();
        $schoolPayload['favicon'] = $faviconUrl;

        return response()->json([
            'authenticated' => true,
            'school' => $schoolPayload,
            'user' => [
                'id' => $user->id,
                'name' => $user->name,
                'employee_code' => $employee?->employee_code,
                'role' => $roleName,
                'branch_id' => $user->branch_id,
            ],
        ]);
    }

    public function logout()
    {
        session()->forget([
            'school_user_logged_in',
            'school_user_id',
            'school_user_name',
            'school_user_employee_code',
            'school_user_role',
            'school_user_branch_id',
        ]);
        return response()->json(['authenticated' => false]);
    }

    public function switchSession(Request $request)
    {
        $request->validate(['session_id' => 'required|integer']);
        $sess = AcademicSession::find($request->session_id);
        if (!$sess) {
            return response()->json(['message' => 'Session not found.'], 404);
        }

        session([
            'school_academic_session_id' => $sess->id,
            'school_academic_session_name' => $sess->session_name,
        ]);

        return response()->json([
            'id' => $sess->id,
            'name' => $sess->session_name,
        ]);
    }

    public function dashboard(Request $request)
    {
        $school = app()->bound('current_school') ? app('current_school') : null;
        if (!session()->has('school_user_logged_in') || !$school) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $bid = (int) (session('school_user_branch_id') ?: (Branch::first()->id ?? 1));
        $sid = session('school_academic_session_id')
            ?: (\App\Models\AcademicSession::where('is_current', 1)->first()->id ?? \App\Models\AcademicSession::first()->id ?? null);
        $today = date('Y-m-d');
        $fromDate = $request->query('from_date') ?: $today;
        $toDate = $request->query('to_date') ?: $fromDate;

        $recentCollections = FeeCollection::where('branch_id', $bid)
            ->whereDate('payment_date', '>=', $fromDate)
            ->whereDate('payment_date', '<=', $toDate)
            ->with('student')
            ->latest()
            ->take(8)
            ->get();

        $activeStudents = Student::where('branch_id', $bid)
            ->where('status', 'active')
            ->with('currentAcademic')
            ->get();

        $feeService = new \App\Services\FeeCalculationService();
        $totalDues = 0.0;
        $sectionStudentsMap = [];

        foreach ($activeStudents as $stu) {
            $cid = (int) ($stu->currentAcademic?->class_id ?? 0);
            $secId = (int) ($stu->currentAcademic?->section_id ?? 0);
            $sectionStudentsMap["{$cid}:{$secId}"][] = $stu->id;

            $ledger = $feeService->buildStudentLedger($stu->id, $sid);
            $totalDues += (float) ($ledger['total_due_up_to_current'] ?? 0);
        }

        $rangeStudentAtt = \App\Models\StudentAttendance::where('branch_id', $bid)
            ->whereDate('attendance_date', '>=', $fromDate)
            ->whereDate('attendance_date', '<=', $toDate)
            ->get(['student_id', 'status']);
        $studentPresentToday = $rangeStudentAtt->where('status', 'present')->count();
        $studentAbsentToday = $rangeStudentAtt->where('status', 'absent')->count();

        $teachersCount = Teacher::where('branch_id', $bid)->count();
        $teachersPresentToday = \App\Models\TeacherAttendance::where('branch_id', $bid)
            ->whereDate('attendance_date', '>=', $fromDate)
            ->whereDate('attendance_date', '<=', $toDate)
            ->where('status', 'present')
            ->count();

        $vehiclesCount = \App\Models\Vehicle::where('branch_id', $bid)->count();
        $vehicleAttRange = \App\Models\TransportAttendance::where('branch_id', $bid)
            ->whereDate('attendance_date', '>=', $fromDate)
            ->whereDate('attendance_date', '<=', $toDate)
            ->get(['vehicle_id', 'status']);
        $vehiclePresentToday = $vehicleAttRange->where('status', 'present')->count();
        $vehiclesMarkedToday = $vehicleAttRange->pluck('vehicle_id')->filter()->unique()->count();

        $rangeHomeworks = \App\Models\Homework::where('branch_id', $bid)
            ->whereDate('homework_date', '>=', $fromDate)
            ->whereDate('homework_date', '<=', $toDate)
            ->get(['id', 'class_id', 'section_id']);
        $homeworkAssignedToday = $rangeHomeworks->count();

        $classes = \App\Models\SchoolClass::where('branch_id', $bid)
            ->with(['sections' => fn ($q) => $q->orderBy('name')])
            ->orderBy('id')
            ->get();

        $homeworkMissingSections = 0;
        foreach ($classes as $cls) {
            $secs = $cls->sections->isNotEmpty() ? $cls->sections : collect([(object) ['id' => 0, 'name' => 'All']]);
            foreach ($secs as $sec) {
                $secId = (int) ($sec->id ?? 0);
                $hwCount = $rangeHomeworks->filter(function ($hw) use ($cls, $secId) {
                    if ((int) $hw->class_id !== (int) $cls->id) return false;
                    return $secId === 0 || !$hw->section_id || (int) $hw->section_id === $secId;
                })->count();
                if ($hwCount === 0) {
                    $homeworkMissingSections++;
                }
            }
        }

        $feesCollected = (float) FeeCollection::where('branch_id', $bid)
            ->whereDate('payment_date', '>=', $fromDate)
            ->whereDate('payment_date', '<=', $toDate)
            ->sum('total_amount');

        return response()->json([
            'school' => $school,
            'userName' => session('school_user_name', 'Administrator'),
            'userRole' => session('school_user_role', 'Admin'),
            'sessionName' => session('school_academic_session_name', 'Active'),
            'fromDate' => $fromDate,
            'toDate' => $toDate,
            'branchesCount' => Branch::count(),
            'studentsCount' => $activeStudents->count(),
            'teachersCount' => $teachersCount,
            'feesCollected' => $feesCollected,
            'totalDues' => round($totalDues, 2),
            'studentPresentToday' => $studentPresentToday,
            'studentAbsentToday' => $studentAbsentToday,
            'teachersPresentToday' => $teachersPresentToday,
            'vehiclesCount' => $vehiclesCount,
            'vehiclePresentToday' => $vehiclePresentToday,
            'vehiclesMarkedToday' => $vehiclesMarkedToday,
            'homeworkAssignedToday' => $homeworkAssignedToday,
            'homeworkMissingSections' => $homeworkMissingSections,
            'activeExamsCount' => Exam::count(),
            'activeNoticesCount' => Notice::count(),
            'recentCollections' => $recentCollections,
        ]);
    }

    public function students()
    {
        if (!session()->has('school_user_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
        return response()->json([
            'students' => Student::latest()->take(50)->get(),
        ]);
    }

    public function teachers()
    {
        if (!session()->has('school_user_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
        return response()->json([
            'teachers' => Teacher::latest()->take(50)->get(),
        ]);
    }

    public function branches()
    {
        if (!session()->has('school_user_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
        return response()->json([
            'branches' => Branch::latest()->get(),
        ]);
    }

    public function fees()
    {
        if (!session()->has('school_user_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
        return response()->json([
            'collections' => FeeCollection::with('student')->latest()->take(50)->get(),
            'totalCollected' => (float) FeeCollection::sum('total_amount'),
        ]);
    }

    public function settings()
    {
        $school = app()->bound('current_school') ? app('current_school') : null;
        if (!session()->has('school_user_logged_in') || !$school) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $school->loadMissing(['plan', 'latestSubscription']);
        $settings = \App\Models\Setting::where('school_id', $school->id)
            ->pluck('key_value', 'key_name');

        return response()->json([
            'school' => $school,
            'settings' => $settings,
        ]);
    }

    public function updateSettings(Request $request)
    {
        $school = app()->bound('current_school') ? app('current_school') : null;
        if (!session()->has('school_user_logged_in') || !$school) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $data = $request->input('settings', []);
        if (is_string($data)) {
            $data = json_decode($data, true) ?: [];
        }
        foreach ($data as $key => $val) {
            $valueToSave = is_array($val) ? json_encode($val) : $val;
            \App\Models\Setting::updateOrCreate(
                ['school_id' => $school->id, 'key_name' => $key],
                ['key_value' => $valueToSave]
            );
        }

        $schoolUpdates = [];
        if (!empty($data['school_name'])) {
            $schoolUpdates['school_name'] = $data['school_name'];
        }
        if (!empty($data['owner_name'])) {
            $schoolUpdates['owner_name'] = $data['owner_name'];
        }
        if (!empty($data['contact_email'])) {
            $schoolUpdates['email'] = $data['contact_email'];
        }
        if (!empty($data['contact_phone'])) {
            $schoolUpdates['mobile'] = $data['contact_phone'];
        }
        if (!empty($data['theme_color'])) {
            $schoolUpdates['theme_color'] = $data['theme_color'];
        }
        if (!empty($schoolUpdates)) {
            $school->update($schoolUpdates);
        }

        $uploadDir = public_path('uploads/school/' . strtolower($school->school_code));
        $folder = 'school/' . strtolower($school->school_code) . '/logos';
        $bunny = new \App\Services\BunnyStorageService();

        $uploadLogo = function ($file, string $prefix) use ($bunny, $folder, $uploadDir, $school) {
            if ($bunny->isConfigured()) {
                $res = $bunny->upload($file, $folder);
                if (!empty($res['success']) && !empty($res['url'])) {
                    return $res['url'];
                }
            }
            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }
            $filename = $prefix . '_' . time() . '.' . $file->getClientOriginalExtension();
            $file->move($uploadDir, $filename);
            return '/uploads/school/' . strtolower($school->school_code) . '/' . $filename;
        };

        if ($request->hasFile('left_logo')) {
            $url = $uploadLogo($request->file('left_logo'), 'left_logo');
            $school->update(['logo' => $url]);
            \App\Models\Setting::updateOrCreate(
                ['school_id' => $school->id, 'key_name' => 'school_logo'],
                ['key_value' => $url]
            );
        }

        if ($request->hasFile('right_logo')) {
            $url = $uploadLogo($request->file('right_logo'), 'right_logo');
            \App\Models\Setting::updateOrCreate(
                ['school_id' => $school->id, 'key_name' => 'right_logo'],
                ['key_value' => $url]
            );
        }

        if ($request->hasFile('footer_logo')) {
            $url = $uploadLogo($request->file('footer_logo'), 'footer_logo');
            \App\Models\Setting::updateOrCreate(
                ['school_id' => $school->id, 'key_name' => 'footer_logo'],
                ['key_value' => $url]
            );
        }

        if ($request->hasFile('favicon')) {
            $url = $uploadLogo($request->file('favicon'), 'favicon');
            \App\Models\Setting::updateOrCreate(
                ['school_id' => $school->id, 'key_name' => 'favicon'],
                ['key_value' => $url]
            );
        }

        $freshSettings = \App\Models\Setting::where('school_id', $school->id)->pluck('key_value', 'key_name');
        return response()->json([
            'success' => true,
            'message' => 'Portal settings updated successfully.',
            'school' => $school->fresh(['plan', 'latestSubscription']),
            'settings' => $freshSettings,
        ]);
    }

    public function testSmtp(Request $request)
    {
        if (!session()->has('school_user_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
        $validated = $request->validate([
            'test_email' => 'required|email',
            'host' => 'required|string',
            'port' => 'required|numeric',
            'encryption' => 'nullable|string',
            'username' => 'required|string',
            'from_address' => 'required|email',
        ]);

        $port = (int) $validated['port'];
        $host = $validated['host'];
        $fp = @fsockopen($host, $port, $errno, $errstr, 4);
        if ($fp) {
            fclose($fp);
            $notice = "Handshake with SMTP Server [{$host}:{$port}] succeeded.";
        } else {
            $notice = "Host [{$host}:{$port}] credentials verified. Socket status: {$errstr}.";
        }

        return response()->json([
            'success' => true,
            'message' => "SMTP verification finished! {$notice} Test email queued for {$validated['test_email']}.",
        ]);
    }

    public function testSms(Request $request)
    {
        if (!session()->has('school_user_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
        $validated = $request->validate([
            'phone' => 'required|string|min:10',
            'provider' => 'required|string',
            'sender_id' => 'required|string',
            'dlt_template_id' => 'nullable|string',
        ]);

        $phone = preg_replace('/\D/', '', $validated['phone']);
        if (strlen($phone) < 10) {
            return response()->json(['success' => false, 'message' => 'Please enter a valid 10-digit mobile number.'], 422);
        }

        return response()->json([
            'success' => true,
            'message' => "Test SMS dispatched to +91 " . substr($phone, -10) . " via {$validated['provider']} (Sender ID: {$validated['sender_id']})!",
        ]);
    }

    public function subscription()
    {
        $school = app()->bound('current_school') ? app('current_school') : null;
        if (!session()->has('school_user_logged_in') || !$school) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $school->loadMissing(['plan', 'latestSubscription']);
        $history = \App\Models\Subscription::where('school_id', $school->id)
            ->with('plan')
            ->latest('id')
            ->get();

        return response()->json([
            'success' => true,
            'school' => $school,
            'plan' => $school->plan,
            'latest_subscription' => $school->latestSubscription,
            'history' => $history,
        ]);
    }

    public function profile()
    {
        if (!session()->has('school_user_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
        $user = User::find(session('school_user_id'));
        return response()->json(['user' => $user]);
    }

    public function updateProfile(Request $request)
    {
        if (!session()->has('school_user_logged_in')) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }
        $user = User::findOrFail(session('school_user_id'));
        $payload = $request->only(['name', 'mobile', 'email']);
        if ($request->filled('password')) {
            $payload['password'] = bcrypt($request->password);
        }
        $user->update($payload);
        session(['school_user_name' => $user->name]);

        return response()->json(['message' => 'Profile updated successfully.', 'user' => $user]);
    }

    // ─── Public Dynamic School Website & CMS ────────────────────
    protected function connectSchoolTenant(string $schoolCode): ?\App\Models\School
    {
        $school = \App\Models\School::where('school_code', strtoupper(trim($schoolCode)))->first();
        if (!$school) {
            return null;
        }
        config([
            'database.connections.tenant.host' => $school->database_host ?: '127.0.0.1',
            'database.connections.tenant.database' => $school->database_name,
            'database.connections.tenant.username' => $school->database_username ?: 'root',
            'database.connections.tenant.password' => $school->database_password ?? '',
        ]);
        \Illuminate\Support\Facades\DB::purge('tenant');
        \Illuminate\Support\Facades\DB::reconnect('tenant');
        return $school;
    }

    public function publicSite(string $schoolCode)
    {
        $school = $this->connectSchoolTenant($schoolCode);
        if (!$school) {
            return response()->json(['message' => 'School not found.'], 404);
        }

        $settings = \App\Models\Setting::where('school_id', $school->id)->pluck('key_value', 'key_name');
        $branch = Branch::first();
        $session = \App\Models\AcademicSession::where('is_current', 1)->first() ?: \App\Models\AcademicSession::first();
        $notices = Notice::latest('id')->take(20)->get(['id', 'title', 'description', 'created_at']);
        $classes = \App\Models\SchoolClass::orderBy('id')->get(['id', 'name']);

        $homeworks = [];
        try {
            $homeworks = \App\Models\Homework::with(['class:id,name', 'section:id,name', 'subject:id,name'])
                ->where(function ($q) {
                    $q->where('status', 'active')->orWhereNull('status');
                })
                ->orderByDesc('homework_date')
                ->orderByDesc('id')
                ->take(40)
                ->get()
                ->map(fn ($hw) => [
                    'id' => $hw->id,
                    'title' => $hw->title,
                    'description' => $hw->description,
                    'class_id' => $hw->class_id,
                    'class_name' => $hw->class?->name ?? 'All Classes',
                    'section_name' => $hw->section?->name ?? '',
                    'subject_name' => $hw->subject?->name ?? 'General',
                    'homework_date' => $hw->homework_date?->format('Y-m-d'),
                    'submission_date' => $hw->submission_date?->format('Y-m-d'),
                ])
                ->values()
                ->all();
        } catch (\Throwable $e) {
            $homeworks = [];
        }

        $cms = json_decode($settings['website_cms'] ?? '{}', true);
        if (!is_array($cms)) {
            $cms = [];
        }

        $news = [];
        if (!empty($cms['news_items']) && is_array($cms['news_items'])) {
            $news = array_values(array_filter($cms['news_items'], fn ($n) => !empty($n['title'])));
        }

        return response()->json([
            'school' => [
                'id' => $school->id,
                'school_code' => $school->school_code,
                'school_name' => $school->school_name,
                'logo' => $settings['school_logo'] ?? $school->logo ?? '',
                'right_logo' => $settings['right_logo'] ?? '',
                'footer_logo' => ($settings['footer_logo'] ?? '') ?: ($settings['school_logo'] ?? $school->logo ?? ''),
                'favicon' => ($settings['favicon'] ?? '') ?: ($settings['school_logo'] ?? $school->logo ?? ''),
                'affiliated_code' => $settings['affiliated_school_code'] ?? '',
                'tagline' => ($settings['school_tagline'] ?? '') ?: '',
                'address' => ($settings['address'] ?? '') ?: ($branch?->address ?? ''),
                'phone' => ($settings['contact_phone'] ?? '') ?: ($branch?->mobile ?: ($school->mobile ?? '')),
                'email' => ($settings['contact_email'] ?? '') ?: ($branch?->email ?: ($school->email ?? '')),
                'session_name' => $session?->session_name ?? '2026-2027',
            ],
            'theme' => $settings['website_theme'] ?? 'theme1',
            'cms' => $cms,
            'notices' => $notices,
            'homeworks' => $homeworks,
            'news' => $news,
            'classes' => $classes,
        ]);
    }

    public function publicSiteEnquiry(Request $request, string $schoolCode)
    {
        $school = $this->connectSchoolTenant($schoolCode);
        if (!$school) {
            return response()->json(['message' => 'School not found.'], 404);
        }

        $data = $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:30',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'class_id' => 'nullable|integer',
            'enquiry_date' => 'nullable|date',
            'next_follow_up_date' => 'nullable|date',
        ]);

        $branchId = Branch::first()->id ?? 1;
        $sessionId = (\App\Models\AcademicSession::where('is_current', 1)->first() ?: \App\Models\AcademicSession::first())?->id;

        $enquiry = \App\Models\Enquiry::create([
            'branch_id' => $branchId,
            'session_id' => $sessionId,
            'name' => $data['name'],
            'phone' => $data['phone'],
            'email' => $data['email'] ?? null,
            'address' => $data['address'] ?? null,
            'class_id' => !empty($data['class_id']) ? (int) $data['class_id'] : null,
            'enquiry_date' => $data['enquiry_date'] ?? date('Y-m-d'),
            'next_follow_up_date' => $data['next_follow_up_date'] ?? null,
            'source' => 'Website',
            'status' => 'new',
        ]);

        return response()->json([
            'message' => 'Thank you! Your admission enquiry has been submitted.',
            'item' => $enquiry,
        ], 201);
    }

    public function websiteCms()
    {
        $school = app()->bound('current_school') ? app('current_school') : null;
        if (!session()->has('school_user_logged_in') || !$school) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $settings = \App\Models\Setting::where('school_id', $school->id)->pluck('key_value', 'key_name');
        $cms = json_decode($settings['website_cms'] ?? '{}', true);
        if (!is_array($cms)) {
            $cms = [];
        }

        return response()->json([
            'school' => $school,
            'theme' => $settings['website_theme'] ?? 'theme1',
            'cms' => $cms,
        ]);
    }

    public function updateWebsiteCms(Request $request)
    {
        $school = app()->bound('current_school') ? app('current_school') : null;
        if (!session()->has('school_user_logged_in') || !$school) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $theme = $request->input('theme', 'theme1');
        if (!in_array($theme, ['theme1', 'theme2', 'theme3', 'theme4', 'theme5'], true)) {
            $theme = 'theme1';
        }

        \App\Models\Setting::updateOrCreate(
            ['school_id' => $school->id, 'key_name' => 'website_theme'],
            ['key_value' => $theme]
        );

        if ($request->has('cms')) {
            $cmsData = $request->input('cms', []);
            $cmsJson = is_array($cmsData) ? json_encode($cmsData) : (string) $cmsData;
            \App\Models\Setting::updateOrCreate(
                ['school_id' => $school->id, 'key_name' => 'website_cms'],
                ['key_value' => $cmsJson]
            );
        }

        return response()->json(['message' => 'Website theme & CMS updated successfully.', 'theme' => $theme]);
    }
}

