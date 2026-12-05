<?php

namespace App\Services;

use App\Models\AcademicSession;
use App\Models\Branch;
use App\Models\ClassTeacher;
use App\Models\Employee;
use App\Models\School;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Setting;
use App\Models\Subject;
use App\Models\SubjectAssignment;
use App\Models\Teacher;
use App\Models\Timetable;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\DB;

class MobileAuthService
{
    public function connectSchoolByCode(string $schoolCode): ?School
    {
        $code = strtoupper(trim($schoolCode));
        if ($code === '') {
            return null;
        }

        $school = School::where('school_code', $code)
            ->where('status', 'active')
            ->first();

        if (!$school) {
            return null;
        }

        config([
            'database.connections.tenant.host' => $school->database_host ?: '127.0.0.1',
            'database.connections.tenant.port' => '3306',
            'database.connections.tenant.database' => $school->database_name,
            'database.connections.tenant.username' => $school->database_username ?: 'root',
            'database.connections.tenant.password' => $school->database_password ?? '',
        ]);

        DB::purge('tenant');
        DB::reconnect('tenant');
        DB::setDefaultConnection('tenant');
        app()->instance('current_school', $school);

        return $school;
    }

    public function resolveTokenSession(Request $request): ?array
    {
        $bearer = $request->bearerToken() ?: $request->header('X-Portal-Token');
        if (!$bearer) {
            return null;
        }

        $cached = Cache::get("mobile_token_{$bearer}") ?: Cache::get("portal_token_{$bearer}");
        if (!is_array($cached) || empty($cached['school_code'])) {
            return null;
        }

        $school = $this->connectSchoolByCode($cached['school_code']);
        if (!$school) {
            return null;
        }

        return $cached;
    }

    public function resolveSchoolBranding(School $school): array
    {
        $settingsMap = Setting::where('school_id', $school->id)
            ->pluck('key_value', 'key_name')
            ->all();

        $birthdayService = app(PortalBirthdayService::class);

        return [
            'id' => $school->id,
            'school_code' => $school->school_code,
            'school_name' => $school->school_name,
            'logo' => $settingsMap['school_logo'] ?? $school->logo,
            'favicon' => $settingsMap['favicon'] ?? $school->favicon,
            'theme_color' => $settingsMap['theme_color'] ?? ($school->theme_color ?: '#0D47A1'),
            'secondary_color' => $settingsMap['secondary_color'] ?? '#0F172A',
            'tagline' => $settingsMap['school_tagline'] ?? '',
            'address' => $settingsMap['address'] ?? '',
            'phone' => $settingsMap['contact_phone'] ?? $school->mobile,
            'email' => $settingsMap['contact_email'] ?? $school->email,
            'currency_symbol' => $settingsMap['currency_symbol'] ?? '₹',
            'timezone' => $birthdayService->resolveSchoolTimezone($school, $settingsMap),
        ];
    }

    public function resolveUserPermissions(User $user): array
    {
        $user->loadMissing(['role.permissions', 'permissions']);
        $roleName = strtolower((string) ($user->role?->name ?? ''));
        $rolePerms = $user->role?->permissions?->pluck('name')->all() ?? [];
        $userPerms = $user->permissions?->pluck('name')->all() ?? [];
        $all = array_values(array_unique(array_merge($rolePerms, $userPerms)));

        if (str_contains($roleName, 'admin') || str_contains($roleName, 'principal')) {
            $all = array_values(array_unique(array_merge($all, [
                'students.view', 'students.add', 'students.edit',
                'attendance.view', 'attendance.add', 'attendance.edit',
                'homeworks.view', 'homeworks.add', 'homeworks.edit', 'homeworks.delete',
                'exams.view', 'exams.add', 'exams.edit',
                'notices.view', 'notices.add',
                'message_center.view', 'message_center.add',
                'parent_contact.view',
            ])));
            return $all;
        }

        // If Teacher role has no explicit permissions seeded yet, apply safe Class Teacher defaults
        if (empty($all) && (str_contains($roleName, 'teacher') || $this->findTeacherIdsForUser($user) !== [])) {
            $all = [
                'students.view',
                'attendance.view',
                'attendance.add',
                'attendance.edit',
                'homeworks.view',
                'homeworks.add',
                'homeworks.edit',
                'homeworks.delete',
                'exams.view',
                'exams.add',
                'exams.edit',
                'notices.view',
                'notices.add',
                'message_center.view',
                'message_center.add',
                'parent_contact.view',
            ];
        }

        // Map legacy permission names (manage_attendance, etc.) to dot notation too
        $legacyMap = [
            'manage_students' => ['students.view', 'parent_contact.view'],
            'manage_attendance' => ['attendance.view', 'attendance.add', 'attendance.edit'],
            'manage_homeworks' => ['homeworks.view', 'homeworks.add', 'homeworks.edit', 'homeworks.delete'],
            'manage_exams' => ['exams.view', 'exams.add', 'exams.edit'],
            'manage_notices' => ['notices.view', 'notices.add'],
            'manage_messages' => ['message_center.view', 'message_center.add'],
        ];

        foreach ($legacyMap as $legacy => $mapped) {
            if (in_array($legacy, $all, true)) {
                $all = array_values(array_unique(array_merge($all, $mapped)));
            }
        }

        return $all;
    }

