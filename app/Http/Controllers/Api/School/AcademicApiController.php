<?php

namespace App\Http\Controllers\Api\School;

use App\Http\Controllers\AuditLogController;
use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\Branch;
use App\Models\ClassTeacher;
use App\Models\House;
use App\Models\Period;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\SubjectAssignment;
use App\Models\Timetable;
use App\Models\User;
use Illuminate\Http\Request;

class AcademicApiController extends Controller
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

    protected function getTeachers()
    {
        return User::where('branch_id', $this->branchId())
            ->whereHas('role', function ($q) {
                $q->where('name', 'like', '%teacher%')->orWhere('name', 'like', '%principal%');
            })
            ->get(['id', 'name', 'email']);
    }

    public function classes()
    {
        $this->ensureAuth();
        return response()->json(['items' => SchoolClass::where('branch_id', $this->branchId())->latest('id')->get()]);
    }

    public function storeClass(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['name' => 'required|string', 'code' => 'required|string']);
        $item = SchoolClass::create([
            'branch_id' => $this->branchId(),
            'session_id' => $this->sessionId(),
            'name' => $request->name,
            'code' => $request->code,
            'created_by' => session('school_user_id'),
        ]);
        AuditLogController::log('class', 'create', 'Added new class: ' . $request->name);
        return response()->json(['message' => 'Class created successfully.', 'item' => $item], 201);
    }

    public function updateClass(Request $request, int $id)
    {
        $this->ensureAuth();
        $request->validate(['name' => 'required|string', 'code' => 'required|string']);
        $item = SchoolClass::findOrFail($id);
        $item->update(['name' => $request->name, 'code' => $request->code, 'updated_by' => session('school_user_id')]);
        return response()->json(['message' => 'Class updated successfully.', 'item' => $item]);
    }

    public function destroyClass(int $id)
    {
        $this->ensureAuth();
        SchoolClass::findOrFail($id)->delete();
        return response()->json(['message' => 'Class deleted successfully.']);
    }

    public function sections(Request $request)
    {
        $this->ensureAuth();
        $q = Section::where('branch_id', $this->branchId())->with('schoolClass');
        if ($request->query('class_id')) {
            $q->where('class_id', $request->query('class_id'));
        }
        return response()->json([
            'items' => $q->latest('id')->get(),
            'classes' => SchoolClass::where('branch_id', $this->branchId())->get(['id', 'name', 'code']),
        ]);
    }

    public function storeSection(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['name' => 'required|string', 'class_id' => 'required|integer']);
        $item = Section::create([
            'branch_id' => $this->branchId(),
            'session_id' => $this->sessionId(),
            'name' => $request->name,
            'class_id' => $request->class_id,
            'created_by' => session('school_user_id'),
        ]);
        return response()->json(['message' => 'Section created successfully.', 'item' => $item->load('schoolClass')], 201);
    }

    public function updateSection(Request $request, int $id)
    {
        $this->ensureAuth();
        $request->validate(['name' => 'required|string', 'class_id' => 'required|integer']);
        $item = Section::findOrFail($id);
        $item->update(['name' => $request->name, 'class_id' => $request->class_id, 'updated_by' => session('school_user_id')]);
        return response()->json(['message' => 'Section updated successfully.', 'item' => $item->load('schoolClass')]);
    }

    public function destroySection(int $id)
    {
        $this->ensureAuth();
        Section::findOrFail($id)->delete();
        return response()->json(['message' => 'Section deleted successfully.']);
    }

    public function subjects()
    {
        $this->ensureAuth();
        return response()->json(['items' => Subject::where('branch_id', $this->branchId())->latest('id')->get()]);
    }

    public function storeSubject(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['name' => 'required|string']);
        $item = Subject::create([
            'branch_id' => $this->branchId(),
            'session_id' => $this->sessionId(),
            'name' => $request->name,
            'code' => $request->code,
            'created_by' => session('school_user_id'),
        ]);
        return response()->json(['message' => 'Subject created successfully.', 'item' => $item], 201);
    }

    public function updateSubject(Request $request, int $id)
    {
        $this->ensureAuth();
        $request->validate(['name' => 'required|string']);
        $item = Subject::findOrFail($id);
        $item->update(['name' => $request->name, 'code' => $request->code, 'updated_by' => session('school_user_id')]);
        return response()->json(['message' => 'Subject updated successfully.', 'item' => $item]);
    }

    public function destroySubject(int $id)
    {
        $this->ensureAuth();
        Subject::findOrFail($id)->delete();
        return response()->json(['message' => 'Subject deleted successfully.']);
    }

    public function houses()
    {
        $this->ensureAuth();
        return response()->json(['items' => House::where('branch_id', $this->branchId())->latest('id')->get()]);
    }

    public function storeHouse(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['name' => 'required|string']);
        $item = House::create([
            'branch_id' => $this->branchId(),
            'session_id' => $this->sessionId(),
            'name' => $request->name,
            'description' => $request->description,
            'created_by' => session('school_user_id'),
        ]);
        return response()->json(['message' => 'House created successfully.', 'item' => $item], 201);
    }

    public function updateHouse(Request $request, int $id)
    {
        $this->ensureAuth();
        $request->validate(['name' => 'required|string']);
        $item = House::findOrFail($id);
        $item->update(['name' => $request->name, 'description' => $request->description, 'updated_by' => session('school_user_id')]);
        return response()->json(['message' => 'House updated successfully.', 'item' => $item]);
    }

    public function destroyHouse(int $id)
    {
        $this->ensureAuth();
        House::findOrFail($id)->delete();
        return response()->json(['message' => 'House deleted successfully.']);
    }

    public function periods()
    {
        $this->ensureAuth();
        return response()->json(['items' => Period::where('branch_id', $this->branchId())->latest('id')->get()]);
    }

    public function storePeriod(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['name' => 'required|string', 'start_time' => 'required', 'end_time' => 'required']);
        $item = Period::create([
            'branch_id' => $this->branchId(),
            'session_id' => $this->sessionId(),
            'name' => $request->name,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'created_by' => session('school_user_id'),
        ]);
        return response()->json(['message' => 'Period created successfully.', 'item' => $item], 201);
    }

    public function updatePeriod(Request $request, int $id)
    {
        $this->ensureAuth();
        $request->validate(['name' => 'required|string', 'start_time' => 'required', 'end_time' => 'required']);
        $item = Period::findOrFail($id);
        $item->update(['name' => $request->name, 'start_time' => $request->start_time, 'end_time' => $request->end_time, 'updated_by' => session('school_user_id')]);
        return response()->json(['message' => 'Period updated successfully.', 'item' => $item]);
    }

    public function destroyPeriod(int $id)
    {
        $this->ensureAuth();
        Period::findOrFail($id)->delete();
        return response()->json(['message' => 'Period deleted successfully.']);
    }

    public function classTeachers()
    {
        $this->ensureAuth();
        return response()->json([
            'items' => ClassTeacher::where('branch_id', $this->branchId())->with(['schoolClass', 'section', 'teacher'])->latest('id')->get(),
            'classes' => SchoolClass::where('branch_id', $this->branchId())->get(['id', 'name']),
            'sections' => Section::where('branch_id', $this->branchId())->get(['id', 'name', 'class_id']),
            'teachers' => $this->getTeachers(),
        ]);
    }

    public function storeClassTeacher(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['class_id' => 'required|integer', 'section_id' => 'required|integer', 'teacher_id' => 'required|integer']);
        $item = ClassTeacher::create([
            'branch_id' => $this->branchId(),
            'session_id' => $this->sessionId(),
            'class_id' => $request->class_id,
            'section_id' => $request->section_id,
            'teacher_id' => $request->teacher_id,
            'created_by' => session('school_user_id'),
        ]);
        return response()->json(['message' => 'Class Teacher assigned successfully.', 'item' => $item->load(['schoolClass', 'section', 'teacher'])], 201);
    }

    public function updateClassTeacher(Request $request, int $id)
    {
        $this->ensureAuth();
        $request->validate(['class_id' => 'required|integer', 'section_id' => 'required|integer', 'teacher_id' => 'required|integer']);
        $item = ClassTeacher::findOrFail($id);
        $item->update([
            'class_id' => $request->class_id,
            'section_id' => $request->section_id,
            'teacher_id' => $request->teacher_id,
            'updated_by' => session('school_user_id'),
        ]);
        return response()->json(['message' => 'Class Teacher updated successfully.', 'item' => $item->load(['schoolClass', 'section', 'teacher'])]);
    }

    public function destroyClassTeacher(int $id)
    {
        $this->ensureAuth();
        ClassTeacher::findOrFail($id)->delete();
        return response()->json(['message' => 'Class Teacher removed successfully.']);
    }

    public function subjectAssignments()
    {
        $this->ensureAuth();
        $raw = SubjectAssignment::where('branch_id', $this->branchId())->with(['schoolClass', 'subject'])->get();
        $grouped = $raw->groupBy('class_id')->map(function ($rows, $classId) {
            return [
                'class_id' => (int) $classId,
                'class_name' => $rows->first()->schoolClass->name ?? "Class #{$classId}",
                'subject_ids' => $rows->pluck('subject_id')->values(),
                'subjects' => $rows->map(fn ($r) => $r->subject ? ['id' => $r->subject->id, 'name' => $r->subject->name] : null)->filter()->values(),
            ];
        })->values();

        return response()->json([
            'items' => $grouped,
            'classes' => SchoolClass::where('branch_id', $this->branchId())->get(['id', 'name']),
            'subjects' => Subject::where('branch_id', $this->branchId())->get(['id', 'name', 'code']),
        ]);
    }

    public function storeSubjectAssignment(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['class_id' => 'required|integer', 'subject_ids' => 'required|array']);
        SubjectAssignment::where('branch_id', $this->branchId())->where('class_id', $request->class_id)->delete();
        foreach ($request->subject_ids as $subjectId) {
            SubjectAssignment::firstOrCreate([
                'branch_id' => $this->branchId(),
                'session_id' => $this->sessionId(),
                'class_id' => $request->class_id,
                'subject_id' => $subjectId,
            ], [
                'created_by' => session('school_user_id'),
            ]);
        }
        return response()->json(['message' => 'Subject assignments saved successfully.']);
    }

    public function destroySubjectAssignment(int $classId)
    {
        $this->ensureAuth();
        SubjectAssignment::where('branch_id', $this->branchId())->where('class_id', $classId)->delete();
        return response()->json(['message' => 'Subject assignments deleted successfully.']);
    }

    public function timetables()
    {
        $this->ensureAuth();
        return response()->json([
            'items' => Timetable::where('branch_id', $this->branchId())
                ->with(['schoolClass', 'section', 'subject', 'teacher', 'period'])
                ->latest('id')
                ->get(),
            'classes' => SchoolClass::where('branch_id', $this->branchId())->get(['id', 'name']),
            'sections' => Section::where('branch_id', $this->branchId())->get(['id', 'name', 'class_id']),
            'subjects' => Subject::where('branch_id', $this->branchId())->get(['id', 'name']),
            'teachers' => $this->getTeachers(),
            'periods' => Period::where('branch_id', $this->branchId())->get(['id', 'name', 'start_time', 'end_time']),
        ]);
    }

    public function storeTimetable(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['class_id' => 'required|integer', 'section_id' => 'required|integer', 'period_id' => 'required|integer', 'day_of_week' => 'required|string']);
        $item = Timetable::create([
            'branch_id' => $this->branchId(),
            'session_id' => $this->sessionId(),
            'class_id' => $request->class_id,
            'section_id' => $request->section_id,
            'subject_id' => $request->subject_id ?: null,
            'teacher_id' => $request->teacher_id ?: null,
            'period_id' => $request->period_id,
            'day_of_week' => $request->day_of_week,
            'room_no' => $request->room_no,
            'created_by' => session('school_user_id'),
        ]);
        return response()->json(['message' => 'Timetable entry created successfully.', 'item' => $item], 201);
    }

    public function updateTimetable(Request $request, int $id)
    {
        $this->ensureAuth();
        $request->validate(['class_id' => 'required|integer', 'section_id' => 'required|integer', 'period_id' => 'required|integer', 'day_of_week' => 'required|string']);
        $item = Timetable::findOrFail($id);
        $item->update([
            'class_id' => $request->class_id,
            'section_id' => $request->section_id,
            'subject_id' => $request->subject_id ?: null,
            'teacher_id' => $request->teacher_id ?: null,
            'period_id' => $request->period_id,
            'day_of_week' => $request->day_of_week,
            'room_no' => $request->room_no,
            'updated_by' => session('school_user_id'),
        ]);
        return response()->json(['message' => 'Timetable entry updated successfully.', 'item' => $item]);
    }

    public function destroyTimetable(int $id)
    {
        $this->ensureAuth();
        Timetable::findOrFail($id)->delete();
        return response()->json(['message' => 'Timetable entry deleted successfully.']);
    }
}

