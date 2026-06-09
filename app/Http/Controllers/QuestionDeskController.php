<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\QuestionCategory;
use App\Models\Question;
use App\Models\QuestionReply;
use App\Models\QuestionAttachment;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Student;
use App\Models\User;
use App\Http\Controllers\AuditLogController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class QuestionDeskController extends Controller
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
        if (!$student) {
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
     * Categories CRUD
     */
    public function categories(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();

        if ($request->isMethod('post')) {
            $request->validate([
                'name' => 'required|string|max:255',
            ]);

            QuestionCategory::create([
                'branch_id' => $branchId,
                'name' => $request->name,
            ]);

            AuditLogController::log('doubt_category', 'create', 'Created doubt category: ' . $request->name);
            return back()->with('success', 'Category created successfully.');
        }

        $categories = QuestionCategory::where('branch_id', $branchId)->withCount('questions')->get();
        return view('school.question.category', compact('categories'));
    }

    public function deleteCategory($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $category = QuestionCategory::findOrFail($id);
        $name = $category->name;
        $category->delete();

        AuditLogController::log('doubt_category', 'delete', 'Deleted doubt category: ' . $name);
        return back()->with('success', 'Category deleted successfully.');
    }

    /**
     * Doubts Board List
     */
    public function index(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();
        $role = session('school_user_role');

        $categories = QuestionCategory::where('branch_id', $branchId)->get();
        $subjects = Subject::where('branch_id', $branchId)->get();
        
        $query = Question::where('branch_id', $branchId)
            ->where('session_id', $sessionId)
            ->with(['student', 'category', 'subject', 'replies']);

        if ($role === 'Student') {
            $student = $this->getLoggedInStudent();
            if (!$student) {
                return redirect()->route('school.dashboard')->with('error', 'Student profile not found.');
            }

            $academic = $student->currentAcademic ?? $student->academics()->latest()->first();
            $classId = $academic ? $academic->class_id : 0;

            // Students see: 
            // 1. All public doubts belonging to their class
            // 2. Their own private doubts
            $query->where(function ($q) use ($student, $classId) {
                $q->where(function ($sq) use ($classId) {
                    $sq->where('is_private', false)
                       ->whereHas('student.currentAcademic', function ($ac) use ($classId) {
                           $ac->where('class_id', $classId);
                       });
                })->orWhere('student_id', $student->id);
            });
        }

        // Apply filters
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }
        if ($request->filled('category_id')) {
            $query->where('category_id', $request->category_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        $questions = $query->latest()->get();

        return view('school.question.index', compact('questions', 'categories', 'subjects', 'role'));
    }

    /**
     * Store Doubt
     */
    public function store(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'category_id' => 'required|exists:tenant.question_categories,id',
            'subject_id' => 'required|exists:tenant.subjects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'is_private' => 'nullable|boolean',
            'voice_file' => 'nullable|file|mimes:mp3,wav,ogg,webm,m4a,aac,bin|max:15360', // 15MB audio limit
            'files.*' => 'nullable|file|mimes:pdf,jpeg,png,jpg,gif|max:10240', // 10MB file limit
        ]);

        $student = $this->getLoggedInStudent();
        if (!$student) {
            return back()->with('error', 'Only active students can post doubt questions.')->withInput();
        }

        DB::connection('tenant')->beginTransaction();
        try {
            $voicePath = null;
            if ($request->hasFile('voice_file')) {
                $file = $request->file('voice_file');
                // Force extension to mp3/wav based on original or webm
                $ext = $file->getClientOriginalExtension();
                if ($ext === 'bin' || empty($ext)) {
                    $ext = 'wav'; // Browser recorded blob fallback
                }
                $filename = time() . '_' . uniqid() . '.' . $ext;
                $file->move(public_path('uploads/doubts/voice'), $filename);
                $voicePath = 'uploads/doubts/voice/' . $filename;
            }

            $question = Question::create([
                'branch_id' => $this->getBranchId(),
                'session_id' => $this->getSessionId(),
                'student_id' => $student->id,
                'category_id' => $request->category_id,
                'subject_id' => $request->subject_id,
                'title' => $request->title,
                'description' => $request->description,
                'is_private' => $request->has('is_private') ? (bool)$request->is_private : false,
                'voice_path' => $voicePath,
                'status' => 'pending',
                'created_by' => session('school_user_id'),
            ]);

            // Save image/pdf attachments
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $originalName = $file->getClientOriginalName();
                    $ext = strtolower($file->getClientOriginalExtension());
                    $filename = time() . '_' . uniqid() . '.' . $ext;

                    $fileType = 'other';
                    if ($ext === 'pdf') {
                        $fileType = 'pdf';
                    } elseif (in_array($ext, ['png', 'jpg', 'jpeg', 'gif'])) {
                        $fileType = 'image';
                    }

                    $file->move(public_path('uploads/doubts/attachments'), $filename);
                    $filePath = 'uploads/doubts/attachments/' . $filename;

                    QuestionAttachment::create([
                        'question_id' => $question->id,
                        'file_path' => $filePath,
                        'file_name' => $originalName,
                        'file_type' => $fileType,
                    ]);
                }
            }

            DB::connection('tenant')->commit();
            AuditLogController::log('doubt', 'create', 'Posted doubt question: ' . $question->title);

            return redirect()->route('school.question.index')->with('success', 'Doubt question posted successfully.');
        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            Log::error('Doubt Submission Error: ' . $e->getMessage());
            return back()->with('error', 'Error posting doubt: ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Show Thread / Reply page
     */
    public function show($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $question = Question::with([
            'student.currentAcademic.class', 
            'category', 
            'subject', 
            'attachments', 
            'replies.user', 
            'replies.student', 
            'replies.attachments'
        ])->findOrFail($id);

        $role = session('school_user_role');

        // Automatically mark as 'active' if a teacher/staff views a pending question
        if ($role !== 'Student' && $question->status === 'pending') {
            $question->update(['status' => 'active']);
            AuditLogController::log('doubt', 'view', 'Teacher activated doubt: ' . $question->title);
        }

        return view('school.question.show', compact('question', 'role'));
    }

    /**
     * Reply to doubt
     */
    public function storeReply(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'reply_text' => 'nullable|string|required_without_all:voice_file,files',
            'voice_file' => 'nullable|file|mimes:mp3,wav,ogg,webm,m4a,aac,bin|max:15360',
            'files.*' => 'nullable|file|mimes:pdf,jpeg,png,jpg,gif|max:10240',
        ]);

        $question = Question::findOrFail($id);
        $role = session('school_user_role');
        $userId = session('school_user_id');

        $student = null;
        $staffId = null;

        if ($role === 'Student') {
            $student = $this->getLoggedInStudent();
            if (!$student || $question->student_id !== $student->id) {
                return back()->with('error', 'You are not authorized to reply to this thread.');
            }
        } else {
            $staffId = $userId;
        }

        DB::connection('tenant')->beginTransaction();
        try {
            $voicePath = null;
            if ($request->hasFile('voice_file')) {
                $file = $request->file('voice_file');
                $ext = $file->getClientOriginalExtension();
                if ($ext === 'bin' || empty($ext)) {
                    $ext = 'wav';
                }
                $filename = time() . '_' . uniqid() . '.' . $ext;
                $file->move(public_path('uploads/doubts/voice'), $filename);
                $voicePath = 'uploads/doubts/voice/' . $filename;
            }

            $reply = QuestionReply::create([
                'question_id' => $question->id,
                'user_id' => $staffId,
                'student_id' => $student ? $student->id : null,
                'reply_text' => $request->reply_text,
                'voice_path' => $voicePath,
            ]);

            // Save reply attachments
            if ($request->hasFile('files')) {
                foreach ($request->file('files') as $file) {
                    $originalName = $file->getClientOriginalName();
                    $ext = strtolower($file->getClientOriginalExtension());
                    $filename = time() . '_' . uniqid() . '.' . $ext;

                    $fileType = 'other';
                    if ($ext === 'pdf') {
                        $fileType = 'pdf';
                    } elseif (in_array($ext, ['png', 'jpg', 'jpeg', 'gif'])) {
                        $fileType = 'image';
                    }

                    $file->move(public_path('uploads/doubts/attachments'), $filename);
                    $filePath = 'uploads/doubts/attachments/' . $filename;

                    QuestionAttachment::create([
                        'question_reply_id' => $reply->id,
                        'file_path' => $filePath,
                        'file_name' => $originalName,
                        'file_type' => $fileType,
                    ]);
                }
            }

            // Keep the doubt active if a new student reply arrives
            if ($role === 'Student' && $question->status === 'solved') {
                $question->update(['status' => 'active']);
            }

            DB::connection('tenant')->commit();
            AuditLogController::log('doubt_reply', 'create', 'Replied to doubt question ID: ' . $question->id);

            return back()->with('success', 'Reply posted successfully.');
        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            Log::error('Doubt Reply Submission Error: ' . $e->getMessage());
            return back()->with('error', 'Error posting reply: ' . $e->getMessage());
        }
    }

    /**
     * Resolve Doubt / Mark as Solved
     */
    public function resolve($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $question = Question::findOrFail($id);
        $role = session('school_user_role');

        if ($role === 'Student') {
            $student = $this->getLoggedInStudent();
            if (!$student || $question->student_id !== $student->id) {
                return back()->with('error', 'You are not authorized to resolve this doubt.');
            }
        }

        $question->update(['status' => 'solved']);
        AuditLogController::log('doubt', 'resolve', 'Marked doubt question as solved: ' . $question->title);

        return back()->with('success', 'Doubt question resolved and marked as solved.');
    }

    /**
     * Reports / Analytics
     */
    public function reports(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        $classes = SchoolClass::where('branch_id', $branchId)->get();
        $subjects = Subject::where('branch_id', $branchId)->get();

        $totalQuestions = Question::where('branch_id', $branchId)->where('session_id', $sessionId)->count();
        $solvedQuestions = Question::where('branch_id', $branchId)->where('session_id', $sessionId)->where('status', 'solved')->count();
        $pendingQuestions = Question::where('branch_id', $branchId)->where('session_id', $sessionId)->where('status', 'pending')->count();
        $activeQuestions = Question::where('branch_id', $branchId)->where('session_id', $sessionId)->where('status', 'active')->count();

        $unsolvedQuestions = $pendingQuestions + $activeQuestions;
        $solvedRatio = $totalQuestions > 0 ? round(($solvedQuestions / $totalQuestions) * 100) : 0;

        // Group by category counts
        $categoryBreakdown = Question::where('questions.branch_id', $branchId)
            ->where('questions.session_id', $sessionId)
            ->join('question_categories', 'questions.category_id', '=', 'question_categories.id')
            ->select('question_categories.name as category_name', DB::raw('count(questions.id) as total'))
            ->groupBy('question_categories.name')
            ->get();

        // Group by subject counts
        $subjectBreakdown = Question::where('questions.branch_id', $branchId)
            ->where('questions.session_id', $sessionId)
            ->join('subjects', 'questions.subject_id', '=', 'subjects.id')
            ->select('subjects.name as subject_name', DB::raw('count(questions.id) as total'))
            ->groupBy('subjects.name')
            ->get();

        // Get details list
        $query = Question::where('branch_id', $branchId)
            ->where('session_id', $sessionId)
            ->with(['student.currentAcademic.class', 'category', 'subject', 'replies']);

        if ($request->filled('class_id')) {
            $classId = $request->class_id;
            $query->whereHas('student.currentAcademic', function ($q) use ($classId) {
                $q->where('class_id', $classId);
            });
        }
        if ($request->filled('subject_id')) {
            $query->where('subject_id', $request->subject_id);
        }

        $logs = $query->latest()->get();

        return view('school.question.reports', compact(
            'logs', 'classes', 'subjects', 
            'totalQuestions', 'solvedQuestions', 'unsolvedQuestions', 'solvedRatio',
            'categoryBreakdown', 'subjectBreakdown'
        ));
    }
}
