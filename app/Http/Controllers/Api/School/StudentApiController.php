<?php

namespace App\Http\Controllers\Api\School;

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\Branch;
use App\Models\Caste;
use App\Models\CasteCategory;
use App\Models\Family;
use App\Models\House;
use App\Models\Occupation;
use App\Models\Religion;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\StudentAcademic;
use App\Models\StudentDocument;
use App\Models\Teacher;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StudentApiController extends Controller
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

    public function meta()
    {
        $this->ensureAuth();
        $bid = $this->branchId();

        $this->ensureDefaultStudentLookups($bid);

        return response()->json([
            'classes' => SchoolClass::where('branch_id', $bid)->get(['id', 'name', 'code']),
            'sections' => Section::where('branch_id', $bid)->get(['id', 'name', 'class_id']),
            'houses' => House::where('branch_id', $bid)->get(['id', 'name']),
            'religions' => Religion::where('branch_id', $bid)->get(['id', 'name']),
            'categories' => CasteCategory::where('branch_id', $bid)->get(['id', 'name', 'religion_id']),
            'castes' => Caste::where('branch_id', $bid)->get(['id', 'name', 'religion_id', 'category_id']),
            'occupations' => Occupation::where('branch_id', $bid)->get(['id', 'name']),
            'blood_groups' => \App\Models\BloodGroup::where('branch_id', $bid)->get(['id', 'name']),
            'educations' => \App\Models\Education::where('branch_id', $bid)->get(['id', 'name']),
            'families' => Family::where('branch_id', $bid)->latest('id')->take(100)->get(['id', 'father_name', 'father_mobile', 'mother_name']),
            'registrations' => Student::where('branch_id', $bid)
                ->where('status', 'registered')
                ->with(['family', 'currentAcademic.schoolClass'])
                ->latest('id')
                ->get(),
        ]);
    }

    protected function ensureDefaultStudentLookups(int $bid): void
    {
        try {
            $schema = \Illuminate\Support\Facades\Schema::connection('tenant');
            if (!$schema->hasTable('blood_groups')) {
                DB::connection('tenant')->statement("CREATE TABLE IF NOT EXISTS `blood_groups` (`id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY, `branch_id` bigint unsigned NOT NULL, `name` varchar(255) NOT NULL, `created_by` bigint unsigned NULL, `updated_by` bigint unsigned NULL, `created_at` timestamp NULL, `updated_at` timestamp NULL, `deleted_at` timestamp NULL)");
            }
            if (!$schema->hasTable('educations')) {
                DB::connection('tenant')->statement("CREATE TABLE IF NOT EXISTS `educations` (`id` bigint unsigned NOT NULL AUTO_INCREMENT PRIMARY KEY, `branch_id` bigint unsigned NOT NULL, `name` varchar(255) NOT NULL, `created_by` bigint unsigned NULL, `updated_by` bigint unsigned NULL, `created_at` timestamp NULL, `updated_at` timestamp NULL, `deleted_at` timestamp NULL)");
            }
            if (\App\Models\BloodGroup::where('branch_id', $bid)->count() === 0) {
                foreach (['A+', 'A-', 'B+', 'B-', 'O+', 'O-', 'AB+', 'AB-'] as $bg) {
                    \App\Models\BloodGroup::firstOrCreate(['branch_id' => $bid, 'name' => $bg]);
                }
            }
            if (\App\Models\Education::where('branch_id', $bid)->count() === 0) {
                foreach ([
                    'Below 10th', '10th Pass (Matric)', '12th Pass (Intermediate)',
                    'Diploma / ITI', 'Graduate (BA / B.Sc / B.Com / B.Tech)',
                    'Post Graduate (MA / M.Sc / M.Com / MBA)',
                    'Professional (MBBS / CA / LLB)', 'Doctorate / PhD', 'Other',
                ] as $edu) {
                    \App\Models\Education::firstOrCreate(['branch_id' => $bid, 'name' => $edu]);
                }
            }
            if (Occupation::where('branch_id', $bid)->count() === 0) {
                foreach ([
                    'Government Service', 'Private Job', 'Business', 'Agriculture / Farmer',
                    'Doctor', 'Engineer', 'Teacher', 'Self Employed', 'Homemaker', 'Other',
                ] as $occ) {
                    Occupation::firstOrCreate(['branch_id' => $bid, 'name' => $occ]);
                }
            }
        } catch (\Throwable $ignored) {}
    }

    // ─── Registrations ──────────────────────────────────────────
    public function registrations()
    {
        $this->ensureAuth();
        return response()->json([
            'items' => Student::where('branch_id', $this->branchId())
                ->whereIn('status', ['registered', 'pending'])
                ->with(['family', 'currentAcademic.schoolClass'])
                ->latest('id')
                ->get(),
            'classes' => SchoolClass::where('branch_id', $this->branchId())->get(['id', 'name']),
        ]);
    }

    public function storeRegistration(Request $request)
    {
        $this->ensureAuth();
        $request->validate([
            'student_name' => 'required|string|max:255',
            'class_id' => 'required|integer',
            'father_name' => 'required|string|max:255',
            'father_phone' => 'required|string|max:30',
        ]);

        $bid = $this->branchId();
        $sid = $this->sessionId();
        $regNo = 'REG-' . date('Y') . '-' . str_pad((string) (Student::max('id') + 1), 4, '0', STR_PAD_LEFT);

        $student = DB::connection('tenant')->transaction(function () use ($request, $bid, $sid, $regNo) {
            $family = Family::create([
                'branch_id' => $bid,
                'father_name' => $request->father_name,
                'father_mobile' => $request->father_phone,
                'mother_name' => $request->mother_name,
                'address' => $request->address,
                'primary_contact' => $request->father_phone,
                'created_by' => session('school_user_id'),
            ]);

            $student = Student::create([
                'branch_id' => $bid,
                'family_id' => $family->id,
                'admission_no' => $regNo,
                'admission_date' => $request->registration_date ?: date('Y-m-d'),
                'name' => $request->student_name,
                'gender' => $request->gender ?: 'Male',
                'dob' => $request->dob ?: null,
                'student_mobile' => $request->father_phone,
                'student_email' => $request->email,
                'status' => 'registered',
                'created_by' => session('school_user_id'),
            ]);

            $sectionId = Section::where('branch_id', $bid)->where('class_id', $request->class_id)->value('id');
            if ($sid && $sectionId) {
                StudentAcademic::create([
                    'branch_id' => $bid,
                    'student_id' => $student->id,
                    'session_id' => $sid,
                    'class_id' => $request->class_id,
                    'section_id' => $sectionId,
                    'status' => 'studying',
                    'created_by' => session('school_user_id'),
                ]);
            }

            return $student;
        });

        return response()->json(['message' => 'Student registration saved successfully.', 'item' => ['registration_no' => $regNo, 'student' => $student]], 201);
    }

    // ─── Admissions ─────────────────────────────────────────────
    public function storeAdmission(Request $request)
    {
        $this->ensureAuth();
        $request->validate([
            'name' => 'required|string|max:255',
            'class_id' => 'required|integer',
            'section_id' => 'required|integer',
            'father_name' => 'required|string|max:255',
            'father_phone' => 'required|string|max:30',
        ]);

        $bid = $this->branchId();
        $sid = $this->sessionId();

        $student = DB::connection('tenant')->transaction(function () use ($request, $bid, $sid) {
            $familyId = $request->family_id;
            $primaryType = in_array($request->primary_contact, ['father', 'mother', 'guardian'], true)
                ? $request->primary_contact
                : 'father';

            if (!$familyId) {
                $family = Family::create([
                    'branch_id' => $bid,
                    'father_name' => $request->father_name,
                    'father_mobile' => $request->father_phone,
                    'father_occupation' => $request->father_occupation,
                    'father_education' => $request->father_education,
                    'mother_name' => $request->mother_name,
                    'mother_mobile' => $request->mother_phone,
                    'mother_occupation' => $request->mother_occupation,
                    'mother_education' => $request->mother_education,
                    'parent_email' => $request->parent_email ?: $request->email,
                    'guardian_name' => $request->guardian_name,
                    'guardian_mobile' => $request->guardian_mobile,
                    'guardian_relation' => $request->guardian_relation,
                    'address' => $request->address,
                    'primary_contact' => $primaryType,
                    'created_by' => session('school_user_id'),
                ]);
                $familyId = $family->id;
            }

            $admNo = $request->admission_no ?: ('ADM-' . date('Y') . '-' . str_pad((string) (Student::max('id') + 1), 4, '0', STR_PAD_LEFT));
            $religionName = $request->religion ?: ($request->filled('religion_id') ? Religion::where('id', $request->religion_id)->value('name') : null);
            $categoryName = $request->category ?: ($request->filled('category_id') ? CasteCategory::where('id', $request->category_id)->value('name') : null);
            $casteName = $request->caste ?: ($request->filled('caste_id') ? Caste::where('id', $request->caste_id)->value('name') : null);

            if ($request->filled('registration_id')) {
                $student = Student::findOrFail($request->registration_id);
                $student->update([
                    'family_id' => $familyId,
                    'admission_no' => $admNo,
                    'admission_date' => $request->admission_date ?: date('Y-m-d'),
                    'name' => $request->name,
                    'gender' => $request->gender ?: 'Male',
                    'dob' => $request->dob ?: null,
                    'blood_group' => $request->blood_group,
                    'category' => $categoryName,
                    'religion' => $religionName,
                    'caste' => $casteName,
                    'student_email' => $request->email,
                    'student_mobile' => $request->phone ?: $request->father_phone,
                    'status' => 'active',
                    'updated_by' => session('school_user_id'),
                ]);
            } else {
                $student = Student::create([
                    'branch_id' => $bid,
                    'family_id' => $familyId,
                    'admission_no' => $admNo,
                    'admission_date' => $request->admission_date ?: date('Y-m-d'),
                    'name' => $request->name,
                    'gender' => $request->gender ?: 'Male',
                    'dob' => $request->dob ?: null,
                    'blood_group' => $request->blood_group,
                    'category' => $categoryName,
                    'religion' => $religionName,
                    'caste' => $casteName,
                    'student_email' => $request->email,
                    'student_mobile' => $request->phone ?: $request->father_phone,
                    'status' => 'active',
                    'created_by' => session('school_user_id'),
                ]);
            }

            $maxRoll = StudentAcademic::where('session_id', $sid)
                ->where('class_id', $request->class_id)
                ->where('section_id', $request->section_id)
                ->max('roll_no') ?? 0;

            StudentAcademic::updateOrCreate(
                ['student_id' => $student->id, 'session_id' => $sid],
                [
                    'branch_id' => $bid,
                    'class_id' => $request->class_id,
                    'section_id' => $request->section_id,
                    'roll_no' => $request->roll_no ?: ($maxRoll + 1),
                    'status' => 'studying',
                    'created_by' => session('school_user_id'),
                ]
            );

            return $student;
        });

        AuditLogController::log('student', 'create', 'Admitted student: ' . $student->name);

        // Send Greeting Email + SMS Notification with Student & Parent Login Details
        $this->dispatchAdmissionCredentials($student, $request->class_id, $request->section_id);

        return response()->json([
            'message' => 'Student admitted successfully! Login credentials dispatched.',
            'item' => $student->load('family'),
        ], 201);
    }

    protected function dispatchAdmissionCredentials(Student $student, $classId, $sectionId): void
    {
        try {
            $school = app()->bound('current_school') ? app('current_school') : null;
            $schoolCode = $school?->school_code ?: session('current_school_code', '');
            $schoolName = $school?->school_name ?: 'Enexa ERP School';
            $family = $student->family;

            $primaryType = in_array($family?->primary_contact, ['father', 'mother', 'guardian'], true)
                ? $family->primary_contact
                : 'father';

            $parentName = match ($primaryType) {
                'mother' => $family?->mother_name ?: ($family?->father_name ?: 'Parent'),
                'guardian' => $family?->guardian_name ?: ($family?->father_name ?: 'Guardian'),
                default => $family?->father_name ?: ($family?->mother_name ?: 'Parent'),
            };
            $parentMobile = match ($primaryType) {
                'mother' => $family?->mother_mobile ?: ($family?->father_mobile ?: ''),
                'guardian' => $family?->guardian_mobile ?: ($family?->father_mobile ?: ''),
                default => $family?->father_mobile ?: ($family?->mother_mobile ?: ''),
            };
            $parentEmail = $family?->parent_email ?: $student->student_email;
            $studentEmail = $student->student_email;

            $className = SchoolClass::where('id', $classId)->value('name') ?? 'Class';
            $sectionName = Section::where('id', $sectionId)->value('name') ?? '';
            $rollNo = StudentAcademic::where('student_id', $student->id)->latest('id')->value('roll_no') ?? '-';

            $dobPass = null;
            if ($student->dob) {
                try {
                    $dobPass = \Carbon\Carbon::parse($student->dob)->format('Y-m-d');
                } catch (\Throwable) {
                    $dobPass = null;
                }
            }
            $studentPassword = $dobPass ?: 'student123';
            $parentPassword = $dobPass ?: 'parent123';
            $appUrl = rtrim((string) config('app.url', 'https://enexaerp.in'), '/');
            $portalLoginUrl = "{$appUrl}/school?school_code={$schoolCode}";

            $recipients = array_values(array_unique(array_filter([$parentEmail, $studentEmail])));
            if (!empty($recipients)) {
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
                    $emailData = [
                        'schoolName' => $schoolName,
                        'schoolCode' => $schoolCode,
                        'studentName' => $student->name,
                        'parentName' => $parentName,
                        'primaryParentType' => $primaryType,
                        'admissionNo' => $student->admission_no,
                        'studentMobile' => $student->student_mobile ?: $parentMobile,
                        'parentMobile' => $parentMobile,
                        'parentEmail' => $parentEmail,
                        'className' => $className,
                        'sectionName' => $sectionName,
                        'rollNo' => $rollNo,
                        'studentPassword' => $studentPassword,
                        'parentPassword' => $parentPassword,
                        'portalLoginUrl' => $portalLoginUrl,
                    ];
                    \Illuminate\Support\Facades\Mail::mailer('enexa_smtp')->send(
                        ['emails.welcome_admission', 'emails.welcome_admission_plain'],
                        $emailData,
                        function ($m) use ($recipients, $mailCfg, $schoolName, $student) {
                            $m->from($mailCfg['from_address'], $schoolName . ' - Enexa ERP')
                              ->to($recipients)
                              ->subject("Admission Confirmed & Portal Login Details — {$student->name} ({$schoolName})");
                        }
                    );
                }
            }

            // Log SMS / WhatsApp dispatch in tenant MessageLog
            $smsTargets = array_values(array_unique(array_filter([$parentMobile, $student->student_mobile])));
            if (!empty($smsTargets) && class_exists(\App\Models\MessageLog::class)) {
                $smsText = "Welcome to {$schoolName}! Admission confirmed for {$student->name} ({$student->admission_no}). School Code: {$schoolCode}. Student Login: {$student->admission_no} / Pass: {$studentPassword}. Parent Login: {$parentMobile} / Pass: {$parentPassword}. Login: {$portalLoginUrl}";
                foreach ($smsTargets as $phone) {
                    \App\Models\MessageLog::create([
                        'branch_id' => $student->branch_id,
                        'channel' => 'sms',
                        'recipient_phone' => $phone,
                        'recipient_name' => $phone === $parentMobile ? $parentName : $student->name,
                        'message' => $smsText,
                        'status' => 'queued',
                    ]);
                }
            }
        } catch (\Throwable $e) {
            // Non-blocking notification fallback
        }
    }

    public function storeExistingAdmission(Request $request)
    {
        $this->ensureAuth();
        $request->validate([
            'student_id' => 'required|integer',
            'class_id' => 'required|integer',
            'section_id' => 'required|integer',
        ]);

        $sid = $this->sessionId();
        $bid = $this->branchId();
        $student = Student::findOrFail($request->student_id);
        $student->update(['status' => 'active']);

        $maxRoll = StudentAcademic::where('session_id', $sid)
            ->where('class_id', $request->class_id)
            ->where('section_id', $request->section_id)
            ->max('roll_no') ?? 0;

        StudentAcademic::updateOrCreate(
            ['student_id' => $student->id, 'session_id' => $sid],
            [
                'branch_id' => $bid,
                'class_id' => $request->class_id,
                'section_id' => $request->section_id,
                'roll_no' => $request->roll_no ?: ($maxRoll + 1),
                'status' => 'studying',
                'created_by' => session('school_user_id'),
            ]
        );

        return response()->json(['message' => 'Existing student enrolled into current session successfully.']);
    }

    // ─── Student List, Show, Update ─────────────────────────────
    public function index(Request $request)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        $sid = $this->sessionId();

        $q = Student::where('branch_id', $bid)
            ->with(['family', 'currentAcademic.schoolClass', 'currentAcademic.section']);

        if ($status = $request->query('status')) {
            $q->where('status', $status);
        }
        if ($classId = $request->query('class_id')) {
            $q->whereHas('academics', function ($aq) use ($classId, $sid, $request) {
                $aq->where('class_id', $classId);
                if ($sid) $aq->where('session_id', $sid);
                if ($secId = $request->query('section_id')) {
                    $aq->where('section_id', $secId);
                }
            });
        }
        if ($search = trim((string) $request->query('q', ''))) {
            $q->where(function ($sub) use ($search) {
                $sub->where('name', 'like', "%{$search}%")
                    ->orWhere('admission_no', 'like', "%{$search}%")
                    ->orWhere('student_mobile', 'like', "%{$search}%");
            });
        }

        return response()->json([
            'items' => $q->latest('id')->take(200)->get(),
            'classes' => SchoolClass::where('branch_id', $bid)->get(['id', 'name']),
            'sections' => Section::where('branch_id', $bid)->get(['id', 'name', 'class_id']),
        ]);
    }

    public function show(int $id)
    {
        $this->ensureAuth();
        $student = Student::with([
            'family',
            'currentAcademic.schoolClass', 'currentAcademic.section',
            'academics.schoolClass', 'academics.section', 'academics.session',
            'documents',
        ])->findOrFail($id);

        $canViewCreds = $this->canViewPortalCredentials();
        $portalCreds = null;
        if ($canViewCreds) {
            $school = app()->bound('current_school') ? app('current_school') : null;
            $schoolCode = $school?->school_code ?: session('current_school_code', '');
            $appUrl = rtrim((string) config('app.url', 'https://enexaerp.in'), '/');
            $family = $student->family;
            $primaryType = in_array($family?->primary_contact, ['father', 'mother', 'guardian'], true)
                ? $family->primary_contact
                : 'father';
            $parentMobile = match ($primaryType) {
                'mother' => $family?->mother_mobile ?: ($family?->father_mobile ?: ''),
                'guardian' => $family?->guardian_mobile ?: ($family?->father_mobile ?: ''),
                default => $family?->father_mobile ?: ($family?->mother_mobile ?: ''),
            };
            $parentEmail = $family?->parent_email ?: $student->student_email;
            $dobPass = null;
            if ($student->dob) {
                try {
                    $dobPass = \Carbon\Carbon::parse($student->dob)->format('Y-m-d');
                } catch (\Throwable) {
                    $dobPass = null;
                }
            }

            $portalCreds = [
                'school_code' => $schoolCode,
                'portal_url' => "{$appUrl}/school?school_code={$schoolCode}",
                'student_login_id' => $student->admission_no . ($student->student_mobile ? " / {$student->student_mobile}" : ''),
                'student_password' => $dobPass ?: 'student123',
                'parent_type' => ucfirst($primaryType),
                'parent_login_id' => trim($parentMobile . ($parentEmail ? " / {$parentEmail}" : ''), ' /'),
                'parent_password' => $dobPass ?: 'parent123',
            ];
        }

        return response()->json([
            'student' => $student,
            'can_view_credentials' => $canViewCreds,
            'portal_credentials' => $portalCreds,
        ]);
    }

    protected function canViewPortalCredentials(): bool
    {
        $roleName = strtolower((string) session('school_user_role', ''));
        if (in_array($roleName, ['school admin', 'super admin', 'admin', 'principal'], true)) {
            return true;
        }
        $userId = session('school_user_id');
        if (!$userId) {
            return false;
        }
        $user = \App\Models\User::with('role.permissions')->find($userId);
        if (!$user || !$user->role) {
            return false;
        }
        return $user->role->permissions->contains('name', 'portal_credentials.view');
    }

    public function update(Request $request, int $id)
    {
        $this->ensureAuth();
        $student = Student::findOrFail($id);
        $student->update([
            'name' => $request->name ?? $student->name,
            'gender' => $request->gender ?? $student->gender,
            'dob' => $request->dob ?? $student->dob,
            'blood_group' => $request->blood_group ?? $student->blood_group,
            'student_mobile' => $request->phone ?? $request->student_mobile ?? $student->student_mobile,
            'student_email' => $request->email ?? $request->student_email ?? $student->student_email,
            'status' => $request->status ?? $student->status,
            'updated_by' => session('school_user_id'),
        ]);

        if ($student->family) {
            $student->family->update([
                'father_name' => $request->father_name ?? $student->family->father_name,
                'father_mobile' => $request->father_phone ?? $student->family->father_mobile,
                'father_education' => $request->father_education ?? $student->family->father_education,
                'father_occupation' => $request->father_occupation ?? $student->family->father_occupation,
                'mother_name' => $request->mother_name ?? $student->family->mother_name,
                'mother_mobile' => $request->mother_phone ?? $student->family->mother_mobile,
                'mother_education' => $request->mother_education ?? $student->family->mother_education,
                'mother_occupation' => $request->mother_occupation ?? $student->family->mother_occupation,
                'primary_contact' => $request->primary_contact ?? $student->family->primary_contact,
                'parent_email' => $request->parent_email ?? $student->family->parent_email,
                'guardian_name' => $request->guardian_name ?? $student->family->guardian_name,
                'guardian_mobile' => $request->guardian_mobile ?? $student->family->guardian_mobile,
                'guardian_relation' => $request->guardian_relation ?? $student->family->guardian_relation,
                'address' => $request->address ?? $student->family->address,
            ]);
        }

        return response()->json(['message' => 'Student profile updated successfully.', 'student' => $student->fresh()]);
    }

    // ─── Families & Documents ───────────────────────────────────
    public function families()
    {
        $this->ensureAuth();
        return response()->json([
            'items' => Family::where('branch_id', $this->branchId())->withCount('students')->with('students:id,family_id,name,admission_no')->latest('id')->get(),
        ]);
    }

    public function documents()
    {
        $this->ensureAuth();
        return response()->json([
            'items' => Student::where('branch_id', $this->branchId())
                ->with(['currentAcademic.schoolClass', 'currentAcademic.section'])
                ->withCount('documents')
                ->latest('id')
                ->get(),
        ]);
    }

    public function studentDocuments(int $studentId)
    {
        $this->ensureAuth();
        $student = Student::with('documents')->findOrFail($studentId);
        return response()->json(['student' => $student, 'documents' => $student->documents]);
    }

    public function storeDocument(Request $request, int $studentId)
    {
        $this->ensureAuth();
        $request->validate([
            'document_type' => 'required|string|max:255',
            'document_name' => 'nullable|string|max:255',
            'document_title' => 'nullable|string|max:255',
            'document_number' => 'nullable|string|max:150',
            'file' => 'nullable|file|max:5120',
        ]);

        $docName = $request->input('document_name') ?: $request->input('document_title');
        if (!$docName) {
            return response()->json(['message' => 'Document title/name is required.'], 422);
        }

        $path = null;
        if ($request->hasFile('file')) {
            $file = $request->file('file');
            $filename = time() . '_' . preg_replace('/[^A-Za-z0-9._-]/', '_', $file->getClientOriginalName());
            $dest = public_path('uploads/student_documents');
            if (!is_dir($dest)) {
                mkdir($dest, 0755, true);
            }
            $file->move($dest, $filename);
            $path = 'uploads/student_documents/' . $filename;
        }

        $doc = StudentDocument::create([
            'branch_id' => $this->branchId(),
            'student_id' => $studentId,
            'document_type' => $request->document_type,
            'document_name' => $docName,
            'document_number' => $request->document_number,
            'file_path' => $path,
            'created_by' => session('school_user_id'),
        ]);
        return response()->json(['message' => 'Document added successfully.', 'item' => $doc], 201);
    }

    public function destroyDocument(int $docId)
    {
        $this->ensureAuth();
        StudentDocument::findOrFail($docId)->delete();
        return response()->json(['message' => 'Document deleted successfully.']);
    }

    // ─── Student Actions: Roll, Transfer, Upgrade, Status ───────
    public function actionStudents(Request $request)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        $sid = $this->sessionId();
        $classId = $request->query('class_id');
        $sectionId = $request->query('section_id');
        $status = $request->query('status', 'active');

        $students = [];
        if ($classId) {
            $q = Student::where('branch_id', $bid)->where('status', $status)
                ->with(['academics' => fn ($aq) => $aq->where('session_id', $sid), 'family'])
                ->whereHas('academics', function ($aq) use ($sid, $classId, $sectionId) {
                    $aq->where('session_id', $sid)->where('class_id', $classId);
                    if ($sectionId) $aq->where('section_id', $sectionId);
                });
            $students = $q->get()->sortBy(fn ($s) => $s->academics->first()?->roll_no ?? 9999)->values();
        }

        return response()->json([
            'students' => $students,
            'classes' => SchoolClass::where('branch_id', $bid)->get(['id', 'name']),
            'sections' => Section::where('branch_id', $bid)->get(['id', 'name', 'class_id']),
            'sessions' => AcademicSession::where('status', 'active')->get(['id', 'session_name']),
        ]);
    }

    public function updateRollOrder(Request $request)
    {
        $this->ensureAuth();
        $request->validate([
            'class_id' => 'required|integer',
            'section_id' => 'required|integer',
            'order' => 'required|array',
        ]);
        $sid = $this->sessionId();
        DB::connection('tenant')->transaction(function () use ($request, $sid) {
            foreach ($request->order as $item) {
                StudentAcademic::where('student_id', $item['student_id'])
                    ->where('session_id', $sid)
                    ->where('class_id', $request->class_id)
                    ->where('section_id', $request->section_id)
                    ->update(['roll_no' => $item['roll_no']]);
            }
        });
        return response()->json(['message' => 'Roll numbers updated successfully.']);
    }

    public function sectionTransfer(Request $request)
    {
        $this->ensureAuth();
        $request->validate([
            'student_ids' => 'required|array',
            'target_section_id' => 'required|integer',
        ]);
        $sid = $this->sessionId();
        StudentAcademic::whereIn('student_id', $request->student_ids)
            ->where('session_id', $sid)
            ->update(['section_id' => $request->target_section_id]);

        return response()->json(['message' => 'Students transferred to new section successfully.']);
    }

    public function classUpgrade(Request $request)
    {
        $this->ensureAuth();
        $request->validate([
            'student_ids' => 'required|array',
            'target_session_id' => 'required|integer',
            'target_class_id' => 'required|integer',
            'target_section_id' => 'required|integer',
        ]);
        $bid = $this->branchId();
        DB::connection('tenant')->transaction(function () use ($request, $bid) {
            $roll = 1;
            foreach ($request->student_ids as $studentId) {
                StudentAcademic::updateOrCreate(
                    ['student_id' => $studentId, 'session_id' => $request->target_session_id],
                    [
                        'branch_id' => $bid,
                        'class_id' => $request->target_class_id,
                        'section_id' => $request->target_section_id,
                        'roll_no' => $roll++,
                        'status' => 'studying',
                        'created_by' => session('school_user_id'),
                    ]
                );
            }
        });
        return response()->json(['message' => 'Selected students upgraded to target class/session successfully.']);
    }

    public function updateStudentStatus(Request $request)
    {
        $this->ensureAuth();
        $request->validate([
            'student_ids' => 'required|array',
            'status' => 'required|in:active,dropout,alumni',
        ]);
        Student::whereIn('id', $request->student_ids)->update(['status' => $request->status]);
        return response()->json(['message' => 'Student status updated to ' . $request->status . '.']);
    }

    public function teachers()
    {
        $this->ensureAuth();
        return response()->json([
            'items' => Teacher::where('branch_id', $this->branchId())->latest('id')->get(),
        ]);
    }

    public function nextRollNo(Request $request)
    {
        $this->ensureAuth();
        $classId = $request->query('class_id');
        $sectionId = $request->query('section_id');
        if (!$classId || !$sectionId) {
            return response()->json(['next_roll_no' => '']);
        }

        $maxRoll = StudentAcademic::where('branch_id', $this->branchId())
            ->where('session_id', $this->sessionId())
            ->where('class_id', $classId)
            ->where('section_id', $sectionId)
            ->max('roll_no');

        return response()->json([
            'next_roll_no' => $maxRoll ? ((int) $maxRoll + 1) : 1,
        ]);
    }
}
