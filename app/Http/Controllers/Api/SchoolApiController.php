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

        return response()->json([
            'school' => [
                'id' => $school->id,
                'school_code' => $school->school_code,
                'school_name' => $school->school_name,
                'theme_color' => $school->theme_color,
                'logo' => $school->logo,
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

        return response()->json([
            'authenticated' => true,
            'school' => $school,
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

        return response()->json([
            'authenticated' => true,
            'school' => $school,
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

    public function dashboard()
    {
        $school = app()->bound('current_school') ? app('current_school') : null;
        if (!session()->has('school_user_logged_in') || !$school) {
            return response()->json(['message' => 'Unauthorized'], 401);
        }

        $recentCollections = FeeCollection::with('student')
            ->latest()
            ->take(8)
            ->get();

        return response()->json([
            'school' => $school,
            'userName' => session('school_user_name', 'Administrator'),
            'userRole' => session('school_user_role', 'Admin'),
            'sessionName' => session('school_academic_session_name', 'Active'),
            'branchesCount' => Branch::count(),
            'studentsCount' => Student::count(),
            'teachersCount' => Teacher::count(),
            'feesCollected' => (float) FeeCollection::sum('total_amount'),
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
        foreach ($data as $key => $val) {
            \App\Models\Setting::updateOrCreate(
                ['school_id' => $school->id, 'key_name' => $key],
                ['key_value' => $val]
            );
        }

        if ($request->filled('school_code')) {
            $newCode = strtoupper(trim($request->input('school_code')));
            if ($newCode !== $school->school_code) {
                $request->validate(['school_code' => 'required|alpha_dash|unique:mysql.schools,school_code,' . $school->id]);
                $school->update(['school_code' => $newCode]);
                session(['current_school_code' => $newCode]);
            }
        }

        return response()->json(['message' => 'Portal settings updated successfully.', 'school' => $school->fresh()]);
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
}

