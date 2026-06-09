<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Exam;
use App\Models\ExamSubject;
use App\Models\ExamMark;
use App\Models\Grade;
use App\Models\Result;
use App\Models\ReportCard;
use App\Models\AdmitCardSetting;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Student;
use App\Models\StudentAcademic;
use App\Models\User;
use App\Models\Branch;
use App\Models\AcademicSession;
use App\Models\AnnualExamWeightage;
use App\Models\AnnualCertificate;
use App\Models\Family;
use Illuminate\Support\Facades\DB;

class ExamController extends Controller
{
    private function checkAuth()
    {
        return session()->has('school_user_logged_in');
    }

    private function getBranchId()
    {
        $branchId = session('school_user_branch_id');
        if (!$branchId) {
            $branch = Branch::first();
            return $branch ? $branch->id : 1;
        }
        return $branchId;
    }

    private function getSessionId()
    {
        $sessionId = session('school_academic_session_id');
        if (!$sessionId) {
            $session = AcademicSession::where('is_current', 1)->first() ?? AcademicSession::first();
            return $session ? $session->id : null;
        }
        return $sessionId;
    }

    // 1. Exam Setup
    public function setup()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        $exams = Exam::where('branch_id', $branchId)
            ->where('session_id', $sessionId)
            ->latest()
            ->get();

