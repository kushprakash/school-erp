<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\EmployeeLeave;
use App\Models\Employee;
use App\Http\Controllers\AuditLogController;
use Illuminate\Support\Facades\Log;

class LeaveController extends Controller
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
        
        $query = EmployeeLeave::where('branch_id', $branchId)->with('employee.designation', 'employee.department');
        
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }
        
        $leaves = $query->latest()->get();
        $employees = Employee::where('branch_id', $branchId)->where('status', 'active')->get();

        return view('school.hr.leaves.index', compact('leaves', 'employees'));
    }


    public function store(Request $request)
    {
        if (!$this->checkAuth()) return back()->with('error', 'Unauthorized');

        $request->validate([
            'employee_id' => 'required|exists:tenant.employees,id',
            'leave_type' => 'required|string|max:255',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after_or_equal:start_date',
            'reason' => 'nullable|string',
        ]);

        try {
            EmployeeLeave::create([
                'branch_id' => $this->getBranchId(),
                'employee_id' => $request->employee_id,
                'leave_type' => $request->leave_type,
                'start_date' => $request->start_date,
                'end_date' => $request->end_date,
                'reason' => $request->reason,
                'status' => 'pending',
                'created_by' => session('school_user_id'),
            ]);

            AuditLogController::log('employee_leaves', 'create', 'Applied leave for Employee ID: ' . $request->employee_id);
            return back()->with('success', 'Leave application submitted successfully.');
        } catch (\Exception $e) {
            Log::error('Leave application error: ' . $e->getMessage());
            return back()->with('error', 'Error: ' . $e->getMessage())->withInput();
        }
    }

    public function updateStatus(Request $request, $id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate([
            'status' => 'required|in:approved,rejected',
        ]);

        try {
            $leave = EmployeeLeave::findOrFail($id);
            $leave->update([
                'status' => $request->status,
                'approved_by' => session('school_user_id'),
                'updated_by' => session('school_user_id'),
            ]);

            // If approved, update attendance status automatically for those dates?
            // Usually, standard HR leaves it to the attendance marker, or logs it.
            // Let's keep it simple: just update leave status.

            AuditLogController::log('employee_leaves', 'update_status', 'Updated leave status to: ' . $request->status . ' for Leave ID: ' . $id);
            return response()->json(['success' => true, 'message' => 'Leave status updated successfully.']);
        } catch (\Exception $e) {
            Log::error('Leave status update error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
}
