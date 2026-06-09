<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\VideoCategory;
use App\Models\VideoPlaylist;
use App\Models\VideoClass;
use App\Models\VideoAssignment;
use App\Models\VideoWatchLog;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Student;
use App\Services\BunnyStreamService;
use App\Http\Controllers\AuditLogController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class VideoController extends Controller
{
    private BunnyStreamService $bunnyStream;

    public function __construct(BunnyStreamService $bunnyStream)
    {
        $this->bunnyStream = $bunnyStream;
    }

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

    // 1. Video Categories
    public function categories(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $categories = VideoCategory::where('branch_id', $branchId)->latest()->get();

        return view('school.video.category', compact('categories'));
    }

    public function storeCategory(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        try {
            $category = VideoCategory::create([
                'branch_id' => $this->getBranchId(),
                'name' => $request->name,
                'description' => $request->description,
                'created_by' => session('school_user_id'),
            ]);

            AuditLogController::log('video_category', 'create', 'Created video category: ' . $category->name);
            return redirect()->route('school.video.category')->with('success', 'Video category created successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error creating category: ' . $e->getMessage())->withInput();
        }
    }

    public function updateCategory(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
        ]);

        try {
            $category = VideoCategory::findOrFail($id);
            $category->update([
                'name' => $request->name,
                'description' => $request->description,
                'updated_by' => session('school_user_id'),
            ]);

            AuditLogController::log('video_category', 'update', 'Updated video category: ' . $category->name);
            return redirect()->route('school.video.category')->with('success', 'Video category updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error updating category: ' . $e->getMessage());
        }
    }

    public function deleteCategory($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        try {
            $category = VideoCategory::findOrFail($id);
            $category->delete();

            AuditLogController::log('video_category', 'delete', 'Deleted video category: ' . $category->name);
            return redirect()->route('school.video.category')->with('success', 'Video category deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error deleting category: ' . $e->getMessage());
        }
    }

    // 2. Video Library (Recorded Classes)
    public function library(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $classId = $request->input('class_id');
        $subjectId = $request->input('subject_id');
        $categoryId = $request->input('category_id');

        $classes = SchoolClass::where('branch_id', $branchId)->get();
        $subjects = Subject::where('branch_id', $branchId)->get();
        $categories = VideoCategory::where('branch_id', $branchId)->get();
        $playlists = VideoPlaylist::where('branch_id', $branchId)->get();

        $query = VideoClass::where('branch_id', $branchId)
            ->with(['class', 'subject', 'category', 'playlist']);

        if ($classId) $query->where('class_id', $classId);
        if ($subjectId) $query->where('subject_id', $subjectId);
        if ($categoryId) $query->where('category_id', $categoryId);

        $videos = $query->latest()->get();

        return view('school.video.library', compact('videos', 'classes', 'subjects', 'categories', 'playlists', 'classId', 'subjectId', 'categoryId'));
    }

    public function storeVideo(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'class_id' => 'required|exists:tenant.classes,id',
            'subject_id' => 'required|exists:tenant.subjects,id',
            'category_id' => 'nullable|exists:tenant.video_categories,id',
            'playlist_id' => 'nullable|exists:tenant.video_playlists,id',
            'title' => 'required|string|max:255',
            'chapter_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'video_source' => 'required|string|in:bunny_stream,youtube,vimeo,upload',
            'video_url' => 'nullable|string|required_if:video_source,youtube,vimeo',
            'video_file' => 'nullable|file|mimes:mp4,mov,avi,wmv,mkv|max:102400', // max 100MB
        ]);

        DB::connection('tenant')->beginTransaction();
        try {
            $videoId = null;
            $videoUrl = $request->video_url;

            // Handle Bunny Stream upload
            if ($request->video_source === 'bunny_stream' && $request->hasFile('video_file')) {
                if (!$this->bunnyStream->isConfigured()) {
                    throw new \Exception('Bunny Stream Service is not configured. Please check environment variables.');
                }

                $file = $request->file('video_file');
                $tempPath = $file->getRealPath();
                $title = $request->title;

                // Upload using our stream service
                $uploadResult = $this->bunnyStream->uploadVideo($tempPath, $title);

                if (!$uploadResult['success']) {
                    throw new \Exception('Bunny Stream upload failed: ' . $uploadResult['error']);
                }

                $videoId = $uploadResult['video_id'];
                $videoUrl = $uploadResult['video_url'];
            } elseif ($request->video_source === 'youtube') {
                // Extract video ID from youtube URL
                preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $request->video_url, $match);
                $videoId = $match[1] ?? null;
            } elseif ($request->video_source === 'vimeo') {
                // Extract vimeo ID
                preg_match('%vimeo\.com/(?:video/)?([0-9]+)%i', $request->video_url, $match);
                $videoId = $match[1] ?? null;
            }

            $video = VideoClass::create([
                'branch_id' => $this->getBranchId(),
                'class_id' => $request->class_id,
                'subject_id' => $request->subject_id,
                'category_id' => $request->category_id,
                'playlist_id' => $request->playlist_id,
                'title' => $request->title,
                'chapter_name' => $request->chapter_name,
                'description' => $request->description,
                'video_source' => $request->video_source,
                'video_id' => $videoId,
                'video_url' => $videoUrl,
                'sort_order' => $request->sort_order ?? 0,
                'created_by' => session('school_user_id'),
            ]);

            DB::connection('tenant')->commit();
            AuditLogController::log('video_library', 'create', 'Uploaded recorded class video: ' . $video->title);

            return redirect()->route('school.video.library')->with('success', 'Video recorded class saved successfully.');
        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return back()->with('error', 'Error saving video class: ' . $e->getMessage())->withInput();
        }
    }

    public function updateVideo(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'class_id' => 'required|exists:tenant.classes,id',
            'subject_id' => 'required|exists:tenant.subjects,id',
            'category_id' => 'nullable|exists:tenant.video_categories,id',
            'playlist_id' => 'nullable|exists:tenant.video_playlists,id',
            'title' => 'required|string|max:255',
            'chapter_name' => 'nullable|string|max:255',
            'description' => 'nullable|string',
            'video_source' => 'required|string|in:bunny_stream,youtube,vimeo,upload',
            'video_url' => 'nullable|string',
            'video_file' => 'nullable|file|mimes:mp4,mov,avi,wmv,mkv|max:102400',
        ]);

        $video = VideoClass::findOrFail($id);

        DB::connection('tenant')->beginTransaction();
        try {
            $videoId = $video->video_id;
            $videoUrl = $request->video_url ?? $video->video_url;

            // Handle Bunny Stream upload if new file is supplied
            if ($request->video_source === 'bunny_stream' && $request->hasFile('video_file')) {
                if (!$this->bunnyStream->isConfigured()) {
                    throw new \Exception('Bunny Stream Service is not configured. Please check environment variables.');
                }

                $file = $request->file('video_file');
                $tempPath = $file->getRealPath();
                $title = $request->title;

                $uploadResult = $this->bunnyStream->uploadVideo($tempPath, $title);

                if (!$uploadResult['success']) {
                    throw new \Exception('Bunny Stream upload failed: ' . $uploadResult['error']);
                }

                $videoId = $uploadResult['video_id'];
                $videoUrl = $uploadResult['video_url'];
            } elseif ($request->video_source === 'youtube' && $request->video_url !== $video->video_url) {
                preg_match('%(?:youtube(?:-nocookie)?\.com/(?:[^/]+/.+/|(?:v|e(?:mbed)?)/|.*[?&]v=)|youtu\.be/)([^"&?/ ]{11})%i', $request->video_url, $match);
                $videoId = $match[1] ?? null;
            } elseif ($request->video_source === 'vimeo' && $request->video_url !== $video->video_url) {
                preg_match('%vimeo\.com/(?:video/)?([0-9]+)%i', $request->video_url, $match);
                $videoId = $match[1] ?? null;
            }

            $video->update([
                'class_id' => $request->class_id,
                'subject_id' => $request->subject_id,
                'category_id' => $request->category_id,
                'playlist_id' => $request->playlist_id,
                'title' => $request->title,
                'chapter_name' => $request->chapter_name,
                'description' => $request->description,
                'video_source' => $request->video_source,
                'video_id' => $videoId,
                'video_url' => $videoUrl,
                'sort_order' => $request->sort_order ?? 0,
                'updated_by' => session('school_user_id'),
            ]);

            DB::connection('tenant')->commit();
            AuditLogController::log('video_library', 'update', 'Updated recorded class video: ' . $video->title);

            return redirect()->route('school.video.library')->with('success', 'Video recorded class updated successfully.');
        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return back()->with('error', 'Error updating video class: ' . $e->getMessage())->withInput();
        }
    }

    public function deleteVideo($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        try {
            $video = VideoClass::findOrFail($id);
            $video->delete();

            AuditLogController::log('video_library', 'delete', 'Deleted video recorded class: ' . $video->title);
            return redirect()->route('school.video.library')->with('success', 'Video recorded class deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error deleting video class: ' . $e->getMessage());
        }
    }

    // 3. Playlists
    public function playlists(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $classId = $request->input('class_id');
        $subjectId = $request->input('subject_id');

        $classes = SchoolClass::where('branch_id', $branchId)->get();
        $subjects = Subject::where('branch_id', $branchId)->get();

        $query = VideoPlaylist::where('branch_id', $branchId)->with(['class', 'subject', 'videoClasses']);

        if ($classId) $query->where('class_id', $classId);
        if ($subjectId) $query->where('subject_id', $subjectId);

        $playlists = $query->latest()->get();

        return view('school.video.playlist', compact('playlists', 'classes', 'subjects', 'classId', 'subjectId'));
    }

    public function storePlaylist(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'class_id' => 'required|exists:tenant.classes,id',
            'subject_id' => 'required|exists:tenant.subjects,id',
        ]);

        try {
            $playlist = VideoPlaylist::create([
                'branch_id' => $this->getBranchId(),
                'name' => $request->name,
                'description' => $request->description,
                'class_id' => $request->class_id,
                'subject_id' => $request->subject_id,
                'created_by' => session('school_user_id'),
            ]);

            AuditLogController::log('video_playlist', 'create', 'Created video playlist: ' . $playlist->name);
            return redirect()->route('school.video.playlist')->with('success', 'Video playlist created successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error creating playlist: ' . $e->getMessage())->withInput();
        }
    }

    public function updatePlaylist(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'class_id' => 'required|exists:tenant.classes,id',
            'subject_id' => 'required|exists:tenant.subjects,id',
        ]);

        try {
            $playlist = VideoPlaylist::findOrFail($id);
            $playlist->update([
                'name' => $request->name,
                'description' => $request->description,
                'class_id' => $request->class_id,
                'subject_id' => $request->subject_id,
                'updated_by' => session('school_user_id'),
            ]);

            AuditLogController::log('video_playlist', 'update', 'Updated video playlist: ' . $playlist->name);
            return redirect()->route('school.video.playlist')->with('success', 'Video playlist updated successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error updating playlist: ' . $e->getMessage());
        }
    }

    public function deletePlaylist($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        try {
            $playlist = VideoPlaylist::findOrFail($id);
            $playlist->delete();

            AuditLogController::log('video_playlist', 'delete', 'Deleted video playlist: ' . $playlist->name);
            return redirect()->route('school.video.playlist')->with('success', 'Video playlist deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error deleting playlist: ' . $e->getMessage());
        }
    }

    // 4. Video Assignments
    public function assignments(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();
        $classId = $request->input('class_id');
        $sectionId = $request->input('section_id');

        $classes = SchoolClass::where('branch_id', $branchId)->get();
        $sections = Section::where('branch_id', $branchId)->get();
        $videos = VideoClass::where('branch_id', $branchId)->get();
        $playlists = VideoPlaylist::where('branch_id', $branchId)->get();

        $query = VideoAssignment::where('branch_id', $branchId)
            ->where('session_id', $sessionId)
            ->with(['class', 'section', 'videoClass', 'playlist']);

        if ($classId) $query->where('class_id', $classId);
        if ($sectionId) $query->where('section_id', $sectionId);

        $assignments = $query->latest()->get();

        return view('school.video.assign', compact('assignments', 'classes', 'sections', 'videos', 'playlists', 'classId', 'sectionId'));
    }

    public function storeAssignment(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'class_id' => 'required|exists:tenant.classes,id',
            'section_id' => 'nullable|exists:tenant.sections,id',
            'assign_type' => 'required|string|in:video,playlist',
            'video_class_id' => 'required_if:assign_type,video|nullable|exists:tenant.video_classes,id',
            'video_playlist_id' => 'required_if:assign_type,playlist|nullable|exists:tenant.video_playlists,id',
            'available_from' => 'nullable|date',
            'due_date' => 'nullable|date|after_or_equal:available_from',
        ]);

        try {
            $assignment = VideoAssignment::create([
                'branch_id' => $this->getBranchId(),
                'session_id' => $this->getSessionId(),
                'class_id' => $request->class_id,
                'section_id' => $request->section_id,
                'video_class_id' => $request->assign_type === 'video' ? $request->video_class_id : null,
                'video_playlist_id' => $request->assign_type === 'playlist' ? $request->video_playlist_id : null,
                'available_from' => $request->available_from,
                'due_date' => $request->due_date,
                'created_by' => session('school_user_id'),
            ]);

            $label = $assignment->video_class_id 
                ? 'video class: ' . $assignment->videoClass->title 
                : 'playlist: ' . $assignment->playlist->name;

            AuditLogController::log('video_assignment', 'create', 'Assigned ' . $label . ' to Class: ' . $assignment->class->name);
            return redirect()->route('school.video.assign')->with('success', 'Video assigned successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error creating assignment: ' . $e->getMessage())->withInput();
        }
    }

    public function deleteAssignment($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        try {
            $assignment = VideoAssignment::findOrFail($id);
            $assignment->delete();

            AuditLogController::log('video_assignment', 'delete', 'Deleted video assignment ID: ' . $id);
            return redirect()->route('school.video.assign')->with('success', 'Video assignment deleted successfully.');
        } catch (\Exception $e) {
            return back()->with('error', 'Error deleting assignment: ' . $e->getMessage());
        }
    }

    // 5. Watch Reports
    public function reports(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $classId = $request->input('class_id');
        $videoClassId = $request->input('video_class_id');

        $classes = SchoolClass::where('branch_id', $branchId)->get();
        $videos = VideoClass::where('branch_id', $branchId)->get();

        $query = VideoWatchLog::where('branch_id', $branchId)
            ->with(['student', 'videoClass.class']);

        if ($classId) {
            $query->whereHas('videoClass', function ($q) use ($classId) {
                $q->where('class_id', $classId);
            });
        }

        if ($videoClassId) {
            $query->where('video_class_id', $videoClassId);
        }

        $logs = $query->latest()->get();

        // Get analytics totals
        $totalMinutesWatched = round(VideoWatchLog::where('branch_id', $branchId)->sum('watch_duration') / 60, 1);
        $totalCompleted = VideoWatchLog::where('branch_id', $branchId)->where('completed', true)->count();
        $totalActiveStudents = VideoWatchLog::where('branch_id', $branchId)->distinct('student_id')->count('student_id');

        return view('school.video.reports', compact('logs', 'classes', 'videos', 'classId', 'videoClassId', 'totalMinutesWatched', 'totalCompleted', 'totalActiveStudents'));
    }

    // Ajax endpoint to filter videos by class/subject
    public function getVideosAjax(Request $request)
    {
        if (!$this->checkAuth()) return response()->json([], 401);

        $branchId = $this->getBranchId();
        $classId = $request->class_id;

        $videos = VideoClass::where('branch_id', $branchId)
            ->where('class_id', $classId)
            ->select('id', 'title', 'chapter_name')
            ->get();

        return response()->json($videos);
    }

    // Helper to get logged-in student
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

    // Student Watch Portal: List assigned videos
    public function myVideos(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $student = $this->getLoggedInStudent();
        
        if (!$student) {
            // Fallback for preview/testing if logged in user is admin/staff and has no student link
            $student = Student::where('branch_id', $branchId)->first();
            if (!$student) {
                return redirect()->route('school.dashboard')->with('error', 'No student profile found and no students exist in the system.');
            }
        }

        // Fetch current academic info
        $academic = $student->currentAcademic ?? $student->academics()->latest()->first();
        if (!$academic) {
            return redirect()->route('school.dashboard')->with('error', 'No active academic record found for student: ' . $student->name);
        }

        $classId = $academic->class_id;
        $sectionId = $academic->section_id;

        // Fetch assignments for this class/section and current session
        $assignments = VideoAssignment::where('branch_id', $branchId)
            ->where('session_id', $this->getSessionId())
            ->where('class_id', $classId)
            ->where(function ($q) use ($sectionId) {
                $q->whereNull('section_id')->orWhere('section_id', $sectionId);
            })
            ->where(function ($q) {
                $q->whereNull('available_from')->orWhere('available_from', '<=', now());
            })
            ->get();

        $assignedVideoIds = $assignments->pluck('video_class_id')->filter()->toArray();
        $assignedPlaylistIds = $assignments->pluck('video_playlist_id')->filter()->toArray();

        // Get videos directly assigned or part of assigned playlists
        $videosQuery = VideoClass::where('branch_id', $branchId)
            ->where(function ($q) use ($assignedVideoIds, $assignedPlaylistIds) {
                $q->whereIn('id', $assignedVideoIds);
                if (!empty($assignedPlaylistIds)) {
                    $q->orWhereIn('playlist_id', $assignedPlaylistIds);
                }
            });

        // Filters for subjects & categories/chapters
        $subjectId = $request->input('subject_id');
        $chapterName = $request->input('chapter');

        if ($subjectId) {
            $videosQuery->where('subject_id', $subjectId);
        }
        if ($chapterName) {
            $videosQuery->where('chapter_name', $chapterName);
        }

        $videos = $videosQuery->with(['subject', 'category', 'playlist'])
            ->orderBy('sort_order')
            ->get();

        // Unique subjects and chapters from assigned videos for filters
        $allVideos = VideoClass::where('branch_id', $branchId)
            ->where(function ($q) use ($assignedVideoIds, $assignedPlaylistIds) {
                $q->whereIn('id', $assignedVideoIds);
                if (!empty($assignedPlaylistIds)) {
                    $q->orWhereIn('playlist_id', $assignedPlaylistIds);
                }
            })->get();

        $subjects = Subject::whereIn('id', $allVideos->pluck('subject_id')->unique())->get();
        $chapters = $allVideos->pluck('chapter_name')->filter()->unique();

        // Fetch watch logs
        $watchLogs = VideoWatchLog::where('student_id', $student->id)
            ->whereIn('video_class_id', $videos->pluck('id'))
            ->get()
            ->keyBy('video_class_id');

        foreach ($videos as $video) {
            $log = $watchLogs->get($video->id);
            $video->watch_duration = $log ? $log->watch_duration : 0;
            $video->last_position = $log ? $log->last_position : 0;
            $video->completed = $log ? (bool)$log->completed : false;
        }

        return view('school.video.my_videos', compact('videos', 'student', 'subjects', 'chapters', 'subjectId', 'chapterName'));
    }

    // Ajax endpoint to track watch progress
    public function trackProgress(Request $request)
    {
        if (!$this->checkAuth()) {
            return response()->json(['error' => 'Unauthenticated'], 401);
        }

        $request->validate([
            'video_class_id' => 'required|exists:tenant.video_classes,id',
            'position' => 'nullable|integer',
            'duration' => 'required|integer', // seconds watched in this ping
            'completed' => 'nullable|boolean',
        ]);

        $student = $this->getLoggedInStudent();
        if (!$student) {
            // Fallback for preview/testing
            $student = Student::where('branch_id', $this->getBranchId())->first();
            if (!$student) {
                return response()->json(['error' => 'Student not found.'], 404);
            }
        }

        $log = VideoWatchLog::firstOrNew([
            'branch_id' => $student->branch_id,
            'student_id' => $student->id,
            'video_class_id' => $request->video_class_id,
        ]);

        $log->watch_duration += $request->duration;
        if ($request->has('position')) {
            $log->last_position = $request->position;
        }
        if ($request->completed) {
            $log->completed = true;
        }
        $log->save();

        return response()->json([
            'success' => true,
            'watch_duration' => $log->watch_duration,
            'completed' => $log->completed
        ]);
    }
}
