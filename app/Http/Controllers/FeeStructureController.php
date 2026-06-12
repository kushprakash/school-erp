<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\FeeStructure;
use App\Models\FeeGroup;
use App\Models\FeeType;
use App\Models\SchoolClass;
use App\Models\AcademicSession;

class FeeStructureController extends Controller
{
    private function getBranchId()
    {
        $branchId = session('school_user_branch_id');
        if (!$branchId) {
            $branch = \App\Models\Branch::first();
            return $branch ? $branch->id : 1;
        }
        return $branchId;
    }

    private function checkAuth()
    {
        return session()->has('school_user_logged_in');
    }

    public function index()
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        
        $branchId = $this->getBranchId();
        
        $feeStructures = FeeStructure::with(['schoolClass', 'feeGroup', 'feeTypes'])
            ->where('branch_id', $branchId)
            ->latest()
            ->get();
            
        $classes = SchoolClass::where('branch_id', $branchId)->get();
        $feeGroups = FeeGroup::where('branch_id', $branchId)->where('status', 'active')->get();
        $feeTypes = FeeType::where('branch_id', $branchId)->where('status', 'active')->get();

        return view('school.fees.fee_structures', compact('feeStructures', 'classes', 'feeGroups', 'feeTypes'));
    }

    public function store(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        
        $request->validate([
            'class_id' => 'required|exists:classes,id',
            'fee_group_id' => 'required|exists:fee_groups,id',
            'name' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
            'fee_types' => 'required|array',
            'amounts' => 'required|array'
        ]);

        $branchId = $this->getBranchId();
        $currentSession = AcademicSession::where('branch_id', $branchId)->where('is_current', 1)->first();
        
        if (!$currentSession) {
            return redirect()->back()->with('error', 'No active academic session found. Please configure session first.');
        }

        // Calculate total amount
        $totalAmount = 0;
        $syncData = [];
        
        foreach($request->fee_types as $typeId) {
            if(isset($request->amounts[$typeId]) && $request->amounts[$typeId] > 0) {
                $amount = $request->amounts[$typeId];
                $totalAmount += $amount;
                $syncData[$typeId] = ['amount' => $amount];
            }
        }
        
        if(empty($syncData)) {
            return redirect()->back()->with('error', 'Please select at least one fee type with a valid amount.');
        }

        $feeStructure = FeeStructure::create([
            'branch_id' => $branchId,
            'session_id' => $currentSession->id,
            'class_id' => $request->class_id,
            'fee_group_id' => $request->fee_group_id,
            'name' => $request->name,
            'total_amount' => $totalAmount,
            'status' => $request->status,
        ]);

        $feeStructure->feeTypes()->sync($syncData);

        return redirect()->back()->with('success', 'Fee Structure added successfully.');
    }

    public function update(Request $request)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        
        $request->validate([
            'id' => 'required|exists:fee_structures,id',
            'class_id' => 'required|exists:classes,id',
            'fee_group_id' => 'required|exists:fee_groups,id',
            'name' => 'required|string|max:255',
            'status' => 'required|in:active,inactive',
            'fee_types' => 'required|array',
            'amounts' => 'required|array'
        ]);

        $feeStructure = FeeStructure::where('branch_id', $this->getBranchId())->findOrFail($request->id);
        
        $totalAmount = 0;
        $syncData = [];
        
        foreach($request->fee_types as $typeId) {
            if(isset($request->amounts[$typeId]) && $request->amounts[$typeId] > 0) {
                $amount = $request->amounts[$typeId];
                $totalAmount += $amount;
                $syncData[$typeId] = ['amount' => $amount];
            }
        }
        
        if(empty($syncData)) {
            return redirect()->back()->with('error', 'Please select at least one fee type with a valid amount.');
        }
        
        $feeStructure->update([
            'class_id' => $request->class_id,
            'fee_group_id' => $request->fee_group_id,
            'name' => $request->name,
            'total_amount' => $totalAmount,
            'status' => $request->status,
        ]);
        
        $feeStructure->feeTypes()->sync($syncData);

        return redirect()->back()->with('success', 'Fee Structure updated successfully.');
    }

    public function destroy($id)
    {
        if (!$this->checkAuth()) return redirect()->route('school.login');
        
        $feeStructure = FeeStructure::where('branch_id', $this->getBranchId())->findOrFail($id);
        $feeStructure->delete();

        return redirect()->back()->with('success', 'Fee Structure deleted successfully.');
    }
}
