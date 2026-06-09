<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\MessageTemplate;
use App\Models\MessageLog;
use App\Models\NotificationLog;
use App\Models\Student;
use App\Models\User;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Http\Controllers\AuditLogController;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class MessageController extends Controller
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
            return $session ? $session->id : 1;
        }
        return $sessionId;
    }

    /**
     * Templates List and CRUD
     */
    public function templates()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $templates = MessageTemplate::where('branch_id', $branchId)->latest()->get();

        return view('school.messages.templates', compact('templates'));
    }

    public function storeTemplate(Request $request)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate([
            'template_name' => 'required|string|max:255',
            'type' => 'required|in:sms,whatsapp,email,push',
            'subject' => 'required_if:type,email,push|nullable|string|max:255',
            'content' => 'required|string',
        ]);

        try {
            $template = MessageTemplate::create([
                'branch_id' => $this->getBranchId(),
                'template_name' => $request->template_name,
                'type' => $request->type,
                'subject' => $request->subject,
                'content' => $request->content,
                'created_by' => session('school_user_id'),
            ]);

            AuditLogController::log('message_templates', 'create', 'Created template ID: ' . $template->id);

            return response()->json(['success' => true, 'message' => 'Template created successfully.']);
        } catch (\Exception $e) {
            Log::error('Message Template Store Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error saving template: ' . $e->getMessage()]);
        }
    }

    public function updateTemplate(Request $request, $id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate([
            'template_name' => 'required|string|max:255',
            'type' => 'required|in:sms,whatsapp,email,push',
            'subject' => 'required_if:type,email,push|nullable|string|max:255',
            'content' => 'required|string',
        ]);

        try {
            $template = MessageTemplate::findOrFail($id);
            $template->update([
                'template_name' => $request->template_name,
                'type' => $request->type,
                'subject' => $request->subject,
                'content' => $request->content,
            ]);

            AuditLogController::log('message_templates', 'update', 'Updated template ID: ' . $id);

            return response()->json(['success' => true, 'message' => 'Template updated successfully.']);
        } catch (\Exception $e) {
            Log::error('Message Template Update Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error updating template: ' . $e->getMessage()]);
        }
    }

    public function deleteTemplate($id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        try {
            $template = MessageTemplate::findOrFail($id);
            $template->delete();

            AuditLogController::log('message_templates', 'delete', 'Deleted template ID: ' . $id);

            return response()->json(['success' => true, 'message' => 'Template deleted successfully.']);
        } catch (\Exception $e) {
            Log::error('Message Template Delete Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error deleting template: ' . $e->getMessage()]);
        }
    }

    public function fetchTemplatesByType($type)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $templates = MessageTemplate::where('branch_id', $this->getBranchId())
            ->where('type', $type)
            ->get();

        return response()->json($templates);
    }

    /**
     * SMS Gateway Dispatcher
     */
    public function smsGateway(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        
        if ($request->isMethod('post')) {
            $request->validate([
                'send_to' => 'required|string',
                'class_id' => 'required_if:send_to,class_wise,section_wise|nullable|integer',
                'section_id' => 'required_if:send_to,section_wise|nullable|integer',
                'message' => 'required|string',
            ]);

            $recipients = $this->getRecipients($request->send_to, $request->class_id, $request->section_id);

            if ($recipients->isEmpty()) {
                return back()->with('error', 'No recipients found matching the filter criteria.');
            }

            $successCount = 0;
            $failedCount = 0;

            foreach ($recipients as $recipient) {
                $isStaff = ($request->send_to === 'staff');
                $parsedMessage = $this->replacePlaceholders($request->message, $recipient, $isStaff);

                $phone = null;
                $receiverType = 'student';
                $receiverId = $recipient->id;

                if ($isStaff) {
                    $phone = $recipient->mobile;
                    $receiverType = 'staff';
                } elseif ($request->send_to === 'parents') {
                    $family = $recipient->family;
                    if ($family) {
                        $primary = $family->primary_contact;
                        if ($primary === 'mother' && $family->mother_mobile) $phone = $family->mother_mobile;
                        elseif ($primary === 'guardian' && $family->guardian_mobile) $phone = $family->guardian_mobile;
                        else $phone = $family->father_mobile ?? $family->mother_mobile ?? $family->guardian_mobile;
                    }
                    $receiverType = 'parent';
                    $receiverId = $recipient->family_id;
                } else {
                    $phone = $recipient->student_mobile;
                }

                $status = 'sent';
                $errMsg = null;

                if (empty($phone)) {
                    $status = 'failed';
                    $errMsg = 'Recipient mobile number is empty.';
                    $failedCount++;
                } else {
                    $successCount++;
                }

                MessageLog::create([
                    'branch_id' => $branchId,
                    'sender_id' => session('school_user_id'),
                    'receiver_type' => $receiverType,
                    'receiver_id' => $receiverId,
                    'type' => 'sms',
                    'recipient' => $phone ?? 'Unknown',
                    'message' => $parsedMessage,
                    'status' => $status,
                    'error_message' => $errMsg,
                ]);
            }

            AuditLogController::log('messages', 'send_sms', 'Dispatched SMS campaign to ' . ($successCount + $failedCount) . ' users.');

            return back()->with('success', "SMS Campaign dispatched! Success: {$successCount}, Failed: {$failedCount}. Check reports for details.");
        }

        $classes = SchoolClass::where('branch_id', $branchId)->get();
        $templates = MessageTemplate::where('branch_id', $branchId)->where('type', 'sms')->get();

        return view('school.messages.sms', compact('classes', 'templates'));
    }

    /**
     * WhatsApp Gateway Dispatcher
     */
    public function whatsappGateway(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();

        if ($request->isMethod('post')) {
            $request->validate([
                'send_to' => 'required|string',
                'class_id' => 'required_if:send_to,class_wise,section_wise|nullable|integer',
                'section_id' => 'required_if:send_to,section_wise|nullable|integer',
                'message' => 'required|string',
            ]);

            $recipients = $this->getRecipients($request->send_to, $request->class_id, $request->section_id);

            if ($recipients->isEmpty()) {
                return back()->with('error', 'No recipients found matching the filter criteria.');
            }

            $successCount = 0;
            $failedCount = 0;

            foreach ($recipients as $recipient) {
                $isStaff = ($request->send_to === 'staff');
                $parsedMessage = $this->replacePlaceholders($request->message, $recipient, $isStaff);

                $phone = null;
                $receiverType = 'student';
                $receiverId = $recipient->id;

                if ($isStaff) {
                    $phone = $recipient->mobile;
                    $receiverType = 'staff';
                } elseif ($request->send_to === 'parents') {
                    $family = $recipient->family;
                    if ($family) {
                        $primary = $family->primary_contact;
                        if ($primary === 'mother' && $family->mother_mobile) $phone = $family->mother_mobile;
                        elseif ($primary === 'guardian' && $family->guardian_mobile) $phone = $family->guardian_mobile;
                        else $phone = $family->father_mobile ?? $family->mother_mobile ?? $family->guardian_mobile;
                    }
                    $receiverType = 'parent';
                    $receiverId = $recipient->family_id;
                } else {
                    $phone = $recipient->student_mobile;
                }

                $status = 'sent';
                $errMsg = null;

                if (empty($phone)) {
                    $status = 'failed';
                    $errMsg = 'WhatsApp mobile number is empty.';
                    $failedCount++;
                } else {
                    $successCount++;
                }

                MessageLog::create([
                    'branch_id' => $branchId,
                    'sender_id' => session('school_user_id'),
                    'receiver_type' => $receiverType,
                    'receiver_id' => $receiverId,
                    'type' => 'whatsapp',
                    'recipient' => $phone ?? 'Unknown',
                    'message' => $parsedMessage,
                    'status' => $status,
                    'error_message' => $errMsg,
                ]);
            }

            AuditLogController::log('messages', 'send_whatsapp', 'Dispatched WhatsApp campaign to ' . ($successCount + $failedCount) . ' users.');

            return back()->with('success', "WhatsApp Campaign dispatched! Success: {$successCount}, Failed: {$failedCount}. Check reports for details.");
        }

        $classes = SchoolClass::where('branch_id', $branchId)->get();
        $templates = MessageTemplate::where('branch_id', $branchId)->where('type', 'whatsapp')->get();

        return view('school.messages.whatsapp', compact('classes', 'templates'));
    }

    /**
     * Email Gateway Dispatcher
     */
    public function emailGateway(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();

        if ($request->isMethod('post')) {
            $request->validate([
                'send_to' => 'required|string',
                'class_id' => 'required_if:send_to,class_wise,section_wise|nullable|integer',
                'section_id' => 'required_if:send_to,section_wise|nullable|integer',
                'subject' => 'required|string|max:255',
                'message' => 'required|string',
            ]);

            $recipients = $this->getRecipients($request->send_to, $request->class_id, $request->section_id);

            if ($recipients->isEmpty()) {
                return back()->with('error', 'No recipients found matching the filter criteria.');
            }

            $successCount = 0;
            $failedCount = 0;

            foreach ($recipients as $recipient) {
                $isStaff = ($request->send_to === 'staff');
                $parsedMessage = $this->replacePlaceholders($request->message, $recipient, $isStaff);

                $email = null;
                $receiverType = 'student';
                $receiverId = $recipient->id;

                if ($isStaff) {
                    $email = $recipient->email;
                    $receiverType = 'staff';
                } elseif ($request->send_to === 'parents') {
                    $family = $recipient->family;
                    if ($family) {
                        $parentUser = User::find($family->user_id ?? null);
                        $email = $parentUser->email ?? ($recipient->student_email ?? 'parent@school.com');
                    }
                    $receiverType = 'parent';
                    $receiverId = $recipient->family_id;
                } else {
                    $email = $recipient->student_email;
                }

                $status = 'sent';
                $errMsg = null;

                if (empty($email)) {
                    $status = 'failed';
                    $errMsg = 'Recipient email address is empty.';
                    $failedCount++;
                } else {
                    $successCount++;
                }

                MessageLog::create([
                    'branch_id' => $branchId,
                    'sender_id' => session('school_user_id'),
                    'receiver_type' => $receiverType,
                    'receiver_id' => $receiverId,
                    'type' => 'email',
                    'recipient' => $email ?? 'Unknown',
                    'subject' => $request->subject,
                    'message' => $parsedMessage,
                    'status' => $status,
                    'error_message' => $errMsg,
                ]);
            }

            AuditLogController::log('messages', 'send_email', 'Dispatched Email campaign to ' . ($successCount + $failedCount) . ' users.');

            return back()->with('success', "Email Campaign dispatched! Success: {$successCount}, Failed: {$failedCount}. Check reports for details.");
        }

        $classes = SchoolClass::where('branch_id', $branchId)->get();
        $templates = MessageTemplate::where('branch_id', $branchId)->where('type', 'email')->get();

        return view('school.messages.email', compact('classes', 'templates'));
    }

    /**
     * Push Notification Gateway Dispatcher
     */
    public function pushGateway(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();

        if ($request->isMethod('post')) {
            $request->validate([
                'send_to' => 'required|string',
                'class_id' => 'required_if:send_to,class_wise,section_wise|nullable|integer',
                'section_id' => 'required_if:send_to,section_wise|nullable|integer',
                'subject' => 'required|string|max:255', // used as push title
                'message' => 'required|string',
            ]);

            $recipients = $this->getRecipients($request->send_to, $request->class_id, $request->section_id);

            if ($recipients->isEmpty()) {
                return back()->with('error', 'No recipients found matching the filter criteria.');
            }

            $successCount = 0;

            foreach ($recipients as $recipient) {
                $isStaff = ($request->send_to === 'staff');
                $parsedMessage = $this->replacePlaceholders($request->message, $recipient, $isStaff);

                $receiverType = 'student';
                $receiverId = $recipient->id;

                if ($isStaff) {
                    $receiverType = 'staff';
                } elseif ($request->send_to === 'parents') {
                    $receiverType = 'parent';
                    $receiverId = $recipient->family_id;
                }

                NotificationLog::create([
                    'branch_id' => $branchId,
                    'sender_id' => session('school_user_id'),
                    'receiver_type' => $receiverType,
                    'receiver_id' => $receiverId,
                    'title' => $request->subject,
                    'message' => $parsedMessage,
                    'status' => 'sent',
                ]);

                $successCount++;
            }

            AuditLogController::log('messages', 'send_push', 'Dispatched Push Notification campaign to ' . $successCount . ' users.');

            return back()->with('success', "Push Notifications dispatched successfully to {$successCount} users. Check reports for details.");
        }

        $classes = SchoolClass::where('branch_id', $branchId)->get();
        $templates = MessageTemplate::where('branch_id', $branchId)->where('type', 'push')->get();

        return view('school.messages.push', compact('classes', 'templates'));
    }

    /**
     * Campaign Reports Log
     */
    public function reports(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();

        $queryType = $request->get('type', 'messages'); // messages or notifications

        if ($queryType === 'notifications') {
            $query = NotificationLog::where('branch_id', $branchId)->with('sender');
            
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            
            $logs = $query->latest()->paginate(25);
        } else {
            $query = MessageLog::where('branch_id', $branchId)->with('sender');
            
            if ($request->filled('message_type')) {
                $query->where('type', $request->message_type);
            }
            if ($request->filled('status')) {
                $query->where('status', $request->status);
            }
            
            $logs = $query->latest()->paginate(25);
        }

        return view('school.messages.reports', compact('logs', 'queryType'));
    }

    /**
     * Helper to retrieve recipients based on filters
     */
    private function getRecipients($sendTo, $classId = null, $sectionId = null)
    {
        $branchId = $this->getBranchId();
        $sessionId = $this->getSessionId();

        $recipients = collect();

        switch ($sendTo) {
            case 'all_students':
                $recipients = Student::where('branch_id', $branchId)
                    ->where('status', 'active')
                    ->with('currentAcademic.schoolClass', 'currentAcademic.section')
                    ->get();
                break;

            case 'class_wise':      
                $recipients = Student::where('branch_id', $branchId)
                    ->where('status', 'active')
                    ->whereHas('currentAcademic', function ($q) use ($classId, $sessionId) {
                        $q->where('class_id', $classId)->where('session_id', $sessionId);
                    })
                    ->with('currentAcademic.schoolClass', 'currentAcademic.section')
                    ->get();
                break;

            case 'section_wise':
                $recipients = Student::where('branch_id', $branchId)
                    ->where('status', 'active')
                    ->whereHas('currentAcademic', function ($q) use ($classId, $sectionId, $sessionId) {
                        $q->where('class_id', $classId)->where('section_id', $sectionId)->where('session_id', $sessionId);
                    })
                    ->with('currentAcademic.schoolClass', 'currentAcademic.section')
                    ->get();
                break;

            case 'fee_defaulters':
                $recipients = Student::where('branch_id', $branchId)
                    ->where('status', 'active')
                    ->whereHas('feeDues', function ($q) use ($sessionId) {
                        $q->where('session_id', $sessionId)
                          ->where(function($sq) {
                              $sq->where('status', '!=', 'paid')
                                ->orWhereColumn('amount', '>', 'paid_amount');
                          });
                    })
                    ->with('currentAcademic.schoolClass', 'currentAcademic.section')
                    ->get();
                break;

            case 'transport_students':
                $recipients = Student::where('branch_id', $branchId)
                    ->where('status', 'active')
                    ->whereHas('transportAllocations', function ($q) use ($sessionId) {
                        $q->where('session_id', $sessionId)->where('status', 'active');
                    })
                    ->with('currentAcademic.schoolClass', 'currentAcademic.section')
                    ->get();
                break;

            case 'hostel_students':
                $recipients = Student::where('branch_id', $branchId)
                    ->where('status', 'active')
                    ->whereHas('hostelAllocations', function ($q) use ($sessionId) {
                        $q->where('session_id', $sessionId)->where('status', 'active');
                    })
                    ->with('currentAcademic.schoolClass', 'currentAcademic.section')
                    ->get();
                break;

            case 'parents':
                $students = Student::where('branch_id', $branchId)
                    ->where('status', 'active')
                    ->with(['family', 'currentAcademic.schoolClass', 'currentAcademic.section'])
                    ->get();
                
                $uniqueFamilies = [];
                $parentRecipients = collect();
                foreach ($students as $student) {
                    if ($student->family_id && !in_array($student->family_id, $uniqueFamilies)) {
                        $uniqueFamilies[] = $student->family_id;
                        $parentRecipients->push($student);
                    }
                }
                $recipients = $parentRecipients;
                break;

            case 'staff':
                $recipients = User::where('branch_id', $branchId)
                    ->where('status', 'active')
                    ->get();
                break;
        }

        return $recipients;
    }

    /**
     * Replace dynamic placeholders with recipient data
     */
    private function replacePlaceholders($messageText, $recipient, $isStaff = false)
    {
        if ($isStaff) {
            return str_replace(
                ['{name}', '{admission_no}', '{class}', '{section}', '{father_name}'],
                [$recipient->name, 'N/A', 'N/A', 'N/A', 'N/A'],
                $messageText
            );
        }

        $name = $recipient->name;
        $admNo = $recipient->admission_no ?? '';
        $className = $recipient->currentAcademic->schoolClass->name ?? '';
        $sectionName = $recipient->currentAcademic->section->name ?? '';
        $fatherName = $recipient->family->father_name ?? '';

        return str_replace(
            ['{name}', '{admission_no}', '{class}', '{section}', '{father_name}'],
            [$name, $admNo, $className, $sectionName, $fatherName],
            $messageText
        );
    }
}
