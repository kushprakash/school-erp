<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QuestionBank;
use App\Models\OnlineTest;
use App\Models\TestQuestion;
use App\Models\StudentTestAttempt;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Student;
use App\Models\Grade;
use App\Http\Controllers\AuditLogController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class OnlineTestController extends Controller
{
    private function checkAuth()
    {
        return session()->has('school_user_logged_in');
    }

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

    private function getLoggedInStudent()
    {
        $userId = session('school_user_id');
        $student = Student::where('user_id', $userId)->first();
        if (!$student && $userId) {
            $user = \App\Models\User::find($userId);
            if ($user) {
                $student = Student::where('student_email', $user->email)
                    ->orWhere('student_mobile', $user->mobile)
                    ->first();
            }
        }
        return $student;
    }

    /**
     * Question Bank View & Filter
     */
    public function questions(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        
        $classes = SchoolClass::where('branch_id', $branchId)->get();
        $subjects = Subject::where('branch_id', $branchId)->get();

        $query = QuestionBank::where('branch_id', $branchId)->with(['class', 'subject']);

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }
        if ($request->filled('question_type')) {
            $query->where('question_type', $request->question_type);
        }
        if ($request->filled('difficulty')) {
            $query->where('difficulty', $request->difficulty);
        }

        $questions = $query->latest()->get();
        $role = session('school_user_role');

        return view('school.online_test.question_bank', compact('questions', 'classes', 'subjects', 'role'));
    }

    /**
     * Store Question
     */
    public function storeQuestion(Request $request)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate([
            'class_id' => 'required|exists:tenant.classes,id',
            'subject_id' => 'required|exists:tenant.subjects,id',
            'question_type' => 'required|in:mcq,subjective',
            'question_text' => 'required|string',
            'option_a' => 'required_if:question_type,mcq|nullable|string',
            'option_b' => 'required_if:question_type,mcq|nullable|string',
            'option_c' => 'required_if:question_type,mcq|nullable|string',
            'option_d' => 'required_if:question_type,mcq|nullable|string',
            'correct_option' => 'required_if:question_type,mcq|nullable|in:A,B,C,D',
            'marks' => 'required|numeric|min:0.5',
            'difficulty' => 'required|in:easy,medium,hard',
            'explanation' => 'nullable|string',
        ]);

        try {
            $question = QuestionBank::create([
                'branch_id' => $this->getBranchId(),
                'class_id' => $request->class_id,
                'subject_id' => $request->subject_id,
                'question_type' => $request->question_type,
                'question_text' => $request->question_text,
                'option_a' => $request->question_type === 'mcq' ? $request->option_a : null,
                'option_b' => $request->question_type === 'mcq' ? $request->option_b : null,
                'option_c' => $request->question_type === 'mcq' ? $request->option_c : null,
                'option_d' => $request->question_type === 'mcq' ? $request->option_d : null,
                'correct_option' => $request->question_type === 'mcq' ? $request->correct_option : null,
                'marks' => $request->marks,
                'difficulty' => $request->difficulty,
                'explanation' => $request->explanation,
                'created_by' => session('school_user_id'),
            ]);

            AuditLogController::log('question_bank', 'create', 'Created question ID: ' . $question->id);

            return response()->json(['success' => true, 'message' => 'Question added successfully.']);
        } catch (\Exception $e) {
            Log::error('CBT Question Store Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error adding question: ' . $e->getMessage()]);
        }
    }

    /**
     * Update Question
     */
    public function updateQuestion(Request $request, $id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate([
            'class_id' => 'required|exists:tenant.classes,id',
            'subject_id' => 'required|exists:tenant.subjects,id',
            'question_type' => 'required|in:mcq,subjective',
            'question_text' => 'required|string',
            'option_a' => 'required_if:question_type,mcq|nullable|string',
            'option_b' => 'required_if:question_type,mcq|nullable|string',
            'option_c' => 'required_if:question_type,mcq|nullable|string',
            'option_d' => 'required_if:question_type,mcq|nullable|string',
            'correct_option' => 'required_if:question_type,mcq|nullable|in:A,B,C,D',
            'marks' => 'required|numeric|min:0.5',
            'difficulty' => 'required|in:easy,medium,hard',
            'explanation' => 'nullable|string',
        ]);

        try {
            $question = QuestionBank::findOrFail($id);
            $question->update([
                'class_id' => $request->class_id,
                'subject_id' => $request->subject_id,
                'question_type' => $request->question_type,
                'question_text' => $request->question_text,
                'option_a' => $request->question_type === 'mcq' ? $request->option_a : null,
                'option_b' => $request->question_type === 'mcq' ? $request->option_b : null,
                'option_c' => $request->question_type === 'mcq' ? $request->option_c : null,
                'option_d' => $request->question_type === 'mcq' ? $request->option_d : null,
                'correct_option' => $request->question_type === 'mcq' ? $request->correct_option : null,
                'marks' => $request->marks,
                'difficulty' => $request->difficulty,
                'explanation' => $request->explanation,
            ]);

            AuditLogController::log('question_bank', 'update', 'Updated question ID: ' . $id);

            return response()->json(['success' => true, 'message' => 'Question updated successfully.']);
        } catch (\Exception $e) {
            Log::error('CBT Question Update Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error updating question: ' . $e->getMessage()]);
        }
    }

    /**
     * Delete Question
     */
    public function deleteQuestion($id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        try {
            $question = QuestionBank::findOrFail($id);
            $question->delete();

            AuditLogController::log('question_bank', 'delete', 'Deleted question ID: ' . $id);

            return response()->json(['success' => true, 'message' => 'Question deleted successfully.']);
        } catch (\Exception $e) {
            Log::error('CBT Question Delete Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error deleting question: ' . $e->getMessage()]);
        }
    }

    /**
     * Test Series View & Management (type = series)
     */
    public function testSeries(Request $request)
    {
        return $this->handleTestView($request, 'series');
    }

    /**
     * Mock Test View & Management (type = mock)
     */
    public function mockTests(Request $request)
    {
        return $this->handleTestView($request, 'mock');
    }

    /**
     * Online Exam View & Management (type = exam)
     */
    public function onlineExams(Request $request)
    {
        return $this->handleTestView($request, 'exam');
    }

    private function handleTestView(Request $request, $type)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();
        $role = session('school_user_role');

        $classes = SchoolClass::where('branch_id', $branchId)->get();

        if ($role === 'Student') {
            $student = $this->getLoggedInStudent();
            if (!$student) {
                return redirect()->route('school.dashboard')->with('error', 'Student profile not found.');
            }

            $academic = $student->currentAcademic ?? $student->academics()->latest()->first();
            $classId = $academic ? $academic->class_id : 0;
            $sectionId = $academic ? $academic->section_id : 0;

            // Students see published tests matching their class/section
            $tests = OnlineTest::where('branch_id', $branchId)
                ->where('session_id', $sessionId)
                ->where('class_id', $classId)
                ->where(function($q) use ($sectionId) {
                    $q->whereNull('section_id')->orWhere('section_id', $sectionId);
                })
                ->where('is_published', true)
                ->where('test_type', $type)
                ->with(['attempts' => function($q) use ($student) {
                    $q->where('student_id', $student->id);
                }])
                ->get();

            return view('school.online_test.student_tests', compact('tests', 'type'));
        }

        // Staff sees all tests of this type
        $query = OnlineTest::where('branch_id', $branchId)
            ->where('session_id', $sessionId)
            ->where('test_type', $type)
            ->with(['class', 'section']);

        if ($request->filled('class_id')) {
            $query->where('class_id', $request->class_id);
        }

        $tests = $query->latest()->get();

        return view('school.online_test.test_list', compact('tests', 'classes', 'type'));
    }

    /**
     * Store Test
     */
    public function storeTest(Request $request)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate([
            'class_id' => 'required|exists:tenant.classes,id',
            'section_id' => 'nullable|exists:tenant.sections,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'test_type' => 'required|in:series,mock,exam',
            'duration_minutes' => 'required|integer|min:1',
            'passing_marks' => 'required|numeric|min:0',
            'has_negative_marking' => 'nullable|boolean',
            'negative_mark' => 'required_if:has_negative_marking,1|nullable|numeric|min:0',
            'start_datetime' => 'nullable|date',
            'end_datetime' => 'nullable|date|after_or_equal:start_datetime',
            'is_published' => 'nullable|boolean',
        ]);

        try {
            $test = OnlineTest::create([
                'branch_id' => $this->getBranchId(),
                'session_id' => $this->getSessionId(),
                'class_id' => $request->class_id,
                'section_id' => $request->section_id ?: null,
                'title' => $request->title,
                'description' => $request->description,
                'test_type' => $request->test_type,
                'duration_minutes' => $request->duration_minutes,
                'total_marks' => 0.00, // calculated based on test questions
                'passing_marks' => $request->passing_marks,
                'has_negative_marking' => $request->has('has_negative_marking') ? (bool)$request->has_negative_marking : false,
                'negative_mark' => $request->has('has_negative_marking') ? $request->negative_mark : 0.00,
                'start_datetime' => $request->start_datetime,
                'end_datetime' => $request->end_datetime,
                'is_published' => $request->has('is_published') ? (bool)$request->is_published : false,
                'created_by' => session('school_user_id'),
            ]);

            AuditLogController::log('online_test', 'create', 'Created test ID: ' . $test->id);

            return response()->json(['success' => true, 'message' => 'Test created successfully.', 'test_id' => $test->id]);
        } catch (\Exception $e) {
            Log::error('CBT Test Store Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error creating test: ' . $e->getMessage()]);
        }
    }

    /**
     * Update Test
     */
    public function updateTest(Request $request, $id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate([
            'class_id' => 'required|exists:tenant.classes,id',
            'section_id' => 'nullable|exists:tenant.sections,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'test_type' => 'required|in:series,mock,exam',
            'duration_minutes' => 'required|integer|min:1',
            'passing_marks' => 'required|numeric|min:0',
            'has_negative_marking' => 'nullable|boolean',
            'negative_mark' => 'required_if:has_negative_marking,1|nullable|numeric|min:0',
            'start_datetime' => 'nullable|date',
            'end_datetime' => 'nullable|date|after_or_equal:start_datetime',
            'is_published' => 'nullable|boolean',
        ]);

        try {
            $test = OnlineTest::findOrFail($id);
            $test->update([
                'class_id' => $request->class_id,
                'section_id' => $request->section_id ?: null,
                'title' => $request->title,
                'description' => $request->description,
                'test_type' => $request->test_type,
                'duration_minutes' => $request->duration_minutes,
                'passing_marks' => $request->passing_marks,
                'has_negative_marking' => $request->has('has_negative_marking') ? (bool)$request->has_negative_marking : false,
                'negative_mark' => $request->has('has_negative_marking') ? $request->negative_mark : 0.00,
                'start_datetime' => $request->start_datetime,
                'end_datetime' => $request->end_datetime,
                'is_published' => $request->has('is_published') ? (bool)$request->is_published : false,
            ]);

            AuditLogController::log('online_test', 'update', 'Updated test ID: ' . $id);

            return response()->json(['success' => true, 'message' => 'Test updated successfully.']);
        } catch (\Exception $e) {
            Log::error('CBT Test Update Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error updating test: ' . $e->getMessage()]);
        }
    }

    /**
     * Delete Test
     */
    public function deleteTest($id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        try {
            $test = OnlineTest::findOrFail($id);
            $test->delete();

            AuditLogController::log('online_test', 'delete', 'Deleted test ID: ' . $id);

            return response()->json(['success' => true, 'message' => 'Test deleted successfully.']);
        } catch (\Exception $e) {
            Log::error('CBT Test Delete Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error deleting test: ' . $e->getMessage()]);
        }
    }

    /**
     * Manage Test Questions mapping
     */
    public function manageTestQuestions($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $test = OnlineTest::with(['class'])->findOrFail($id);
        $branchId = $this->getBranchId();

        // All questions belonging to this class
        $questions = QuestionBank::where('branch_id', $branchId)
            ->where('class_id', $test->class_id)
            ->with(['subject'])
            ->get();

        // Selected question IDs
        $selectedQuestionIds = TestQuestion::where('test_id', $id)->pluck('question_id')->toArray();
        $selectedMarks = TestQuestion::where('test_id', $id)->pluck('marks', 'question_id')->toArray();

        return view('school.online_test.manage_questions', compact('test', 'questions', 'selectedQuestionIds', 'selectedMarks'));
    }

    /**
     * Save questions mapping for a test
     */
    public function saveTestQuestions(Request $request, $id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $test = OnlineTest::findOrFail($id);
        
        DB::connection('tenant')->beginTransaction();
        try {
            // Remove existing mappings
            TestQuestion::where('test_id', $id)->delete();

            $questionIds = $request->input('question_ids', []);
            $customMarks = $request->input('custom_marks', []);
            
            $totalMarks = 0.00;

            foreach ($questionIds as $qId) {
                $question = QuestionBank::find($qId);
                if ($question) {
                    $marks = isset($customMarks[$qId]) && is_numeric($customMarks[$qId]) ? $customMarks[$qId] : $question->marks;
                    
                    TestQuestion::create([
                        'test_id' => $id,
                        'question_id' => $qId,
                        'marks' => $marks,
                        'sort_order' => 1,
                    ]);

                    $totalMarks += $marks;
                }
            }

            // Update total marks on test
            $test->update(['total_marks' => $totalMarks]);

            DB::connection('tenant')->commit();

            AuditLogController::log('online_test', 'manage_questions', 'Updated questions mapping for test ID: ' . $id);

            return response()->json(['success' => true, 'message' => 'Questions linked successfully.']);
        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            Log::error('CBT Manage Questions Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error saving questions: ' . $e->getMessage()]);
        }
    }

    /**
     * Student CBT Take Test screen
     */
    public function takeExam($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $student = $this->getLoggedInStudent();
        if (!$student) {
            return redirect()->route('school.dashboard')->with('error', 'Only students can take exams.');
        }

        $test = OnlineTest::with(['questions' => function($q) {
            $q->orderBy('sort_order', 'asc');
        }])->findOrFail($id);

        if (!$test->is_published) {
            return redirect()->route('school.dashboard')->with('error', 'This test is not published yet.');
        }

        // Validate time window for formal Exams
        if ($test->test_type === 'exam') {
            $now = now();
            if ($test->start_datetime && $now->lt($test->start_datetime)) {
                return redirect()->back()->with('error', 'Exam has not started yet. Starts at: ' . $test->start_datetime->format('Y-m-d H:i:s'));
            }
            if ($test->end_datetime && $now->gt($test->end_datetime)) {
                return redirect()->back()->with('error', 'Exam window has already expired.');
            }
        }

        // Check if student has already completed this test
        $existingAttempt = StudentTestAttempt::where('test_id', $id)
            ->where('student_id', $student->id)
            ->whereNotNull('submitted_at')
            ->first();

        if ($existingAttempt) {
            return redirect()->back()->with('error', 'You have already submitted this test.');
        }

        // Find or create active attempt
        $attempt = StudentTestAttempt::firstOrCreate([
            'test_id' => $id,
            'student_id' => $student->id,
            'branch_id' => $test->branch_id,
            'session_id' => $test->session_id,
        ], [
            'started_at' => now(),
            'total_marks' => $test->total_marks,
            'is_evaluated' => false,
            'result_status' => 'pending',
        ]);

        // Calculate time remaining based on start time
        $elapsedSeconds = now()->diffInSeconds($attempt->started_at);
        $timeRemainingSeconds = max(0, ($test->duration_minutes * 60) - $elapsedSeconds);

        if ($timeRemainingSeconds <= 0) {
            // Force submit the test if time ran out
            $this->finalizeSubmission($attempt, $test);
            return redirect()->back()->with('error', 'Time limit exceeded. Test automatically submitted.');
        }

        return view('school.online_test.take_exam', compact('test', 'attempt', 'timeRemainingSeconds'));
    }

    /**
     * Submit CBT Exam
     */
    public function submitExam(Request $request, $id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $student = $this->getLoggedInStudent();
        if (!$student) {
            return response()->json(['success' => false, 'message' => 'Student session invalid.'], 400);
        }

        $attempt = StudentTestAttempt::where('test_id', $id)
            ->where('student_id', $student->id)
            ->whereNull('submitted_at')
            ->first();

        if (!$attempt) {
            return response()->json(['success' => false, 'message' => 'No active test session found.'], 404);
        }

        $test = OnlineTest::with('questions')->findOrFail($id);

        // Save submitted answers JSON
        $answers = $request->input('answers', []);
        $attempt->answers = $answers;

        return $this->finalizeSubmission($attempt, $test);
    }

    /**
     * Result Analysis & Rankings Dashboard
     */
    public function results(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();
        $role = session('school_user_role');

        $classes = SchoolClass::where('branch_id', $branchId)->get();
        $tests = OnlineTest::where('branch_id', $branchId)->where('session_id', $sessionId)->get();

        if ($role === 'Student') {
            $student = $this->getLoggedInStudent();
            if (!$student) return redirect()->route('school.dashboard')->with('error', 'Student profile not found.');

            $attempts = StudentTestAttempt::where('student_id', $student->id)
                ->where('branch_id', $branchId)
                ->where('session_id', $sessionId)
                ->with(['test'])
                ->latest()
                ->get();

            return view('school.online_test.student_results', compact('attempts'));
        }

        // Staff: View detailed attempts + perform subjective grading & rank generation
        $query = StudentTestAttempt::where('branch_id', $branchId)
            ->where('session_id', $sessionId)
            ->with(['student', 'test']);

        if ($request->filled('test_id')) {
            $query->where('test_id', $request->test_id);
        }
        if ($request->filled('class_id')) {
            $classId = $request->class_id;
            $query->whereHas('student.currentAcademic', function ($q) use ($classId) {
                $q->where('class_id', $classId);
            });
        }

        $attempts = $query->latest()->get();

        return view('school.online_test.result_analysis', compact('attempts', 'classes', 'tests'));
    }

    /**
     * Manual grading for subjective answers
     */
    public function evaluateAttempt(Request $request, $attempt_id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $attempt = StudentTestAttempt::with('test.questions')->findOrFail($attempt_id);
        
        $request->validate([
            'marks' => 'required|array',
            'feedback' => 'nullable|string',
        ]);

        $marksInput = $request->input('marks'); // format: {question_id: mark_value}
        
        $obtainedMarks = 0.00;
        $test = $attempt->test;
        $answers = $attempt->answers ?? [];

        foreach ($test->questions as $q) {
            $qId = $q->id;
            $pivotMarks = $q->pivot->marks ?? $q->marks;

            if ($q->question_type === 'mcq') {
                $studentAns = isset($answers[$qId]) ? trim($answers[$qId]) : null;
                $correctAns = trim($q->correct_option);

                if ($studentAns === $correctAns) {
                    $obtainedMarks += $pivotMarks;
                } else if (!empty($studentAns) && $test->has_negative_marking) {
                    $obtainedMarks -= $test->negative_mark;
                }
            } else {
                // Subjective grading input
                $mark = isset($marksInput[$qId]) ? floatval($marksInput[$qId]) : 0.00;
                $mark = min($pivotMarks, max(0, $mark)); // bounds constraint
                $obtainedMarks += $mark;
            }
        }

        $obtainedMarks = max(0, $obtainedMarks);
        $percentage = $test->total_marks > 0 ? ($obtainedMarks / $test->total_marks) * 100 : 0;

        // Grade mapping
        $grade = Grade::where('branch_id', $attempt->branch_id)
            ->where('min_mark', '<=', $percentage)
            ->where('max_mark', '>=', $percentage)
            ->value('grade_name') ?? 'N/A';

        $attempt->update([
            'obtained_marks' => $obtainedMarks,
            'percentage' => $percentage,
            'grade' => $grade,
            'is_evaluated' => true,
            'result_status' => $obtainedMarks >= $test->passing_marks ? 'pass' : 'fail',
            'feedback' => $request->feedback,
        ]);

        AuditLogController::log('online_test', 'evaluate', 'Evaluated test attempt ID: ' . $attempt_id);

        return response()->json(['success' => true, 'message' => 'Attempt evaluated and marks stored.']);
    }

    /**
     * Generate ranks for a test
     */
    public function generateRanks(Request $request, $test_id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        try {
            $attempts = StudentTestAttempt::where('test_id', $test_id)
                ->where('is_evaluated', true)
                ->orderBy('obtained_marks', 'desc')
                ->get();

            if ($attempts->isEmpty()) {
                return response()->json(['success' => false, 'message' => 'No evaluated attempts found for ranking.']);
            }

            $currentRank = 1;
            $prevMarks = -1;

            foreach ($attempts as $index => $attempt) {
                if ($attempt->obtained_marks != $prevMarks) {
                    $currentRank = $index + 1;
                    $prevMarks = $attempt->obtained_marks;
                }
                $attempt->rank = $currentRank;
                $attempt->save();
            }

            AuditLogController::log('online_test', 'ranking', 'Generated rankings for test ID: ' . $test_id);

            return response()->json(['success' => true, 'message' => 'Rankings compiled successfully.']);
        } catch (\Exception $e) {
            Log::error('CBT Ranking Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error generating ranks: ' . $e->getMessage()]);
        }
    }

    /**
     * Finalize and score assessment submission
     */
    private function finalizeSubmission($attempt, $test)
    {
        try {
            $answers = $attempt->answers ?? [];
            if (is_string($answers)) {
                $answers = json_decode($answers, true) ?? [];
            } else if (is_object($answers)) {
                $answers = (array)$answers;
            }

            $obtainedMarks = 0.00;
            $hasSubjective = false;

            foreach ($test->questions as $q) {
                $qId = $q->id;
                $pivotMarks = $q->pivot->marks ?? $q->marks;

                if ($q->question_type === 'mcq') {
                    $studentAns = isset($answers[$qId]) ? trim($answers[$qId]) : null;
                    $correctAns = trim($q->correct_option);

                    if ($studentAns === $correctAns) {
                        $obtainedMarks += $pivotMarks;
                    } else if (!empty($studentAns) && $test->has_negative_marking) {
                        $obtainedMarks -= $test->negative_mark;
                    }
                } else {
                    $hasSubjective = true;
                }
            }

            $obtainedMarks = max(0, $obtainedMarks);
            $percentage = $test->total_marks > 0 ? ($obtainedMarks / $test->total_marks) * 100 : 0;

            $isEvaluated = !$hasSubjective;
            
            $resultStatus = 'pending';
            if ($isEvaluated) {
                $resultStatus = $obtainedMarks >= $test->passing_marks ? 'pass' : 'fail';
            }

            $grade = null;
            if ($isEvaluated) {
                $grade = \App\Models\Grade::where('branch_id', $attempt->branch_id)
                    ->where('min_mark', '<=', $percentage)
                    ->where('max_mark', '>=', $percentage)
                    ->value('grade_name') ?? 'N/A';
            }

            $attempt->update([
                'submitted_at' => now(),
                'obtained_marks' => $obtainedMarks,
                'total_marks' => $test->total_marks,
                'percentage' => $percentage,
                'grade' => $grade,
                'is_evaluated' => $isEvaluated,
                'result_status' => $resultStatus,
            ]);

            AuditLogController::log('online_test', 'submit_exam', 'Submitted test attempt ID: ' . $attempt->id);

            return response()->json([
                'success' => true,
                'message' => 'Assessment submitted successfully.'
            ]);
        } catch (\Exception $e) {
            Log::error('CBT Finalize Submission Error: ' . $e->getMessage());
            return response()->json([
                'success' => false,
                'message' => 'Error finalizing assessment: ' . $e->getMessage()
            ], 500);
        }
    }
}
