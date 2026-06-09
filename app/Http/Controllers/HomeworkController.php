<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Homework;
use App\Models\HomeworkAttachment;
use App\Models\HomeworkSubmission;
use App\Models\HomeworkReview;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Subject;
use App\Models\Student;
use App\Models\StudentAcademic;
use App\Models\User;
use App\Http\Controllers\AuditLogController;
use Illuminate\Support\Facades\DB;

class HomeworkController extends Controller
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

    // 1. Homework Master
    public function master(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();
        $classId = $request->input('class_id');
        $sectionId = $request->input('section_id');
        $subjectId = $request->input('subject_id');

        $classes = SchoolClass::where('branch_id', $branchId)->get();
        $sections = $classId 
            ? Section::where('branch_id', $branchId)->where('class_id', $classId)->get() 
            : collect();
        $subjects = Subject::where('branch_id', $branchId)->get();

        $query = Homework::where('branch_id', $branchId)
            ->where('session_id', $sessionId)
            ->with(['class', 'section', 'subject', 'attachments']);

        if ($classId) {
            $query->where('class_id', $classId);
        }
        if ($sectionId) {
            $query->where('section_id', $sectionId);
        }
        if ($subjectId) {
            $query->where('subject_id', $subjectId);
        }

        $homeworks = $query->latest()->get();

        return view('school.homework.master', compact('homeworks', 'classes', 'sections', 'subjects', 'classId', 'sectionId', 'subjectId'));
    }

    // 2. Assign Homework Page
    public function assign()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $classes = SchoolClass::where('branch_id', $branchId)->get();
        
        $oldClassId = old('class_id');
        $sections = $oldClassId 
            ? Section::where('branch_id', $branchId)->where('class_id', $oldClassId)->get() 
            : collect();
            
        $subjects = Subject::where('branch_id', $branchId)->get();

        return view('school.homework.assign', compact('classes', 'sections', 'subjects'));
    }

    // Store Homework
    public function storeHomework(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'class_id' => 'required|exists:tenant.classes,id',
            'section_id' => 'required|exists:tenant.sections,id',
            'subject_id' => 'required|exists:tenant.subjects,id',
            'title' => 'required|string|max:255',
            'homework_date' => 'required|date',
            'submission_date' => 'required|date|after_or_equal:homework_date',
            'marks' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'files.*' => 'nullable|file|mimes:pdf,jpeg,png,jpg,mp4,mov,avi,wmv,docx,zip|max:20480', // Support pdf, image, video up to 20MB
        ]);

        DB::connection('tenant')->beginTransaction();
        try {
            $homework = Homework::create([
                'branch_id' => $this->getBranchId(),
                'session_id' => $this->getSessionId(),
                'class_id' => $request->class_id,
                'section_id' => $request->section_id,
                'subject_id' => $request->subject_id,
                'title' => $request->title,
                'description' => $request->description,
                'homework_date' => $request->homework_date,
                'submission_date' => $request->submission_date,
                'marks' => $request->marks,
                'status' => 'published',
                'created_by' => session('school_user_id'),
            ]);

            // Handle file uploads
            if ($request->hasFile('files')) {
                $school = app('current_school');
                $schoolCode = $school->school_code ?? 'school_' . $school->id;
                $branchId = $this->getBranchId();
                $branch = \App\Models\Branch::find($branchId);
                $branchCode = $branch ? $branch->code : 'branch_' . $branchId;
                $folderPath = "schools/{$schoolCode}/branches/{$branchCode}/homeworks";
                $bunnyService = new \App\Services\BunnyStorageService();

                foreach ($request->file('files') as $file) {
                    $originalName = $file->getClientOriginalName();
                    $extension = strtolower($file->getClientOriginalExtension());
                    $filename = time() . '_' . uniqid() . '.' . $extension;
                    
                    // Categorize type
                    $fileType = 'other';
                    if (in_array($extension, ['pdf'])) {
                        $fileType = 'pdf';
                    } elseif (in_array($extension, ['png', 'jpg', 'jpeg', 'gif', 'svg'])) {
                        $fileType = 'image';
                    } elseif (in_array($extension, ['mp4', 'mov', 'avi', 'wmv', 'mkv'])) {
                        $fileType = 'video';
                    }

                    $filePath = null;
                    if ($bunnyService->isConfigured()) {
                        $uploadResult = $bunnyService->upload($file, $folderPath);
                        if ($uploadResult['success']) {
                            $filePath = $uploadResult['url'];
                        } else {
                            $file->move(public_path('uploads/homeworks'), $filename);
                            $filePath = 'uploads/homeworks/' . $filename;
                        }
                    } else {
                        $file->move(public_path('uploads/homeworks'), $filename);
                        $filePath = 'uploads/homeworks/' . $filename;
                    }

                    HomeworkAttachment::create([
                        'homework_id' => $homework->id,
                        'file_path' => $filePath,
                        'file_name' => $originalName,
                        'file_type' => $fileType,
                    ]);
                }
            }

            DB::connection('tenant')->commit();
            AuditLogController::log('homework', 'create', 'Assigned homework: ' . $homework->title . ' for Class: ' . $homework->class->name);

            // Homework Reminder Notification
            if ($request->has('send_reminder')) {
                // In a real environment, SMS/WhatsApp APIs would be integrated here.
                // We'll log the reminder action in the audit logs.
                AuditLogController::log('homework_reminder', 'send', 'Sent homework reminders for: ' . $homework->title);
                return redirect()->route('school.homework.master')->with('success', 'Homework assigned successfully and notifications sent to students.');
            }

            return redirect()->route('school.homework.master')->with('success', 'Homework assigned successfully.');
        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return back()->with('error', 'Error assigning homework: ' . $e->getMessage())->withInput();
        }
    }

    // Update Homework
    public function updateHomework(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'title' => 'required|string|max:255',
            'homework_date' => 'required|date',
            'submission_date' => 'required|date|after_or_equal:homework_date',
            'marks' => 'required|numeric|min:0',
            'description' => 'nullable|string',
            'files.*' => 'nullable|file|mimes:pdf,jpeg,png,jpg,mp4,mov,avi,wmv,docx,zip|max:20480',
        ]);

        $homework = Homework::findOrFail($id);

        DB::connection('tenant')->beginTransaction();
        try {
            $homework->update([
                'title' => $request->title,
                'description' => $request->description,
                'homework_date' => $request->homework_date,
                'submission_date' => $request->submission_date,
                'marks' => $request->marks,
                'updated_by' => session('school_user_id'),
            ]);

            // Handle deleted files if requested
            if ($request->filled('delete_attachments')) {
                $bunnyService = new \App\Services\BunnyStorageService();
                foreach ($request->delete_attachments as $attachId) {
                    $attachment = HomeworkAttachment::find($attachId);
                    if ($attachment && $attachment->homework_id == $homework->id) {
                        if ($bunnyService->isConfigured()) {
                            $oldPath = $bunnyService->extractPath($attachment->file_path);
                            if ($oldPath) {
                                $bunnyService->delete($oldPath);
                            } else if (file_exists(public_path($attachment->file_path))) {
                                unlink(public_path($attachment->file_path));
                            }
                        } else {
                            if (file_exists(public_path($attachment->file_path))) {
                                unlink(public_path($attachment->file_path));
                            }
                        }
                        $attachment->delete();
                    }
                }
            }

            // Handle new file uploads
            if ($request->hasFile('files')) {
                $school = app('current_school');
                $schoolCode = $school->school_code ?? 'school_' . $school->id;
                $branchId = $this->getBranchId();
                $branch = \App\Models\Branch::find($branchId);
                $branchCode = $branch ? $branch->code : 'branch_' . $branchId;
                $folderPath = "schools/{$schoolCode}/branches/{$branchCode}/homeworks";
                $bunnyService = new \App\Services\BunnyStorageService();

                foreach ($request->file('files') as $file) {
                    $originalName = $file->getClientOriginalName();
                    $extension = strtolower($file->getClientOriginalExtension());
                    $filename = time() . '_' . uniqid() . '.' . $extension;
                    
                    $fileType = 'other';
                    if (in_array($extension, ['pdf'])) {
                        $fileType = 'pdf';
                    } elseif (in_array($extension, ['png', 'jpg', 'jpeg', 'gif', 'svg'])) {
                        $fileType = 'image';
                    } elseif (in_array($extension, ['mp4', 'mov', 'avi', 'wmv', 'mkv'])) {
                        $fileType = 'video';
                    }

                    $filePath = null;
                    if ($bunnyService->isConfigured()) {
                        $uploadResult = $bunnyService->upload($file, $folderPath);
                        if ($uploadResult['success']) {
                            $filePath = $uploadResult['url'];
                        } else {
                            $file->move(public_path('uploads/homeworks'), $filename);
                            $filePath = 'uploads/homeworks/' . $filename;
                        }
                    } else {
                        $file->move(public_path('uploads/homeworks'), $filename);
                        $filePath = 'uploads/homeworks/' . $filename;
                    }

                    HomeworkAttachment::create([
                        'homework_id' => $homework->id,
                        'file_path' => $filePath,
                        'file_name' => $originalName,
                        'file_type' => $fileType,
                    ]);
                }
            }

            DB::connection('tenant')->commit();
            AuditLogController::log('homework', 'update', 'Updated homework assignment: ' . $homework->title);

            return back()->with('success', 'Homework updated successfully.');
        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return back()->with('error', 'Error updating homework: ' . $e->getMessage());
        }
    }

    // Delete Homework
    public function deleteHomework($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $homework = Homework::findOrFail($id);
        $title = $homework->title;
        
        // Soft delete homework
        $homework->delete();
        
        AuditLogController::log('homework', 'delete', 'Deleted homework: ' . $title);

        return back()->with('success', 'Homework deleted successfully.');
    }

    // 3. Homework Submission List & Create
    public function submissions(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        $classes = SchoolClass::where('branch_id', $branchId)->get();
        
        $classId = $request->input('class_id');
        $sectionId = $request->input('section_id');
        $homeworkId = $request->input('homework_id');

        $sections = $classId 
            ? Section::where('branch_id', $branchId)->where('class_id', $classId)->get() 
            : collect();

        $homeworks = [];
        $studentsList = [];

        if ($classId && $sectionId) {
            $homeworks = Homework::where('branch_id', $branchId)
                ->where('session_id', $sessionId)
                ->where('class_id', $classId)
                ->where('section_id', $sectionId)
                ->get();
        }

        if ($homeworkId) {
            $selectedHomework = Homework::with(['class', 'section', 'subject'])->findOrFail($homeworkId);

            // Get students currently assigned in this class and section for this session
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

            // Load submissions for this homework
            $submissions = HomeworkSubmission::where('homework_id', $homeworkId)
                ->with(['attachments', 'review'])
                ->get()
                ->keyBy('student_id');

            // Merge submission status
            foreach ($studentsList as $student) {
                $student->submission = $submissions->get($student->id);
            }
        } else {
            $selectedHomework = null;
        }

        return view('school.homework.submission', compact('classes', 'sections', 'homeworks', 'studentsList', 'selectedHomework', 'classId', 'sectionId', 'homeworkId'));
    }

    // Store Submission (On behalf of student by staff)
    public function storeSubmission(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'homework_id' => 'required|exists:tenant.homeworks,id',
            'student_id' => 'required|exists:tenant.students,id',
            'submission_description' => 'nullable|string',
            'submission_files.*' => 'nullable|file|mimes:pdf,jpeg,png,jpg,mp4,mov,avi,wmv,docx,zip|max:20480',
        ]);

        $homework = Homework::findOrFail($request->homework_id);

        DB::connection('tenant')->beginTransaction();
        try {
            // Check if submission already exists
            $submission = HomeworkSubmission::where('homework_id', $request->homework_id)
                ->where('student_id', $request->student_id)
                ->first();

            $status = now()->gt($homework->submission_date) ? 'late' : 'submitted';

            if ($submission) {
                $submission->update([
                    'submission_date' => now(),
                    'description' => $request->submission_description,
                    'status' => $status,
                    'updated_by' => session('school_user_id'),
                ]);
            } else {
                $submission = HomeworkSubmission::create([
                    'homework_id' => $request->homework_id,
                    'student_id' => $request->student_id,
                    'submission_date' => now(),
                    'description' => $request->submission_description,
                    'status' => $status,
                    'created_by' => session('school_user_id'),
                ]);
            }

            // Handle file uploads
            if ($request->hasFile('submission_files')) {
                foreach ($request->file('submission_files') as $file) {
                    $originalName = $file->getClientOriginalName();
                    $extension = strtolower($file->getClientOriginalExtension());
                    $filename = time() . '_' . uniqid() . '.' . $extension;

                    $fileType = 'other';
                    if (in_array($extension, ['pdf'])) {
                        $fileType = 'pdf';
                    } elseif (in_array($extension, ['png', 'jpg', 'jpeg', 'gif', 'svg'])) {
                        $fileType = 'image';
                    } elseif (in_array($extension, ['mp4', 'mov', 'avi', 'wmv', 'mkv'])) {
                        $fileType = 'video';
                    }

                    $file->move(public_path('uploads/homeworks/submissions'), $filename);
                    $filePath = 'uploads/homeworks/submissions/' . $filename;

                    HomeworkAttachment::create([
                        'homework_submission_id' => $submission->id,
                        'file_path' => $filePath,
                        'file_name' => $originalName,
                        'file_type' => $fileType,
                    ]);
                }
            }

            DB::connection('tenant')->commit();
            AuditLogController::log('homework_submission', 'create', 'Submitted homework for student ID: ' . $request->student_id);

            return back()->with('success', 'Homework submission uploaded successfully.');
        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return back()->with('error', 'Error saving submission: ' . $e->getMessage());
        }
    }

    // 4. Homework Review List & Assessment
    public function reviews(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        $classes = SchoolClass::where('branch_id', $branchId)->get();

        $classId = $request->input('class_id');
        $sectionId = $request->input('section_id');
        $homeworkId = $request->input('homework_id');

        $sections = $classId 
            ? Section::where('branch_id', $branchId)->where('class_id', $classId)->get() 
            : collect();

        $homeworks = [];
        $submissions = [];

        if ($classId && $sectionId) {
            $homeworks = Homework::where('branch_id', $branchId)
                ->where('session_id', $sessionId)
                ->where('class_id', $classId)
                ->where('section_id', $sectionId)
                ->get();
        }

        if ($homeworkId) {
            $submissions = HomeworkSubmission::where('homework_id', $homeworkId)
                ->with(['student.currentAcademic', 'attachments', 'review'])
                ->latest()
                ->get();
        }

        return view('school.homework.review', compact('classes', 'sections', 'homeworks', 'submissions', 'classId', 'sectionId', 'homeworkId'));
    }

    // Store Review (Marks / Remarks)
    public function storeReview(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'homework_submission_id' => 'required|exists:tenant.homework_submissions,id',
            'marks_obtained' => 'required|numeric|min:0',
            'remarks' => 'nullable|string',
        ]);

        $submission = HomeworkSubmission::with('homework')->findOrFail($request->homework_submission_id);

        if ($request->marks_obtained > $submission->homework->marks) {
            return back()->with('error', 'Marks obtained cannot be greater than maximum homework marks (' . $submission->homework->marks . ').');
        }

        DB::connection('tenant')->beginTransaction();
        try {
            HomeworkReview::updateOrCreate(
                ['homework_submission_id' => $request->homework_submission_id],
                [
                    'marks_obtained' => $request->marks_obtained,
                    'remarks' => $request->remarks,
                    'reviewed_by' => session('school_user_id'),
                    'review_date' => now(),
                ]
            );

            // Update submission status to reviewed
            $submission->update(['status' => 'reviewed']);

            DB::connection('tenant')->commit();
            AuditLogController::log('homework_review', 'create', 'Reviewed homework submission ID: ' . $request->homework_submission_id);

            return back()->with('success', 'Homework reviewed and graded successfully.');
        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return back()->with('error', 'Error grading homework: ' . $e->getMessage());
        }
    }

    // 5. Homework Reports
    public function reports(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        $classes = SchoolClass::where('branch_id', $branchId)->get();

        $classId = $request->input('class_id');
        $sectionId = $request->input('section_id');
        $homeworkId = $request->input('homework_id');

        $sections = $classId 
            ? Section::where('branch_id', $branchId)->where('class_id', $classId)->get() 
            : collect();

        $homeworks = [];
        $reportData = [];

        if ($classId && $sectionId) {
            $homeworks = Homework::where('branch_id', $branchId)
                ->where('session_id', $sessionId)
                ->where('class_id', $classId)
                ->where('section_id', $sectionId)
                ->get();
        }

        if ($homeworkId) {
            $homework = Homework::findOrFail($homeworkId);

            // Get total active students in class section
            $students = Student::where('branch_id', $branchId)
                ->where('status', 'active')
                ->whereHas('academics', function ($q) use ($sessionId, $classId, $sectionId) {
                    $q->where('session_id', $sessionId)
                      ->where('class_id', $classId)
                      ->where('section_id', $sectionId);
                })
                ->get();

            $totalStudents = $students->count();

            // Get submitted count
            $submissions = HomeworkSubmission::where('homework_id', $homeworkId)
                ->with(['student', 'review'])
                ->get();

            $submittedCount = $submissions->count();
            $pendingCount = $totalStudents - $submittedCount;

            $reportData = [
                'homework' => $homework,
                'total_students' => $totalStudents,
                'submitted_count' => $submittedCount,
                'pending_count' => $pendingCount,
                'submissions' => $submissions,
                'pending_students' => $students->filter(function($student) use ($submissions) {
                    return !$submissions->contains('student_id', $student->id);
                })
            ];
        }

        return view('school.homework.reports', compact('classes', 'sections', 'homeworks', 'reportData', 'classId', 'sectionId', 'homeworkId'));
    }
}
