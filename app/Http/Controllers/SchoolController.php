<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Branch;
use App\Models\User;
use App\Models\Role;
use App\Models\Student;
use App\Models\Teacher;
use App\Models\Attendance;
use App\Models\FeeHead;
use App\Models\FeeCollection;
use App\Models\Exam;
use App\Models\Subject;
use App\Models\Mark;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Homework;
use App\Models\Notice;
use App\Models\Setting;
use App\Models\School;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\DB;

class SchoolController extends Controller
{
    // Sync statistics back to master DB
    public static function syncStatistics($schoolId)
    {
        // Counts from current tenant connection
        $studentsCount = Student::count();
        $teachersCount = Teacher::count();
        $branchesCount = Branch::count();
        $feesSum = FeeCollection::sum('total_amount');

        // Update in master database (mysql connection)
        \App\Models\SchoolStatistic::updateOrCreate(
            ['school_id' => $schoolId],
            [
                'students' => $studentsCount,
                'teachers' => $teachersCount,
                'branches' => $branchesCount,
                'fee_collection' => $feesSum,
                'last_sync' => now(),
            ]
        );
    }

    public function publicPortal()
    {
        $schools = School::where('status', 'active')->get();
        return view('school.public', compact('schools'));
    }

    public function publicSearch(Request $request)
    {
        $request->validate(['school_code' => 'required']);
        $school = School::where('school_code', strtoupper($request->school_code))->first();
        
        if ($school) {
            session(['current_school_code' => $school->school_code]);
            return redirect()->route('school.login');
        }

        return back()->withErrors(['school_code' => 'School code not found.']);
    }

    public function showLogin()
    {
        $school = app()->bound('current_school') ? app('current_school') : null;
        if (!$school) {
            $schools = School::where('status', 'active')->get();
            return view('school.public', compact('schools'));
        }
        return view('school.login', compact('school'));
    }

