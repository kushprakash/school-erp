<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\AcademicSession;
use App\Services\FeeCalculationService;

class DemandSlipController extends Controller
{
    protected $feeService;

    public function __construct(FeeCalculationService $feeService)
    {
        $this->feeService = $feeService;
    }

    protected function getBranchId()
    {
        return 1; // Assuming static for now or fetch from session
    }

    public function index(Request $request)
    {
        $branchId = $this->getBranchId();
        $classes = SchoolClass::where('branch_id', $branchId)->get();
        $sections = Section::where('branch_id', $branchId)->get();

        $students = [];
        $selectedClass = $request->input('class_id');
        $selectedSection = $request->input('section_id');

        if ($selectedClass) {
            $query = Student::with(['currentAcademic.schoolClass', 'currentAcademic.section'])
                ->where('branch_id', $branchId);
            
            if (!$request->has('include_dropped')) {
                $query->where('status', 'active');
            }

            $query->whereHas('currentAcademic', function($q) use ($selectedClass, $selectedSection) {
                $q->where('class_id', $selectedClass);
                if ($selectedSection) {
                    $q->where('section_id', $selectedSection);
                }
            });

            $students = $query->get();
        }

        return view('school.fees.demand_slip', compact(
            'classes', 'sections', 'students', 'selectedClass', 'selectedSection'
        ));
    }

    public function generate(Request $request)
    {
        $branchId = $this->getBranchId();
        $studentIds = $request->input('students', []);
        
        $session = AcademicSession::where('branch_id', $branchId)->where('is_current', 1)->first();
        if (!$session) {
            return back()->with('error', 'No active academic session found.');
        }

        $slips = [];
        foreach ($studentIds as $studentId) {
            $slipData = $this->feeService->calculateStudentDue($studentId, $session->id);
            if (!empty($slipData['demand_slip'])) {
                $slips[] = $slipData;
            }
        }

        return view('school.fees.demand_slip_print', compact('slips', 'session'));
    }
}
