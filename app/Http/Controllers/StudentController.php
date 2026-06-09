<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\SchoolClass;
use App\Models\Section;
use App\Models\Student;
use App\Models\Family;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\AuditLogController;

class StudentController extends Controller
{
    private function checkAuth()
    {
        if (!session()->has('school_user_id') || !session()->has('school_user_branch_id')) {
            return false;
        }
        return true;
    }

    private function getBranchId()
    {
        return session('school_user_branch_id');
    }

    private function getSessionId()
    {
        return session('school_academic_session_id');
    }

    public function registration()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        
        $classes = SchoolClass::where('branch_id', $this->getBranchId())->get();
        $religions = \App\Models\Religion::where('branch_id', $this->getBranchId())->with('castes')->get();
        $occupations = \App\Models\Occupation::where('branch_id', $this->getBranchId())->get();
        
        $count = Student::where('branch_id', $this->getBranchId())->count();
        $prefix = \App\Models\Setting::where('school_id', $this->getBranchId())->where('key_name', 'admission_prefix')->value('key_value') ?: 'ADM';
        $startNum = (int)(\App\Models\Setting::where('school_id', $this->getBranchId())->where('key_name', 'admission_start_number')->value('key_value') ?: 0001);
        $nextAdmissionNo = $prefix . str_pad($startNum + $count, 4, '0', STR_PAD_LEFT);
        
        $sessions = \App\Models\AcademicSession::where(function($q) {
            $q->where('branch_id', $this->getBranchId())->orWhereNull('branch_id');
        })->where('status', 'active')->get();
        