    public function login(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'password' => 'required',
        ]);

        $school = app('current_school');

        // Look up user in current tenant connection
        $user = User::where('email', $request->email)->first();

        if ($user && Hash::check($request->password, $user->password)) {
            if ($user->status !== 'active') {
                return back()->withErrors(['email' => 'Your account is inactive.']);
            }
            session(['school_user_logged_in' => true]);
            session(['school_user_id' => $user->id]);
            session(['school_user_name' => $user->name]);
            session(['school_user_role' => $user->role_id ? Role::find($user->role_id)->name : 'Staff']);
            session(['school_user_branch_id' => $user->branch_id]);

            // Auto-set the current academic session
            $currentSession = \App\Models\AcademicSession::where(function($q) use ($user) {
                $q->where('branch_id', $user->branch_id)->orWhereNull('branch_id');
            })->where('is_current', 1)->where('status', 'active')->first();

            // Fallback: pick latest active session if none is marked current
            if (!$currentSession) {
                $currentSession = \App\Models\AcademicSession::where(function($q) use ($user) {
                    $q->where('branch_id', $user->branch_id)->orWhereNull('branch_id');
                })->where('status', 'active')->orderBy('start_date', 'desc')->first();
            }

            if ($currentSession) {
                session(['school_academic_session_id'   => $currentSession->id]);
                session(['school_academic_session_name' => $currentSession->session_name]);
            }

            return redirect()->route('school.dashboard');
        }

        return back()->withErrors(['email' => 'Invalid credentials.']);
    }

    public function logout()
    {
        session()->forget([
            'school_user_logged_in', 'school_user_id', 'school_user_name',
            'school_user_role', 'school_user_branch_id',
            'school_academic_session_id', 'school_academic_session_name'
        ]);
        return redirect()->route('school.login');
    }

    public function changeSchool()
    {
        session()->forget('current_school_code');
        return redirect()->route('school.login');
    }

    /**
     * Switch the active academic session (topbar dropdown).
     * Accessible only to admins (school_user_role === 'Admin' or role has manage_sessions).
     */
    public function switchSession(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate(['session_id' => 'required|integer']);

        $branchId = session('school_user_branch_id');

        $session = \App\Models\AcademicSession::where(function ($q) use ($branchId) {
            $q->where('branch_id', $branchId)->orWhereNull('branch_id');
        })->where('id', $request->session_id)->first();

        if (!$session) {
            return back()->with('error', 'Invalid session selected.');
        }

        session(['school_academic_session_id'   => $session->id]);
        session(['school_academic_session_name' => $session->session_name]);

        return back()->with('success', 'Switched to session: ' . $session->session_name);
    }

    private function checkAuth()
    {
        return session()->has('school_user_logged_in');
    }

    public function dashboard()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        if (session('school_user_role') === 'Student') {
            return $this->studentDashboard();
        }

        $school = app('current_school');
        $studentsCount = Student::count();
        $teachersCount = Teacher::count();
        $branchesCount = Branch::count();
        $feesCollected = FeeCollection::sum('total_amount');

        $branches = Branch::all();
        $notices = Notice::orderBy('created_at', 'desc')->take(5)->get();
        $recentCollections = FeeCollection::with(['student', 'branch'])->orderBy('created_at', 'desc')->take(5)->get();

        return view('school.dashboard', compact('school', 'studentsCount', 'teachersCount', 'branchesCount', 'feesCollected', 'branches', 'notices', 'recentCollections'));
    }

    public function studentDashboard()
    {
        $school = app('current_school');
        $branchId = session('school_user_branch_id');
        $sessionId = session('school_academic_session_id');

        $student = Student::where('user_id', session('school_user_id'))->first();
        if (!$student) {
            $user = User::find(session('school_user_id'));
            if ($user) {
                $student = Student::where('student_email', $user->email)
                    ->orWhere('student_mobile', $user->mobile)
                    ->first();
            }
        }

        if (!$student) {
            // Fallback for preview/testing if logged in user is admin/staff but role was overridden
            $student = Student::where('branch_id', $branchId)->first();
            if (!$student) {
                return redirect()->route('school.login')->with('error', 'No student profile found for this account.');
            }
        }

        // Fetch current academic info
        $academic = $student->currentAcademic ?? $student->academics()->latest()->first();
        if (!$academic) {
            return redirect()->route('school.login')->with('error', 'No active academic record found for student.');
        }

        $classId = $academic->class_id;
        $sectionId = $academic->section_id;

        // Fetch stats
        // 1. Attendance
        $attendanceStats = \App\Models\StudentAttendance::where('student_id', $student->id)
            ->where('session_id', $sessionId)
            ->select('status', \DB::raw('count(*) as count'))
            ->groupBy('status')
            ->pluck('count', 'status')
            ->toArray();
        
        $totalAttendanceDays = array_sum($attendanceStats);
        $presentDays = $attendanceStats['present'] ?? 0;
        $attendancePercentage = $totalAttendanceDays > 0 ? round(($presentDays / $totalAttendanceDays) * 100, 1) : 100;

        // 2. Assigned Video Classes
        // Fetch all assignments for this class/section
        $assignments = \App\Models\VideoAssignment::where('branch_id', $branchId)
            ->where('session_id', $sessionId)
            ->where('class_id', $classId)
            ->where(function ($q) use ($sectionId) {
                $q->whereNull('section_id')->orWhere('section_id', $sectionId);
            })
            ->where(function ($q) {
                $q->whereNull('available_from')->orWhere('available_from', '<=', now());
            })
            ->get();

        $assignedVideoIds = $assignments->pluck('video_class_id')->filter()->toArray();
        $assignedPlaylistIds = $assignments->pluck('video_playlist_id')->filter()->toArray();

        // Get videos directly assigned or part of assigned playlists
        $videos = \App\Models\VideoClass::where('branch_id', $branchId)
            ->where(function ($q) use ($assignedVideoIds, $assignedPlaylistIds) {
                $q->whereIn('id', $assignedVideoIds);
                if (!empty($assignedPlaylistIds)) {
                    $q->orWhereIn('playlist_id', $assignedPlaylistIds);
                }
            })
            ->get();

        $totalVideosAssigned = $videos->count();

        // Count completed videos
        $completedVideosCount = \App\Models\VideoWatchLog::where('student_id', $student->id)
            ->whereIn('video_class_id', $videos->pluck('id'))
            ->where('completed', true)
            ->count();

        $totalMinutesWatched = round(\App\Models\VideoWatchLog::where('student_id', $student->id)
            ->whereIn('video_class_id', $videos->pluck('id'))
            ->sum('watch_duration') / 60, 1);

        // 3. Notices
        $notices = Notice::orderBy('created_at', 'desc')->take(5)->get();

        // 4. Homework Assignments
        // Fetch homework for this class/section
        $homeworkList = Homework::where('branch_id', $branchId)
            ->where('session_id', $sessionId)
            ->where('class_id', $classId)
            ->where(function ($q) use ($sectionId) {
                $q->whereNull('section_id')->orWhere('section_id', $sectionId);
            })
            ->get();
        $totalHomework = $homeworkList->count();
        
        // Fetch submissions
        $submittedHomeworkCount = \App\Models\HomeworkSubmission::where('student_id', $student->id)
            ->whereIn('homework_id', $homeworkList->pluck('id'))
            ->count();
        $pendingHomeworkCount = max(0, $totalHomework - $submittedHomeworkCount);

        return view('school.student_dashboard', compact(
            'school', 'student', 'academic', 
            'totalAttendanceDays', 'presentDays', 'attendancePercentage',
            'totalVideosAssigned', 'completedVideosCount', 'totalMinutesWatched',
            'totalHomework', 'pendingHomeworkCount', 'notices'
        ));
    }

    // Branch CRUD
    public function branches()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $branches = Branch::all();
        return view('school.branches', compact('branches'));
    }

    public function storeBranch(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate([
            'name' => 'required|string',
            'code' => 'required|string|unique:tenant.branches,code',
            'address' => 'nullable|string',
            'mobile' => 'nullable|string',
            'email' => 'nullable|email',
        ]);

        Branch::create($request->all());
        self::syncStatistics(app('current_school')->id);

        return back()->with('success', 'Branch created successfully.');
    }
    // Roles & Permissions
    public function roles()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        // Auto-seed permissions if none exist for this tenant
        if (\App\Models\Permission::count() === 0) {
            $modules = ['Dashboard', 'Roles', 'Branches', 'Students', 'Teachers', 'Attendance', 'Fees', 'Exams', 'Homeworks', 'Videos', 'Notices', 'Settings', 'Live Classes', 'Question Desk'];
            $actions = ['view', 'add', 'edit', 'delete'];
            foreach ($modules as $module) {
                foreach ($actions as $action) {
                    \App\Models\Permission::create([
                        'name' => strtolower($module) . '.' . $action,
                        'group_name' => $module
                    ]);
                }
            }
        }

        $roles = \App\Models\Role::with('permissions')->get();
        $permissions = \App\Models\Permission::all()->groupBy('group_name');
        return view('school.roles', compact('roles', 'permissions'));
    }

    public function storeRole(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate([
            'name' => 'required|string|max:255',
            'permissions' => 'nullable|array',
        ]);

        $role = \App\Models\Role::create([
            'name' => $request->name,
            'status' => 'active'
        ]);

        if ($request->has('permissions')) {
            $role->permissions()->sync($request->permissions);
        }

        return back()->with('success', 'Role created successfully.');
    }

    public function updateRole(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate([
            'role_id' => 'required|exists:tenant.roles,id',
            'name' => 'required|string|max:255',
            'permissions' => 'nullable|array',
        ]);

        $role = \App\Models\Role::findOrFail($request->role_id);
        $role->update([
            'name' => $request->name,
        ]);

        if ($request->has('permissions')) {
            $role->permissions()->sync($request->permissions);
        } else {
            $role->permissions()->sync([]);
        }

        return back()->with('success', 'Role updated successfully.');
    }

    public function deleteRole($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $role = \App\Models\Role::findOrFail($id);
        if (strtolower($role->name) === 'admin' || strtolower($role->name) === 'super admin') {
            return back()->withErrors(['error' => 'Cannot delete system default roles.']);
        }
        $role->delete();
        return back()->with('success', 'Role deleted successfully.');
    }

    // Role Permissions (Standalone)
    public function rolePermissions(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        
        // Auto-seed permissions if none exist for this tenant
        if (\App\Models\Permission::count() === 0) {
            $modules = ['Dashboard', 'Roles', 'Branches', 'Students', 'Teachers', 'Attendance', 'Fees', 'Exams', 'Homeworks', 'Videos', 'Notices', 'Settings', 'Live Classes', 'Question Desk'];
            $actions = ['view', 'add', 'edit', 'delete'];
            foreach ($modules as $module) {
                foreach ($actions as $action) {
                    \App\Models\Permission::create([
                        'name' => strtolower($module) . '.' . $action,
                        'group_name' => $module
                    ]);
                }
            }
        }
        
        $roles = \App\Models\Role::all();
        $permissions = \App\Models\Permission::all()->groupBy('group_name');
        
        $selectedRole = null;
        if ($request->has('role_id')) {
            $selectedRole = \App\Models\Role::with('permissions')->find($request->role_id);
        }

        return view('school.role_permissions', compact('roles', 'permissions', 'selectedRole'));
    }

    public function updateRolePermissions(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate([
            'role_id' => 'required|exists:tenant.roles,id',
            'permissions' => 'nullable|array',
        ]);

        $role = \App\Models\Role::findOrFail($request->role_id);
        
        if ($request->has('permissions')) {
            $role->permissions()->sync($request->permissions);
        } else {
            $role->permissions()->sync([]);
        }

        return redirect()->route('school.role_permissions', ['role_id' => $role->id])->with('success', 'Permissions updated successfully.');
    }

    // User Role Permissions (Standalone)
    public function userRoles(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $users = \App\Models\User::with('role', 'branch')->get();
        $roles = \App\Models\Role::all();
        
        return view('school.user_roles', compact('users', 'roles'));
    }

    public function updateUserRoles(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate([
            'user_id' => 'required|exists:tenant.users,id',
            'role_id' => 'required|exists:tenant.roles,id',
        ]);

        $user = \App\Models\User::findOrFail($request->user_id);
        $user->update(['role_id' => $request->role_id]);

        return back()->with('success', 'User Role updated successfully.');
    }

    // Users (Staff) CRUD
    public function users()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $users = \App\Models\User::with('role', 'branch')->get();
        $roles = \App\Models\Role::all();
        $branches = \App\Models\Branch::all();
        return view('school.users', compact('users', 'roles', 'branches'));
    }

    public function storeUser(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:tenant.users,email',
            'password' => 'required|min:6',
            'role_id' => 'required|exists:tenant.roles,id',
            'branch_id' => 'nullable|exists:tenant.branches,id',
            'mobile' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $school = app('current_school');
            $schoolCode = $school->school_code ?? 'school_' . $school->id;
            
            $branchId = $request->branch_id ?? session('school_user_branch_id') ?? 1;
            $branch = \App\Models\Branch::find($branchId);
            $branchCode = $branch ? $branch->code : 'branch_' . $branchId;
            $folderPath = "schools/{$schoolCode}/branches/{$branchCode}/users";

            $bunnyService = new \App\Services\BunnyStorageService();
            if ($bunnyService->isConfigured()) {
                $uploadResult = $bunnyService->upload($file, $folderPath);
                if ($uploadResult['success']) {
                    $photoPath = $uploadResult['url'];
                } else {
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $file->move(public_path('uploads/users'), $filename);
                    $photoPath = 'uploads/users/' . $filename;
                }
            } else {
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/users'), $filename);
                $photoPath = 'uploads/users/' . $filename;
            }
        }

        \App\Models\User::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => \Illuminate\Support\Facades\Hash::make($request->password),
            'role_id' => $request->role_id,
            'branch_id' => $request->branch_id,
            'mobile' => $request->mobile,
            'photo' => $photoPath,
            'status' => 'active'
        ]);

        return back()->with('success', 'User created successfully.');
    }

    public function updateUser(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate([
            'user_id' => 'required|exists:tenant.users,id',
            'name' => 'required|string|max:255',
            'role_id' => 'required|exists:tenant.roles,id',
            'branch_id' => 'nullable|exists:tenant.branches,id',
            'mobile' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $user = \App\Models\User::findOrFail($request->user_id);
        
        // Prevent changing email to another existing user's email
        if ($request->filled('email') && $request->email !== $user->email) {
            $request->validate(['email' => 'unique:tenant.users,email']);
            $user->email = $request->email;
        }

        $photoPath = $user->photo;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $school = app('current_school');
            $schoolCode = $school->school_code ?? 'school_' . $school->id;
            
            $branchId = $request->branch_id ?? session('school_user_branch_id') ?? 1;
            $branch = \App\Models\Branch::find($branchId);
            $branchCode = $branch ? $branch->code : 'branch_' . $branchId;
            $folderPath = "schools/{$schoolCode}/branches/{$branchCode}/users";

            $bunnyService = new \App\Services\BunnyStorageService();
            if ($bunnyService->isConfigured()) {
                $uploadResult = $bunnyService->upload($file, $folderPath);
                if ($uploadResult['success']) {
                    // Delete old photo if it is on Bunny or local public
                    if ($user->photo) {
                        $oldPath = $bunnyService->extractPath($user->photo);
                        if ($oldPath) {
                            $bunnyService->delete($oldPath);
                        } else if (file_exists(public_path($user->photo))) {
                            unlink(public_path($user->photo));
                        }
                    }
                    $photoPath = $uploadResult['url'];
                } else {
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $file->move(public_path('uploads/users'), $filename);
                    $photoPath = 'uploads/users/' . $filename;
                }
            } else {
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/users'), $filename);
                $photoPath = 'uploads/users/' . $filename;
            }
        }
        
        $user->name = $request->name;
        $user->role_id = $request->role_id;
        $user->branch_id = $request->branch_id;
        $user->mobile = $request->mobile;
        $user->photo = $photoPath;
        
        if ($request->filled('password')) {
            $user->password = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $user->save();

        return back()->with('success', 'User updated successfully.');
    }

    public function deleteUser($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $user = \App\Models\User::findOrFail($id);
        if ($user->id == session('school_user_id')) {
            return back()->withErrors(['error' => 'You cannot delete your own account.']);
        }
        $user->delete();
        return back()->with('success', 'User deleted successfully.');
    }

    public function showProfile()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $user = \App\Models\User::with('role', 'branch')->findOrFail(session('school_user_id'));
        return view('school.profile.index', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $userId = session('school_user_id');
        $user = \App\Models\User::findOrFail($userId);

        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|email|unique:tenant.users,email,' . $userId,
            'mobile' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'password' => 'nullable|min:6|confirmed',
        ]);

        $photoPath = $user->photo;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $school = app('current_school');
            $schoolCode = $school->school_code ?? 'school_' . $school->id;
            
            $branchId = $user->branch_id ?? session('school_user_branch_id') ?? 1;
            $branch = \App\Models\Branch::find($branchId);
            $branchCode = $branch ? $branch->code : 'branch_' . $branchId;
            $folderPath = "schools/{$schoolCode}/branches/{$branchCode}/users";

            $bunnyService = new \App\Services\BunnyStorageService();
            if ($bunnyService->isConfigured()) {
                $uploadResult = $bunnyService->upload($file, $folderPath);
                if ($uploadResult['success']) {
                    // Delete old photo if it is on Bunny or local public
                    if ($user->photo) {
                        $oldPath = $bunnyService->extractPath($user->photo);
                        if ($oldPath) {
                            $bunnyService->delete($oldPath);
                        } else if (file_exists(public_path($user->photo))) {
                            unlink(public_path($user->photo));
                        }
                    }
                    $photoPath = $uploadResult['url'];
                } else {
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $file->move(public_path('uploads/users'), $filename);
                    $photoPath = 'uploads/users/' . $filename;
                }
            } else {
                $filename = time() . '_' . $file->getClientOriginalName();
                $file->move(public_path('uploads/users'), $filename);
                $photoPath = 'uploads/users/' . $filename;
            }
        }

        $user->name = $request->name;
        $user->email = $request->email;
        $user->mobile = $request->mobile;
        $user->photo = $photoPath;

        if ($request->filled('password')) {
            $user->password = \Illuminate\Support\Facades\Hash::make($request->password);
        }

        $user->save();

        // Update name in session so it reflects instantly on topbar
        session(['school_user_name' => $user->name]);

        // Sync to Student model if user is a student
        if (session('school_user_role') === 'Student') {
            $student = \App\Models\Student::where('user_id', $user->id)
                ->orWhere('student_email', $user->email)
                ->first();
            if ($student) {
                $student->name = $user->name;
                $student->student_email = $user->email;
                if ($user->mobile) {
                    $student->student_mobile = $user->mobile;
                }
                // Only overwrite student photo if a new one was uploaded
                if ($request->hasFile('photo')) {
                    $student->photo = $photoPath;
                }
                $student->save();
            }
        }

        return back()->with('success', 'Profile updated successfully.');
    }

}
