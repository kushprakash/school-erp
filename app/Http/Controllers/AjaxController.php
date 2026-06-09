<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Religion;
use App\Models\Caste;
use App\Models\Occupation;

class AjaxController extends Controller
{
    private function getBranchId() {
        return session('school_user_branch_id');
    }

    public function getCastes(Request $request)
    {
        $castes = Caste::where('branch_id', $this->getBranchId())
            ->where('religion_id', $request->religion_id)
            ->get();
        return response()->json($castes);
    }

    public function getSections(Request $request)
    {
        $sections = \App\Models\Section::where('branch_id', $this->getBranchId())
            ->where('class_id', $request->class_id)
            ->get();
        return response()->json($sections);
    }

    public function storeReligion(Request $request)
    {
        $request->validate(['name' => 'required|string']);
        $religion = Religion::firstOrCreate([
            'branch_id' => $this->getBranchId(),
            'name' => $request->name
        ]);
        return response()->json(['success' => true, 'data' => $religion]);
    }

    public function storeCaste(Request $request)
    {
        $request->validate(['name' => 'required|string', 'religion_id' => 'required|integer']);
        $caste = Caste::firstOrCreate([
            'branch_id' => $this->getBranchId(),
            'religion_id' => $request->religion_id,
            'name' => $request->name
        ]);
        return response()->json(['success' => true, 'data' => $caste]);
    }

    public function storeOccupation(Request $request)
    {
        $request->validate(['name' => 'required|string']);
        $occ = Occupation::firstOrCreate([
            'branch_id' => $this->getBranchId(),
            'name' => $request->name
        ]);
        return response()->json(['success' => true, 'data' => $occ]);
    }

    public function fetchFamily(Request $request)
    {
        $query = $request->get('query');
        if (!$query) {
            return response()->json(['success' => false, 'message' => 'Query is required.']);
        }

        // Search by Family ID or Student Admission No
        $family = \App\Models\Family::where('branch_id', $this->getBranchId())
            ->where(function($q) use ($query) {
                $q->where('id', $query)
                  ->orWhereHas('students', function($sq) use ($query) {
                      $sq->where('admission_no', $query);
                  });
            })->first();

        if ($family) {
            return response()->json(['success' => true, 'data' => $family]);
        }

        return response()->json(['success' => false, 'message' => 'Family not found.']);
    }

    public function getNextRollNo(Request $request)
    {
        $classId   = $request->get('class_id');
        $sectionId = $request->get('section_id');
        // Allow caller to pass a specific session_id; fall back to active session
        $sessionId = $request->get('session_id', session('school_academic_session_id'));

        if (!$classId || !$sectionId) {
            return response()->json(['success' => false, 'message' => 'Class and Section are required.']);
        }

        $maxRoll = \App\Models\StudentAcademic::where('branch_id', $this->getBranchId())
            ->where('session_id', $sessionId)
            ->where('class_id', $classId)
            ->where('section_id', $sectionId)
            ->max('roll_no');

        $nextRoll = (int)$maxRoll + 1;

        return response()->json(['success' => true, 'data' => ['roll_no' => $nextRoll]]);
    }

    /**
     * Get a specific student's roll_no for a given session+class+section.
     * Returns their assigned roll if exists, else returns the next available roll.
     */
    public function getStudentRoll(Request $request)
    {
        $classId   = $request->get('class_id');
        $sectionId = $request->get('section_id');
        $studentId = $request->get('student_id');
        $sessionId = $request->get('session_id', session('school_academic_session_id'));

        if (!$classId || !$sectionId || !$studentId) {
            return response()->json(['success' => false, 'message' => 'Missing required params.']);
        }

        // Check if this student already has a record for this session+class+section
        $academic = \App\Models\StudentAcademic::where('branch_id', $this->getBranchId())
            ->where('session_id', $sessionId)
            ->where('class_id',   $classId)
            ->where('section_id', $sectionId)
            ->where('student_id', $studentId)
            ->first();

        if ($academic && $academic->roll_no) {
            return response()->json([
                'success'   => true,
                'assigned'  => true,
                'data'      => ['roll_no' => $academic->roll_no],
            ]);
        }

        // Not assigned — return next available roll in that section
        $maxRoll = \App\Models\StudentAcademic::where('branch_id', $this->getBranchId())
            ->where('session_id', $sessionId)
            ->where('class_id',   $classId)
            ->where('section_id', $sectionId)
            ->max('roll_no');

        return response()->json([
            'success'  => true,
            'assigned' => false,
            'data'     => ['roll_no' => (int)$maxRoll + 1],
        ]);
    }
}
