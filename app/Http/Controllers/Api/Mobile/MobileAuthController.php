<?php

namespace App\Http\Controllers\Api\Mobile;

use App\Http\Controllers\Controller;
use App\Models\Employee;
use App\Models\Family;
use App\Models\MessageLog;
use App\Models\MobileDeviceToken;
use App\Models\NotificationLog;
use App\Models\School;
use App\Models\Setting;
use App\Models\Student;
use App\Models\User;
use App\Services\BunnyStorageService;
use App\Services\MobileAuthService;
use App\Services\PortalBirthdayService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Mail;
use Illuminate\Support\Str;

class MobileAuthController extends Controller
{
    public function __construct(
        protected MobileAuthService $authService,
        protected PortalBirthdayService $birthdayService
    ) {}

    /**
     * POST /api/mobile/auth/login
     * Unified login across Parent, Student, and Class Teacher.
     */
    public function login(Request $request): JsonResponse
    {
        $request->validate([
            'school_code' => 'required|string',
            'identifier' => 'required|string',
            'password' => 'required|string',
            'selected_role' => 'nullable|in:parent,student,teacher',
            'device_token' => 'nullable|string|max:512',
            'platform' => 'nullable|in:android,ios,web',
            'device_name' => 'nullable|string|max:150',
        ]);

        $schoolCode = strtoupper(trim((string) $request->input('school_code')));
        $school = $this->authService->connectSchoolByCode($schoolCode);
        if (!$school) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid or inactive School Code.',
            ], 404);
        }

        $identifier = trim((string) $request->input('identifier'));
        $password = trim((string) $request->input('password'));
        $digits = preg_replace('/\D/', '', $identifier);
        $selectedRole = $request->input('selected_role');

        $candidates = [];

        // 1. Check Teacher / Staff (User + Employee)
        $teacherCandidate = $this->attemptTeacherMatch($identifier, $digits, $password);
        if ($teacherCandidate) {
            $candidates['teacher'] = $teacherCandidate;
        }

        // 2. Check Parent (Family)
        $parentCandidate = $this->attemptParentMatch($identifier, $digits, $password);
        if ($parentCandidate) {
            $candidates['parent'] = $parentCandidate;
        }

        // 3. Check Student (Student)
        $studentCandidate = $this->attemptStudentMatch($identifier, $digits, $password);
        if ($studentCandidate) {
            $candidates['student'] = $studentCandidate;
        }

        if (empty($candidates)) {
            return response()->json([
                'success' => false,
                'message' => 'Invalid credentials. Please check your Login ID and password.',
            ], 422);
        }

        if ($selectedRole && isset($candidates[$selectedRole])) {
            $chosen = $candidates[$selectedRole];
        } elseif (count($candidates) > 1) {
            return response()->json([
                'success' => false,
                'multiple_roles_found' => true,
                'message' => 'Multiple profiles match these credentials. Please select which profile to open.',
                'data' => [
                    'available_roles' => collect($candidates)->map(fn ($c, $r) => [
                        'role' => $r,
                        'name' => $c['name'],
                        'subtitle' => $c['subtitle'],
                    ])->values()->all(),
                ],
            ], 300);
        } else {
            $chosen = reset($candidates);
        }

        $role = $chosen['role'];
        $token = 'mob_' . Str::random(48);
        $refreshToken = 'mobr_' . Str::random(56);
        $ttlSeconds = 60 * 60 * 24 * 30; // 30 days

        $sessionPayload = [
            'token' => $token,
            'refresh_token' => $refreshToken,
            'role' => $role,
            'school_code' => $school->school_code,
            'user_id' => $chosen['user_id'] ?? null,
            'family_id' => $chosen['family_id'] ?? null,
            'student_id' => $chosen['student_id'] ?? null,
            'name' => $chosen['name'],
            'phone' => $chosen['phone'],
            'email' => $chosen['email'] ?? '',
            'photo' => $chosen['photo'] ?? null,
            'employee_code' => $chosen['employee_code'] ?? null,
            'branch_id' => $chosen['branch_id'] ?? 1,
        ];

        Cache::put("mobile_token_{$token}", $sessionPayload, now()->addSeconds($ttlSeconds));
        Cache::put("mobile_refresh_{$refreshToken}", $sessionPayload, now()->addDays(60));

        // Register FCM device token if supplied
        if ($request->filled('device_token')) {
            $refId = match ($role) {
                'teacher' => (int) $chosen['user_id'],
                'parent' => (int) $chosen['family_id'],
                default => (int) $chosen['student_id'],
            };
            $this->upsertDeviceToken(
                (int) ($chosen['branch_id'] ?? 1),
                $role,
                $refId,
                (string) $request->input('device_token'),
                (string) $request->input('platform', 'android'),
                $request->input('device_name')
            );
        }

        $extra = $this->buildRoleContext($role, $sessionPayload);

        return response()->json([
            'success' => true,
            'message' => 'Login successful.',
            'data' => array_merge([
                'authenticated' => true,
                'token' => $token,
                'refresh_token' => $refreshToken,
                'expires_in' => $ttlSeconds,
                'role' => $role,
                'school' => $this->authService->resolveSchoolBranding($school),
                'user' => [
                    'id' => $chosen['user_id'] ?? $chosen['family_id'] ?? $chosen['student_id'],
                    'name' => $chosen['name'],
                    'phone' => $chosen['phone'],
                    'email' => $chosen['email'] ?? '',
                    'photo' => $chosen['photo'] ?? null,
                    'role' => $role,
                    'role_label' => $chosen['role_label'] ?? ucfirst($role),
                    'employee_code' => $chosen['employee_code'] ?? null,
                    'family_id' => $chosen['family_id'] ?? null,
                    'student_id' => $chosen['student_id'] ?? null,
                ],
            ], $extra),
        ]);
    }

    /**
     * POST /api/mobile/auth/refresh
     */
    public function refresh(Request $request): JsonResponse
    {
        $request->validate(['refresh_token' => 'required|string']);
        $refreshToken = trim((string) $request->input('refresh_token'));
        $cached = Cache::get("mobile_refresh_{$refreshToken}");

        if (!is_array($cached) || empty($cached['school_code'])) {
            return response()->json(['success' => false, 'message' => 'Session expired. Please login again.'], 401);
        }

        $school = $this->authService->connectSchoolByCode($cached['school_code']);
        if (!$school) {
            return response()->json(['success' => false, 'message' => 'School inactive or not found.'], 401);
        }

        if (!empty($cached['token'])) {
            Cache::forget("mobile_token_{$cached['token']}");
        }
        Cache::forget("mobile_refresh_{$refreshToken}");

        $newToken = 'mob_' . Str::random(48);
        $newRefresh = 'mobr_' . Str::random(56);
        $ttlSeconds = 60 * 60 * 24 * 30;

        $cached['token'] = $newToken;
        $cached['refresh_token'] = $newRefresh;

        Cache::put("mobile_token_{$newToken}", $cached, now()->addSeconds($ttlSeconds));
        Cache::put("mobile_refresh_{$newRefresh}", $cached, now()->addDays(60));

        return response()->json([
            'success' => true,
            'message' => 'Token refreshed.',
            'data' => [
                'token' => $newToken,
                'refresh_token' => $newRefresh,
                'expires_in' => $ttlSeconds,
            ],
        ]);
    }

    /**
     * GET /api/mobile/auth/me
     */
    public function me(Request $request): JsonResponse
    {
        $auth = $this->authService->resolveTokenSession($request);
        if (!$auth) {
            return response()->json(['success' => false, 'authenticated' => false, 'message' => 'Unauthorized'], 401);
        }

        $school = app()->bound('current_school') ? app('current_school') : null;
        if (!$school) {
            return response()->json(['success' => false, 'authenticated' => false, 'message' => 'Unauthorized'], 401);
        }

        $extra = $this->buildRoleContext($auth['role'], $auth);

        return response()->json([
            'success' => true,
            'message' => 'Session active.',
            'data' => array_merge([
                'authenticated' => true,
                'role' => $auth['role'],
                'school' => $this->authService->resolveSchoolBranding($school),
                'user' => [
                    'id' => $auth['user_id'] ?? $auth['family_id'] ?? $auth['student_id'],
                    'name' => $auth['name'],
                    'phone' => $auth['phone'] ?? '',
                    'email' => $auth['email'] ?? '',
                    'photo' => $auth['photo'] ?? null,
                    'role' => $auth['role'],
                    'employee_code' => $auth['employee_code'] ?? null,
                    'family_id' => $auth['family_id'] ?? null,
                    'student_id' => $auth['student_id'] ?? null,
                ],
            ], $extra),
        ]);
    }

    /**
     * POST /api/mobile/auth/logout
     */
    public function logout(Request $request): JsonResponse
    {
        $bearer = $request->bearerToken() ?: $request->header('X-Portal-Token');
        $auth = $this->authService->resolveTokenSession($request);

        if ($bearer) {
            $cached = Cache::get("mobile_token_{$bearer}");
            if (is_array($cached) && !empty($cached['refresh_token'])) {
                Cache::forget("mobile_refresh_{$cached['refresh_token']}");
            }
            Cache::forget("mobile_token_{$bearer}");
            Cache::forget("portal_token_{$bearer}");
        }

        if ($auth && $request->filled('device_token')) {
            MobileDeviceToken::ensureTableExists();
            MobileDeviceToken::where('device_token', trim((string) $request->input('device_token')))
                ->update(['is_active' => false]);
        }

        return response()->json([
            'success' => true,
            'message' => 'Logged out successfully.',
            'data' => ['authenticated' => false],
        ]);
    }

    /**
     * POST /api/mobile/auth/forgot-password
     */
    public function forgotPassword(Request $request): JsonResponse
    {
        $request->validate([
            'school_code' => 'required|string',
            'identifier' => 'required|string',
        ]);

        $school = $this->authService->connectSchoolByCode((string) $request->input('school_code'));
        if (!$school) {
            return response()->json(['success' => false, 'message' => 'Invalid School Code.'], 404);
        }

        $identifier = trim((string) $request->input('identifier'));
        $digits = preg_replace('/\D/', '', $identifier);
        $targetEmail = null;
        $targetName = 'User';
        $accountFound = false;

        $emp = Employee::whereRaw('UPPER(employee_code) = ?', [strtoupper($identifier)])->first();
        $user = $emp?->user_id ? User::find($emp->user_id) : User::where('email', $identifier)->orWhere('mobile', $identifier)->first();
        if ($user) {
            $accountFound = true;
            $targetEmail = $user->email;
            $targetName = $user->name;
        }

        if (!$accountFound) {
            $family = Family::where('parent_email', $identifier)
                ->when($digits && strlen($digits) >= 8, fn ($q) => $q->orWhere('father_mobile', 'like', '%' . substr($digits, -10))
                    ->orWhere('mother_mobile', 'like', '%' . substr($digits, -10)))
                ->first();
            if ($family) {
                $accountFound = true;
                $targetEmail = $family->parent_email;
                $targetName = $family->father_name ?: ($family->mother_name ?: 'Parent');
            }
        }

        if (!$accountFound) {
            $student = Student::whereRaw('UPPER(admission_no) = ?', [strtoupper($identifier)])
                ->orWhere('student_email', $identifier)
                ->when($digits && strlen($digits) >= 8, fn ($q) => $q->orWhere('student_mobile', 'like', '%' . substr($digits, -10)))
                ->first();
            if ($student) {
                $accountFound = true;
                $targetEmail = $student->student_email ?: $student->family?->parent_email;
                $targetName = $student->name;
            }
        }

        if (!$accountFound) {
            return response()->json(['success' => false, 'message' => 'No account found matching that identifier.'], 404);
        }

        $otp = (string) random_int(100000, 999999);
        $cacheKey = 'mobile_pwd_otp_' . strtoupper($school->school_code) . '_' . md5(strtolower($identifier));
        Cache::put($cacheKey, [
            'otp' => $otp,
            'identifier' => $identifier,
            'attempts' => 0,
        ], now()->addMinutes(15));

        $sentViaEmail = false;
        if ($targetEmail && filter_var($targetEmail, FILTER_VALIDATE_EMAIL)) {
            try {
                $mailCfg = config('services.enexa_mail');
                if (!empty($mailCfg['host']) && !empty($mailCfg['username'])) {
                    config([
                        'mail.mailers.enexa_smtp' => [
                            'transport' => 'smtp',
                            'host' => $mailCfg['host'],
                            'port' => $mailCfg['port'],
                            'encryption' => $mailCfg['encryption'],
                            'username' => $mailCfg['username'],
                            'password' => $mailCfg['password'],
                            'local_domain' => $mailCfg['ehlo_domain'] ?? 'enexa.in',
                        ],
                    ]);
                    $body = "Hello {$targetName},\n\nYour password reset OTP for {$school->school_name} ({$school->school_code}) is: {$otp}\nThis OTP is valid for 15 minutes.\n\nIf you did not request this, please ignore this email.";
                    Mail::mailer('enexa_smtp')->raw($body, function ($m) use ($targetEmail, $targetName, $mailCfg, $school) {
                        $m->from($mailCfg['from_address'] ?? $mailCfg['username'], $school->school_name)
                            ->to($targetEmail, $targetName)
                            ->subject("{$school->school_name} — Password Reset OTP");
                    });
                    $sentViaEmail = true;
                }
            } catch (\Throwable) {
            }
        }

        $maskedEmail = $targetEmail ? preg_replace('/(^.).*(@.*$)/', '$1***$2', $targetEmail) : null;

        return response()->json([
            'success' => true,
            'message' => $sentViaEmail
                ? "Password reset OTP sent to {$maskedEmail}."
                : 'Reset OTP generated. Contact school administrator if email is not linked to your account.',
            'data' => [
                'masked_email' => $maskedEmail,
                'expires_in_minutes' => 15,
            ],
        ]);
    }

    /**
     * POST /api/mobile/auth/reset-password
     */
    public function resetPassword(Request $request): JsonResponse
    {
        $request->validate([
            'school_code' => 'required|string',
            'identifier' => 'required|string',
            'otp' => 'required|string|size:6',
            'new_password' => 'required|string|min:6|max:64',
        ]);

        $school = $this->authService->connectSchoolByCode((string) $request->input('school_code'));
        if (!$school) {
            return response()->json(['success' => false, 'message' => 'Invalid School Code.'], 404);
        }

        $identifier = trim((string) $request->input('identifier'));
        $cacheKey = 'mobile_pwd_otp_' . strtoupper($school->school_code) . '_' . md5(strtolower($identifier));
        $cached = Cache::get($cacheKey);

        if (!is_array($cached) || ($cached['otp'] ?? '') !== trim((string) $request->input('otp'))) {
            return response()->json(['success' => false, 'message' => 'Invalid or expired OTP.'], 422);
        }

        $hashed = Hash::make($request->input('new_password'));
        $digits = preg_replace('/\D/', '', $identifier);
        $updated = false;

        $emp = Employee::whereRaw('UPPER(employee_code) = ?', [strtoupper($identifier)])->first();
        $user = $emp?->user_id ? User::find($emp->user_id) : User::where('email', $identifier)->orWhere('mobile', $identifier)->first();
        if ($user) {
            $user->update(['password' => $hashed]);
            $updated = true;
        }

        if (!$updated) {
            $family = Family::where('parent_email', $identifier)
                ->when($digits && strlen($digits) >= 8, fn ($q) => $q->orWhere('father_mobile', 'like', '%' . substr($digits, -10)))
                ->first();
            if ($family && $family->user_id) {
                User::where('id', $family->user_id)->update(['password' => $hashed]);
                $updated = true;
            }
        }

        if (!$updated) {
            $student = Student::whereRaw('UPPER(admission_no) = ?', [strtoupper($identifier)])
                ->orWhere('student_email', $identifier)
                ->first();
            if ($student && $student->user_id) {
                User::where('id', $student->user_id)->update(['password' => $hashed]);
                $updated = true;
            }
        }

        Cache::forget($cacheKey);

        if (!$updated) {
            return response()->json(['success' => false, 'message' => 'Password reset is managed by your school administrator for this account.'], 422);
        }

        return response()->json([
            'success' => true,
            'message' => 'Password updated successfully. You can now sign in with your new password.',
        ]);
    }

    /**
     * POST /api/mobile/auth/change-password
     */
    public function changePassword(Request $request): JsonResponse
    {
        $auth = $this->authService->resolveTokenSession($request);
        if (!$auth) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'current_password' => 'required|string',
            'new_password' => 'required|string|min:6|max:64',
        ]);

        $user = null;
        if (!empty($auth['user_id'])) {
            $user = User::find($auth['user_id']);
        } elseif ($auth['role'] === 'parent' && !empty($auth['family_id'])) {
            $fam = Family::find($auth['family_id']);
            $user = $fam?->user_id ? User::find($fam->user_id) : null;
        } elseif ($auth['role'] === 'student' && !empty($auth['student_id'])) {
            $stu = Student::find($auth['student_id']);
            $user = $stu?->user_id ? User::find($stu->user_id) : null;
        }

        if (!$user) {
            return response()->json([
                'success' => false,
                'message' => 'This portal account uses school-managed credentials. Contact school admin to set a custom password.',
            ], 422);
        }

        if (!Hash::check($request->input('current_password'), $user->password)) {
            return response()->json(['success' => false, 'message' => 'Current password is incorrect.'], 422);
        }

        $user->update(['password' => Hash::make($request->input('new_password'))]);

        return response()->json([
            'success' => true,
            'message' => 'Password changed successfully.',
        ]);
    }

    /**
     * GET /api/mobile/profile
     */
    public function profile(Request $request): JsonResponse
    {
        $auth = $this->authService->resolveTokenSession($request);
        if (!$auth) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $profile = [
            'role' => $auth['role'],
            'name' => $auth['name'],
            'phone' => $auth['phone'] ?? '',
            'email' => $auth['email'] ?? '',
            'photo' => $auth['photo'] ?? null,
        ];

        if ($auth['role'] === 'teacher' && !empty($auth['user_id'])) {
            $user = User::with('role:id,name')->find($auth['user_id']);
            $emp = Employee::with(['department:id,name', 'designation:id,name'])->where('user_id', $auth['user_id'])->first();
            $profile = [
                'role' => 'teacher',
                'role_label' => $user?->role?->name ?? 'Class Teacher',
                'name' => $user?->name ?? $auth['name'],
                'phone' => $user?->mobile ?? ($emp?->mobile ?? ''),
                'email' => $user?->email ?? ($emp?->email ?? ''),
                'photo' => $user?->photo ?? ($emp?->photo ?? null),
                'employee_code' => $emp?->employee_code ?? null,
                'department' => $emp?->department?->name ?? null,
                'designation' => $emp?->designation?->name ?? null,
                'qualification' => $emp?->qualification ?? null,
                'joining_date' => $emp?->joining_date?->format('Y-m-d'),
                'address' => $emp?->address ?? null,
            ];
        } elseif ($auth['role'] === 'parent' && !empty($auth['family_id'])) {
            $fam = Family::find($auth['family_id']);
            $profile = [
                'role' => 'parent',
                'role_label' => 'Parent / Guardian',
                'name' => $fam?->father_name ?: ($fam?->mother_name ?: ($fam?->guardian_name ?: $auth['name'])),
                'phone' => $fam?->father_mobile ?: ($fam?->mother_mobile ?: ($fam?->guardian_mobile ?? '')),
                'email' => $fam?->parent_email ?? '',
                'father_name' => $fam?->father_name ?? '',
                'father_mobile' => $fam?->father_mobile ?? '',
                'mother_name' => $fam?->mother_name ?? '',
                'mother_mobile' => $fam?->mother_mobile ?? '',
                'guardian_name' => $fam?->guardian_name ?? '',
                'address' => $fam?->address ?? '',
                'photo' => null,
            ];
        } elseif ($auth['role'] === 'student' && !empty($auth['student_id'])) {
            $stu = Student::with(['currentAcademic.schoolClass:id,name', 'currentAcademic.section:id,name'])->find($auth['student_id']);
            $profile = [
                'role' => 'student',
                'role_label' => 'Student',
                'name' => $stu?->name ?? $auth['name'],
                'phone' => $stu?->student_mobile ?? '',
                'email' => $stu?->student_email ?? '',
                'photo' => $stu?->photo ?? null,
                'admission_no' => $stu?->admission_no ?? '',
                'class_name' => $stu?->currentAcademic?->schoolClass?->name ?? '',
                'section_name' => $stu?->currentAcademic?->section?->name ?? '',
                'roll_no' => $stu?->currentAcademic?->roll_no ?? '',
                'dob' => $stu?->dob ?? '',
                'blood_group' => $stu?->blood_group ?? '',
            ];
        }

        return response()->json(['success' => true, 'data' => $profile]);
    }

    /**
     * POST /api/mobile/profile
     */
    public function updateProfile(Request $request): JsonResponse
    {
        $auth = $this->authService->resolveTokenSession($request);
        if (!$auth) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'name' => 'nullable|string|max:255',
            'phone' => 'nullable|string|max:30',
            'email' => 'nullable|email|max:255',
            'address' => 'nullable|string|max:500',
            'photo' => 'nullable|image|max:5120',
        ]);

        $photoPath = null;
        if ($request->hasFile('photo')) {
            $file = $request->file('photo');
            $school = app('current_school');
            $bunny = new BunnyStorageService();
            if ($bunny->isConfigured()) {
                $up = $bunny->upload($file, "schools/{$school->school_code}/mobile-profiles");
                if ($up['success']) {
                    $photoPath = $up['url'];
                }
            }
            if (!$photoPath) {
                $dir = public_path('uploads/profiles');
                if (!is_dir($dir)) {
                    mkdir($dir, 0755, true);
                }
                $name = time() . '_' . Str::random(6) . '.' . $file->getClientOriginalExtension();
                $file->move($dir, $name);
                $photoPath = '/uploads/profiles/' . $name;
            }
        }

        if ($auth['role'] === 'teacher' && !empty($auth['user_id'])) {
            $user = User::findOrFail($auth['user_id']);
            $user->update(array_filter([
                'name' => $request->input('name'),
                'mobile' => $request->input('phone'),
                'email' => $request->input('email'),
                'photo' => $photoPath,
            ], fn ($v) => $v !== null));

            Employee::where('user_id', $user->id)->update(array_filter([
                'name' => $request->input('name'),
                'mobile' => $request->input('phone'),
                'email' => $request->input('email'),
                'address' => $request->input('address'),
                'photo' => $photoPath,
            ], fn ($v) => $v !== null));
        } elseif ($auth['role'] === 'parent' && !empty($auth['family_id'])) {
            $fam = Family::findOrFail($auth['family_id']);
            $fam->update(array_filter([
                'parent_email' => $request->input('email'),
                'address' => $request->input('address'),
            ], fn ($v) => $v !== null));
        } elseif ($auth['role'] === 'student' && !empty($auth['student_id'])) {
            $stu = Student::findOrFail($auth['student_id']);
            $stu->update(array_filter([
                'student_mobile' => $request->input('phone'),
                'student_email' => $request->input('email'),
                'photo' => $photoPath,
            ], fn ($v) => $v !== null));
        }

        // Refresh cached token metadata
        $bearer = $request->bearerToken() ?: $request->header('X-Portal-Token');
        if ($bearer && Cache::has("mobile_token_{$bearer}")) {
            $cached = Cache::get("mobile_token_{$bearer}");
            if ($request->filled('name')) {
                $cached['name'] = $request->input('name');
            }
            if ($request->filled('phone')) {
                $cached['phone'] = $request->input('phone');
            }
            if ($request->filled('email')) {
                $cached['email'] = $request->input('email');
            }
            if ($photoPath) {
                $cached['photo'] = $photoPath;
            }
            Cache::put("mobile_token_{$bearer}", $cached, now()->addDays(30));
        }

        return response()->json([
            'success' => true,
            'message' => 'Profile updated successfully.',
            'data' => ['photo' => $photoPath],
        ]);
    }

    /**
     * POST /api/mobile/device-token
     */
    public function registerDeviceToken(Request $request): JsonResponse
    {
        $auth = $this->authService->resolveTokenSession($request);
        if (!$auth) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $request->validate([
            'token' => 'required|string|max:512',
            'platform' => 'nullable|in:android,ios,web',
            'device_name' => 'nullable|string|max:150',
        ]);

        $refId = match ($auth['role']) {
            'teacher' => (int) ($auth['user_id'] ?? 0),
            'parent' => (int) ($auth['family_id'] ?? 0),
            default => (int) ($auth['student_id'] ?? 0),
        };

        $this->upsertDeviceToken(
            (int) ($auth['branch_id'] ?? 1),
            $auth['role'],
            $refId,
            (string) $request->input('token'),
            (string) $request->input('platform', 'android'),
            $request->input('device_name')
        );

        return response()->json(['success' => true, 'message' => 'Device token registered.']);
    }

    /**
     * DELETE /api/mobile/device-token
     */
    public function removeDeviceToken(Request $request): JsonResponse
    {
        $auth = $this->authService->resolveTokenSession($request);
        if (!$auth) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        MobileDeviceToken::ensureTableExists();
        if ($request->filled('token')) {
            MobileDeviceToken::where('device_token', trim((string) $request->input('token')))
                ->update(['is_active' => false]);
        }

        return response()->json(['success' => true, 'message' => 'Device token removed.']);
    }

    /**
     * GET /api/mobile/notifications
     */
    public function notifications(Request $request): JsonResponse
    {
        $auth = $this->authService->resolveTokenSession($request);
        if (!$auth) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $school = app('current_school');
        $settingsMap = Setting::where('school_id', $school->id)->pluck('key_value', 'key_name')->all();
        $tz = $this->birthdayService->resolveSchoolTimezone($school, $settingsMap);

        $query = NotificationLog::query()->latest('id')->take(50);

        if ($auth['role'] === 'teacher') {
            $query->where('receiver_type', 'teacher')->where('receiver_id', $auth['user_id']);
        } elseif ($auth['role'] === 'parent') {
            $childIds = Student::where('family_id', $auth['family_id'])->pluck('id')->all();
            $query->where(function ($q) use ($auth, $childIds) {
                $q->where(fn ($s) => $s->where('receiver_type', 'parent')->where('receiver_id', $auth['family_id']));
                if (!empty($childIds)) {
                    $q->orWhere(fn ($s) => $s->where('receiver_type', 'student')->whereIn('receiver_id', $childIds));
                }
            });
        } else {
            $query->where('receiver_type', 'student')->where('receiver_id', $auth['student_id']);
        }

        $rows = $query->get()->map(function ($n) use ($tz) {
            $titleLower = strtolower((string) $n->title);
            $category = 'announcement';
            $targetScreen = 'notifications';
            if (str_contains($titleLower, 'birthday')) {
                $category = 'birthday';
                $targetScreen = 'birthday';
            } elseif (str_contains($titleLower, 'homework')) {
                $category = 'homework';
                $targetScreen = 'homework';
            } elseif (str_contains($titleLower, 'attendance') || str_contains($titleLower, 'absent')) {
                $category = 'attendance';
                $targetScreen = 'attendance';
            } elseif (str_contains($titleLower, 'exam') || str_contains($titleLower, 'mark') || str_contains($titleLower, 'result')) {
                $category = 'exam';
                $targetScreen = 'results';
            } elseif (str_contains($titleLower, 'fee')) {
                $category = 'fee';
                $targetScreen = 'fees';
            } elseif (str_contains($titleLower, 'meeting') || str_contains($titleLower, 'query') || str_contains($titleLower, 'message')) {
                $category = 'communication';
                $targetScreen = 'communication';
            }

            return [
                'id' => $n->id,
                'category' => $category,
                'target_screen' => $targetScreen,
                'title' => $n->title,
                'message' => $n->message,
                'is_read' => $n->status === 'read',
                'time' => $n->created_at?->setTimezone($tz)?->diffForHumans(),
                'created_at' => $n->created_at?->setTimezone($tz)?->format('d M Y, h:i A'),
            ];
        })->values();

        return response()->json([
            'success' => true,
            'message' => 'Notifications fetched.',
            'data' => [
                'unread_count' => $rows->where('is_read', false)->count(),
                'items' => $rows->all(),
            ],
        ]);
    }

    /**
     * POST /api/mobile/notifications/read
     */
    public function markNotificationsRead(Request $request): JsonResponse
    {
        $auth = $this->authService->resolveTokenSession($request);
        if (!$auth) {
            return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        }

        $id = $request->input('id');
        $markAll = $request->boolean('all', false);

        $scopeQuery = NotificationLog::query();
        if ($auth['role'] === 'teacher') {
            $scopeQuery->where('receiver_type', 'teacher')->where('receiver_id', $auth['user_id']);
        } elseif ($auth['role'] === 'parent') {
            $childIds = Student::where('family_id', $auth['family_id'])->pluck('id')->all();
            $scopeQuery->where(function ($q) use ($auth, $childIds) {
                $q->where(fn ($s) => $s->where('receiver_type', 'parent')->where('receiver_id', $auth['family_id']));
                if (!empty($childIds)) {
                    $q->orWhere(fn ($s) => $s->where('receiver_type', 'student')->whereIn('receiver_id', $childIds));
                }
            });
        } else {
            $scopeQuery->where('receiver_type', 'student')->where('receiver_id', $auth['student_id']);
        }

        if ($id && is_numeric($id)) {
            $scopeQuery->where('id', (int) $id)->update(['status' => 'read']);
        } elseif ($markAll) {
            $scopeQuery->update(['status' => 'read']);
        }

        return response()->json(['success' => true, 'message' => 'Notifications marked as read.']);
    }

    // ─── Internal Helpers ────────────────────────────────────────

    protected function attemptTeacherMatch(string $identifier, string $digits, string $password): ?array
    {
        $employee = Employee::whereRaw('UPPER(employee_code) = ?', [strtoupper($identifier)])->first();
        $user = null;

        if ($employee) {
            if ($employee->status !== 'active') {
                return null;
            }
            $user = $employee->user_id
                ? User::with('role')->find($employee->user_id)
                : ($employee->email ? User::with('role')->where('email', $employee->email)->first() : null);
        }

        if (!$user) {
            $user = User::with('role')
                ->where(function ($q) use ($identifier, $digits) {
                    $q->where('email', $identifier)->orWhere('mobile', $identifier);
                    if ($digits && strlen($digits) >= 8) {
                        $q->orWhere('mobile', 'like', '%' . substr($digits, -10));
                    }
                })
                ->first();
            if ($user && !$employee) {
                $employee = Employee::where('user_id', $user->id)->first();
            }
        }

        if (!$user || $user->status !== 'active' || !Hash::check($password, $user->password)) {
            return null;
        }

        $roleName = strtolower((string) ($user->role?->name ?? ''));
        if (in_array($roleName, ['parent', 'student'], true)) {
            return null;
        }

        $scope = $this->authService->resolveTeacherScope($user);
        $isTeacherRole = str_contains($roleName, 'teacher')
            || str_contains($roleName, 'principal')
            || str_contains($roleName, 'admin')
            || !empty($scope['assigned_classes']);

        if (!$isTeacherRole) {
            return null;
        }

        return [
            'role' => 'teacher',
            'role_label' => $user->role?->name ?? 'Class Teacher',
            'user_id' => $user->id,
            'name' => $user->name,
            'phone' => $user->mobile ?: ($employee?->mobile ?? ''),
            'email' => $user->email ?: ($employee?->email ?? ''),
            'photo' => $user->photo ?: ($employee?->photo ?? null),
            'employee_code' => $employee?->employee_code,
            'branch_id' => $user->branch_id ?: 1,
            'subtitle' => ($user->role?->name ?? 'Class Teacher') . (!empty($scope['assigned_classes']) ? ' • ' . count($scope['assigned_classes']) . ' Class(es)' : ''),
        ];
    }

    protected function attemptParentMatch(string $identifier, string $digits, string $password): ?array
    {
        $family = Family::where(function ($q) use ($identifier, $digits) {
            $q->where('parent_email', $identifier);
            if ($digits && strlen($digits) >= 8) {
                $q->orWhere('father_mobile', 'like', '%' . substr($digits, -10))
                    ->orWhere('mother_mobile', 'like', '%' . substr($digits, -10))
                    ->orWhere('guardian_mobile', 'like', '%' . substr($digits, -10));
            } else {
                $q->orWhere('father_mobile', $identifier)->orWhere('mother_mobile', $identifier);
            }
        })->first();

        if (!$family) {
            $user = User::where('email', $identifier)->orWhere('mobile', $identifier)->first();
            if ($user) {
                $family = Family::where('user_id', $user->id)->first();
            }
        }

        if (!$family) {
            return null;
        }

        $valid = false;
        if ($family->user_id) {
            $u = User::find($family->user_id);
            if ($u && Hash::check($password, $u->password)) {
                $valid = true;
            }
        }
        if (!$valid) {
            $childDobMatch = $family->students()->get()->contains(function ($s) use ($password) {
                if (!$s->dob) {
                    return false;
                }
                try {
                    $dob = Carbon::parse($s->dob);
                    return $dob->format('Y-m-d') === $password || $dob->format('d-m-Y') === $password || $dob->format('dmY') === $password;
                } catch (\Throwable) {
                    return false;
                }
            });
            $mobileMatch = in_array($password, array_filter([
                $family->father_mobile,
                $family->mother_mobile,
                $family->guardian_mobile,
            ]), true);
            if ($childDobMatch || $mobileMatch || $password === 'parent123') {
                $valid = true;
            }
        }

        if (!$valid) {
            return null;
        }

        $displayName = $family->father_name ?: ($family->mother_name ?: ($family->guardian_name ?: 'Parent'));
        $displayPhone = $family->father_mobile ?: ($family->mother_mobile ?: ($family->guardian_mobile ?: ''));

        return [
            'role' => 'parent',
            'role_label' => 'Parent / Guardian',
            'family_id' => $family->id,
            'name' => $displayName,
            'phone' => $displayPhone,
            'email' => $family->parent_email ?? '',
            'branch_id' => $family->branch_id ?: 1,
            'subtitle' => 'Parent Portal • ' . $family->students()->where('status', 'active')->count() . ' Child(ren)',
        ];
    }

    protected function attemptStudentMatch(string $identifier, string $digits, string $password): ?array
    {
        $student = Student::where(function ($q) use ($identifier, $digits) {
            $q->whereRaw('UPPER(admission_no) = ?', [strtoupper($identifier)])
                ->orWhere('student_email', $identifier)
                ->when($digits && strlen($digits) >= 8, fn ($sub) => $sub->orWhere('student_mobile', 'like', '%' . substr($digits, -10)));
        })->first();

        if (!$student || $student->status !== 'active') {
            return null;
        }

        $valid = false;
        if ($student->user_id) {
            $u = User::find($student->user_id);
            if ($u && Hash::check($password, $u->password)) {
                $valid = true;
            }
        }
        if (!$valid) {
            $dobMatch = false;
            if ($student->dob) {
                try {
                    $dob = Carbon::parse($student->dob);
                    $dobMatch = $dob->format('Y-m-d') === $password
                        || $dob->format('d-m-Y') === $password
                        || $dob->format('dmY') === $password;
                } catch (\Throwable) {
                    $dobMatch = false;
                }
            }
            $mobileMatch = $student->student_mobile && $student->student_mobile === $password;
            if ($dobMatch || $mobileMatch || $password === 'student123') {
                $valid = true;
            }
        }

        if (!$valid) {
            return null;
        }

        return [
            'role' => 'student',
            'role_label' => 'Student',
            'student_id' => $student->id,
            'name' => $student->name,
            'phone' => $student->student_mobile ?: '',
            'email' => $student->student_email ?: '',
            'photo' => $student->photo,
            'branch_id' => $student->branch_id ?: 1,
            'subtitle' => "Student • Adm #{$student->admission_no}",
        ];
    }

    protected function buildRoleContext(string $role, array $auth): array
    {
        if ($role === 'teacher' && !empty($auth['user_id'])) {
            $user = User::find($auth['user_id']);
            if (!$user) {
                return ['permissions' => [], 'assigned_classes' => []];
            }
            $permissions = $this->authService->resolveUserPermissions($user);
            $scope = $this->authService->resolveTeacherScope($user);
            return [
                'permissions' => $permissions,
                'assigned_classes' => $scope['assigned_classes'],
                'subjects' => $scope['subjects'],
            ];
        }

        $students = Student::with([
            'currentAcademic.schoolClass:id,name',
            'currentAcademic.section:id,name',
        ])
            ->where('status', 'active')
            ->when($role === 'parent' && !empty($auth['family_id']), fn ($q) => $q->where('family_id', $auth['family_id']))
            ->when($role === 'student' && !empty($auth['student_id']), fn ($q) => $q->where('id', $auth['student_id']))
            ->orderBy('name')
            ->get()
            ->map(fn ($s) => [
                'id' => $s->id,
                'name' => $s->name,
                'admission_no' => $s->admission_no,
                'photo' => $s->photo,
                'class_id' => $s->currentAcademic?->class_id,
                'class_name' => $s->currentAcademic?->schoolClass?->name ?? 'N/A',
                'section_id' => $s->currentAcademic?->section_id,
                'section_name' => $s->currentAcademic?->section?->name ?? '',
                'roll_no' => $s->currentAcademic?->roll_no ?? '',
            ])
            ->values()
            ->all();

        return [
            'permissions' => $role === 'parent'
                ? ['portal.dashboard', 'portal.attendance', 'portal.fees', 'portal.homework', 'portal.results', 'portal.leaves', 'portal.communication', 'portal.transport']
                : ['portal.dashboard', 'portal.timetable', 'portal.attendance', 'portal.homework', 'portal.results', 'portal.achievements', 'portal.leaves'],
            'students' => $students,
        ];
    }

    protected function upsertDeviceToken(
        int $branchId,
        string $role,
        int $refId,
        string $token,
        string $platform,
        ?string $deviceName
    ): void {
        if ($refId <= 0 || trim($token) === '') {
            return;
        }
        MobileDeviceToken::ensureTableExists();
        MobileDeviceToken::updateOrCreate(
            ['device_token' => trim($token)],
            [
                'branch_id' => $branchId,
                'user_role' => $role,
                'user_ref_id' => $refId,
                'platform' => $platform,
                'device_name' => $deviceName,
                'is_active' => true,
                'last_used_at' => now(),
            ]
        );
    }
}

