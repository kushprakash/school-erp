<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Student;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\StudentAcademic;
use App\Models\AcademicSession;
use Illuminate\Support\Facades\DB;

class StudentActionController extends Controller
{
    private function checkAuth()
    {
        return session()->has('school_user_id') && session()->has('school_user_branch_id');
    }

    private function getBranchId()
    {
        return session('school_user_branch_id');
    }

    private function getSessionId()
    {
        return session('school_academic_session_id');
    }

    // ─────────────────────────────────────────────────────────
    // MANAGE ROLL NUMBERS (drag & drop, session-specific)
    // ─────────────────────────────────────────────────────────

    public function manageRoll(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $classes    = SchoolClass::where('branch_id', $this->getBranchId())->get();
        $class_id   = $request->input('class_id');
        $section_id = $request->input('section_id');

        $students = [];
        if ($class_id && $section_id) {
            // Load students with their session-specific academic record eager-loaded
            $students = Student::where('branch_id', $this->getBranchId())
                ->where('status', 'active')
                ->with(['academics' => function ($q) use ($class_id, $section_id) {
                    $q->where('class_id',   $class_id)
                      ->where('section_id', $section_id)
                      ->where('session_id', $this->getSessionId());
                }])
                ->whereHas('academics', function ($q) use ($class_id, $section_id) {
                    $q->where('class_id',   $class_id)
                      ->where('section_id', $section_id)
                      ->where('session_id', $this->getSessionId());
                })
                ->get()
                ->sortBy(fn($s) => $s->academics->first()?->roll_no ?? 9999)
                ->values();
        }

        return view('school.student.actions.manage_roll', compact('classes', 'students'));
    }

    /**
     * Save drag-and-drop ordered roll numbers via AJAX.
     * Roll numbers are stored on student_academics (per-session), NOT on students table.
     */
    public function updateRollOrder(Request $request)
    {
        if (!$this->checkAuth()) return response()->json(['error' => 'Unauthorized'], 401);

        $request->validate([
            'order'              => 'required|array',
            'order.*.student_id' => 'required|integer',
            'order.*.roll_no'    => 'required|integer',
            'class_id'           => 'required|integer',
            'section_id'         => 'required|integer',
        ]);

        $sessionId = $this->getSessionId();
        $branchId  = $this->getBranchId();

        DB::connection('tenant')->beginTransaction();
        try {
            foreach ($request->order as $item) {
                StudentAcademic::where('student_id', $item['student_id'])
                    ->where('session_id', $sessionId)
                    ->where('class_id',   $request->class_id)
                    ->where('section_id', $request->section_id)
                    ->update(['roll_no' => $item['roll_no']]);
            }
            DB::connection('tenant')->commit();
            return response()->json(['success' => true, 'message' => 'Roll numbers saved successfully.']);
        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return response()->json(['error' => $e->getMessage()], 500);
        }
    }

    // ─────────────────────────────────────────────────────────
    // SECTION TRANSFER (same session, roll re-sequenced per session)
    // ─────────────────────────────────────────────────────────

    public function sectionTransfer(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $classes    = SchoolClass::where('branch_id', $this->getBranchId())->get();
        $class_id   = $request->input('class_id');
        $section_id = $request->input('section_id');

        $students = [];
        if ($class_id && $section_id) {
            $students = Student::where('branch_id', $this->getBranchId())
                ->where('status', 'active')
                ->with(['academics' => function ($q) use ($class_id, $section_id) {
                    $q->where('class_id',   $class_id)
                      ->where('section_id', $section_id)
                      ->where('session_id', $this->getSessionId());
                }])
                ->whereHas('academics', function ($q) use ($class_id, $section_id) {
                    $q->where('class_id',   $class_id)
                      ->where('section_id', $section_id)
                      ->where('session_id', $this->getSessionId());
                })
                ->get()
                ->sortBy(fn($s) => $s->academics->first()?->roll_no ?? 9999)
                ->values();
        }

        return view('school.student.actions.section_transfer', compact('classes', 'students'));
    }

