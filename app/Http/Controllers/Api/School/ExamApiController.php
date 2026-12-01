<?php

namespace App\Http\Controllers\Api\School;

use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\AnnualResult;
use App\Models\Branch;
use App\Models\Exam;
use App\Models\ExamSubject;
use App\Models\Grade;
use App\Models\Mark;
use App\Models\ReportCard;
use App\Models\Result;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\Subject;
use Illuminate\Http\Request;

class ExamApiController extends Controller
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

    // ─── Exam Setup ─────────────────────────────────────────────
    public function exams()
    {
        $this->ensureAuth();
        return response()->json([
            'items' => Exam::where('branch_id', $this->branchId())->with('schoolClass')->latest('id')->get(),
            'classes' => SchoolClass::where('branch_id', $this->branchId())->get(['id', 'name']),
        ]);
    }

    public function storeExam(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['name' => 'required|string']);
        $item = Exam::create($request->all() + [
            'branch_id' => $this->branchId(),
            'session_id' => $this->sessionId(),
            'status' => $request->status ?? 'active',
            'created_by' => session('school_user_id'),
        ]);
        return response()->json(['message' => 'Exam created successfully.', 'item' => $item], 201);
    }

    public function updateExam(Request $request, int $id)
    {
        $this->ensureAuth();
        $item = Exam::findOrFail($id);
        $item->update($request->all() + ['updated_by' => session('school_user_id')]);
        return response()->json(['message' => 'Exam updated successfully.', 'item' => $item]);
    }

    public function destroyExam(int $id)
    {
        $this->ensureAuth();
        Exam::findOrFail($id)->delete();
        return response()->json(['message' => 'Exam deleted successfully.']);
    }

    // ─── Exam Subject Setup ─────────────────────────────────────
    public function examSubjects()
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        return response()->json([
            'items' => ExamSubject::where('branch_id', $bid)->with(['exam', 'schoolClass', 'subject'])->latest('id')->get(),
            'exams' => Exam::where('branch_id', $bid)->get(['id', 'name']),
            'classes' => SchoolClass::where('branch_id', $bid)->get(['id', 'name']),
            'subjects' => Subject::where('branch_id', $bid)->get(['id', 'name']),
        ]);
    }

    public function storeExamSubject(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['exam_id' => 'required|integer', 'subject_id' => 'required|integer']);
        $item = ExamSubject::create($request->all() + [
            'branch_id' => $this->branchId(),
            'session_id' => $this->sessionId(),
            'created_by' => session('school_user_id'),
        ]);
        return response()->json(['message' => 'Exam subject added.', 'item' => $item], 201);
    }

    public function updateExamSubject(Request $request, int $id)
    {
        $this->ensureAuth();
        $item = ExamSubject::findOrFail($id);
        $item->update($request->all());
        return response()->json(['message' => 'Exam subject updated.', 'item' => $item]);
    }

    public function destroyExamSubject(int $id)
    {
        $this->ensureAuth();
        ExamSubject::findOrFail($id)->delete();
        return response()->json(['message' => 'Exam subject deleted.']);
    }

    // ─── Grade Setup ────────────────────────────────────────────
    public function grades()
    {
        $this->ensureAuth();
        return response()->json(['items' => Grade::where('branch_id', $this->branchId())->orderBy('min_percentage', 'desc')->get()]);
    }

    public function storeGrade(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['grade_name' => 'required|string']);
        $item = Grade::create($request->all() + ['branch_id' => $this->branchId()]);
        return response()->json(['message' => 'Grade created.', 'item' => $item], 201);
    }

    public function updateGrade(Request $request, int $id)
    {
        $this->ensureAuth();
        $item = Grade::findOrFail($id);
        $item->update($request->all());
        return response()->json(['message' => 'Grade updated.', 'item' => $item]);
    }

    public function destroyGrade(int $id)
    {
        $this->ensureAuth();
        Grade::findOrFail($id)->delete();
        return response()->json(['message' => 'Grade deleted.']);
    }

    // ─── Marks Entry ────────────────────────────────────────────
    public function marksMeta(Request $request)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        $sid = $this->sessionId();
        $examId = $request->query('exam_id');
        $classId = $request->query('class_id');
        $sectionId = $request->query('section_id');
        $subjectId = $request->query('subject_id');

        $students = [];
        if ($examId && $classId && $subjectId) {
            $q = Student::where('branch_id', $bid)->where('status', 'active')
                ->whereHas('academics', function ($aq) use ($sid, $classId, $sectionId) {
                    $aq->where('session_id', $sid)->where('class_id', $classId);
                    if ($sectionId) $aq->where('section_id', $sectionId);
                })
                ->with(['academics' => fn ($aq) => $aq->where('session_id', $sid)]);
            $students = $q->orderBy('name')->get()->map(function ($st) use ($examId, $subjectId) {
                $mark = Mark::where('exam_id', $examId)->where('student_id', $st->id)->where('subject_id', $subjectId)->first();
                return [
                    'id' => $st->id,
                    'name' => $st->name,
                    'admission_no' => $st->admission_no,
                    'roll_no' => $st->academics->first()?->roll_no ?? '-',
                    'marks_obtained' => $mark?->marks_obtained ?? '',
                    'max_marks' => $mark?->max_marks ?? 100,
                    'is_absent' => (bool) ($mark?->is_absent ?? false),
                    'remarks' => $mark?->remarks ?? '',
                ];
            });
        }

        return response()->json([
            'exams' => Exam::where('branch_id', $bid)->get(['id', 'name']),
            'classes' => SchoolClass::where('branch_id', $bid)->get(['id', 'name']),
            'sections' => Section::where('branch_id', $bid)->get(['id', 'name', 'class_id']),
            'subjects' => Subject::where('branch_id', $bid)->get(['id', 'name']),
            'students' => $students,
        ]);
    }

    public function storeMarks(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['exam_id' => 'required|integer', 'subject_id' => 'required|integer', 'records' => 'required|array']);
        $bid = $this->branchId();
        $sid = $this->sessionId();

        foreach ($request->records as $rec) {
            Mark::updateOrCreate(
                ['exam_id' => $request->exam_id, 'student_id' => $rec['student_id'], 'subject_id' => $request->subject_id],
                [
                    'branch_id' => $bid,
                    'session_id' => $sid,
                    'class_id' => $request->class_id,
                    'marks_obtained' => $rec['marks_obtained'] !== '' ? $rec['marks_obtained'] : 0,
                    'max_marks' => $rec['max_marks'] ?? 100,
                    'is_absent' => (bool) ($rec['is_absent'] ?? false),
                    'remarks' => $rec['remarks'] ?? null,
                    'created_by' => session('school_user_id'),
                ]
            );
        }
        return response()->json(['message' => 'Marks saved successfully.']);
    }

    // ─── Admit Card, Results, Report Card, Ranking, Analytics ───
    public function admitCards(Request $request)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        $examId = $request->query('exam_id');
        $classId = $request->query('class_id');
        $students = [];
        if ($examId && $classId) {
            $students = Student::where('branch_id', $bid)->where('status', 'active')
                ->whereHas('currentAcademic', fn ($q) => $q->where('class_id', $classId))
                ->with(['currentAcademic.schoolClass', 'currentAcademic.section', 'family'])
                ->get();
        }
        return response()->json([
            'exams' => Exam::where('branch_id', $bid)->get(['id', 'name', 'start_date', 'end_date']),
            'classes' => SchoolClass::where('branch_id', $bid)->get(['id', 'name']),
            'exam_subjects' => $examId ? ExamSubject::where('exam_id', $examId)->with('subject')->get() : [],
            'students' => $students,
        ]);
    }

    public function results(Request $request)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        $examId = $request->query('exam_id');
        $q = Result::where('branch_id', $bid)->with(['student', 'exam', 'schoolClass']);
        if ($examId) $q->where('exam_id', $examId);
        return response()->json([
            'items' => $q->orderBy('percentage', 'desc')->get(),
            'exams' => Exam::where('branch_id', $bid)->get(['id', 'name']),
            'classes' => SchoolClass::where('branch_id', $bid)->get(['id', 'name']),
        ]);
    }

    public function generateResults(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['exam_id' => 'required|integer', 'class_id' => 'required|integer']);
        $bid = $this->branchId();
        $sid = $this->sessionId();
        $grades = Grade::where('branch_id', $bid)->orderBy('min_percentage', 'desc')->get();

        $students = Student::where('branch_id', $bid)->where('status', 'active')
            ->whereHas('currentAcademic', fn ($q) => $q->where('class_id', $request->class_id))
            ->get();

        $count = 0;
        foreach ($students as $st) {
            $marks = Mark::where('exam_id', $request->exam_id)->where('student_id', $st->id)->get();
            if ($marks->isEmpty()) continue;
            $obtained = (float) $marks->sum('marks_obtained');
            $max = (float) $marks->sum('max_marks') ?: 100;
            $pct = round(($obtained / $max) * 100, 2);
            $grade = $grades->first(fn ($g) => $pct >= $g->min_percentage && $pct <= $g->max_percentage);

            Result::updateOrCreate(
                ['exam_id' => $request->exam_id, 'student_id' => $st->id],
                [
                    'branch_id' => $bid,
                    'session_id' => $sid,
                    'class_id' => $request->class_id,
                    'total_marks' => $max,
                    'obtained_marks' => $obtained,
                    'percentage' => $pct,
                    'grade' => $grade?->grade_name ?? ($pct >= 33 ? 'P' : 'F'),
                    'status' => $pct >= 33 ? 'pass' : 'fail',
                ]
            );
            $count++;
        }

        // Assign ranks
        $ranked = Result::where('exam_id', $request->exam_id)->where('class_id', $request->class_id)->orderBy('percentage', 'desc')->get();
        foreach ($ranked as $i => $r) {
            $r->update(['rank' => $i + 1]);
        }

        return response()->json(['message' => "Generated results for {$count} students."]);
    }

    public function reportCard(Request $request)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        $examId = $request->query('exam_id');
        $studentId = $request->query('student_id');
        $card = null;

        if ($examId && $studentId) {
            $card = [
                'student' => Student::with(['currentAcademic.schoolClass', 'currentAcademic.section', 'family'])->find($studentId),
                'exam' => Exam::find($examId),
                'marks' => Mark::where('exam_id', $examId)->where('student_id', $studentId)->with('subject')->get(),
                'result' => Result::where('exam_id', $examId)->where('student_id', $studentId)->first(),
            ];
        }

        return response()->json([
            'exams' => Exam::where('branch_id', $bid)->get(['id', 'name']),
            'students' => Student::where('branch_id', $bid)->where('status', 'active')->get(['id', 'name', 'admission_no']),
            'card' => $card,
        ]);
    }

    public function analytics(Request $request)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        $results = Result::where('branch_id', $bid)->get();
        $total = $results->count();
        $passed = $results->where('status', 'pass')->count();
        return response()->json([
            'total_evaluated' => $total,
            'passed' => $passed,
            'failed' => $total - $passed,
            'avg_percentage' => $total ? round($results->avg('percentage'), 2) : 0,
            'toppers' => Result::where('branch_id', $bid)->with(['student', 'exam'])->orderBy('percentage', 'desc')->take(10)->get(),
        ]);
    }

    public function annualResults()
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        return response()->json([
            'items' => AnnualResult::where('branch_id', $bid)->with(['student', 'schoolClass'])->latest('id')->get(),
            'classes' => SchoolClass::where('branch_id', $bid)->get(['id', 'name']),
        ]);
    }
}