    public function hasPermission(array $permissions, string ...$candidates): bool
    {
        foreach ($candidates as $perm) {
            if (in_array($perm, $permissions, true)) {
                return true;
            }
        }
        return false;
    }

    public function findTeacherIdsForUser(User $user): array
    {
        $ids = [$user->id];
        $employee = Employee::where('user_id', $user->id)->first();

        $teacherQuery = Teacher::query()->where(function ($q) use ($user, $employee) {
            if ($user->email) {
                $q->orWhere('email', $user->email);
            }
            if ($user->mobile) {
                $q->orWhere('mobile', $user->mobile);
            }
            if ($employee?->employee_code) {
                $q->orWhere('employee_code', $employee->employee_code);
            }
        });

        $teacherIds = $teacherQuery->pluck('id')->all();

        return array_values(array_unique(array_merge($ids, $teacherIds)));
    }

    /**
     * Resolve all classes, sections, and subjects assigned to the authenticated Class Teacher.
     */
    public function resolveTeacherScope(User $user): array
    {
        $branchId = (int) ($user->branch_id ?: (Branch::first()->id ?? 1));
        $session = AcademicSession::where(function ($q) use ($branchId) {
            $q->where('branch_id', $branchId)->orWhereNull('branch_id');
        })->where('is_current', true)->first()
            ?? AcademicSession::where('status', 'active')->orderByDesc('start_date')->first()
            ?? AcademicSession::first();

        $sessionId = $session?->id;
        $teacherIds = $this->findTeacherIdsForUser($user);

        // 1. Primary Class Teacher assignments
        $ctRows = ClassTeacher::with(['schoolClass:id,name', 'section:id,name,class_id'])
            ->whereIn('teacher_id', $teacherIds)
            ->when($sessionId, fn ($q) => $q->where(fn ($s) => $s->where('session_id', $sessionId)->orWhereNull('session_id')))
            ->get();

        // 2. Subject/Timetable teaching assignments
        $ttRows = Timetable::with(['schoolClass:id,name', 'section:id,name,class_id', 'subject:id,name,code'])
            ->whereIn('teacher_id', $teacherIds)
            ->when($sessionId, fn ($q) => $q->where(fn ($s) => $s->where('session_id', $sessionId)->orWhereNull('session_id')))
            ->get();

        $assignedPairs = [];
        $assignedClassIds = [];
        $teachingSubjectsByClass = [];

        foreach ($ctRows as $ct) {
            $cid = (int) $ct->class_id;
            $sid = (int) $ct->section_id;
            $key = "{$cid}:{$sid}";
            $assignedClassIds[$cid] = true;
            $assignedPairs[$key] = [
                'class_id' => $cid,
                'class_name' => $ct->schoolClass?->name ?? "Class #{$cid}",
                'section_id' => $sid,
                'section_name' => $ct->section?->name ?? 'All',
                'is_class_teacher' => true,
            ];
        }

        foreach ($ttRows as $tt) {
            $cid = (int) $tt->class_id;
            $sid = (int) ($tt->section_id ?? 0);
            $key = "{$cid}:{$sid}";
            $assignedClassIds[$cid] = true;
            if (!isset($assignedPairs[$key])) {
                $assignedPairs[$key] = [
                    'class_id' => $cid,
                    'class_name' => $tt->schoolClass?->name ?? "Class #{$cid}",
                    'section_id' => $sid,
                    'section_name' => $tt->section?->name ?? 'All',
                    'is_class_teacher' => false,
                ];
            }
            if ($tt->subject) {
                $teachingSubjectsByClass[$cid][$tt->subject->id] = [
                    'id' => $tt->subject->id,
                    'name' => $tt->subject->name,
                    'code' => $tt->subject->code,
                ];
            }
        }

        // For Class Teacher classes, also include all subjects assigned to that class
        $classTeacherClassIds = $ctRows->pluck('class_id')->unique()->filter()->all();
        if (!empty($classTeacherClassIds)) {
            $subAssigns = SubjectAssignment::whereIn('class_id', $classTeacherClassIds)->get(['class_id', 'subject_id']);
            $subjectModels = Subject::whereIn('id', $subAssigns->pluck('subject_id')->unique())->get()->keyBy('id');
            foreach ($subAssigns as $sa) {
                $sub = $subjectModels->get($sa->subject_id);
                if ($sub) {
                    $teachingSubjectsByClass[(int) $sa->class_id][$sub->id] = [
                        'id' => $sub->id,
                        'name' => $sub->name,
                        'code' => $sub->code,
                    ];
                }
            }

            // Fallback: if SubjectAssignment wasn't populated, include branch subjects for class teacher
            $allBranchSubjects = Subject::where('branch_id', $branchId)->get(['id', 'name', 'code']);
            foreach ($classTeacherClassIds as $cid) {
                if (empty($teachingSubjectsByClass[(int) $cid])) {
                    foreach ($allBranchSubjects as $sub) {
                        $teachingSubjectsByClass[(int) $cid][$sub->id] = [
                            'id' => $sub->id,
                            'name' => $sub->name,
                            'code' => $sub->code,
                        ];
                    }
                }
            }
        }

        // Handle sections when section_id = 0 in ClassTeacher (meaning all sections of that class)
        $expandedPairs = [];
        foreach ($assignedPairs as $pair) {
            if ($pair['section_id'] > 0) {
                $expandedPairs["{$pair['class_id']}:{$pair['section_id']}"] = $pair;
            } else {
                $secs = Section::where('class_id', $pair['class_id'])->get(['id', 'name']);
                if ($secs->isEmpty()) {
                    $expandedPairs["{$pair['class_id']}:0"] = $pair;
                } else {
                    foreach ($secs as $sec) {
                        $k = "{$pair['class_id']}:{$sec->id}";
                        $expandedPairs[$k] = [
                            'class_id' => $pair['class_id'],
                            'class_name' => $pair['class_name'],
                            'section_id' => $sec->id,
                            'section_name' => $sec->name,
                            'is_class_teacher' => $pair['is_class_teacher'],
                        ];
                    }
                }
            }
        }

        $subjectsList = [];
        foreach ($teachingSubjectsByClass as $cid => $subs) {
            foreach ($subs as $sub) {
                $subjectsList[$sub['id']] = $sub;
            }
        }

        return [
            'branch_id' => $branchId,
            'session' => $session,
            'session_id' => $sessionId,
            'teacher_ids' => $teacherIds,
            'assigned_classes' => array_values($expandedPairs),
            'assigned_class_ids' => array_values(array_unique(array_keys($assignedClassIds))),
            'subjects_by_class' => collect($teachingSubjectsByClass)->map(fn ($s) => array_values($s))->all(),
            'subjects' => array_values($subjectsList),
        ];
    }

    public function canTeacherAccessClassSection(array $scope, int $classId, ?int $sectionId = null): bool
    {
        foreach ($scope['assigned_classes'] as $pair) {
            if ((int) $pair['class_id'] === $classId) {
                if ($sectionId === null || $sectionId === 0 || (int) $pair['section_id'] === $sectionId) {
                    return true;
                }
            }
        }
        return false;
    }
}