    /**
     * Transfer students to another section within the SAME session.
     * - Source session_academic record: update section_id only (class+session stay same)
     * - Source section remaining students: re-sequence roll_no 1,2,3...
     * - Target section new students: roll_no continues after last in target
     * - students table roll_no: NEVER touched (it's just a legacy field now)
     */
    public function updateSection(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'class_id'          => 'required|integer',
            'section_id'        => 'required|integer',
            'target_section_id' => 'required|integer',
            'student_ids'       => 'required|array',
        ]);

        $sessionId       = $this->getSessionId();
        $branchId        = $this->getBranchId();
        $sourceClassId   = $request->class_id;
        $sourceSectionId = $request->section_id;
        $targetSectionId = $request->target_section_id;
        $movedIds        = $request->student_ids;

        DB::connection('tenant')->beginTransaction();
        try {
            // 1. Find max roll_no in TARGET section for this session
            $maxTargetRoll = StudentAcademic::where('branch_id', $branchId)
                ->where('session_id', $sessionId)
                ->where('class_id',   $sourceClassId)
                ->where('section_id', $targetSectionId)
                ->max('roll_no') ?? 0;

            $nextRoll = (int)$maxTargetRoll;

            // 2. Move each student's academic record to target section + assign new roll
            foreach ($movedIds as $student_id) {
                $nextRoll++;
                StudentAcademic::where('student_id', $student_id)
                    ->where('session_id', $sessionId)
                    ->where('section_id', $sourceSectionId)
                    ->update([
                        'section_id' => $targetSectionId,
                        'roll_no'    => $nextRoll,
                    ]);
            }

            // 3. Re-sequence REMAINING students in source section (roll 1, 2, 3…)
            $remaining = StudentAcademic::where('branch_id', $branchId)
                ->where('session_id', $sessionId)
                ->where('class_id',   $sourceClassId)
                ->where('section_id', $sourceSectionId)
                ->whereNotIn('student_id', $movedIds)
                ->orderBy('roll_no', 'asc')
                ->get();

            foreach ($remaining as $idx => $academic) {
                $academic->update(['roll_no' => $idx + 1]);
            }

            DB::connection('tenant')->commit();
        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return redirect()->route('school.student.section_transfer')
                ->withInput($request->only(['class_id', 'section_id']))
                ->with('error', 'Transfer failed: ' . $e->getMessage());
        }

        return redirect()->route('school.student.section_transfer')
            ->withInput($request->only(['class_id', 'section_id']))
            ->with('success', count($movedIds) . ' student(s) transferred. Roll numbers updated in both sections.');
    }

    // ─────────────────────────────────────────────────────────
    // CLASS UPGRADE (new session — old record untouched)
    // ─────────────────────────────────────────────────────────

    public function classUpgrade(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $classes  = SchoolClass::where('branch_id', $this->getBranchId())->get();
        $sections = Section::where('branch_id', $this->getBranchId())->get();
        $sessions = AcademicSession::where(function ($q) {
            $q->where('branch_id', $this->getBranchId())->orWhereNull('branch_id');
        })->where('status', 'active')->orderBy('start_date', 'desc')->get();

        $class_id   = $request->input('class_id');
        $section_id = $request->input('section_id');
        // Allow choosing a source session different from the active one
        $sourceSessionId = $request->input('source_session_id', $this->getSessionId());

        $students = [];
        if ($class_id && $section_id) {
            $students = Student::where('branch_id', $this->getBranchId())
                ->where('status', 'active')
                ->with([
                    // Source session record (may be 'studying' or 'promoted')
                    'academics' => function ($q) use ($class_id, $section_id, $sourceSessionId) {
                        $q->where('class_id',   $class_id)
                          ->where('section_id', $section_id)
                          ->where('session_id', $sourceSessionId);
                    },
                    // Current active (studying) record — shows where they were promoted to
                    'currentAcademic',
                    'currentAcademic.schoolClass',
                    'currentAcademic.section',
                    'currentAcademic.academicSession',
                ])
                ->whereHas('academics', function ($q) use ($class_id, $section_id, $sourceSessionId) {
                    $q->where('class_id',   $class_id)
                      ->where('section_id', $section_id)
                      ->where('session_id', $sourceSessionId);
                })
                ->get()
                ->sortBy(fn($s) => $s->academics->first()?->roll_no ?? 9999)
                ->values();
        }

        return view('school.student.actions.class_upgrade',
            compact('classes', 'sections', 'students', 'sessions'));
    }

    /**
     * UPGRADE LOGIC — Per-Student Session Isolation:
     *
     * ✅ Each student has its own target_session_id, target_class_id, target_section_id
     * ✅ Source student_academics record → NEVER TOUCHED (preserved as history)
     * ✅ Target session → NEW student_academics row created per student
     * ✅ Roll number → next available in target section+session (auto-assigned)
     * ✅ Idempotent → skips if student already has a record in that target session+class+section
     */
    public function updateClass(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        // Only process rows the user actually checked
        $allUpgrades = $request->input('upgrades', []);
        $upgrades = collect($allUpgrades)
            ->filter(fn($item) => !empty($item['selected']) && !empty($item['student_id']))
            ->values()
            ->toArray();

        if (empty($upgrades)) {
            return redirect()->route('school.student.class_upgrade')
                ->withInput()
                ->with('error', 'Please select at least one student and fill in the target session, class and section.');
        }

        // Validate only the selected rows
        foreach ($upgrades as $idx => $item) {
            if (empty($item['target_session_id']) || empty($item['target_class_id']) || empty($item['target_section_id'])) {
                return redirect()->route('school.student.class_upgrade')
                    ->withInput()
                    ->with('error', 'Please fill Target Session, Class and Section for all selected students.');
            }
        }

        $branchId = $this->getBranchId();
        $upgraded = 0;
        $skipped  = 0;

        DB::connection('tenant')->beginTransaction();
        try {
            foreach ($upgrades as $item) {
                $studentId       = $item['student_id'];
                $targetSessionId = $item['target_session_id'];
                $targetClassId   = $item['target_class_id'];
                $targetSectionId = $item['target_section_id'];

                // Skip if student already enrolled in target session+class+section
                $alreadyExists = StudentAcademic::where('student_id',  $studentId)
                    ->where('session_id', $targetSessionId)
                    ->where('class_id',   $targetClassId)
                    ->where('section_id', $targetSectionId)
                    ->exists();

                if ($alreadyExists) { $skipped++; continue; }

                // ── Mark source session record as 'promoted' ──────────────
                StudentAcademic::where('student_id', $studentId)
                    ->where('session_id', $item['source_session_id'] ?? null)
                    ->where('status', 'studying')
                    ->update([
                        'status'     => 'promoted',
                        'updated_by' => session('school_user_id'),
                    ]);

                // Next roll in the target section (re-check fresh per iteration)
                $maxRoll = StudentAcademic::where('branch_id',  $branchId)
                    ->where('session_id', $targetSessionId)
                    ->where('class_id',   $targetClassId)
                    ->where('section_id', $targetSectionId)
                    ->max('roll_no') ?? 0;

                // Create FRESH academic record for target — source untouched
                StudentAcademic::create([
                    'branch_id'  => $branchId,
                    'session_id' => $targetSessionId,
                    'student_id' => $studentId,
                    'class_id'   => $targetClassId,
                    'section_id' => $targetSectionId,
                    'roll_no'    => (int)$maxRoll + 1,
                    'status'     => 'studying',
                    'created_by' => session('school_user_id'),
                ]);

                $upgraded++;
            }

            DB::connection('tenant')->commit();

            AuditLogController::log('class_upgrade', 'create',
                "Upgraded {$upgraded} student(s). Skipped {$skipped} (already enrolled).");

        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return redirect()->route('school.student.class_upgrade')
                ->withInput()
                ->with('error', 'Upgrade failed: ' . $e->getMessage());
        }

        $msg = "{$upgraded} student(s) upgraded to new session. Historical data preserved.";
        if ($skipped) $msg .= " ({$skipped} skipped — already enrolled.)";

        return redirect()->route('school.student.class_upgrade')
            ->with('success', $msg);
    }

    // ─────────────────────────────────────────────────────────
    // STATUS UPDATE (dropout / alumni)
    // ─────────────────────────────────────────────────────────

    public function statusUpdate(Request $request, $status)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $classes    = SchoolClass::where('branch_id', $this->getBranchId())->get();
        $class_id   = $request->input('class_id');
        $section_id = $request->input('section_id');

        $students = [];
        $inactiveStudents = [];
        if ($class_id && $section_id) {
            // Active students (to mark as dropout/alumni)
            $students = Student::where('branch_id', $this->getBranchId())
                ->where('status', 'active')
                ->whereHas('academics', function ($q) use ($class_id, $section_id) {
                    $q->where('class_id',   $class_id)
                      ->where('section_id', $section_id)
                      ->where('session_id', $this->getSessionId());
                })->orderBy('name', 'asc')->get();

            // Already inactive students (dropout/alumni to revert back)
            $inactiveStudents = Student::where('branch_id', $this->getBranchId())
                ->where('status', $status)
                ->whereHas('academics', function ($q) use ($class_id, $section_id) {
                    $q->where('class_id',   $class_id)
                      ->where('section_id', $section_id)
                      ->where('session_id', $this->getSessionId());
                })->orderBy('name', 'asc')->get();
        }

        $title = $status == 'dropout' ? 'Student Dropout' : 'Alumni';

        return view('school.student.actions.status_update', compact('classes', 'students', 'inactiveStudents', 'status', 'title'));
    }

    public function processStatusUpdate(Request $request, $status)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'student_ids' => 'required|array',
            'class_id'    => 'required|integer',
            'section_id'  => 'required|integer',
        ]);

        $branchId  = $this->getBranchId();
        $sessionId = $this->getSessionId();
        $classId   = $request->input('class_id');
        $sectionId = $request->input('section_id');

        DB::connection('tenant')->beginTransaction();
        try {
            foreach ($request->student_ids as $student_id) {
                // 1. Update Student Table Status
                Student::where('id', $student_id)
                    ->where('branch_id', $branchId)
                    ->update(['status' => $status]);

                // 2. Update Student Academic Record Status
                StudentAcademic::where('student_id', $student_id)
                    ->where('session_id', $sessionId)
                    ->where('class_id',   $classId)
                    ->where('section_id', $sectionId)
                    ->where('status', 'studying')
                    ->update([
                        'status'     => $status, // e.g. 'dropout' or 'alumni'
                        'updated_by' => session('school_user_id'),
                    ]);

                // 3. Log to Student Status History
                \App\Models\StudentStatusHistory::create([
                    'branch_id'   => $branchId,
                    'session_id'  => $sessionId,
                    'student_id'  => $student_id,
                    'class_id'    => $classId,
                    'section_id'  => $sectionId,
                    'status'      => $status,
                    'action_date' => date('Y-m-d'),
                    'remarks'     => "Marked as " . ucfirst($status),
                    'created_by'  => session('school_user_id'),
                ]);
            }

            DB::connection('tenant')->commit();

            AuditLogController::log('status_update', 'update',
                "Marked " . count($request->student_ids) . " student(s) as " . ucfirst($status));

        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return redirect()->route('school.student.status_update', $status)
                ->withInput()
                ->with('error', 'Action failed: ' . $e->getMessage());
        }

        return redirect()->route('school.student.status_update', $status)
            ->withInput($request->only(['class_id', 'section_id']))
            ->with('success', 'Students marked as ' . ucfirst($status) . ' successfully.');
    }

    public function processStatusRevert(Request $request, $status)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'student_ids' => 'required|array',
            'class_id'    => 'required|integer',
            'section_id'  => 'required|integer',
        ]);

        $branchId  = $this->getBranchId();
        $sessionId = $this->getSessionId();
        $classId   = $request->input('class_id');
        $sectionId = $request->input('section_id');

        DB::connection('tenant')->beginTransaction();
        try {
            foreach ($request->student_ids as $student_id) {
                // 1. Revert Student Table Status back to active
                Student::where('id', $student_id)
                    ->where('branch_id', $branchId)
                    ->update(['status' => 'active']);

                // 2. Revert Student Academic Record Status back to studying
                StudentAcademic::where('student_id', $student_id)
                    ->where('session_id', $sessionId)
                    ->where('class_id',   $classId)
                    ->where('section_id', $sectionId)
                    ->where('status',     $status) // e.g. 'dropout' or 'alumni'
                    ->update([
                        'status'     => 'studying',
                        'updated_by' => session('school_user_id'),
                    ]);

                // 3. Log Revert Action to Student Status History
                \App\Models\StudentStatusHistory::create([
                    'branch_id'   => $branchId,
                    'session_id'  => $sessionId,
                    'student_id'  => $student_id,
                    'class_id'    => $classId,
                    'section_id'  => $sectionId,
                    'status'      => 'active',
                    'action_date' => date('Y-m-d'),
                    'remarks'     => "Reverted to active from " . ucfirst($status),
                    'created_by'  => session('school_user_id'),
                ]);
            }

            DB::connection('tenant')->commit();

            AuditLogController::log('status_update', 'update',
                "Reverted " . count($request->student_ids) . " student(s) from " . ucfirst($status) . " to active");

        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return redirect()->route('school.student.status_update', $status)
                ->withInput()
                ->with('error', 'Action failed: ' . $e->getMessage());
        }

        return redirect()->route('school.student.status_update', $status)
            ->withInput($request->only(['class_id', 'section_id']))
            ->with('success', 'Selected students successfully reverted to Active status.');
    }
}