        return view('school.exams.setup', compact('exams'));
    }

    public function storeSetup(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'name' => 'required|string|max:255',
            'exam_date' => 'required|date',
        ]);

        $exam = Exam::create([
            'branch_id' => $this->getBranchId(),
            'session_id' => $this->getSessionId(),
            'name' => $request->name,
            'exam_date' => $request->exam_date,
            'status' => 'active',
            'created_by' => session('school_user_id'),
        ]);

        AuditLogController::log('exam', 'create', 'Created exam setup: ' . $exam->name);

        return redirect()->route('school.exams.setup')->with('success', 'Exam scheduled successfully.');
    }

    public function updateSetup(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'name' => 'required|string|max:255',
            'exam_date' => 'required|date',
            'status' => 'required|in:active,completed,cancelled',
        ]);

        $exam = Exam::findOrFail($id);
        $exam->update([
            'name' => $request->name,
            'exam_date' => $request->exam_date,
            'status' => $request->status,
            'updated_by' => session('school_user_id'),
        ]);

        AuditLogController::log('exam', 'update', 'Updated exam setup: ' . $exam->name);

        return redirect()->route('school.exams.setup')->with('success', 'Exam updated successfully.');
    }

    public function deleteSetup($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $exam = Exam::findOrFail($id);
        $name = $exam->name;
        $exam->delete();

        AuditLogController::log('exam', 'delete', 'Deleted exam setup: ' . $name);

        return redirect()->route('school.exams.setup')->with('success', 'Exam deleted successfully.');
    }

    // 2. Subject Setup
    public function subjectSetup()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        $exams = Exam::where('branch_id', $branchId)->where('session_id', $sessionId)->get();
        $classes = SchoolClass::where('branch_id', $branchId)->get();
        $subjects = Subject::where('branch_id', $branchId)->get();

        $examSubjects = ExamSubject::where('branch_id', $branchId)
            ->where('session_id', $sessionId)
            ->with(['exam', 'schoolClass', 'subject'])
            ->latest()
            ->get();

        return view('school.exams.subject_setup', compact('exams', 'classes', 'subjects', 'examSubjects'));
    }

    public function storeSubjectSetup(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'exam_id' => 'required|exists:tenant.exams,id',
            'class_id' => 'required|exists:tenant.classes,id',
            'subject_id' => 'required|exists:tenant.subjects,id',
            'max_marks' => 'required|numeric|min:0',
            'passing_marks' => 'required|numeric|min:0|lte:max_marks',
            'exam_date' => 'nullable|date',
            'start_time' => 'nullable',
            'end_time' => 'nullable',
        ]);

        $examSubject = ExamSubject::create([
            'branch_id' => $this->getBranchId(),
            'session_id' => $this->getSessionId(),
            'exam_id' => $request->exam_id,
            'class_id' => $request->class_id,
            'subject_id' => $request->subject_id,
            'max_marks' => $request->max_marks,
            'passing_marks' => $request->passing_marks,
            'exam_date' => $request->exam_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'created_by' => session('school_user_id'),
        ]);

        AuditLogController::log('exam_subject', 'create', 'Mapped subject ID ' . $request->subject_id . ' to Exam ID ' . $request->exam_id);

        return redirect()->route('school.exams.subject_setup')->with('success', 'Subject mapped to exam successfully.');
    }

    public function updateSubjectSetup(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'max_marks' => 'required|numeric|min:0',
            'passing_marks' => 'required|numeric|min:0|lte:max_marks',
            'exam_date' => 'nullable|date',
            'start_time' => 'nullable',
            'end_time' => 'nullable',
        ]);

        $examSubject = ExamSubject::findOrFail($id);
        $examSubject->update([
            'max_marks' => $request->max_marks,
            'passing_marks' => $request->passing_marks,
            'exam_date' => $request->exam_date,
            'start_time' => $request->start_time,
            'end_time' => $request->end_time,
            'updated_by' => session('school_user_id'),
        ]);

        AuditLogController::log('exam_subject', 'update', 'Updated subject map ID ' . $id);

        return redirect()->route('school.exams.subject_setup')->with('success', 'Subject mapping updated successfully.');
    }

    public function deleteSubjectSetup($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $examSubject = ExamSubject::findOrFail($id);
        $examSubject->delete();

        AuditLogController::log('exam_subject', 'delete', 'Deleted subject map ID ' . $id);

        return redirect()->route('school.exams.subject_setup')->with('success', 'Subject mapping deleted successfully.');
    }

    // 3. Marks Entry
    public function marksEntry(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        $exams = Exam::where('branch_id', $branchId)->where('session_id', $sessionId)->get();
        $classes = SchoolClass::where('branch_id', $branchId)->get();

        $examId = $request->input('exam_id');
        $classId = $request->input('class_id');
        $sectionId = $request->input('section_id');
        $subjectId = $request->input('subject_id');

        $sections = $classId 
            ? Section::where('branch_id', $branchId)->where('class_id', $classId)->get() 
            : collect();

        $subjects = [];
        $studentsList = [];
        $examSubject = null;

        if ($classId && $examId) {
            // Get subjects mapped to this exam for this class
            $subjects = Subject::whereIn('id', function($query) use ($examId, $classId) {
                $query->select('subject_id')
                    ->from('exam_subjects')
                    ->where('exam_id', $examId)
                    ->where('class_id', $classId);
            })->get();
        }

        if ($examId && $classId && $sectionId && $subjectId) {
            $examSubject = ExamSubject::where('exam_id', $examId)
                ->where('class_id', $classId)
                ->where('subject_id', $subjectId)
                ->first();

            if ($examSubject) {
                // Get students enrolled in this class and section
                $studentsList = Student::where('branch_id', $branchId)
                    ->where('status', 'active')
                    ->whereHas('academics', function ($q) use ($sessionId, $classId, $sectionId) {
                        $q->where('session_id', $sessionId)
                          ->where('class_id', $classId)
                          ->where('section_id', $sectionId);
                    })
                    ->with(['academics' => function ($q) use ($sessionId, $classId, $sectionId) {
                        $q->where('session_id', $sessionId)
                          ->where('class_id', $classId)
                          ->where('section_id', $sectionId);
                    }])
                    ->get();

                // Load existing marks
                $existingMarks = ExamMark::where('exam_id', $examId)
                    ->where('subject_id', $subjectId)
                    ->where('session_id', $sessionId)
                    ->get()
                    ->keyBy('student_id');

                foreach ($studentsList as $student) {
                    $student->marks_obtained = $existingMarks->has($student->id) ? $existingMarks->get($student->id)->marks_obtained : null;
                }
            }
        }

        return view('school.exams.marks_entry', compact(
            'exams', 'classes', 'sections', 'subjects', 'studentsList', 'examSubject',
            'examId', 'classId', 'sectionId', 'subjectId'
        ));
    }

    public function storeMarks(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'exam_id' => 'required|exists:tenant.exams,id',
            'subject_id' => 'required|exists:tenant.subjects,id',
            'marks' => 'required|array',
        ]);

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();
        $examId = $request->exam_id;
        $subjectId = $request->subject_id;

        DB::connection('tenant')->beginTransaction();
        try {
            foreach ($request->marks as $studentId => $markValue) {
                if ($markValue === null || $markValue === '') continue;

                ExamMark::updateOrCreate(
                    [
                        'branch_id' => $branchId,
                        'session_id' => $sessionId,
                        'exam_id' => $examId,
                        'subject_id' => $subjectId,
                        'student_id' => $studentId,
                    ],
                    [
                        'marks_obtained' => $markValue,
                        'created_by' => session('school_user_id'),
                        'updated_by' => session('school_user_id'),
                    ]
                );
            }

            DB::connection('tenant')->commit();
            AuditLogController::log('exam_marks', 'create', 'Entered marks for Exam ID: ' . $examId . ', Subject ID: ' . $subjectId);

            return back()->with('success', 'Marks saved successfully.');
        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return back()->with('error', 'Error saving marks: ' . $e->getMessage());
        }
    }

    // 4. Grade Setup
    public function gradeSetup()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        $grades = Grade::where('branch_id', $branchId)->get();

        // Seed CBSE grades by default if list is empty
        if ($grades->isEmpty()) {
            $defaultCbseGrades = [
                ['grade_name' => 'A1', 'min_mark' => 91.00, 'max_mark' => 100.00, 'grade_point' => 10.0, 'remarks' => 'Outstanding'],
                ['grade_name' => 'A2', 'min_mark' => 81.00, 'max_mark' => 90.99, 'grade_point' => 9.0, 'remarks' => 'Excellent'],
                ['grade_name' => 'B1', 'min_mark' => 71.00, 'max_mark' => 80.99, 'grade_point' => 8.0, 'remarks' => 'Very Good'],
                ['grade_name' => 'B2', 'min_mark' => 61.00, 'max_mark' => 70.99, 'grade_point' => 7.0, 'remarks' => 'Good'],
                ['grade_name' => 'C1', 'min_mark' => 51.00, 'max_mark' => 60.99, 'grade_point' => 6.0, 'remarks' => 'Above Average'],
                ['grade_name' => 'C2', 'min_mark' => 41.00, 'max_mark' => 50.99, 'grade_point' => 5.0, 'remarks' => 'Average'],
                ['grade_name' => 'D',  'min_mark' => 33.00, 'max_mark' => 40.99, 'grade_point' => 4.0, 'remarks' => 'Fair'],
                ['grade_name' => 'E',  'min_mark' => 0.00,  'max_mark' => 32.99, 'grade_point' => 0.0, 'remarks' => 'Essential Repeat'],
            ];

            foreach ($defaultCbseGrades as $g) {
                Grade::create([
                    'branch_id' => $branchId,
                    'session_id' => $sessionId,
                    'grade_name' => $g['grade_name'],
                    'min_mark' => $g['min_mark'],
                    'max_mark' => $g['max_mark'],
                    'grade_point' => $g['grade_point'],
                    'remarks' => $g['remarks'],
                    'created_by' => session('school_user_id'),
                ]);
            }
            $grades = Grade::where('branch_id', $branchId)->get();
        }

        return view('school.exams.grade_setup', compact('grades'));
    }

    public function storeGrade(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'grade_name' => 'required|string|max:50',
            'min_mark' => 'required|numeric|min:0',
            'max_mark' => 'required|numeric|min:0|gte:min_mark',
            'grade_point' => 'required|numeric|min:0',
            'remarks' => 'nullable|string',
        ]);

        Grade::create([
            'branch_id' => $this->getBranchId(),
            'session_id' => $this->getSessionId(),
            'grade_name' => $request->grade_name,
            'min_mark' => $request->min_mark,
            'max_mark' => $request->max_mark,
            'grade_point' => $request->grade_point,
            'remarks' => $request->remarks,
            'created_by' => session('school_user_id'),
        ]);

        AuditLogController::log('grade', 'create', 'Added new grade: ' . $request->grade_name);

        return redirect()->route('school.exams.grade_setup')->with('success', 'Grade created successfully.');
    }

    public function updateGrade(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'grade_name' => 'required|string|max:50',
            'min_mark' => 'required|numeric|min:0',
            'max_mark' => 'required|numeric|min:0|gte:min_mark',
            'grade_point' => 'required|numeric|min:0',
            'remarks' => 'nullable|string',
        ]);

        $grade = Grade::findOrFail($id);
        $grade->update([
            'grade_name' => $request->grade_name,
            'min_mark' => $request->min_mark,
            'max_mark' => $request->max_mark,
            'grade_point' => $request->grade_point,
            'remarks' => $request->remarks,
            'updated_by' => session('school_user_id'),
        ]);

        AuditLogController::log('grade', 'update', 'Updated grade: ' . $grade->grade_name);

        return redirect()->route('school.exams.grade_setup')->with('success', 'Grade updated successfully.');
    }

    public function deleteGrade($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $grade = Grade::findOrFail($id);
        $name = $grade->grade_name;
        $grade->delete();

        AuditLogController::log('grade', 'delete', 'Deleted grade: ' . $name);

        return redirect()->route('school.exams.grade_setup')->with('success', 'Grade deleted successfully.');
    }

    // 5. Result Generation
    public function resultGeneration(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        $exams = Exam::where('branch_id', $branchId)->where('session_id', $sessionId)->get();
        $classes = SchoolClass::where('branch_id', $branchId)->get();

        $examId = $request->input('exam_id');
        $classId = $request->input('class_id');
        $sectionId = $request->input('section_id');

        $sections = $classId 
            ? Section::where('branch_id', $branchId)->where('class_id', $classId)->get() 
            : collect();

        $results = [];
        if ($examId && $classId && $sectionId) {
            $results = Result::where('exam_id', $examId)
                ->where('class_id', $classId)
                ->where('section_id', $sectionId)
                ->where('session_id', $sessionId)
                ->with('student')
                ->get();
        }

        return view('school.exams.result_generation', compact('exams', 'classes', 'sections', 'results', 'examId', 'classId', 'sectionId'));
    }

    public function processResults(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'exam_id' => 'required|exists:tenant.exams,id',
            'class_id' => 'required|exists:tenant.classes,id',
            'section_id' => 'required|exists:tenant.sections,id',
        ]);

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();
        $examId = $request->exam_id;
        $classId = $request->class_id;
        $sectionId = $request->section_id;

        // Fetch exam subjects mapped
        $examSubjects = ExamSubject::where('exam_id', $examId)
            ->where('class_id', $classId)
            ->get();

        if ($examSubjects->isEmpty()) {
            return back()->with('error', 'No subjects mapped for this exam and class. Please map subjects first.');
        }

        // Fetch students
        $students = Student::where('branch_id', $branchId)
            ->where('status', 'active')
            ->whereHas('academics', function ($q) use ($sessionId, $classId, $sectionId) {
                $q->where('session_id', $sessionId)
                  ->where('class_id', $classId)
                  ->where('section_id', $sectionId);
            })
            ->get();

        if ($students->isEmpty()) {
            return back()->with('error', 'No active students found in this class section.');
        }

        // Load grade rules
        $gradeRules = Grade::where('branch_id', $branchId)->get();

        DB::connection('tenant')->beginTransaction();
        try {
            $processedData = [];

            foreach ($students as $student) {
                $totalMax = 0;
                $totalObtained = 0;
                $failedSubjectsCount = 0;

                foreach ($examSubjects as $sub) {
                    $totalMax += $sub->max_marks;

                    $obtained = ExamMark::where('exam_id', $examId)
                        ->where('subject_id', $sub->subject_id)
                        ->where('student_id', $student->id)
                        ->where('session_id', $sessionId)
                        ->value('marks_obtained') ?? 0.00;

                    $totalObtained += $obtained;

                    if ($obtained < $sub->passing_marks) {
                        $failedSubjectsCount++;
                    }
                }

                $percentage = $totalMax > 0 ? ($totalObtained / $totalMax) * 100 : 0;

                // Find matching grade
                $grade = 'E';
                foreach ($gradeRules as $rule) {
                    if ($percentage >= $rule->min_mark && $percentage <= $rule->max_mark) {
                        $grade = $rule->grade_name;
                        break;
                    }
                }

                $resultStatus = $failedSubjectsCount === 0 ? 'Pass' : ($failedSubjectsCount <= 2 ? 'Compartment' : 'Fail');

                $processedData[] = [
                    'student_id' => $student->id,
                    'total_max_marks' => $totalMax,
                    'total_obtained_marks' => $totalObtained,
                    'percentage' => $percentage,
                    'grade' => $grade,
                    'result_status' => $resultStatus,
                ];
            }

            // Calculate Rankings based on total_obtained_marks descending
            usort($processedData, function($a, $b) {
                return $b['total_obtained_marks'] <=> $a['total_obtained_marks'];
            });

            foreach ($processedData as $index => $data) {
                $rank = $index + 1;

                Result::updateOrCreate(
                    [
                        'branch_id' => $branchId,
                        'session_id' => $sessionId,
                        'student_id' => $data['student_id'],
                        'exam_id' => $examId,
                    ],
                    [
                        'class_id' => $classId,
                        'section_id' => $sectionId,
                        'total_max_marks' => $data['total_max_marks'],
                        'total_obtained_marks' => $data['total_obtained_marks'],
                        'percentage' => $data['percentage'],
                        'grade' => $data['grade'],
                        'result_status' => $data['result_status'],
                        'remarks' => 'Rank ' . $rank . ' with ' . round($data['percentage'], 2) . '%',
                        'created_by' => session('school_user_id'),
                        'updated_by' => session('school_user_id'),
                    ]
                );
            }

            DB::connection('tenant')->commit();
            AuditLogController::log('results', 'process', 'Generated results for Class ID: ' . $classId . ', Section ID: ' . $sectionId . ', Exam ID: ' . $examId);

            return back()->with('success', 'Results compiled and rankings generated successfully.');
        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return back()->with('error', 'Error generating results: ' . $e->getMessage());
        }
    }

    // 6. Report Card
    public function reportCard(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        $exams = Exam::where('branch_id', $branchId)->where('session_id', $sessionId)->get();
        $classes = SchoolClass::where('branch_id', $branchId)->get();

        $examId = $request->input('exam_id');
        $classId = $request->input('class_id');
        $sectionId = $request->input('section_id');

        $sections = $classId 
            ? Section::where('branch_id', $branchId)->where('class_id', $classId)->get() 
            : collect();

        $studentsList = [];

        if ($examId && $classId && $sectionId) {
            $studentsList = Student::where('branch_id', $branchId)
                ->where('status', 'active')
                ->whereHas('academics', function ($q) use ($sessionId, $classId, $sectionId) {
                    $q->where('session_id', $sessionId)
                      ->where('class_id', $classId)
                      ->where('section_id', $sectionId);
                })
                ->get();

            // Match with results and existing report cards details
            foreach ($studentsList as $student) {
                $student->result = Result::where('exam_id', $examId)
                    ->where('student_id', $student->id)
                    ->first();

                $student->report_card = ReportCard::where('exam_id', $examId)
                    ->where('student_id', $student->id)
                    ->first();
            }
        }

        return view('school.exams.report_card', compact('exams', 'classes', 'sections', 'studentsList', 'examId', 'classId', 'sectionId'));
    }

    public function storeReportCardSettings(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'exam_id' => 'required',
            'student_id' => 'required',
            'class_id' => 'required',
            'section_id' => 'required',
            'attendance_percentage' => 'nullable|numeric|min:0|max:100',
            'remarks' => 'nullable|string',
            'co_scholastic' => 'nullable|array',
        ]);

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        ReportCard::updateOrCreate(
            [
                'branch_id' => $branchId,
                'session_id' => $sessionId,
                'student_id' => $request->student_id,
                'exam_id' => $request->exam_id,
            ],
            [
                'class_id' => $request->class_id,
                'section_id' => $request->section_id,
                'report_card_no' => 'RC-' . $sessionId . '-' . $request->student_id . '-' . rand(100, 999),
                'issue_date' => now(),
                'attendance_percentage' => $request->attendance_percentage ?? 100.00,
                'co_scholastic_grades' => $request->co_scholastic ?? [],
                'teacher_remarks' => $request->remarks,
                'is_published' => true,
                'created_by' => session('school_user_id'),
                'updated_by' => session('school_user_id'),
            ]
        );

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Report card details updated successfully.'
            ]);
        }

        return back()->with('success', 'Report card details updated successfully.');
    }

    public function viewReportCard($studentId, Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $examId = $request->input('exam_id');
        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        $student = Student::with(['academics' => function($q) use ($sessionId) {
            $q->where('session_id', $sessionId)->with(['schoolClass', 'section']);
        }])->findOrFail($studentId);

        $exam = Exam::findOrFail($examId);

        $result = Result::where('exam_id', $examId)
            ->where('student_id', $studentId)
            ->first();

        $reportCardDetails = ReportCard::where('exam_id', $examId)
            ->where('student_id', $studentId)
            ->first();

        // Load subjects mapped to exam
        $examSubjects = ExamSubject::where('exam_id', $examId)
            ->where('class_id', $student->academics->first()->class_id ?? 0)
            ->with('subject')
            ->get();

        // Get actual grades obtained per subject
        $subjectGrades = [];
        $gradeRules = Grade::where('branch_id', $branchId)->get();

        foreach ($examSubjects as $es) {
            $obtained = ExamMark::where('exam_id', $examId)
                ->where('subject_id', $es->subject_id)
                ->where('student_id', $studentId)
                ->value('marks_obtained') ?? 0.00;

            $pct = $es->max_marks > 0 ? ($obtained / $es->max_marks) * 100 : 0;

            $grade = 'E';
            foreach ($gradeRules as $rule) {
                if ($pct >= $rule->min_mark && $pct <= $rule->max_mark) {
                    $grade = $rule->grade_name;
                    break;
                }
            }

            $subjectGrades[] = [
                'name' => $es->subject->name,
                'code' => $es->subject->code,
                'max_marks' => $es->max_marks,
                'passing_marks' => $es->passing_marks,
                'marks_obtained' => $obtained,
                'grade' => $grade,
            ];
        }

        $school = Branch::find($branchId);

        return view('school.exams.report_card_print', compact(
            'student', 'exam', 'result', 'reportCardDetails', 'subjectGrades', 'school'
        ));
    }

    // 7. Ranking
    public function ranking(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        $exams = Exam::where('branch_id', $branchId)->where('session_id', $sessionId)->get();
        $classes = SchoolClass::where('branch_id', $branchId)->get();

        $examId = $request->input('exam_id');
        $classId = $request->input('class_id');
        $sectionId = $request->input('section_id');

        $sections = $classId 
            ? Section::where('branch_id', $branchId)->where('class_id', $classId)->get() 
            : collect();

        $rankings = [];
        if ($examId && $classId && $sectionId) {
            // Get results sorted by marks
            $rankings = Result::where('exam_id', $examId)
                ->where('class_id', $classId)
                ->where('section_id', $sectionId)
                ->where('session_id', $sessionId)
                ->with('student')
                ->orderByDesc('total_obtained_marks')
                ->get();
        }

        return view('school.exams.ranking', compact('exams', 'classes', 'sections', 'rankings', 'examId', 'classId', 'sectionId'));
    }

    // 8. Analytics
    public function analytics(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        $exams = Exam::where('branch_id', $branchId)->where('session_id', $sessionId)->get();
        $classes = SchoolClass::where('branch_id', $branchId)->get();

        $examId = $request->input('exam_id');
        $classId = $request->input('class_id');

        $analyticsData = [];

        if ($examId && $classId) {
            $totalStudents = Result::where('exam_id', $examId)->where('class_id', $classId)->count();
            $passed = Result::where('exam_id', $examId)->where('class_id', $classId)->where('result_status', 'Pass')->count();
            $failed = Result::where('exam_id', $examId)->where('class_id', $classId)->where('result_status', 'Fail')->count();
            $compartment = Result::where('exam_id', $examId)->where('class_id', $classId)->where('result_status', 'Compartment')->count();

            $averagePercentage = Result::where('exam_id', $examId)->where('class_id', $classId)->avg('percentage') ?? 0;

            // Get Toppers
            $toppers = Result::where('exam_id', $examId)
                ->where('class_id', $classId)
                ->with('student')
                ->orderByDesc('total_obtained_marks')
                ->take(5)
                ->get();

            // Get Grade distributions
            $gradeDistribution = Result::where('exam_id', $examId)
                ->where('class_id', $classId)
                ->select('grade', DB::raw('count(*) as total'))
                ->groupBy('grade')
                ->get()
                ->pluck('total', 'grade')
                ->toArray();

            $analyticsData = [
                'total_students' => $totalStudents,
                'passed' => $passed,
                'failed' => $failed,
                'compartment' => $compartment,
                'average_pct' => $averagePercentage,
                'toppers' => $toppers,
                'grade_distribution' => $gradeDistribution,
            ];
        }

        return view('school.exams.analytics', compact('exams', 'classes', 'analyticsData', 'examId', 'classId'));
    }

    // 9. Admit Card Selection Page
    public function admitCard(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        $exams = Exam::where('branch_id', $branchId)->where('session_id', $sessionId)->get();
        $classes = SchoolClass::where('branch_id', $branchId)->get();

        $examId = $request->input('exam_id');
        $classId = $request->input('class_id');
        $sectionId = $request->input('section_id');

        $sections = $classId 
            ? Section::where('branch_id', $branchId)->where('class_id', $classId)->get() 
            : collect();

        $studentsList = [];
        $admitCardSetting = null;

        if ($examId) {
            $admitCardSetting = AdmitCardSetting::where('exam_id', $examId)->first();
        }

        if ($examId && $classId && $sectionId) {
            $studentsList = Student::where('branch_id', $branchId)
                ->where('status', 'active')
                ->whereHas('academics', function ($q) use ($sessionId, $classId, $sectionId) {
                    $q->where('session_id', $sessionId)
                      ->where('class_id', $classId)
                      ->where('section_id', $sectionId);
                })
                ->get();
        }

        return view('school.exams.admit_card', compact(
            'exams', 'classes', 'sections', 'studentsList', 'examId', 'classId', 'sectionId', 'admitCardSetting'
        ));
    }

    // 10. Save Admit Card Configuration Settings
    public function storeAdmitCardSettings(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'exam_id' => 'required|exists:tenant.exams,id',
            'center_name' => 'nullable|string|max:255',
            'center_code' => 'nullable|string|max:100',
            'allowed_materials' => 'nullable|string',
            'instructions' => 'nullable|string',
        ]);

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        AdmitCardSetting::updateOrCreate(
            [
                'branch_id' => $branchId,
                'session_id' => $sessionId,
                'exam_id' => $request->exam_id,
            ],
            [
                'center_name' => $request->center_name,
                'center_code' => $request->center_code,
                'allowed_materials' => $request->allowed_materials,
                'instructions' => $request->instructions,
                'created_by' => session('school_user_id'),
                'updated_by' => session('school_user_id'),
            ]
        );

        return back()->with('success', 'Admit card configurations saved successfully.');
    }

    // 11. Print Admit Card (Single or Bulk)
    public function printAdmitCard($studentId, Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $examId = $request->input('exam_id');
        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        $exam = Exam::findOrFail($examId);
        $school = Branch::find($branchId);
        $admitCardSetting = AdmitCardSetting::where('exam_id', $examId)->first();

        // If studentId is 'bulk', fetch all students in the class/section
        if ($studentId === 'bulk') {
            $classId = $request->input('class_id');
            $sectionId = $request->input('section_id');

            $students = Student::where('branch_id', $branchId)
                ->where('status', 'active')
                ->whereHas('academics', function ($q) use ($sessionId, $classId, $sectionId) {
                    $q->where('session_id', $sessionId)
                      ->where('class_id', $classId)
                      ->where('section_id', $sectionId);
                })
                ->with(['family', 'academics' => function($q) use ($sessionId) {
                    $q->where('session_id', $sessionId)->with(['schoolClass', 'section']);
                }])
                ->get();
        } else {
            $students = Student::where('id', $studentId)
                ->with(['family', 'academics' => function($q) use ($sessionId) {
                    $q->where('session_id', $sessionId)->with(['schoolClass', 'section']);
                }])
                ->get();
        }

        if ($students->isEmpty()) {
            return back()->with('error', 'No students found to print admit cards.');
        }

        // Load exam subjects mapped to this class for the timetable
        $examSubjects = ExamSubject::where('exam_id', $examId)
            ->where('class_id', $students->first()->academics->first()->class_id ?? 0)
            ->with('subject')
            ->get();

        return view('school.exams.admit_card_print', compact('students', 'exam', 'examSubjects', 'school', 'admitCardSetting'));
    }

    // =========================================================================
    // ANNUAL EXAM RESULT & CERTIFICATE GENERATION MODULE
    // =========================================================================

    public function annualResults(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        $classes = SchoolClass::where('branch_id', $branchId)->get();
        $classId = $request->input('class_id');
        $sectionId = $request->input('section_id');

        $sections = $classId 
            ? Section::where('branch_id', $branchId)->where('class_id', $classId)->get() 
            : collect();

        $exams = Exam::where('branch_id', $branchId)->where('session_id', $sessionId)->get();
        $weightages = collect();
        $studentsList = [];
        
        $isPublished = false;

        if ($classId) {
            $weightages = AnnualExamWeightage::where('branch_id', $branchId)
                ->where('session_id', $sessionId)
                ->where('class_id', $classId)
                ->get()
                ->keyBy('exam_id');

            if ($sectionId) {
                $studentsList = Student::where('branch_id', $branchId)
                    ->where('status', 'active')
                    ->whereHas('academics', function ($q) use ($sessionId, $classId, $sectionId) {
                        $q->where('session_id', $sessionId)
                          ->where('class_id', $classId)
                          ->where('section_id', $sectionId);
                    })
                    ->get();

                // Fetch compiled annual results and certificates if they exist
                foreach ($studentsList as $student) {
                    $student->annual_result = Result::where('branch_id', $branchId)
                        ->where('session_id', $sessionId)
                        ->where('student_id', $student->id)
                        ->whereNull('exam_id')
                        ->first();

                    $student->annual_report_card = ReportCard::where('branch_id', $branchId)
                        ->where('session_id', $sessionId)
                        ->where('student_id', $student->id)
                        ->whereNull('exam_id')
                        ->first();

                    $student->annual_certificate = AnnualCertificate::where('branch_id', $branchId)
                        ->where('session_id', $sessionId)
                        ->where('student_id', $student->id)
                        ->first();
                }
                
                // Check if result is published
                $sampleReportCard = ReportCard::where('branch_id', $branchId)
                    ->where('session_id', $sessionId)
                    ->where('class_id', $classId)
                    ->where('section_id', $sectionId)
                    ->whereNull('exam_id')
                    ->first();
                $isPublished = $sampleReportCard ? $sampleReportCard->is_published : false;
            }
        }

        return view('school.exams.annual_results', compact(
            'classes', 'sections', 'exams', 'weightages', 'studentsList', 
            'classId', 'sectionId', 'isPublished'
        ));
    }

    public function storeAnnualWeightages(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'class_id' => 'required|exists:tenant.classes,id',
            'weightages' => 'required|array',
        ]);

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();
        $classId = $request->class_id;

        DB::connection('tenant')->beginTransaction();
        try {
            // Delete old weightages for this class
            AnnualExamWeightage::where('branch_id', $branchId)
                ->where('session_id', $sessionId)
                ->where('class_id', $classId)
                ->delete();

            $totalWeight = 0;
            foreach ($request->weightages as $examId => $weight) {
                if ($weight > 0) {
                    AnnualExamWeightage::create([
                        'branch_id' => $branchId,
                        'session_id' => $sessionId,
                        'class_id' => $classId,
                        'exam_id' => $examId,
                        'weightage' => $weight,
                        'created_by' => session('school_user_id'),
                    ]);
                    $totalWeight += $weight;
                }
            }

            if (abs($totalWeight - 100) > 0.01 && $totalWeight > 0) {
                DB::connection('tenant')->commit();
                return back()->with('success', 'Weightages saved, but note that the total is ' . $totalWeight . '%, not 100%.');
            }

            DB::connection('tenant')->commit();
            return back()->with('success', 'Annual exam weightages saved successfully.');
        } catch (\Throwable $e) {
            DB::connection('tenant')->rollBack();
            return back()->with('error', 'Error saving weightages: ' . $e->getMessage());
        }
    }

    public function compileAnnualResults(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'class_id' => 'required|exists:tenant.classes,id',
            'section_id' => 'required|exists:tenant.sections,id',
        ]);

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();
        $classId = $request->class_id;
        $sectionId = $request->section_id;

        // Fetch weightages
        $weightages = AnnualExamWeightage::where('branch_id', $branchId)
            ->where('session_id', $sessionId)
            ->where('class_id', $classId)
            ->get();

        if ($weightages->isEmpty()) {
            return back()->with('error', 'Please configure exam weightages for this class first.');
        }

        $totalWeight = $weightages->sum('weightage');
        if (abs($totalWeight - 100) > 0.01) {
            return back()->with('error', 'Total exam weightage must equal 100% (currently ' . $totalWeight . '%). Please adjust the settings.');
        }

        // Fetch subjects mapped for all these exams
        $examIds = $weightages->pluck('exam_id')->toArray();
        $mappedSubjects = ExamSubject::whereIn('exam_id', $examIds)
            ->where('class_id', $classId)
            ->get()
            ->groupBy('subject_id');

        if ($mappedSubjects->isEmpty()) {
            return back()->with('error', 'No subjects mapped for the selected weightage exams.');
        }



        // Fetch active students in class section
        $students = Student::where('branch_id', $branchId)
            ->where('status', 'active')
            ->whereHas('academics', function ($q) use ($sessionId, $classId, $sectionId) {
                $q->where('session_id', $sessionId)
                  ->where('class_id', $classId)
                  ->where('section_id', $sectionId);
            })
            ->get();

        if ($students->isEmpty()) {
            return back()->with('error', 'No active students found in this class section.');
        }

        $gradeRules = Grade::where('branch_id', $branchId)->get();

        DB::connection('tenant')->beginTransaction();
        try {
            $processedData = [];

            foreach ($students as $student) {
                $totalMaxMarks = 0;
                $totalObtainedMarks = 0;
                $failedCount = 0;

                // Loop through unique subject IDs across the consolidated exams
                foreach ($mappedSubjects as $subjectId => $exSubs) {
                    $subjectMaxMark = 100.00;
                    $subjectPassingMark = 33.00;
                    $weightedObtainedSum = 0;
                    $hasMarks = false;

                    foreach ($exSubs as $exSub) {
                        $weightObj = $weightages->where('exam_id', $exSub->exam_id)->first();
                        if (!$weightObj) continue;

                        $weight = $weightObj->weightage;

                        // Get marks obtained
                        $markRecord = ExamMark::where('branch_id', $branchId)
                            ->where('session_id', $sessionId)
                            ->where('exam_id', $exSub->exam_id)
                            ->where('subject_id', $subjectId)
                            ->where('student_id', $student->id)
                            ->first();

                        if ($markRecord) {
                            $obtained = $markRecord->marks_obtained;
                            $max = $exSub->max_marks > 0 ? $exSub->max_marks : 100;
                            $weightedObtainedSum += ($obtained / $max) * $weight;
                            $hasMarks = true;
                        }
                    }

                    if ($hasMarks) {
                        $totalMaxMarks += $subjectMaxMark;
                        $totalObtainedMarks += $weightedObtainedSum;

                        if ($weightedObtainedSum < $subjectPassingMark) {
                            $failedCount++;
                        }
                    }
                }

                $percentage = $totalMaxMarks > 0 ? ($totalObtainedMarks / $totalMaxMarks) * 100 : 0;

                // Grade Calculation
                $grade = 'E';
                foreach ($gradeRules as $rule) {
                    if ($percentage >= $rule->min_mark && $percentage <= $rule->max_mark) {
                        $grade = $rule->grade_name;
                        break;
                    }
                }

                $resultStatus = $failedCount === 0 ? 'Pass' : ($failedCount <= 2 ? 'Compartment' : 'Fail');

                $processedData[] = [
                    'student_id' => $student->id,
                    'total_max_marks' => $totalMaxMarks,
                    'total_obtained_marks' => $totalObtainedMarks,
                    'percentage' => $percentage,
                    'grade' => $grade,
                    'result_status' => $resultStatus,
                ];
            }

            // Calculate Rankings (based on total_obtained_marks descending)
            usort($processedData, function ($a, $b) {
                return $b['total_obtained_marks'] <=> $a['total_obtained_marks'];
            });

            foreach ($processedData as $index => $data) {
                $rank = $index + 1;

                Result::updateOrCreate(
                    [
                        'branch_id' => $branchId,
                        'session_id' => $sessionId,
                        'student_id' => $data['student_id'],
                        'exam_id' => null,
                    ],
                    [
                        'class_id' => $classId,
                        'section_id' => $sectionId,
                        'total_max_marks' => $data['total_max_marks'],
                        'total_obtained_marks' => $data['total_obtained_marks'],
                        'percentage' => $data['percentage'],
                        'grade' => $data['grade'],
                        'result_status' => $data['result_status'],
                        'remarks' => 'Rank ' . $rank . ' with ' . round($data['percentage'], 2) . '% in Annual Consolidation',
                        'created_by' => session('school_user_id'),
                        'updated_by' => session('school_user_id'),
                    ]
                );

                // Initialize report card entry if it does not exist
                ReportCard::firstOrCreate(
                    [
                        'branch_id' => $branchId,
                        'session_id' => $sessionId,
                        'student_id' => $data['student_id'],
                        'exam_id' => null,
                    ],
                    [
                        'class_id' => $classId,
                        'section_id' => $sectionId,
                        'report_card_no' => 'ANN-' . $sessionId . '-' . $data['student_id'] . '-' . rand(100, 999),
                        'issue_date' => now(),
                        'attendance_percentage' => 95.00,
                        'co_scholastic_grades' => [
                            'work_education' => 'A',
                            'art_education' => 'A',
                            'physical_education' => 'A',
                        ],
                        'teacher_remarks' => 'Promoted to next class.',
                        'is_published' => false,
                        'created_by' => session('school_user_id'),
                    ]
                );

                // Auto-generate or update annual completion certificate
                AnnualCertificate::updateOrCreate(
                    [
                        'branch_id' => $branchId,
                        'session_id' => $sessionId,
                        'student_id' => $data['student_id'],
                    ],
                    [
                        'class_id' => $classId,
                        'certificate_no' => 'CERT/' . date('Y') . '/' . sprintf('%04d', $data['student_id']),
                        'issue_date' => now(),
                        'status' => $data['result_status'] === 'Pass' ? 'Promoted' : $data['result_status'],
                        'is_published' => false,
                        'created_by' => session('school_user_id'),
                    ]
                );
            }

            DB::connection('tenant')->commit();
            AuditLogController::log('annual_results', 'compile', 'Compiled consolidated annual results for Class ID: ' . $classId . ', Section ID: ' . $sectionId);

            return back()->with('success', 'Annual results and completion certificates compiled successfully.');
        } catch (\Throwable $e) {
            DB::connection('tenant')->rollBack();
            return back()->with('error', 'Error compiling results: ' . $e->getMessage());
        }
    }

    public function storeAnnualReportCardSettings(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'student_id' => 'required|exists:tenant.students,id',
            'class_id' => 'required',
            'section_id' => 'required',
            'attendance_percentage' => 'nullable|numeric|min:0|max:100',
            'remarks' => 'nullable|string',
            'co_scholastic' => 'nullable|array',
        ]);

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        ReportCard::updateOrCreate(
            [
                'branch_id' => $branchId,
                'session_id' => $sessionId,
                'student_id' => $request->student_id,
                'exam_id' => null,
            ],
            [
                'class_id' => $request->class_id,
                'section_id' => $request->section_id,
                'report_card_no' => 'ANN-' . $sessionId . '-' . $request->student_id . '-' . rand(100, 999),
                'issue_date' => now(),
                'attendance_percentage' => $request->attendance_percentage ?? 100.00,
                'co_scholastic_grades' => $request->co_scholastic ?? [],
                'teacher_remarks' => $request->remarks,
                'created_by' => session('school_user_id'),
                'updated_by' => session('school_user_id'),
            ]
        );

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Annual report card settings saved successfully.'
            ]);
        }

        return back()->with('success', 'Annual report card settings saved successfully.');
    }

    public function storeAnnualCertificateSettings(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'student_id' => 'required|exists:tenant.students,id',
            'class_id' => 'required',
            'certificate_no' => 'required|string',
            'issue_date' => 'required|date',
            'status' => 'required|string',
        ]);

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        AnnualCertificate::updateOrCreate(
            [
                'branch_id' => $branchId,
                'session_id' => $sessionId,
                'student_id' => $request->student_id,
            ],
            [
                'class_id' => $request->class_id,
                'certificate_no' => $request->certificate_no,
                'issue_date' => $request->issue_date,
                'status' => $request->status,
                'created_by' => session('school_user_id'),
                'updated_by' => session('school_user_id'),
            ]
        );

        if ($request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Annual completion certificate settings saved successfully.'
            ]);
        }

        return back()->with('success', 'Annual completion certificate settings saved successfully.');
    }

    public function togglePublishAnnualResults(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'class_id' => 'required|exists:tenant.classes,id',
            'section_id' => 'required|exists:tenant.sections,id',
            'is_published' => 'required|boolean',
        ]);

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();
        $classId = $request->class_id;
        $sectionId = $request->section_id;
        $publish = (bool) $request->is_published;

        DB::connection('tenant')->beginTransaction();
        try {
            ReportCard::where('branch_id', $branchId)
                ->where('session_id', $sessionId)
                ->where('class_id', $classId)
                ->where('section_id', $sectionId)
                ->whereNull('exam_id')
                ->update(['is_published' => $publish]);

            AnnualCertificate::where('branch_id', $branchId)
                ->where('session_id', $sessionId)
                ->where('class_id', $classId)
                ->whereHas('student.academics', function ($q) use ($sessionId, $classId, $sectionId) {
                    $q->where('session_id', $sessionId)
                      ->where('class_id', $classId)
                      ->where('section_id', $sectionId);
                })
                ->update(['is_published' => $publish]);

            DB::connection('tenant')->commit();
            AuditLogController::log('annual_results', 'publish', ($publish ? 'Published' : 'Unpublished') . ' results for Class ID: ' . $classId . ', Section ID: ' . $sectionId);

            return back()->with('success', 'Annual results and completion certificates ' . ($publish ? 'published' : 'unpublished') . ' successfully.');
        } catch (\Throwable $e) {
            DB::connection('tenant')->rollBack();
            return back()->with('error', 'Error changing publish status: ' . $e->getMessage());
        }
    }

    private function getConsolidatedGradesData($student, $branchId, $sessionId, $classId)
    {
        $weightages = AnnualExamWeightage::where('branch_id', $branchId)
            ->where('session_id', $sessionId)
            ->where('class_id', $classId)
            ->get();

        $examIds = $weightages->pluck('exam_id')->toArray();
        $mappedSubjects = ExamSubject::whereIn('exam_id', $examIds)
            ->where('class_id', $classId)
            ->with('subject')
            ->get()
            ->groupBy('subject_id');

        $gradeRules = Grade::where('branch_id', $branchId)->get();

        $subjectGrades = [];
        foreach ($mappedSubjects as $subjectId => $exSubs) {
            $weightedObtainedSum = 0;
            $hasMarks = false;
            $subjectName = $exSubs->first()->subject->name ?? 'Unknown';
            $subjectCode = $exSubs->first()->subject->code ?? '';

            foreach ($exSubs as $exSub) {
                $weightObj = $weightages->where('exam_id', $exSub->exam_id)->first();
                if (!$weightObj) continue;

                $weight = $weightObj->weightage;

                $markRecord = ExamMark::where('branch_id', $branchId)
                    ->where('session_id', $sessionId)
                    ->where('exam_id', $exSub->exam_id)
                    ->where('subject_id', $subjectId)
                    ->where('student_id', $student->id)
                    ->first();

                if ($markRecord) {
                    $obtained = $markRecord->marks_obtained;
                    $max = $exSub->max_marks > 0 ? $exSub->max_marks : 100;
                    $weightedObtainedSum += ($obtained / $max) * $weight;
                    $hasMarks = true;
                }
            }

            if ($hasMarks) {
                $grade = 'E';
                foreach ($gradeRules as $rule) {
                    if ($weightedObtainedSum >= $rule->min_mark && $weightedObtainedSum <= $rule->max_mark) {
                        $grade = $rule->grade_name;
                        break;
                    }
                }

                $subjectGrades[] = [
                    'name' => $subjectName,
                    'code' => $subjectCode,
                    'max_marks' => 100.00,
                    'passing_marks' => 33.00,
                    'marks_obtained' => round($weightedObtainedSum, 2),
                    'grade' => $grade
                ];
            }
        }

        return $subjectGrades;
    }

    public function viewAnnualReportCard($studentId, Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();
        $school    = app('current_school');
        $branch    = Branch::find($branchId);

        $student = Student::with([
            'academics' => function ($q) use ($sessionId) {
                $q->where('session_id', $sessionId)->with(['schoolClass', 'section']);
            },
            'family',
        ])->where('id', $studentId)
          ->where('branch_id', $branchId)
          ->firstOrFail();

        $result = Result::where('branch_id', $branchId)
            ->where('session_id', $sessionId)
            ->where('student_id', $studentId)
            ->whereNull('exam_id')
            ->first();

        if (!$result) {
            return back()->with('error', 'Annual result not compiled yet for this student.');
        }

        $reportCardDetails = ReportCard::where('branch_id', $branchId)
            ->where('session_id', $sessionId)
            ->where('student_id', $studentId)
            ->whereNull('exam_id')
            ->first();

        // Ensure co_scholastic_grades is always an array
        if ($reportCardDetails && is_string($reportCardDetails->co_scholastic_grades)) {
            $reportCardDetails->co_scholastic_grades = json_decode($reportCardDetails->co_scholastic_grades, true) ?? [];
        }
        if (!$reportCardDetails) {
            $reportCardDetails = new ReportCard();
            $reportCardDetails->co_scholastic_grades = [];
            $reportCardDetails->teacher_remarks = '';
            $reportCardDetails->attendance_percentage = 100.00;
            $reportCardDetails->report_card_no = '-';
        }

        $subjectGrades = $this->getConsolidatedGradesData($student, $branchId, $sessionId, $result->class_id);

        return view('school.exams.annual_report_card_print', compact(
            'student', 'result', 'reportCardDetails', 'subjectGrades', 'school', 'branch'
        ));
    }

    public function viewAnnualCertificate($studentId, Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();
        $school = app('current_school');

        $student = Student::where('id', $studentId)
            ->where('branch_id', $branchId)
            ->firstOrFail();

        $certificate = AnnualCertificate::where('branch_id', $branchId)
            ->where('session_id', $sessionId)
            ->where('student_id', $studentId)
            ->firstOrFail();

        $academic = $student->academics()->where('session_id', $sessionId)->first();
        $sessionName = session('school_academic_session_name', '2026-2027');

        return view('school.exams.annual_certificate_print', compact('student', 'certificate', 'academic', 'school', 'sessionName'));
    }

    public function bulkAnnualReportCards(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'class_id' => 'required|exists:tenant.classes,id',
            'section_id' => 'required|exists:tenant.sections,id',
        ]);

        $branchId  = $this->getBranchId();
        $sessionId = $this->getSessionId();
        $school    = app('current_school');
        $branch    = Branch::find($branchId);
        $classId   = $request->class_id;
        $sectionId = $request->section_id;

        $students = Student::with([
            'academics' => function ($q) use ($sessionId) {
                $q->where('session_id', $sessionId)->with(['schoolClass', 'section']);
            },
            'family',
        ])->where('branch_id', $branchId)
          ->where('status', 'active')
          ->whereHas('academics', function ($q) use ($sessionId, $classId, $sectionId) {
              $q->where('session_id', $sessionId)
                ->where('class_id', $classId)
                ->where('section_id', $sectionId);
          })
          ->get();

        $studentsData = [];
        foreach ($students as $student) {
            $result = Result::where('branch_id', $branchId)
                ->where('session_id', $sessionId)
                ->where('student_id', $student->id)
                ->whereNull('exam_id')
                ->first();

            $reportCardDetails = ReportCard::where('branch_id', $branchId)
                ->where('session_id', $sessionId)
                ->where('student_id', $student->id)
                ->whereNull('exam_id')
                ->first();

            // Decode co_scholastic_grades if stored as JSON string
            if ($reportCardDetails && is_string($reportCardDetails->co_scholastic_grades)) {
                $reportCardDetails->co_scholastic_grades = json_decode($reportCardDetails->co_scholastic_grades, true) ?? [];
            }
            if ($reportCardDetails && !is_array($reportCardDetails->co_scholastic_grades)) {
                $reportCardDetails->co_scholastic_grades = [];
            }

            if ($result) {
                $subjectGrades = $this->getConsolidatedGradesData($student, $branchId, $sessionId, $classId);
                $studentsData[] = [
                    'student'           => $student,
                    'result'            => $result,
                    'reportCardDetails' => $reportCardDetails ?? (object)[
                        'co_scholastic_grades'  => [],
                        'teacher_remarks'       => '',
                        'attendance_percentage' => 100.00,
                        'report_card_no'        => '-',
                    ],
                    'subjectGrades'     => $subjectGrades,
                ];
            }
        }

        if (empty($studentsData)) {
            return back()->with('error', 'No compiled annual results found for the selected class section.');
        }

        return view('school.exams.annual_report_card_print_bulk', compact('studentsData', 'school', 'branch'));
    }

    public function bulkAnnualCertificates(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'class_id' => 'required|exists:tenant.classes,id',
            'section_id' => 'required|exists:tenant.sections,id',
        ]);

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();
        $school = app('current_school');
        $classId = $request->class_id;
        $sectionId = $request->section_id;

        $students = Student::where('branch_id', $branchId)
            ->where('status', 'active')
            ->whereHas('academics', function ($q) use ($sessionId, $classId, $sectionId) {
                $q->where('session_id', $sessionId)
                  ->where('class_id', $classId)
                  ->where('section_id', $sectionId);
            })
            ->get();

        $studentsData = [];
        $sessionName = session('school_academic_session_name', '2026-2027');

        foreach ($students as $student) {
            $certificate = AnnualCertificate::where('branch_id', $branchId)
                ->where('session_id', $sessionId)
                ->where('student_id', $student->id)
                ->first();

            $academic = $student->academics()->where('session_id', $sessionId)->first();

            if ($certificate) {
                $studentsData[] = [
                    'student' => $student,
                    'certificate' => $certificate,
                    'academic' => $academic,
                ];
            }
        }

        if (empty($studentsData)) {
            return back()->with('error', 'No annual completion certificates found for the selected class section.');
        }

        return view('school.exams.annual_certificate_print_bulk', compact('studentsData', 'school', 'sessionName'));
    }

    public function myAnnualResults(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();
        $userId = session('school_user_id');
        $role = session('school_user_role');

        $student = null;
        $students = collect();

        if ($role === 'Student') {
            $student = Student::where('user_id', $userId)->first();
            if (!$student) {
                $user = User::find($userId);
                if ($user) {
                    $student = Student::where('student_email', $user->email)->first();
                }
            }
            if ($student) {
                $students->push($student);
            }
        } elseif ($role === 'Parent') {
            $family = Family::where('user_id', $userId)->first();
            if ($family) {
                $students = Student::where('family_id', $family->id)->get();
            }
        } else {
            $student = Student::where('branch_id', $branchId)->first();
            if ($student) {
                $students->push($student);
            }
        }

        $resultsData = [];
        foreach ($students as $s) {
            $result = Result::where('branch_id', $branchId)
                ->where('session_id', $sessionId)
                ->where('student_id', $s->id)
                ->whereNull('exam_id')
                ->first();

            $reportCard = ReportCard::where('branch_id', $branchId)
                ->where('session_id', $sessionId)
                ->where('student_id', $s->id)
                ->whereNull('exam_id')
                ->where('is_published', true)
                ->first();

            $certificate = AnnualCertificate::where('branch_id', $branchId)
                ->where('session_id', $sessionId)
                ->where('student_id', $s->id)
                ->where('is_published', true)
                ->first();

            if ($result && $reportCard) {
                $resultsData[] = [
                    'student' => $s,
                    'result' => $result,
                    'report_card' => $reportCard,
                    'certificate' => $certificate,
                ];
            }
        }

        return view('school.exams.my_annual_results', compact('resultsData'));
    }
}
