<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Employee;
use App\Models\Department;
use App\Models\EmployeeAttendance;
use App\Http\Controllers\AuditLogController;
use Illuminate\Support\Facades\Log;

class EmployeeAttendanceController extends Controller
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
        
        $deptId = $request->input('department_id');
        $date = $request->input('date', date('Y-m-d'));

        $employees = collect();
        if ($deptId) {
            $employees = Employee::where('branch_id', $branchId)
                ->where('department_id', $deptId)
                ->where('status', 'active')
                ->with(['attendance' => function($q) use ($date) {
                    $q->where('attendance_date', $date);
                }])
                ->get();
        }

        return view('school.hr.attendance.index', compact('departments', 'employees', 'deptId', 'date'));
    }


    public function store(Request $request)
    {
        if (!$this->checkAuth()) return back()->with('error', 'Unauthorized');

        $request->validate([
            'attendance_date' => 'required|date',
            'attendance' => 'required|array',
        ]);

        $branchId = $this->getBranchId();
        $date = $request->attendance_date;

        try {
            foreach ($request->attendance as $empId => $data) {
                $status = $data['status'] ?? 'present';
                $remarks = $data['remarks'] ?? null;
                $inTime = $data['in_time'] ?? null;
                $outTime = $data['out_time'] ?? null;

                // Find or create attendance record
                $record = EmployeeAttendance::firstOrNew([
                    'branch_id' => $branchId,
                    'employee_id' => $empId,
                    'attendance_date' => $date,
                ]);

                $record->status = $status;
                $record->remarks = $remarks;
                $record->in_time = $inTime;
                $record->out_time = $outTime;

                if ($record->exists) {
                    $record->updated_by = session('school_user_id');
                } else {
                    $record->created_by = session('school_user_id');
                }

                $record->save();
            }

            AuditLogController::log('employee_attendance', 'mark', "Marked attendance for Date: {$date}");
            return back()->with('success', 'Employee attendance saved successfully.');
        } catch (\Exception $e) {
            Log::error('Employee attendance store error: ' . $e->getMessage());
            return back()->with('error', 'Error: ' . $e->getMessage());
        }
    }
}
