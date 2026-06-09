<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\House;
use App\Models\Period;
use App\Models\ClassTeacher;
use App\Models\SubjectAssignment;
use App\Models\Timetable;
use App\Models\User;

class AcademicController extends Controller
{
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

    private function checkAuth()
    {
        return session()->has('school_user_logged_in');
    }


    public function classes()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $classes = SchoolClass::where('branch_id', $this->getBranchId())->latest()->get();
        
        return view('school.academic.classes.index', compact('classes'));
    }

    public function storeSchoolClass(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['name' => 'required', 'code' => 'required']);
        
        SchoolClass::create([
            'branch_id' => $this->getBranchId(),
            'session_id' => $this->getSessionId(),
            'name' => $request->name,
            'code' => $request->code,
            'created_by' => session('school_user_id'),
        ]);
        AuditLogController::log('class', 'create', 'Added new class: ' . $request->name);
        return back()->with('success', 'SchoolClass created successfully.');
    }

    public function updateSchoolClass(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['name' => 'required', 'code' => 'required']);
        
        $class = SchoolClass::findOrFail($id);
        $class->update([
            'name' => $request->name,
            'code' => $request->code,
            'updated_by' => session('school_user_id'),
        ]);
        AuditLogController::log('class', 'update', 'Updated class: ' . $class->id);
        return back()->with('success', 'SchoolClass updated successfully.');
    }

    public function deleteSchoolClass($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $class = SchoolClass::findOrFail($id);
        $class->delete();
        AuditLogController::log('class', 'delete', 'Deleted class: ' . $id);
        return back()->with('success', 'SchoolClass deleted successfully.');
    }

    public function sections()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $sections = Section::where('branch_id', $this->getBranchId())->latest()->get();
        $classes = SchoolClass::where('branch_id', $this->getBranchId())->get();
        return view('school.academic.sections.index', compact('sections', 'classes'));
    }

    public function storeSection(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['name' => 'required', 'class_id' => 'required']);
        
        Section::create([
            'branch_id' => $this->getBranchId(),
            'session_id' => $this->getSessionId(),
            'name' => $request->name, 'class_id' => $request->class_id,
            'created_by' => session('school_user_id'),
        ]);
        AuditLogController::log('section', 'create', 'Added new section: ' . $request->name);
        return back()->with('success', 'Section created successfully.');
    }

    public function updateSection(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['name' => 'required', 'class_id' => 'required']);
        
        $section = Section::findOrFail($id);
        $section->update([
            'name' => $request->name, 'class_id' => $request->class_id,
            'updated_by' => session('school_user_id'),
        ]);
        AuditLogController::log('section', 'update', 'Updated section: ' . $section->id);
        return back()->with('success', 'Section updated successfully.');
    }

    public function deleteSection($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $section = Section::findOrFail($id);
        $section->delete();
        AuditLogController::log('section', 'delete', 'Deleted section: ' . $id);
        return back()->with('success', 'Section deleted successfully.');
    }

    public function subjects()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $subjects = Subject::where('branch_id', $this->getBranchId())->latest()->get();
        
        return view('school.academic.subjects.index', compact('subjects'));
    }

    public function storeSubject(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['name' => 'required']);
        
        Subject::create([
            'branch_id' => $this->getBranchId(),
            'session_id' => $this->getSessionId(),
            'name' => $request->name, 'code' => $request->code,
            'created_by' => session('school_user_id'),
        ]);
        AuditLogController::log('subject', 'create', 'Added new subject: ' . $request->name);
        return back()->with('success', 'Subject created successfully.');
    }

    public function updateSubject(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['name' => 'required']);
        
        $subject = Subject::findOrFail($id);
        $subject->update([
            'name' => $request->name, 'code' => $request->code,
            'updated_by' => session('school_user_id'),
        ]);
        AuditLogController::log('subject', 'update', 'Updated subject: ' . $subject->id);
        return back()->with('success', 'Subject updated successfully.');
    }

    public function deleteSubject($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $subject = Subject::findOrFail($id);
        $subject->delete();
        AuditLogController::log('subject', 'delete', 'Deleted subject: ' . $id);
        return back()->with('success', 'Subject deleted successfully.');
    }

    public function houses()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $houses = House::where('branch_id', $this->getBranchId())->latest()->get();
        
        return view('school.academic.houses.index', compact('houses'));
    }

    public function storeHouse(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['name' => 'required']);
        
        House::create([
            'branch_id' => $this->getBranchId(),
            'session_id' => $this->getSessionId(),
            'name' => $request->name, 'description' => $request->description,
            'created_by' => session('school_user_id'),
        ]);
        AuditLogController::log('house', 'create', 'Added new house: ' . $request->name);
        return back()->with('success', 'House created successfully.');
    }

    public function updateHouse(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['name' => 'required']);
        
        $house = House::findOrFail($id);
        $house->update([
            'name' => $request->name, 'description' => $request->description,
            'updated_by' => session('school_user_id'),
        ]);
        AuditLogController::log('house', 'update', 'Updated house: ' . $house->id);
        return back()->with('success', 'House updated successfully.');
    }

    public function deleteHouse($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $house = House::findOrFail($id);
        $house->delete();
        AuditLogController::log('house', 'delete', 'Deleted house: ' . $id);
        return back()->with('success', 'House deleted successfully.');
    }

    public function periods()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $periods = Period::where('branch_id', $this->getBranchId())->latest()->get();
        
        return view('school.academic.periods.index', compact('periods'));
    }

    public function storePeriod(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['name' => 'required', 'start_time' => 'required', 'end_time' => 'required']);
        
        Period::create([
            'branch_id' => $this->getBranchId(),
            'session_id' => $this->getSessionId(),
            'name' => $request->name, 'start_time' => $request->start_time, 'end_time' => $request->end_time,
            'created_by' => session('school_user_id'),
        ]);
        AuditLogController::log('period', 'create', 'Added new period: ' . $request->name);
        return back()->with('success', 'Period created successfully.');
    }

    public function updatePeriod(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['name' => 'required', 'start_time' => 'required', 'end_time' => 'required']);
        
        $period = Period::findOrFail($id);
        $period->update([
            'name' => $request->name, 'start_time' => $request->start_time, 'end_time' => $request->end_time,
            'updated_by' => session('school_user_id'),
        ]);
        AuditLogController::log('period', 'update', 'Updated period: ' . $period->id);
        return back()->with('success', 'Period updated successfully.');
    }

    public function deletePeriod($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $period = Period::findOrFail($id);
        $period->delete();
        AuditLogController::log('period', 'delete', 'Deleted period: ' . $id);
        return back()->with('success', 'Period deleted successfully.');
    }

    public function class_teachers()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $class_teachers = ClassTeacher::where('branch_id', $this->getBranchId())->latest()->get();
        $classes = SchoolClass::where('branch_id', $this->getBranchId())->get(); $sections = Section::where('branch_id', $this->getBranchId())->get(); 
        $teachers = User::where('branch_id', $this->getBranchId())->whereHas('role', function($q) {
            $q->where('name', 'like', '%teacher%')->orWhere('name', 'like', '%principal%');
        })->get();
        return view('school.academic.class_teachers.index', compact('class_teachers', 'classes', 'sections', 'teachers'));
    }

    public function storeClassTeacher(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['class_id' => 'required', 'section_id' => 'required', 'teacher_id' => 'required']);
        
        ClassTeacher::create([
            'branch_id' => $this->getBranchId(),
            'session_id' => $this->getSessionId(),
            'class_id' => $request->class_id, 'section_id' => $request->section_id, 'teacher_id' => $request->teacher_id,
            'created_by' => session('school_user_id'),
        ]);
        AuditLogController::log('classTeacher', 'create', 'Added new classTeacher: ' . $request->class_id);
        return back()->with('success', 'ClassTeacher created successfully.');
    }

    public function updateClassTeacher(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['class_id' => 'required', 'section_id' => 'required', 'teacher_id' => 'required']);
        
        $classTeacher = ClassTeacher::findOrFail($id);
        $classTeacher->update([
            'class_id' => $request->class_id, 'section_id' => $request->section_id, 'teacher_id' => $request->teacher_id,
            'updated_by' => session('school_user_id'),
        ]);
        AuditLogController::log('classTeacher', 'update', 'Updated classTeacher: ' . $classTeacher->id);
        return back()->with('success', 'ClassTeacher updated successfully.');
    }

    public function deleteClassTeacher($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $classTeacher = ClassTeacher::findOrFail($id);
        $classTeacher->delete();
        AuditLogController::log('classTeacher', 'delete', 'Deleted classTeacher: ' . $id);
        return back()->with('success', 'ClassTeacher deleted successfully.');
    }

    public function subject_assignments()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $subject_assignments = SubjectAssignment::where('branch_id', $this->getBranchId())
            ->get()
            ->groupBy('class_id');
        $classes = SchoolClass::where('branch_id', $this->getBranchId())->get(); 
        $subjects = Subject::where('branch_id', $this->getBranchId())->get();
        return view('school.academic.subject_assignments.index', compact('subject_assignments', 'classes', 'subjects'));
    }

    public function storeSubjectAssignment(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['class_id' => 'required', 'subject_id' => 'required|array']);
        
        foreach($request->subject_id as $subject_id) {
            SubjectAssignment::firstOrCreate([
                'branch_id' => $this->getBranchId(),
                'session_id' => $this->getSessionId(),
                'class_id' => $request->class_id, 
                'subject_id' => $subject_id,
            ], [
                'created_by' => session('school_user_id'),
            ]);
        }
        AuditLogController::log('subjectAssignment', 'create', 'Added/updated subjectAssignments for class: ' . $request->class_id);
        return back()->with('success', 'SubjectAssignments processed successfully.');
    }

    public function updateSubjectAssignment(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['class_id' => 'required', 'subject_id' => 'required|array']);
        
        $old_class_id = $id;
        
        // Delete all old records for this specific class
        SubjectAssignment::where('branch_id', $this->getBranchId())
            ->where('class_id', $old_class_id)
            ->delete();
        
        // Also if the class_id changed, delete old class_id records
        if ($old_class_id != $request->class_id) {
            SubjectAssignment::where('branch_id', $this->getBranchId())
                ->where('class_id', $old_class_id)
                ->delete();
        }
        
        // Add new subjects
        foreach($request->subject_id as $subject_id) {
            SubjectAssignment::firstOrCreate([
                'branch_id' => $this->getBranchId(),
                'session_id' => $this->getSessionId(),
                'class_id' => $request->class_id, 
                'subject_id' => $subject_id,
            ], [
                'created_by' => session('school_user_id'),
            ]);
        }

        AuditLogController::log('subjectAssignment', 'update', 'Updated subjectAssignments for class: ' . $request->class_id);
        return back()->with('success', 'SubjectAssignments updated successfully.');
    }

    public function deleteSubjectAssignment($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        SubjectAssignment::where('branch_id', $this->getBranchId())
            ->where('class_id', $id)
            ->delete();
        AuditLogController::log('subjectAssignment', 'delete', 'Deleted subjectAssignments for class: ' . $id);
        return back()->with('success', 'SubjectAssignments deleted successfully.');
    }

    public function timetables()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $timetables = Timetable::where('branch_id', $this->getBranchId())->latest()->get();
        $classes = SchoolClass::where('branch_id', $this->getBranchId())->get(); $sections = Section::where('branch_id', $this->getBranchId())->get(); $subjects = Subject::where('branch_id', $this->getBranchId())->get(); 
        $teachers = User::where('branch_id', $this->getBranchId())->whereHas('role', function($q) {
            $q->where('name', 'like', '%teacher%')->orWhere('name', 'like', '%principal%');
        })->get();
        $periods = Period::where('branch_id', $this->getBranchId())->get();
        return view('school.academic.timetables.index', compact('timetables', 'classes', 'sections', 'subjects', 'teachers', 'periods'));
    }

    public function storeTimetable(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['class_id' => 'required', 'section_id' => 'required', 'period_id' => 'required', 'day_of_week' => 'required']);
        
        Timetable::create([
            'branch_id' => $this->getBranchId(),
            'session_id' => $this->getSessionId(),
            'class_id' => $request->class_id, 'section_id' => $request->section_id, 'subject_id' => $request->subject_id, 'teacher_id' => $request->teacher_id, 'period_id' => $request->period_id, 'day_of_week' => $request->day_of_week, 'room_no' => $request->room_no,
            'created_by' => session('school_user_id'),
        ]);
        AuditLogController::log('timetable', 'create', 'Added new timetable: ' . $request->period_id);
        return back()->with('success', 'Timetable created successfully.');
    }

    public function updateTimetable(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $request->validate(['class_id' => 'required', 'section_id' => 'required', 'period_id' => 'required', 'day_of_week' => 'required']);
        
        $timetable = Timetable::findOrFail($id);
        $timetable->update([
            'class_id' => $request->class_id, 'section_id' => $request->section_id, 'subject_id' => $request->subject_id, 'teacher_id' => $request->teacher_id, 'period_id' => $request->period_id, 'day_of_week' => $request->day_of_week, 'room_no' => $request->room_no,
            'updated_by' => session('school_user_id'),
        ]);
        AuditLogController::log('timetable', 'update', 'Updated timetable: ' . $timetable->id);
        return back()->with('success', 'Timetable updated successfully.');
    }

    public function deleteTimetable($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $timetable = Timetable::findOrFail($id);
        $timetable->delete();
        AuditLogController::log('timetable', 'delete', 'Deleted timetable: ' . $id);
        return back()->with('success', 'Timetable deleted successfully.');
    }
}
