<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Payroll;
use App\Models\Employee;
use App\Http\Controllers\AuditLogController;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\DB;

class PayrollController extends Controller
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
        
        $month = $request->input('month', date('n'));
        $year = $request->input('year', date('Y'));
        
        $payrolls = Payroll::where('branch_id', $branchId)
            ->where('month', $month)
            ->where('year', $year)
            ->with('employee.designation', 'employee.department')
            ->get();

        return view('school.hr.payroll.index', compact('payrolls', 'month', 'year'));
    }


    public function generate(Request $request)
    {
        if (!$this->checkAuth()) return back()->with('error', 'Unauthorized');

        $request->validate([
            'month' => 'required|integer|min:1|max:12',
            'year' => 'required|integer|min:2020|max:2050',
        ]);

        $branchId = $this->getBranchId();
        $month = $request->month;
        $year = $request->year;

        // Check if payroll already generated
        $exists = Payroll::where('branch_id', $branchId)
            ->where('month', $month)
            ->where('year', $year)
            ->exists();

        if ($exists) {
            return back()->with('error', 'Payroll has already been generated for this month and year.');
        }

        $employees = Employee::where('branch_id', $branchId)->where('status', 'active')->get();

        if ($employees->isEmpty()) {
            return back()->with('error', 'No active employees found in this branch to generate payroll for.');
        }

        DB::beginTransaction();
        try {
            foreach ($employees as $employee) {
                Payroll::create([
                    'branch_id' => $branchId,
                    'employee_id' => $employee->id,
                    'month' => $month,
                    'year' => $year,
                    'basic_salary' => $employee->basic_salary,
                    'allowances' => 0,
                    'deductions' => 0,
                    'net_salary' => $employee->basic_salary,
                    'status' => 'unpaid',
                    'created_by' => session('school_user_id'),
                ]);
            }

            DB::commit();
            AuditLogController::log('payrolls', 'create', "Generated payroll sheet for Month: {$month}, Year: {$year}");
            return back()->with('success', 'Payroll sheet generated successfully.');
        } catch (\Exception $e) {
            DB::rollBack();
            Log::error('Payroll Generation Error: ' . $e->getMessage());
            return back()->with('error', 'Error generating payroll: ' . $e->getMessage());
        }
    }

    public function updateSalaryDetails(Request $request, $id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate([
            'allowances' => 'required|numeric|min:0',
            'deductions' => 'required|numeric|min:0',
            'remarks' => 'nullable|string|max:255',
        ]);

        try {
            $payroll = Payroll::findOrFail($id);
            if ($payroll->status === 'paid') {
                return response()->json(['success' => false, 'message' => 'Cannot modify a paid payroll entry.']);
            }

            $basic = $payroll->basic_salary;
            $allowances = $request->allowances;
            $deductions = $request->deductions;
            $net = $basic + $allowances - $deductions;

            $payroll->update([
                'allowances' => $allowances,
                'deductions' => $deductions,
                'net_salary' => max(0, $net),
                'remarks' => $request->remarks,
                'updated_by' => session('school_user_id'),
            ]);

            return response()->json(['success' => true, 'message' => 'Payroll details updated.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function pay(Request $request, $id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate([
            'payment_method' => 'required|string',
            'payment_date' => 'required|date',
            'remarks' => 'nullable|string|max:255',
        ]);

        try {
            $payroll = Payroll::findOrFail($id);
            $payroll->update([
                'status' => 'paid',
                'payment_method' => $request->payment_method,
                'payment_date' => $request->payment_date,
                'remarks' => $request->remarks,
                'updated_by' => session('school_user_id'),
            ]);

            AuditLogController::log('payrolls', 'pay', "Marked payroll ID: {$id} as paid");
            return response()->json(['success' => true, 'message' => 'Payment recorded successfully.']);
        } catch (\Exception $e) {
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function payslip($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $payroll = Payroll::with('employee.designation', 'employee.department', 'branch')->findOrFail($id);
        
        return view('school.hr.payroll.payslip', compact('payroll'));
    }
}
