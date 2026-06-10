<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\CertificateTemplate;
use App\Models\StudentCertificate;
use App\Models\Student;
use App\Http\Controllers\AuditLogController;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class CertificateController extends Controller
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

    // --- TEMPLATES CRUD ---
    public function templates()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $templates = CertificateTemplate::where('branch_id', $branchId)->latest()->get();

        return view('school.certificates.templates', compact('templates'));
    }

    public function storeTemplate(Request $request)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:bonafide,character,transfer,migration,custom',
            'header_text' => 'nullable|string|max:255',
            'sub_header_text' => 'nullable|string|max:255',
            'body_text' => 'required|string',
            'footer_text' => 'nullable|string|max:255',
            'background_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'signature_image' => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
        ]);

        try {
            $branchId = $this->getBranchId();
            
            $backgroundImagePath = null;
            if ($request->hasFile('background_image')) {
                $file = $request->file('background_image');
                $filename = 'bg_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/certificates'), $filename);
                $backgroundImagePath = 'uploads/certificates/' . $filename;
            }

            $signatureImagePath = null;
            if ($request->hasFile('signature_image')) {
                $file = $request->file('signature_image');
                $filename = 'sig_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/certificates'), $filename);
                $signatureImagePath = 'uploads/certificates/' . $filename;
            }

            $template = CertificateTemplate::create([
                'branch_id' => $branchId,
                'name' => $request->name,
                'type' => $request->type,
                'header_text' => $request->header_text,
                'sub_header_text' => $request->sub_header_text,
                'body_text' => $request->body_text,
                'footer_text' => $request->footer_text,
                'background_image' => $backgroundImagePath,
                'signature_image' => $signatureImagePath,
                'created_by' => session('school_user_id'),
            ]);

            AuditLogController::log('certificate_templates', 'create', 'Created certificate template: ' . $template->name);
            return response()->json(['success' => true, 'message' => 'Template created successfully.']);
        } catch (\Exception $e) {
            Log::error('Template Store Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function updateTemplate(Request $request, $id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate([
            'name' => 'required|string|max:255',
            'type' => 'required|in:bonafide,character,transfer,migration,custom',
            'header_text' => 'nullable|string|max:255',
            'sub_header_text' => 'nullable|string|max:255',
            'body_text' => 'required|string',
            'footer_text' => 'nullable|string|max:255',
            'background_image' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'signature_image' => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
        ]);

        try {
            $template = CertificateTemplate::findOrFail($id);

            $backgroundImagePath = $template->background_image;
            if ($request->hasFile('background_image')) {
                $file = $request->file('background_image');
                $filename = 'bg_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/certificates'), $filename);
                $backgroundImagePath = 'uploads/certificates/' . $filename;
            }

            $signatureImagePath = $template->signature_image;
            if ($request->hasFile('signature_image')) {
                $file = $request->file('signature_image');
                $filename = 'sig_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                $file->move(public_path('uploads/certificates'), $filename);
                $signatureImagePath = 'uploads/certificates/' . $filename;
            }

            $template->update([
                'name' => $request->name,
                'type' => $request->type,
                'header_text' => $request->header_text,
                'sub_header_text' => $request->sub_header_text,
                'body_text' => $request->body_text,
                'footer_text' => $request->footer_text,
                'background_image' => $backgroundImagePath,
                'signature_image' => $signatureImagePath,
                'updated_by' => session('school_user_id'),
            ]);

            AuditLogController::log('certificate_templates', 'update', 'Updated certificate template: ' . $template->name);
            return response()->json(['success' => true, 'message' => 'Template updated successfully.']);
        } catch (\Exception $e) {
            Log::error('Template Update Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function deleteTemplate($id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        try {
            $template = CertificateTemplate::findOrFail($id);
            // Check if issued
            if ($template->issuedCertificates()->count() > 0) {
                return response()->json(['success' => false, 'message' => 'Cannot delete template because it has already been used to issue certificates.']);
            }
            $template->delete();

            AuditLogController::log('certificate_templates', 'delete', 'Deleted certificate template: ' . $id);
            return response()->json(['success' => true, 'message' => 'Template deleted successfully.']);
        } catch (\Exception $e) {
            Log::error('Template Delete Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    // --- CERTIFICATE ISSUANCE ---
    public function issueForm($type = 'bonafide')
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $validTypes = ['bonafide', 'character', 'transfer', 'migration', 'custom'];
        if (!in_array($type, $validTypes)) {
            abort(404);
        }

        $branchId = $this->getBranchId();
        
        $students = Student::with([
            'currentAcademic.schoolClass', 
            'currentAcademic.section',
            'academics.schoolClass',
            'academics.section',
            'family'
        ])->where('branch_id', $branchId)->orderBy('name')->get();

        $templates = CertificateTemplate::where('branch_id', $branchId)->where('type', $type)->get();
        
        $issuedCertificates = StudentCertificate::with(['student', 'template'])
            ->where('branch_id', $branchId)
            ->whereHas('template', function($q) use ($type) {
                $q->where('type', $type);
            })
            ->latest()
            ->get();

        return view('school.certificates.issue_form', compact('type', 'students', 'templates', 'issuedCertificates'));
    }

    public function compilePreview(Request $request)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate([
            'student_id' => 'required|exists:students,id',
            'template_id' => 'required|exists:certificate_templates,id',
        ]);

        try {
            $student = Student::with([
                'currentAcademic.schoolClass', 
                'currentAcademic.section',
                'currentAcademic.academicSession',
                'academics.schoolClass',
                'academics.section',
                'academics.academicSession',
                'family'
            ])->findOrFail($request->student_id);

            $template = CertificateTemplate::findOrFail($request->template_id);

            // Determine latest active academic info with fallback
            $academic = $student->currentAcademic ?? $student->academics->sortByDesc('id')->first();

            // Replace placeholders
            $compiledText = $this->replacePlaceholders($template->body_text, $student, $academic);

            return response()->json([
                'success' => true,
                'header_text' => $template->header_text,
                'sub_header_text' => $template->sub_header_text,
                'footer_text' => $template->footer_text,
                'content' => $compiledText,
            ]);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error compiling preview: ' . $e->getMessage()]);
        }
    }

    public function issue(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'student_id' => 'required|exists:students,id',
            'template_id' => 'required|exists:certificate_templates,id',
            'issue_date' => 'required|date',
            'custom_content' => 'required|string',
        ]);

        try {
            DB::beginTransaction();

            $branchId = $this->getBranchId();
            $template = CertificateTemplate::findOrFail($request->template_id);
            $student = Student::findOrFail($request->student_id);

            // Generate unique certificate reference number
            $count = StudentCertificate::where('branch_id', $branchId)->count() + 1;
            $certNo = 'CERT-' . strtoupper(substr($template->type, 0, 3)) . '-' . date('Y') . '-' . str_pad($count, 4, '0', STR_PAD_LEFT);

            $certificate = StudentCertificate::create([
                'branch_id' => $branchId,
                'student_id' => $request->student_id,
                'certificate_template_id' => $request->template_id,
                'certificate_no' => $certNo,
                'content' => $request->custom_content,
                'issue_date' => $request->issue_date,
                'created_by' => session('school_user_id'),
            ]);

            DB::commit();

            AuditLogController::log('student_certificates', 'create', 'Issued certificate ' . $certNo . ' to student ' . $student->name);
            return redirect()->route('school.certificates.issue_form', $template->type)
                ->with('success', 'Certificate issued successfully with Certificate No: ' . $certNo)
                ->with('print_id', $certificate->id);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Certificate Issuance Error: ' . $e->getMessage());
            return back()->with('error', 'Error issuing certificate: ' . $e->getMessage())->withInput();
        }
    }

    public function print($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $certificate = StudentCertificate::with(['student.currentAcademic.schoolClass', 'student.currentAcademic.section', 'template'])->findOrFail($id);

        return view('school.certificates.print', compact('certificate'));
    }

    // --- PRIVATE HELPER ---
    private function replacePlaceholders($text, $student, $academic)
    {
        $dob = $student->dob ? Carbon::parse($student->dob)->format('d M Y') : 'N/A';
        $academicYear = $academic?->academicSession?->session_name ?? 'N/A';
        $className = $academic?->schoolClass?->name ?? 'N/A';
        $sectionName = $academic?->section?->name ?? 'N/A';
        $rollNo = $academic?->roll_no ?? 'N/A';
        $fatherName = $student->family?->father_name ?? 'N/A';
        $admissionNo = $student->admission_no ?? 'N/A';

        $replacements = [
            '[STUDENT_NAME]' => $student->name,
            '[ROLL_NO]' => $rollNo,
            '[CLASS]' => $className,
            '[SECTION]' => $sectionName,
            '[FATHER_NAME]' => $fatherName,
            '[ADMISSION_NO]' => $admissionNo,
            '[DOB]' => $dob,
            '[ACADEMIC_YEAR]' => $academicYear,
        ];

        return str_replace(array_keys($replacements), array_values($replacements), $text);
    }
}