        return view('school.student.registration.index', compact('classes', 'religions', 'occupations', 'nextAdmissionNo', 'sessions'));
    }

    public function storeRegistration(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        // Validation
        $request->validate([
            // Student
            'name' => 'required|string|max:255',
            'dob' => 'required|date',
            'gender' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            // Family
            'father_name' => 'required|string|max:255',
            'father_mobile' => 'required|string|max:20',
            'mother_name' => 'required|string|max:255',
            'primary_contact' => 'required|string',
            'address' => 'required|string',
            // Academic
            'admission_date' => 'required|date',
            'session_id' => 'required|integer',
            'class_id' => 'required|integer',
            'section_id' => 'required|integer',
        ]);

        DB::connection('tenant')->beginTransaction();
        try {
            // 1. Handle Family
            $family = null;
            if ($request->filled('family_id')) {
                $family = Family::where('branch_id', $this->getBranchId())->find($request->family_id);
                if ($family) {
                    $family->update([
                        'father_name' => $request->father_name,
                        'mother_name' => $request->mother_name,
                        'father_mobile' => $request->father_mobile,
                        'mother_mobile' => $request->mother_mobile,
                        'father_occupation' => $request->father_occupation,
                        'mother_occupation' => $request->mother_occupation,
                        'address' => $request->address,
                        'primary_contact' => $request->primary_contact,
                        'guardian_name' => $request->guardian_name,
                        'guardian_mobile' => $request->guardian_mobile,
                        'guardian_relation' => $request->guardian_relation,
                    ]);
                }
            }

            if (!$family) {
                $family = Family::create([
                    'branch_id' => $this->getBranchId(),
                    'father_name' => $request->father_name,
                    'mother_name' => $request->mother_name,
                    'father_mobile' => $request->father_mobile,
                    'mother_mobile' => $request->mother_mobile,
                    'father_occupation' => $request->father_occupation,
                    'mother_occupation' => $request->mother_occupation,
                    'address' => $request->address,
                    'primary_contact' => $request->primary_contact,
                    'guardian_name' => $request->guardian_name,
                    'guardian_mobile' => $request->guardian_mobile,
                    'guardian_relation' => $request->guardian_relation,
                    'created_by' => session('school_user_id'),
                ]);
            }

            // 2. Handle Photo Upload
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                
                $school = app('current_school');
                $schoolCode = $school->school_code ?? 'school_' . $school->id;
                $branchId = $this->getBranchId();
                $branch = \App\Models\Branch::find($branchId);
                $branchCode = $branch ? $branch->code : 'branch_' . $branchId;
                $folderPath = "schools/{$schoolCode}/branches/{$branchCode}/students";

                $bunnyService = new \App\Services\BunnyStorageService();
                if ($bunnyService->isConfigured()) {
                    $uploadResult = $bunnyService->upload($file, $folderPath);
                    if ($uploadResult['success']) {
                        $photoPath = $uploadResult['url'];
                    } else {
                        $filename = time() . '_' . $file->getClientOriginalName();
                        $file->move(public_path('uploads/students'), $filename);
                        $photoPath = 'uploads/students/' . $filename;
                    }
                } else {
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $file->move(public_path('uploads/students'), $filename);
                    $photoPath = 'uploads/students/' . $filename;
                }
            }

            // Generate Admission Number if empty
            $admissionNo = $request->admission_no;
            if (empty($admissionNo)) {
                $count = Student::where('branch_id', $this->getBranchId())->count();
                $prefix = \App\Models\Setting::where('school_id', $this->getBranchId())->where('key_name', 'admission_prefix')->value('key_value') ?: 'ADM';
                $startNum = (int)(\App\Models\Setting::where('school_id', $this->getBranchId())->where('key_name', 'admission_start_number')->value('key_value') ?: 1);
                $admissionNo = $prefix . str_pad($startNum + $count, 4, '0', STR_PAD_LEFT);
            }

            // 3. Create Student
            $student = Student::create([
                'branch_id' => $this->getBranchId(),
                'family_id' => $family->id,
                'admission_no' => $admissionNo,
                'name' => $request->name,
                'dob' => $request->dob,
                'gender' => $request->gender,
                'blood_group' => $request->blood_group,
                'category' => $request->category,
                'religion' => $request->religion,
                'caste' => $request->caste,
                'aadhar_no' => $request->aadhar_no,
                'student_mobile' => $request->student_mobile,
                'student_email' => $request->student_email,
                'photo' => $photoPath,
                'status' => 'registration',
                'admission_date' => $request->admission_date,
                'created_by' => session('school_user_id'),
            ]);

            // 4. Create Student Academic (roll_no stored here per-session)
            \App\Models\StudentAcademic::create([
                'branch_id' => $this->getBranchId(),
                'session_id' => $request->session_id,
                'student_id' => $student->id,
                'class_id' => $request->class_id,
                'section_id' => $request->section_id,
                'roll_no' => $request->roll_no,
                'status' => 'studying',
                'created_by' => session('school_user_id'),
            ]);

            DB::connection('tenant')->commit();
            AuditLogController::log('student_registration', 'create', 'Registered new student: ' . $student->name);

            return back()->with('success', 'Student registered successfully. Admission No: ' . $student->admission_no);
        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return back()->with('error', 'Error occurred while registering student: ' . $e->getMessage())->withInput();
        }
    }

    public function storeAdmission(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        // Validation
        $request->validate([
            'name' => 'required|string|max:255',
            'dob' => 'required|date',
            'gender' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'father_name' => 'required|string|max:255',
            'father_mobile' => 'required|string|max:20',
            'mother_name' => 'required|string|max:255',
            'primary_contact' => 'required|string',
            'address' => 'required|string',
            'admission_date' => 'required|date',
            'session_id' => 'required|integer',
            'class_id' => 'required|integer',
            'section_id' => 'required|integer',
        ]);

        DB::connection('tenant')->beginTransaction();
        try {
            // 1. Handle Family
            $family = null;
            if ($request->filled('family_id')) {
                $family = Family::where('branch_id', $this->getBranchId())->find($request->family_id);
                if ($family) {
                    $family->update([
                        'father_name' => $request->father_name,
                        'mother_name' => $request->mother_name,
                        'father_mobile' => $request->father_mobile,
                        'mother_mobile' => $request->mother_mobile,
                        'father_occupation' => $request->father_occupation,
                        'mother_occupation' => $request->mother_occupation,
                        'address' => $request->address,
                        'primary_contact' => $request->primary_contact,
                        'guardian_name' => $request->guardian_name,
                        'guardian_mobile' => $request->guardian_mobile,
                        'guardian_relation' => $request->guardian_relation,
                    ]);
                }
            }

            if (!$family) {
                $family = Family::create([
                    'branch_id' => $this->getBranchId(),
                    'father_name' => $request->father_name,
                    'mother_name' => $request->mother_name,
                    'father_mobile' => $request->father_mobile,
                    'mother_mobile' => $request->mother_mobile,
                    'father_occupation' => $request->father_occupation,
                    'mother_occupation' => $request->mother_occupation,
                    'address' => $request->address,
                    'primary_contact' => $request->primary_contact,
                    'guardian_name' => $request->guardian_name,
                    'guardian_mobile' => $request->guardian_mobile,
                    'guardian_relation' => $request->guardian_relation,
                    'created_by' => session('school_user_id'),
                ]);
            }

            // 2. Handle Photo Upload
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                
                $school = app('current_school');
                $schoolCode = $school->school_code ?? 'school_' . $school->id;
                $branchId = $this->getBranchId();
                $branch = \App\Models\Branch::find($branchId);
                $branchCode = $branch ? $branch->code : 'branch_' . $branchId;
                $folderPath = "schools/{$schoolCode}/branches/{$branchCode}/students";

                $bunnyService = new \App\Services\BunnyStorageService();
                if ($bunnyService->isConfigured()) {
                    $uploadResult = $bunnyService->upload($file, $folderPath);
                    if ($uploadResult['success']) {
                        $photoPath = $uploadResult['url'];
                    } else {
                        $filename = time() . '_' . $file->getClientOriginalName();
                        $file->move(public_path('uploads/students'), $filename);
                        $photoPath = 'uploads/students/' . $filename;
                    }
                } else {
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $file->move(public_path('uploads/students'), $filename);
                    $photoPath = 'uploads/students/' . $filename;
                }
            }

            // Generate Admission Number if empty
            $admissionNo = $request->admission_no;
            if (empty($admissionNo)) {
                $count = Student::where('branch_id', $this->getBranchId())->count();
                $prefix = \App\Models\Setting::where('school_id', $this->getBranchId())->where('key_name', 'admission_prefix')->value('key_value') ?: 'ADM';
                $startNum = (int)(\App\Models\Setting::where('school_id', $this->getBranchId())->where('key_name', 'admission_start_number')->value('key_value') ?: 1);
                $admissionNo = $prefix . str_pad($startNum + $count, 4, '0', STR_PAD_LEFT);
            }

            // 3. Create Student
            $student = Student::create([
                'branch_id' => $this->getBranchId(),
                'family_id' => $family->id,
                'admission_no' => $admissionNo,
                'name' => $request->name,
                'dob' => $request->dob,
                'gender' => $request->gender,
                'blood_group' => $request->blood_group,
                'category' => $request->category,
                'religion' => $request->religion,
                'caste' => $request->caste,
                'aadhar_no' => $request->aadhar_no,
                'student_mobile' => $request->student_mobile,
                'student_email' => $request->student_email,
                'photo' => $photoPath,
                'status' => 'active',
                'admission_date' => $request->admission_date,
                'created_by' => session('school_user_id'),
            ]);

            // 4. Create Student Academic (roll_no stored here per-session)
            \App\Models\StudentAcademic::create([
                'branch_id' => $this->getBranchId(),
                'session_id' => $request->session_id,
                'student_id' => $student->id,
                'class_id' => $request->class_id,
                'section_id' => $request->section_id,
                'roll_no' => $request->roll_no,
                'status' => 'studying',
                'created_by' => session('school_user_id'),
            ]);

            DB::connection('tenant')->commit();
            AuditLogController::log('student_admission', 'create', 'Admitted new student: ' . $student->name);

            return redirect()->route('school.student.list')->with('success', 'Student admitted successfully. Admission No: ' . $student->admission_no);
        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return back()->with('error', 'Error occurred while admitting student: ' . $e->getMessage())->withInput();
        }
    }

    public function registrationList()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        // Get students with their families and latest academic info
        $students = Student::where('branch_id', $this->getBranchId())
            ->where('status', 'registration')
            ->with(['family', 'currentAcademic.schoolClass', 'currentAcademic.section'])
            ->orderBy('id', 'desc')
            ->get();

        return view('school.student.registration_list.index', compact('students'));
    }

    public function show($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $student = Student::where('branch_id', $this->getBranchId())
            ->with(['family.students.currentAcademic.schoolClass', 'family.students.currentAcademic.section', 'currentAcademic.schoolClass', 'currentAcademic.section'])
            ->findOrFail($id);

        return view('school.student.show.index', compact('student'));
    }

    public function edit($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $student = Student::where('branch_id', $this->getBranchId())->with(['family', 'currentAcademic'])->findOrFail($id);
        $classes = \App\Models\SchoolClass::where('branch_id', $this->getBranchId())->get();
        $religions = \App\Models\Religion::where('branch_id', $this->getBranchId())->with('castes')->get();
        $occupations = \App\Models\Occupation::where('branch_id', $this->getBranchId())->get();

        return view('school.student.edit.index', compact('student', 'classes', 'religions', 'occupations'));
    }

    public function update(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $student = Student::where('branch_id', $this->getBranchId())->findOrFail($id);

        $request->validate([
            'name' => 'required|string|max:255',
            'dob' => 'required|date',
            'gender' => 'required|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'father_name' => 'required|string|max:255',
            'mother_name' => 'required|string|max:255',
            'primary_contact' => 'required|string',
            'class_id' => 'required|integer',
            'section_id' => 'required|integer',
        ]);

        DB::connection('tenant')->beginTransaction();
        try {
            // Update Family
            $family = $student->family;
            $family->update([
                'father_name' => $request->father_name,
                'mother_name' => $request->mother_name,
                'father_mobile' => $request->father_mobile,
                'mother_mobile' => $request->mother_mobile,
                'father_occupation' => $request->father_occupation,
                'mother_occupation' => $request->mother_occupation,
                'address' => $request->address,
                'primary_contact' => $request->primary_contact,
                'guardian_name' => $request->guardian_name,
                'guardian_mobile' => $request->guardian_mobile,
                'guardian_relation' => $request->guardian_relation,
            ]);

            // Handle Photo
            $photoPath = $student->photo;
            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                
                $school = app('current_school');
                $schoolCode = $school->school_code ?? 'school_' . $school->id;
                $branchId = $this->getBranchId();
                $branch = \App\Models\Branch::find($branchId);
                $branchCode = $branch ? $branch->code : 'branch_' . $branchId;
                $folderPath = "schools/{$schoolCode}/branches/{$branchCode}/students";

                $bunnyService = new \App\Services\BunnyStorageService();
                if ($bunnyService->isConfigured()) {
                    $uploadResult = $bunnyService->upload($file, $folderPath);
                    if ($uploadResult['success']) {
                        // Delete old photo from Bunny
                        if ($student->photo) {
                            $oldPath = $bunnyService->extractPath($student->photo);
                            if ($oldPath) {
                                $bunnyService->delete($oldPath);
                            }
                        }
                        $photoPath = $uploadResult['url'];
                    } else {
                        $filename = time() . '_' . $file->getClientOriginalName();
                        $file->move(public_path('uploads/students'), $filename);
                        $photoPath = 'uploads/students/' . $filename;
                    }
                } else {
                    $filename = time() . '_' . $file->getClientOriginalName();
                    $file->move(public_path('uploads/students'), $filename);
                    $photoPath = 'uploads/students/' . $filename;
                }
            }

            // Update Student
            $student->update([
                'name' => $request->name,
                'dob' => $request->dob,
                'gender' => $request->gender,
                'blood_group' => $request->blood_group,
                'category' => $request->category,
                'religion' => $request->religion,
                'caste' => $request->caste,
                'aadhar_no' => $request->aadhar_no,
                'student_mobile' => $request->student_mobile,
                'student_email' => $request->student_email,
                'photo' => $photoPath,
            ]);

            // Update Academic
            if ($student->currentAcademic) {
                $student->currentAcademic->update([
                    'class_id'   => $request->class_id,
                    'section_id' => $request->section_id,
                    'roll_no'    => $request->roll_no,
                ]);
            }
            DB::connection('tenant')->commit();
            AuditLogController::log('student', 'update', 'Updated student: ' . $student->name);

            return redirect()->route('school.student.registration_list')->with('success', 'Student updated successfully.');
        } catch (\Exception $e) {
            DB::connection('tenant')->rollBack();
            return back()->with('error', 'Error updating student: ' . $e->getMessage());
        }
    }

    public function newAdmission()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $classes = \App\Models\SchoolClass::where('branch_id', $this->getBranchId())->get();
        $religions = \App\Models\Religion::where('branch_id', $this->getBranchId())->with('castes')->get();
        $occupations = \App\Models\Occupation::where('branch_id', $this->getBranchId())->get();

        $count = Student::where('branch_id', $this->getBranchId())->count();
        $prefix = \App\Models\Setting::where('school_id', $this->getBranchId())->where('key_name', 'admission_prefix')->value('key_value') ?: 'ADM';
        $startNum = (int)(\App\Models\Setting::where('school_id', $this->getBranchId())->where('key_name', 'admission_start_number')->value('key_value') ?: 1);
        $nextAdmissionNo = $prefix . str_pad($startNum + $count, 4, '0', STR_PAD_LEFT);

        $sessions = \App\Models\AcademicSession::where(function($q) {
            $q->where('branch_id', $this->getBranchId())->orWhereNull('branch_id');
        })->where('status', 'active')->get();

        return view('school.student.new_admission.index', compact('classes', 'religions', 'occupations', 'nextAdmissionNo', 'sessions'));
    }

    public function existingAdmission()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        
        // Only get registered students
        $students = Student::where('branch_id', $this->getBranchId())
            ->where('status', 'registration')
            ->with(['family', 'currentAcademic.schoolClass', 'currentAcademic.section'])
            ->orderBy('id', 'desc')
            ->get();

        return view('school.student.existing_admission.index', compact('students'));
    }

    public function storeExistingAdmission(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        
        $request->validate(['student_id' => 'required|exists:tenant.students,id']);
        
        $student = Student::where('branch_id', $this->getBranchId())->findOrFail($request->student_id);
        $student->update(['status' => 'active']);
        
        AuditLogController::log('student', 'admission', 'Admitted registered student: ' . $student->name);
        
        return back()->with('success', 'Student admitted successfully.');
    }

    public function studentList(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId  = $this->getBranchId();
        $sessionId = $this->getSessionId(); // always use active session
        $classId   = $request->input('class_id');
        $sectionId = $request->input('section_id');

        $classes = \App\Models\SchoolClass::where('branch_id', $branchId)->get();

        $query = Student::where('branch_id', $branchId)->where('status', 'active');

        if ($classId && $sectionId) {
            $query->with(['family',
                'academics' => fn($q) => $q->where('session_id', $sessionId)
                                            ->where('class_id',   $classId)
                                            ->where('section_id', $sectionId),
                'academics.schoolClass',
                'academics.section',
            ])->whereHas('academics', fn($q) => $q->where('session_id', $sessionId)
                                                   ->where('class_id',   $classId)
                                                   ->where('section_id', $sectionId));
            $students = $query->get()
                ->sortBy(fn($s) => $s->academics->first()?->roll_no ?? 9999)
                ->values();
        } else {
            $students = $query->with(['family',
                'academics'            => fn($q) => $q->where('session_id', $sessionId),
                'academics.schoolClass',
                'academics.section',
            ])->orderBy('id', 'desc')->get();
        }

        return view('school.student.list.index',
            compact('students', 'classes', 'classId', 'sectionId'));
    }

    public function familyManagement()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $families = \App\Models\Family::where('branch_id', $this->getBranchId())
            ->with('students')
            ->orderBy('id', 'desc')
            ->get();

        return view('school.student.family.index', compact('families'));
    }

    public function documents()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        // Only active students
        $students = Student::where('branch_id', $this->getBranchId())
            ->where('status', 'active')
            ->with(['currentAcademic.schoolClass', 'currentAcademic.section'])
            ->orderBy('id', 'desc')
            ->get();

        return view('school.student.documents.index', compact('students'));
    }

    public function manageDocuments($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $student = Student::where('branch_id', $this->getBranchId())->findOrFail($id);
        $documents = \App\Models\StudentDocument::where('branch_id', $this->getBranchId())
            ->where('student_id', $id)
            ->get();

        return view('school.student.documents.manage', compact('student', 'documents'));
    }

    public function storeDocument(Request $request, $id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $request->validate([
            'document_name' => 'required|string|max:255',
            'document_file' => 'required|file|mimes:pdf,jpg,jpeg,png|max:5120',
        ]);

        $student = Student::where('branch_id', $this->getBranchId())->findOrFail($id);

        $file = $request->file('document_file');
        $filename = time() . '_' . $file->getClientOriginalName();
        $file->move(public_path('uploads/documents'), $filename);
        $filePath = 'uploads/documents/' . $filename;

        \App\Models\StudentDocument::create([
            'branch_id' => $this->getBranchId(),
            'student_id' => $student->id,
            'document_type' => $file->getClientOriginalExtension(),
            'document_name' => $request->document_name,
            'file_path' => $filePath,
            'created_by' => session('school_user_id'),
        ]);

        AuditLogController::log('student_document', 'upload', 'Uploaded document for student: ' . $student->name);

        return back()->with('success', 'Document uploaded successfully.');
    }

    public function deleteDocument($doc_id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $doc = \App\Models\StudentDocument::where('branch_id', $this->getBranchId())->findOrFail($doc_id);
        
        if (file_exists(public_path($doc->file_path))) {
            unlink(public_path($doc->file_path));
        }

        $doc->delete();
        
        AuditLogController::log('student_document', 'delete', 'Deleted document ID: ' . $doc_id);

        return back()->with('success', 'Document deleted successfully.');
    }
}
