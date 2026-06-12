<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Department;
use App\Models\Designation;
use App\Models\User;
use App\Models\EmployeeIncrement;
use App\Models\EmployeePromotion;
use App\Models\EmployeeAttendance;
use App\Models\EmployeeLeave;
use App\Models\Payroll;
use App\Http\Controllers\AuditLogController;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class EmployeeController extends Controller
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

    public function index(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $departments = Department::where('branch_id', $branchId)->get();
        $designations = Designation::where('branch_id', $branchId)->get();

        $query = Employee::where('branch_id', $branchId)->with('department', 'designation');

        if ($request->filled('department_id')) {
            $query->where('department_id', $request->department_id);
        }
        if ($request->filled('designation_id')) {
            $query->where('designation_id', $request->designation_id);
        }
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('employee_code', 'like', "%{$search}%")
                  ->orWhere('email', 'like', "%{$search}%")
                  ->orWhere('mobile', 'like', "%{$search}%");
            });
        }

        $employees = $query->latest()->get();

        return view('school.hr.employees.index', compact('employees', 'departments', 'designations'));
    }

    public function create()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $departments = Department::where('branch_id', $branchId)->get();
        $designations = Designation::where('branch_id', $branchId)->get();
        $users = User::where('branch_id', $branchId)->where('status', 'active')->get();

        // Calculate next employee code
        $lastEmployee = Employee::where('branch_id', $branchId)->latest('id')->first();
        $nextNumber = $lastEmployee ? ((int) preg_replace('/[^0-9]/', '', $lastEmployee->employee_code)) + 1 : 1001;
        $nextCode = 'EMP' . str_pad($nextNumber, 4, '0', STR_PAD_LEFT);

        return view('school.hr.employees.create', compact('departments', 'designations', 'users', 'nextCode'));
    }

    public function store(Request $request)
    {
        if (!$this->checkAuth()) return back()->with('error', 'Unauthorized');

        $request->validate([
            'employee_code' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'mobile' => 'nullable|string|max:255',
            'gender' => 'nullable|in:Male,Female,Other',
            'dob' => 'nullable|date',
            'joining_date' => 'nullable|date',
            'department_id' => 'required|exists:tenant.departments,id',
            'designation_id' => 'required|exists:tenant.designations,id',
            'basic_salary' => 'required|numeric|min:0',
            'qualification' => 'nullable|string|max:255',
            'experience' => 'nullable|string|max:255',
            'blood_group' => 'nullable|string|max:10',
            'address' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'user_id' => 'nullable|exists:tenant.users,id',
        ]);

        try {
            $photoPath = null;
            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $school = app('current_school');
                $schoolCode = $school->school_code ?? 'school_' . $school->id;
                
                $branchId = $this->getBranchId();
                $branch = \App\Models\Branch::find($branchId);
                $branchCode = $branch ? $branch->code : 'branch_' . $branchId;
                $folderPath = "schools/{$schoolCode}/branches/{$branchCode}/employees";

                $bunnyService = new \App\Services\BunnyStorageService();
                if ($bunnyService->isConfigured()) {
                    $uploadResult = $bunnyService->upload($file, $folderPath);
                    if ($uploadResult['success']) {
                        $photoPath = $uploadResult['url'];
                    } else {
                        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                        $file->move(public_path('uploads/employees'), $filename);
                        $photoPath = 'uploads/employees/' . $filename;
                    }
                } else {
                    $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('uploads/employees'), $filename);
                    $photoPath = 'uploads/employees/' . $filename;
                }
            }


            Employee::create([
                'branch_id' => $this->getBranchId(),
                'user_id' => $request->user_id,
                'department_id' => $request->department_id,
                'designation_id' => $request->designation_id,
                'employee_code' => $request->employee_code,
                'name' => $request->name,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'gender' => $request->gender,
                'dob' => $request->dob,
                'joining_date' => $request->joining_date,
                'basic_salary' => $request->basic_salary,
                'qualification' => $request->qualification,
                'experience' => $request->experience,
                'blood_group' => $request->blood_group,
                'address' => $request->address,
                'photo' => $photoPath,
                'status' => 'active',
                'created_by' => session('school_user_id'),
            ]);

            AuditLogController::log('employees', 'create', 'Registered new employee: ' . $request->name);
            return redirect()->route('school.employees.index')->with('success', 'Employee registered successfully.');
        } catch (\Exception $e) {

            Log::error('Employee Register Error: ' . $e->getMessage());
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    public function show($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $employee = Employee::with('department', 'designation', 'user', 'increments', 'promotions.previousDepartment', 'promotions.previousDesignation', 'promotions.newDepartment', 'promotions.newDesignation')->findOrFail($id);
        $branchId = $this->getBranchId();
        
        $departments = Department::where('branch_id', $branchId)->get();
        $designations = Designation::where('branch_id', $branchId)->get();
        
        $attendance = EmployeeAttendance::where('employee_id', $id)->orderBy('attendance_date', 'desc')->get();
        $leaves = EmployeeLeave::where('employee_id', $id)->orderBy('start_date', 'desc')->get();

        return view('school.hr.employees.show', compact('employee', 'departments', 'designations', 'attendance', 'leaves'));
    }

    public function edit($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $employee = Employee::findOrFail($id);
        $branchId = $this->getBranchId();
        
        $departments = Department::where('branch_id', $branchId)->get();
        $designations = Designation::where('branch_id', $branchId)->get();
        $users = User::where('branch_id', $branchId)->where('status', 'active')->get();

        return view('school.hr.employees.edit', compact('employee', 'departments', 'designations', 'users'));
    }

    public function update(Request $request, $id)
    {
        if (!$this->checkAuth()) return back()->with('error', 'Unauthorized');

        $request->validate([
            'employee_code' => 'required|string|max:255',
            'name' => 'required|string|max:255',
            'email' => 'nullable|email|max:255',
            'mobile' => 'nullable|string|max:255',
            'gender' => 'nullable|in:Male,Female,Other',
            'dob' => 'nullable|date',
            'joining_date' => 'nullable|date',
            'department_id' => 'required|exists:tenant.departments,id',
            'designation_id' => 'required|exists:tenant.designations,id',
            'basic_salary' => 'required|numeric|min:0',
            'qualification' => 'nullable|string|max:255',
            'experience' => 'nullable|string|max:255',
            'blood_group' => 'nullable|string|max:10',
            'address' => 'nullable|string',
            'photo' => 'nullable|image|mimes:jpeg,png,jpg,gif|max:2048',
            'status' => 'required|in:active,suspended,resigned,retired',
            'user_id' => 'nullable|exists:tenant.users,id',
        ]);

        try {
            $employee = Employee::findOrFail($id);
            $photoPath = $employee->photo;
            
            if ($request->hasFile('photo')) {
                $file = $request->file('photo');
                $school = app('current_school');
                $schoolCode = $school->school_code ?? 'school_' . $school->id;
                
                $branchId = $employee->branch_id ?? $this->getBranchId();
                $branch = \App\Models\Branch::find($branchId);
                $branchCode = $branch ? $branch->code : 'branch_' . $branchId;
                $folderPath = "schools/{$schoolCode}/branches/{$branchCode}/employees";

                $bunnyService = new \App\Services\BunnyStorageService();
                if ($bunnyService->isConfigured()) {
                    $uploadResult = $bunnyService->upload($file, $folderPath);
                    if ($uploadResult['success']) {
                        // Delete old photo if it is on Bunny or local public
                        if ($employee->photo) {
                            $oldPath = $bunnyService->extractPath($employee->photo);
                            if ($oldPath) {
                                $bunnyService->delete($oldPath);
                            } else if (file_exists(public_path($employee->photo))) {
                                @unlink(public_path($employee->photo));
                            }
                        }
                        $photoPath = $uploadResult['url'];
                    } else {
                        $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                        $file->move(public_path('uploads/employees'), $filename);
                        $photoPath = 'uploads/employees/' . $filename;
                    }
                } else {
                    $filename = time() . '_' . uniqid() . '.' . $file->getClientOriginalExtension();
                    $file->move(public_path('uploads/employees'), $filename);
                    $photoPath = 'uploads/employees/' . $filename;
                }
            }


            $employee->update([
                'user_id' => $request->user_id,
                'department_id' => $request->department_id,
                'designation_id' => $request->designation_id,
                'employee_code' => $request->employee_code,
                'name' => $request->name,
                'email' => $request->email,
                'mobile' => $request->mobile,
                'gender' => $request->gender,
                'dob' => $request->dob,
                'joining_date' => $request->joining_date,
                'basic_salary' => $request->basic_salary,
                'qualification' => $request->qualification,
                'experience' => $request->experience,
                'blood_group' => $request->blood_group,
                'address' => $request->address,
                'photo' => $photoPath,
                'status' => $request->status,
                'updated_by' => session('school_user_id'),
            ]);

            AuditLogController::log('employees', 'update', 'Updated employee details: ' . $employee->name);
            return redirect()->route('school.employees.index')->with('success', 'Employee updated successfully.');
        } catch (\Exception $e) {
            Log::error('Employee Update Error: ' . $e->getMessage());
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    public function destroy($id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        try {
            $employee = Employee::findOrFail($id);
            $name = $employee->name;
            $employee->delete();

            AuditLogController::log('employees', 'delete', 'Deleted employee: ' . $name);
            return response()->json(['success' => true, 'message' => 'Employee deleted successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    // Increments
    public function storeIncrement(Request $request, $id)
    {
        if (!$this->checkAuth()) return back()->with('error', 'Unauthorized');

        $request->validate([
            'increment_amount' => 'required|numeric|min:0.01',
            'increment_date' => 'required|date',
            'remarks' => 'nullable|string|max:255',
        ]);

        try {
            $employee = Employee::findOrFail($id);
            $prevSalary = $employee->basic_salary;
            $newSalary = $prevSalary + $request->increment_amount;

            DB::beginTransaction();

            // Record increment history
            EmployeeIncrement::create([
                'branch_id' => $this->getBranchId(),
                'employee_id' => $id,
                'previous_salary' => $prevSalary,
                'increment_amount' => $request->increment_amount,
                'new_salary' => $newSalary,
                'increment_date' => $request->increment_date,
                'remarks' => $request->remarks,
                'created_by' => session('school_user_id'),
            ]);

            // Update employee base salary
            $employee->update(['basic_salary' => $newSalary]);

            DB::commit();
            AuditLogController::log('employees', 'increment', "Granted salary increment of {$request->increment_amount} to employee ID {$id}");
            return back()->with('success', 'Salary increment recorded successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Increment record error: ' . $e->getMessage());
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    // Promotions
    public function storePromotion(Request $request, $id)
    {
        if (!$this->checkAuth()) return back()->with('error', 'Unauthorized');

        $request->validate([
            'department_id' => 'required|exists:tenant.departments,id',
            'designation_id' => 'required|exists:tenant.designations,id',
            'promotion_date' => 'required|date',
            'remarks' => 'nullable|string|max:255',
        ]);

        try {
            $employee = Employee::findOrFail($id);
            $prevDeptId = $employee->department_id;
            $prevDesgId = $employee->designation_id;

            DB::beginTransaction();

            // Record promotion history
            EmployeePromotion::create([
                'branch_id' => $this->getBranchId(),
                'employee_id' => $id,
                'previous_department_id' => $prevDeptId,
                'previous_designation_id' => $prevDesgId,
                'new_department_id' => $request->department_id,
                'new_designation_id' => $request->designation_id,
                'promotion_date' => $request->promotion_date,
                'remarks' => $request->remarks,
                'created_by' => session('school_user_id'),
            ]);

            // Update employee current department and designation
            $employee->update([
                'department_id' => $request->department_id,
                'designation_id' => $request->designation_id,
            ]);

            DB::commit();
            AuditLogController::log('employees', 'promotion', "Promoted employee ID {$id}");
            return back()->with('success', 'Employee promotion recorded successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Promotion record error: ' . $e->getMessage());
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }

    // Experience Letter Print View
    public function experienceLetter($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $employee = Employee::with('designation', 'department', 'branch')->findOrFail($id);
        
        return view('school.hr.employees.experience_letter', compact('employee'));
    }

    // HR Dashboard / Reports
    public function reports(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        
        $totalEmployees = Employee::where('branch_id', $branchId)->count();
        $activeEmployees = Employee::where('branch_id', $branchId)->where('status', 'active')->count();
        $suspendedEmployees = Employee::where('branch_id', $branchId)->where('status', 'suspended')->count();
        $resignedEmployees = Employee::where('branch_id', $branchId)->where('status', 'resigned')->count();
        
        $departmentBreakdown = Employee::where('employees.branch_id', $branchId)
            ->join('departments', 'employees.department_id', '=', 'departments.id')
            ->select('departments.name as department_name', DB::raw('count(employees.id) as total'))
            ->groupBy('departments.name')
            ->get();
            
        $monthlyExpenditure = Payroll::where('branch_id', $branchId)
            ->where('status', 'paid')
            ->select('month', 'year', DB::raw('sum(net_salary) as total'))
            ->groupBy('month', 'year')
            ->orderBy('year', 'desc')
            ->orderBy('month', 'desc')
            ->take(12)
            ->get();

        return view('school.hr.reports.index', compact(
            'totalEmployees', 'activeEmployees', 'suspendedEmployees', 'resignedEmployees', 
            'departmentBreakdown', 'monthlyExpenditure'
        ));
    }
}
