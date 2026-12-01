<?php

namespace App\Http\Controllers\Api\School;

use App\Http\Controllers\Controller;
use App\Models\AcademicSession;
use App\Models\Branch;
use App\Models\Homework;
use App\Models\HomeworkSubmission;
use App\Models\LiveClass;
use App\Models\LiveClassRecording;
use App\Models\OnlineTest;
use App\Models\OnlineTestAttempt;
use App\Models\Question;
use App\Models\QuestionBank;
use App\Models\QuestionCategory;
use App\Models\QuestionReply;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\VideoAssignment;
use App\Models\VideoCategory;
use App\Models\VideoClass;
use App\Models\VideoPlaylist;
use Illuminate\Http\Request;

class LmsApiController extends Controller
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

    // ─── Homework ───────────────────────────────────────────────
    public function homeworks()
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        return response()->json([
            'items' => Homework::where('branch_id', $bid)->with(['schoolClass', 'section', 'subject'])->latest('id')->get(),
            'classes' => SchoolClass::where('branch_id', $bid)->get(['id', 'name']),
            'sections' => Section::where('branch_id', $bid)->get(['id', 'name', 'class_id']),
            'subjects' => Subject::where('branch_id', $bid)->get(['id', 'name']),
        ]);
    }

    public function storeHomework(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['title' => 'required|string', 'class_id' => 'required|integer']);
        $item = Homework::create($request->all() + [
            'branch_id' => $this->branchId(),
            'session_id' => $this->sessionId(),
            'created_by' => session('school_user_id'),
        ]);
        return response()->json(['message' => 'Homework assigned successfully.', 'item' => $item], 201);
    }

    public function updateHomework(Request $request, int $id)
    {
        $this->ensureAuth();
        $item = Homework::findOrFail($id);
        $item->update($request->all());
        return response()->json(['message' => 'Homework updated.', 'item' => $item]);
    }

    public function destroyHomework(int $id)
    {
        $this->ensureAuth();
        Homework::findOrFail($id)->delete();
        return response()->json(['message' => 'Homework deleted.']);
    }

    public function homeworkSubmissions()
    {
        $this->ensureAuth();
        return response()->json([
            'items' => HomeworkSubmission::where('branch_id', $this->branchId())->with(['homework', 'student'])->latest('id')->get(),
        ]);
    }

    public function reviewSubmission(Request $request, int $id)
    {
        $this->ensureAuth();
        $sub = HomeworkSubmission::findOrFail($id);
        $sub->update([
            'status' => $request->status ?? 'reviewed',
            'remarks' => $request->remarks,
            'marks' => $request->marks,
        ]);
        return response()->json(['message' => 'Submission reviewed.', 'item' => $sub]);
    }

    // ─── Question Desk (Doubts) ─────────────────────────────────
    public function questions()
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        return response()->json([
            'items' => Question::where('branch_id', $bid)->with(['category', 'subject', 'replies'])->latest('id')->get(),
            'categories' => QuestionCategory::where('branch_id', $bid)->get(['id', 'name']),
            'subjects' => Subject::where('branch_id', $bid)->get(['id', 'name']),
        ]);
    }

    public function storeQuestion(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['title' => 'required|string']);
        $item = Question::create($request->all() + [
            'branch_id' => $this->branchId(),
            'user_id' => session('school_user_id'),
            'status' => 'open',
        ]);
        return response()->json(['message' => 'Question posted.', 'item' => $item], 201);
    }

    public function replyQuestion(Request $request, int $id)
    {
        $this->ensureAuth();
        $request->validate(['reply' => 'required|string']);
        $reply = QuestionReply::create([
            'question_id' => $id,
            'user_id' => session('school_user_id'),
            'reply' => $request->reply,
        ]);
        if ($request->boolean('resolve')) {
            Question::where('id', $id)->update(['status' => 'resolved']);
        }
        return response()->json(['message' => 'Reply posted.', 'item' => $reply]);
    }

    public function questionCategories()
    {
        $this->ensureAuth();
        return response()->json(['items' => QuestionCategory::where('branch_id', $this->branchId())->get()]);
    }

    public function storeQuestionCategory(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['name' => 'required|string']);
        $item = QuestionCategory::create(['branch_id' => $this->branchId(), 'name' => $request->name]);
        return response()->json(['message' => 'Category added.', 'item' => $item], 201);
    }

    public function destroyQuestionCategory(int $id)
    {
        $this->ensureAuth();
        QuestionCategory::findOrFail($id)->delete();
        return response()->json(['message' => 'Category deleted.']);
    }

    // ─── Video Class ────────────────────────────────────────────
    public function videoModule(string $type)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        return match ($type) {
            'categories' => response()->json(['items' => VideoCategory::where('branch_id', $bid)->latest('id')->get()]),
            'library' => response()->json([
                'items' => VideoClass::where('branch_id', $bid)->with(['category', 'subject'])->latest('id')->get(),
                'categories' => VideoCategory::where('branch_id', $bid)->get(['id', 'name']),
                'subjects' => Subject::where('branch_id', $bid)->get(['id', 'name']),
            ]),
            'playlists' => response()->json([
                'items' => VideoPlaylist::where('branch_id', $bid)->latest('id')->get(),
            ]),
            'assign' => response()->json([
                'items' => VideoAssignment::where('branch_id', $bid)->with(['video', 'schoolClass'])->latest('id')->get(),
                'videos' => VideoClass::where('branch_id', $bid)->get(['id', 'title']),
                'classes' => SchoolClass::where('branch_id', $bid)->get(['id', 'name']),
            ]),
            default => abort(404),
        };
    }

    public function storeVideoModule(Request $request, string $type)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        $model = match ($type) {
            'categories' => VideoCategory::class,
            'library' => VideoClass::class,
            'playlists' => VideoPlaylist::class,
            'assign' => VideoAssignment::class,
            default => abort(404),
        };
        $item = $model::create($request->all() + ['branch_id' => $bid, 'created_by' => session('school_user_id')]);
        return response()->json(['message' => 'Saved successfully.', 'item' => $item], 201);
    }

    public function updateVideoModule(Request $request, string $type, int $id)
    {
        $this->ensureAuth();
        $model = match ($type) {
            'categories' => VideoCategory::class,
            'library' => VideoClass::class,
            'playlists' => VideoPlaylist::class,
            'assign' => VideoAssignment::class,
            default => abort(404),
        };
        $item = $model::findOrFail($id);
        $item->update($request->all());
        return response()->json(['message' => 'Updated successfully.', 'item' => $item]);
    }

    public function destroyVideoModule(string $type, int $id)
    {
        $this->ensureAuth();
        $model = match ($type) {
            'categories' => VideoCategory::class,
            'library' => VideoClass::class,
            'playlists' => VideoPlaylist::class,
            'assign' => VideoAssignment::class,
            default => abort(404),
        };
        $model::findOrFail($id)->delete();
        return response()->json(['message' => 'Deleted successfully.']);
    }

    // ─── Live Class ─────────────────────────────────────────────
    public function liveClasses()
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        return response()->json([
            'items' => LiveClass::where('branch_id', $bid)->with(['schoolClass', 'subject'])->latest('id')->get(),
            'classes' => SchoolClass::where('branch_id', $bid)->get(['id', 'name']),
            'subjects' => Subject::where('branch_id', $bid)->get(['id', 'name']),
        ]);
    }

    public function storeLiveClass(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['title' => 'required|string']);
        $item = LiveClass::create($request->all() + ['branch_id' => $this->branchId(), 'created_by' => session('school_user_id')]);
        return response()->json(['message' => 'Live class scheduled.', 'item' => $item], 201);
    }

    public function destroyLiveClass(int $id)
    {
        $this->ensureAuth();
        LiveClass::findOrFail($id)->delete();
        return response()->json(['message' => 'Live class deleted.']);
    }

    public function liveRecordings()
    {
        $this->ensureAuth();
        return response()->json([
            'items' => LiveClassRecording::where('branch_id', $this->branchId())->with('liveClass')->latest('id')->get(),
            'live_classes' => LiveClass::where('branch_id', $this->branchId())->get(['id', 'title']),
        ]);
    }

    public function storeLiveRecording(Request $request)
    {
        $this->ensureAuth();
        $item = LiveClassRecording::create($request->all() + ['branch_id' => $this->branchId()]);
        return response()->json(['message' => 'Recording saved.', 'item' => $item], 201);
    }

    public function destroyLiveRecording(int $id)
    {
        $this->ensureAuth();
        LiveClassRecording::findOrFail($id)->delete();
        return response()->json(['message' => 'Recording deleted.']);
    }

    // ─── Online Test / CBT ──────────────────────────────────────
    public function questionBank()
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        return response()->json([
            'items' => QuestionBank::where('branch_id', $bid)->with(['schoolClass', 'subject'])->latest('id')->get(),
            'classes' => SchoolClass::where('branch_id', $bid)->get(['id', 'name']),
            'subjects' => Subject::where('branch_id', $bid)->get(['id', 'name']),
        ]);
    }

    public function storeQuestionBank(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['question_text' => 'required|string']);
        $item = QuestionBank::create($request->all() + ['branch_id' => $this->branchId(), 'created_by' => session('school_user_id')]);
        return response()->json(['message' => 'Question added to bank.', 'item' => $item], 201);
    }

    public function updateQuestionBank(Request $request, int $id)
    {
        $this->ensureAuth();
        $item = QuestionBank::findOrFail($id);
        $item->update($request->all());
        return response()->json(['message' => 'Question updated.', 'item' => $item]);
    }

    public function destroyQuestionBank(int $id)
    {
        $this->ensureAuth();
        QuestionBank::findOrFail($id)->delete();
        return response()->json(['message' => 'Question deleted.']);
    }

    public function onlineTests(Request $request)
    {
        $this->ensureAuth();
        $bid = $this->branchId();
        $q = OnlineTest::where('branch_id', $bid)->with(['schoolClass', 'subject']);
        if ($type = $request->query('type')) {
            $q->where('test_type', $type);
        }
        return response()->json([
            'items' => $q->latest('id')->get(),
            'classes' => SchoolClass::where('branch_id', $bid)->get(['id', 'name']),
            'subjects' => Subject::where('branch_id', $bid)->get(['id', 'name']),
        ]);
    }

    public function storeOnlineTest(Request $request)
    {
        $this->ensureAuth();
        $request->validate(['title' => 'required|string']);
        $item = OnlineTest::create($request->all() + ['branch_id' => $this->branchId(), 'created_by' => session('school_user_id')]);
        return response()->json(['message' => 'Online test created.', 'item' => $item], 201);
    }

    public function updateOnlineTest(Request $request, int $id)
    {
        $this->ensureAuth();
        $item = OnlineTest::findOrFail($id);
        $item->update($request->all());
        return response()->json(['message' => 'Online test updated.', 'item' => $item]);
    }

    public function destroyOnlineTest(int $id)
    {
        $this->ensureAuth();
        OnlineTest::findOrFail($id)->delete();
        return response()->json(['message' => 'Online test deleted.']);
    }

    public function testResults()
    {
        $this->ensureAuth();
        return response()->json([
            'items' => OnlineTestAttempt::where('branch_id', $this->branchId())->with(['test', 'student'])->latest('id')->get(),
        ]);
    }
}

