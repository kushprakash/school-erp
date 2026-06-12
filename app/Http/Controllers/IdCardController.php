<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\IdCardTemplate;
use App\Models\GeneratedIdCard;
use App\Models\Student;
use App\Models\Employee;
use App\Models\SchoolClass;
use App\Models\Section;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class IdCardController extends Controller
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

    // ─── TEMPLATE MANAGER ────────────────────────────────────────────────────

    public function templates()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $branchId = $this->getBranchId();
        $templates = IdCardTemplate::where('branch_id', $branchId)->latest()->get();
        return view('school.id_cards.templates', compact('templates'));
    }

    public function storeTemplate(Request $request)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate([
            'name'              => 'required|string|max:255',
            'holder_type'       => 'required|in:student,staff',
            'orientation'       => 'required|in:portrait,landscape',
            'card_bg_color'     => 'nullable|string|max:20',
            'header_text_color' => 'nullable|string|max:20',
            'body_text_color'   => 'nullable|string|max:20',
            'accent_color'      => 'nullable|string|max:20',
            'background_image'  => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'logo_image'        => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
            'signature_image'   => 'nullable|image|mimes:jpeg,png,jpg|max:1024',
        ]);

        try {
            $branchId = $this->getBranchId();
            $data = $request->except(['background_image', 'logo_image', 'signature_image', '_token']);

            // Handle file uploads
            foreach (['background_image', 'logo_image', 'signature_image'] as $field) {
                if ($request->hasFile($field)) {
                    $file = $request->file($field);
                    $filename = $field . '_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('uploads/id_cards'), $filename);
                    $data[$field] = 'uploads/id_cards/' . $filename;
                }
            }

            // Checkboxes: set to false if not submitted
            foreach (['show_photo','show_name','show_class_section','show_roll_no','show_dob',
                      'show_blood_group','show_contact','show_admission_no','show_qr_code',
                      'show_barcode','show_validity'] as $toggle) {
                $data[$toggle] = $request->boolean($toggle);
            }

            $data['branch_id'] = $branchId;
            $data['created_by'] = session('school_user_id');

            $template = IdCardTemplate::create($data);
            AuditLogController::log('id_card_templates', 'create', 'Created ID card template: ' . $template->name);
            return response()->json(['success' => true, 'message' => 'Template created successfully.']);
        } catch (\Exception $e) {
            Log::error('IdCard Template Store Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function updateTemplate(Request $request, $id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        try {
            $template = IdCardTemplate::findOrFail($id);
            $data = $request->except(['background_image', 'logo_image', 'signature_image', '_token']);

            foreach (['background_image', 'logo_image', 'signature_image'] as $field) {
                if ($request->hasFile($field)) {
                    $file = $request->file($field);
                    $filename = $field . '_' . time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('uploads/id_cards'), $filename);
                    $data[$field] = 'uploads/id_cards/' . $filename;
                }
            }

            foreach (['show_photo','show_name','show_class_section','show_roll_no','show_dob',
                      'show_blood_group','show_contact','show_admission_no','show_qr_code',
                      'show_barcode','show_validity'] as $toggle) {
                $data[$toggle] = $request->boolean($toggle);
            }

            $data['updated_by'] = session('school_user_id');
            $template->update($data);

            AuditLogController::log('id_card_templates', 'update', 'Updated ID card template: ' . $template->name);
            return response()->json(['success' => true, 'message' => 'Template updated successfully.']);
        } catch (\Exception $e) {
            Log::error('IdCard Template Update Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function deleteTemplate($id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);
        try {
            $template = IdCardTemplate::findOrFail($id);
            if ($template->generatedCards()->count() > 0) {
                return response()->json(['success' => false, 'message' => 'Cannot delete template: it has been used to generate ID cards.']);
            }
            $template->delete();
            AuditLogController::log('id_card_templates', 'delete', 'Deleted ID card template: ' . $id);
            return response()->json(['success' => true, 'message' => 'Template deleted.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    // ─── STUDENT ID CARD ─────────────────────────────────────────────────────

    public function studentCard(\Illuminate\Http\Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $branchId = $this->getBranchId();

        $query = \App\Models\Student::with(['currentAcademic.schoolClass', 'currentAcademic.section', 'academics.schoolClass', 'academics.section', 'family'])
            ->where('branch_id', $branchId);

        if ($request->filled('class_id')) {
            $query->whereHas('currentAcademic', function($q) use ($request) {
                $q->where('class_id', $request->class_id);
            });
        }

        if ($request->filled('section_id')) {
            $query->whereHas('currentAcademic', function($q) use ($request) {
                $q->where('section_id', $request->section_id);
            });
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('admission_no', 'like', "%{$search}%")
                  ->orWhereHas('currentAcademic', function($q2) use ($search) {
                      $q2->where('roll_no', 'like', "%{$search}%");
                  });
            });
        }

        $students = $query->orderBy('name')->paginate(50)->appends($request->all());

        $templates = IdCardTemplate::where('branch_id', $branchId)->where('holder_type', 'student')->get();
        $classes   = SchoolClass::where('branch_id', $branchId)->orderBy('name')->get();

        $issuedCards = GeneratedIdCard::with(['template'])
            ->where('branch_id', $branchId)
            ->where('holder_type', 'student')
            ->latest()->limit(50)->get();

        $sections = collect();
        if ($request->filled('class_id')) {
            $sections = \App\Models\Section::where('branch_id', $branchId)->where('class_id', $request->class_id)->orderBy('name')->get();
        }

        return view('school.id_cards.student_card', compact('students', 'templates', 'classes', 'sections', 'issuedCards'));
    }

    public function issueStudentCard(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'student_id'  => 'required|exists:students,id',
            'template_id' => 'required|exists:id_card_templates,id',
        ]);

        try {
            DB::beginTransaction();
            $branchId  = $this->getBranchId();
            $count     = GeneratedIdCard::where('branch_id', $branchId)->count() + 1;
            $cardNo    = 'IDC-STU-' . date('Y') . '-' . str_pad($count, 5, '0', STR_PAD_LEFT);

            $card = GeneratedIdCard::create([
                'branch_id'           => $branchId,
                'id_card_template_id' => $request->template_id,
                'holder_type'         => 'student',
                'holder_id'           => $request->student_id,
                'card_number'         => $cardNo,
                'generated_date'      => now()->toDateString(),
                'created_by'          => session('school_user_id'),
            ]);

            DB::commit();
            AuditLogController::log('generated_id_cards', 'create', 'Issued student ID card: ' . $cardNo);

            return redirect()->route('school.id_cards.student')
                ->with('success', 'ID Card issued: ' . $cardNo)
                ->with('print_id', $card->id);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Issue Student Card Error: ' . $e->getMessage());
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    // ─── STAFF ID CARD ────────────────────────────────────────────────────────

    public function staffCard(\Illuminate\Http\Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $branchId  = $this->getBranchId();

        $query = \App\Models\Employee::with(['department', 'designation'])
            ->where('branch_id', $branchId)->where('status', 'active');

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }

        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%");
            });
        }

        $employees = $query->orderBy('name')->paginate(50)->appends($request->all());
        $departments = \App\Models\Department::where('branch_id', $branchId)->orderBy('name')->get();

        $templates = IdCardTemplate::where('branch_id', $branchId)->where('holder_type', 'staff')->get();

        $issuedCards = GeneratedIdCard::with(['template'])
            ->where('branch_id', $branchId)
            ->where('holder_type', 'employee')
            ->latest()->limit(50)->get();

        return view('school.id_cards.staff_card', compact('employees', 'templates', 'issuedCards', 'departments'));
    }

    public function issueStaffCard(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'employee_id' => 'required|exists:employees,id',
            'template_id' => 'required|exists:id_card_templates,id',
        ]);

        try {
            DB::beginTransaction();
            $branchId = $this->getBranchId();
            $count    = GeneratedIdCard::where('branch_id', $branchId)->count() + 1;
            $cardNo   = 'IDC-STF-' . date('Y') . '-' . str_pad($count, 5, '0', STR_PAD_LEFT);

            $card = GeneratedIdCard::create([
                'branch_id'           => $branchId,
                'id_card_template_id' => $request->template_id,
                'holder_type'         => 'employee',
                'holder_id'           => $request->employee_id,
                'card_number'         => $cardNo,
                'generated_date'      => now()->toDateString(),
                'created_by'          => session('school_user_id'),
            ]);

            DB::commit();
            AuditLogController::log('generated_id_cards', 'create', 'Issued staff ID card: ' . $cardNo);

            return redirect()->route('school.id_cards.staff')
                ->with('success', 'ID Card issued: ' . $cardNo)
                ->with('print_id', $card->id);
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Issue Staff Card Error: ' . $e->getMessage());
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    // ─── QR CODE UTILITY ─────────────────────────────────────────────────────

    public function qrCode()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $branchId  = $this->getBranchId();

        $students  = Student::where('branch_id', $branchId)->orderBy('name')->get();
        $employees = Employee::where('branch_id', $branchId)->where('status', 'active')->orderBy('name')->get();

        return view('school.id_cards.qrcode', compact('students', 'employees'));
    }

    // ─── BARCODE UTILITY ─────────────────────────────────────────────────────

    public function barcode()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $branchId  = $this->getBranchId();

        $students  = Student::with(['currentAcademic', 'academics'])->where('branch_id', $branchId)->orderBy('name')->get();
        $employees = Employee::where('branch_id', $branchId)->where('status', 'active')->orderBy('name')->get();

        return view('school.id_cards.barcode', compact('students', 'employees'));
    }

    // ─── BULK PRINT ──────────────────────────────────────────────────────────

    public function bulkPrint(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $branchId = $this->getBranchId();

        $classes   = SchoolClass::where('branch_id', $branchId)->orderBy('name')->get();
        $templates = IdCardTemplate::where('branch_id', $branchId)->get();

        $students  = collect();
        $employees = collect();

        if ($request->filled('class_id')) {
            $students = Student::with(['currentAcademic.schoolClass', 'currentAcademic.section', 'academics.schoolClass', 'academics.section', 'family'])
                ->where('branch_id', $branchId)
                ->whereHas('currentAcademic', function ($q) use ($request) {
                    $q->where('class_id', $request->class_id);
                    if ($request->filled('section_id')) {
                        $q->where('section_id', $request->section_id);
                    }
                })->orderBy('name')->get();
        }

        if ($request->filled('department_filter')) {
            $employees = Employee::with(['department', 'designation'])
                ->where('branch_id', $branchId)
                ->where('department_id', $request->department_filter)
                ->where('status', 'active')
                ->orderBy('name')->get();
        }

        // Get sections for selected class
        $sections = collect();
        if ($request->filled('class_id')) {
            $sections = Section::where('branch_id', $branchId)->where('class_id', $request->class_id)->orderBy('name')->get();
        }

        $departments = \App\Models\Department::where('branch_id', $branchId)->orderBy('name')->get();

        $schoolData = \App\Models\Setting::where('school_id', $branchId)->pluck('key_value', 'key_name')->toArray();

        return view('school.id_cards.bulk_print', compact('classes', 'templates', 'students', 'employees', 'sections', 'departments', 'schoolData'));
    }

    // ─── PRINT SINGLE ────────────────────────────────────────────────────────

    public function printCard($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $card = GeneratedIdCard::with([
            'template',
            'student.currentAcademic.schoolClass',
            'student.currentAcademic.section',
            'student.academics.schoolClass',
            'student.academics.section',
            'student.family',
            'employee.department',
            'employee.designation',
        ])->findOrFail($id);

        // Resolve academic for student cards
        $academic = null;
        if ($card->holder_type === 'student' && $card->student) {
            $academic = $card->student->currentAcademic ?? $card->student->academics->sortByDesc('id')->first();
        }

        $branchId = $this->getBranchId();
        $school = \App\Models\School::find($branchId);
        $schoolData = \App\Models\Setting::where('school_id', $branchId)->pluck('key_value', 'key_name')->toArray();

        return view('school.id_cards.print', compact('card', 'academic', 'school', 'schoolData'));
    }

    // ─── PRINT BULK (POST) ───────────────────────────────────────────────────

    public function printBulk(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'template_id' => 'required|exists:id_card_templates,id',
            'holder_type' => 'required|in:student,employee',
            'holder_ids'  => 'required|array|min:1',
        ]);

        $branchId = $this->getBranchId();
       $holderType  = $request->holder_type;
        $holderIds   = $request->holder_ids;


        

        $holders = collect();
        $academics = [];

        if ($holderType === 'student') {
            $holders = Student::with([
                'currentAcademic.schoolClass',
                'currentAcademic.section',
                'academics.schoolClass',
                'academics.section',
                'family',
            ])->whereIn('id', $holderIds)->get();

            foreach ($holders as $s) {
                $academics[$s->id] = $s->currentAcademic ?? $s->academics->sortByDesc('id')->first();
            }
            $templateId = \App\Models\Setting::where('school_id', $branchId)->where('key_name', 'id_card_student_template')->value('key_value') ?: '1   ';
        } else {
            $holders = Employee::with(['department', 'designation'])->whereIn('id', $holderIds)->get();
            $templateId = \App\Models\Setting::where('school_id', $branchId)->where('key_name', 'id_card_staff_template')->value('key_value') ?: '1';
        }

        $school = \App\Models\School::find($branchId);
        $schoolData = \App\Models\Setting::where('school_id', $branchId)->pluck('key_value', 'key_name')->toArray();

        return view('school.id_cards.print_bulk', compact( 'holders', 'holderType', 'academics', 'school', 'schoolData','templateId'));
    }

    // ─── ID CARD TEMPLATE SETTINGS ───────────────────────────────────────────

    public function settings()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $branchId = $this->getBranchId();

        $studentTemplate = \App\Models\Setting::where('school_id', $branchId)->where('key_name', 'id_card_student_template')->value('key_value') ?: '1';
        $staffTemplate = \App\Models\Setting::where('school_id', $branchId)->where('key_name', 'id_card_staff_template')->value('key_value') ?: '1';

        $school = \App\Models\School::find($branchId);
        $schoolData = \App\Models\Setting::where('school_id', $branchId)->pluck('key_value', 'key_name')->toArray();

        return view('school.id_cards.settings', compact('studentTemplate', 'staffTemplate', 'school', 'schoolData'));
    }

    public function saveSettings(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $branchId = $this->getBranchId();

        $request->validate([
            'student_template' => 'required|in:1,2,3,4',
            'staff_template'   => 'required|in:1,2,3,4',
        ]);

        \App\Models\Setting::updateOrCreate(
            ['school_id' => $branchId, 'key_name' => 'id_card_student_template'],
            ['key_value' => $request->student_template]
        );

        \App\Models\Setting::updateOrCreate(
            ['school_id' => $branchId, 'key_name' => 'id_card_staff_template'],
            ['key_value' => $request->staff_template]
        );

        return redirect()->back()->with('success', 'ID Card Template settings updated successfully.');
    }

    // ─── DIRECT PRINT STUDENT ────────────────────────────────────────────────

    public function printStudentCard($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $branchId = $this->getBranchId();

        $student = Student::with([
            'currentAcademic.schoolClass',
            'currentAcademic.section',
            'academics.schoolClass',
            'academics.section',
            'family',
        ])->findOrFail($id);

        $academic = $student->currentAcademic ?? $student->academics->sortByDesc('id')->first();
        
        $card = (object) [
            'holder_type' => 'student',
            'student'     => $student,
        ];
        
        $templateId = \App\Models\Setting::where('school_id', $branchId)->where('key_name', 'id_card_student_template')->value('key_value') ?: '1';

        $school = \App\Models\School::find($branchId);
        $schoolData = \App\Models\Setting::where('school_id', $branchId)->pluck('key_value', 'key_name')->toArray();

        return view('school.id_cards.print', compact('card', 'academic', 'templateId', 'school', 'schoolData'));
    }

    // ─── DIRECT PRINT STAFF ──────────────────────────────────────────────────

    public function printStaffCard($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        $branchId = $this->getBranchId();

        $employee = Employee::with([
            'department',
            'designation',
        ])->findOrFail($id);

        $card = (object) [
            'holder_type' => 'employee',
            'employee'    => $employee,
        ];
        
        $templateId = \App\Models\Setting::where('school_id', $branchId)->where('key_name', 'id_card_staff_template')->value('key_value') ?: '1';
        $academic = null;

        $school = \App\Models\School::find($branchId);
        $schoolData = \App\Models\Setting::where('school_id', $branchId)->pluck('key_value', 'key_name')->toArray();

        return view('school.id_cards.print', compact('card', 'academic', 'templateId', 'school', 'schoolData'));
    }
}
