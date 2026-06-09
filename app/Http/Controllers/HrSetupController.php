<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Department;
use App\Models\Designation;
use App\Http\Controllers\AuditLogController;
use Illuminate\Support\Facades\Log;

class HrSetupController extends Controller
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

    public function index()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');

        $branchId = $this->getBranchId();
        $departments = Department::where('branch_id', $branchId)->latest()->get();
        $designations = Designation::where('branch_id', $branchId)->latest()->get();

        return view('school.hr.setup', compact('departments', 'designations'));
    }

    // Departments CRUD
    public function storeDepartment(Request $request)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate(['name' => 'required|string|max:255']);

        try {
            $branchId = $this->getBranchId();
            $dept = Department::create([
                'branch_id' => $branchId,
                'name' => $request->name,
                'created_by' => session('school_user_id'),
            ]);

            AuditLogController::log('departments', 'create', 'Created department: ' . $dept->name);
            return response()->json(['success' => true, 'message' => 'Department created successfully.']);
        } catch (\Exception $e) {
            Log::error('Department Store Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function updateDepartment(Request $request, $id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate(['name' => 'required|string|max:255']);

        try {
            $dept = Department::findOrFail($id);
            $dept->update([
                'name' => $request->name,
                'updated_by' => session('school_user_id'),
            ]);

            AuditLogController::log('departments', 'update', 'Updated department ID: ' . $id);
            return response()->json(['success' => true, 'message' => 'Department updated successfully.']);
        } catch (\Exception $e) {
            Log::error('Department Update Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function deleteDepartment($id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        try {
            $dept = Department::findOrFail($id);
            $name = $dept->name;
            $dept->delete();

            AuditLogController::log('departments', 'delete', 'Deleted department: ' . $name);
            return response()->json(['success' => true, 'message' => 'Department deleted successfully.']);
        } catch (\Exception $e) {
            Log::error('Department Delete Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    // Designations CRUD
    public function storeDesignation(Request $request)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate(['name' => 'required|string|max:255']);

        try {
            $branchId = $this->getBranchId();
            $desg = Designation::create([
                'branch_id' => $branchId,
                'name' => $request->name,
                'created_by' => session('school_user_id'),
            ]);

            AuditLogController::log('designations', 'create', 'Created designation: ' . $desg->name);
            return response()->json(['success' => true, 'message' => 'Designation created successfully.']);
        } catch (\Exception $e) {
            Log::error('Designation Store Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function updateDesignation(Request $request, $id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        $request->validate(['name' => 'required|string|max:255']);

        try {
            $desg = Designation::findOrFail($id);
            $desg->update([
                'name' => $request->name,
                'updated_by' => session('school_user_id'),
            ]);

            AuditLogController::log('designations', 'update', 'Updated designation ID: ' . $id);
            return response()->json(['success' => true, 'message' => 'Designation updated successfully.']);
        } catch (\Exception $e) {
            Log::error('Designation Update Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }

    public function deleteDesignation($id)
    {
        if (!$this->checkAuth()) return response()->json(['success' => false, 'message' => 'Unauthorized'], 401);

        try {
            $desg = Designation::findOrFail($id);
            $name = $desg->name;
            $desg->delete();

            AuditLogController::log('designations', 'delete', 'Deleted designation: ' . $name);
            return response()->json(['success' => true, 'message' => 'Designation deleted successfully.']);
        } catch (\Exception $e) {
            Log::error('Designation Delete Error: ' . $e->getMessage());
            return response()->json(['success' => false, 'message' => 'Error: ' . $e->getMessage()]);
        }
    }
}
