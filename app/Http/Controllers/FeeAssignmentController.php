<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FeeAssignment;
use App\Models\FeeStructure;
use App\Models\FeeGroup;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\AcademicSession;

class FeeAssignmentController extends Controller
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

    private function checkAuth()
    {
        return session()->has('school_user_logged_in');
    }

    public function index(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        
        $branchId = $this->getBranchId();
        
        $classes = SchoolClass::where('branch_id', $branchId)->get();
        $sections = Section::where('branch_id', $branchId)->get();
        
        // Let user select Fee Structure they want to assign
        $feeStructures = FeeStructure::with(['feeGroup', 'schoolClass', 'feeTypes'])
            ->where('branch_id', $branchId)
            ->where('status', 'active')
            ->get();

        $students = [];
        $selectedClass = $request->input('class_id');
        $selectedSection = $request->input('section_id');
        $selectedStructureId = $request->input('fee_structure_id');

        if ($selectedClass && $selectedStructureId) {
            $query = Student::with(['currentAcademic.schoolClass', 'currentAcademic.section', 'family'])
                ->where('branch_id', $branchId)
                ->where('status', 'active')
                ->whereHas('currentAcademic', function($q) use ($selectedClass, $selectedSection) {
                    $q->where('class_id', $selectedClass);
                    if ($selectedSection) {
                        $q->where('section_id', $selectedSection);
                    }
                });
                
            // Eager load existing assignments for this fee structure to pre-check boxes
            $query->with(['feeAssignments' => function($q) use ($selectedStructureId) {
                $q->where('fee_structure_id', $selectedStructureId);
            }]);
            
            $students = $query->get();
        }

        return view('school.fees.fee_assignments', compact(
            'classes', 
            'sections', 
            'feeStructures', 
            'students', 
            'selectedClass', 
            'selectedSection', 
            'selectedStructureId'
        ));
    }

    public function store(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        
        $request->validate([
            'fee_structure_id' => 'required|exists:fee_structures,id',
            'students' => 'required|array',
            'start_month' => 'required|integer|min:1|max:12',
            'end_month' => 'required|integer|min:1|max:12',
        ]);

        $branchId = $this->getBranchId();
        $structureId = $request->fee_structure_id;
        $startMonth = $request->start_month;
        $endMonth = $request->end_month;
        
        // The list of student IDs that the user WANTS to have this assignment
        $studentIds = $request->students;
        
        // Optionally, if we passed all student IDs visible on the page, we could un-assign unchecked ones.
        // But for simplicity, let's just assign or update the checked ones.
        
        foreach ($studentIds as $studentId) {
            FeeAssignment::updateOrCreate([
                'branch_id' => $branchId,
                'student_id' => $studentId,
                'fee_structure_id' => $structureId,
            ], [
                'start_month' => $startMonth,
                'end_month' => $endMonth,
                'effective_date' => now(), // Or from request if we allow it
            ]);
        }

        return redirect()->back()->with('success', count($studentIds) . ' student(s) successfully assigned to the Fee Structure.');
    }
    
    // Optional: Delete an assignment if needed
    public function destroy($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        
        $assignment = FeeAssignment::where('branch_id', $this->getBranchId())->findOrFail($id);
        $assignment->delete();

        return redirect()->back()->with('success', 'Fee assignment removed successfully.');
    }
}
